<?php

namespace App\Services;

use App\Jobs\Concerns\ResolvesGitHubToken;
use App\Jobs\GeneratePluginOgImage;
use App\Models\Plugin;
use App\Support\CommonMark\CommonMark;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PluginSyncService
{
    use ResolvesGitHubToken;

    public function sync(Plugin $plugin): bool
    {
        Log::info('[PluginSync] Starting sync', ['plugin_id' => $plugin->id, 'name' => $plugin->name]);

        $repo = $plugin->getRepositoryOwnerAndName();

        if (! $repo) {
            Log::warning('[PluginSync] No valid repository URL', ['plugin_id' => $plugin->id]);

            return false;
        }

        Log::info('[PluginSync] Fetching from GitHub', [
            'plugin_id' => $plugin->id,
            'owner' => $repo['owner'],
            'repo' => $repo['repo'],
        ]);

        $token = $this->resolveGitHubTokenFor($plugin);

        Log::info('[PluginSync] Token resolved', [
            'plugin_id' => $plugin->id,
            'has_token' => $token !== null,
        ]);

        try {
            $latestTag = $this->fetchLatestTag($repo['owner'], $repo['repo'], $token);
        } catch (\Exception $e) {
            Log::warning('[PluginSync] Could not discover latest release', [
                'plugin_id' => $plugin->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
        $commitSha = null;

        if ($latestTag !== null) {
            $commitSha = $this->fetchCommitSha($repo['owner'], $repo['repo'], $latestTag, $token);

            if ($commitSha === null) {
                Log::warning('[PluginSync] Could not resolve release commit', ['plugin_id' => $plugin->id, 'tag' => $latestTag]);

                return false;
            }
        }

        $readme = $this->fetchFileFromGitHub($repo['owner'], $repo['repo'], 'README.md', $token, $commitSha);
        $license = $this->fetchLicenseFile($repo['owner'], $repo['repo'], $token, $commitSha);
        $composerJson = $this->fetchFileFromGitHub($repo['owner'], $repo['repo'], 'composer.json', $token, $commitSha);
        $nativephpJson = $this->fetchFileFromGitHub($repo['owner'], $repo['repo'], 'nativephp.json', $token, $commitSha);

        Log::info('[PluginSync] Fetch results', [
            'plugin_id' => $plugin->id,
            'has_readme' => $readme !== null,
            'readme_length' => $readme ? strlen($readme) : 0,
            'has_license' => $license !== null,
            'has_composer_json' => $composerJson !== null,
            'has_nativephp_json' => $nativephpJson !== null,
        ]);

        if (! $composerJson) {
            Log::warning('[PluginSync] Could not fetch composer.json', ['plugin_id' => $plugin->id]);

            return false;
        }

        $composerData = json_decode($composerJson, true);
        $nativephpData = $nativephpJson ? json_decode($nativephpJson, true) : null;

        $updateData = [
            'composer_data' => $composerData,
            'nativephp_data' => $nativephpData,
            'ios_version' => $nativephpData ? $this->extractIosVersion($nativephpData) : null,
            'android_version' => $nativephpData ? $this->extractAndroidVersion($nativephpData) : null,
            'last_synced_at' => now(),
        ];

        if ($composerData) {
            if (! empty($composerData['name']) && $composerData['name'] !== $plugin->name) {
                $existing = Plugin::where('name', $composerData['name'])
                    ->where('id', '!=', $plugin->id)
                    ->exists();

                if (! $existing && $this->mayUseName($plugin, $composerData['name'])) {
                    $updateData['name'] = $composerData['name'];
                } else {
                    Log::warning('[PluginSync] Plugin name already taken or reserved', [
                        'plugin_id' => $plugin->id,
                        'name' => $composerData['name'],
                    ]);
                }
            }

            if (isset($composerData['description'])) {
                $updateData['description'] = $composerData['description'];
            }
        }

        if ($composerData) {
            $updateData['mobile_min_version'] = Plugin::mobileConstraint($composerData);
            $updateData['mobile_versions'] = Plugin::mobileVersionsFromComposer($composerData);
        }

        if ($readme) {
            $updateData['readme_html'] = CommonMark::convertUntrustedToHtml($readme);
        }

        if ($license) {
            $updateData['license_html'] = CommonMark::convertUntrustedToHtml($license);
        }

        if ($latestTag) {
            $updateData['latest_version'] = ltrim($latestTag, 'v');
        }

        Log::info('[PluginSync] Updating plugin', [
            'plugin_id' => $plugin->id,
            'fields' => array_keys($updateData),
            'has_readme_html' => isset($updateData['readme_html']),
            'latest_version' => $updateData['latest_version'] ?? null,
            'ios_version' => $updateData['ios_version'] ?? null,
            'android_version' => $updateData['android_version'] ?? null,
        ]);

        $plugin->update($updateData);

        GeneratePluginOgImage::dispatch($plugin);

        Log::info('[PluginSync] Sync complete', ['plugin_id' => $plugin->id, 'name' => $plugin->name]);

        return true;
    }

    public function fetchLatestTag(string $owner, string $repo, ?string $token): ?string
    {
        try {
            $request = Http::timeout(10);

            if ($token) {
                $request = $request->withToken($token);
            }

            // First try to get the latest release
            $response = $request->get("https://api.github.com/repos/{$owner}/{$repo}/releases/latest");

            if ($response->successful()) {
                return $response->json('tag_name');
            }

            if (! $response->notFound()) {
                $response->throw();
            }

            // Fall back to tags if no releases exist
            $tagsResponse = Http::timeout(10)
                ->when($token, fn ($http) => $http->withToken($token))
                ->get("https://api.github.com/repos/{$owner}/{$repo}/tags", [
                    'per_page' => 1,
                ]);

            if (! $tagsResponse->notFound()) {
                $tagsResponse->throw();
            }

            if ($tagsResponse->successful() && count($tagsResponse->json()) > 0) {
                return $tagsResponse->json()[0]['name'];
            }
        } catch (\Exception $e) {
            Log::warning("Failed to fetch latest tag for {$owner}/{$repo}: {$e->getMessage()}");

            throw $e;
        }

        return null;
    }

    protected function fetchCommitSha(string $owner, string $repo, string $tag, ?string $token): ?string
    {
        try {
            $reference = rawurlencode($tag);
            $response = Http::timeout(10)
                ->when($token, fn ($http) => $http->withToken($token))
                ->get("https://api.github.com/repos/{$owner}/{$repo}/commits/{$reference}");

            if ($response->successful() && filled($response->json('sha'))) {
                return $response->json('sha');
            }
        } catch (\Exception $e) {
            Log::warning("Failed to resolve release commit for {$owner}/{$repo}: {$e->getMessage()}");
        }

        return null;
    }

    protected function fetchFileFromGitHub(string $owner, string $repo, string $path, ?string $token, ?string $commitSha = null): ?string
    {
        try {
            $request = Http::timeout(10);

            if ($token) {
                $request = $request->withToken($token);
            }

            $response = $request->get(
                "https://api.github.com/repos/{$owner}/{$repo}/contents/{$path}",
                $commitSha !== null ? ['ref' => $commitSha] : [],
            );

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['content'])) {
                    return base64_decode($data['content']);
                }
            }

            $reference = $commitSha ?? 'main';
            $baseUrl = "https://raw.githubusercontent.com/{$owner}/{$repo}/{$reference}";
            $fallbackResponse = Http::timeout(10)->get("{$baseUrl}/{$path}");

            if ($fallbackResponse->successful()) {
                return $fallbackResponse->body();
            }
        } catch (\Exception $e) {
            Log::warning("Failed to fetch {$path} from {$owner}/{$repo}: {$e->getMessage()}");
        }

        return null;
    }

    protected function extractIosVersion(array $nativephpData): ?string
    {
        return $nativephpData['ios']['min_version'] ?? null;
    }

    protected function extractAndroidVersion(array $nativephpData): ?string
    {
        return $nativephpData['android']['min_version'] ?? null;
    }

    protected function fetchLicenseFile(string $owner, string $repo, ?string $token, ?string $commitSha = null): ?string
    {
        // Try common license file names
        $licenseFiles = ['LICENSE.md', 'LICENSE', 'LICENSE.txt', 'license.md', 'license', 'license.txt'];

        foreach ($licenseFiles as $filename) {
            $content = $this->fetchFileFromGitHub($owner, $repo, $filename, $token, $commitSha);

            if ($content) {
                return $content;
            }
        }

        return null;
    }

    /**
     * Whether a plugin may be renamed to what its composer.json now says. The
     * reserved vendors mark a plugin as official and open up our own plugins'
     * downloads, so only a plugin that is already official, or that belongs to
     * an admin, can move into one.
     */
    protected function mayUseName(Plugin $plugin, string $name): bool
    {
        return $plugin->isOfficial()
            || ! Plugin::isReservedNamespace(explode('/', $name)[0])
            || ($plugin->user?->isAdmin() ?? false);
    }
}
