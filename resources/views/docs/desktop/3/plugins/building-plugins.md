---
title: Building Plugins
order: 200
---

A plugin is a Laravel package with a manifest, `nativephp.json`, that tells the build what to add to each app that registers it: Swift to compile, elements to draw, entries for the Info.plist and files to ship. A plugin names its Swift files in the `macos` section of its manifest, and `native:run` compiles them into each app that lists the plugin:

```json
{
    "namespace": "AcmeScanner",
    "bridge_functions": [
        { "name": "AcmeScanner.Scan", "ios": "AcmeScanFunction", "macos": "AcmeScanFunction" }
    ],
    "macos": {
        "sources": ["AcmeScanFunction.swift"]
    }
}
```

[Introduction](introduction) shows how an app installs and registers a plugin.

## The package

A plugin has the Composer type `nativephp-plugin`, or `nativephp-ui-plugin` for a package that brings elements, and names its service provider:

```json
{
    "name": "acme/scanner",
    "type": "nativephp-plugin",
    "extra": {
        "laravel": {
            "providers": ["Acme\\Scanner\\ScannerServiceProvider"]
        }
    }
}
```

`native:plugin:register` adds the first provider in that list to the app's `plugins()`. The manifest sits at the package's root, or wherever `extra.nativephp.manifest` points. A plugin's files are laid out like this:

```
acme-scanner/
├── composer.json
├── nativephp.json                The manifest
├── src/
│   ├── ScannerServiceProvider.php
│   ├── Scanner.php               The class that calls the Swift
│   └── Facades/Scanner.php
└── resources/
    ├── macos/                    The Swift for the Mac
    └── bundle/                   Files the plugin ships with each app
```

## The manifest

The manifest has the same shape as a mobile plugin's, with a separate section for the Mac:

| Key | What it holds |
|---|---|
| `namespace` | The plugin's name in Swift, such as `AcmeScanner`. Its files go into a folder of that name |
| `bridge_functions` | The functions its PHP calls, each with a `name` and the Swift type that answers it under `macos`, or under `ios` when the same Swift serves both |
| `components` | The element types it brings, each with its `type`, its PHP `element` class, its Blade component under `blade` when it has one, and its Swift view under `macos_renderer` or `ios_renderer` |
| `macos.bridge_functions`, `macos.components` | Functions and elements only the Mac has, in the same shape |
| `macos.info_plist` | Entries for the app's Info.plist. See [Info.plist entries](#infoplist-entries) |
| `macos.sources` | The Swift files and folders to compile into the app, by name |
| `macos.source_path` | Where those files are, when they are not in `resources/macos` |
| `assets` | The files the plugin ships with each app, in a part for each platform. See [Shipping files](#shipping-files) |
| `assets_class` | A class that downloads files when the app is built. See [Downloading files](#downloading-files) |

An entry under `macos` replaces a top-level entry with the same `name` or `type`, so the Mac may answer a shared function with different Swift. Keep what only the Mac has under `macos`, as NativePHP for Mobile leaves out a plugin whose top-level functions lack an iOS or Android class.

A package that already has Swift for iOS may point `source_path` at it, such as `resources/ios`, and list the files that compile on the Mac too. A function or a renderer is registered only when its Swift type is in one of the files listed, and `native:run` lists what each plugin registered.

Keep `macos` out of the manifest's `platforms` list, as that stops the plugin from loading on a phone. A plugin is a desktop plugin when it has a `macos` section, a desktop part under `assets`, or an `assets_class`. A plugin that only ships files needs no Swift and no `macos` section, as the [Node plugin](core/node) shows.

## Bridge functions

A bridge function is Swift that your PHP calls by name. The Swift type conforms to `BridgeFunction`: its `execute(parameters:)` takes the parameters PHP sent, and returns the dictionary PHP gets back:

```swift
import Foundation

class AcmeScanFunction: BridgeFunction {
    func execute(parameters: [String: Any]) throws -> [String: Any] {
        let folder = parameters["folder"] as? String ?? NSHomeDirectory()
        let files = (try? FileManager.default.contentsOfDirectory(atPath: folder)) ?? []

        return ["files": files]
    }
}
```

On the PHP side, `nativephp_call()` takes the name and the parameters as JSON and answers JSON. Wrap the call in a facade, so apps never call it directly:

```php
namespace Acme\Scanner;

class Scanner
{
    public function scan(string $folder): array
    {
        $answer = nativephp_call('AcmeScanner.Scan', json_encode(['folder' => $folder]));

        return json_decode((string) $answer, true)['files'] ?? [];
    }
}
```

A bridge function also answers in a job, an async task and a child process.

## Events

Swift tells your PHP that something happened with `NativeElementBridge.sendNativeEvent()`, which takes the class name of a PHP event and a payload:

```swift
NativeElementBridge.sendNativeEvent("Acme\\Scanner\\Events\\ScanFinished", payload: ["files": files])
```

The keys of the payload fill the event's constructor parameters by name:

```php
namespace Acme\Scanner\Events;

use Illuminate\Foundation\Events\Dispatchable;
use SuperNative\Core\Contracts\BroadcastsGlobally;

class ScanFinished implements BroadcastsGlobally
{
    use Dispatchable;

    public function __construct(public array $files) {}
}
```

The components of the main window hear the event with `#[On]`, and the keys of the payload fill the handler's parameters by name. A renderer passes its `surface`, as shown in [Elements](#elements), so the event goes to the window it is drawn in.

Laravel's listeners only run for an event that implements `BroadcastsGlobally`, as `ScanFinished` does. Such an event also reaches the components of every open window. An event without it reaches the `#[On]` handlers of one window, and no listener. See [Broadcasting](../digging-deeper/broadcasting).

## Elements

A plugin may bring a new element type, or draw a type such as `chip` or `button` differently. The layout and text types, such as `column` and `text`, are always drawn by the app. Declare the element in the manifest, with its PHP class and its Mac view:

```json
{
    "namespace": "AcmeChips",
    "components": [
        { "type": "chip", "element": "Acme\\Chips\\Chip", "macos_renderer": "AcmeChipRenderer" }
    ],
    "macos": {
        "sources": ["AcmeChipRenderer.swift"]
    }
}
```

The element class is registered for each app that lists the plugin, so its components may use `<native:chip>`. An element only the Mac has goes under `macos.components`.

The view is a SwiftUI view that takes the node. It draws the node's children with `RenderNode`, and sends its events to the window it is drawn in, through the `surfaceId` of its environment:

```swift
import SwiftUI

struct AcmeChipRenderer: View {
    let node: NativeUINode

    @Environment(\.surfaceId) private var surfaceId

    var body: some View {
        Button(node.props.getString("label")) {
            NativeElementBridge.sendPressEvent(node.onPress, nodeId: node.id, surface: surfaceId)
        }
    }
}
```

An event sent without a `surface` goes to the main window, whichever window it came from, so always pass it on.

## Info.plist entries

A plugin that needs an entry in the app's Info.plist, such as the text macOS shows when the plugin asks for the camera, lists it under `macos.info_plist`:

```json
{
    "macos": {
        "info_plist": {
            "NSCameraUsageDescription": "Acme Scanner uses the camera to scan your documents."
        }
    }
}
```

The entries are added to the app's Info.plist when it is built. Where the app already has an entry, such as its name or its URL scheme, the app's value stays.

## Shipping files

A plugin that ships files with each app, such as a program it runs, lists them under `assets`, the key mobile plugins use. Desktop reads its own parts, beside mobile's `ios` and `android`:

```json
{
    "assets": {
        "macos-arm64": {
            "bundle/macos-arm64/ffmpeg": "bin/acme-ffmpeg"
        },
        "macos-x64": {
            "bundle/macos-x64/ffmpeg": "bin/acme-ffmpeg"
        }
    }
}
```

Each part maps a source, a path from the plugin's `resources/` folder as on mobile, to a destination in the app. The parts are the layers of an app's own [`bundle` list](../data/bundled-files), and they work the same way:

- `macos` ships in every Mac build, `macos-arm64` in builds for Apple silicon, and `macos-x64` in builds for Intel Macs. Where `macos` and the architecture's part list one destination, the architecture's file wins.
- A destination in `bin/` makes the file a program: the build sets its executable permission and puts it on `PATH` by its own name. `bin` is flat, and every file outside it is a plain file.
- Files arrive byte for byte. Mobile fills `${UPPER_CASE}` placeholders in text files from the environment, while desktop copies every file as it is.
- A source that does not exist fails the build. On mobile, a missing source is skipped with a warning.
- Desktop skips `ios` and `android`. Any other key it does not know gives a warning that names your plugin and the key, and the build goes on.
- The build leaves every listed source out of the app's copy of `vendor`, so a program does not ship twice.

There is no part for every platform. A file that is the same everywhere needs no entry, as your plugin's folder ships with the app. Find it from your own code:

```php
$presets = json_decode(file_get_contents(dirname(__DIR__).'/resources/presets.json'), true);
```

Your plugin finds the files it bundled with [`Bundled`](../data/bundled-files#finding-your-files), as the app does:

```php
use Illuminate\Support\Facades\Process;
use SuperNative\Desktop\Bundled\Bundled;

$result = Process::run([Bundled::bin('acme-ffmpeg'), '-i', $video, '-frames:v', '1', $poster]);
```

## Downloading files

**When you need this:** a file is too big for a Composer package, or there is one for every platform and architecture, such as a runtime.

Name a class under `assets_class`:

```json
{
    "assets_class": "Acme\\Video\\VideoFiles"
}
```

The class implements `SuperNative\Desktop\Bundled\Contracts\BundlesFiles`. When an app is built, the build hands the class the platform and the architecture it builds for, and a download folder of the plugin's own in the app's project, `nativephp/plugins/<vendor>/<package>/`. The class downloads what is missing into that folder, checks each file against its checksum, and gives back each file with its destination, as `assets` lists them. The build treats these files and the plugin's `assets` as one list.

One class serves every platform. It runs in every build, `native:run` included, and not while `native:watch` runs. When it throws, the build stops, so say in the exception's message what went wrong and how to fix it.

For such a plugin, `native:plugin:register` says that the class downloads files when the app is built. To let developers download ahead of time, give your plugin an Artisan command that calls the same class, as the [Node plugin](core/node) does with `node:download`.

## When files collide

An app and its plugins share one set of destinations, so two files may claim one path:

- Within one list, the more specific layer wins: `macos-arm64` over `macos`.
- The app's own file wins over a plugin's, and the build says so in one line.
- Two plugins with one destination fail the build. The error names both plugins and the path, and suggests a prefix.

Give each destination your plugin's name, so it stays your own: a prefix for a program, such as `bin/acme-ffmpeg`, and a folder for any other file, such as `acme-video/`.

## A facade that works from a job

In a job, an async task or a child process, a facade call runs in that PHP. When a method needs the app's PHP, such as one that keeps state for the components, mark it, and a call to it is carried to the app's PHP, and its result comes back:

```php
use Illuminate\Support\Facades\Facade;
use SuperNative\Desktop\Forwarding\Concerns\ForwardsToApp;

class Library extends Facade
{
    use ForwardsToApp;

    protected static function getFacadeAccessor(): string
    {
        return LibraryManager::class;
    }
}
```

```php
use SuperNative\Desktop\Forwarding\Attributes\RunsInApp;

class LibraryManager
{
    #[RunsInApp]
    public function openBook(int $id): bool
    {
        // Runs in the app, also when a job calls Library::openBook().
    }

    public function coverPath(int $id): string
    {
        // Runs in the PHP that calls it.
    }
}
```

The attribute on the class marks every public method of it. Arguments and results cross as JSON, so pass plain values: strings, numbers, booleans and arrays. An exception the method throws in the app is thrown in the caller as the same class.

## Testing

Swift runs only inside an app. To try your plugin, require it in an app from a path repository, register it and build:

```shell
composer config repositories.acme-scanner path ../acme-scanner
composer require acme/scanner:@dev
php artisan native:plugin:register acme/scanner
php artisan native:run mac
```

The build names each plugin with the files it compiled, the elements it draws and the bridge functions it registered. It warns about a bridge function that none of the plugin's Swift files defines, as a call to it would go unanswered.

Tests run outside the app, where `nativephp_call()` does not exist. Keep the call in one class behind your facade, as `Scanner` above, so your tests and the tests of the apps that use your plugin may swap it:

```php
use Acme\Scanner\Facades\Scanner;

Scanner::shouldReceive('scan')->andReturn(['invoice.pdf']);
```

## Things to know

- Every plugin's Swift compiles into one module with your app's, so two files of one name clash. Start the name of each Swift file with your plugin's name, as in `AcmeScanFunction.swift`.
- A plugin's `init_function` does not run on a desktop yet.
- A plugin cannot bring Swift packages on a desktop yet.
- `${VAR}` placeholders in `macos.info_plist` are not filled in yet.

## See also

- [Introduction](introduction): installing and registering a plugin.
- [Bundled Files](../data/bundled-files): the files an app ships with, and how code finds them.
- [Node](core/node): a plugin that downloads its runtime when the app is built.
- [Where Your Code Runs](../the-basics/where-your-code-runs): the app's PHP, and the PHP of a job, a task and a child.
