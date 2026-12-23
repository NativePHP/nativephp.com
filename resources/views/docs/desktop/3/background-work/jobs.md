---
title: Jobs
order: 400
---

Laravel's [jobs](https://laravel.com/docs/queues) run inside your app, on workers beside your app's PHP, so a slow job never holds a window up. A job waits in your app's database until a worker takes it, so it survives a quit, and Laravel's retries and failed jobs work as you know them.

<x-docs.diagrams.jobs />

You write and dispatch jobs the way Laravel documents:

```shell
php artisan make:job SyncProjects
```

```php
use App\Jobs\SyncProjects;

SyncProjects::dispatch($account);
```

## Turning workers on

Workers are opt-in, and until you turn one on, a dispatched job waits in the database. Publish the config file, if your app does not have `config/native/desktop.php` yet:

```shell
php artisan vendor:publish --tag=native-desktop-config
```

Then uncomment the `default` worker under `queue_workers`:

```php
'queue_workers' => [
    'default' => [
        'queues' => ['default'],
        'memory_limit' => 128,
        'timeout' => 60,
        'sleep' => 3,
    ],
],
```

Once your first window has drawn, your app starts to look for jobs. A worker starts when a job is waiting for it, and stops again after a minute with no job, or when the app quits.

## Configuring workers

Each entry under `queue_workers` is a worker, under a name you choose. A job dispatched without `onQueue()` goes to `default`. For jobs you send elsewhere, add a worker that lists that name:

```php
'queue_workers' => [
    'default' => [],

    'reports' => [
        'queues' => ['reports'],
        'memory_limit' => 512,
        'timeout' => 300,
        'threads' => 2,
    ],
],
```

```php
BuildReport::dispatch($month)->onQueue('reports');
```

Every key a worker takes is in the [Reference](#reference). A worker uses no memory while there is no job for it, and about 34 MB while it runs, so add only the ones your jobs need. A value that cannot work, such as `threads => 0`, stops the app's boot with an error.

A job dispatched to a name that no worker lists waits in the database, and your log gets a warning.

## Telling your components

To let your components know a job is done, fire an event that implements `BroadcastsGlobally`, and every open window's component hears it with `#[On]`:

```php
namespace App\Jobs;

use App\Events\ProjectsSynced;
use App\Models\Account;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncProjects implements ShouldQueue
{
    use Queueable;

    public function __construct(public Account $account) {}

    public function handle(): void
    {
        $count = $this->account->syncProjects();

        ProjectsSynced::dispatch($count); // [tl! focus]
    }
}
```

```php
use App\Events\ProjectsSynced;
use SuperNative\Core\Attributes\On;

#[On(ProjectsSynced::class)]
public function synced(int $count): void
{
    $this->status = "{$count} projects synced";
}
```

Your `Event::listen` listeners hear the event too. See [Responding to Events](../the-basics/responding-to-events).

## Facades in a job

Most facades work in a job as they do in the app. `Window::open()` is carried to the app, and `Window::current()` throws. [Where Your Code Runs](../the-basics/where-your-code-runs) lists every facade.

## Async tasks in a job

You may dispatch [async tasks](async-tasks) from a job, and call [`Concurrency::run()`](concurrency) there. Your job keeps working while its tasks run, and once `handle()` returns, it waits for them and runs their callbacks before it counts as done:

```php
use Illuminate\Support\Facades\Log;
use SuperNative\Core\AsyncTask;

public function handle(): void
{
    $path = $this->path;

    AsyncTask::all([
        'rows' => static fn () => Import::rows($path),
        'images' => static fn () => Import::images($path),
    ])->finished(fn (array $results) => Log::info("Imported {$results['rows']} rows."));

    // This runs while the import tasks run...
    $this->cleanUpOldExports();
}
```

`$this` in a callback is the job. When a callback throws, or a task fails without a `failed()` callback, the job fails, and Laravel retries it by its `tries` and `backoff`. To have the results before the next line, call `wait()` on a group. In a job, a wait holds up only that job.

## Things to keep in mind

- **The connection is always `database`.** Jobs live in your app's own SQLite database, whatever `QUEUE_CONNECTION` and `DB_QUEUE_CONNECTION` say. When your app sets either one to something else, your log gets a warning as the app starts.
- **A quit cuts a running job off,** and it counts as attempted. With Laravel's default of one try, it lands in `failed_jobs`, so give a job a higher `$tries` if it should run again later.
- **A timeout is logged, and never enforced.** A job that never ends keeps its worker busy until the app restarts.
- **A worker runs job after job in one PHP,** as with `queue:work`, so a static property or a singleton that one job leaves behind is there in the next. After a job that used 90% of its `memory_limit`, the worker starts afresh.
- **A dispatch does not wake a worker.** A worker that has stopped is started within its `sleep` once a job is waiting for it, and takes about 100 ms to start. A running worker finds the job on its next pass.
- **Two workers on one name need `retry_after`.** A job that runs longer than the connection's `retry_after`, 90 seconds by default, may be taken by a second worker.
- **`dispatchSync()` in a component holds every window,** as it runs the job in your app's PHP. `dispatchAfterResponse()` runs at once as well.

## The jobs tables

The package brings migrations for `jobs`, `job_batches` and `failed_jobs`. They run inside the app at launch, and `php artisan native:db migrate` runs them on your development build's database. See [Databases](../data/databases). A plain `php artisan migrate` does not run them, so keep Laravel's jobs migration if you would like the tables in your project's database as well.

## Testing

Outside your app, jobs behave as Laravel documents, so you may test them with Laravel's fakes:

```php
use App\Jobs\SyncProjects;
use Illuminate\Support\Facades\Bus;

it('syncs the projects', function () {
    Bus::fake();

    // ...press the button...

    Bus::assertDispatched(SyncProjects::class);
});
```

For a job that dispatches async tasks, call `AsyncTask::fake()` first. See [Testing Background Work](../testing/background-work).

## Reference

The keys of a worker under `queue_workers`:

| Key | Default | What it does |
|---|---|---|
| `queues` | `['default']` | The names the worker takes jobs from, in this order |
| `memory_limit` | `128` | PHP's memory limit for the worker, in MB |
| `timeout` | `60` | Seconds a job may take before it is logged as slow. It is not enforced |
| `sleep` | `3` | How often, in seconds, your app looks for a job while the worker has stopped, and how long a running worker waits after finding no job. With `0`, your app looks ten times a second while the worker has stopped |
| `threads` | `1` | How many workers run with this entry's settings |
| `tries` | Laravel's default | As `--tries`. A job's `$tries` wins |
| `backoff` | Laravel's default | As `--backoff`. A job's `$backoff` wins |
