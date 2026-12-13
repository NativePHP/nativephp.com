---
title: Jobs
order: 400
---

Laravel's [jobs](https://laravel.com/docs/queues) run inside your app, on workers beside your app's own PHP. A job waits in your app's database until a worker takes it, so it survives a quit, and Laravel's retries and failed jobs work as you know them. A slow job never holds a window up.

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

Workers are opt-in, so an app that never dispatches a job spends no memory on them. Until you turn one on, a dispatched job waits in the database.

Publish the config file, if your app does not have `config/native/desktop.php` yet:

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

The workers start by themselves once your first window has drawn, and stop when the app quits. There is no command to run and nothing to supervise.

## Configuring workers

Each entry under `queue_workers` is a worker, under a name of your own. A job dispatched without `onQueue()` goes to `default`. For jobs you send elsewhere, add a worker that lists that name:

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

Every key a worker takes, with its default, is in the [Reference](#reference) at the end of this page.

Each worker costs about 34 MB of memory for as long as your app runs, so add the ones your jobs need. A value that cannot work, such as `threads => 0`, stops the app's boot with an error that names the worker and the key.

When a job is dispatched to a name that no worker lists, it waits in the database, and your log gets a warning, once per launch for that name.

## Telling your components

A job runs outside your components. To let them know it is done, fire an event that implements `BroadcastsGlobally`, as `ProjectsSynced` does here. Every open window's component hears it with `#[On]`:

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

Your `Event::listen` listeners in the app hear the event too. See [Responding to Events](../the-basics/responding-to-events).

## Facades in a job

Most facades work in a job as they do in the app. `Window::open()` is carried to the app and answered there, and `Window::current()` throws, since no window is handling an event. [Where Your Code Runs](../the-basics/where-your-code-runs) lists every facade.

## Async tasks in a job

You may dispatch [async tasks](async-tasks) from a job, and call [`Concurrency::run()`](concurrency) there. Dispatching a task never blocks, so your job keeps working while its tasks run. Once `handle()` returns, the job waits for the tasks that are still running and runs their callbacks before it counts as done:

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

In a job, `$this` in a callback is the job. When a callback throws, or a task fails and has no `failed()` callback, the job fails, and Laravel retries it by its `tries` and `backoff`. If your job should carry on, give the task a `failed()` callback that handles the failure.

If you need the results before the next line, you may call `wait()` on a group. In a job, a wait holds up only that job.

## Things to keep in mind

- **The connection is always `database`.** Inside your app, jobs live in your app's SQLite file, whatever `QUEUE_CONNECTION` says. Your log gets a warning when the app had set another one.
- **A quit cuts a running job off.** The job counts as attempted. With Laravel's default of one try, it lands in `failed_jobs`. Give a job a higher `$tries` if it should run again later. A job that had not started is still there on the next launch.
- **A timeout is logged, and never enforced.** A job that runs past its timeout is logged when it ends. A job that never ends keeps its worker busy until the app restarts.
- **A worker runs job after job in one PHP.** A static property or a singleton that one job leaves behind is there in the next, as with `queue:work`. After a job that used 90% of its `memory_limit`, the worker starts afresh.
- **Workers check for jobs.** An idle worker finds a new job within its `sleep`.
- **Two workers on one name need `retry_after`.** A job that runs longer than the connection's `retry_after`, 90 seconds by default, may be taken by a second worker while the first still runs it.
- **`dispatchSync()` in a component holds every window.** It runs the job in your app's PHP, which draws the windows. A job that holds them for 100 ms or more is logged, once per job class. `dispatchAfterResponse()` runs at once as well, as no response ever ends in your app.

## The jobs tables

The package brings migrations for `jobs`, `job_batches` and `failed_jobs`. They run inside the app, at launch, and only add a table your app does not have yet. `php artisan native:db migrate` runs them on your development build's database too, see [Databases](../data/databases). Under a plain `php artisan migrate` they do not run, so keep Laravel's own jobs migration if you would like the tables in your project's database as well.

## Testing

Outside your app, jobs behave as Laravel documents, so you may test them with Laravel's own fakes:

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
| `sleep` | `3` | Seconds the worker waits after finding no job |
| `threads` | `1` | How many workers run with this entry's settings |
| `tries` | Laravel's default | As `--tries`. A job's own `$tries` wins |
| `backoff` | Laravel's default | As `--backoff`. A job's own `$backoff` wins |
