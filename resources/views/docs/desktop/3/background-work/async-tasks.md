---
title: Async Tasks
order: 200
---

An async task runs slow work in a separate PHP inside your app, and hands the result back to the component that asked for it. Your windows keep drawing and taking clicks while the task runs:

```php
use SuperNative\Core\AsyncTask;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Core\Exceptions\AsyncTaskException;

class Reports extends NativeComponent
{
    public int $month = 1;

    public bool $generating = false;

    public array $report = [];

    public string $error = '';

    public function generate(): void
    {
        $this->generating = true;
        $month = $this->month;

        AsyncTask::dispatch(static fn () => Report::forMonth($month)->toArray())
            ->finished(function (array $report) {
                $this->report = $report;
                $this->generating = false;
            })
            ->failed(function (AsyncTaskException $e) {
                $this->error = $e->getMessage();
                $this->generating = false;
            });
    }
}
```

```blade
<native:column class="p-6 gap-4">
    <native:button @press="generate" :loading="$generating">
        Generate report
    </native:button>
</native:column>
```

`dispatch()` returns at once. Your handler ends, the component draws the spinner, and the work runs on its own. When it is done, `finished()` runs in your component, so it may set state with `$this` like any other handler.

<x-docs.diagrams.async-task />

A task runs once, and it does not survive a quit. For work that must not get lost, use a [job](jobs).

## Writing the work

The work runs in another PHP, which cannot see your component. So the closure must be `static`, and it takes the values it needs with `use` or an arrow function:

```php
$month = $this->month;

AsyncTask::dispatch(static fn () => Report::forMonth($month));   // runs [tl! highlight]
AsyncTask::dispatch(fn () => Report::forMonth($month));          // throws [tl! remove]
```

A closure written in a method without `static` throws an `InvalidArgumentException` at the dispatch, in your handler, even when it never uses `$this`.

In a component, `$this->async(static fn () => ...)` is the same call as `AsyncTask::dispatch()`.

### Task classes

For work that deserves a name, you may extend `AsyncTask` and give it a `handle()` method. The arguments you pass to `dispatch()` are the arguments of `handle()`:

```php
namespace App\Tasks;

use App\Reports\Report;
use SuperNative\Core\AsyncTask;

class BuildReport extends AsyncTask
{
    public function handle(int $month): array
    {
        return Report::forMonth($month)->toArray();
    }
}
```

```php
use App\Tasks\BuildReport;

BuildReport::dispatch($this->month)
    ->finished(fn (array $report) => $this->report = $report);
```

The container builds the class in the task's PHP, so its constructor may ask for services.

### What a task may take and return

What the work captures, and the arguments of a task class, must survive `serialize()`. Models, dates and enums do. An open file or a connection is refused at the dispatch, so open it inside the work.

The result travels back as JSON, so return scalars and arrays. An object arrives as an array of its public properties, and a backed enum as its value. A result may be about 8 MB. For anything larger, such as an image or an export, write it to a file in the work and return the path.

## Running several at once

`AsyncTask::all()` runs each closure as a task of its own, side by side, and tells you once:

```php
AsyncTask::all([
    'users' => static fn () => User::count(),
    'orders' => static fn () => Order::whereDate('created_at', today())->count(),
])
    ->finished(fn (array $counts) => $this->counts = $counts)
    ->failed(fn (AsyncTaskException $e) => $this->error = $e->getMessage());
```

`finished()` runs when every task has finished, with the results under the keys of your array. `failed()` runs at the first failure instead, and the tasks of the group that have not started yet never run.

### Waiting for the results

If you would like the results on the next line, you may call `wait()` on a group:

```php
$this->counts = AsyncTask::all([
    'users' => static fn () => User::count(),
    'orders' => static fn () => Order::count(),
])->wait();
```

While your component waits, every window waits with it. Use `wait()` for short work that is done sooner side by side than one piece after another. A wait that holds the windows for 100 ms or more writes a warning to your log, once per launch for each place in your code. A single task has no `wait()`. To wait for one piece of work, give `all()` an array of one.

## Deadlines

A task has 60 seconds, counted from the dispatch. Time spent waiting for its turn counts as well. When the time is up, `failed()` runs with a message that says so. You may give a task more time with `timeout()`, or no deadline at all with `timeout(0)`:

```php
AsyncTask::dispatch(static fn () => Export::everything())
    ->timeout(600)
    ->finished(fn (string $path) => $this->exportPath = $path);
```

The deadline tells your component, and the work runs on until it returns. Its late result is dropped. A task cannot be stopped or cancelled, so work that might run long should give itself a budget and return before its deadline.

## Responding

[Responding to Events](../the-basics/responding-to-events) has the whole story of each way below.

### Callbacks

`finished()` gets the result, and `failed()` gets a `SuperNative\Core\Exceptions\AsyncTaskException`. Its `getMessage()` is the message of what the work threw, or the reason the task failed, such as its deadline. `originalClass()` names the class the work threw, and `originalTrace()` gives its trace as text.

The callbacks belong to the component that dispatched, in its window. When the window has closed, or the component was replaced by a navigation, the result is dropped. A callback written in a nested component sets that component's state, for as long as it is mounted.

### Telling every window

`shared()` sends the outcome as a named event to the component of every open window, in place of `finished()` and `failed()`:

```php
AsyncTask::dispatch(static fn () => Sync::run())
    ->timeout(300)
    ->shared('sync-complete');
```

```php
use SuperNative\Core\Attributes\On;

#[On('sync-complete')]
public function synced(mixed $result = null, string $status = 'finished'): void
{
    $this->lastSync = now()->toTimeString();
}
```

The event carries `id`, `status` (`finished` or `failed`), and `result` for a task that finished, or `exceptionClass`, `message` and `trace` for one that failed. Give each parameter a default, as a finished and a failed outcome carry different keys. `#[On('sync-complete', when: ['status' => 'failed'])]` hears failures only.

### Progress

To tell a component something while the work runs, fire an event that implements `BroadcastsGlobally` inside the work:

```php
use Illuminate\Foundation\Events\Dispatchable;
use SuperNative\Core\Contracts\BroadcastsGlobally;

class ImportProgressed implements BroadcastsGlobally
{
    use Dispatchable;

    public function __construct(
        public int $import,
        public int $done,
        public int $total,
    ) {}
}
```

```php
$id = $this->importId;

AsyncTask::dispatch(static function () use ($id) {
    $chunks = Import::find($id)->chunks();

    foreach ($chunks as $index => $chunk) {
        $chunk->run();

        ImportProgressed::dispatch($id, $index + 1, count($chunks));
    }
})->finished(fn () => $this->done = true);
```

```php
use SuperNative\Core\Attributes\On;

#[On(ImportProgressed::class)]
public function progressed(int $import, int $done, int $total): void
{
    if ($import === $this->importId) {
        $this->progress = $done / $total;
    }
}
```

```blade
<native:progress-bar :value="$progress" />
```

The events reach your components in the order the task fired them, and all of them before its `finished()`. Every open window hears them, so a component picks out its own task by a value in the event. Your `Event::listen` listeners hear them too.

## From jobs, scheduled tasks and child processes

You may dispatch a task from a job, a scheduled task or a PHP child process as well. The callbacks run there, so `$this` is the job or the command. Once your job's `handle()` returns, the job waits for its tasks and runs their callbacks before it counts as done. See [Jobs](jobs#async-tasks-in-a-job) and [Child Processes](child-processes#async-tasks-in-a-child-process).

The work itself always runs inside your app, on a task worker thread. From a child process, only the callbacks run in the child:

<x-docs.diagrams.async-task-child />

A task cannot dispatch tasks of its own.

## Things to keep in mind

- **Tasks take turns.** Your components run up to four tasks at once, fewer on a computer with fewer than eight cores. Jobs and child processes have limits of their own, so they never keep a component's task waiting. The rest wait in line, oldest first.
- **A task's PHP is reused.** Each task runs in a PHP that ran earlier tasks, so a static property, a singleton or an `ini_set()` that one task leaves behind is there in the next. Put back what you change, and never count on what another task left.
- **The database is shared.** A task uses your app's database through a connection of its own. Commit before long work, and keep transactions short.
- **Facades behave as in a child process.** `Window::open()` is carried to the app, and `Window::current()` throws. See [Where Your Code Runs](../the-basics/where-your-code-runs).
- **`echo` is no part of the result.** Return what the component needs. Laravel's log works as usual.
- **A quit drops every task**, and so does a hot reload that reloads your PHP. No callback runs for them.

## Testing

`AsyncTask::fake()` runs every task inline, in your test, and records it. Your `finished()` and `failed()` callbacks run during the test:

```php
use SuperNative\Core\AsyncTask;

it('builds the report', function () {
    $fake = AsyncTask::fake();

    // ...press the button...

    $fake->assertDispatched()->assertDispatchedTimes(1);
});
```

The fake has `assertDispatched()`, which takes an optional closure to filter by, `assertNotDispatched()`, `assertDispatchedTimes()` and `assertShared()`. It stays in place, also into the next test, until `AsyncTask::clearFake()`. See [Testing Background Work](../testing/background-work).

## Reference

| Method | What it does |
|---|---|
| `AsyncTask::dispatch(static fn () => ...)` | Starts a task with a closure |
| `YourTask::dispatch(...$args)` | Starts a task class, with the arguments of its `handle()` |
| `AsyncTask::all([...])` | Starts a group of closures, side by side |
| `->finished(Closure)` | Runs with the result |
| `->failed(Closure)` | Runs with an `AsyncTaskException` |
| `->shared('alias')` | Sends the outcome to every open window as an event. Single tasks only |
| `->timeout(int $seconds)` | Sets the deadline. `0` is none |
| `->start()` | Starts the task at that line, in place of at the end of the chain, and returns whether it was taken |
| `->wait()` | Waits for a group and returns its results. Groups only |
| `->getId()`, `->ids()` | The id of a task, or the ids of a group by key |
| `AsyncTask::fake()`, `AsyncTask::clearFake()` | Swap in the fake, and take it out again |
