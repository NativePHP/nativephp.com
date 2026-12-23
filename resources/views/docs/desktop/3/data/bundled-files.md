---
title: Bundled Files
order: 400
---

Some apps need files that differ by platform or by processor, such as a program like `ffmpeg`. List them under `bundle` in `config/native/desktop.php`, and each build copies the right ones into your app:

```php
'bundle' => [
    'macos-arm64' => [
        'resources/bundle/macos-arm64/ffmpeg' => 'bin/ffmpeg',
    ],
    'macos-x64' => [
        'resources/bundle/macos-x64/ffmpeg' => 'bin/ffmpeg',
    ],
],
```

Your code finds the program with `Bundled::bin()`:

```php
use Illuminate\Support\Facades\Process;
use SuperNative\Desktop\Bundled\Bundled;

$result = Process::run([Bundled::bin('ffmpeg'), '-i', $video, '-vn', $audio]);
```

## Listing your files

Each entry maps a source, a path from your project's root, to a destination inside your app. The keys are layers, and a build adds up the layers for what it builds:

| Key | Ships in |
|---|---|
| `macos` | Every build for the Mac |
| `macos-arm64` | Builds for Apple silicon Macs |
| `macos-x64` | Builds for Intel Macs |

A destination never names the architecture, so your code asks for `bin/ffmpeg` on every Mac. When `macos` and the architecture's layer list one destination, the architecture's file wins. Here, `yt-dlp` is one file for every Mac, a script ships in Mac builds only, and `ffmpeg` comes in a build for each architecture:

```php
'bundle' => [
    'macos' => [
        'resources/bundle/macos/yt-dlp' => 'bin/yt-dlp',
        'resources/bundle/macos/reveal-in-terminal.scpt' => 'scripts/reveal-in-terminal.scpt',
    ],
    'macos-arm64' => [
        'resources/bundle/macos-arm64/ffmpeg' => 'bin/ffmpeg',
    ],
    'macos-x64' => [
        'resources/bundle/macos-x64/ffmpeg' => 'bin/ffmpeg',
    ],
],
```

Any other key fails the build, so a typo such as `mac` never leaves a file out without a word.

### Files that are the same everywhere

There is no layer for every platform. A file that is the same everywhere, such as a JSON file or a template, already ships with your app, as the rest of your project does. Read it from `base_path()`:

```php
$presets = json_decode(file_get_contents(base_path('resources/data/presets.json')), true);
```

### Files from a plugin

Your app chooses every file it ships, and a [plugin](../plugins/introduction) never adds one by itself. When a plugin has files for your app, its README gives you the lines to add to the list:

```php
'bundle' => [
    'macos' => [
        'vendor/acme/video/resources/bundle/thumbnail.sh' => 'bin/acme-thumbnail',
    ],
    'macos-arm64' => [
        'nativephp/plugins/nativephp/plugin-node/arm64/node' => 'bin/node',
    ],
],
```

A file that comes with the plugin's package has a path in `vendor`. A file that the plugin downloads is in `nativephp/plugins/<vendor>/<package>/`, and you run the plugin's own command to download it. Builds do not download files for you.

## Programs

A destination in `bin/` makes the file a program. The build sets its executable permission, and the `bin` folder is first on `PATH` for your app's PHP and for every child process.

`bin` is flat: every file in it is a program, found by its own name, and a folder inside `bin` fails the build. Every file outside `bin` is a plain file. It is not made executable, and it is not on `PATH`. A file that is not a program, such as a config file or a library, does not belong in `bin`.

Your own programs and the ones you list from a plugin share `bin`, so give each one a name no other program is likely to take, such as `uptime-agent` rather than `agent`.

## Finding your files

In the built app, programs sit in `Contents/Helpers/`, and every other file in `Contents/Resources/bundled/`. Your code does not need those folders: `Bundled::bin()` gives the full path of a program, and `Bundled::path()` the full path of any other bundled file:

```php
use SuperNative\Desktop\Bundled\Bundled;
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::start(
    [Bundled::bin('yt-dlp'), '--extract-audio', $url],
    'download',
);

ChildProcess::start(
    ['osascript', Bundled::path('scripts/reveal-in-terminal.scpt'), $folder],
    'reveal',
);
```

`bin()` takes the program's name without an extension, and adds the one the platform needs. Both throw an exception when the file is not in this build, such as a program you list under `macos-arm64` alone, in a build for an Intel Mac. Outside your app, as in your tests, there is no build, so both throw there too.

The same files are on two read-only disks, `bundled` for the files and `bundled_bin` for the programs, for when you would rather use Laravel's `Storage` facade:

```php
use Illuminate\Support\Facades\Storage;

Storage::disk('bundled')->exists('scripts/reveal-in-terminal.scpt');

Storage::disk('bundled_bin')->files();
```

## How bundled programs find each other

As `bin` is first on `PATH`, a bundled program that starts another by its name gets the bundled one. A shell command that pipes `yt-dlp` into `ffmpeg` needs no paths:

```php
ChildProcess::start(
    ['sh', '-c', 'yt-dlp -o - "$URL" | ffmpeg -i - -vn "$OUTPUT"'],
    'extract-audio',
    env: ['URL' => $url, 'OUTPUT' => $audio],
);
```

Use `PATH` for this, and call your own programs from PHP with `Bundled::bin()`. A login shell, such as `zsh -l`, puts the system's folders before `bin`, so a program of the same name elsewhere on the Mac, such as one from Homebrew, may run instead of yours without a word.

## When your app is built

`native:run` and every other build copy the files of the layers they build for. Each build:

- Fails on a key it does not know, and on a source that does not exist. When a plugin downloads the missing file, the message names the plugin, so you know whose README to open.
- Fails when a program under `macos-arm64` is not built for Apple silicon, or one under `macos-x64` is not built for Intel Macs.
- Leaves every source you list out of your app's copy of your project, for every layer, so a program does not ship twice.
- Copies each file byte for byte.
- Prints one line with the number of files, the number of programs and their total size.

## During development

`native:run` copies your files as every build does, so `Bundled::bin()` and `Bundled::path()` answer the same way in development. While `native:watch` runs, a bundled file you change in one of the folders it watches is copied to its place in your app, and a program gets its executable permission again.

Run `native:run` again after you change the `bundle` list itself.

## What to bundle

Bundle what your app needs to run, and what changes only when you release a new version of your app. A file that is downloaded and updated apart from your app, such as a language model your user picks, belongs in your app's data folder. Fetch it while your app runs, in an [async task](../background-work/async-tasks) so your windows stay responsive, and keep it on the `user_data` disk. See [Files](files).

## See also

- [Files](files): the disks for the user's folders and your app's own data.
- [Child Processes](../background-work/child-processes): running a program beside your app.
- [Building Plugins](../plugins/building-plugins): how a plugin offers files and programs to your app.
- [Node Runtime](../plugins/core/node-runtime): a plugin that downloads the Node runtime for your app.
