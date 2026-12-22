---
title: Building Plugins
order: 200
---

A plugin is a Laravel package with a manifest, `nativephp.json`, that tells the build what to add to each app that registers it: native code to compile, elements to draw, settings for the app and files to ship. On macOS, a plugin's native code is Swift, listed in the `macos` section of its manifest, and `native:run` compiles it into each app that lists the plugin:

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

## Creating a plugin

The quickest way to start is the scaffolding command:

```shell
php artisan native:plugin:create
```

It asks for the plugin's name and namespace, and whether the plugin brings elements, then writes the package: its `composer.json`, a manifest with a `macos` section, a service provider, a facade, a bridge function with its native code, and a test. `--namespace` and `--path` answer the questions up front, and `--force` overwrites files that are already there.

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
│   ├── Scanner.php               The class that calls the native code
│   └── Facades/Scanner.php
└── resources/
    ├── macos/                    The native code for macOS
    └── bundle/                   Files the plugin ships with each app
```

## The manifest

The manifest has the same shape as a mobile plugin's. What is the same everywhere, such as the plugin's `namespace`, its `bridge_functions` and its `components`, sits at the top level. What belongs to one platform sits in that platform's section, `macos` for the Mac, beside mobile's `ios` and `android`. Every key is listed in the [Reference](#reference) below.

An entry under `macos` replaces a top-level entry with the same `name` or `type`, so the Mac may answer a shared function with different native code. Keep what only the Mac has under `macos`, as NativePHP for Mobile leaves out a plugin whose top-level functions lack an iOS or Android class.

A plugin is a desktop plugin when it has a `macos` section, a desktop part under `assets`, or an `assets_class`. A plugin that only ships files needs no native code and no `macos` section, as the [Node runtime plugin](core/node-runtime) shows. Keep `macos` out of the manifest's `platforms` list, as that stops the plugin from loading on a phone.

The `namespace` must be a valid PHP identifier, such as `AcmeScanner`. A registered plugin whose manifest cannot be read, or breaks a rule like this one, fails the build with the plugin's name and the reason.

## Bridge functions

A bridge function is native code that your PHP calls by name. It takes the parameters PHP sent, and answers with `BridgeResponse`:

```swift
import Foundation

class AcmeScanFunction: BridgeFunction {
    func execute(parameters: [String: Any]) throws -> [String: Any] {
        guard let folder = parameters["folder"] as? String else {
            throw BridgeError.invalidParameters("folder is required")
        }

        let files = (try? FileManager.default.contentsOfDirectory(atPath: folder)) ?? []

        return BridgeResponse.success(data: ["files": files])
    }
}
```

`BridgeResponse.success(data:)` hands the dictionary to PHP. To report a failure, return `BridgeResponse.error(code:message:data:)`, or throw a `BridgeError`: `functionNotFound`, `invalidParameters`, `executionFailed`, `permissionDenied`, `permissionRequired` or `unknownError`. Any other error that a function throws reaches PHP as `UNKNOWN_ERROR`.

These are the types the mobile plugin docs use, so a bridge function written for iOS works on the Mac too, as long as the Apple APIs it calls exist on macOS. A package that already has Swift for iOS may point `macos.source_path` at it, such as `resources/ios`, and list the files to compile for the Mac. The Swift of every plugin compiles into one module with the app's, so two files of one name clash. Start the name of each file with your plugin's name, as in `AcmeScanFunction.swift`.

On the PHP side, `nativephp_call()` takes the name and the parameters as JSON, and answers JSON. A failure answers with a `status` of `error`, a `code`, a `message` and the `data` you passed. Wrap the call in a class behind your facade, so apps never call it directly:

```php
namespace Acme\Scanner;

use Acme\Scanner\Exceptions\ScanFailedException;

class Scanner
{
    public function scan(string $folder): array
    {
        $answer = json_decode((string) nativephp_call('AcmeScanner.Scan', json_encode(['folder' => $folder])), true);

        if (($answer['status'] ?? null) === 'error') {
            throw new ScanFailedException($answer['message']);
        }

        return $answer['files'] ?? [];
    }
}
```

A bridge function also answers in a job, an async task and a child process.

A [page of your app in a web view](../edge-components/web-view#javascript) may call it from script with `BridgeCall()`, by the name in the plugin's manifest:

```js
import { BridgeCall } from '#nativephp';

const { files } = await BridgeCall('AcmeScanner.Scan', { folder: '/Users/ada/Desktop' });
```

## Events

Native code tells your PHP that something happened by sending an event, with the class name of a PHP event and a payload:

```swift
LaravelBridge.shared.send?("Acme\\Scanner\\Events\\ScanFinished", ["files": files])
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

The components of the main window hear the event with `#[On]`, and the keys of the payload fill the handler's parameters by name. A renderer sends its events with `NativeElementBridge.sendNativeEvent()` and passes its `surfaceId` as the `surface`, as shown in [Elements](#elements), so they go to the window it is drawn in.

Laravel's listeners only run for an event that implements `BroadcastsGlobally`, as `ScanFinished` does. Such an event also reaches the components of every open window. An event without it reaches the `#[On]` handlers of one window, and no listener. See [Broadcasting](../digging-deeper/broadcasting).

## Elements

A plugin may bring a new element type, or draw a type such as `chip` or `button` differently. The layout and text types, such as `column` and `text`, are always drawn by the app. Declare the element in the manifest, with its PHP class and its native view:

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

On macOS, the view is a SwiftUI view that takes the node. It draws the node's children with `RenderNode`, and sends its events to the window it is drawn in, through the `surfaceId` of its environment:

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

## Starting up

**When you need this:** an SDK must be set up before any bridge function runs.

Name a function under `macos.init_function`, and the app calls it once when it starts, before the bridge functions are available:

```json
{
    "macos": {
        "init_function": "AcmeScannerInit.initialize"
    }
}
```

Keep it fast, as the app waits for it. To run code at a later point of the start, register it with `NativePHPPluginRegistry`. `registerOnAppLaunch` runs while the app launches, and `registerOnAppReady` once your app's PHP has booted:

```swift
NativePHPPluginRegistry.shared.registerOnAppReady("AcmeScanner") {
    AcmeScanWatcher.shared.start()
}
```

## Info.plist entries

A plugin that needs an entry in the app's Info.plist, such as the text macOS shows when the plugin asks for the camera, lists it under `macos.info_plist`:

```json
{
    "macos": {
        "info_plist": {
            "NSCameraUsageDescription": "Acme Scanner uses the camera to scan your documents.",
            "AcmeScannerLicenseKey": "${ACME_SCANNER_LICENSE}"
        }
    }
}
```

The entries are added to the app's Info.plist when it is built. Where the app already has an entry, such as its name or its URL scheme, the app's value stays.

A `${NAME}` placeholder in a manifest value is filled in from the app's environment when the app is built. A variable that is not set leaves the placeholder as it is, with a warning. Declare the variables your plugin needs as [secrets](#secrets), so a missing one fails the build. Placeholders are filled in manifest values only, never in the files a plugin ships.

To translate the entries, add `macos.info_plist_localizations`, with a block for each locale:

```json
{
    "macos": {
        "info_plist_localizations": {
            "nl": {
                "NSCameraUsageDescription": "Acme Scanner gebruikt de camera om je documenten te scannen."
            }
        }
    }
}
```

The build writes a `<locale>.lproj/InfoPlist.strings` file for each locale, and macOS shows the string in the user's language. A key that a locale leaves out falls back to `info_plist`. A `CFBundleLocalizations` key in `macos.info_plist` is ignored.

## Entitlements

A plugin that needs an entitlement, such as access to the camera or to an app group, lists it under `macos.entitlements`:

```json
{
    "macos": {
        "entitlements": {
            "com.apple.security.device.camera": true,
            "com.apple.security.application-groups": ["group.com.acme.scanner"]
        }
    }
}
```

The entries are merged into the app's entitlements when it is built. A value is a boolean, an array or a string. Many entitlements also need a matching capability in the Apple Developer account that signs the app.

## Dependencies

On macOS, a plugin's dependencies are Swift packages. List them under `macos.dependencies.swift_packages`:

```json
{
    "macos": {
        "dependencies": {
            "swift_packages": [
                { "url": "https://github.com/apple/swift-collections", "version": "1.1.0" }
            ]
        }
    }
}
```

The build adds each package to the project the app is built from.

## Minimum macOS version

SuperNative Desktop runs on macOS 14 and later. When your plugin needs a newer version, say so under `macos.min_version`:

```json
{
    "macos": {
        "min_version": "15.0"
    }
}
```

When an app is built for an older version than the plugin needs, the build warns.

## Secrets

A plugin that needs an API key or a token declares it under `secrets`, the key mobile plugins use:

```json
{
    "secrets": {
        "ACME_SCANNER_LICENSE": {
            "description": "Your licence key, from acme.test/account",
            "required": true
        }
    }
}
```

`required` is `true` unless you say otherwise. Before it compiles any plugin, the build checks that every required secret is set, and fails with the names the developer has to add to `.env`. Use a secret in a manifest value as a `${ACME_SCANNER_LICENSE}` placeholder, as in [Info.plist entries](#infoplist-entries).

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
- Files arrive byte for byte. Mobile fills `${UPPER_CASE}` placeholders in the text files a plugin ships, while desktop copies every file as it is.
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

For such a plugin, `native:plugin:register` says that the class downloads files when the app is built. To let developers download ahead of time, give your plugin an Artisan command that calls the same class, as the [Node runtime plugin](core/node-runtime) does with `node:download`.

## When files collide

An app and its plugins share one set of destinations, so two files may claim one path:

- Within one list, the more specific layer wins: `macos-arm64` over `macos`.
- The app's own file wins over a plugin's, and the build says so in one line.
- Two plugins with one destination fail the build. The error names both plugins and the path, and suggests a prefix.

Give each destination your plugin's name, so it stays your own: a prefix for a program, such as `bin/acme-ffmpeg`, and a folder for any other file, such as `acme-video/`.

## Lifecycle hooks

**When you need this:** your plugin has to run code while an app is built, such as checking a licence before the native code is compiled. For files, use [`assets`](#shipping-files) and [`assets_class`](#downloading-files) instead.

A hook is an Artisan command your plugin registers. Name it under `macos.hooks`:

```json
{
    "macos": {
        "hooks": {
            "pre_compile": "nativephp:acme-scanner:check-license"
        }
    }
}
```

| Hook | When it runs |
|---|---|
| `pre_compile` | Before the plugins' native code is compiled |
| `post_compile` | After the native code, the Info.plist entries, the entitlements and the packages are in place |
| `post_build` | After the app is built |

The top-level `hooks` key stays mobile's, so a hook written for phones never runs in a desktop build. A `pre_compile` or `post_compile` hook that fails stops the build, and a `post_build` hook that fails gives a warning.

A hook command extends `NativePluginHookCommand`, and is registered in your service provider as any package's command:

```php
namespace Acme\Scanner\Commands;

use SuperNative\Desktop\Plugin\NativePluginHookCommand;

class CheckLicense extends NativePluginHookCommand
{
    protected $signature = 'nativephp:acme-scanner:check-license';

    public function handle(): int
    {
        if (! file_exists(base_path('acme-scanner.lic'))) {
            $this->error('Acme Scanner needs its acme-scanner.lic in your project root.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
```

The build passes the command mobile's options and the architecture it builds for, `--arch`. The base command reads them for you:

- `$this->platform()` gives `'macos'`, and `$this->isMacos()` checks for it.
- `$this->option('arch')` gives `'arm64'` or `'x64'`.
- `$this->buildPath()` is the project the app is built from, and `$this->pluginPath()` your plugin's folder.
- `$this->appId()` is the app's id, `$this->config()` the build's settings, and `$this->allPlugins()` every registered plugin.

## A facade that works from a job

In a job, an async task, a child process or a page in a web view, a facade call runs in that PHP. When a method needs the app's PHP, such as one that keeps state for the components, mark it, and a call to it is carried to the app's PHP, and its result comes back:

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

## Validating

Run the validator before you build, from an app that has your plugin installed:

```shell
php artisan native:plugin:validate
```

It checks every installed plugin, or only the one whose folder you pass. For the Mac it checks that the manifest loads and its `namespace` is valid, that the native code files in `macos.sources` exist and define each bridge function and renderer the manifest names, that `macos.info_plist` holds keys and values, that the `assets` keys are known and their sources exist, that the `assets_class` implements `BundlesFiles`, and that the hooks name commands.

A build runs the same checks on every registered plugin and fails on a broken one, as it fails when two registered plugins share a namespace, a bridge function name or an element type.

## Testing

Native code runs only inside an app. To try your plugin, require it in an app from a path repository, register it and build:

```shell
composer config repositories.acme-scanner path ../acme-scanner
composer require acme/scanner:@dev
php artisan native:plugin:register acme/scanner
php artisan native:run mac
```

The build names each plugin with the files it compiled, the elements it draws and the bridge functions it registered.

Your plugin's PHP is tested with the bridge fake. While it is enabled, every `nativephp_call()` is recorded, and answered with the response you give it:

```php
use Acme\Scanner\Facades\Scanner;
use SuperNative\Desktop\Testing\FakeBridge;

it('lists the scanned files', function () {
    $bridge = FakeBridge::enable()->respondTo('AcmeScanner.Scan', ['files' => ['invoice.pdf']]);

    expect(Scanner::scan('/Users/ada/Inbox'))->toBe(['invoice.pdf']);

    $bridge->assertCalled('AcmeScanner.Scan', fn (array $params) => $params['folder'] === '/Users/ada/Inbox');
});
```

A response may also be a closure that gets the parameters. The fake has `assertCalled()`, `assertNotCalled()`, `assertCalledTimes()`, `assertCallOrder()` and `assertNothingCalled()`, and `callsTo()` gives the parameters of each call to one function.

The fake is macroable, so your plugin may ship assertions in its own words for the apps that use it. Register them in your service provider's `boot()`:

```php
use SuperNative\Desktop\Testing\FakeBridge;

FakeBridge::macro('assertScanned', function (string $folder) {
    return $this->assertCalled('AcmeScanner.Scan', fn (array $params) => $params['folder'] === $folder);
});
```

## Reference

| Key | What it holds |
|---|---|
| `namespace` | The plugin's name in its native code, such as `AcmeScanner`. Its files go into a folder of that name |
| `bridge_functions` | The functions its PHP calls, each with a `name` and the type that answers it on each platform: `macos`, or `ios` when one Swift type serves the iPhone and the Mac |
| `components` | The element types it brings, each with its `type`, its PHP `element` class, its Blade component under `blade` when it has one, and its view under `macos_renderer`, or `ios_renderer` when one view serves both |
| `assets` | The files the plugin ships with each app, in a part for each platform. See [Shipping files](#shipping-files) |
| `assets_class` | A class that downloads files when the app is built. See [Downloading files](#downloading-files) |
| `secrets` | The environment variables the plugin needs. See [Secrets](#secrets) |
| `macos.sources` | The native code files and folders to compile into the app, by name |
| `macos.source_path` | Where those files are, when they are not in `resources/macos` |
| `macos.bridge_functions`, `macos.components` | Functions and elements only the Mac has, in the same shape |
| `macos.init_function` | A function the app calls when it starts. See [Starting up](#starting-up) |
| `macos.info_plist`, `macos.info_plist_localizations` | Entries for the app's Info.plist, and their translations. See [Info.plist entries](#infoplist-entries) |
| `macos.entitlements` | Entitlements for the app. See [Entitlements](#entitlements) |
| `macos.dependencies` | Swift packages. See [Dependencies](#dependencies) |
| `macos.min_version` | The oldest macOS the plugin runs on. See [Minimum macOS version](#minimum-macos-version) |
| `macos.hooks` | Artisan commands that run while the app is built. See [Lifecycle hooks](#lifecycle-hooks) |

## See also

- [Introduction](introduction): installing and registering a plugin.
- [Bundled Files](../data/bundled-files): the files an app ships with, and how code finds them.
- [Node Runtime](core/node-runtime): a plugin that downloads its runtime when the app is built.
- [Where Your Code Runs](../the-basics/where-your-code-runs): the app's PHP, and the PHP of a job, a task and a child.
