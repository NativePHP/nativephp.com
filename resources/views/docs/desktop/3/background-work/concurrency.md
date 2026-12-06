---
title: Concurrency
order: 300
---

Laravel's [`Concurrency`](https://laravel.com/docs/concurrency) facade works inside your app. Each closure runs as an [async task](async-tasks), side by side, and `run()` gives back what each one returned:

```php
use Illuminate\Support\Facades\Concurrency;

[$users, $orders] = Concurrency::run([
    fn () => User::count(),
    fn () => Order::count(),
]);
```

<x-docs.diagrams.concurrency />

There is nothing to configure. Inside your app, SuperNative Desktop makes its own driver the default, and `Concurrency::driver('process')` and `driver('fork')` reach it as well. `Concurrency::driver('sync')` stays Laravel's, and runs the closures one after another.

## In a component

`run()` waits until every closure has returned. In a component, every window waits with it: no window draws a frame or takes a click until `run()` is done. A run that holds the windows for 100 ms or more writes a warning to your log, once per launch for each line that calls `run()`.

So in a component, prefer `AsyncTask::all()` with `finished()`. It runs the same closures side by side, and your windows go on while they run:

```php
use SuperNative\Core\AsyncTask;

AsyncTask::all([
    'users' => static fn () => User::count(),
    'orders' => static fn () => Order::count(),
])->finished(fn (array $counts) => $this->counts = $counts);
```

## In a job, a scheduled task or a child process

`Concurrency::run()` fits best in a [job](jobs), a [scheduled task](scheduling) or a [PHP child process](child-processes). There it holds up only that job, that run or that child, and your windows keep drawing:

```php
public function handle(): void
{
    $month = $this->month;

    [$sales, $refunds] = Concurrency::run([
        fn () => Sales::forMonth($month)->sum('total'),
        fn () => Refunds::forMonth($month)->sum('total'),
    ]);

    MonthlyReport::create(compact('month', 'sales', 'refunds'));
}
```

## Closures and `$this`

A closure for `Concurrency` needs no `static`. One that uses `$this` takes a copy of its object along, as with Laravel's `process` driver. Assigning to `$this` in the closure changes that copy only, so return the value instead and set it once `run()` gives it back.

The copy leaves a few things behind. In a job, a closure that reads `$this->job` throws a `LogicException`. In an artisan command, a closure that reads an argument or writes to the output throws one as well. Copy what you need into a variable first, and write the output in the command:

```php
public function handle(): void
{
    $folder = $this->argument('folder');

    [$rows] = Concurrency::run([
        fn () => Import::rows($folder),
    ]);

    $this->info("{$rows} rows imported.");
}
```

A closure that takes along Laravel's container, or a resource such as an open file, is refused with an `InvalidArgumentException` before any closure runs. The message names the key of the closure and what it took along. Resolve a service inside the closure, and open a file there.

## Results and exceptions

`run()` gives back the results under the keys of your array, in the order of your array. Each result goes through `serialize()`, so a model or a collection comes back as itself. A result may be about 6 MB.

A closure may ask the container for what it needs, as with Laravel's driver:

```php
use Illuminate\Contracts\Config\Repository;

[$name] = Concurrency::run([
    fn (Repository $config) => $config->get('app.name'),
]);
```

When a closure throws, `run()` waits for the others and then throws an exception of the same class, with the same message. When more than one threw, the first in your array is thrown. An exception that cannot be built again is thrown as a `SuperNative\Core\Exceptions\AsyncTaskException`, whose `originalClass()` names the class.

## Timeouts

Each closure has 60 seconds. You may pass a timeout of your own, in seconds or as a `CarbonInterval`:

```php
Concurrency::run($closures, 10);
```

At the deadline, `run()` throws an `AsyncTaskException`. The work itself runs on until it returns, as a task cannot be stopped. This is where SuperNative Desktop differs from Laravel's `process` driver, which stops its process.

## Deferring

`defer()` starts each closure as a task with no deadline, and returns at once. Nobody waits for the tasks and nobody hears their results. A closure that throws is reported to your log:

```php
Concurrency::defer([
    fn () => Cache::put('weather', Weather::fetch()),
]);
```

A job or a child process does not wait for deferred closures as it ends.

## How many run at once

The closures take turns with your other async tasks. From your components, up to four run at once, fewer on a computer with fewer than eight cores. Jobs and child processes have smaller limits of their own. The rest wait in line. See [Async Tasks](async-tasks#things-to-keep-in-mind).

## Where it cannot run

`run()` and `defer()` throw a `RuntimeException`, before any closure runs, inside the work of an async task, in the output middleware of a child process and in a [page of your app in a web view](../edge-components/web-view#a-page-of-your-app). The message says to run the closures one after another there.

Outside your app, as under `php artisan` in your terminal, they throw as well, since async tasks only run inside the app. To run your code there, you may set `CONCURRENCY_DRIVER=sync` in your `.env`. Inside the app the driver stays SuperNative Desktop's.

Laravel's `background` job connection uses `Concurrency::defer()` behind the scenes. Inside your app, a job sent with `->onConnection('background')` goes to your app's database, and a [worker](jobs) runs it like any other job.

## Testing

Call `AsyncTask::fake()` in a test that reaches `Concurrency`. The closures then run in your test, one after another, and the fake records a task for each. Results and exceptions behave as in the app:

```php
use SuperNative\Core\AsyncTask;

it('builds the monthly report', function () {
    AsyncTask::fake();

    (new BuildMonthlyReport(month: 3))->handle();

    expect(MonthlyReport::where('month', 3)->exists())->toBeTrue();
});
```

Without the fake, `run()` throws in a test, with a message that says to call `AsyncTask::fake()` first. See [Testing Background Work](../testing/background-work).
