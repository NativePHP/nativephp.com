---
title: Project Structure
order: 4
---

## Introduction

A SuperNative Desktop app is a Laravel app with a few files of its own. This page walks through them in the order you meet them, and shows where your app keeps its data once it runs. Most of these files are the same on every platform, and the page says so where one is not.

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

Your components live here. Each one is a class that extends `SuperNative\Core\Edge\NativeComponent`, and `php artisan native:make` writes a new one for you. See [Components](../components/components).

### `resources/views/native/`

The Blade views of your components. `native:make Uptime` writes `uptime.blade.php` here, beside the class it writes to `app/NativeComponents`. See [Templates](../components/templates).

### `app/Providers/NativeAppServiceProvider.php`

The installer writes this provider for you. Its `boot()` runs when your app starts and opens your first windows, and its `phpIni()` sets PHP's ini settings. See [App Lifecycle](../the-basics/app-lifecycle).

### `app/Providers/NativeServiceProvider.php`

The installer writes this provider too, as NativePHP for Mobile does. Its `plugins()` lists the plugins that are compiled into your app, and `native:plugin:register` adds to it. See [Plugins](../digging-deeper/plugins#using-a-plugin).

### `public/icon.png`

Your app's icon, a square PNG of at least 1024 by 1024 pixels. On macOS, a `public/icon.icns` beside it is used instead. See [Your app's name and icon](#your-apps-name-and-icon) below.

### `nativephp/mac/`

The project your app is built from on macOS, and the build itself. Each platform you build for gets a folder like it, named after the platform you pass to `native:install`. It is copied from the package each time you install or run, so changes made there do not last. The same goes for the build inside it.

### `nativephp.lock`

The PHP version your app is built with. The installer notes it here when it downloads PHP. See [Installation](../getting-started/installation#run-the-installer) to move to another version.

### `.env`

`NATIVEPHP_APP_ID`, your app's id, sits here beside your other variables. On macOS, it is the app's bundle identifier. The installer asks for it and writes it, and `native:run` does not build without it.

### `config/native/desktop.php`

Your app's settings. The package brings its own defaults, so this file only appears once you publish it. See [Configuration](../getting-started/configuration).

### `app/Callbacks/`

The callback classes that `native:make-callback` writes. A callback class runs when the user answers a dialog or a notification, or clicks a menu item. See [Responding to Events](../the-basics/responding-to-events).

### `app/Events/`

Your events, including those `native:make-event` writes. An event that implements `BroadcastsGlobally` reaches the component of every open window. See [Responding to Events](../the-basics/responding-to-events).

### `database/migrations/`

Your migrations, and the one for [settings](../data/settings) that the installer publishes. Your app runs them on its own database as it launches. See [Databases](../data/databases).

## Your app's name and icon

Your app takes its name from `APP_NAME`, as `config('app.name')` reads it. Each `native:install` and `native:run` names the app after it, so an app named `Uptime` is called `Uptime` wherever the system shows it.

Your app's icon is `public/icon.png`, a square PNG of at least 1024 by 1024 pixels, which the build turns into the platform's own icon format. The image is used as you draw it. Without the file, or with one that does not fit, your app keeps the system's stock app icon, and `native:run` prints a line that says what to add. A new icon shows after your next `native:run`.

<x-docs.badge label="macOS" /> An app named `Uptime` builds as `Uptime.app`, and the Dock, the Finder, the app switcher and the app's menu all say `Uptime`. Characters a file name cannot hold, such as `/`, `:` and `$`, are left out of the file name. Give your icon the rounded shape and the transparent margin of a Mac app icon, as Apple's app icon template does. A `public/icon.icns` is used as it is, in place of `public/icon.png`, so if you would like to tune the small sizes by hand, you may make it yourself from a folder of PNGs with Apple's `iconutil`:

```shell
iconutil -c icns AppIcon.iconset -o public/icon.icns
```

To change the image on the Dock while your app runs, see [Dock](../desktop-features/dock).

## Where your app keeps its data

A running app does not write into your project. It keeps its storage folder, its logs and its database in a data folder named after its app id, in the place the platform keeps app data. <x-docs.badge label="macOS" /> On macOS, that is:

```
~/Library/Application Support/<app id>/
```

A build made by `native:run` adds `.dev` to the app id, so `com.example.uptime` becomes `com.example.uptime.dev`. That way a development build never shares its data with a released copy of your app on the same machine. See [Debugging](../getting-started/debugging#logs) for the logs and [Databases](../data/databases) for the database.

## See also

- [Configuration](../getting-started/configuration): the options in `config/native/desktop.php`.
- [Development](../getting-started/development): running your app and hot reload.
- [Debugging](../getting-started/debugging): the error screen, dumps and the logs.
- [Declaring Windows](../windows/declaring-windows): what goes in `routes/desktop.php`.
