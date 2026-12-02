---
title: Configuration
order: 5
---

## Introduction

Your app's settings live in `config/native/desktop.php`. The package brings its own defaults, so you only need the file when you would like to change one. To publish it, run:

```shell
php artisan vendor:publish --tag=native-desktop-config
```

You read the values as any other config: `config('native.desktop.version')`.

## The app

| Option | Default | What it does |
|---|---|---|
| `app_id` | `env('NATIVEPHP_APP_ID')` | Your app's bundle identifier, such as `com.example.uptime`. `native:install` asks for it, and `native:run` does not build without it |
| `version` | `env('NATIVEPHP_APP_VERSION', '1.0.0')` | The version macOS shows to your users. A build made by `native:run` adds `-dev` to it |
| `version_code` | `env('NATIVEPHP_APP_VERSION_CODE', 1)` | The build number, a whole number that goes up with every release |
| `provider` | `App\Providers\NativeAppServiceProvider` | The class whose `boot()` runs when your app starts. See [App Lifecycle](../the-basics/app-lifecycle) |

## Screens and windows

| Option | Default | What it does |
|---|---|---|
| `routes` | `base_path('routes/desktop.php')` | The file that declares your screens and windows. It is loaded for you |
| `default_window` | `'/'` | The screen the main window shows for `Window::open()` without arguments, and when the Dock icon is clicked while no window is open |
| `transition` | `'fade'` | How a window's content changes when it moves to another screen: `fade`, `slide_from_right`, `slide_from_left`, `slide_from_bottom`, `fade_from_bottom`, `scale_from_center`, `parallax_push` or `none` |
| `window.width`, `window.height` | `null` | The size a window opens at, in points. `null` lets macOS decide |
| `window.min_width`, `window.min_height` | `760`, `560` | The smallest size a window may be resized to, unless it declares its own |

A size you declare on a window in `routes/desktop.php` wins over these. See [Declaring Windows](../windows/declaring-windows).

## The Dock

The `dock` option decides when your app has an icon in the Dock:

| Value | The Dock icon |
|---|---|
| `always` | Always there. This is the default |
| `never` | Never there, for an app that lives in the [menu bar](../desktop-features/menu-bar-apps) |
| `with-windows` | There while one of your windows is open |

The value is written into your app when it is built, so run `native:run` again after you change it. `Dock::show()` and `Dock::hide()` work in every mode. See [Dock](../desktop-features/dock).

## Links and files

| Option | Default | What it does |
|---|---|---|
| `deeplink_scheme` | `env('NATIVEPHP_DEEPLINK_SCHEME')` | The URL scheme that opens your app, without `://`. With `uptime`, a link such as `uptime://sites/42` opens your app and fires `OpenedFromURL` |
| `document_types` | `[]` | The files your app opens, as extensions (`'csv'` or `'.csv'`) or type identifiers (`'public.json'`). Each file opened fires `OpenFile` |

Both are written into your app when it is built. See [Files and Links](../desktop-features/files-and-links).

## Jobs

No job worker runs by default, so a job you dispatch waits in the jobs table until you add one. Uncomment the `default` worker to run the jobs dispatched without `onQueue()`:

```php
'queue_workers' => [
    'default' => [
        'queues' => ['default'],
        'memory_limit' => 128,
        'timeout' => 60,
        'sleep' => 3,
    ],
],
```

Each worker runs inside your app and starts by itself when your app boots. See [Jobs](../background-work/jobs) for every option.

## Settings

`settings.max_row_bytes`, 1 MiB by default, is the size above which the [settings](../data/settings) under one top-level key log a warning. They are still saved.

## Hot reload

| Option | Default | What it does |
|---|---|---|
| `hot_reload.enabled` | `true` | Set to `false` to turn hot reload off. It only ever runs in a build made by `native:run` |
| `hot_reload.watch` | `app`, `resources`, `routes`, `config` | The folders `native:watch` copies changes from |
| `hot_reload.exclude` | `.git`, `node_modules`, `vendor` and more | Paths that are skipped |
| `hot_reload.poll`, `hot_reload.interval` | `500`, `250` | How often the watcher and your app look for a change, in milliseconds |

See [Development](../getting-started/development).

## Building

| Option | Default | What it does |
|---|---|---|
| `binaries.branch` | `env('NATIVEPHP_BIN_BRANCH', 'main')` | The branch of PHP builds that `native:install` downloads. `main` holds the released builds |
| `cleanup_exclude_files` | `build`, `temp`, `content`, `node_modules`, `auth.json`, `*/tests` | Files and folders left out when your app is bundled. Each pattern starts at your project root |
| `cleanup_env_keys` | `AWS_*`, `*_SECRET` and more | Variables to remove from `.env` when your app is built for distribution, which is coming. A build made by `native:run` keeps your `.env` as it is |
