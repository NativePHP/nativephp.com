---
title: Project Structure
order: 4
---

## Introduction

A SuperNative Desktop app is a Laravel app with a few files of its own. This page walks through them in the order you meet them, and shows where your app keeps its data once it runs.

```
app/
├── Callbacks/                         Your callback classes
├── Events/                            Your events
├── NativeComponents/                  Your components
└── Providers/
    └── NativeAppServiceProvider.php   Where your app starts
config/native/desktop.php              Your settings, once you publish it
database/migrations/                   Yours, and the one for settings
nativephp/mac/                         The Mac project and the build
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

### `public/icon.png`

Your app's icon, a square PNG of at least 1024 by 1024 pixels. When a `public/icon.icns` sits beside it, that file is used instead. See [Your app's name and icon](#your-apps-name-and-icon) below.

### `nativephp/mac/`

The Mac project your app is built from, and the build itself. It is copied from the package each time you install or run, so changes made there do not last. The same goes for the build inside it.

### `nativephp.lock`

The PHP version your app is built with. The installer notes it here when it downloads PHP. See [Installation](../getting-started/installation#run-the-installer) to move to another version.

### `.env`

`NATIVEPHP_APP_ID`, your app's bundle identifier, sits here beside your other variables. The installer asks for it and writes it, and `native:run` does not build without it.

### `config/native/desktop.php`

Your app's settings. The package brings its own defaults, so this file only appears once you publish it. See [Configuration](../getting-started/configuration).

### `app/Callbacks/`

The callback classes that `native:make-callback` writes. A callback class runs when the user answers a dialog or a notification, or clicks a menu item. See [Responding to Events](../the-basics/responding-to-events).

### `app/Events/`

Your events, including those `native:make-event` writes. An event that implements `BroadcastsGlobally` reaches the component of every open window. See [Responding to Events](../the-basics/responding-to-events).

### `database/migrations/`

Your migrations, and the one for [settings](../data/settings) that the installer publishes. Your app runs them on its own database as it launches. See [Databases](../data/databases).

## Your app's name and icon

Your app takes its name from `APP_NAME`, as `config('app.name')` reads it. Each `native:install` and `native:run` names the app after it, so an app named `Uptime` builds as `Uptime.app`, and the Dock, the Finder, the app switcher and the app's menu all say `Uptime`. Characters a file name cannot hold, such as `/`, `:` and `$`, are left out of the file name.

The icon comes from your `public` folder:

- `public/icon.icns` is used as it is, when the file exists.
- Otherwise, `public/icon.png` is turned into an icon. It must be a square PNG of at least 1024 by 1024 pixels.

The image is used as you draw it, so give it the rounded shape and the transparent margin of a Mac app icon, as Apple's app icon template does. If you would like to tune the small sizes by hand, you may make the `.icns` yourself from a folder of PNGs with Apple's `iconutil`:

```shell
iconutil -c icns AppIcon.iconset -o public/icon.icns
```

Without either file, or with one that does not fit, your app keeps the stock macOS app icon, and `native:run` prints a line that says what to add. A new icon shows after your next `native:run`. To change the image on the Dock while your app runs, see [Dock](../desktop-features/dock).

## Where your app keeps its data

A running app does not write into your project. It keeps its storage folder, its logs and its database in a folder named after its bundle identifier:

```
~/Library/Application Support/<bundle id>/
```

A build made by `native:run` adds `.dev` to the bundle identifier, so `com.example.uptime` becomes `com.example.uptime.dev`. That way a development build never shares its data with a released copy of your app on the same Mac. See [Development](../getting-started/development) for the logs and [Databases](../data/databases) for the database.

## See also

- [Configuration](../getting-started/configuration): the options in `config/native/desktop.php`.
- [Development](../getting-started/development): running your app, hot reload and the logs.
- [Declaring Windows](../windows/declaring-windows): what goes in `routes/desktop.php`.
