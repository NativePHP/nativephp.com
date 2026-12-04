---
title: Updating
order: 300
---

## The Updater

NativePHP ships with a built-in auto-update tool, which allows your users to update your application without needing to
manually download and install new releases.

This leaves you to focus on building and releasing new versions of your application, without needing to worry about
distributing those updates to your users.

**macOS: Automatic updating is only supported for [signed](/docs/publishing/building#signing-and-notarizing)
applications.**

## How it works

The updater works by checking a remote URL for a new version of your application. If a new version is found, the updater
will download the new version and replace the existing application files with the new ones.

This means your application's builds need to be hosted online. NativePHP will automatically upload your application for
you. After configuring the updater, simply use the [`php artisan native:publish`](/docs/publishing/publishing) command.

The updater supports three providers:

- GitHub Releases (`github`)
- Amazon S3 (`s3`)
- DigitalOcean Spaces (`spaces`)

You can configure all settings for the updater in your `config/nativephp.php` file or via your `.env` file.

**The updater will only run when your app is running in production mode.**

## Configuration

The default updater configuration looks like this:

```php
    'updater' => [
        'enabled' => env('NATIVEPHP_UPDATER_ENABLED', true),

        'default' => env('NATIVEPHP_UPDATER_PROVIDER', 'spaces'),

        'providers' => [
            'github' => [
                'driver' => 'github',
                'repo' => env('GITHUB_REPO'),
                'owner' => env('GITHUB_OWNER'),
                'token' => env('GITHUB_TOKEN'),
                'vPrefixedTagName' => env('GITHUB_V_PREFIXED_TAG_NAME', true),
                'private' => env('GITHUB_PRIVATE', false),
                'channel' => env('GITHUB_CHANNEL', 'latest'),
                'releaseType' => env('GITHUB_RELEASE_TYPE', 'draft'),
            ],

            's3' => [
                'driver' => 's3',
                'key' => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
                'region' => env('AWS_DEFAULT_REGION'),
                'bucket' => env('AWS_BUCKET'),
                'endpoint' => env('AWS_ENDPOINT'),
                'path' => env('NATIVEPHP_UPDATER_PATH', null),
            ],

            'spaces' => [
                'driver' => 'spaces',
                'key' => env('DO_SPACES_KEY_ID'),
                'secret' => env('DO_SPACES_SECRET_ACCESS_KEY'),
                'name' => env('DO_SPACES_NAME'),
                'region' => env('DO_SPACES_REGION'),
                'path' => env('NATIVEPHP_UPDATER_PATH', null),
            ],
        ],
    ],
```

How to setup your storage and generate the relevant API credentials:

- [DigitalOcean](https://docs.digitalocean.com/products/spaces/how-to/manage-access/)
- Amazon S3 - See [this video](https://www.youtube.com/watch?v=FLIp6BLtwjk&ab_channel=CloudCasts) by Chris Fidao or
  this [Step 2](https://www.twilio.com/docs/video/tutorials/storing-aws-s3#step-2) of this article by Twilio

    If you got the error message "The bucket does not allow ACLs" you can follow this guide
    from [Learn AWS](https://www.learnaws.org/2023/08/26/aws-s3-bucket-does-not-allow-acls)
    on how to setup your bucket correctly.

## Disabling the updater

If you don't want your application to check for updates, you can disable the updater by setting the
`updater.enabled` option to `false` in your `config/nativephp.php` file or via your `.env` file:

```dotenv
NATIVEPHP_UPDATER_ENABLED=false
```

## Release channels

By default, the updater follows the `latest` channel: your users only receive stable releases. You can also let some of
them follow a pre-release channel, such as `beta`, to try new versions before everyone else.

Pre-release versions are published to a channel named after their pre-release tag: a `1.3.0-beta.1` build is published
to the `beta` channel (`beta.yml`, `beta-mac.yml`, `beta-linux.yml`), next to the `latest` files.

To choose the channel your application follows, set the `updater.channel` option in your `config/nativephp.php` file or
via your `.env` file:

```dotenv
NATIVEPHP_UPDATER_CHANNEL=beta
```

When it is not set, the updater follows `latest`, or the channel of the running version when that version is itself a
pre-release (`1.2.0-beta.1` follows `beta`).

Any channel other than `latest` also accepts pre-releases. If beta users should also receive your stable releases,
publish those to the `beta` channel too, for example with electron-builder's `generateUpdatesFilesForAllChannels`
option.

You can also change the channel at runtime, for example from a setting in your application, by calling the
`setChannel` method on the `AutoUpdater` facade:

```php
use Native\Desktop\Facades\AutoUpdater;

AutoUpdater::setChannel('beta');

AutoUpdater::checkForUpdates();
```

The new channel is used by the next update check. It lasts until the application quits: on the next launch, the
updater reads `updater.channel` again, so store the user's choice and apply it again, or set it in your config.

**Note:** Updates never downgrade your application. Moving a user back from `beta` to `latest` keeps the version they
are running until a newer stable version is released.

## Manually checking for updates

You can manually check for updates by calling the `checkForUpdates` method on the `AutoUpdater` facade:

```php
use Native\Desktop\Facades\AutoUpdater;

AutoUpdater::checkForUpdates();
```

**Note:** If an update is available, it will be downloaded automatically. Calling `AutoUpdater::checkForUpdates() twice
will download the update two times.

## Manually downloading an update

An update found by `checkForUpdates()` downloads automatically, so you won't usually need this — but if a download
was cancelled (see the `UpdateCancelled` event below) or otherwise didn't complete, `downloadUpdate()` re-triggers it:

```php
use Native\Desktop\Facades\AutoUpdater;

AutoUpdater::downloadUpdate();
```

## Quit and Install

You can quit the application and install the update by calling the `quitAndInstall` method on the `AutoUpdater` facade:

```php
use Native\Desktop\Facades\AutoUpdater;

AutoUpdater::quitAndInstall();
```

This will quit the application and install the update. The application will then relaunch automatically.

**Note:** Calling this method is optional — any successfully downloaded update will be applied the next time the
application starts.

## Events

### `CheckingForUpdate`

The `Native\Desktop\Events\AutoUpdater\CheckingForUpdate` event is dispatched when checking for an available update has
started.

### `UpdateAvailable`

The `Native\Desktop\Events\AutoUpdater\UpdateAvailable` event is dispatched when there is an available update. The
update is downloaded automatically.

### `UpdateNotAvailable`

The `Native\Desktop\Events\AutoUpdater\UpdateNotAvailable` event is dispatched when there is no available update.

### `DownloadProgress`

The `Native\Desktop\Events\AutoUpdater\DownloadProgress` event is dispatched when the update is being downloaded.

The event contains the following properties:

- `total`: The total size of the update in bytes.
- `delta`: The size of the update that has been downloaded since the last event.
- `transferred`: The total size of the update that has been downloaded.
- `percent`: The percentage of the update that has been downloaded (0-100).
- `bytesPerSecond`: The download speed in bytes per second.

### `UpdateDownloaded`

The `Native\Desktop\Events\AutoUpdater\UpdateDownloaded` event is dispatched when the update has been downloaded.

The event contains the following properties:

- `version`: The version of the update.
- `downloadedFile`: The local path to the downloaded update file.
- `releaseDate`: The release date of the update in ISO 8601 format.
- `releaseNotes`: The release notes of the update.
- `releaseName`: The name of the update.

### `UpdateCancelled`

The `Native\Desktop\Events\AutoUpdater\UpdateCancelled` event is dispatched when an in-progress download is
cancelled before it finishes.

The event contains the following properties:

- `version`: The version of the update that was being downloaded.
- `files`: The release's file manifest.
- `releaseDate`: The release date of the update in ISO 8601 format.
- `releaseName`: The name of the update.
- `releaseNotes`: The release notes of the update.
- `stagingPercentage`: The staged-rollout percentage this release is limited to, if any.
- `minimumSystemVersion`: The minimum OS version the update requires, if any.

### `Error`

The `Native\Desktop\Events\AutoUpdater\Error` event is dispatched when there is an error while updating.

The event contains the following properties:

- `error`: The error message.
