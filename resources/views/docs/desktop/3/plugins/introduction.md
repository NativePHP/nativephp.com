---
title: Introduction
order: 100
---

A plugin is a Composer package that adds to your app: native functions your PHP may call, elements your components may draw, or files and programs your app ships with. You use a plugin through its facade, as you use the desktop's own:

```php
use Acme\Scanner\Facades\Scanner;

$files = Scanner::scan($folder);
```

## What a plugin can add

- **Bridge functions.** Native code that your PHP calls by name, through the plugin's facade. The native code may also send events your components hear.
- **Elements.** A new element type for your components, or another look for a type such as `chip` or `button`.
- **App settings.** Info.plist entries, such as the text macOS shows when the plugin asks for the camera, entitlements, and the packages its native code needs.
- **Build steps.** Artisan commands that run while your app is built.
- **Files and programs.** Shipped with your app beside your own [bundled files](../data/bundled-files), or downloaded when your app is built, as the Node runtime is.
- **PHP.** Facades, events and anything else a Laravel package brings, such as the `node()` method the [Node runtime plugin](core/node-runtime) adds to `ChildProcess`.

A plugin needs only the parts it uses: the Node runtime plugin, for one, ships files and no native code. It declares them in a manifest with the same shape as a NativePHP for Mobile plugin's, plus the parts for the desktop. See [Building Plugins](building-plugins).

## Installing a plugin

Require the package with Composer, register it, then build your app again:

```shell
composer require acme/scanner
php artisan native:plugin:register acme/scanner
php artisan native:run mac
```

Only the plugins your app lists are compiled into it, so a package another package pulls in never adds native code. The list is `plugins()` in `app/Providers/NativeServiceProvider.php`, the same file NativePHP for Mobile uses. `native:install` writes the file, and `native:plugin:register` adds a plugin's service provider to it:

```php
public function plugins(): array
{
    return [
        \Acme\Scanner\ScannerServiceProvider::class,
    ];
}
```

Without a package name, `native:plugin:register` lets you pick from the plugins you have installed, and `--remove` takes a plugin off the list.

Before you confirm, the command shows the files a plugin ships, for each platform: its programs by name, and its other files with their sizes. For a plugin that downloads its files when your app is built, it names the class that downloads them.

When a plugin shares a namespace, a bridge function or an element type with one your app registers already, the command warns you and asks before it goes on. `--force` registers it without asking.

## Listing plugins

`native:plugin:list` shows the plugins your app registers, with their version, namespace and bridge functions, and the programs each one puts on `PATH`. `--all` adds the plugins you have installed and not registered, and `--json` prints the list as JSON.

Each build names a plugin that is installed but not registered, and leaves it out.

## When your app is built

Each build names the plugins it compiled, with their files, their elements and their bridge functions. A registered plugin with a broken manifest or a missing secret, or one that shares a namespace, a bridge function or an element type with another, fails the build with the reason. Where a file of your own has the same destination as a plugin's, your file wins, and the build says so in one line. See [Bundled Files](../data/bundled-files#when-your-app-is-built).

## Core plugins

The first-party plugins for the desktop:

- [Node Runtime](core/node-runtime): ships the Node runtime with your app, and runs JavaScript files from your app with it.
- [Filesystem Watcher](core/filesystem-watcher): tells your app when files change in the folders you choose.

## See also

- [Building Plugins](building-plugins): the manifest, native code, elements and the files a plugin ships.
- [Bundled Files](../data/bundled-files): the files and programs your app ships with.
- [Child Processes](../background-work/child-processes): running a program beside your app.
