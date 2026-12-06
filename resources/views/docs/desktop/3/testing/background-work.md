---
title: Background Work
order: 300
---

In a test nothing runs in the background. Async tasks, jobs, scheduled tasks and child processes all run in the test's own PHP, one step after another, so the [fakes](fakes) you set catch their facade calls too.

## Async tasks

`AsyncTask::fake()` runs every task inline, right where it is dispatched, and records it. Take a component that builds a report in an async task:

```php
use App\Reports\Report;
use SuperNative\Core\Exceptions\AsyncTaskException;

public function build(): void
{
    $month = $this->month;

    $this->async(static fn () => Report::forMonth($month)->toArray())
        ->finished(fn (array $report) => $this->report = $report)
        ->failed(fn (AsyncTaskException $e) => $this->error = $e->getMessage());
}
```

Under the fake, the work runs and `finished()` sets the property before `build()` returns:

```php
use App\NativeComponents\Reports;
use SuperNative\Core\AsyncTask;

afterEach(fn () => AsyncTask::clearFake());

it('builds the report for the month', function () {
    $fake = AsyncTask::fake();

    $component = new Reports;
    $component->month = 11;
    $component->build();

    $fake->assertDispatchedTimes(1);
    expect($component->report)->not->toBeEmpty();
});
```

The fake stays in place until `AsyncTask::clearFake()`, also into the next test, so clear it after each test that sets it. Without the fake, a task does not start in a test, and its `failed()` runs at once with the reason.

The fake has these assertions, and each returns the fake, so you may chain them:

| Method | Passes when |
|---|---|
| `assertDispatched(?Closure $filter = null)` | A task was dispatched, or one the filter returns `true` for |
| `assertNotDispatched()` | No task was dispatched |
| `assertDispatchedTimes(int $times)` | This many tasks were dispatched |
| `assertShared(string $alias)` | A task was dispatched with this alias given to `shared()` |

The filter is given one recorded task as an array, with its `id`, its `shared` alias and its `work`. For a task class, `work` holds the class as `task` and the arguments as `args`:

```php
$fake->assertDispatched(
    fn (array $task) => $task['work']['task'] === BuildReport::class
        && $task['work']['args'] === [11],
);
```

The list itself is `$fake->dispatched`, and `$fake->count()` counts it.

### What the fake keeps from the app

The fake runs your work in the test, and keeps what matters for a test to mean something in the app:

- It refuses what the app refuses, with the same message: work that `serialize()` cannot copy, and a capture that holds a resource such as an open file.
- The result makes the same trip as in the app, so `finished()` gets the shapes it gets there. An object arrives as an array of its public properties, for example.
- The arguments of a task class are copies, made with `serialize()`.
- A work closure is called as it is, so what it captured is shared with the test, where the app hands the work a copy. Assert on what the work returns, not on an object it changed.
- `shared()` is recorded, and no component hears the event. `finished()` runs for a shared task too.
- `AsyncTask::all()` records each of its tasks and runs them one after another. No task runs after one that fails, as in the app.
- `wait()` gives back what it gives back in the app: the results, `null` after `failed()`, or the failure thrown.

## Concurrency

Under `AsyncTask::fake()`, Laravel's `Concurrency::run()` and `Concurrency::defer()` run each closure in the test, one after another, and the fake records a task for each:

```php
use Illuminate\Support\Facades\Concurrency;
use SuperNative\Core\AsyncTask;

$fake = AsyncTask::fake();

[$users, $orders] = Concurrency::run([
    fn () => User::count(),
    fn () => Order::count(),
]);

$fake->assertDispatchedTimes(2);
```

What a closure throws is thrown as in the app, and a closure that uses `$this` runs on a copy of it. Without the fake, `Concurrency::run()` throws in a test, with a message that tells you to call `AsyncTask::fake()`.

## Jobs

A job is a Laravel job, so Laravel's own [testing helpers](https://laravel.com/docs/mocking#bus-fake) work as usual. To test what a job does, run its `handle()` method in the test. The facades it calls reach your fakes:

```php
use App\Jobs\SyncProjects;
use SuperNative\Desktop\Facades\Notification;

it('tells the user when the sync is done', function () {
    Notification::fake();

    (new SyncProjects)->handle();

    Notification::assertShown(
        fn (array $notification) => $notification['title'] === 'Projects synced',
    );
});
```

A job that dispatches an async task waits for it once `handle()` returns, and then runs its callbacks. Under the fake, those callbacks run at once, inside the dispatch.

## Scheduled tasks

Your schedule is Laravel's. Test what an entry runs, as you test any job or Artisan command:

```php
it('sends the morning report', function () {
    Notification::fake();

    $this->artisan('reports:send')->assertExitCode(0);

    Notification::assertShownTimes(1);
});
```

## Child processes

`ChildProcess::fake()` records each process your code starts and starts none of them. Take a component that starts a long-running Artisan command:

```php
use SuperNative\Desktop\Facades\ChildProcess;

public function startSync(): void
{
    ChildProcess::artisan('projects:sync --watch', 'sync', persistent: true);
}
```

```php
use App\NativeComponents\Projects;
use SuperNative\Desktop\Facades\ChildProcess;

it('starts the sync command', function () {
    ChildProcess::fake();

    (new Projects)->startSync();

    ChildProcess::assertArtisan(
        fn ($cmd, $alias, $env, $persistent, $iniSettings) => $alias === 'sync' && $persistent,
    );
});
```

The closure of an assertion is given the recorded call by name, so it takes every name the call records:

| Assertion | Its closure takes |
|---|---|
| `assertStarted(Closure $callback)` | `$cmd`, `$alias`, `$cwd`, `$env`, `$persistent` |
| `assertPhp(Closure $callback)`, `assertArtisan(Closure $callback)` | `$cmd`, `$alias`, `$env`, `$persistent`, `$iniSettings` |
| `assertMessage(Closure $callback)` | `$message`, `$alias` |
| `assertGet(string\|Closure $alias)`, `assertStop(string\|Closure $alias)`, `assertRestart(string\|Closure $alias)` | The alias |

A call that passed `handlesOwnShutdown` or `middleware` records it too, so its closure takes that name as well: `fn ($cmd, $alias, $cwd, $env, $persistent, $middleware = null) => ...`. The lists themselves are `$starts`, `$phps`, `$artisans`, `$gets`, `$stops`, `$restarts` and `$messages` on the fake.

`assertNothingStarted()` passes when `start()` was never called. On the fake, `ChildProcess::get()` answers the fake itself, so code that checks for a running process carries on, and `all()` answers a list with the fake in it.

### Output and exits

A fake process prints nothing. To test what your component does with a line of output, call its `#[On]` method with the values `MessageReceived` carries:

```php
#[On(MessageReceived::class)]
public function line(string $alias, string $data): void
{
    $this->lines = array_slice([...$this->lines, rtrim($data)], -40);
}
```

```php
$component = new LogTail;
$component->line('tail', "Compiled in 120 ms\n");

expect($component->lines)->toBe(['Compiled in 120 ms']);
```

### Middleware

The fake runs no output middleware. A middleware is a plain class, so call its `handle()` method with a batch of output and a closure that collects what it passes on:

```php
use App\ChildProcess\DevServerWarnings;

it('keeps the warnings of the dev server', function () {
    $kept = [];

    $next = function (string $output) use (&$kept) {
        $kept[] = $output;
    };

    (new DevServerWarnings)->handle("[INFO] ready\n[WARN] slow page\n", $next, 'out');

    expect($kept)->toBe(["[WARN] slow page\n"]);
});
```
