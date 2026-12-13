---
title: Scheduling
order: 500
---

Laravel's [task scheduler](https://laravel.com/docs/scheduling) runs inside your app while it is open. Write your schedule in `routes/console.php`, the way Laravel documents it:

```php
use App\Jobs\SyncProjects;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new SyncProjects)->everyFiveMinutes();
Schedule::command('reports:send')->dailyAt('09:00');
```

There is no cron entry to add and no `schedule:work` to start.

## How it runs

Each minute in which an entry is due, the app boots your Laravel in a fresh PHP and runs `schedule:run` once.

<x-docs.diagrams.scheduling />

Nothing in memory carries over from one run to the next, as with cron. A run shares your app's database and storage folder, so models, `Settings` and the cache work as usual.

## When the app is closed

A minute that passes while your app is closed, or while the computer sleeps, gets no run, and there is no catch-up. So a `daily()` entry, which runs at midnight, may never run on a laptop that sleeps every night. Pick a time when your app is likely to be open, or run the entry more often and let it check whether its work is due:

```php
use App\Jobs\BackUpNotes;
use SuperNative\Desktop\Facades\Settings;

Schedule::job(new BackUpNotes)->hourly()->when(
    fn () => Settings::get('backups.last', 0) < now()->subDay()->timestamp
);
```

## Entries that depend on a setting

The app reads your schedule once, as it boots, so an entry inside an `if` in `routes/console.php` depends on how that boot went. Register every entry, always, and let Laravel's filters decide when each one runs:

```php
use SuperNative\Desktop\Facades\Settings;

Schedule::command('backup:run')
    ->daily()
    ->skip(fn () => ! Settings::get('backups.enabled'));
```

## Entries meant for a server

If your app shares `routes/console.php` with a server deployment, every entry runs in the app too. You may skip the ones meant for the server:

```php
use SuperNative\Core\Platform;

Schedule::command('telescope:prune')
    ->daily()
    ->skip(fn () => Platform::isDesktop());
```

`->environments('production')` works as well.

## The time zone

The schedule runs in the user's time zone, so `dailyAt('09:00')` runs at nine where the user is. To use another one, set `app.schedule_timezone` in your config. Your `app.timezone` is left alone.

## Long-running entries

As with cron, an entry that takes longer than its interval runs more than once at a time, unless you add `withoutOverlapping()`:

```php
Schedule::command('reports:build')->hourly()->withoutOverlapping();
```

The overlap lock lives in memory, so a quit or a crash never leaves one behind, and any cache store works.

Nothing stops a run that never ends. For long work, `Schedule::job()` with a job that implements `ShouldQueue` hands the work to a [worker](jobs), and the run is over at once.

`runInBackground()` works for `command()` and `exec()` entries, and gives the entry a separate PHP.

### Work that runs all the time

An entry such as `everyMinute()->withoutOverlapping()`, whose work is often still going when the next minute comes, boots your Laravel each minute only to find the lock taken. A [child process](child-processes) that loops suits such work better, as it boots once:

```php
public function handle(): void
{
    while (true) {
        $this->fetchFeeds();

        sleep(60);
    }
}
```

Start the command in your app's provider, in `boot()`:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::artisan('feeds:watch', 'feeds', persistent: true);
```

With `persistent: true`, the app starts the command again one second after it exits. A loop keeps its memory from one round to the next, so let go of what a round no longer needs.

## Commands and programs

`Schedule::command()` runs the artisan command inside the run's PHP. An `exit()` or a fatal error in the command ends that run, so later entries of that minute do not run. A command that calls `chdir()`, `putenv()` or `setlocale()` changes them for your whole app.

`Schedule::exec()` starts a program. An app opened from the Dock or the Finder has a short `PATH`, so give the program its full path:

```php
Schedule::exec('/opt/homebrew/bin/rsync -a ~/Documents /Volumes/Backup')->daily();
```

If your app still has a schedule in `App\Console\Kernel::schedule()`, move it to `routes/console.php` or `withSchedule()` in `bootstrap/app.php`. Its `command()` entries fail inside the app.

## Pausing the schedule

`schedule:pause` and `schedule:resume` work when your app runs them, for example from a settings component:

```php
use Illuminate\Support\Facades\Artisan;

public function pauseSchedule(): void
{
    Artisan::call('schedule:pause');
}
```

A pause takes effect at the next minute. `schedule:interrupt` does nothing to the app's runs, and the schedule commands you run from your terminal leave the app alone.

## Responding

Laravel's `ScheduledTaskStarting`, `ScheduledTaskFinished`, `ScheduledTaskFailed` and `ScheduledTaskSkipped` fire in the run's PHP, so their listeners run there. To let your components know, fire an event that implements `BroadcastsGlobally` from the entry or a listener. See [Responding to Events](../the-basics/responding-to-events).

Facades work in a scheduled task as they do in a [job](jobs#facades-in-a-job). See [Where Your Code Runs](../the-basics/where-your-code-runs).

## Async tasks in a scheduled task

You may dispatch [async tasks](async-tasks) from a scheduled task, and call [`Concurrency::run()`](concurrency) there. Before the run ends, it waits for its tasks and runs their callbacks, and reports an exception a callback throws to your log.

## Testing

The schedule has no fake. Test the job or the command an entry runs, as Laravel documents.
