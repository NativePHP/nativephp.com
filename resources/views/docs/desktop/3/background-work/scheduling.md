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

The app runs it by itself. There is no cron entry to add, no `schedule:work` to start and no config key to set.

## How it runs

Each minute in which an entry is due, the app starts a fresh PHP, boots your Laravel, runs `schedule:run` once and lets that PHP go. An app whose schedule is empty never starts one.

<x-docs.diagrams.scheduling />

Nothing carries over from one run to the next, as with cron: no statics, no singletons. A run shares your app's database and storage folder, so models, `Settings` and the cache work as usual.

## When the app is closed

A minute that passes while your app is closed, or while the computer sleeps, gets no run. There is no catch-up, as with Laravel on a server.

So a `daily()` entry, which runs at midnight, may never run on a laptop that sleeps every night. Pick a time when your app is likely to be open, or run the entry more often and let it check whether its work is due:

```php
use App\Jobs\BackUpNotes;
use SuperNative\Desktop\Facades\Settings;

Schedule::job(new BackUpNotes)->hourly()->when(
    fn () => Settings::get('backups.last', 0) < now()->subDay()->timestamp
);
```

When the computer wakes, the app starts a run at the next minute, which works out what is due from there.

## Entries that depend on a setting

The app reads your schedule once, as it boots. An entry inside an `if` in `routes/console.php` is only there when that boot ran the `if`. So register every entry, always, and let Laravel's filters decide when each one runs. They run when the entry is due:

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

The schedule runs in the user's time zone, so `dailyAt('09:00')` runs at nine where the user is, and follows the computer to another time zone. If you would like another one, set `app.schedule_timezone` in your config. Your `app.timezone`, and the dates your app stores, are left alone.

## Long-running entries

Runs stack, as they do with cron. An entry that takes longer than its interval runs more than once at a time, unless you add `withoutOverlapping()`:

```php
Schedule::command('reports:build')->hourly()->withoutOverlapping();
```

The app keeps the overlap lock in memory, so a quit or a crash never leaves one behind, and any cache store works. When an entry without `withoutOverlapping()` starts while it is still running, your log gets a warning, once per launch.

Nothing stops a run that never ends. For long work, you may let the entry dispatch a job instead. `Schedule::job()` with a job that implements `ShouldQueue` hands the work to a [worker](jobs), and the run is over in milliseconds.

`runInBackground()` works for `command()` and `exec()` entries, and gives the entry a PHP of its own.

### Work that runs all the time

An entry such as `everyMinute()->withoutOverlapping()`, whose work is often still going when the next minute comes, is work that wants to run all the time. Each minute starts a new thread and boots your Laravel, only to find the lock taken. A [child process](child-processes) that loops suits such work better. It boots once, and runs for as long as your app is open:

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

With `persistent: true`, the app starts the command again one second after it exits, so a crash costs one round. A loop keeps its PHP and its memory from one round to the next, so let go of what a round no longer needs.

## Commands and programs

`Schedule::command()` runs the artisan command inside the run's own PHP. An `exit()` or a fatal error in the command ends that run, so later entries of that minute do not run. A command that calls `chdir()`, `putenv()` or `setlocale()` changes them for your whole app.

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

A pause takes effect at the next minute. `schedule:interrupt` does nothing to the app's runs. Run from your terminal, `schedule:pause`, `schedule:run` and `schedule:work` act on your project's database and cache, and leave the app alone.

## Responding

Laravel's `ScheduledTaskStarting`, `ScheduledTaskFinished`, `ScheduledTaskFailed` and `ScheduledTaskSkipped` fire in the run's PHP, so their listeners run there. To let your components know, fire an event that implements `BroadcastsGlobally` from the entry or a listener. Every open window's component hears it with `#[On]`. See [Responding to Events](../the-basics/responding-to-events).

Facades work in a scheduled task as they do in a [job](jobs#facades-in-a-job). See [Where Your Code Runs](../the-basics/where-your-code-runs).

## Async tasks in a scheduled task

You may dispatch [async tasks](async-tasks) from a scheduled task, and call [`Concurrency::run()`](concurrency) there. Before the run ends, it waits for the tasks that are still running and runs their callbacks. An exception a callback throws then is reported to your log.

## Testing

The schedule has no fake of its own. Test the job or the command an entry runs, as Laravel documents.
