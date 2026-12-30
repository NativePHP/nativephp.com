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

Both take the same settings, listed in the [reference](#reference).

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

A window that sets no minimum is at least 760 by 560 points, from the `window` options of your [configuration](../getting-started/configuration#window-size), so a smaller window sets `minWidth()` and `minHeight()`, as above. To resize an open window, call `Window::resize($width, $height, $key)`.

## Position

`position($x, $y)` places the window's top-left corner, in points from the top left of the primary display. To move an open window, call `Window::position($x, $y, $animated, $key)`.

### Remembering the window

`rememberState()` saves the window's size and position under its key, so the window opens where the user left it, also after a relaunch. It also remembers what the user did to the elements in the window that have an `id`: the dividers of a [split view](../layout/split-views-and-sidebars#remembering-the-dividers), whether a [sidebar group](../layout/split-views-and-sidebars#remembering-open-groups) is open, and the columns of a table.

Pass `false` for what the window should not remember:

```php
Route::window('inspector', ['/inspector'])
    ->width(320)
    ->rememberState(position: false);
```

| Argument | What the window remembers |
|---|---|
| `size` | Its size |
| `position` | Where it is on the screen |
| `splitViews` | The dividers and the collapsed panes of its split views |
| `sidebarGroups` | Which of its sidebar groups are open |
| `tables` | The widths, the order and the hidden columns of its tables |

An argument covers every element of its kind in the window. To leave out one of them, give it no `id`.

## Title bar

`title()` sets the title, and these settings change the style of the title bar:

| Setting | The title bar |
|---|---|
| `titleBarHidden()` | Is transparent, with no title. The component runs up to the top edge, under the window's buttons |
| `titleBarHiddenInset()` | Is hidden as above, with the buttons set further in from the edge |
| `titleBarButtonsOnHover()` | Is drawn as `titleBarHidden()` |

`titleBarStyle()` takes the same as a string: `default`, `hidden`, `hiddenInset` or `customButtonsOnHover`.

### Under a hidden title bar

A component under a hidden title bar runs up to the window's top edge. To keep its content clear of the window's buttons, add the `safe-area-top` class to the element that holds the content:

@verbatim
```blade
<native:column class="h-full safe-area-top bg-white dark:bg-zinc-900">
    <native:text class="text-xl font-semibold">Inbox</native:text>
</native:column>
```
@endverbatim

The element is padded down by the height of the title bar, 28 points or 52 with `titleBarHiddenInset()`, and its background still reaches the top edge. In a window that shows its title bar the padding is zero, so the same component works in both. The `safe-area` class does the same, and an element you build in PHP may call `safeAreaTop()`.

The window's buttons sit within the first 80 points from the left, so an element to the right of them, such as a panel of artwork, may start at the top edge.

The main window shows no title from the start, but its component stays below the title bar until you declare one of the hidden styles for it.

## Sidebar

A window gets its sidebar from the view it shows. Make a [split view](../layout/split-views-and-sidebars) the outermost element of the view, and mark its first pane `sidebar`:

@verbatim
```blade
<native:split-view>
    <native:pane sidebar class="w-[220] min-w-[180]">
        <native:sidebar-item url="/inbox" icon="tray">Inbox</native:sidebar-item>
        <native:sidebar-item url="/archive" icon="archivebox">Archive</native:sidebar-item>
    </native:pane>

    <native:pane>
        {{-- the mailbox --}}
    </native:pane>
</native:split-view>
```
@endverbatim

The window draws it as a native sidebar, which the user shows and hides from the View menu, with Control-Command-S or with the sidebar button in the title bar. Under a hidden title bar, the sidebar needs no `safe-area-top`.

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

`frameless()` removes the window's frame and title bar, so you draw anything the user should drag or close it with. `invisibleFrameless()` also makes it transparent, without a shadow and unable to take focus, for an overlay that never takes the keyboard.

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

`vibrancy()` puts a translucent macOS material behind the component, which blurs what is behind the window. It makes the window transparent:

```php
Route::window('palette', ['/palette'])
    ->vibrancy('sidebar')
    ->titleBarHidden();
```

It takes `sidebar`, `titlebar`, `menu`, `popover`, `header`, `sheet`, `hud`, `fullscreen-ui`, `tooltip`, `content`, `selection`, `window`, `under-window` and `under-page`. `light`, `dark`, `medium-light`, `ultra-dark` and `appearance-based` use the window background material, and `lightVibrancy()` and `darkVibrancy()` are shorthands for two of them. `blendBackgroundBehindWindow()` uses `under-window`. Another name throws an exception.

When you combine `vibrancy()` or `transparent()` with `backgroundColor()`, the last call decides. To tint a material, set a translucent color after it:

```php
Route::window('palette', ['/palette'])
    ->vibrancy('sidebar')
    ->backgroundColor('#401E3A5F');
```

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
| `rememberState` | `size`, `position`, `splitViews`, `sidebarGroups` and `tables`, each a boolean, `true` by default |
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
