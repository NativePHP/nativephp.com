---
title: Notifications
order: 500
---

A notification shows a title, a message and buttons, and macOS keeps it in Notification Center. A click may come long after you sent it, even after the app quit and that click started it again, so a notification takes the names of classes as its callbacks.

```php
use App\Callbacks\RetryBuild;
use SuperNative\Desktop\Facades\Notification;

Notification::title('Build failed')
    ->message('main: 2 tests failed')
    ->data(['build' => $build->id])
    ->action('Retry', RetryBuild::class);
```

The notification shows at the end of the statement. A press of "Retry" runs `RetryBuild`, a callback class you may generate with Artisan:

```shell
php artisan native:make-callback RetryBuild --for=NotificationActionClicked
```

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

## Using it

### The text

`title()` sets the bold line, and `config('app.name')` stands in when you leave it out. `subtitle()` adds a second line, and `message()` the text below:

```php
Notification::title('Invoice paid')
    ->subtitle('Acme Corp')
    ->message('$1,200.00 arrived on Friday');

Notification::message('Sync complete');
```

A notification held in a variable shows when you call `show()`, or when the variable goes away:

```php
$notification = Notification::title('Report ready');

if ($this->withLink) {
    $notification->url('/reports/latest');
}

$notification->show();
```

### Buttons and a reply

Each `action()` adds a button. `reply()` adds a field the user types an answer into:

```php
Notification::title('New message from Ada')
    ->message('Are we still on for Friday?')
    ->data(['message' => $message->id])
    ->action('Mark as read', MarkMessageRead::class)
    ->action('Open', key: 'open', foreground: true)
    ->reply(callback: SendReply::class, placeholder: 'Write a reply');
```

A `key` tells buttons apart for a listener. `foreground: true` brings the app to the front on a press. `reply()` also takes the `label` of its button and the label of its `send` button. In banner style, macOS puts the buttons behind an "Options" menu, so do not count on a button being visible.

### Opening a screen

`url()` opens a path of your app when the user clicks the body of the notification. It opens in the window that owns the path, or in the main window:

```php
Notification::title('Build failed')->url("/builds/{$build->id}");
```

### Ids and updates

`id()` names a notification, and every event of it carries the id. A notification shown under the id of one that is still on screen, or in Notification Center, takes its place. That is how you update one:

```php
Notification::title('Import')->id('import')->message('1,000 of 2,000 rows');

// Later
Notification::title('Import')->id('import')->message('Done');
```

`Notification::remove('import')` takes notifications away by id, and `Notification::removeAll()` takes away every notification of the app.

### Data

`data()` gives a notification small values that every event of it carries, even after a relaunch: strings, numbers, booleans, `null` and arrays of those, two levels deep. Pass a model's id, and look the model up when the click comes, as it may be gone by then.

### Sound

Without `sound()` the default sound plays. `sound()` takes the name of a sound, or a path to a file, and `silent()` plays none:

```php
Notification::title('Timer done')->sound('Ping');
Notification::title('Timer done')->sound(resource_path('sounds/chime.aiff'));
Notification::title('Saved')->silent();
```

### When the app is in front

`whenActive()` skips the notification while your app is in front. Its callback runs instead, so you may show the same text in the app:

```php
use SuperNative\Desktop\Notification\PendingNotification;

Notification::title('Build failed')
    ->whenActive(fn (PendingNotification $notification) => $this->toast('Build failed'));
```

### Permission

The first notification asks the user whether your app may show notifications. Notifications sent while macOS asks wait, and show once the user allows them. To ask at a moment of your choosing, such as on a welcome screen, call `requestPermission()`:

```php
use SuperNative\Desktop\Notification\Enums\NotificationPermission;

Notification::requestPermission();

if (Notification::checkPermission() === NotificationPermission::Denied) {
    $this->showNotificationsOffBanner = true;
}
```

macOS asks once. After a no, a notification throws a `PermissionDeniedException` from `show()`, and only the user can change their answer. When macOS refuses a notification for another reason, `show()` throws a `NotificationNotShownException` with macOS's reason. A development build asks for permission apart from your released app. `Notification::openSettings()` opens your app's page in System Settings, so a button can take them there. The answer arrives as `NotificationPermissionChanged`.

## Responding

Each callback method takes a class, and runs it for one kind of answer:

| Method | Its class runs on |
|---|---|
| `action($label, $callback)` | A press of that button |
| `reply($label, $callback)` | A reply sent from the field |
| `clicked($callback)` | A click on the body |
| `actionClicked($callback)` | A press of any button |
| `closed($callback)` | A close by the user while the app runs |
| `on($eventClass, $callback)` | The event class given: `NotificationClicked`, `NotificationActionClicked`, `NotificationReply` or `NotificationClosed` |

A callback class has a `handle()` method that receives the event. The container builds it, so its constructor may ask for services. An event class is built from the values its constructor names and dispatched. Mark it `BroadcastsGlobally`, as `native:make-event` does, and your screens hear it too:

```shell
php artisan native:make-event BuildLogRequested --for=NotificationActionClicked
```

```php
use App\Events\BuildLogRequested;
use SuperNative\Core\Attributes\On;

Notification::title('Build failed')
    ->data(['build' => $build->id])
    ->action('Open log', BuildLogRequested::class, foreground: true);

#[On(BuildLogRequested::class)]
public function openLog(array $data): void
{
    $this->navigate("/builds/{$data['build']}/log");
}
```

A closure throws an `InvalidArgumentException`, because it could not survive a relaunch. Keep callback classes out of `app/Listeners`, where Laravel would register them as listeners for every notification. `native:make-callback` writes them to `app/Callbacks`.

After your class, the notification's own event fires for Laravel's listeners and for the screen of every open window that listens. These events live in `SuperNative\Desktop\Notification\Events`:

| Event | Properties |
|---|---|
| `NotificationClicked` | `id`, `data` |
| `NotificationActionClicked` | `id`, `index`, `label`, `key`, `data` |
| `NotificationReply` | `id`, `reply`, `label`, `key`, `data` |
| `NotificationClosed` | `id`, `data` |
| `NotificationPermissionChanged` | `permission` |

`when` picks a button or a value of the data:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Desktop\Notification\Events\NotificationActionClicked;
use SuperNative\Desktop\Notification\Events\NotificationClicked;

#[On(NotificationActionClicked::class, when: ['key' => 'open'])]
public function openMessage(array $data): void
{
    $this->navigate("/messages/{$data['message']}");
}

#[On(NotificationClicked::class, when: ['data.build' => 42])]
public function buildClicked(): void
{
    // ...
}
```

On a click, your class runs first, then Laravel's listeners, then the screens, and last the path of `url()`. `NotificationClosed` fires only when the user closes the notification with its close button while the app runs. [Responding to Events](../the-basics/responding-to-events) explains each form in full.

### From a job, a task or a child process

A job, an async task and a child process send a notification the way the app does. The click arrives in the app's PHP, whether the worker still runs or not, and your callback classes run there. The callback of `whenActive()` runs in the worker, at once.

## Recipe: a reply that saves the message

A new message shows a notification with a reply field. The reply is stored as an answer to that message:

```php
Notification::title("New message from {$message->author->name}")
    ->message($message->body)
    ->id("message:{$message->id}")
    ->data(['message' => $message->id])
    ->reply(callback: SaveReply::class, placeholder: 'Write a reply');
```

```php
namespace App\Callbacks;

use App\Models\Message;
use SuperNative\Desktop\Notification\Events\NotificationReply;

class SaveReply
{
    public function handle(NotificationReply $event): void
    {
        Message::find($event->data['message'])?->replies()->create([
            'body' => $event->reply,
        ]);
    }
}
```

macOS sends no empty reply, so `$event->reply` always holds text.

## Testing

`Notification::fake()` records each notification, and lets your test click it:

```php
use SuperNative\Desktop\Facades\Notification;

$fake = Notification::fake();

$screen->buildFailed($build);

Notification::assertShown(fn (array $notification) => $notification['data'] === ['build' => $build->id]);

$fake->pressAction('Retry');

expect($build->fresh()->status)->toBe('retrying');
```

`click()`, `pressAction($action)`, `reply($text)` and `close()` answer the oldest notification, or the one whose id you pass. Your callback classes run first, then the event goes through Laravel's dispatcher, so `Event::fake()` records it. `#[On]` handlers do not run, as the fake has no screens.

`denied()` makes `show()` throw `PermissionDeniedException`, `withPermission()` sets what `checkPermission()` answers, and `active()` puts the app in front for `whenActive()`. The assertions are `assertShown()`, `assertShownTimes()`, `assertNothingShown()`, `assertRemoved()`, `assertRemovedAll()` and `assertPermissionRequested()`. See [Fakes](../testing/fakes).
