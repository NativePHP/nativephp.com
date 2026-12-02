---
title: Broadcasting
order: 100
---

Your app runs PHP in several places: the app's own PHP that draws the windows, and the jobs, scheduled tasks, async tasks and child processes beside it. An event that implements `BroadcastsGlobally` reaches your Laravel listeners and the screen of every open window, wherever it was fired:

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

Fire it as any Laravel event, and hear it in a screen with `#[On]`:

```php
ImportFinished::dispatch($import, $rows);
```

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

An event without the marker stays with Laravel's listeners, in the PHP that fired it, and no screen hears it.

To write an event class, you may use Laravel's `make:event` and add the marker. For an event that a notification, a dialog or a menu item dispatches when the user answers, `native:make-event` writes the class with the marker and the values of the answer:

```shell
php artisan native:make-event RetryClicked --for=NotificationActionClicked
```

[Responding to Events](../the-basics/responding-to-events) explains `#[On]`, its `when` filter, and the other ways to respond.

## Between windows

Each window has its own screen. A marked event fired in one of them reaches the screen of every open window, the one that fired it included. So a settings window may tell the main window that something changed:

```php
// In the Settings screen
use App\Events\SyncIntervalChanged;
use SuperNative\Desktop\Facades\Settings;

public function save(): void
{
    Settings::set('sync.interval', $this->interval);

    SyncIntervalChanged::dispatch($this->interval);
}
```

```php
// In the Dashboard screen, in the main window
use App\Events\SyncIntervalChanged;
use SuperNative\Core\Attributes\On;

#[On(SyncIntervalChanged::class)]
public function intervalChanged(int $interval): void
{
    $this->nextSync = now()->addMinutes($interval)->format('H:i');
}
```

A hidden or a minimised window hears it too. A window that opens later hears nothing of it, and neither does a component nested in a screen. In a handler, `Window::current()` is the handler's own window.

## From jobs, tasks and child processes

A marked event fired in a job, a scheduled task, the work of an async task or a PHP child process is sent to the app's PHP. Your listeners run there, and the screen of every open window hears it. The code that fired it goes on at once, without waiting for the app:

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

        ImportFinished::dispatch($this->import, $rows);
    }
}
```

This is how an async task reports its progress. The app hears the events of one task in the order the task fired them, and all of them before that task's `finished()`:

```php
use App\Events\ImportProgress;
use App\Models\Import;
use SuperNative\Core\AsyncTask;

AsyncTask::dispatch(static function () use ($id) {
    foreach (Import::find($id)->chunks() as $done => $chunk) {
        $chunk->run();

        ImportProgress::dispatch($id, $done + 1);
    }
})->finished(fn () => $this->done = true);
```

Every open window hears the progress of every task, so a screen picks out its own by a value in the event, such as the import's id:

```php
#[On(ImportProgress::class)]
public function progress(int $id, int $done): void
{
    if ($id === $this->import->id) {
        $this->done = $done;
    }
}
```

An event that cannot be sent to the app stays where it was fired. Its listeners run there, and the log gets one warning for its class and the reason.

## Who hears what

| Fired in | Your listeners run | Screens that hear it |
|---|---|---|
| The app's PHP: a screen, a listener, `NativeAppServiceProvider::boot()` | In the app | The screen of every open window |
| A job, a scheduled task, the work of an async task, a PHP child process | In the app, and not where it was fired | The screen of every open window |
| The output middleware of a child process | In the app | The screen of every open window |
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

- A handler never runs inside `event()`. It runs once the code that fired the event has returned, at the start of the next turn of the app's loop.
- A burst of events costs each window one render. Fifty events call a handler fifty times, and its window renders once. A window with no handler for the event, or whose `when` filter misses, does not render.
- A handler that navigates ends its screen's turn. The events still waiting for that screen are dropped, and the other windows hear all of them.
- A handler that throws is reported, and its window shows the error overlay. The other windows still hear the event.
- A handler that fires the event it hears is called again on the next turn, and again after that. Nothing stops it.

## Testing

`Event::fake()` records a marked event and keeps it from the screens, as it keeps it from your listeners. See [Testing](../testing/introduction#events).
