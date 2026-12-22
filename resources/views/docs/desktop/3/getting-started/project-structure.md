---
title: Project Structure
order: 5
---

## Introduction

A SuperNative Desktop app is a Laravel app with a few extra files. This page walks through them, and shows where your app keeps its data once it runs.

```
app/
├── Callbacks/                         Your callback classes
├── Events/                            Your events
├── NativeComponents/                  Your components
└── Providers/
    ├── NativeAppServiceProvider.php   Where your app starts
    └── NativeServiceProvider.php      The plugins your app uses
config/native/desktop.php              Your settings, once you publish it
database/migrations/                   Yours, and the one for settings
nativephp/mac/                         The project and the build for macOS
nativephp/plugins/                     Files your plugins download
public/icon.png                        Your app's icon
resources/views/native/                The views of your components
routes/desktop.php                     Your components and windows
.env                                   NATIVEPHP_APP_ID
nativephp.lock                         The PHP version you build with
```

## In your project

### `routes/desktop.php`

This file declares your components and the windows they open in, with `Route::native()` and `Route::window()`. The package loads it for you. See [Declaring Windows](../windows/declaring-windows).

### `app/NativeComponents/`

Your components live here, each a class that extends `SuperNative\Core\Edge\NativeComponent`. `php artisan native:make Uptime` writes a new one here, and its view to `resources/views/native/uptime.blade.php`. See [Components](../components/components) and [Templates](../components/templates).

### `app/Providers/NativeAppServiceProvider.php`

Its `boot()` runs when your app starts and opens your first windows, and its `phpIni()` sets PHP's ini settings. See [App Lifecycle](../the-basics/app-lifecycle).

### `app/Providers/NativeServiceProvider.php`

Its `plugins()` lists the plugins compiled into your app, and `native:plugin:register` adds to it. See [Plugins](../plugins/introduction#installing-a-plugin).

### `nativephp/mac/`

The project your app is built from on macOS, and the build itself. Each platform you install with `native:install` gets a folder like it. It is copied from the package each time you install or run, so changes you make there do not last.

### `nativephp/plugins/`

The files that plugins download, such as the [Node runtime](../plugins/core/node-runtime), in a folder for each plugin. You download them with the plugin's own command, and list them under `bundle` in `config/native/desktop.php` to ship them with your app. See [Bundled Files](../data/bundled-files#files-from-a-plugin). Keep these files out of git, and run the command again on a fresh clone.

### `nativephp.lock`

The PHP version your app is built with. See [Installation](../getting-started/installation#run-the-installer) to move to another version.

### `.env`

This file holds `NATIVEPHP_APP_ID`, your app's id, which is the bundle identifier on macOS. The installer asks for it and writes it, and `native:run` does not build without it.

### `config/native/desktop.php`

Your app's settings. The package comes with defaults, so this file only appears once you publish it. See [Configuration](../getting-started/configuration).

### `app/Callbacks/` and `app/Events/`

The callback classes that `native:make-callback` writes, and your events, including those `native:make-event` writes. See [Responding to Events](../the-basics/responding-to-events).

### `database/migrations/`

Your migrations, and the one for [settings](../data/settings). Your app runs them on its database as it launches. See [Databases](../data/databases).

## Your app's name and icon

Your app takes its name from `APP_NAME`. Each `native:install` and `native:run` names the app after it, so an app named `Uptime` is called `Uptime` wherever the system shows it.

Your app's icon is `public/icon.png`, a square PNG of at least 1024 by 1024 pixels, used as you draw it. Without one that fits, your app keeps the system's stock icon, and `native:run` prints what to add. A new icon shows after your next `native:run`.

<x-docs.badge label="macOS" /> Characters a file name cannot hold, such as `/`, `:` and `$`, are left out of the `.app` name. Give your icon the rounded shape and transparent margin of a Mac app icon, as Apple's app icon template does. If you would like to tune the small sizes by hand, you may make a `public/icon.icns` from a folder of PNGs, and it is used in place of `public/icon.png`:

```shell
iconutil -c icns AppIcon.iconset -o public/icon.icns
```

To change the image on the Dock while your app runs, see [Dock](../desktop-features/dock).

## Where your app keeps its data

A running app does not write into your project. It keeps its storage folder, its logs and its database in a data folder named after its app id. <x-docs.badge label="macOS" /> On macOS, that is:

```
~/Library/Application Support/<app id>/
```

A build made by `native:run` adds `.dev` to the app id, so `com.example.uptime` becomes `com.example.uptime.dev`, and a development build never shares its data with a released copy of your app. See [Debugging](../getting-started/debugging#logs) for the logs and [Databases](../data/databases) for the database.

## See also

- [Configuration](../getting-started/configuration): the options in `config/native/desktop.php`.
- [Development](../getting-started/development): running your app and hot reload.
- [Debugging](../getting-started/debugging): the error screen, dumps and the logs.
- [Declaring Windows](../windows/declaring-windows): what goes in `routes/desktop.php`.
