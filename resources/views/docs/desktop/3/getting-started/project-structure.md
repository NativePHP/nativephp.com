---
title: Project Structure
order: 4
---

## Introduction

A SuperNative Desktop app is a Laravel app with a few files of its own. This page lists them, and where your app keeps its data once it runs.

## In your project

| Path | What it holds |
|---|---|
| `routes/desktop.php` | Your screens and the windows they open in, with `Route::native()` and `Route::window()`. The package loads this file for you. See [Declaring Windows](../windows/declaring-windows) |
| `app/NativeComponents/` | Your screens. Each is a class that extends `SupaNative\Core\Edge\NativeComponent`. See [Screens](../screens/screens) |
| `resources/views/native/` | The Blade views of your screens |
| `app/Providers/NativeAppServiceProvider.php` | `boot()`, which opens your first windows, and `phpIni()`, which sets PHP's ini settings. See [App Lifecycle](../the-basics/app-lifecycle) |
| `config/native/desktop.php` | Your app's settings, once you publish the file. See [Configuration](../getting-started/configuration) |
| `app/Callbacks/` | The callback classes `native:make-callback` writes. See [Responding to Events](../the-basics/responding-to-events) |
| `app/Events/` | Your events, including those `native:make-event` writes |
| `database/migrations/` | Your migrations, and the one for [settings](../data/settings) the installer publishes |
| `nativephp/mac/` | The Mac project your app is built from, and the build itself |
| `nativephp.lock` | The PHP version your app is built with |
| `.env` | `NATIVEPHP_APP_ID`, your app's bundle identifier, beside your other variables |

`nativephp/mac` is copied from the package each time you install or run, so changes made there do not last. The same goes for the build inside it.

## Where your app keeps its data

A running app does not write into your project. It keeps its storage folder, its logs and its database in a folder named after its bundle identifier:

```
~/Library/Application Support/<bundle id>/
```

A build made by `native:run` adds `.dev` to the bundle identifier, so `com.example.uptime` becomes `com.example.uptime.dev`. That way a development build never shares its data with a released copy of your app on the same Mac. See [Development](../getting-started/development) for the logs and [Databases](../data/databases) for the database.
