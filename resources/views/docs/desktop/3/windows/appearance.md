---
title: Appearance
order: 3
---

A window's size, title bar and look are settings. Chain them onto its [`Route::window()` declaration](declaring-windows), where they apply each time the window opens, or onto the handle that `Window::open()` returns, where they apply at once:

```php
Route::window('notes', ['/notes'])
    ->title('Notes')
    ->width(900)
    ->height(600)
    ->titleBarHidden()
    ->rememberState();
```

```php
Window::get('notes')->title('Notes: Shopping list');
```

Both take the same settings, listed in the [reference](#reference) at the end of this page.

## Size

`width()` and `height()` set the size of the window's content, in points. `minWidth()`, `minHeight()`, `maxWidth()` and `maxHeight()` hold the size within bounds while the user drags its edges. `resizable(false)` keeps the size fixed:

```php
Route::window('about', ['/about'])
    ->width(420)
    ->height(300)
    ->minWidth(420)
    ->minHeight(300)
    ->resizable(false);
```

The `window` options of your [configuration](../getting-started/configuration#window-size) hold the defaults, including a smallest size of 760 by 560 points for any window that sets no minimum of its own. A window that should be smaller sets its own `minWidth()` and `minHeight()`, as above.

To resize an open window, call `Window::resize($width, $height, $key)`.

## Position

`position($x, $y)` places the window's top-left corner, in points from the top left of the primary display. To move an open window, call `Window::position($x, $y, $animated, $key)`.

`rememberState()` saves the window's size and position when the user moves it, under its key. The next time the window opens, also after a relaunch, it opens where the user left it. It also remembers the dividers of the window's [split views](../edge-components/split-views-and-sidebars#remembering-the-dividers).

## Title bar

`title()` sets the title, and these settings change the style of the title bar:

| Setting | The title bar |
|---|---|
| `titleBarHidden()` | Is transparent, with no title. The component runs up to the top edge, under the window's buttons |
| `titleBarHiddenInset()` | Is hidden as above, with the buttons set further in from the edge |
| `titleBarButtonsOnHover()` | Is drawn as `titleBarHidden()` |

`titleBarStyle()` takes the same as a string: `default`, `hidden`, `hiddenInset` or `customButtonsOnHover`.

### Under a hidden title bar

A component under a hidden title bar runs up to the window's top edge, so its backgrounds reach the top of the window. To keep its content clear of the window's buttons, add the `safe-area-top` class to the element that holds the content:

@verbatim
```blade
<native:column class="h-full safe-area-top bg-white dark:bg-zinc-900">
    <native:text class="text-xl font-semibold">Inbox</native:text>
</native:column>
```
@endverbatim

The element is padded down by the height of the title bar: 28 points, or 52 with `titleBarHiddenInset()`. Its background still reaches the top edge. In a window that shows its title bar the padding is zero, so the same component works in both. The `safe-area` class does the same at the top, and an element you build in PHP may call `safeAreaTop()`.

The window's buttons sit within the first 80 points from the left, so an element to the right of them, such as a panel of artwork, may start at the top edge.

The main window shows no title from the start, but its component stays below the title bar until you declare one of the hidden styles for it.

## Sidebar

A window gets its sidebar from the view it shows. Make a [split view](../edge-components/split-views-and-sidebars) the outermost element of the view, and mark its first pane `sidebar`:

@verbatim
```blade
<native:split-view>
    <native:pane sidebar width="220" min-width="180" collapsible>
        <native:sidebar-item url="/inbox" icon="tray">Inbox</native:sidebar-item>
        <native:sidebar-item url="/archive" icon="archivebox">Archive</native:sidebar-item>
    </native:pane>

    <native:pane class="p-6">
        ...
    </native:pane>
</native:split-view>
```
@endverbatim

The window draws it as the sidebar of a Mac app, which the user shows and hides from the View menu, with Control-Command-S or with the sidebar button in the title bar. Under a hidden title bar, the sidebar's material runs up to the top edge, and its content starts below the window's buttons, so it needs no `safe-area-top`.

## Traffic lights

<x-docs.badge label="macOS" />

The close, minimize and zoom buttons at the top left of a window are its traffic lights. `trafficLightPosition($x, $y)` moves them, in points from the window's top-left corner. `trafficLightsHidden()` hides them, and `windowButtonVisibility()` shows or hides them:

```php
Route::window('player', ['/player'])
    ->titleBarHidden()
    ->trafficLightPosition(16, 18);
```

`closable(false)`, `minimizable(false)` and `maximizable(false)` turn off one button each.

## Frameless and transparent windows

`frameless()` removes the window's frame and title bar. The component fills the whole window, and you draw anything the user should drag or close it with. `invisibleFrameless()` also makes it transparent, without a shadow and unable to take focus, for an overlay that never takes the keyboard.

`transparent()` paints nothing behind the component, so the parts of your view without a background show what is behind the window. `backgroundColor()` paints a color behind the component instead, written as `#RGB`, `#RRGGBB` or `#AARRGGBB`. `hasShadow(false)` removes the window's shadow.

```php
Route::window('hud', ['/hud'])
    ->frameless()
    ->transparent()
    ->hasShadow(false)
    ->alwaysOnTop();
```

On the main window, `frameless()` also means the window cannot take keyboard focus. A frameless window you open with `Window::open()` can.

## Vibrancy

<x-docs.badge label="macOS" />

`vibrancy()` puts a translucent macOS material behind the component, which blurs what is behind the window, as in Finder's sidebar. It makes the window transparent:

```php
Route::window('palette', ['/palette'])
    ->vibrancy('sidebar')
    ->titleBarHidden();
```

It takes `sidebar`, `titlebar`, `menu`, `popover`, `header`, `sheet`, `hud`, `fullscreen-ui`, `tooltip`, `content`, `selection`, `window`, `under-window` and `under-page`. `light`, `dark`, `medium-light`, `ultra-dark` and `appearance-based` use the window background material, and `lightVibrancy()` and `darkVibrancy()` are shorthands for two of them. `blendBackgroundBehindWindow()` uses `under-window`. Another name throws an exception.

## Behavior

| Setting | The window |
|---|---|
| `alwaysOnTop()` | Floats above the windows of other apps |
| `focusable(false)` | Never takes keyboard focus. Not for the main window, which always can |
| `movable(false)` | Cannot be dragged |
| `fullscreen()`, `fullscreenable(false)` | Goes full screen, or cannot |
| `kiosk()` | Goes full screen with the Dock and the menu bar hidden |
| `minimized()`, `maximized()` | Is minimized, or zoomed to fill the screen |
| `hiddenInMissionControl()` | Stays out of Mission Control |

macOS refuses a few combinations, such as `minimized()` on a frameless window or `maximized()` on one that cannot resize. The window then stays as it is, without an error.

## Reference

Every setting below works on a `Route::window()` declaration and on a window handle.

| Setting | Arguments |
|---|---|
| `width`, `height`, `minWidth`, `minHeight`, `maxWidth`, `maxHeight` | A size in points |
| `position` | `$x`, `$y` in points |
| `resizable`, `movable`, `minimizable`, `maximizable`, `closable`, `focusable`, `fullscreenable`, `hasShadow` | A boolean, `true` by default |
| `rememberState` | None |
| `title` | A string |
| `titleBarStyle` | `default`, `hidden`, `hiddenInset` or `customButtonsOnHover` |
| `titleBarHidden`, `titleBarHiddenInset`, `titleBarButtonsOnHover` | None |
| `trafficLightPosition` | `$x`, `$y` in points |
| `trafficLightsHidden` | None |
| `windowButtonVisibility` | A boolean, `true` by default |
| `frameless`, `invisibleFrameless` | None |
| `transparent` | A boolean, `true` by default |
| `backgroundColor` | A hex color |
| `vibrancy` | A material name |
| `lightVibrancy`, `darkVibrancy`, `blendBackgroundBehindWindow` | None |
| `alwaysOnTop`, `fullscreen`, `kiosk`, `hiddenInMissionControl` | A boolean, `true` by default |
| `minimized`, `maximized` | None |
