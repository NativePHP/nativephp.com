<?php

namespace App\Models;

use App\Enums\PluginActivityType;
use App\Enums\PluginCategory;
use App\Enums\PluginStatus;
use App\Enums\PluginTier;
use App\Enums\PluginType;
use App\Enums\PriceTier;
use App\Jobs\BuildPluginInSatis;
use App\Jobs\RemovePluginFromSatis;
use App\Jobs\SendNewPluginNotifications;
use App\Jobs\SuggestPluginCategories;
use App\Jobs\SyncPluginReleases;
use App\Notifications\PluginApproved;
use App\Notifications\PluginDeveloperReplied;
use App\Notifications\PluginMessageReceived;
use App\Notifications\PluginRejected;
use App\Services\GitHubAppService;
use App\Services\OgImageService;
use App\Services\PluginSyncService;
use App\Support\ComposerConstraint;
use App\Support\DemoVideo;
use App\Support\PluginReadme;
use BladeUI\Icons\Exceptions\SvgNotFound;
use BladeUI\Icons\Factory as IconFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

class Plugin extends Model
{
    use HasFactory;

    /**
     * The vendors our own plugins are published under. NativePHP is becoming
     * SuperNative, and a renamed plugin has to keep working under its old name
     * for everyone whose composer.lock still has it.
     */
    public const OFFICIAL_VENDORS = [
        'nativephp',
        'supernative',
    ];

    /**
     * Every name a package goes by, the given one first. Only our own packages
     * have a second name.
     *
     * @return array<int, string>
     */
    public static function namesFor(string $name): array
    {
        [$vendor, $package] = array_pad(explode('/', $name, 2), 2, '');

        if (! in_array($vendor, self::OFFICIAL_VENDORS, true)) {
            return [$name];
        }

        return array_values(array_unique([
            $name,
            ...array_map(fn (string $official): string => "{$official}/{$package}", self::OFFICIAL_VENDORS),
        ]));
    }

    /**
     * Find a plugin by its vendor and package name, or by the other name it
     * goes by when it is one of ours.
     */
    public static function findByVendorPackage(string $vendor, string $package): ?self
    {
        $name = "{$vendor}/{$package}";
        $plugins = static::whereIn('name', self::namesFor($name))->get();

        return $plugins->firstWhere('name', $name) ?? $plugins->first();
    }

    /**
     * Find a plugin by its vendor and package name, or fail.
     *
     * @throws ModelNotFoundException
     */
    public static function findByVendorPackageOrFail(string $vendor, string $package): self
    {
        return static::findByVendorPackage($vendor, $package)
            ?? throw (new ModelNotFoundException)->setModel(static::class);
    }

    /**
     * Get route parameters for this plugin's vendor/package URL.
     *
     * @return array{vendor: string, package: string}
     */
    public function routeParams(): array
    {
        $parts = explode('/', $this->name ?? '');

        return [
            'vendor' => $parts[0] ?? '',
            'package' => $parts[1] ?? '',
        ];
    }

    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(function (Plugin $plugin): void {
            if ($plugin->isDirty('name') && $plugin->name && ! $plugin->isDirty('is_official')) {
                $vendor = explode('/', $plugin->name)[0] ?? null;
                $plugin->is_official = in_array($vendor, self::OFFICIAL_VENDORS, true);
            }
        });

        static::updated(function (Plugin $plugin): void {
            // When tier is set or changed, create/update prices automatically
            if ($plugin->wasChanged('tier') && $plugin->tier !== null) {
                $plugin->syncPricesFromTier();
            }

            // Satis membership follows the plugin's type, whichever route changed it
            if ($plugin->wasChanged('type')) {
                if ($plugin->isPaid()) {
                    $plugin->syncToSatis();
                } else {
                    $plugin->removeFromSatis();
                    $plugin->updateQuietly(['satis_synced_at' => null]);
                }
            }
        });

        static::deleting(function (Plugin $plugin): void {
            $plugin->removeFromSatis();

            resolve(OgImageService::class)->deleteForPlugin($plugin);
        });
    }

    /**
     * Create or update prices based on the plugin's tier.
     * Official plugins are included with Ultra, so they don't get an Ultra price.
     */
    public function syncPricesFromTier(): void
    {
        if ($this->tier === null) {
            return;
        }

        $tierPrices = $this->tier->getPrices();

        if ($this->isOfficial()) {
            unset($tierPrices[PriceTier::Ultra->value]);
        }

        foreach ($tierPrices as $priceTier => $amount) {
            $this->prices()->updateOrCreate(
                ['tier' => $priceTier],
                [
                    'amount' => $amount,
                    'currency' => 'USD',
                    'is_active' => true,
                ]
            );
        }
    }

    /**
     * @return BelongsTo<User, Plugin>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, Plugin>
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * @return HasMany<PluginActivity>
     */
    public function activities(): HasMany
    {
        return $this->hasMany(PluginActivity::class)->latest();
    }

    /**
     * The admin <-> developer conversation, oldest message first.
     *
     * @return HasMany<PluginActivity>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(PluginActivity::class)
            ->messages()
            ->oldest('id');
    }

    /**
     * @return BelongsTo<DeveloperAccount, Plugin>
     */
    public function developerAccount(): BelongsTo
    {
        return $this->belongsTo(DeveloperAccount::class);
    }

    /**
     * @return HasMany<PluginPrice>
     */
    public function prices(): HasMany
    {
        return $this->hasMany(PluginPrice::class);
    }

    /**
     * Get the active price, preferring the Regular tier for consistency.
     *
     * @return HasOne<PluginPrice>
     */
    public function activePrice(): HasOne
    {
        return $this->hasOne(PluginPrice::class)
            ->where('is_active', true)
            ->orderByRaw("CASE WHEN tier = 'regular' THEN 0 ELSE 1 END")
            ->latest();
    }

    /**
     * Get the best (lowest) active price for a user based on their eligible tiers.
     * Returns null if no price exists for the user's eligible tiers.
     * The regular price wins a tie, so a discounted tier only applies when it is actually cheaper.
     */
    public function getBestPriceForUser(?User $user): ?PluginPrice
    {
        // Get the lowest active price for the user's eligible tiers
        $bestPrice = $this->prices()
            ->active()
            ->forTiers($this->getEligiblePriceTiersFor($user))
            ->orderBy('amount', 'asc')
            ->orderByRaw("CASE WHEN tier = 'regular' THEN 0 ELSE 1 END")
            ->first();

        return $bestPrice;
    }

    /**
     * Get the price tiers a user can buy this plugin at.
     * Third-party plugins never offer subscriber or EAP discounts — only Ultra subscribers pay less.
     * Official plugins are included with Ultra, so they never use an Ultra price.
     *
     * @return array<PriceTier>
     */
    protected function getEligiblePriceTiersFor(?User $user): array
    {
        if (! $this->isOfficial()) {
            return $user?->hasActiveUltraSubscription()
                ? [PriceTier::Regular, PriceTier::Ultra]
                : [PriceTier::Regular];
        }

        $eligibleTiers = $user ? $user->getEligiblePriceTiers() : [PriceTier::Regular];

        return array_values(array_filter(
            $eligibleTiers,
            fn (PriceTier $tier): bool => $tier !== PriceTier::Ultra
        ));
    }

    /**
     * Check if a user has access to at least one price tier for this plugin.
     */
    public function hasAccessiblePriceFor(?User $user): bool
    {
        return $this->getBestPriceForUser($user) !== null;
    }

    /**
     * Get the regular (non-discounted) price for comparison display.
     */
    public function getRegularPrice(): ?PluginPrice
    {
        return $this->prices()
            ->active()
            ->forTier(PriceTier::Regular)
            ->first() ?? $this->activePrice;
    }

    /**
     * Get the discounted price Ultra subscribers pay for a paid third-party plugin.
     * Returns null if the plugin has no Ultra price, or it isn't lower than the regular price.
     */
    public function getUltraPrice(): ?PluginPrice
    {
        if (! $this->isPaid() || $this->isOfficial()) {
            return null;
        }

        $ultraPrice = $this->prices()
            ->active()
            ->forTier(PriceTier::Ultra)
            ->first();

        $regularPrice = $this->getRegularPrice();

        if (! $ultraPrice || ! $regularPrice || $ultraPrice->amount >= $regularPrice->amount) {
            return null;
        }

        return $ultraPrice;
    }

    /**
     * @return HasMany<PluginLicense>
     */
    public function licenses(): HasMany
    {
        return $this->hasMany(PluginLicense::class);
    }

    /**
     * @return HasMany<PluginRating>
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(PluginRating::class);
    }

    /**
     * @return HasMany<PluginReport>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(PluginReport::class);
    }

    /**
     * @return BelongsToMany<PluginBundle>
     */
    public function bundles(): BelongsToMany
    {
        return $this->belongsToMany(PluginBundle::class, 'bundle_plugin')
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    /**
     * Alias for bundles() - required by Filament's AttachAction.
     *
     * @return BelongsToMany<PluginBundle>
     */
    public function pluginBundles(): BelongsToMany
    {
        return $this->bundles();
    }

    /**
     * @return HasMany<PluginVersion>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(PluginVersion::class)->latest();
    }

    /**
     * @return HasOne<PluginVersion>
     */
    public function latestVersion(): HasOne
    {
        return $this->hasOne(PluginVersion::class)->where('is_packaged', true)->latest('published_at');
    }

    public function isPending(): bool
    {
        return $this->status === PluginStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->status === PluginStatus::Approved;
    }

    public function isDraft(): bool
    {
        return $this->status === PluginStatus::Draft;
    }

    public function isRejected(): bool
    {
        return $this->status === PluginStatus::Rejected;
    }

    public function isActive(): bool
    {
        return $this->is_active ?? true;
    }

    public function isFree(): bool
    {
        return $this->type === PluginType::Free;
    }

    public function isPaid(): bool
    {
        return $this->type === PluginType::Paid;
    }

    public function isFeatured(): bool
    {
        return $this->featured;
    }

    public function isOfficial(): bool
    {
        return $this->is_official ?? false;
    }

    public function worksInJump(): bool
    {
        return $this->works_in_jump ?? false;
    }

    /**
     * The lowest NativePHP Mobile release the plugin works with in each major version
     * it supports, keyed by major version, oldest first: [3 => '3.2.1', 4 => '4.0'].
     *
     * @return array<int, string>
     */
    public function supportedMobileVersions(): array
    {
        $versions = $this->mobile_versions ?? [];

        ksort($versions);

        return $versions;
    }

    /**
     * The version of the mobile package a composer.json asks for, under either
     * of its names.
     *
     * @param  array<string, mixed>|null  $composerData
     */
    public static function mobileConstraint(?array $composerData): mixed
    {
        return $composerData['require']['supernative/mobile']
            ?? $composerData['require']['nativephp/mobile']
            ?? null;
    }

    /**
     * Work out from a composer.json which NativePHP Mobile versions a plugin supports,
     * shaped like supportedMobileVersions(). Null if it doesn't require the mobile package
     * or allows none of the major versions in config('plugins.mobile_major_versions').
     *
     * @param  array<string, mixed>|null  $composerData
     * @return array<int, string>|null
     */
    public static function mobileVersionsFromComposer(?array $composerData): ?array
    {
        $constraint = self::mobileConstraint($composerData);

        if (! is_string($constraint)) {
            return null;
        }

        return ComposerConstraint::lowestVersionsByMajor($constraint, config('plugins.mobile_major_versions', [])) ?: null;
    }

    public function isSatisSynced(): bool
    {
        return $this->satis_synced_at !== null;
    }

    /**
     * Queue a satis build so the plugin is installable via Composer.
     *
     * Paid plugins are ingested from submission onwards, not from approval, so
     * that reviewers can install and test them while the plugin is pending.
     */
    public function syncToSatis(): void
    {
        if (! $this->isPaid()) {
            return;
        }

        SyncPluginReleases::dispatch($this);
    }

    /**
     * Queue a satis build of the plugin's repo as it stands.
     *
     * Unlike syncToSatis() this doesn't re-sync releases from GitHub, it only
     * rebuilds. The build waits a minute so a burst of pushes can share one.
     * Free plugins are skipped, since building one would put it in satis.
     * Drafts are skipped too, because plugins enter satis on submission.
     */
    public function queueSatisRebuild(): void
    {
        if (! $this->isPaid() || $this->isDraft()) {
            return;
        }

        BuildPluginInSatis::dispatch($this)->delay(now()->addMinute());
    }

    /**
     * Queue the plugin's removal from satis.
     *
     * Composer gives a custom repository precedence over Packagist, so a plugin
     * left in satis after it stops being paid would keep shadowing the public
     * package metadata.
     */
    public function removeFromSatis(): void
    {
        if (! $this->name) {
            return;
        }

        RemovePluginFromSatis::dispatch($this->name);
    }

    /**
     * Check if all required review checks have passed.
     * A plugin cannot be approved until these checks pass.
     */
    public function passesRequiredReviewChecks(): bool
    {
        $checks = $this->review_checks;

        if (! $checks) {
            return false;
        }

        return ! empty($checks['has_license_file'])
            && ! empty($checks['has_release_version'])
            && $this->webhook_installed
            && $this->meetsDemoVideoRequirement();
    }

    /**
     * The developer has linked a supported demo video and confirmed it shows the plugin working.
     */
    public function hasDemoVideo(): bool
    {
        return $this->demoVideo() !== null && $this->demo_video_attested_at !== null;
    }

    /**
     * Plugins first submitted for review before demo videos became a requirement
     * (#534) are grandfathered in and can be approved without one.
     */
    public function requiresDemoVideo(): bool
    {
        $firstSubmittedAt = $this->firstSubmittedAt();

        return $firstSubmittedAt === null
            || $firstSubmittedAt->gte(Carbon::parse(self::DEMO_VIDEO_REQUIRED_FROM, 'UTC'));
    }

    public function meetsDemoVideoRequirement(): bool
    {
        return $this->hasDemoVideo() || ! $this->requiresDemoVideo();
    }

    /**
     * When the plugin was first sent for review. Plugins that left draft before
     * submissions were logged as activity fall back to when they were created.
     */
    public function firstSubmittedAt(): ?Carbon
    {
        $submittedAt = $this->activities()
            ->reorder()
            ->where('type', PluginActivityType::Submitted)
            ->oldest()
            ->value('created_at');

        if ($submittedAt !== null) {
            return Carbon::parse($submittedAt);
        }

        return $this->status === PluginStatus::Draft ? null : $this->created_at;
    }

    public function demoVideo(): ?DemoVideo
    {
        return DemoVideo::fromUrl($this->demo_video_url);
    }

    /**
     * Whether the demo video should be embedded on the public listing (admin-controlled).
     */
    public function showsDemoVideoPublicly(): bool
    {
        return $this->show_demo_video && $this->demoVideo() !== null;
    }

    /**
     * Get the list of failing required review checks.
     *
     * @return array<int, string>
     */
    public function getFailingRequiredChecks(): array
    {
        $checks = $this->review_checks;
        $failing = [];

        if (empty($checks['has_license_file'])) {
            $failing[] = 'License file (LICENSE or LICENSE.md)';
        }

        if (empty($checks['has_release_version'])) {
            $failing[] = 'Release version (GitHub release or tag)';
        }

        if (! $this->webhook_installed) {
            $failing[] = 'Webhook configured';
        }

        if (! $this->meetsDemoVideoRequirement()) {
            $failing[] = 'Demo video showing the plugin working';
        }

        return $failing;
    }

    /**
     * @param  Builder<Plugin>  $query
     * @return Builder<Plugin>
     */
    #[Scope]
    protected function approved(Builder $query): Builder
    {
        return $query->where('status', PluginStatus::Approved)
            ->where('is_active', true);
    }

    /**
     * @param  Builder<Plugin>  $query
     * @return Builder<Plugin>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<Plugin>  $query
     * @return Builder<Plugin>
     */
    #[Scope]
    protected function featured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    /**
     * Approved plugins that have not yet been included in an emailed "new plugins" digest.
     *
     * @param  Builder<Plugin>  $query
     * @return Builder<Plugin>
     */
    #[Scope]
    protected function pendingNewPluginNotification(Builder $query): Builder
    {
        return $query->where('status', PluginStatus::Approved)
            ->whereNull('new_plugin_notified_at');
    }

    /**
     * Plugins that aren't in any category yet.
     *
     * @param  Builder<Plugin>  $query
     * @return Builder<Plugin>
     */
    #[Scope]
    protected function uncategorized(Builder $query): Builder
    {
        return $query->where(fn (Builder $query): Builder => $query
            ->whereNull('categories')
            ->orWhereJsonLength('categories', 0));
    }

    /**
     * Plugins whose composer.json allows a release of the given NativePHP Mobile major version.
     *
     * @param  Builder<Plugin>  $query
     * @return Builder<Plugin>
     */
    #[Scope]
    protected function supportsMobileVersion(Builder $query, int $majorVersion): Builder
    {
        return $query->whereJsonContainsKey("mobile_versions->{$majorVersion}");
    }

    /**
     * The categories Jev suggested for this plugin, likeliest first.
     *
     * @return Collection<int, PluginCategory>
     */
    public function suggestedCategories(): Collection
    {
        return collect($this->category_suggestions)
            ->sortDesc()
            ->keys()
            ->map(fn (string $category): ?PluginCategory => PluginCategory::tryFrom($category))
            ->filter()
            ->values();
    }

    /**
     * Whether applying Jev's suggestions would change the plugin's categories.
     */
    public function hasUnappliedCategorySuggestions(): bool
    {
        $suggested = $this->suggestedCategories()->map->value->sort()->values()->all();
        $current = collect($this->categories)->map->value->sort()->values()->all();

        return $suggested !== [] && $suggested !== $current;
    }

    /**
     * Put the plugin in the categories Jev suggested, and only those.
     */
    public function applySuggestedCategories(): void
    {
        $this->update(['categories' => $this->suggestedCategories()]);
    }

    public function getPackagistUrl(): string
    {
        return "https://packagist.org/packages/{$this->name}";
    }

    public function getGithubUrl(): ?string
    {
        return $this->repository_url;
    }

    public function getWebhookUrl(): ?string
    {
        if (! $this->webhook_secret) {
            return null;
        }

        return route('webhooks.plugins', $this->webhook_secret);
    }

    public function getLogoUrl(): ?string
    {
        if (! $this->logo_path) {
            return null;
        }

        return asset('storage/'.$this->logo_path);
    }

    public function hasLogo(): bool
    {
        return $this->logo_path !== null;
    }

    public function hasGradientIcon(): bool
    {
        return $this->icon_gradient !== null && $this->icon_name !== null;
    }

    public function hasCustomIcon(): bool
    {
        return $this->hasLogo() || $this->hasGradientIcon();
    }

    /**
     * The Heroicon used when a plugin has no icon, or an unrecognised one.
     */
    public const DEFAULT_ICON_NAME = 'cube';

    /**
     * When #534 made a demo video required for review (UTC).
     */
    public const DEMO_VIDEO_REQUIRED_FROM = '2026-09-25 16:23:52';

    /**
     * Whether the given name matches an outline Heroicon we can actually render.
     *
     * Icon names are free text typed in by developers, so they regularly don't
     * exist (e.g. "image" instead of "photo", or "location" instead of "map-pin").
     */
    public static function isValidIconName(?string $iconName): bool
    {
        if ($iconName === null || preg_match('/^[a-z0-9-]+$/', $iconName) !== 1) {
            return false;
        }

        try {
            app(IconFactory::class)->svg('heroicon-o-'.$iconName);
        } catch (SvgNotFound) {
            return false;
        }

        return true;
    }

    /**
     * The Blade component name for this plugin's gradient icon.
     *
     * Always resolvable: an unknown icon name would otherwise throw out of
     * `<x-dynamic-component>` and take down the whole page.
     */
    public function getIconComponent(): string
    {
        $iconName = self::isValidIconName($this->icon_name)
            ? $this->icon_name
            : self::DEFAULT_ICON_NAME;

        return 'heroicon-o-'.$iconName;
    }

    /**
     * Available gradient presets for plugin icons.
     *
     * @return array<string, string>
     */
    public static function gradientPresets(): array
    {
        return [
            'indigo-purple' => 'from-indigo-500 to-purple-600',
            'blue-cyan' => 'from-blue-500 to-cyan-500',
            'green-emerald' => 'from-green-500 to-emerald-600',
            'orange-red' => 'from-orange-500 to-red-600',
            'pink-rose' => 'from-pink-500 to-rose-600',
            'violet-fuchsia' => 'from-violet-500 to-fuchsia-600',
            'amber-yellow' => 'from-amber-500 to-yellow-500',
            'slate-gray' => 'from-slate-600 to-gray-700',
        ];
    }

    public function getGradientClasses(): string
    {
        $presets = self::gradientPresets();

        return $presets[$this->icon_gradient] ?? $presets['indigo-purple'];
    }

    /**
     * Reserved namespaces that can only be used by admin users.
     */
    public const RESERVED_NAMESPACES = [
        'native',
        ...self::OFFICIAL_VENDORS,
        'bifrost',
    ];

    /**
     * Get the vendor namespace from the package name.
     * e.g., "acme/my-plugin" returns "acme"
     */
    public function getVendorNamespace(): ?string
    {
        if (! $this->name) {
            return null;
        }

        $parts = explode('/', $this->name);

        return $parts[0] ?? null;
    }

    /**
     * Check if a namespace is reserved (admin-only).
     */
    public static function isReservedNamespace(string $namespace): bool
    {
        return in_array(strtolower($namespace), self::RESERVED_NAMESPACES, true);
    }

    /**
     * Check if a vendor namespace is available for a given user.
     * Returns true if the namespace is not claimed by another user
     * and is not a reserved namespace (unless user is admin).
     */
    public static function isNamespaceAvailableForUser(string $namespace, int $userId): bool
    {
        $user = User::find($userId);

        // Reserved namespaces are only available to admins
        if (self::isReservedNamespace($namespace)) {
            return $user && $user->isAdmin();
        }

        // Check if namespace is already claimed by another user
        return ! static::where('name', 'like', $namespace.'/%')
            ->where('user_id', '!=', $userId)
            ->exists();
    }

    /**
     * Get the user who owns a particular namespace.
     */
    public static function getNamespaceOwner(string $namespace): ?User
    {
        $plugin = static::where('name', 'like', $namespace.'/%')
            ->first();

        return $plugin?->user;
    }

    public function getLicense(): ?string
    {
        return $this->composer_data['license'] ?? null;
    }

    public function getLicenseUrl(): ?string
    {
        return $this->getRepositoryFileUrl('LICENSE');
    }

    /**
     * Whether we host the license agreement for this plugin ourselves.
     */
    public function hasLicensePage(): bool
    {
        return $this->isPaid() && filled($this->license_html);
    }

    /**
     * Build a URL to a file at the root of the plugin's repository.
     */
    public function getRepositoryFileUrl(string $path): ?string
    {
        $repoInfo = $this->getRepositoryOwnerAndName();

        if (! $repoInfo) {
            return null;
        }

        return "https://github.com/{$repoInfo['owner']}/{$repoInfo['repo']}/blob/main/".ltrim($path, '/');
    }

    /**
     * The README, with links to the plugin's license file pointed at our license page.
     */
    protected function renderedReadmeHtml(): Attribute
    {
        return Attribute::make(get: fn () => $this->readme_html
            ? PluginReadme::rewriteLicenseLinks($this->readme_html, $this)
            : $this->readme_html);
    }

    public function generateWebhookSecret(): string
    {
        $secret = bin2hex(random_bytes(32));

        $this->update(['webhook_secret' => $secret]);

        return $secret;
    }

    /**
     * Whether the owner's GitHub App installation covers this repository, in which case the app
     * delivers push and release events for it and no per-repository webhook is needed.
     */
    public function isReachableViaGitHubApp(): bool
    {
        $repo = $this->getRepositoryOwnerAndName();

        if (! $repo || ! $this->user?->isUsingGitHubApp()) {
            return false;
        }

        return app(GitHubAppService::class)->findInstallationForRepo($this->user, $repo['owner'], $repo['repo']) !== null;
    }

    /**
     * Claim a GitHub release event, so each published release is only synced once. GitHub sends
     * created, published and released for a single publish, and a repository the GitHub App covers
     * can still have its old per-repository webhook, which delivers every event a second time. Only
     * the first published event for each release gets through.
     *
     * @param  array<string, mixed>  $payload
     */
    public function claimReleaseEvent(array $payload): bool
    {
        $releaseId = $payload['release']['id'] ?? null;

        if (($payload['action'] ?? null) !== 'published' || ! $releaseId) {
            return false;
        }

        return Cache::add("plugin_{$this->id}_published_release_{$releaseId}", true, now()->addHour());
    }

    public function getRepositoryOwnerAndName(): ?array
    {
        if (! $this->repository_url) {
            return null;
        }

        $path = parse_url($this->repository_url, PHP_URL_PATH);
        $parts = array_values(array_filter(explode('/', trim($path, '/'))));

        if (count($parts) < 2) {
            return null;
        }

        return [
            'owner' => $parts[0],
            'repo' => str_replace('.git', '', $parts[1]),
        ];
    }

    public function getIssuesUrl(): ?string
    {
        if (! $this->repository_url || ! str_contains($this->repository_url, 'github.com')) {
            return null;
        }

        $repoInfo = $this->getRepositoryOwnerAndName();

        if (! $repoInfo) {
            return null;
        }

        return "https://github.com/{$repoInfo['owner']}/{$repoInfo['repo']}/issues";
    }

    public function approve(int $approvedById): void
    {
        $previousStatus = $this->status;
        $isFirstApproval = $this->approved_at === null;

        $this->update([
            'status' => PluginStatus::Approved,
            'approved_at' => now(),
            'approved_by' => $approvedById,
            'rejection_reason' => null,
        ]);

        $this->recordActivity(
            PluginActivityType::Approved,
            $previousStatus,
            PluginStatus::Approved,
            null,
            $approvedById
        );

        $this->user->notify(new PluginApproved($this));

        if ($isFirstApproval) {
            SendNewPluginNotifications::dispatch($this);
        }

        resolve(PluginSyncService::class)->sync($this);

        $this->syncToSatis();
    }

    public function reject(string $reason, int $rejectedById): void
    {
        $previousStatus = $this->status;

        $this->update([
            'status' => PluginStatus::Rejected,
            'rejection_reason' => $reason,
            'approved_at' => null,
            'approved_by' => $rejectedById,
        ]);

        $this->recordActivity(
            PluginActivityType::Rejected,
            $previousStatus,
            PluginStatus::Rejected,
            $reason,
            $rejectedById
        );

        $this->user->notify(new PluginRejected($this));
    }

    public function resubmit(): void
    {
        $previousStatus = $this->status;

        $this->update([
            'status' => PluginStatus::Pending,
            'rejection_reason' => null,
            'approved_at' => null,
            'approved_by' => null,
        ]);

        $this->recordActivity(
            PluginActivityType::Resubmitted,
            $previousStatus,
            PluginStatus::Pending,
            null,
            $this->user_id
        );
    }

    /**
     * Submit a draft plugin for review (Draft → Pending).
     * Logs Resubmitted if previously rejected, otherwise Submitted.
     */
    public function submit(): void
    {
        $previousStatus = $this->status;

        $wasRejected = $this->activities()
            ->where('type', PluginActivityType::Rejected)
            ->exists();

        $this->update([
            'status' => PluginStatus::Pending,
            'rejection_reason' => null,
            'approved_at' => null,
            'approved_by' => null,
        ]);

        $this->recordActivity(
            $wasRejected ? PluginActivityType::Resubmitted : PluginActivityType::Submitted,
            $previousStatus,
            PluginStatus::Pending,
            null,
            $this->user_id
        );

        $this->syncToSatis();

        SuggestPluginCategories::dispatch($this);
    }

    /**
     * Withdraw a pending plugin back to draft (Pending → Draft).
     */
    public function withdraw(): void
    {
        $previousStatus = $this->status;

        $this->update([
            'status' => PluginStatus::Draft,
        ]);

        $this->recordActivity(
            PluginActivityType::Withdrawn,
            $previousStatus,
            PluginStatus::Draft,
            null,
            $this->user_id
        );
    }

    /**
     * Return a rejected plugin to draft for editing (Rejected → Draft).
     */
    public function returnToDraft(): void
    {
        $previousStatus = $this->status;

        $this->update([
            'status' => PluginStatus::Draft,
        ]);

        $this->recordActivity(
            PluginActivityType::ReturnedToDraft,
            $previousStatus,
            PluginStatus::Draft,
            null,
            $this->user_id
        );
    }

    /**
     * Send an ad-hoc message from the Marketplace admins to the plugin's developer.
     *
     * The message body is only ever surfaced in-app; the developer is emailed a
     * content-free nudge to log in and read it.
     */
    public function messageDeveloper(string $message, ?int $causerId = null): PluginActivity
    {
        $activity = $this->activities()->create([
            'type' => PluginActivityType::MessageToDeveloper,
            'from_status' => null,
            'to_status' => $this->status->value,
            'note' => $message,
            'causer_id' => $causerId,
        ]);

        $this->user->notify(new PluginMessageReceived($this));

        return $activity;
    }

    /**
     * Record a developer's reply to the Marketplace admins and notify them by email.
     */
    public function messageAdmins(string $message, ?int $causerId = null): PluginActivity
    {
        $activity = $this->activities()->create([
            'type' => PluginActivityType::MessageFromDeveloper,
            'from_status' => null,
            'to_status' => $this->status->value,
            'note' => $message,
            'causer_id' => $causerId ?? $this->user_id,
        ]);

        Notification::route('mail', [config('mail.support_address'), config('mail.marketplace_address')])
            ->notify(new PluginDeveloperReplied($this, $activity));

        return $activity;
    }

    public function recalculateRating(): void
    {
        $this->update([
            'rating_count' => $this->ratings()->count(),
            'rating_average' => $this->ratings()->avg('rating'),
        ]);
    }

    public function updateDescription(string $description, int $updatedById): void
    {
        $oldDescription = $this->description;

        $this->update([
            'description' => $description,
        ]);

        $this->activities()->create([
            'type' => PluginActivityType::DescriptionUpdated,
            'from_status' => $this->status->value,
            'to_status' => $this->status->value,
            'note' => $oldDescription ? "Changed from: {$oldDescription}" : 'Initial description set',
            'causer_id' => $updatedById,
        ]);
    }

    protected function recordActivity(
        PluginActivityType $type,
        ?PluginStatus $fromStatus,
        PluginStatus $toStatus,
        ?string $note,
        ?int $causerId
    ): void {
        $this->activities()->create([
            'type' => $type,
            'from_status' => $fromStatus?->value,
            'to_status' => $toStatus->value,
            'note' => $note,
            'causer_id' => $causerId,
        ]);
    }

    protected function casts(): array
    {
        return [
            'status' => PluginStatus::class,
            'type' => PluginType::class,
            'tier' => PluginTier::class,
            'categories' => AsEnumCollection::of(PluginCategory::class),
            'category_suggestions' => 'array',
            'approved_at' => 'datetime',
            'new_plugin_notified_at' => 'datetime',
            'featured' => 'boolean',
            'is_active' => 'boolean',
            'is_official' => 'boolean',
            'works_in_jump' => 'boolean',
            'mobile_versions' => 'array',
            'composer_data' => 'array',
            'nativephp_data' => 'array',
            'last_synced_at' => 'datetime',
            'satis_synced_at' => 'datetime',
            'webhook_installed' => 'boolean',
            'review_checks' => 'array',
            'reviewed_at' => 'datetime',
            'demo_video_attested_at' => 'datetime',
            'show_demo_video' => 'boolean',
            'rating_average' => 'decimal:2',
            'rating_count' => 'integer',
        ];
    }
}
