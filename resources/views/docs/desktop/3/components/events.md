---
title: Events
order: 10
---

A component reacts to things that happen outside its own view with `#[On]`: an import that finished in a job, a window that took focus, a notification the user clicked, or a nested component that changed. The handler updates the component's state, and the component renders again.

```php
use App\Events\ImportFinished;
use SuperNative\Core\Attributes\On;
use SuperNative\Core\Edge\NativeComponent;

class Imports extends NativeComponent
{
    public string $status = '';

    #[On(ImportFinished::class)]
    public function finished(int $rows): void
    {
        $this->status = "Imported {$rows} rows";
    }
}
```

[Responding to Events](../the-basics/responding-to-events) covers the other ways your app can respond, including Laravel's listeners.

## Your own events

An event class of your own reaches components when it implements `BroadcastsGlobally`. You may generate one:

```shell
php artisan native:make-event ImportFinished
```

This writes `app/Events/ImportFinished.php` with the interface in place. Give its constructor the values your components need as public properties:

```php
namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use SuperNative\Core\Contracts\BroadcastsGlobally;

class ImportFinished implements BroadcastsGlobally
{
    use Dispatchable;

    public function __construct(public int $importId, public int $rows) {}
}
```

Dispatch it as any Laravel event, from a component, a listener, a [job](../background-work/jobs), an [async task](../background-work/async-tasks) or a [child process](../background-work/child-processes):

```php
ImportFinished::dispatch($import->id, $rows);
```

Laravel's listeners hear it in your app, and the component of every open window hears it. An event without the interface stays with Laravel's listeners. [Broadcasting](../digging-deeper/broadcasting) explains where each kind of event goes.

## How the handler is called

The event's public properties are bound to the handler's parameters by name. A handler takes only the ones it names, so `finished(int $rows)` above ignores `$importId`. A backed enum may be typed as the enum or as its value.

A handler for an event class must be public. Repeat the attribute to listen for several events with one method.

A handler never runs inside the `dispatch()` call. It runs once the code that fired the event has returned. A burst of events calls the handler once for each, and the window renders once for all of them.

## Filtering with when

Pass `when` to run a handler only for certain values. It runs when every key of the filter is in the event with the same value:

```php
#[On(ImportFinished::class, when: ['rows' => 0])]
public function nothingImported(): void
{
    $this->status = 'Nothing to import';
}
```

- Values are compared strictly, as the event holds them, so `1` does not match `'1'`. Numbers are the exception: `1` matches `1.0`.
- A dotted key reads a nested value, as in `when: ['sender.id' => 7]`.
- A backed enum is compared by its value.
- A filter's values are fixed when you write the class. To compare with the component's state, check inside the handler.

Repeat the attribute to give one method several filters. It runs once when any of them matches:

```php
#[On(ImportFinished::class, when: ['importId' => 1])]
#[On(ImportFinished::class, when: ['rows' => 0])]
public function check(): void
{
    // ...
}
```

A component whose filters all miss is not called, and does not render for that event.

## Events of the app and its windows

SuperNative Desktop fires events of its own, and a component hears them the same way. Among them:

| Events | Namespace | See |
|---|---|---|
| `WindowFocused`, `WindowResized`, `WindowClosed` and the other window events | `SuperNative\Desktop\Window\Events` | [Window Events](../windows/window-events) |
| `NotificationClicked`, `NotificationActionClicked`, `NotificationReply` and others | `SuperNative\Desktop\Notification\Events` | [Notifications](../desktop-features/notifications) |
| `MessageReceived`, `ProcessExited` and the other child process events | `SuperNative\Desktop\ChildProcess\Events` | [Child Processes](../background-work/child-processes) |
| `AppearanceChanged`, `PowerStateChanged`, `ScreenLocked` and others | `SuperNative\Desktop\System\Events` | [System](../desktop-features/system) |

A window event reaches only the component of the window it is about, unless the filter names another window:

```php
use SuperNative\Desktop\Window\Events\WindowFocused;

// This component's own window took focus.
#[On(WindowFocused::class)]
public function focused(): void
{
    $this->refresh();
}

// The settings window took focus, whichever window this component is in.
#[On(WindowFocused::class, when: ['id' => 'settings'])]
public function settingsFocused(): void
{
    // ...
}
```

These events reach the window's component, and not the ones nested in it. It hands what a nested component needs down as a [prop](nested-components#props).

## Component events

The components in a window talk to each other with events of their own, named with a string. A component sends one with `emit()` or `dispatch()`, and a method hears it with a string `#[On]`:

```php
use SuperNative\Core\Attributes\On;

#[On('task-archived')]
public function taskArchived(int $id): void
{
    $this->tasks = array_values(array_filter(
        $this->tasks,
        fn ($task) => $task['id'] !== $id,
    ));
}
```

`emit()` goes up from the component that sent it: to the `@` binding on its tag and to the `#[On]` methods of every ancestor, at once. See [Nested Components](nested-components#talking-to-the-parent).

`dispatch()` waits until the current action has returned, and then goes to the component that sent it, the `@` binding on its tag and every ancestor up to the window's component. Pass the values by name, so they bind to the listener's parameters and can be filtered with `when`:

```php
$this->dispatch('task-archived', id: $this->taskId);
```

`dispatch()` returns the event, so you may narrow where it goes before it leaves:

```php
// Only this component's own #[On] methods hear it.
$this->dispatch('draft-saved')->self();

// Every component of this class in this window hears it, and nothing else.
$this->dispatch('task-archived', id: $this->taskId)->to(TaskCounter::class);
```

`to()` also takes a component instance, to reach that one component. The names `self`, `to` and `component` are read as the destination, so give your own values other names.

A listener for a component event may be `protected`. Component events stay in the window they were sent in.

## Testing

`Event::fake()` records an event that implements `BroadcastsGlobally` and keeps it from the components, as it keeps it from Laravel's listeners. Assert on it as on any Laravel event:

```php
use App\Events\ImportFinished;
use Illuminate\Support\Facades\Event;

Event::fake();

RunImport::dispatchSync($import);

Event::assertDispatched(
    ImportFinished::class,
    fn (ImportFinished $event) => $event->rows === 120,
);
```
