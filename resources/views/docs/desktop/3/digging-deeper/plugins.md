---
title: Plugins
order: 400
---

A plugin is a Composer package that adds native code to your app: functions your PHP may call, and elements your screens may draw. A plugin for a desktop names its Swift files in the `macos` section of its `nativephp.json`, and `native:run` compiles them into your app:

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

Require the package with Composer, then build your app again:

```shell
composer require acme/scanner
php artisan native:run mac
```

Each build reads the plugins your app has installed, copies their Swift into the app and registers it. There is no list of plugins to keep and nothing to publish. A package you remove is gone from the next build.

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
| `components` | The element types it brings, each with its `type`, its PHP `element` class and its Swift view under `macos_renderer` or `ios_renderer` |
| `macos.sources` | The Swift files and folders to compile into the app, by name |
| `macos.source_path` | Where those files are, when they are not in `resources/macos` |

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

A bridge function answers in a job, an async task and a child process too, not only in the app's own PHP.

## Elements

A plugin may bring an element type of its own, or draw a type such as `chip` or `button` in its own way. The layout and text types, such as `column` and `text`, are always drawn by the app. Register the PHP class in the package's service provider:

```php
use Acme\Chips\Chip;
use SuperNative\Core\Edge\ElementRegistry;

public function boot(): void
{
    ElementRegistry::register('chip', Chip::class, 'acme/chips');
}
```

Then declare its Mac view in the manifest:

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

In a job, an async task or a child process, a facade call runs in that PHP. When your facade needs the app's own PHP, such as one that keeps state for the screens, mark the methods that must run there. A call to one of them is carried to the app's PHP, and its result comes back:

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
