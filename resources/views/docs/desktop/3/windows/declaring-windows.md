---
title: Declaring Windows
order: 2
---

`Route::window()` declares a window in `routes/desktop.php`. It says which components belong to the window, and how the window looks each time it opens:

```php
use App\NativeComponents\Settings;
use Illuminate\Support\Facades\Route;

Route::window('settings', function () {
    Route::native('/settings', Settings::class);
    Route::native('/settings/{section}', Settings::class)->name('settings.section');
})->title('Settings')->width(600)->height(480)->resizable(false);
```

Then open it anywhere in your app:

```php
use SuperNative\Desktop\Facades\Window;

Window::open('settings');
```

The window opens at 600 by 480 points, titled "Settings", and the user cannot resize it. It is made with these settings, so it never shows at another size first.

## Which window shows a component

A component belongs to the window whose group declares it. A link to one of those paths opens that window, or brings it forward and shows the component there, wherever the link was clicked:

@verbatim
```blade
{{-- In the main window: opens the settings window on the privacy section. --}}
<native:pressable @navigate='/settings/privacy'>
    <native:text>Privacy settings</native:text>
</native:pressable>
```
@endverbatim

The window the link was clicked in stays on its component. The same goes for `$this->navigate()` in a component, and for `Window::navigate()` and `Window::route()` anywhere else.

A component in no group belongs to no window, and opens in the window that navigates to it. A key passed to `Window::open()` always wins, so `Window::open('main', '/settings')` shows the settings component in the main window. To keep a link in the window it was clicked in, pin it with `here`, see [Navigation](../components/navigation#navigating-to-another-window).

## Claiming components declared elsewhere

Components declared in `routes/web.php` can belong to a window too. Pass their paths, written as their declaration writes them:

```php
Route::window('settings', ['/settings', '/settings/{section}'])
    ->title('Settings')
    ->width(600)
    ->height(480);
```

A claim on a pattern such as `/settings/{section}` covers every path it matches.

Groups may nest, as inside a `Route::group()`, and the innermost window group claims the components declared in it. When two groups claim one path, the later one wins.

## Window settings

The chain on `Route::window()` takes every setting a [window handle](opening-windows#the-window-handle) takes: the size and position, the title bar and traffic lights, frameless and transparent windows, vibrancy, and the window's behavior. [Appearance](appearance) lists them all.

The settings apply each time the window opens, also when it opens an hour after launch. They do not apply again when an open window is opened once more.

The main window takes a declaration too. Declare it with the key `main`:

```php
Route::window('main', function () {
    Route::native('/', Dashboard::class);
})->width(1200)->height(800)->rememberState();
```

### Settings that depend on the moment

A setting on the handle applies at once, on top of the declaration. Use the declaration for what is true every time the window opens, and the handle for what depends on the moment, such as a title with a document's name:

```php
Window::open("invoice:{$invoice->id}", "/invoices/{$invoice->id}")
    ->title("Invoice {$invoice->number}");
```

### Conditional settings

The declaration takes Laravel's `when()` and `unless()`:

```php
Route::window('inspector', ['/inspector'])
    ->width(320)
    ->when(config('app.debug'), fn ($window) => $window->alwaysOnTop());
```

### When a key is declared twice

Two groups with the same key make one window. The second adds its settings to the first, in the order of the file. A key that no group declares opens a plain window with the defaults of `config/native/desktop.php`.

## A window's menu

A window may have a menu bar of its own, which macOS shows while that window has focus. Declare it on the group:

```php
Route::window('editor', function () {
    Route::native('/documents/{document}', Editor::class);
})->menu(EditorMenu::class);
```

[Menus](../desktop-features/menus) covers the menu classes and closures it takes.

## Menu bar panels

`Route::menuBar()` declares the panel that opens under a menu bar item. It takes the same two forms, and its panel owns the components of its group as a window does. A key belongs to a window or to a panel, never to both. See [Menu Bar Apps](../desktop-features/menu-bar-apps).
