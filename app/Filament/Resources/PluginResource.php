<?php

namespace App\Filament\Resources;

use App\Enums\PluginCategory;
use App\Enums\PluginStatus;
use App\Enums\PluginTier;
use App\Enums\PluginType;
use App\Filament\Resources\PluginResource\Pages;
use App\Filament\Resources\PluginResource\RelationManagers;
use App\Jobs\ReviewPluginRepository;
use App\Jobs\SuggestPluginCategories;
use App\Jobs\SyncPlugin;
use App\Models\Plugin;
use App\Models\PluginLicense;
use App\Models\User;
use App\Notifications\PluginGranted;
use App\Notifications\PluginReviewChecksIncomplete;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\HtmlString;
use Throwable;

class PluginResource extends Resource
{
    protected static ?string $model = Plugin::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-puzzle-piece';

    protected static ?string $navigationLabel = 'Plugins';

    protected static \UnitEnum|string|null $navigationGroup = 'Products';

    protected static ?int $navigationSort = 1;

    protected static ?string $pluralModelLabel = 'Plugins';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->inlineLabel()
            ->columns(1)
            ->schema([
                Schemas\Components\Section::make('Plugin Details')
                    ->inlineLabel()
                    ->columns(1)
                    ->schema([
                        Forms\Components\Placeholder::make('logo_preview')
                            ->label('Logo')
                            ->content(fn (?Plugin $record) => $record?->hasLogo()
                                ? new HtmlString('<img src="'.e($record->getLogoUrl()).'" alt="Logo" style="max-width: 256px; max-height: 256px; border-radius: 0.5rem; object-fit: cover;" />')
                                : 'No logo')
                            ->visible(fn (?Plugin $record) => $record !== null),

                        Forms\Components\TextInput::make('display_name')
                            ->label('Display Name'),

                        Forms\Components\Textarea::make('description')
                            ->label('Description'),

                        Forms\Components\Select::make('type')
                            ->options(PluginType::class)
                            ->disabled(fn (?Plugin $record): bool => static::cannotChangePricing($record)),

                        Forms\Components\Select::make('tier')
                            ->options(PluginTier::class)
                            ->placeholder('No tier')
                            ->helperText('Set pricing tier for paid plugins')
                            ->disabled(fn (?Plugin $record): bool => static::cannotChangePricing($record)),

                        Forms\Components\Placeholder::make('name')
                            ->label('Composer Package Name')
                            ->content(function (?Plugin $record) {
                                if (! $record?->name) {
                                    return '-';
                                }

                                if ($record->isFree()) {
                                    return new HtmlString('<a href="'.e($record->getPackagistUrl()).'" target="_blank" rel="noopener noreferrer" class="text-primary-600 hover:underline">'.e($record->name).' ↗</a>');
                                }

                                return $record->name;
                            }),

                        Forms\Components\Placeholder::make('repository_url')
                            ->label('Repository URL')
                            ->content(fn (?Plugin $record) => $record?->repository_url
                                ? new HtmlString('<a href="'.e($record->repository_url).'" target="_blank" rel="noopener noreferrer" class="text-primary-600 hover:underline">'.e($record->repository_url).' ↗</a>')
                                : '-')
                            ->visible(fn (?Plugin $record) => ! ($record?->isPaid() && ! $record?->isOfficial())),

                        Forms\Components\Placeholder::make('license_type')
                            ->label('License')
                            ->content(function (?Plugin $record) {
                                $license = $record?->getLicense();

                                if (! $license) {
                                    return '-';
                                }

                                $url = $record->isPaid()
                                    ? route('plugins.license', $record->routeParams())
                                    : $record->getLicenseUrl();

                                if ($url) {
                                    return new HtmlString('<a href="'.e($url).'" target="_blank" rel="noopener noreferrer" class="text-primary-600 hover:underline">'.e($license).' ↗</a>');
                                }

                                return $license;
                            })
                            ->visible(fn (?Plugin $record) => $record !== null),

                        Forms\Components\Toggle::make('is_official')
                            ->label('Official (First-Party)')
                            ->helperText('Official plugins are free for Ultra subscribers'),

                        Forms\Components\Toggle::make('featured'),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active'),

                        Forms\Components\Toggle::make('works_in_jump')
                            ->label('Works in Jump')
                            ->helperText('Show a badge indicating this plugin runs in the Jump preview app (i.e. it ships no custom native code)'),
                    ]),

                Schemas\Components\Section::make('Categories')
                    ->key('categories-section')
                    ->inlineLabel()
                    ->columns(1)
                    ->schema([
                        Forms\Components\CheckboxList::make('categories')
                            ->options(collect(PluginCategory::cases())->mapWithKeys(
                                fn (PluginCategory $category): array => [$category->value => $category->label()]
                            ))
                            ->columns(4),

                        Forms\Components\Placeholder::make('category_suggestions_display')
                            ->label('Jev suggests')
                            ->content(fn (?Plugin $record): string => match (true) {
                                $record?->category_suggestions === null => 'Not asked yet',
                                $record->suggestedCategories()->isEmpty() => 'No category is a confident fit',
                                default => $record->suggestedCategories()
                                    ->map(fn (PluginCategory $category): string => sprintf('%s (%d%%)', $category->label(), round($record->category_suggestions[$category->value] * 100)))
                                    ->join(', '),
                            }),
                    ])
                    ->headerActions([
                        Action::make('suggestCategories')
                            ->label(fn (?Plugin $record): string => $record?->category_suggestions === null ? 'Ask Jev' : 'Ask Jev again')
                            ->icon('heroicon-o-sparkles')
                            ->color('gray')
                            ->action(function (Plugin $record): void {
                                try {
                                    (new SuggestPluginCategories($record))->handle();
                                } catch (Throwable $exception) {
                                    report($exception);

                                    Notification::make()
                                        ->title('Jev couldn\'t suggest categories')
                                        ->body($exception->getMessage())
                                        ->danger()
                                        ->send();

                                    return;
                                }

                                $suggestions = $record->suggestedCategories();

                                Notification::make()
                                    ->title($suggestions->isEmpty()
                                        ? 'Jev isn\'t confident about any category'
                                        : 'Jev suggests '.$suggestions->map->label()->join(', ', ' and '))
                                    ->status($suggestions->isEmpty() ? 'warning' : 'success')
                                    ->send();
                            }),

                        Action::make('applySuggestedCategories')
                            ->label('Apply suggestions')
                            ->icon('heroicon-o-check')
                            ->color('success')
                            ->visible(fn (?Plugin $record): bool => (bool) $record?->hasUnappliedCategorySuggestions())
                            ->action(function (Plugin $record, Set $set): void {
                                $record->applySuggestedCategories();

                                $set('categories', $record->categories->map->value->all());

                                Notification::make()
                                    ->title('Categories applied')
                                    ->body('This plugin is now in '.$record->categories->map->label()->join(', ', ' and ').'.')
                                    ->success()
                                    ->send();
                            }),
                    ])
                    ->visible(fn (?Plugin $record) => $record !== null),

                Schemas\Components\Section::make('Review Checks')
                    ->inlineLabel()
                    ->columns(1)
                    ->schema([
                        Forms\Components\Placeholder::make('reviewed_at_display')
                            ->label('Last Reviewed')
                            ->content(fn (?Plugin $record) => $record?->reviewed_at?->diffForHumans() ?? 'Never'),

                        Forms\Components\Placeholder::make('review_license')
                            ->label('License File (required)')
                            ->content(fn (?Plugin $record) => ($record?->review_checks['has_license_file'] ?? false) ? '✅ Found' : '❌ Missing'),

                        Forms\Components\Placeholder::make('review_release')
                            ->label('Release Version (required)')
                            ->content(fn (?Plugin $record) => ($record?->review_checks['has_release_version'] ?? false)
                                ? '✅ '.($record->review_checks['release_version'] ?? '')
                                : '❌ Missing'),

                        Forms\Components\Placeholder::make('review_webhook')
                            ->label('Webhook Configured (required)')
                            ->content(fn (?Plugin $record) => $record?->webhook_installed ? '✅ Configured' : '❌ Not configured'),

                        Forms\Components\Placeholder::make('review_demo_video')
                            ->label('Demo Video (required)')
                            ->content(fn (?Plugin $record) => match (true) {
                                $record?->hasDemoVideo() => '✅ '.$record->demoVideo()->providerLabel().' — attested '.$record->demo_video_attested_at->diffForHumans(),
                                $record?->requiresDemoVideo() === false => '✅ Not required — submitted before demo videos were required',
                                $record?->demoVideo() !== null => '❌ Not attested by developer',
                                default => '❌ Missing',
                            }),

                        Forms\Components\Placeholder::make('review_ios')
                            ->label('iOS Support')
                            ->content(fn (?Plugin $record) => ($record?->review_checks['supports_ios'] ?? false) ? '✅ Found' : '❌ Missing'),

                        Forms\Components\Placeholder::make('review_android')
                            ->label('Android Support')
                            ->content(fn (?Plugin $record) => ($record?->review_checks['supports_android'] ?? false) ? '✅ Found' : '❌ Missing'),

                        Forms\Components\Placeholder::make('review_js')
                            ->label('JS Support')
                            ->content(fn (?Plugin $record) => ($record?->review_checks['supports_js'] ?? false) ? '✅ Found' : '❌ Missing'),

                        Forms\Components\Placeholder::make('review_sdk')
                            ->label('Requires nativephp/mobile')
                            ->content(fn (?Plugin $record) => ($record?->review_checks['requires_mobile_sdk'] ?? false)
                                ? '✅ '.($record->review_checks['mobile_sdk_constraint'] ?? '')
                                : '❌ Missing'),

                        Forms\Components\Placeholder::make('review_ios_min_version')
                            ->label('iOS min_version')
                            ->content(fn (?Plugin $record) => ($record?->review_checks['has_ios_min_version'] ?? false)
                                ? '✅ '.($record->review_checks['ios_min_version'] ?? '')
                                : '❌ Missing'),

                        Forms\Components\Placeholder::make('review_android_min_version')
                            ->label('Android min_version')
                            ->content(fn (?Plugin $record) => ($record?->review_checks['has_android_min_version'] ?? false)
                                ? '✅ '.($record->review_checks['android_min_version'] ?? '')
                                : '❌ Missing'),
                    ])
                    ->headerActions([
                        Action::make('emailReviewChecks')
                            ->authorize('messageDeveloper')
                            ->label('Email Developer')
                            ->icon('heroicon-o-envelope')
                            ->color('warning')
                            ->requiresConfirmation()
                            ->modalHeading('Email Review Check Results')
                            ->modalDescription(fn (?Plugin $record): ?string => $record
                                ? "This will email {$record->user->email} with the passing and failing review checks for '{$record->name}', including links to the relevant docs."
                                : null)
                            ->action(function (?Plugin $record): void {
                                if (! $record) {
                                    return;
                                }

                                $record->user->notify(new PluginReviewChecksIncomplete($record));

                                Notification::make()
                                    ->title('Email sent')
                                    ->body("Review check results emailed to {$record->user->email}.")
                                    ->success()
                                    ->send();
                            }),
                    ])
                    ->visible(fn (?Plugin $record) => $record?->review_checks !== null),

                Schemas\Components\Section::make('Developer Submission Details')
                    ->inlineLabel()
                    ->columns(1)
                    ->schema([
                        Forms\Components\Placeholder::make('support_channel_display')
                            ->label('Support Channel')
                            ->content(fn (?Plugin $record) => $record?->support_channel ?? 'Not provided'),

                        Forms\Components\Placeholder::make('notes_display')
                            ->label('Notes')
                            ->content(fn (?Plugin $record) => $record?->notes ?? 'Not provided'),

                        Forms\Components\Placeholder::make('demo_video_display')
                            ->label('Demo Video')
                            ->content(function (?Plugin $record) {
                                $video = $record?->demoVideo();

                                if (! $video) {
                                    return 'Not provided';
                                }

                                return new HtmlString(
                                    '<div style="max-width: 640px;">'
                                    .'<div style="position: relative; padding-top: 56.25%; border-radius: 0.5rem; overflow: hidden;">'
                                    .'<iframe src="'.e($video->embedUrl()).'" title="Demo video" style="position: absolute; inset: 0; width: 100%; height: 100%; border: 0;" loading="lazy" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>'
                                    .'</div>'
                                    .'<a href="'.e($video->url).'" target="_blank" rel="noopener noreferrer" class="text-primary-600 hover:underline">Open on '.e($video->providerLabel()).' ↗</a>'
                                    .'</div>'
                                );
                            }),

                        Forms\Components\Toggle::make('show_demo_video')
                            ->label('Show demo video on listing')
                            ->helperText('Off by default. Only enable once you have watched the video and are happy with its quality.')
                            ->disabled(fn (?Plugin $record) => $record?->demoVideo() === null),
                    ])
                    ->visible(fn (?Plugin $record) => $record !== null),

                Schemas\Components\Section::make('Submission Info')
                    ->inlineLabel()
                    ->columns(1)
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'email')
                            ->searchable()
                            ->preload()
                            ->suffixAction(
                                Action::make('viewUser')
                                    ->label('Go to User')
                                    ->icon('heroicon-o-arrow-top-right-on-square')
                                    ->url(fn (?Plugin $record) => $record?->user_id
                                        ? UserResource::getUrl('edit', ['record' => $record->user_id])
                                        : null)
                                    ->openUrlInNewTab()
                                    ->visible(fn (?Plugin $record) => $record?->user !== null && UserResource::can('update', $record->user)),
                            ),

                        Forms\Components\Placeholder::make('created_at')
                            ->label('Submitted At')
                            ->content(fn (?Plugin $record) => $record?->created_at?->format('M j, Y g:i A') ?? '-'),

                        Forms\Components\Select::make('approved_by')
                            ->relationship('approvedBy', 'email')

                            ->visible(fn (?Plugin $record) => $record?->approved_by !== null),

                        Forms\Components\DateTimePicker::make('approved_at')

                            ->visible(fn (?Plugin $record) => $record?->approved_at !== null),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount([
                'reports as open_reports_count' => fn (Builder $query): Builder => $query->open(),
            ]))
            ->columns([
                Tables\Columns\ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(fn () => 'https://ui-avatars.com/api/?name=P&color=7C3AED&background=EDE9FE')
                    ->size(40)
                    ->toggleable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Package Name')
                    ->searchable()
                    ->sortable()
                    ->fontFamily('mono')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (PluginType $state): string => match ($state) {
                        PluginType::Free => 'gray',
                        PluginType::Paid => 'success',
                    })
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('tier')
                    ->badge()
                    ->color(fn (?PluginTier $state): string => $state?->color() ?? 'gray')
                    ->sortable()
                    ->placeholder('-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Submitted By')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (PluginStatus $state): string => match ($state) {
                        PluginStatus::Draft => 'gray',
                        PluginStatus::Pending => 'warning',
                        PluginStatus::Approved => 'success',
                        PluginStatus::Rejected => 'danger',
                    })
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('open_reports_count')
                    ->label('Reports')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'danger' : 'gray')
                    ->sortable(),

                Tables\Columns\TextColumn::make('mobile_min_version')
                    ->label('Mobile SDK')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\ToggleColumn::make('is_official')
                    ->label('Official')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\ToggleColumn::make('featured')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\ToggleColumn::make('works_in_jump')
                    ->label('Jump')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('reviewed_at')
                    ->label('Reviewed')
                    ->boolean()
                    ->getStateUsing(fn (Plugin $record): bool => $record->reviewed_at !== null)
                    ->tooltip(fn (Plugin $record): ?string => $record->reviewed_at?->diffForHumans())
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('satis_synced_at')
                    ->label('Satis')
                    ->boolean()
                    ->getStateUsing(fn (Plugin $record): bool => $record->isSatisSynced())
                    ->tooltip(fn (Plugin $record): ?string => $record->satis_synced_at?->diffForHumans())
                    ->visible(fn (): bool => true)
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('approved_at')
                    ->label('Approved')
                    ->dateTime()
                    ->placeholder('-')
                    ->sortable()
                    ->toggleable(),
            ])
            ->reorderableColumns()
            ->filters([
                Tables\Filters\Filter::make('drafts')
                    ->schema([
                        Forms\Components\Checkbox::make('show_drafts')
                            ->label('Show drafts'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => ($data['show_drafts'] ?? false)
                        ? $query
                        : $query->where('status', '!=', PluginStatus::Draft)
                    )
                    ->indicateUsing(fn (array $data): array => ($data['show_drafts'] ?? false)
                        ? ['show_drafts' => 'Showing drafts']
                        : []
                    ),
                Tables\Filters\SelectFilter::make('type')
                    ->options(PluginType::class),
                Tables\Filters\TernaryFilter::make('is_official')
                    ->label('Official'),
                Tables\Filters\TernaryFilter::make('featured'),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
                Tables\Filters\TernaryFilter::make('works_in_jump')
                    ->label('Works in Jump'),
            ])
            ->actions([
                Actions\ActionGroup::make([
                    Action::make('resync')
                        ->authorize('resync')
                        ->label('Re-sync from GitHub')
                        ->icon('heroicon-o-arrow-path')
                        ->color('primary')
                        ->visible(fn (Plugin $record): bool => $record->repository_url !== null)
                        ->requiresConfirmation()
                        ->modalHeading('Re-sync Plugin')
                        ->modalDescription(fn (Plugin $record): string => "This will re-fetch the README, composer.json, nativephp.json, license, and latest version from GitHub for '{$record->name}'.")
                        ->action(function (Plugin $record): void {
                            SyncPlugin::dispatch($record);

                            Notification::make()
                                ->title('Sync queued')
                                ->body("A background sync has been queued for '{$record->name}'.")
                                ->success()
                                ->send();
                        }),

                    Action::make('grantToUser')
                        ->authorize('grantToUser')
                        ->label('Grant to User')
                        ->icon('heroicon-o-gift')
                        ->color('success')
                        ->visible(fn (Plugin $record): bool => ! $record->isFree())
                        ->form([
                            Forms\Components\Select::make('user_id')
                                ->label('User')
                                ->searchable()
                                ->getSearchResultsUsing(function (string $search): array {
                                    return User::query()
                                        ->where('name', 'like', "%{$search}%")
                                        ->orWhere('email', 'like', "%{$search}%")
                                        ->limit(50)
                                        ->get()
                                        ->mapWithKeys(fn (User $user) => [$user->id => "{$user->name} ({$user->email})"])
                                        ->toArray();
                                })
                                ->getOptionLabelUsing(fn ($value): ?string => ($user = User::find($value)) ? "{$user->name} ({$user->email})" : null)
                                ->required(),
                        ])
                        ->action(function (Plugin $record, array $data): void {
                            $user = User::findOrFail($data['user_id']);

                            $existingLicense = $user->pluginLicenses()
                                ->where('plugin_id', $record->id)
                                ->exists();

                            if ($existingLicense) {
                                Notification::make()
                                    ->title('User already has a license for this plugin')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            PluginLicense::create([
                                'user_id' => $user->id,
                                'plugin_id' => $record->id,
                                'price_paid' => 0,
                                'currency' => 'USD',
                                'is_grandfathered' => true,
                                'purchased_at' => now(),
                            ]);

                            $user->getPluginLicenseKey();
                            $user->notify(new PluginGranted($record));

                            Notification::make()
                                ->title("Granted '{$record->name}' license to {$user->name}")
                                ->success()
                                ->send();
                        })
                        ->modalHeading('Grant Plugin to User')
                        ->modalDescription(fn (Plugin $record): string => "Grant '{$record->name}' to a user for free.")
                        ->modalSubmitActionLabel('Grant'),

                    Action::make('runReviewChecks')
                        ->authorize('runReviewChecks')
                        ->label('Run Review Checks')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->color('primary')
                        ->visible(fn (Plugin $record): bool => $record->repository_url !== null)
                        ->requiresConfirmation()
                        ->modalHeading('Run Review Checks')
                        ->modalDescription(fn (Plugin $record): string => "This will run automated checks for '{$record->name}'.")
                        ->action(function (Plugin $record): void {
                            $checks = (new ReviewPluginRepository($record))->handle();

                            if (empty($checks)) {
                                Notification::make()
                                    ->title('Review checks failed')
                                    ->body('Could not fetch repository data.')
                                    ->danger()
                                    ->send();

                                return;
                            }

                            $lines = collect([
                                ['License file *', $checks['has_license_file']],
                                ['Release version *', $checks['has_release_version'] ? $checks['release_version'] : false],
                                ['Demo video *', match (true) {
                                    $record->hasDemoVideo() => $record->demoVideo()->providerLabel(),
                                    ! $record->requiresDemoVideo() => 'not required',
                                    default => false,
                                }],
                                ['iOS support', $checks['supports_ios']],
                                ['Android support', $checks['supports_android']],
                                ['JS support', $checks['supports_js']],
                                ['Requires nativephp/mobile', $checks['requires_mobile_sdk'] ? $checks['mobile_sdk_constraint'] : false],
                                ['iOS min_version', $checks['has_ios_min_version'] ? $checks['ios_min_version'] : false],
                                ['Android min_version', $checks['has_android_min_version'] ? $checks['android_min_version'] : false],
                            ])->map(function (array $item): string {
                                [$label, $value] = $item;
                                if ($value === true) {
                                    return "✅ {$label}";
                                }
                                if ($value === false) {
                                    return "❌ {$label}";
                                }

                                return "✅ {$label}: {$value}";
                            })->implode('<br>');

                            $passed = collect($checks)->only([
                                'has_license_file', 'has_release_version',
                                'supports_ios', 'supports_android', 'supports_js',
                                'requires_mobile_sdk',
                                'has_ios_min_version', 'has_android_min_version',
                            ])->filter()->count() + ($record->meetsDemoVideoRequirement() ? 1 : 0);

                            Notification::make()
                                ->title("Review checks complete ({$passed}/9 passed)")
                                ->body(new HtmlString($lines))
                                ->duration(15000)
                                ->color($passed === 9 ? 'success' : 'warning')
                                ->send();
                        }),
                ])
                    ->icon('heroicon-o-bolt')
                    ->color('primary')
                    ->tooltip('Quick Actions'),

                Actions\EditAction::make(),
            ])
            ->bulkActions([

            ])
            ->defaultSort(
                fn (HasTable $livewire): string => ($livewire instanceof Pages\ListPlugins && $livewire->getActiveTabStatus() === PluginStatus::Approved)
                    ? 'approved_at'
                    : 'created_at',
                'desc',
            );
    }

    /**
     * Type and tier decide what a plugin costs, so they follow the
     * "Convert to paid" permission rather than plain update access.
     */
    protected static function cannotChangePricing(?Plugin $record): bool
    {
        return $record !== null && Gate::denies('convertToPaid', $record);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PricesRelationManager::class,
            RelationManagers\LicensesRelationManager::class,
            RelationManagers\ActivitiesRelationManager::class,
            RelationManagers\RatingsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlugins::route('/'),
            'edit' => Pages\EditPlugin::route('/{record}/edit'),
        ];
    }
}
