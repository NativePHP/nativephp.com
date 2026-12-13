---
title: Introduction
order: 100
---

Your app's tests are Laravel tests. You write them with [Pest](https://pestphp.com) or PHPUnit and run them with `php artisan test`. They run in plain PHP on your machine, outside the app, so no window opens and nothing reaches the operating system.

Since no app is there to answer, you swap each facade your code calls for its fake. A fake records what your code asked for, answers the way the app would, and gives you assertions:

```php
use App\Models\Build;
use App\NativeComponents\Builds;
use SuperNative\Desktop\Facades\Notification;

it('tells the user when a build fails', function () {
    Notification::fake();

    $build = Build::factory()->create();

    $component = new Builds;
    $component->fail($build);

    expect($component->status)->toBe("Build {$build->id} failed");

    Notification::assertShown(
        fn (array $notification) => $notification['data'] === ['build' => $build->id],
    );
});
```

## Setting up

New Laravel apps ship with PHPUnit. To use Pest, as these pages do:

```shell
composer require pestphp/pest --dev --with-all-dependencies
./vendor/bin/pest --init
```

A test runs on no platform, and elements such as `<native:button>` and `<native:toggle>` are there on a desktop alone. So a view that has one throws `Unknown native element type` when a test renders it. If your tests render a component's view, tell them which platform they are for in `phpunit.xml`:

```xml
<php>
    <env name="NATIVEPHP_PLATFORM" value="macos"/>
</php>
```

## Testing a component

A component is a PHP class, so a test may make one with `new`, call its actions, and assert on its properties. Here is the component the test above drives:

```php
namespace App\NativeComponents;

use App\Callbacks\RetryBuild;
use App\Models\Build;
use Illuminate\View\View;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Desktop\Facades\Notification;

class Builds extends NativeComponent
{
    public string $status = '';

    public function fail(Build $build): void
    {
        $build->update(['status' => 'failed']);

        $this->status = "Build {$build->id} failed";

        Notification::title('Build failed')
            ->data(['build' => $build->id])
            ->action('Retry', RetryBuild::class);
    }

    public function render(): View
    {
        return view('native.builds');
    }
}
```

The app calls `mount()` for you. A test does not, so call it yourself when an action needs what it sets:

```php
$component = new BuildDetail;
$component->mount($build);
$component->retry();
```

There is no helper yet that mounts a component in a test, presses its buttons or follows a navigation. Test what your actions and handlers do to the component's state and through the facades, and check the drawing in a run of the app.

## Faking the facades

`AppShell`, `Browser`, `ChildProcess`, `Clipboard`, `Dialog`, `GlobalShortcut`, `Notification`, `Settings`, `System` and `Window` each have a `fake()` method. It swaps the facade for its fake and returns the fake. Laravel swaps the facades back after each test, so every test starts with the real ones. [Fakes](fakes) lists what each fake records and the assertions it has, and what to do for `Dock`, `MenuBar`, `Menu` and `Display`, which have none yet.

Async tasks have `AsyncTask::fake()`. It is no facade, so it stays in place until `AsyncTask::clearFake()`. See [Background Work](background-work#async-tasks).

## Events

Laravel's `Event::fake()` works as in any Laravel app. It records an event that implements `BroadcastsGlobally` as well, and keeps it from the components as it keeps it from your listeners:

```php
use App\Events\ImportFinished;
use Illuminate\Support\Facades\Event;

Event::fake([ImportFinished::class]);

// ...run the import...

Event::assertDispatched(
    ImportFinished::class,
    fn (ImportFinished $event) => $event->rows === 120,
);
```

To test what a component does when it hears an event, call its `#[On]` method yourself, with the values the event carries:

```php
$component = new Imports;
$component->finished(rows: 120);

expect($component->status)->toBe('Imported 120 rows');
```

## Callback classes

A callback class is a plain class with a `handle()` method, so a test may call it with an answer it builds:

```php
use App\Callbacks\ToggleKeepAwake;
use SuperNative\Desktop\MenuBar\Events\MenuBarClicked;

(new ToggleKeepAwake)->handle(new MenuBarClicked('awake'));
```

The dialog and notification fakes can also answer for the user, which runs your callbacks in the order the app runs them. See [Answering for the user](fakes#answering-for-the-user).

## Code that runs elsewhere

In the app, a job, a scheduled task, an async task and a child process each run in a PHP of their own. In a test they all run in the test's PHP, so the fakes you set catch their facade calls too. [Background Work](background-work) shows how to test each of them.
