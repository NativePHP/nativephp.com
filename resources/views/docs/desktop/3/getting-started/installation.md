---
title: Installation
order: 2
---

<aside>

#### Not released yet

These docs are an early preview. SuperNative Desktop is not published yet, so `composer require supernative/desktop` and the steps after it won't work until we release the package.

</aside>

## Requirements

You will need:

- PHP 8.3 or later, and Composer
- A Laravel 11, 12 or 13 app

You do not need Node or npm. A component is drawn with the platform's own controls, so there are no assets to build.

Each platform also needs tools of its own. SuperNative Desktop builds apps for macOS, on a Mac, and Windows and Linux are coming.

### macOS

- A Mac with Apple silicon, running macOS 14 (Sonoma) or later
- Xcode, from the App Store

Once Xcode is installed, select it as the active developer directory:

```shell
sudo xcode-select -s /Applications/Xcode.app
```

<aside>

#### Under active development

SuperNative Desktop is in beta and runs on the Mac only. Names and behavior may still change before the stable release. If you would like to help it get there sooner, please [sponsor the project](/sponsor).

</aside>

## Install the package

We recommend that you start from a [new Laravel app](https://laravel.com/docs/installation):

```shell
laravel new my-app
cd my-app
```

Then require the package with Composer:

```shell
composer require supernative/desktop
```

An app that also uses NativePHP for Mobile can't install SuperNative Desktop yet: Composer refuses the pair.

## Run the installer

Next, install the project for your platform and the PHP that your app will run on:

```shell
php artisan native:install mac
```

`mac` is the platform to install for, and the only one so far. The installer asks for your app's id, such as `com.example.uptime`, and writes it to `.env` as `NATIVEPHP_APP_ID`. On macOS, the app id is the bundle identifier. The installer then:

- Writes `app/Providers/NativeAppServiceProvider.php`, where your app [starts](../the-basics/app-lifecycle).
- Writes `app/Providers/NativeServiceProvider.php`, which lists the [plugins](../digging-deeper/plugins) your app uses.
- Writes a welcome component and a `routes/desktop.php` that shows it, into an app that has no routes file yet.
- Publishes the migration for [settings](../data/settings).
- Copies the platform's project into `nativephp/mac`.
- Downloads a build of PHP that matches the PHP version on your machine, and notes that version in `nativephp.lock`.

Installing again never overwrites a file you have changed. These options are available:

| Option | What it does |
|---|---|
| `--force` | Downloads PHP again, rather than using the copy it saved before |
| `--skip-php` | Skips the download and sets up the project for the PHP already installed |
| `--with-icu` | Downloads the PHP build with ICU, which the `intl` extension needs |

Composer installs your dependencies for the PHP on your machine, so the PHP inside your app has to be the same minor version. `native:run` stops when the two differ. To move your app to another PHP version, set `php.version` in `nativephp.lock` to it, such as `8.4`, and run `php artisan native:install mac --force`.

## Run your app

Next, build your app and open it:

```shell
php artisan native:run mac
```

The first build takes a few minutes. When it is done, your app opens with its welcome component. From here, you may build [your first app](../getting-started/your-first-app), or read how to [develop with hot reload](../getting-started/development).
