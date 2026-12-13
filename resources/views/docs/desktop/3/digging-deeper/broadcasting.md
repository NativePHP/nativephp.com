---
title: Broadcasting
order: 100
---

Events in your app are Laravel events. Fire one, and the listeners you registered hear it in the PHP that fired it, as in any Laravel app. For that, an event needs nothing more.

Add the `BroadcastsGlobally` interface only to an event your windows should hear. A marked event reaches the component of every open window, wherever it was fired: in the app's PHP that draws the windows, or in a job, a scheduled task, an async task or a child process beside it:

```php
namespace App\Events;

use App\Models\Import;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use SuperNative\Core\Contracts\BroadcastsGlobally;

class ImportFinished implements BroadcastsGlobally
{
    use Dispatchable, SerializesModels;

    public function __construct(public Import $import, public int $rows) {}
}
```

Fire it as any Laravel event:

```php
ImportFinished::dispatch($import, $rows);
```

A component in any open window hears it with `#[On]`:

```php
use App\Events\ImportFinished;
use App\Models\Import;
use SuperNative\Core\Attributes\On;

#[On(ImportFinished::class)]
public function finished(Import $import, int $rows): void
{
    $this->status = "Imported {$rows} rows";
}
```

<x-docs.diagrams.broadcasting />

To write an event class, you may use Laravel's `make:event` and add the marker. For an event that a notification, a dialog or a menu item dispatches when the user answers, `native:make-event` writes the class with the marker and the values of the answer:

```shell
php artisan native:make-event RetryClicked --for=NotificationActionClicked
```

[Responding to Events](../the-basics/responding-to-events) explains `#[On]`, its `when` filter, and the other ways to respond.

## Between windows

Each window has a separate component. A marked event fired in one of them reaches the component of every open window, the one that fired it included. So a settings window may tell the main window that something changed:

```php
// In the Settings component
use App\Events\SyncIntervalChanged;
use SuperNative\Desktop\Facades\Settings;

public function save(): void
{
    Settings::set('sync.interval', $this->interval);

    SyncIntervalChanged::dispatch($this->interval);
}
```

```php
// In the Dashboard component, in the main window
use App\Events\SyncIntervalChanged;
use SuperNative\Core\Attributes\On;

#[On(SyncIntervalChanged::class)]
public function intervalChanged(int $interval): void
{
    $this->nextSync = now()->addMinutes($interval)->format('H:i');
}
```

A hidden or a minimized window hears it too. A window that opens later hears nothing of it, and neither does a nested component. In a handler, `Window::current()` is the window the handler's component is in.

## From jobs, tasks and child processes

A marked event fired in a job, a scheduled task, the work of an async task or a PHP child process is sent to the app's PHP. Your listeners run there, and the component of every open window hears it. The code that fired it goes on at once, without waiting for the app:

```php
use App\Events\ImportFinished;
use App\Models\Import;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunImport implements ShouldQueue
{
    use Queueable;

    public function __construct(public Import $import) {}

    public function handle(): void
    {
        $rows = $this->import->run();

        ImportFinished::dispatch($this->import, $rows); // [tl! focus]
    }
}
```

This is how an async task reports its progress. The app hears the events of one task in the order the task fired them, and all of them before that task's `finished()`. See [Async Tasks](../background-work/async-tasks#progress).

An event that cannot be sent to the app stays where it was fired. Its listeners run there, and the log gets one warning for its class and the reason.

## How it reaches your windows

Wherever it was fired, a marked event ends up in the app's PHP, on the main thread that draws the windows. From there it reaches your components in these steps:

1. **Your listeners run.** Laravel dispatches the event as usual, and its listeners run at once. A slow listener holds up every window, so give heavy work to a listener that implements `ShouldQueue`, which a [job worker](../background-work/jobs) runs.
2. **Each window's handlers run.** Once the code that fired the event has returned, at the start of the next turn of the app's loop, the component of every open window calls its `#[On]` handlers for the event. A handler never runs inside `event()`.
3. **Each window renders once.** Fifty events call a handler fifty times, and its window renders once. A window with no handler for the event, or whose `when` filter misses, does not render.

## Who hears what

| Fired in | Your listeners run | Components that hear it |
|---|---|---|
| The app's PHP: a component, a listener, `NativeAppServiceProvider::boot()` | In the app | The component of every open window |
| A job, a scheduled task, the work of an async task, a PHP child process | In the app, and not where it was fired | The component of every open window |
| The output middleware of a child process | In the app | The component of every open window |
| A page of your app in a [web view](../edge-components/web-view) | In that page's PHP | None yet |
| `php artisan` in your terminal, outside the app | Where it was fired | None |

## From the app to a child process

An event fired in the app never goes to a child process, with the marker or without it. To tell a running child something, write to its standard input:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::message("reload\n", 'worker');
```

A job and an async task hear nothing from the app once they run either. Give them what they need when you dispatch them.

## Things to know

- A handler that navigates ends its component's turn. The events still waiting for that component are dropped, and the other windows hear all of them.
- A handler that throws is reported, and its window shows the error screen. The other windows still hear the event.
- A handler that fires the event it hears is called again on the next turn, and again after that. Nothing stops it.

## Testing

`Event::fake()` records a marked event and keeps it from the components, as it keeps it from your listeners. See [Testing](../testing/introduction#events).
