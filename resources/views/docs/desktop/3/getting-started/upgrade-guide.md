---
title: Upgrade Guide
order: 8
---

## Introduction

SuperNative Desktop v3 is a new foundation for NativePHP for Desktop. v2 ran your app as a web app inside Electron. v3 runs your app's PHP inside a native app, and your windows show native screens in place of web pages. Most facades keep their names and methods, but the way your app draws, starts and responds to the user is different.

This guide starts with the changes that touch most apps, and then goes through the facades one by one.

<aside>

#### v3 runs on Apple silicon Macs only

Windows, Linux and Intel Macs are coming. If your v2 app ships to those, keep it on v2 for now. See [Beta Status](../getting-started/beta-status).

</aside>

## Before you upgrade

Some data does not carry over by itself, so check these while your app still runs on v2:

- **Settings start empty.** v3 keeps [settings](../data/settings) in your app's database, and nothing imports v2's.
- **Strings from `System::encrypt()` do not decrypt in v3.** Decrypt what you need to keep in v2 first.
- **The `user_data` disk points at another folder:** `~/Library/Application Support/<bundle id>/user_data`.

## The big changes

### The package and its namespace

Replace `nativephp/desktop` with `supernative/desktop` in your `composer.json` and run `composer update`. Then rewrite the namespace in your code. Without `--apply`, the command only lists what it would change:

```shell
php artisan supanative:migrate
php artisan supanative:migrate --apply
```

The command swaps the `Native\Desktop` prefix for `SuperNative\Desktop`, and nothing more. Every class sits in the namespace of its feature, so many `use` lines need a further change by hand:

```php
use Native\Desktop\Events\Windows\WindowClosed; // [tl! remove]
use SuperNative\Desktop\Window\Events\WindowClosed; // [tl! highlight]
```

| v2 (`Native\Desktop\`) | v3 (`SuperNative\Desktop\`) |
|---|---|
| `Events\Windows\*` | `Window\Events\*` |
| `Events\App\*` | `AppShell\Events\*` |
| `Events\ChildProcess\*` | `ChildProcess\Events\*` |
| `Events\Menu\MenuItemClicked` | `Menu\Events\MenuItemClicked` |
| `Events\MenuBar\*` | `MenuBar\Events\*` |
| `Events\Notifications\*` | `Notification\Events\*` |
| `Events\PowerMonitor\*` | `System\Events\*` |
| `Events\Settings\SettingChanged` | `Settings\Events\SettingChanged` |
| `Menu\Menu` | `Menu\MenuBuilder` |
| `Menu\Items\Label` | `Menu\Items\Item` |
| `Enums\RolesEnum` | `Menu\Enums\MenuRole` |
| `Enums\SystemThemesEnum` | `AppShell\Enums\Theme` |
| `Enums\PowerStatesEnum`, `SystemIdleStatesEnum` | `System\Enums\PowerState`, `SystemIdleState` |
| `Enums\ThermalStatesEnum` | `SuperNative\Core\ThermalState` |
| `Windows\Window` | `Window\Window` |
| `ProgressBar` | `ProgressBar\ProgressBar` |
| `Menu\MenuBuilder`, the class behind the `Menu` facade | `Menu\MenuFactory` |
| `MenuBar\MenuBar`, `MenuBar\PendingCreateMenuBar` | `MenuBar\MenuBarItem`, the handle `MenuBar::create()` returns |
| `Notification`, the class behind the facade | `Notification\PendingNotification` |

The facades keep their names. Enum cases are written in the same style as everywhere else in v3: `Theme::Dark` where v2 had `SystemThemesEnum::DARK`. Exceptions end in `Exception`.

### The config file

`config/nativephp.php` becomes `config/native/desktop.php`, and every key moves from `config('nativephp.*')` to `config('native.desktop.*')`. Publish the new file and carry your values over:

```shell
php artisan vendor:publish --tag=native-desktop-config
```

A key you miss does not fail. It reads as `null`, so search your code for `nativephp.`. The keys `author`, `copyright`, `description`, `website`, `updater`, `prebuild`, `postbuild`, `nsis` and `binary_path` are not read in v3. See [Configuration](../getting-started/configuration).

### Screens replace web pages

A v2 window loaded a web page, so your UI was Livewire, Inertia or Blade. A v3 window shows a screen: a component that extends `SuperNative\Core\Edge\NativeComponent`, with a Blade view of native elements. Screens are declared in `routes/desktop.php`:

```php
// v2, routes/web.php
Route::get('/settings', SettingsPage::class);

// v3, routes/desktop.php
Route::native('/settings', Settings::class);
```

A route in `routes/web.php` does not reach a window, and JavaScript, Livewire and Inertia do not run in one. Run `php artisan native:install mac` to get a `routes/desktop.php` and a welcome screen to start from. Then read [Screens](../screens/screens).

If you would like to keep a page of your web app while you move, the [Web View](../edge-components/web-view) element shows it inside a screen.

An exception a screen throws shows the [error screen](../getting-started/development#the-error-screen) in its window, where v2 showed an error page, and goes to Laravel's exception handler. The other windows keep working.

### The provider

`NativeAppServiceProvider` stays where it is, and `boot()` still opens your first windows. The `ProvidesPhpIni` contract is gone, so a provider that still implements it does not load. Remove the `implements` clause and its import, and keep your `phpIni()` method:

```php
class NativeAppServiceProvider implements ProvidesPhpIni // [tl! remove]
class NativeAppServiceProvider // [tl! highlight]
```

`phpIni()` is read when your app is built, so a change needs a new `native:run`.

v2 ran `boot()` again when the Dock icon was clicked while no window was open. v3 runs `boot()` once, and a Dock click opens the main window on the `default_window` screen. `ApplicationBooted` fires once, too. See [App Lifecycle](../the-basics/app-lifecycle).

### Windows

`Window::open()` opens the window at once and returns a live handle, so each method you chain on it changes the open window. Settings that always hold for a window belong on its group in `routes/desktop.php`:

```php
// v2
Window::open('settings')->route('settings')->width(600);

// v3, routes/desktop.php
Route::window('settings', function () {
    Route::native('/settings', Settings::class);
})->width(600);

// v3, anywhere
Window::open('settings');
```

- `url()` and `route()` take a path or a route name of a screen. A web address does not load.
- `Window::all()` returns the open windows keyed by their key.
- `reload()` renders the window's screen again.
- `open()` throws a `SurfaceLimitExceededException` when 256 windows, panels and popovers are open at once.
- The web page methods, such as `showDevTools()`, `webPreferences()` and `zoomFactor()`, throw `WebViewMethodRemovedException`.
- Window events keep their names. `$id` is the window key, and `WindowClosed` adds `$reloading`.

See [Opening Windows](../windows/opening-windows).

### Events reach screens with #[On]

v2 broadcast its events on a `nativephp` channel, where JavaScript and Livewire listened with a `native:` prefix. v3 has no channel. A screen hears an event with the `#[On]` attribute, and a Laravel listener hears it as usual:

```php
// v2, a Livewire component
#[On('native:'.WindowFocused::class)]

// v3, a screen
use SuperNative\Core\Attributes\On;

#[On(WindowFocused::class)]
```

An event of your own that named `nativephp` in `broadcastOn()` implements `SuperNative\Core\Contracts\BroadcastsGlobally` instead. Every open window then hears it, wherever it was fired. See [Responding to Events](../the-basics/responding-to-events).

### Dialogs and alerts answer in callbacks

In v2, `Dialog::new()->open()` and `Alert::new()->show()` waited for the user and returned the answer. In v3 one PHP runs every window, so a call that waited would freeze them all. A dialog returns at once, and the answer runs your callback:

```php
$path = Dialog::new()->title('Pick a report')->open(); // [tl! remove]
Dialog::pickFiles() // [tl! highlight:start]
    ->title('Pick a report')
    ->pathsSelected(fn (PathsSelected $event) => $this->import($event->path())); // [tl! highlight:end]
```

Every call site of a v2 dialog changes. See [Dialogs and Alerts](../desktop-features/dialogs-and-alerts).

### Facades that moved

| v2 | v3 |
|---|---|
| `App` | `AppShell`, so it no longer collides with Laravel's `App` |
| `Shell` | `AppShell` for files, `Browser::open()` for web links |
| `Screen` | `Display`. In v3, a screen is what a window shows |
| `PowerMonitor` | `System` |
| `Process` | `System` and `AppShell` |
| `Alert` | `Dialog::alert()` |

## Facade by facade

### AppShell (v2's App and Shell)

- `App::badgeCount()` is `Dock::badge()`.
- `App::getLocale()`, `getSystemLocale()` and `getLocaleCountryCode()` are `System::language()`, `System::locale()` and `System::region()`.
- `App::showEmojiPanel()`, `isEmojiPanelSupported()` and `isRunningBundled()` are gone.
- `App::recentDocuments()` answers the list, and `openAtLogin()` returns what macOS reports after the change.
- `Shell::showInFolder()`, `openFile()`, `trashFile()` and `openExternal()` are on `AppShell`, and each returns a bool. `openFile()` returned `''` on success and returns `true` in v3, so `if ($error = Shell::openFile($path))` flips its meaning.
- `Browser::open($url)` opens a web link in the default browser.
- `System::theme()` is `AppShell::theme()`, which returns a string and takes a string or a `Theme` case.

### System (v2's PowerMonitor and Process)

| v2 | v3 |
|---|---|
| `PowerMonitor::getSystemIdleState($threshold)` | `System::idleState($threshold)` |
| `PowerMonitor::getSystemIdleTime()` | `System::idleTime()` |
| `PowerMonitor::isOnBatteryPower()` | `System::isOnBatteryPower()` |
| `PowerMonitor::getCurrentThermalState()` | `System::thermalState()`, a `ThermalState` of `Normal`, `Warm`, `Hot` or `Critical` |
| `Process::platform()` | `System::platform()`, which answers `macos` where v2 answered `darwin` |
| `Process::arch()` | `System::arch()` |
| `Process::uptime()` | `AppShell::uptime()` |
| `Process::fresh()->pid` | `AppShell::pid()` |

- `System::encrypt()`, `decrypt()` and `canEncrypt()` are gone. Use Laravel's `Crypt`.
- `System::print()`, `printToPDF()`, `printFile()`, `printers()`, `canPromptTouchID()` and `promptTouchID()` are gone.
- `System::timezone()` answers the Mac's time zone name, such as `Europe/Amsterdam`.

### Display (v2's Screen)

`Display::all()`, `primary()`, `active()`, `cursorPosition()` and `center()` (v2's `getCenterOfActiveScreen()`) return objects where v2 returned arrays, so `$display['workArea']['x']` becomes `$display->workArea->x`.

### Menus

- `Menu::create()` is gone. Build a menu with the `Menu` facade and set it with `AppShell::menu()`.
- `Menu::link()` and `Menu::route()` take the label first.
- `Menu::default()` returns v2's menus without setting them.
- `Menu::reload()` and `Menu::devTools()` are gone, as no window has a web page to reload.
- `Menu::label()` still works, and is deprecated. Use `Menu::item()`, with `hotkey()` for the shortcut.
- A link without `openInBrowser()` opens a path of your app. A web address needs `openInBrowser()`.
- `Native.contextMenu()` and the `ContextMenu` facade become the `:menu` and `:context-menu` attributes of an element.

```php
Menu::create(Menu::app(), Menu::make(Menu::link('/help', 'Help'))); // [tl! remove]
AppShell::menu(Menu::make(Menu::app(), Menu::make(Menu::link('Help', '/help')))); // [tl! highlight]
```

See [Menus](../desktop-features/menus).

### MenuBar

- `MenuBar::create()` makes the item at once and returns its handle. It takes a key, so your app may have several items: `MenuBar::create('tasks')`.
- `create()` leaves the Dock icon alone, and `showDockIcon()` is gone. Set the `dock` option to `never` for an app that lives in the menu bar.
- An item has a panel only when you give it `url()`, `route()` or a `Route::menuBar()` declaration. Call one of them before the panel's settings, such as `width()`. The path needs a screen, and a web address throws a `ScreenNotFoundException`.
- `withContextMenu()` is `contextMenu()`, and `showContextMenu()` is `openMenu()`. `onlyShowContextMenu()`, `position()`, `windowPosition()` and `webPreferences()` are gone.
- `MenuBarShown` and `MenuBarHidden` are `WindowShown` and `WindowHidden`, with the item's key as `$id`. `MenuBarCreated` and `MenuBarDoubleClicked` are gone.

See [Menu Bar Apps](../desktop-features/menu-bar-apps).

### Dialogs and alerts

- `Dialog::new()->open()` is `Dialog::pickFiles()` or `Dialog::pickFolders()`, and `save()` is `Dialog::saveFile()`. The options keep their names.
- The answer is always a list: `$event->paths`, with `$event->path()` for the first. A cancel fires `Cancelled`.
- `Alert::new()->show($message)` is `Dialog::alert($title, $message)`, with one `action()` per button.
- `defaultId()` and `cancelId()` become `primary: true` and `style: 'cancel'` on a button.
- `asSheet()` takes a window key.

### Notifications

The old method names throw, and the message names the new one:

```php
Notification::title('Done')->reference($id)->addAction('Open')->event(OpenReport::class)->show(); // [tl! remove]
Notification::title('Done')->id($id)->action('Open')->clicked(OpenReport::class); // [tl! highlight]
```

- `hasReply($placeholder)` is `reply(placeholder: $placeholder)`, and `Notification::new()` is gone.
- A notification shows when its statement ends. `show()` returns nothing.
- The events carry `$id` where v2's carried `$reference`.
- The first notification asks the user for permission.

See [Notifications](../desktop-features/notifications).

### Dock

- `Dock::badge()` sets the badge, and `null` clears it.
- `Dock::icon()` takes the path of an image, and `Dock::resetIcon()` puts your app's icon back.
- `Dock::bounce()` takes `'informational'` or `'critical'`, or a `DockBounce` case.
- `Dock::menu()` takes a menu class, a closure, a `MenuBuilder` or a list of items.

### Clipboard

- `Clipboard::html()` also copies a plain text version.
- `Clipboard::image()` takes a full path or a data URL, and throws `ClipboardImageException` for anything else.

### Global shortcuts

`GlobalShortcut::register()` returns `false` for a combination another app holds, with the reason in the log. `registerOrFail()` throws there. A shortcut may have a `name()`, and `get()` and `all()` return what your app holds.

### Settings

`get()`, `set()`, `forget()` and `clear()` keep their signatures. `set()` writes at the end of its statement, so you may chain `->encrypt()` on it. `SettingChanged` carries the top-level key and its value, and a screen's `#[On]` does not hear it. See [Settings](../data/settings#responding-to-changes).

### Child processes

- `ChildProcess::node()` is gone. Start `node` with `start()`.
- A program you `start()` no longer gets the variables of your `.env`. Pass the ones it needs in `env`.
- The script you give `php()` must be inside your app. PHP options such as `-r` throw, and ini settings go in `iniSettings`.
- `php()` and `artisan()` run the PHP inside your app, so `NATIVEPHP_PHP_BINARY_PATH` is not read, and a script cannot start `php` itself.
- Output arrives one line per event.
- `restart()` also starts a process that has exited.
- A screen may listen for one process: `#[On(MessageReceived::class, when: ['alias' => 'encode'])]`.

See [Child Processes](../background-work/child-processes).

### Jobs and the scheduler

- No job worker runs until you add one under `queue_workers`. Each runs inside your app.
- `QueueWorker::up()`, `down()` and `fake()` are gone.
- A `dispatchSync()` in a screen holds every window until the job ends. Dispatch slow jobs to a worker.
- The schedule runs inside your app, in the Mac's time zone unless you set `app.schedule_timezone`. `schedule:work` is not needed.
- Laravel's `Concurrency` runs each closure as an async task inside your app. See [Concurrency](../background-work/concurrency).

See [Jobs](../background-work/jobs) and [Scheduling](../background-work/scheduling).

### The database

Your app's database is the default `sqlite` connection, and v2's `nativephp` connection is gone. See [Databases](../data/databases).

`native:migrate`, `native:migrate:fresh`, `native:seed` and `native:db:wipe` are `native:db migrate`, `fresh`, `seed` and `wipe`. The old names still work. Options that pointed a command elsewhere, such as `--database` and `--path`, are gone. The development database lives in your development build's storage folder, where v2 kept it in `database/nativephp.sqlite`.

### Files

The disks keep their names. The `recent` and `extras` disks are gone.

### Testing

`PowerMonitor::fake()` is `System::fake()`, `Shell::fake()` is `AppShell::fake()`, and `QueueWorker::fake()` is gone. `Window::fake()` has assertions of its own. Dialogs, notifications, the clipboard, settings, the browser and async tasks have fakes too. See [Fakes](../testing/fakes).

### The app icon

`public/icon.icns` and `public/icon.png` are read as in v2. A PNG must be square and at least 1024 by 1024 pixels, and `icon.ico` is not read. See [Project Structure](../getting-started/project-structure#your-apps-name-and-icon).

### Commands

`native:serve`, `native:reset` and `native:publish` are gone. Building your app for distribution is coming. See [Publishing](../publishing/publishing).
