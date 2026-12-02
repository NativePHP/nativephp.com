---
title: Async Tasks
order: 240
---

## Overview

Some work is too slow to do while the user waits — building a report, resizing an image, hitting a slow API.
If you run it inline and it takes too long, your user's screen freezes because the UI thread is busy, so
nothing re-renders until the work finishes and the user can't do anything about it.

Async tasks move that work onto a **separate PHP thread** and hand you the result back on the UI thread, where
you can update state and let the screen re-render:

```php
use Native\Mobile\AsyncTask;

public function generateReport(): void
{
    $this->generating = true;   // paints immediately — spinner shows

    AsyncTask::dispatch(static function () {
        return ExpensiveReport::build()->toArray();
    })->finished(function (array $report) {
        $this->report = $report;
        $this->generating = false;
    });
}
```

`dispatch()` returns straight away. Your handler finishes, the screen re-renders with the spinner, and the
task runs on its own PHP interpreter. When it completes, `finished()` fires **on the UI thread**, bound to your
live component — so `$this->report = ...` works exactly like it does in any other handler, and the screen
updates.

<aside>

Async tasks are **not** queued jobs. They **start immediately**, run concurrently, and never touch your database or
the queue (unless you tell them to). If you want durable, retryable background work that survives an app restart,
use [Queues](queues) instead.

</aside>

## The work closure

The work runs in a **different PHP runtime** of your app, on a thread of its own with its own memory. Your closure and
everything it needs arrive there as a **copy**, and the result comes back to the runtime of your screens, where
`finished()` and `failed()` run.

### Passing data to the work

The work may use any variable that your closure captures, with `use` or as an arrow function:

```php
$month = $this->month;

AsyncTask::dispatch(fn () => Report::build($month));
```

Arrays, enums, dates and collections arrive as they were. A captured model or Eloquent collection is loaded from the
database again when the work starts, so save your changes before you dispatch the task. A model that was never saved
can't be found then, and the task fails with a `ModelNotFoundException`.

### Using `$this`

The work may also read the properties of your screen and call its methods, the protected and private ones included:

```php
use Native\Mobile\Edge\NativeComponent;

class ReportScreen extends NativeComponent
{
    public int $month = 11;

    public array $report = [];

    public function generateReport(): void
    {
        $this->async(fn () => $this->buildReport())
            ->finished(fn (array $report) => $this->report = $report);
    }

    protected function buildReport(): array
    {
        return Report::forMonth($this->month)->toArray();
    }
}
```

In a screen, `$this->async()` is short for `AsyncTask::dispatch()`. Both also accept a method, such as
`$this->async($this->buildReport(...))`.

You may use `$this` in a [nested component](../the-basics/nested-components), a service or an action class too, and the
work takes a copy of that object along. Callbacks written in a nested component run on that component, and in any other
class they are bound to your screen.

### The work runs on a copy

Your screen can't leave the runtime it lives in, so in the work `$this` is a copy of it. An assignment in the work
changes the copy, which is gone once the task is done. Return the value instead, and assign it in `finished()`:

```php
// ❌ Changes the copy, so your screen never sees this total
$this->async(function () {
    $this->total = Order::sum('amount');
});

// ✅ Returns the total, and finished() assigns it on your screen
$this->async(fn () => (int) Order::sum('amount'))
    ->finished(fn (int $total) => $this->total = $total);
```

The same goes for the objects that your screen holds: when the work calls `$this->cart->add($product)`, it adds the
product to a copy of the cart. Only the work, and any closure inside it, runs on the copy. `finished()` and `failed()`
run on your screen, and an `#[On]` method that hears an event from the task runs on the live screen.

The copy is made when the task starts, at the end of the statement that dispatches it, so a later change to your screen
doesn't reach the work. The copy has every property of your screen, public, protected or private, with the value it has
at that moment, those of your parent classes and traits included. `param()`, `data()` and `query()` work, and a
`#[Computed]` property is computed again. A model in a property travels as it is, with its unsaved changes. Only a
model that the closure captures in a variable is loaded again.

A closure inside the work, such as one that you pass to `DB::transaction()` or to a collection, runs on the same copy.
Each closure of [`AsyncTask::all()`](#grouping-tasks) has a copy of its own.

What NativePHP keeps on the screen stays behind: the other screens, the parent and the children of a nested component,
the event listeners and the validation errors. The copy isn't constructed or mounted, so the constructor and `mount()`
don't run for it.

### What the copy can't do

Nothing the copy does is rendered. The methods that need a screen throw a `LogicException` in the work, which fails
the task: `navigate()`, `replace()`, `back()`, `exitToWeb()`, `dispatch()`, `emit()`, `setNavBar()` and
`setTabBar()`. Call them in `finished()` instead:

```php
$this->async(fn () => $this->placeOrder())
    ->finished(fn (int $orderId) => $this->navigate("/orders/{$orderId}"));
```

A URL outside your app takes no screen, so `navigate('https://nativephp.com')` in the work still opens the browser. To
tell your screen something while the work runs, you may [send an event](#sending-events-while-a-task-runs).

The callbacks of a task stay in the runtime that dispatches it, so when the work calls `$this->async()` itself, the
callbacks of that task never run. To run one task after another, start the next one in `finished()`.

When `validate()` fails in the work, the task fails with a `ValidationException` and your screen shows no errors, so
validate before you dispatch the task.

### What can't be sent

Everything the work takes along must be serializable. A task never starts when it takes along one of these, in a
captured variable or, if the work uses `$this`, in a property of your screen:

- an open file or another resource, or a database connection;
- a generator, or an object of an anonymous class;
- a closure in a property with the type `Closure`;
- Laravel's container, or a service that holds it.

The `failed()` callback receives the reason right away, and without one the reason only shows in the log. If you call
`start()` yourself at the end of the chain, it throws the reason as an `InvalidArgumentException` in your handler.

Capture what the work needs instead, and open the file or resolve the service in the work:

```php
// ❌ The screen keeps a service that holds Laravel's container, so its copy can't be sent
$this->async(fn () => $this->reports->forMonth($this->month));

// ✅ Only the month travels, and the service is resolved in the work
$month = $this->month;

$this->async(fn () => app(ReportService::class)->forMonth($month));
```

### Static closures

A closure that doesn't mention `$this` leaves your screen behind. You may also declare it `static`, so it has no `$this`
to begin with and can only use the variables you give it. This is a good choice when the work needs a few values:
nothing of your screen travels, so a long list in one of its properties costs nothing, and there is no copy to assign
to by mistake. If `$this` slips in anyway, the task fails with "Using $this when not in object context". When the work
needs several properties or calls the methods of your screen, using `$this` keeps your code simpler.

## Handling results

### `finished()`

When the background thread is done, the `finished` callback fires:

```php
AsyncTask::dispatch(static fn () => Http::get('https://api.example.com/stats')->json())
    ->finished(function (array $stats) {
        $this->stats = $stats;
    });
```

The result travels back as JSON, so return **scalars and arrays**. For anything large — an image, a PDF, a big
export — write it to disk in the task and return the path:

```php
AsyncTask::dispatch(static function () {
    $path = storage_path('app/report-'.now()->timestamp.'.pdf');
    Report::build()->save($path);

    return $path;   // ✅ return a path, not the file contents
})->finished(fn (string $path) => $this->reportPath = $path);
```

### `failed()`

If the task throws and exception, `failed()` receives an `AsyncTaskException` carrying the original message and class:

```php
AsyncTask::dispatch(static fn () => Http::get($url)->json())
    ->finished(function (array $data) {
        $this->data = $data;
        $this->loading = false;
    })
    ->failed(function (\Throwable $e) {
        $this->error = $e->getMessage();
        $this->loading = false;
    });
```

The original exception object can't cross threads, so you get a stand-in. `getMessage()` returns the original
message; `originalClass()` gives you the class name it was thrown as.

<aside>

Async tasks run **once**. There's no automatic retry. If a task should retry, handle it in `failed()` or reach
for a queued job.

</aside>

## Callbacks are scoped to the screen

By default, `finished()` and `failed()` callbacks only fire if the screen that dispatched them is **still the one
on top**. If the user navigated away before the task completed, the callback is dropped.

That's deliberate: the callback is bound to a live component instance so it can mutate state, and firing it
against a screen the user has left would update something nobody is looking at, or worse, something in a
completely different component.

For tasks whose results matter regardless of where the user is — e.g. a background upload feeding a
status bar, a sync that refreshes a badge — use `shared()`:

```php
AsyncTask::dispatch(static fn () => Sync::run())
    ->shared('sync-complete');
```

`shared()` delivers the result as a **named event** instead of a scoped callback. Any active screen can pick it
up with `#[On]`:

```php
use Native\Mobile\Attributes\On;

#[On('sync-complete')]
public function syncComplete(mixed $result = null, string $status = 'finished'): void
{
    $this->lastSync = $result;
}
```

The payload carries `id`, a `status` of `finished` or `failed`, and then either `result` (on success) or
`exceptionClass`, `message` and `trace` (on failure).

<aside>

`#[On]` binds payload keys to your method's **parameter names**, so a parameter called `$result` receives the
payload's `result` key. Give every parameter a default. Success and failure payloads carry different keys, and a
required parameter that isn't in the payload can't be resolved, so the call fails.

</aside>

## Sending events while a task runs

<x-docs.version-badge since="4.7" />

`finished()` hands back one result, at the end. To tell the screen something while the work still runs, such as
progress, fire an event that implements `BroadcastsGlobally` inside the task. It is carried to the UI thread, where
the live screen hears it in its `#[On]` methods:

```php
use App\Events\ReportProgressed;
use Native\Mobile\AsyncTask;

AsyncTask::dispatch(static function () {
    foreach (ExpensiveReport::sections() as $index => $section) {
        $section->build();

        event(new ReportProgressed(done: $index + 1));
    }
});
```

```php
use App\Events\ReportProgressed;
use Native\Mobile\Attributes\On;

#[On(ReportProgressed::class)]
public function onProgress(int $done): void
{
    $this->sectionsDone = $done;
}
```

Unlike a scoped callback, the event goes to whichever screen is live, and only while a native screen is showing.
Its `Event::listen` listeners then run on the UI thread, and not in the task.

Each event from a task costs its own render on the screen. Fire one per step, as above, and not one per row of a
large loop: a large burst does not all reach the screen, see
[A burst of events](../the-basics/events#a-burst-of-events).

See [Events from queued jobs and async tasks](../the-basics/events#events-from-queued-jobs-and-async-tasks) for how
to write the event, and for the limits.

## Running several at once

Tasks run on a small pool of background PHP contexts, so several can be in flight together:

```php
public function loadDashboard(): void
{
    AsyncTask::dispatch(static fn () => Stats::revenue())
        ->finished(fn ($r) => $this->revenue = $r);

    AsyncTask::dispatch(static fn () => Stats::orders())
        ->finished(fn ($o) => $this->orders = $o);
}
```

Each callback fires as its own task completes — there's no ordering guarantee between them. When more tasks are
dispatched than the pool has slots for, the extras queue up and run as slots free up. This helps to limit
overall memory consumption.

By default, two tasks run at the same time. You may raise that to at most four with the `async.max_slots` option in
`config/nativephp.php`, or the `NATIVEPHP_ASYNC_MAX_SLOTS` environment variable it reads. The change takes effect the
next time you build your app.

## Grouping tasks

When a screen needs the results of several tasks together, you may pass the closures to `AsyncTask::all()`. Each
closure runs as a task of its own, and the group reports back once:

```php
use Native\Mobile\AsyncTask;
use Native\Mobile\Exceptions\AsyncTaskException;

public function loadDashboard(): void
{
    $this->loading = true;

    AsyncTask::all([
        'users' => static fn () => User::count(),
        'unpaid' => static fn () => Order::where('paid', false)->count(),
    ])
        ->finished(function (array $counts) {
            $this->counts = $counts;   // ['users' => 120, 'unpaid' => 3]
            $this->loading = false;
        })
        ->failed(function (AsyncTaskException $e) {
            $this->error = $e->getMessage();
            $this->loading = false;
        });
}
```

`all()` returns straight away, and its tasks start at the end of the statement. When the whole group is done, your
screen re-renders once. `finished()` receives the results under the keys and in the order of your array, whichever task
was done first, or as a plain list if your array has no keys. As with a single task, return
[scalars and arrays](#handling-results).

The callbacks are [scoped to the screen](#callbacks-are-scoped-to-the-screen) that started the group, and a group has
no `shared()` method.

`all()` only takes closures, and anything else throws an `InvalidArgumentException` before any task starts. To run a
[task class](#task-classes) in a group, call its `handle()` method in a closure, such as
`static fn () => app(BuildReport::class)->handle($month)`.

<aside>

Write each closure on a line of its own. Laravel finds the code of a closure by its line, so when two closures of the
same shape share a line, both tasks run the first one. `AsyncTask::fake()` runs your closures as they are written, so
a test doesn't show this.

</aside>

### Failures and timeouts

The first task that fails settles the group: `failed()` is called once with its `AsyncTaskException`, and `finished()`
is not called. Tasks that have not started by then never run. A task that is already running can't be stopped, so it
runs to its end and its result is dropped. A change it writes may still be saved after `failed()` was called. Without
a `failed()` callback, the failure only leaves a line in the debug log, while `APP_DEBUG` is on.

Each task may take 60 seconds. You may set another deadline in seconds with `timeout()`, or `0` for none. A task that
passes its deadline fails the group, and the time it waits for a free slot counts toward it:

```php
AsyncTask::all($requests)
    ->timeout(10)
    ->failed(function (AsyncTaskException $e) {
        $this->error = $e->getMessage();   // The async task did not complete within 10 seconds.
    });
```

### Waiting for the results

When a handler can't go on without the results, you may call `wait()`. It starts the group, holds your handler until
every task is done, and returns the results under their keys:

```php
public function refresh(): void
{
    $counts = AsyncTask::all([
        'users' => static fn () => User::count(),
        'unpaid' => static fn () => Order::where('paid', false)->count(),
    ])->wait();

    $this->summary = "{$counts['users']} users, {$counts['unpaid']} unpaid orders";
}
```

While your handler waits, your screen doesn't render, so a spinner that you switch on right before `wait()` never
shows. Taps, other events and polls wait until your handler returns. Keep `wait()` for short work that is done sooner
side by side than one piece after another, and let `finished()` take the results of anything longer. You may also
`start()` the group first, do other work in your handler, and call `wait()` after that.

When a task fails or passes its deadline, `wait()` throws its `AsyncTaskException`:

```php
try {
    $this->news = AsyncTask::all($requests)->timeout(5)->wait();
} catch (AsyncTaskException $e) {
    $this->error = $e->getMessage();
}
```

If the group has a `failed()` callback, that is called instead and `wait()` returns `null`. A `finished()` callback
runs before `wait()` returns. With `timeout(0)`, a task that never ends holds your screen for good.

You may only wait in a native screen, such as in a handler, in `mount()`, or in a `#[Poll]` or `#[On]` method. In a
job, in the work of another task and in a web view, `wait()` starts no task and fails with the reason. A single
`dispatch()` has no `wait()` method, so to wait for one task, pass `all()` a single closure.

<aside>

A hot reload or the app closing during a wait makes `wait()` throw an `AsyncTaskWaitStoppedException`, which ends your
handler without an error screen or a report. It extends `AsyncTaskException`, so a `catch` for that catches it too:
rethrow it there to let your handler end quietly.

</aside>

## Laravel's Concurrency facade

Laravel's [`Concurrency` facade](https://laravel.com/docs/concurrency) runs several closures at the same time and gives
you their results. On a server, Laravel starts a PHP process for each closure. A phone can't do that, so inside your app
each closure runs as an async task instead, and the code you know from Laravel works in a screen as it is:

```php
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Concurrency;

public function refresh(): void
{
    [$this->users, $this->unpaid] = Concurrency::run([
        fn () => User::count(),
        fn () => Order::where('paid', false)->count(),
    ]);
}
```

There is nothing to configure. On a device and in a [Jump](../the-basics/jump) session, this is the default driver of
the facade, whatever your `concurrency` configuration says, and the `process` and `fork` drivers give you the same one.
When you deploy your Laravel app as a website, it has Laravel's own drivers there. You need Laravel 11.24 or newer.

This section covers what is different inside your app. For the facade itself, read Laravel's
[Concurrency documentation](https://laravel.com/docs/concurrency).

As in a [group](#grouping-tasks), you should write each closure on a line of its own.

### Concurrency results

The results come back under the keys of your array, with their PHP types. So a closure may return a model, a collection,
an enum, a date or anything else that can be serialized. You may type-hint the services that a closure needs:

```php
use App\Services\Ledger;

$totals = Concurrency::run([
    'month' => fn (Ledger $ledger) => $ledger->totalOfMonth(),
    'year' => fn (Ledger $ledger) => $ledger->totalOfYear(),
]);
```

When a closure throws an exception, it is reported where the closure runs, and `run()` throws it again once every
closure is done. You may catch it by its own class. If several closures throw, you get the first one in the order of
your array:

```php
use App\Exceptions\OutOfStock;

$sku = $this->sku;

try {
    [$price, $delivery] = Concurrency::run([
        fn () => Shop::priceOf($sku),
        fn () => Shop::deliveryOf($sku),
    ]);
} catch (OutOfStock $e) {
    $this->error = "{$e->sku} is out of stock.";
}
```

An exception is built again from its message, or from the public properties that are named like the arguments of its
constructor. If that can't be done, `run()` throws an `AsyncTaskException`, and its `originalClass()` gives you the name
of the class.

### The screen waits

The `run()` method holds your handler until every closure is done, as [`wait()`](#waiting-for-the-results) does for a
group. Your screen doesn't render in the meantime, and taps and other events are handled once your handler returns.

You may only call `run()` in a native screen. In a job, in the work of an async task and in a web view, it throws a
`RuntimeException` and starts nothing. There you may use Laravel's `sync` driver, which runs the closures one after
another:

```php
$totals = Concurrency::driver('sync')->run($closures);
```

### Timeouts for closures

Each closure may take 60 seconds. You may pass another number of seconds, or a `CarbonInterval`, as the second argument.
A `0` means no deadline:

```php
$totals = Concurrency::run($closures, 10);
```

When a closure passes its deadline, `run()` throws an `AsyncTaskException`. The closure itself can't be stopped, so it
runs to its end.

### Using `$this` in concurrent closures

Your closures follow the same rules as [the work of a task](#the-work-closure). A closure that uses `$this` runs on a
copy of your screen, so you should return the value and assign it once `run()` has returned:

```php
// The closure runs on a copy of the screen, so your screen never sees this report.
Concurrency::run(fn () => $this->report = $this->buildReport());

// Return the report instead.
[$this->report] = Concurrency::run(fn () => $this->buildReport());
```

When a closure takes along what [can't be sent](#what-cant-be-sent), `run()` throws an `InvalidArgumentException` before
any closure starts.

### Deferring work

If you don't need the results, you may use the `defer()` method. It starts each closure as a task of its own and returns
right away:

```php
Concurrency::defer([
    fn () => Metrics::report('users'),
    fn () => Metrics::report('orders'),
]);
```

The closures have no deadline, and an exception that one of them throws is reported. You may call `defer()` in a job as
well. If a task can't be started, `defer()` throws a `RuntimeException`.

### Choosing between `all()` and `run()`

| | `AsyncTask::all()` | `Concurrency::run()` |
| --- | --- | --- |
| Your handler | Returns at once, unless you call `wait()` | Waits for the results |
| Your screen | Stays responsive, unless you call `wait()` | Waits for the results |
| Results | Scalars and arrays, as JSON | PHP types, such as models and collections |
| A closure that throws | `failed()` gets the first failure, and the tasks not started yet never run | Thrown in its own class, once every closure is done |

Use `Concurrency::run()` for short work of which your handler needs the results, and for code that your app shares with
a website. For work that takes longer than a moment, use `AsyncTask::all()` with `finished()`.

## Task classes

For anything you'd rather not write inline, extend `AsyncTask` and put the work in `handle()`:

```php
namespace App\Async;

use Native\Mobile\AsyncTask;

class BuildReport extends AsyncTask
{
    public function handle(int $month): array
    {
        return Report::forMonth($month)->toArray();
    }
}
```

Dispatch it with its arguments — they're passed to `handle()` in the background context:

```php
use App\Async\BuildReport;

BuildReport::dispatch($this->month)
    ->finished(fn (array $report) => $this->report = $report);
```

The arguments must be serializable, same as a closure's captures.

## Testing

`AsyncTask::fake()` runs tasks **inline and synchronously**, so your `finished()` and `failed()` callbacks fire
during the test with no threads involved:

```php
use Native\Mobile\AsyncTask;

it('loads the report', function () {
    AsyncTask::fake();

    Native::test(ReportScreen::class)
        ->tap('generateReport')
        ->assertSee('Revenue');
});
```

The fake also records every dispatch:

```php
$fake = AsyncTask::fake();

Native::test(ReportScreen::class)->tap('generateReport');

$fake->assertDispatched()
     ->assertDispatchedTimes(1);
```

Available assertions: `assertDispatched()` (optionally with a filter closure), `assertNotDispatched()`,
`assertDispatchedTimes()`, and `assertShared('alias')`.

The work passes the same checks as in your app before it runs, so a closure that captures an open file is refused in
your test as well. Work that uses `$this` runs on a copy of your screen here too, so an assignment to `$this` in the
work is lost. An object that the work captures in a variable is the one of your test, though, where your app would
send a copy, so your test should look at what the work returns.

A [group](#grouping-tasks) runs its tasks inline too, in the order of your array, each recorded as a dispatch, and
`wait()` returns the results at once. Every task runs, also the ones after a task that failed. Without the fake no task
runs in a test, so `wait()` fails there with a message that tells you to call `AsyncTask::fake()`.

In a test, the [`Concurrency` facade](#laravels-concurrency-facade) uses the driver of your configuration. To test a
screen that calls `Concurrency::run()`, you may choose the `async-task` driver in your `phpunit.xml` file:

```xml
<env name="CONCURRENCY_DRIVER" value="async-task"/>
```

Then call `AsyncTask::fake()` in your test. The closures run one after another, and each is recorded as a dispatch:

```php
it('counts the users and the unpaid orders', function () {
    $fake = AsyncTask::fake();

    User::factory()->count(3)->create();

    Native::test(Dashboard::class)
        ->call('refresh')
        ->assertSet('users', 3)
        ->assertSet('unpaid', 0);

    $fake->assertDispatchedTimes(2);
});
```

## How It Works

When you dispatch a task, the work closure is serialized and handed to a background PHP context — a full PHP
interpreter on its own thread, with its own memory, booted once and reused. Your handler returns immediately and
the screen re-renders.

When the task finishes, the background context sends the result through the same native event channel that
that NativePHP uses to wakes your screen's runloop, which then resolves the matching callback, binds it
to the live component, and runs it. And then your component re-renders.

This is why the work closure is isolated but the callbacks aren't: the work runs on the background thread, and
the callbacks run on your UI thread, in your component.

## Remember!

- The work runs in another PHP runtime of your app. Everything it takes along is copied there and must be serializable,
  your screen included if the work uses `$this`.
- An assignment to `$this` in the work changes the copy. Return the value, and assign it in `finished()`.
- Results round-trip as JSON — return scalars and arrays; pass large data by file path or cache key.
- Tasks run once, with no automatic retry.
- `wait()` and `Concurrency::run()` hold your screen until everything is done, so keep them for short work.
- Scoped callbacks are dropped if the user navigates away from the screen that started the work;
  use `shared()` when the result matters regardless of what screen the user moves to.
- Async tasks don't survive the app being killed. For durable background work, use [Queues](queues).
- Device APIs that need the UI (camera, dialogs, biometrics) don't belong inside async tasks. Fetch and compute
  in the task; drive UI from the callbacks.
- On Android the background lane for async tasks starts 2.5 seconds after the app is ready. A task that is
  dispatched before that is refused: its work does not run and `failed()` is called at once, saying that the
  background lane is not available. Without a `failed()` callback, the refusal only shows in the log.
