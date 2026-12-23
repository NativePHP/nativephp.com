---
title: Menu Bar Apps
order: 200
---

<x-docs.badge label="macOS" />

Your app may put items in the menu bar, at the top right of the screen. A left click on an item shows a panel with one of your components, runs a callback or opens a menu. A right click opens its context menu.

Declare an item with a panel in `routes/desktop.php`, beside your windows:

```php
use App\Menus\TasksMenu;
use App\NativeComponents\TaskDetail;
use App\NativeComponents\TaskList;

Route::menuBar('tasks', function () {
    Route::native('/tasks', TaskList::class);
    Route::native('/tasks/{task}', TaskDetail::class);
})
    ->icon('tasksTemplate.png')
    ->tooltip('Tasks')
    ->contextMenu(TasksMenu::class)
    ->width(340)
    ->height(352)
    ->vibrancy('popover');
```

Then put it in the menu bar in the `boot()` method of `app/Providers/NativeAppServiceProvider.php`, which [runs once as your app starts](../the-basics/app-lifecycle#the-provider):

```php
namespace App\Providers;

use SuperNative\Desktop\Facades\MenuBar;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        MenuBar::create('tasks');
    }
}
```

A left click on the icon shows `/tasks` in a panel under it. A right click opens `TasksMenu`.

## A panel

The panel is a borderless window under the icon. Its key is the item's key, and it owns the paths its group declares, as a `Route::window()` group does. Its component mounts when the item is created, and its state survives a hide.

The declaration takes the item's `icon()`, `label()`, `tooltip()` and `contextMenu()`, and the window settings a panel may have: `width()`, `height()`, `minWidth()`, `minHeight()`, `maxWidth()`, `maxHeight()`, `resizable()`, `alwaysOnTop()`, `hasShadow()`, `backgroundColor()`, `transparent()`, `vibrancy()`, `lightVibrancy()`, `darkVibrancy()`, `blendBackgroundBehindWindow()` and `showOnAllWorkspaces()`.

The panel hides when it loses focus, unless it is `alwaysOnTop()`. When a menu bar manager such as Bartender hides the icon off screen, the panel shows at the top right of the screen instead. Navigating to a path it owns shows it under its icon:

```php
Window::navigate('/tasks/42');
```

In the panel's components, `Window::current()` is the panel, and `WindowShown`, `WindowHidden`, `WindowFocused` and `WindowBlurred` fire for it. See [Window Events](../windows/window-events). `Window::all()` lists the panel, and `isPanel()` on its handle answers `true`. `Window::close()` refuses a panel: `MenuBar::remove()` takes it away with its item.

If you would rather not declare the panel, give the item a path or a route name when you create it:

```php
MenuBar::create('tasks')->url('/tasks');
MenuBar::create('tasks')->route('tasks.index');
```

## A menu

An item without a panel may open a menu on a left click:

```php
MenuBar::create('builds')->icon('hammer')->menu(BuildsMenu::class);
```

`menu()` and `contextMenu()` take what every menu takes: a menu class name, a closure, a `MenuBuilder` or a list of items. See [Menus](menus). An item with only one of the two opens it on both clicks.

A menu set from a component outlives that component, so give it a menu class rather than closures that use the component's `$this`. See [Menus that outlive a component](menus#menus-that-outlive-a-component).

## A callback

An item may also run your code on a left click, such as a switch:

```php
MenuBar::create('awake')
    ->icon('cup.and.saucer')
    ->clicked(ToggleKeepAwake::class)
    ->contextMenu(AwakeMenu::class);
```

An item has one left-click action at most: a panel, `clicked()` or `menu()`. A second one throws an `InvalidArgumentException`. To switch, take the first away with `null`: `->menu(null)->clicked(ToggleKeepAwake::class)`.

If a component sets `clicked()`, give it a callback class or an event class rather than a closure that uses `$this`. Such a closure keeps running on that component after the user navigates away or closes its window, and the click paints nothing, since an item with `clicked()` has no panel and its click reaches no component. An event class that implements `BroadcastsGlobally` reaches every open component. See [Menus that outlive a component](menus#menus-that-outlive-a-component).

## Changing an item

`MenuBar::create()` and `MenuBar::get()` return the item's handle. Each call on it takes effect at once:

```php
MenuBar::get('tasks')->label('3 running');
MenuBar::get('tasks')->icon('tasksBusyTemplate.png');
```

The facade has the same calls, with the key as the last argument. Without a key, a call acts on the app's only item:

```php
MenuBar::label('14%', 'cpu');
MenuBar::show('tasks');
MenuBar::remove('tasks');
```

`label('')` and `tooltip('')` take the text away. `show()`, `hide()` and `resize()` act on the panel, and `openMenu()` opens the item's menu from code. When the icon is hidden off screen, the menu opens at the top right of the screen, in your app's [theme](the-application#theme) rather than the menu bar's. `MenuBar::get()` throws a `MenuBarItemNotPresentException` for a key that is not in the menu bar.

## Icons

`icon()` reads its string this way:

- A path that starts with `/` or `~` is that file.
- A relative path that ends in an image extension, such as `png` or `pdf`, is that file in `public/`.
- Anything else is an icon name, such as the SF Symbol `cup.and.saucer`.

A file whose name ends in `Template`, such as `tasksTemplate.png`, is colored by macOS to suit a light or dark menu bar. A `@2x` file beside it is used on a Retina display. An item with no `icon()` shows `public/IconTemplate.png` when your app has one.

## Without a Dock icon

An app that lives in the menu bar usually has no Dock icon. Set the `dock` option in `config/native/desktop.php` to `never`, and see [Dock](dock) for the other modes. An app without a Dock icon has no app menu in the menu bar either, so give one of the item's menus a Quit item:

```php
$this->role(MenuRole::Quit);
```

## Responding

A left click fires `MenuBarClicked`, a right click fires `MenuBarRightClicked`, and files dropped on the icon fire `MenuBarDroppedFiles`. Each carries the item's `key`:

| Event | Properties |
|---|---|
| `MenuBarClicked` | `key`, `combo`, `bounds`, `position` |
| `MenuBarRightClicked` | `key`, `combo`, `bounds` |
| `MenuBarDroppedFiles` | `key`, `files` |

`combo` holds the modifier keys: `shiftKey`, `ctrlKey`, `altKey` and `metaKey`. `bounds` is the icon's frame and `position` the mouse, in points from the top left of the primary display. `files` holds the full path of each file.

`clicked()` takes a closure, a callable array, a callback class or an event class, and is handed the `MenuBarClicked` event. You may generate a callback class with Artisan:

```shell
php artisan native:make-callback ToggleKeepAwake --for='SuperNative\Desktop\MenuBar\Events\MenuBarClicked'
```

After the callback, Laravel's listeners hear the event, and then the item's panel component. No other component hears it:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Desktop\MenuBar\Events\MenuBarClicked;

#[On(MenuBarClicked::class)]
public function clicked(array $combo): void
{
    $this->showAll = $combo['altKey'];
}
```

A listener hears the events of every item, so it checks the key:

```php
use SuperNative\Desktop\MenuBar\Events\MenuBarDroppedFiles;

Event::listen(function (MenuBarDroppedFiles $event) {
    if ($event->key === 'uploads') {
        UploadFiles::dispatch($event->files);
    }
});
```

A click on an item of the item's menus fires `MenuItemClicked`, as in any menu. See [Menus](menus#responding-to-clicks) and [Responding to Events](../the-basics/responding-to-events).

### From a job, a task or a child process

Every `MenuBar` call works from a job, an async task and a child process. It runs in the app's PHP, and a refusal throws on the line that made the call:

```php
MenuBar::get('tasks')->label("{$running} running");
```

From there, `clicked()` takes a class name, a callable array that names a class, or a closure. An invokable object throws a `ForwardingException`.

## Recipe: a focus timer

A panel with a start button, and the time left in the menu bar. The panel's component stays mounted while hidden, so its poll keeps running:

```php
Route::menuBar('timer', function () {
    Route::native('/timer', FocusTimer::class);
})->icon('timer')->width(240)->height(120);
```

```php
use Illuminate\View\View;
use SuperNative\Core\Attributes\Poll;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Desktop\Facades\MenuBar;
use SuperNative\Desktop\Facades\Notification;

class FocusTimer extends NativeComponent
{
    public ?int $endsAt = null;

    public function start(): void
    {
        $this->endsAt = now()->addMinutes(25)->timestamp;
    }

    #[Poll(1000)]
    public function tick(): void
    {
        if ($this->endsAt === null) {
            return;
        }

        $left = max(0, $this->endsAt - now()->timestamp);

        MenuBar::label(gmdate('i:s', $left), 'timer');

        if ($left === 0) {
            $this->endsAt = null;

            Notification::title('Time for a break');
        }
    }

    public function render(): View
    {
        return view('native.focus-timer');
    }
}
```

@verbatim
```blade
<native:column class="p-4 gap-2">
    <native:text class="text-lg font-semibold">Focus</native:text>
    <native:button @press="start">Start 25 minutes</native:button>
</native:column>
```
@endverbatim

## Testing

`MenuBar` has no fake. `MenuBar::shouldReceive()` works, as on any Laravel facade. To test a callback class, call it with an event you build:

```php
(new ToggleKeepAwake)->handle(new MenuBarClicked('awake'));
```
