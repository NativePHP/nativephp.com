---
title: Configuration
order: 6
---

## Introduction

A new app needs no configuration. The package comes with defaults, and the installer writes your app's id to `.env`. You only need `config/native/desktop.php` when you would like to change a default. To publish it, run:

```shell
php artisan vendor:publish --tag=native-desktop-config
```

You may read the values as you would any other config: `config('native.desktop.version')`.

## Your app's id and version

Your app's id and version come from `.env`, so you set them there:

```php
'app_id' => env('NATIVEPHP_APP_ID'),
'version' => env('NATIVEPHP_APP_VERSION', '1.0.0'),
'version_code' => env('NATIVEPHP_APP_VERSION_CODE', 1),
```

`app_id` is your app's id, such as `com.example.uptime`: `native:install` asks for it, and `native:run` does not build without it. On macOS, it is the bundle identifier. `version` is the version your users see, and a build made by `native:run` adds `-dev` to it. `version_code` is the build number, a whole number that goes up with every release.

## Window size

**When you need this:** your windows should open at a set size, or your components need a different smallest size than 760 by 560 points.

```php
'window' => [
    'width' => 1100,
    'height' => 720,
    'min_width' => 760,
    'min_height' => 560,
],
```

Sizes are in points. `width` and `height` are `null` by default, which lets the system decide. A size you declare on a window in `routes/desktop.php` wins over these. See [Declaring Windows](../windows/declaring-windows).

## Transitions

**When you need this:** a window's content should slide, or change without an animation, when it moves to another component.

```php
'transition' => 'slide_from_right',
```

The default is `fade`. The other values are `slide_from_right`, `slide_from_left`, `slide_from_bottom`, `fade_from_bottom`, `scale_from_center`, `parallax_push` and `none`. See [Navigation](../components/navigation#transitions).

## The Dock

<x-docs.badge label="macOS" /> **When you need this:** your app lives in the menu bar and should have no Dock icon, or only one while a window is open.

```php
'dock' => 'never',
```

The values are `always`, the default, `never` and `with-windows`. The option is written into your app when it is built, so run `native:run` again after you change it. See [Dock](../desktop-features/dock#dock-modes).

## Links and files

**When you need this:** a link such as `uptime://sites/42`, or a file such as a `.csv`, should open your app.

```php
'deeplink_scheme' => env('NATIVEPHP_DEEPLINK_SCHEME'),

'document_types' => ['csv', 'public.json'],
```

Set the scheme in `.env` as `NATIVEPHP_DEEPLINK_SCHEME`, without `://`. With `uptime`, the link above opens your app and fires `OpenedFromURL`. A document type is an extension (`'csv'` or `'.csv'`) or, on macOS, a type identifier (`'public.json'`), and each file opened fires `OpenFile`. Both are written into your app when it is built. See [Files and Links](../desktop-features/files-and-links).

## Jobs

**When you need this:** your app dispatches jobs. No job worker runs by default, so a job you dispatch waits in the jobs table until you add one:

```php
'queue_workers' => [
    'default' => [],
],
```

[Jobs](../background-work/jobs#turning-workers-on) shows how, and every option of a worker.

## Hot reload

**When you need this:** your app's code lives in a folder the watcher does not look at, or you would like to turn hot reload off.

```php
'hot_reload' => [
    'enabled' => true,
    'watch' => ['app', 'resources', 'routes', 'config'],
],
```

Hot reload only ever runs in a build made by `native:run`. See [Development](../getting-started/development#hot-reload).

## Reference

| Option | Default | What it is |
|---|---|---|
| `app_id` | `env('NATIVEPHP_APP_ID')` | Your app's id, the bundle identifier on macOS |
| `version` | `env('NATIVEPHP_APP_VERSION', '1.0.0')` | The version your users see |
| `version_code` | `env('NATIVEPHP_APP_VERSION_CODE', 1)` | The build number |
| `provider` | `App\Providers\NativeAppServiceProvider` | The class whose `boot()` runs when your app starts. See [App Lifecycle](../the-basics/app-lifecycle) |
| `routes` | `base_path('routes/desktop.php')` | The file that declares your components and windows, loaded for you |
| `default_window` | `'/'` | The component of the main window, for `Window::open()` without arguments and for a Dock click while no window is open |
| `transition` | `'fade'` | How a window's content changes when it moves to another component |
| `window.width`, `window.height` | `null` | The size a window opens at |
| `window.min_width`, `window.min_height` | `760`, `560` | The smallest size of a window that declares none |
| `dock` | `'always'` | When your app has a Dock icon, on macOS |
| `deeplink_scheme` | `env('NATIVEPHP_DEEPLINK_SCHEME')` | The URL scheme that opens your app |
| `document_types` | `[]` | The files your app opens |
| `queue_workers` | `[]` | Your job workers. None runs by default |
| `settings.max_row_bytes` | 1 MiB | The size above which the [settings](../data/settings) under one top-level key are noted in your app's [`php-stderr.log`](../getting-started/debugging#logs). They are still saved |
| `hot_reload.enabled` | `true` | Whether hot reload runs |
| `hot_reload.watch` | `app`, `resources`, `routes`, `config` | The folders `native:watch` copies changes from |
| `hot_reload.exclude` | `.git`, `node_modules`, `vendor` and more | Paths the watcher skips |
| `hot_reload.poll`, `hot_reload.interval` | `500`, `250` | How often the watcher and your app look for a change, in milliseconds |
| `binaries.branch` | `env('NATIVEPHP_BIN_BRANCH', 'main')` | The branch of PHP builds `native:install` downloads. `main` holds the released builds |
| `bundle` | `[]` | The files and programs your app ships with, by platform. See [Bundled Files](../data/bundled-files) |
| `cleanup_exclude_files` | `build`, `temp`, `content`, `node_modules`, `auth.json`, `*/tests` | Files and folders left out when your app is bundled, as patterns from your project root |
| `cleanup_env_keys` | `AWS_*`, `*_SECRET` and more | Variables removed from `.env` when your app is built for distribution, which is coming. A build made by `native:run` keeps your `.env` as it is |

## See also

- [Project Structure](../getting-started/project-structure): the files of a SuperNative Desktop app.
- [Development](../getting-started/development): running your app and hot reload.
- [Debugging](../getting-started/debugging): the error screen, dumps and the logs.
- [Declaring Windows](../windows/declaring-windows): a window's own size and title bar.
