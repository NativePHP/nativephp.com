---
title: Node Runtime
order: 100
---

The [Node runtime plugin](https://github.com/NativePHP/plugin-node) ships Node with your app, and adds `ChildProcess::node()`, which runs a JavaScript file from your app with it:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::node(
    [base_path('resources/node/dist/watcher.js')],
    'watcher',
);
```

## Installing

Require the package, register it, and build your app:

```shell
composer require nativephp/plugin-node
php artisan native:plugin:register nativephp/plugin-node
php artisan native:run mac
```

The first build downloads Node for the platform and architecture it builds for into `nativephp/plugins/nativephp/plugin-node/` in your project, and checks the download against its checksum. Later builds use that copy. To download Node ahead of time, such as before you go offline, run:

```shell
php artisan node:download
```

## Choosing a Node version

The plugin carries Node 26, the default, and Node 24. To choose the line, publish the plugin's config file, `config/native/node.php`, with `php artisan vendor:publish`, and set `version`:

```php
/*
|--------------------------------------------------------------------------
| Node Version
|--------------------------------------------------------------------------
|
| Here you may choose the Node LTS line that is bundled with your app.
| Any LTS line which Node itself still supports may be chosen here.
| The build will list the available lines if you choose another.
|
*/

'version' => 26,
```

The next build downloads the line you chose. When the plugin does not carry that line, every build, `native:run` included, throws an `UnsupportedNodeVersionException`. Its message names the line you chose, the plugin's version and the lines it carries. A line that Node no longer supports, while the plugin still carries it, gives a warning, and the build goes on.

## Running a script

`node()` takes the command as an array, the script first and then its arguments, and an alias of your choosing:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::node(
    [base_path('resources/node/dist/import.js'), '--since=yesterday'],
    'import',
    env: ['IMPORT_FOLDER' => $folder],
);
```

The script must be inside the folder `base_path()` points at. Anything else is refused with a `StartupError`. The script runs in your app's root folder, so a relative path in it starts there. Your `.env` does not reach the script, so pass any key it needs in `env`.

The rest works as it does for `ChildProcess::start()`. `persistent`, `handlesOwnShutdown` and `middleware` take the same values, the script's output arrives as `MessageReceived` and `ErrorReceived` events, and `stop()`, `restart()` and `message()` take its alias. The full signature is `node($cmd, $alias, $env, $persistent, $handlesOwnShutdown, $middleware)`. See [Child Processes](../../background-work/child-processes).

## Bundling your JavaScript

Build your script and the packages it uses into one file, and run that file. Your project's `node_modules` folder is left out of your app by default, so a script that loads packages from it does not start inside your app. The plugin ships the `node` program only, without `npm` or `npx`, so install packages and build the file on your own machine. With esbuild:

```shell
npx esbuild resources/node/import.js --bundle --platform=node --outfile=resources/node/dist/import.js
```

Run it again after each change to the script, or add it to the scripts in your `package.json`. The build of your app does not run a bundler for you. If you would rather use Vite, build the script in its SSR mode and set `ssr.noExternal` to `true`, so the packages end up in the file.

## Native addons

Some packages come with a native addon, a `.node` file built for one architecture, which a bundler cannot put in the file. Ship each architecture's addon through the `bundle` list in `config/native/desktop.php`:

```php
'bundle' => [
    'macos-arm64' => [
        'resources/bundle/macos-arm64/better_sqlite3.node' => 'node/better_sqlite3.node',
    ],
    'macos-x64' => [
        'resources/bundle/macos-x64/better_sqlite3.node' => 'node/better_sqlite3.node',
    ],
],
```

Then hand the script the addon's path, which [`Bundled::path()`](../../data/bundled-files#finding-your-files) gives:

```php
use SuperNative\Desktop\Bundled\Bundled;
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::node(
    [base_path('resources/node/dist/import.js'), $database],
    'import',
    env: ['SQLITE_ADDON' => Bundled::path('node/better_sqlite3.node')],
);
```

```js
import Database from 'better-sqlite3';

const db = new Database(process.argv[2], { nativeBinding: process.env.SQLITE_ADDON });
```

## Starting other programs

The programs your app bundles are first on `PATH` in every child process, so a script that starts `node`, or another bundled program such as `ffmpeg`, finds it by its name:

```js
import { execFile } from 'node:child_process';

execFile('ffmpeg', ['-i', input, output]);
```

A login shell puts the system's folders first, so a program of the same name elsewhere on the Mac may run instead. See [Bundled Files](../../data/bundled-files#how-bundled-programs-find-each-other).

## Versions

The Node line is your setting, and the plugin's version follows semantic versioning for the plugin's own API:

- A Node update within your line arrives as a patch release of the plugin.
- A new LTS line becomes available in a minor release.
- Removing a line that Node no longer supports, or changing the default line, comes in a major release. The default stays the same for a whole major version.
- `composer update` never moves your app to another line.

## See also

- [Child Processes](../../background-work/child-processes): the events, stopping and restarting, and output middleware.
- [Bundled Files](../../data/bundled-files): the files and programs your app ships with.
- [Building Plugins](../building-plugins): how a plugin downloads files when your app is built.
