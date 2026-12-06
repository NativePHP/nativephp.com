---
title: Plugins
order: 400
---

A plugin is a Composer package that adds native code to your app: functions your PHP may call, and elements your components may draw. A plugin for a desktop names its Swift files in the `macos` section of its `nativephp.json`, and once your app lists the plugin, `native:run` compiles them into your app:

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

## Using a plugin

Require the package with Composer, register it, then build your app again:

```shell
composer require acme/scanner
php artisan native:plugin:register acme/scanner
php artisan native:run mac
```

Only the plugins your app lists are compiled into it, so a package that another package pulls in never adds native code on its own. The list is `plugins()` in `app/Providers/NativeServiceProvider.php`, the same file NativePHP for Mobile uses. `native:install` writes the file, and `native:plugin:register` adds a plugin's service provider to it:

```php
public function plugins(): array
{
    return [
        \Acme\Scanner\ScannerServiceProvider::class,
    ];
}
```

Without a package name, `native:plugin:register` lets you pick from the plugins you have installed, and `--remove` takes a plugin off the list. `native:plugin:list` shows the plugins your app lists, and `--all` adds those it does not. Each build names a plugin that is installed but not listed, with the command that registers it, and leaves it out.

## Writing a plugin

A plugin is a Laravel package with the Composer type `nativephp-plugin`, or `nativephp-ui-plugin` for a package that brings elements:

```json
{
    "name": "acme/scanner",
    "type": "nativephp-plugin"
}
```

Its manifest is `nativephp.json` at the package's root. It has the same shape as a mobile plugin's, with a section of its own for the Mac:

| Key | What it holds |
|---|---|
| `namespace` | The plugin's name in Swift, such as `AcmeScanner`. Its files go into a folder of that name |
| `bridge_functions` | The functions its PHP calls, each with a `name` and the Swift type that answers it under `macos`, or under `ios` when the same Swift serves both |
| `components` | The element types it brings, each with its `type`, its PHP `element` class, its Blade component under `blade` when it has one, and its Swift view under `macos_renderer` or `ios_renderer` |
| `macos.bridge_functions`, `macos.components` | Functions and elements only the Mac has, in the same shape |
| `macos.info_plist` | Entries for your app's Info.plist, such as the text macOS shows when the plugin asks for the camera |
| `macos.sources` | The Swift files and folders to compile into the app, by name |
| `macos.source_path` | Where those files are, when they are not in `resources/macos` |

An entry under `macos` replaces a top-level entry with the same `name` or `type`, so the Mac may answer a shared function with Swift of its own. Keep what only the Mac has under `macos`: NativePHP for Mobile leaves out a plugin whose top-level functions lack an iOS or Android class, so a Mac-only function there would cost the plugin its phones.

The entries under `macos.info_plist` are added to your app's Info.plist when it is built. Where your app already has an entry, such as its name or its URL scheme, your app's value stays.

A package that already has Swift for iOS may point `source_path` at it, such as `resources/ios`, and list the files that compile on the Mac too. A function or a renderer is registered only when its Swift type is in one of the files listed. `native:run` lists each plugin with the elements and the functions it registered, so you can see what was left out.

Keep `macos` out of the manifest's `platforms` list. The `macos` section is what declares a plugin for the Mac, and a `platforms` list with `macos` in it stops the plugin from loading on a phone.

## Bridge functions

A bridge function is Swift that your PHP calls by name. The Swift type takes the parameters PHP sent and returns a dictionary:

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

The `BridgeFunction` protocol is the one mobile plugins use, so a function written for iOS compiles on the Mac, as long as the APIs it calls are there.

On the PHP side, call it with `nativephp_call()`, which takes the name and the parameters as JSON and answers JSON. Wrap the call in a facade of your own, so apps never call it directly:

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

## Elements

A plugin may bring an element type of its own, or draw a type such as `chip` or `button` in its own way. The layout and text types, such as `column` and `text`, are always drawn by the app. Declare the element in the manifest, with its PHP class and its Mac view:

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

When your app lists the plugin, its element class is registered for you, so your components may use `<native:chip>`. An element only the Mac has goes under `macos.components` instead, and a phone never sees it.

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

## A facade that works from a job

In a job, an async task or a child process, a facade call runs in that PHP. When your facade needs the app's own PHP, such as one that keeps state for the components, mark the methods that must run there. A call to one of them is carried to the app's PHP, and its result comes back:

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

## Things to know

- Every plugin's Swift compiles into one module with your app's, so two files of one name clash. Start the name of each Swift file with your plugin's name, as in `AcmeScanFunction.swift`.
- A plugin's `init_function` does not run on a desktop yet.
- A plugin cannot bring Swift packages on a desktop yet.
- `${VAR}` placeholders in `macos.info_plist` are not filled in yet.
