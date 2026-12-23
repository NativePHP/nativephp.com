---
title: Responding to Events
order: 4
---

## Introduction

You respond to a click on a menu item, a press of an alert's button and a reply to a notification in the same ways. Each feature page shows which ways its feature takes.

| Way | Best for |
|---|---|
| [A closure](#a-closure) | Changing the state of the component that asked |
| [A callback class](#a-callback-class) | Work with a name, and answers that may come after a restart |
| [An event class](#an-event-class) | Letting every window, and your listeners, know |
| [`#[On]` on a component](#on-a-component) | Updating a component when something happens anywhere in your app |
| [A Laravel listener](#a-laravel-listener) | Reacting across your whole app, whoever asked |

## A closure

Dialogs, menu items, menu bar items and async tasks take a closure. Written in a component's method, the closure has that component as `$this`, so it may change the component's state, and the component renders again afterwards:

```php
use SuperNative\Desktop\Facades\Dialog;

public function confirmDelete(): void
{
    Dialog::alert('Delete project?', 'This cannot be undone.')
        ->action('Delete', fn () => $this->delete(), style: 'destructive') // [tl! focus]
        ->action('Cancel', style: 'cancel', primary: true);
}
```

If the component that asked goes away before the user answers, the dialog closes and nothing runs. Notifications take no closures, as a click on one may come after your app has quit and started again. Give them a class.

### When a closure won't do

A closure from a component is the simple and usual way, as dialogs, alerts and a component's own menus always fire while their component is there. The exception is a callback that keeps firing after its component may be gone, such as that of a [Filesystem Watcher](../plugins/core/filesystem-watcher#from-a-component) watch, which refuses a closure that uses the component's `$this`. There, do the work in a [Laravel listener](#a-laravel-listener), and update the component with [`#[On]`](#on-a-component).

## A callback class

A callback class has a public `handle()` method, which is called with the answer. The container builds it, so its constructor may ask for services. You may generate one with `native:make-callback`, and `--for` types `handle()` with the answer you name:

```shell
php artisan native:make-callback RetryBuild --for=NotificationActionClicked
```

The command writes `app/Callbacks/RetryBuild.php`:

```php
namespace App\Callbacks;

use App\Models\Build;
use SuperNative\Desktop\Notification\Events\NotificationActionClicked;

class RetryBuild
{
    public function handle(NotificationActionClicked $event): void
    {
        Build::find($event->data['build'])?->retry();
    }
}
```

Pass the name of the class wherever a callback is taken:

```php
use App\Callbacks\RetryBuild;
use SuperNative\Desktop\Facades\Notification;

Notification::title('Build failed')
    ->data(['build' => $build->id])
    ->action('Retry', RetryBuild::class);
```

A class name is the one callback that lasts through a restart, and that crosses from a job, a task or a child process without being copied. The class is built fresh when the answer arrives.

<aside>

#### Keep callback classes out of app/Listeners

Laravel's event discovery registers each class in `app/Listeners` as a listener of the event its `handle()` takes, so a callback class there would run for every answer of that kind, from every notification or dialog.

</aside>

## An event class

Pass an event class in place of a callback class, and it is built from the values of the answer and dispatched. You may generate one with `native:make-event`. With `--for`, its constructor takes every value of that answer:

```shell
php artisan native:make-event RetryClicked --for=NotificationActionClicked
```

The command writes `app/Events/RetryClicked.php`:

```php
namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use SuperNative\Core\Contracts\BroadcastsGlobally;

class RetryClicked implements BroadcastsGlobally
{
    use Dispatchable;

    public function __construct(
        public string $id,
        public int $index,
        public string $label,
        public ?string $key = null,
        public array $data = [],
    ) {}
}
```

You may remove the values you do not need. The class implements `BroadcastsGlobally`, so Laravel's listeners hear it, and so does the component of every open window. Pass `--plain` to leave the marker out. An event without it reaches Laravel's listeners only.

You may fire such an event from your code too, as any Laravel event:

```php
ImportFinished::dispatch($import->id, $rows);
```

## On a component

A component hears an event with the `#[On]` attribute. The method takes the event's public properties it names, by name:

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

`when` narrows a handler to certain values. The method runs when every key of the filter is in the event with the same value, and a dotted key reads a nested one:

```php
use SuperNative\Desktop\Notification\Events\NotificationClicked;

#[On(NotificationClicked::class, when: ['data.build' => 42])]
public function buildClicked(): void
{
    $this->navigate('/builds/42');
}
```

`#[On]` hears your events that implement `BroadcastsGlobally`, and the events of the desktop: window, child process, system and notification events, dialog answers, menu clicks, and the files and links your app is opened with. A window event reaches the component of that window, unless `when` names another window. See [Events](../components/events) for the rest of the rules.

A page of your app in a web view hears the same events, in its script and in its Livewire components. See [Web View](../edge-components/web-view#native-events).

## A Laravel listener

A listener hears every event of its class, from every window, dialog or notification. Register it as you would in any Laravel app:

```php
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use SuperNative\Desktop\Dialog\Events\ButtonPressed;

Event::listen(function (ButtonPressed $event) {
    Log::info("Alert {$event->id}: {$event->label}");
});
```

A listener for an event of the desktop, such as a click or an answer, runs with no window current. A window call in it names the window by its key.

## From a job, a task or a child process

A job, an async task and a child process each run in a PHP apart from your windows. You respond there in the same ways, except:

- A dialog or a menu asked for there is shown by the app's PHP, and its callbacks run there. A closure crosses as a copy, so prefer a callback class or an event class.
- A notification shown there takes classes, as everywhere. Its clicks arrive in the app's PHP, also after the job has ended.
- An event that implements `BroadcastsGlobally` is sent to the app. Its listeners run there, and every open window hears it. Your job carries on at once.

```php
use App\Events\ImportFinished;
use App\Models\Import;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunImport implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $importId) {}

    public function handle(): void
    {
        $rows = Import::find($this->importId)->run();

        ImportFinished::dispatch($this->importId, $rows); // [tl! focus]
    }
}
```

See [Where Your Code Runs](../the-basics/where-your-code-runs).

## What runs first

When the user answers, your code runs in this order: the callback you gave the dialog, notification or menu item, then Laravel's listeners, then the components that listen with `#[On]`. A callback that throws is reported, and the rest still runs.

| Way | Runs in | The current window |
|---|---|---|
| A closure or callback class of a component's dialog | The app's PHP | The window of the component that asked |
| A callback of your app's menu, the Dock menu or a menu bar item's menu | The app's PHP | The key window, if any |
| A callback class or event class of a notification | The app's PHP | None |
| A Laravel listener | The app's PHP | None |
| `#[On]` on a component | The app's PHP | The window of that component |
