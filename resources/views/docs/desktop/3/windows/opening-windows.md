---
title: Opening Windows
order: 1
---

A window shows one [screen](../screens/screens) at a time. You open one with `Window::open()`, which shows the screen at a path and hands back the window, so you may change it at once:

```php
use SupaNative\Desktop\Facades\Window;

Window::open('settings')->title('Settings');
```

Every window has a key, here `settings`. The key is how you address the window afterwards, and with no path given, it is also the path of the screen the window shows: `Window::open('settings')` shows `/settings`.

## The windows your app starts with

Nothing opens a window until you open one. The windows your app starts with are opened in the `boot()` method of `app/Providers/NativeAppServiceProvider.php`, which `native:install` writes for you:

```php
namespace App\Providers;

use SupaNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        Window::open();
    }
}
```

With no arguments, `Window::open()` opens the main window. Its key is `main`, and as there is no `/main` screen, it shows the path in `default_window` of `config/native/desktop.php`, which is `/`. [App Lifecycle](../the-basics/app-lifecycle) explains when `boot()` runs.

## Keys and paths

Pass a path as the second argument to show another screen than the key's own:

```php
Window::open('preferences', '/settings/general');
```

To open several windows of one kind, put the instance in the key, as each key is one window:

```php
Window::open("invoice:{$invoice->id}", "/invoices/{$invoice->id}")
    ->title("Invoice {$invoice->number}");
```

A path that no screen claims throws a `ScreenNotFoundException`, which names the path and the route files where you may declare it.

## Opening a window that is open

`open()` never opens a second window under the same key:

- A key that is not open opens a window.
- An open key with a path shows that screen in the window, as a [navigation](../screens/navigation) would, and brings the window forward. Going back returns to the screen it showed before.
- An open key with no path, or with the path it already shows, brings the window forward and leaves its screen as it is.

So `Window::open('settings')` from a menu item opens the settings window the first time, and brings it forward after that.

## The window handle

`open()` returns a `SupaNative\Desktop\Window\Window`. Each setter on it applies to the window straight away, so you may change a window that has been open for an hour:

```php
$window = Window::open('settings');

$window->title('Privacy')->width(600)->alwaysOnTop();

$window->isFocused();
$window->navigate('/settings/privacy');
$window->route('settings.section', 'privacy');
$window->close();
```

`Window::get('settings')` returns the handle of an open window, and `Window::all()` returns every open window's handle, keyed by its key, with `main` first. [Appearance](appearance) lists the setters.

A handle of a window that has since closed never opens it again. Its setters, `navigate()`, `route()` and `state()` throw a `WindowNotOpenException`. Its `focus()`, `show()` and `hide()` do nothing, and its `close()`, `isOpen()` and `isFocused()` answer `false`.

## Working with a window by its key

The `Window` facade acts on a window by its key, which is the last argument and may be left out:

```php
Window::hide('settings');
Window::show('settings');
Window::focus('settings');
Window::resize(800, 600, 'settings');
Window::position(100, 100, true, 'settings');
Window::close('settings');
```

Each returns a boolean. A key that is not open answers `false` and does nothing, so closing a window the user has already closed is harmless.

With no key, the method acts on the current window: the window whose screen is handling the click, the event or the poll that runs. `Window::current()` returns its handle. Outside such a handler there is no current window, and a call without a key throws a `NoCurrentWindowException`:

```php
public function done(): void
{
    $this->save();

    Window::close();
}
```

A Laravel listener runs outside every screen, so it passes a key. A window event carries its window's key as `$event->id`, see [Window Events](window-events).

## Navigating from anywhere

`Window::navigate()` shows a path in the window that owns it, from code that has no screen, such as a listener, a menu item or a notification:

```php
Window::navigate('/invoices/42');
```

The window that [declares the path](declaring-windows) shows it, and opens if it is not open. A path no window declares goes to the current window, or to the main window outside a handler. Pass `focus: false` to update a window that is already open without bringing it forward.

## Closing the main window

Closing the main window, from PHP or with its close button, leaves your app running, as macOS apps do. The window comes back with `Window::open()`, with `Window::navigate()` to a path it owns, and when the user clicks your app in the Dock while none of its windows shows. It comes back with a new instance of its screen.

`AppShell::quit()` quits the app, and so do Cmd+Q and the Quit item of the app menu.

## Bringing a window forward

A window that opens, shows or takes focus asks macOS to bring your app forward with it, and macOS weighs that against what the user is doing. A window opened from a menu, a menu bar item, the Dock menu or a global shortcut comes forward. A window opened by code while the user works in another app, from a job or a timer, opens behind that app.

To ask for the user's attention without taking it, bounce the Dock icon with `Dock::bounce()` or send a [notification](../desktop-features/notifications). To bring the app forward regardless, call `AppShell::focus()`. Use it sparingly, as it takes the keyboard from the app the user is typing in.

## From a job, a task or a child process

The `Window` facade works from a [job](../background-work/jobs), an [async task](../background-work/async-tasks) and a PHP [child process](../background-work/child-processes). Each call runs in your app, which answers it. None of them handles a window's event, so `Window::current()` throws there, and every call names its window by key.

## Testing

`Window::fake()` replaces the window layer with a recorder. Nothing opens, and you assert on what your code asked for:

```php
use SupaNative\Desktop\Facades\Window;

Window::fake();

Window::open('main');
Window::open('settings')->title('Settings');
Window::navigate('/invoices/42');

Window::assertOpened('settings');
Window::assertApplied('settings', 'title', ['title' => 'Settings']);
Window::assertNavigated('main', '/invoices/42');
Window::assertNotOpened('reports');
```

The fake answers as the real layer would: `false` for a key that is not open, and the same exceptions. `Window::navigate()` follows your `Route::window()` groups. Call `handling('settings')` on the fake to act as if that window's screen handled the event, and `focusedOn('settings')` to set what `isFocused()` answers.

| Assertion | Passes when |
|---|---|
| `assertOpened($key, $path = null)`, `assertNotOpened($key)`, `assertNothingOpened()` | A window was, or was not, opened |
| `assertNavigated($key, $path)`, `assertNotNavigated($key, $path = null)` | A window was, or was not, sent a path |
| `assertClosed($key)`, `assertNotClosed($key)` | A window was, or was not, closed |
| `assertHidden($key)`, `assertShown($key)` | A window was hidden or shown |
| `assertFocused($key)`, `assertNotFocused($key)` | A window was, or was not, focused |
| `assertApplied($key, $property, $params = null)`, `assertNotApplied($key, $property)` | A setting was, or was not, applied |
| `assertMenuDeclared($window)`, `assertMenuRefreshed($window)` | A window's [menu](../desktop-features/menus) was declared or refreshed |

## Reference

| Method | Does |
|---|---|
| `open($key = 'main', $path = null)` | Opens, navigates or focuses a window, and returns its handle |
| `navigate($path, $focus = true)` | Shows a path in the window that owns it |
| `get($key)`, `all()`, `current()` | The handle of one window, of every open window, or of the current one |
| `close($key = null)`, `hide($key = null)`, `show($key = null)`, `focus($key = null)` | Closes, hides, shows or focuses a window |
| `resize($width, $height, $key = null)` | Sets the size of the window's content, in points |
| `position($x, $y, $animated = false, $key = null)` | Moves the window's top-left corner, measured from the top left of the main display |
| `maximize($key = null)`, `unmaximize($key = null)`, `minimize($key = null)` | Zooms, unzooms or minimizes a window |
| `fullscreen($fullscreen = true, $key = null)`, `alwaysOnTop($alwaysOnTop = true, $key = null)` | Turns full screen, or floating above other windows, on or off |
| `reload($key = null)` | Draws the window again from scratch. Its screen keeps its state |
| `isOpen($key)`, `isFocused($key)` | Whether a window is open, and whether it has focus |
