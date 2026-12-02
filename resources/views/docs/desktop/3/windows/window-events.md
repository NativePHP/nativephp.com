---
title: Window Events
order: 4
---

SuperNative Desktop fires an event when a window opens, takes focus, changes size or closes. A screen hears the events of its own window with `#[On]`, and code anywhere in your app hears all of them with Laravel's `Event::listen()`:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Desktop\Window\Events\WindowFocused;

class Inbox extends NativeComponent
{
    public array $messages = [];

    #[On(WindowFocused::class)]
    public function refresh(): void
    {
        $this->messages = Message::unread()->latest()->get()->all();
    }
}
```

[Responding to Events](../the-basics/responding-to-events) covers the ways to respond to an event in general.

## The events

The events are in `SuperNative\Desktop\Window\Events`. Each carries `$id`, the key of the window it is about, and `$surface`, the number `Window::id($key)` returns for that window.

| Event | Fired when the window | Also carries |
|---|---|---|
| `WindowShown` | Appears on screen, when it opens or is shown again | |
| `WindowHidden` | Is hidden | |
| `WindowFocused` | Takes focus | |
| `WindowBlurred` | Loses focus | |
| `WindowResized` | Has a new size, once the size settles | `$width`, `$height` |
| `WindowMaximized`, `WindowUnmaximized` | Is zoomed, or zoomed back | |
| `WindowMinimized` | Goes to the Dock | |
| `WindowFullscreened`, `WindowUnfullscreened` | Enters or leaves full screen | |
| `WindowClosed` | Closes | `$reloading` |

A window that opens fires `WindowShown`, then `WindowFocused`. A click on a window that is already on screen fires `WindowFocused` alone. `WindowResized` fires once when the user stops dragging, and only when the size changed, so moving a window fires none.

## In a screen

A handler with no window in its `when` filter hears the events of its own window. To hear another window's events, name it by `id` in the filter. The handler then hears that window from any window:

```php
// The settings window closed, whichever window this screen is in.
#[On(WindowClosed::class, when: ['id' => 'settings'])]
public function settingsClosed(): void
{
    $this->preferences = Preferences::current();
}
```

The handler's parameters receive the event's properties by name:

```php
#[On(WindowResized::class)]
public function resized(int $width, int $height): void
{
    $this->compact = $width < 900;
}
```

A filter on another property, such as `when: ['width' => 800]`, names no window, so that handler still hears its own window alone. Inside any handler, `Window::current()` is the window the screen is in, and `$id` is the window the event is about.

A screen never hears its own window close, as the screen leaves the window first. Put that cleanup in [`unmount()`](../screens/lifecycle-hooks#unmount). A screen that names another window in its filter hears that window close, once the code that closed it has returned.

Only a window whose handler ran renders again, so switching between windows costs nothing for screens that do not listen.

## With a listener

`Event::listen()` hears each event once, wherever it is registered:

```php
use Illuminate\Support\Facades\Event;
use SuperNative\Desktop\Window\Events\WindowClosed;

Event::listen(function (WindowClosed $event) {
    if (str_starts_with($event->id, 'invoice:') && ! $event->reloading) {
        RecentInvoices::forget($event->id);
    }
});
```

A listener runs outside every screen, so a `Window` call without a key has no current window there. Pass the key the event carries, as in `Window::focus($event->id)`.

`$reloading` is `true` when the window closed for a reload during development. The window stays on screen and comes back, so skip anything you would only do for a real close.

Closing the main window leaves your app running, and `WindowClosed` fires for `main` like any other window.

## Reading a window's state

A handle answers what macOS knows about its window:

```php
$state = Window::get('settings')->state();

// ['title' => 'Settings', 'x' => 120, 'y' => 80, 'width' => 600, 'height' => 480,
//  'focused' => true, 'visible' => true, 'minimized' => false, 'maximized' => false,
//  'fullscreen' => false, 'alwaysOnTop' => false]
```

Positions are in points from the top left of the main display, and the size is the size of the content. For a single answer, `Window::isOpen($key)` and `Window::isFocused($key)` are shorter, and `Window::all()` lists the open windows.

## Recipes

### Pause a poll while the window is in the background

A dashboard that polls a server need not do so while the user works elsewhere. [`skipRender()`](../screens/actions#skipping-the-render) keeps the window as it is on a poll that does nothing:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Core\Attributes\Poll;
use SuperNative\Desktop\Window\Events\WindowBlurred;
use SuperNative\Desktop\Window\Events\WindowFocused;

public bool $active = true;

#[On(WindowFocused::class)]
public function resume(): void
{
    $this->active = true;
    $this->refresh();
}

#[On(WindowBlurred::class)]
public function pause(): void
{
    $this->active = false;
}

#[Poll(15000)]
public function refresh(): void
{
    if (! $this->active) {
        $this->skipRender();

        return;
    }

    $this->stats = Stats::latest();
}
```

### Refresh a list when another window closes

When a compose window closes, the main window's list of drafts may have changed. Name the window in the filter:

```php
#[On(WindowClosed::class, when: ['id' => 'compose'])]
public function composeClosed(): void
{
    $this->drafts = Draft::latest()->get()->all();
}
```

## Testing

Window events are Laravel events, so a test may dispatch one to run your listeners:

```php
use SuperNative\Desktop\Window\Events\WindowClosed;

WindowClosed::dispatch('invoice:42');

expect(RecentInvoices::has('invoice:42'))->toBeFalse();
```

To assert what your code does to windows in response, use [`Window::fake()`](opening-windows#testing).
