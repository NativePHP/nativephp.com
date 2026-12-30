---
title: Introduction
order: 100
---

A plugin is a Composer package that adds to your app: native functions your PHP may call, elements your components may draw, or files and programs your app may ship with. You use a plugin through its facade, as you use the desktop's own:

```php
use Acme\Scanner\Facades\Scanner;

$files = Scanner::scan($folder);
```

## What a plugin can add

- **Bridge functions.** Native code that your PHP calls by name, through the plugin's facade. The native code may also send events your components hear.
- **Elements.** A new element type for your components, or another look for a type such as `chip` or `button`.
- **App settings.** Info.plist entries, such as the text macOS shows when the plugin asks for the camera, entitlements, and the packages its native code needs.
- **Build steps.** Artisan commands that run while your app is built.
- **Files and programs.** Part of the plugin's package, or downloaded by a command of the plugin, as the Node runtime is. You add the ones you want to your app's [bundled files](../data/bundled-files).
- **PHP.** Facades, events and anything else a Laravel package brings, such as the `node()` method the [Node runtime plugin](core/node-runtime) adds to `ChildProcess`.

A plugin needs only the parts it uses. It declares its native code, elements, app settings and build steps in a manifest with the same shape as a NativePHP for Mobile plugin's, plus the parts for the desktop. A plugin with none of these, such as the Node runtime plugin, has no manifest. See [Building Plugins](building-plugins).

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

Without a package name, `native:plugin:register` lets you pick from the plugins you have installed, and `--remove` takes a plugin off the list. A plugin without a manifest, such as the [Node runtime plugin](core/node-runtime), does not need registering.

When a plugin shares a namespace, a bridge function or an element type with one your app registers already, the command warns you and asks before it goes on. `--force` registers it without asking.

### Adding a plugin's files

Registering a plugin does not add files to your app, as your app chooses every file it ships. When a plugin has files for your app, its README gives you the lines to add to `bundle` in `config/native/desktop.php`:

```php
'bundle' => [
    'macos' => [
        'vendor/acme/scanner/resources/bundle/deskew.sh' => 'bin/acme-deskew',
    ],
],
```

Some plugins download their files with a command of their own. Run it before you build, as a build stops when a file you listed is missing. See [Bundled Files](../data/bundled-files#files-from-a-plugin).

## Listing plugins

`native:plugin:list` shows the plugins your app registers, with their version, namespace and bridge functions. `--all` adds the plugins you have installed and not registered, and `--json` prints the list as JSON.

Each build names a plugin that is installed but not registered, and leaves it out.

## When your app is built

Each build names the plugins it compiled, with their native code files, their elements and their bridge functions. A registered plugin with a broken manifest is skipped, and the build prints the reason. A plugin with a missing secret, or one that shares a namespace, a bridge function or an element type with another, fails the build.

## Core plugins

The first-party plugins for the desktop:

- [Calendar](core/calendar): shows a day, a week, a month or a year of items that the user may move, resize and add.
- [Camera](core/camera): takes photos, records videos, and lets the user pick images and videos from their files.
- [Microphone](core/microphone): records audio, with pause and resume.
- [Network Status](core/network): tells your app whether it is online, and over what kind of connection.
- [Filesystem Watcher](core/filesystem-watcher): tells your app when files change in the folders you choose.
- [Node Runtime](core/node-runtime): downloads the Node runtime for your app, and runs JavaScript files from your app with it.
- [Spreadsheet](core/spreadsheet): shows an array as a sheet of cells that the user may select, type in, fill and paste over.

## See also

- [Building Plugins](building-plugins): the manifest, native code, elements and files for the app.
- [Bundled Files](../data/bundled-files): the files and programs your app ships with.
- [Child Processes](../background-work/child-processes): running a program beside your app.
