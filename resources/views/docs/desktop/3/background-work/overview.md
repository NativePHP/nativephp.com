---
title: Overview
order: 100
---

Your app's PHP draws every window. While a handler runs, no window draws a frame or takes a click, so a handler that takes two seconds freezes the whole app for two seconds. Slow work belongs somewhere else, and SuperNative Desktop gives you a few places to put it.

## Which one do I need?

| I want to… | Use |
|---|---|
| Run slow work for a screen and show the result when it is ready | [Async tasks](async-tasks) |
| Run a few pieces of work side by side and wait for all of them | [Async tasks](async-tasks) with `AsyncTask::all()`, or Laravel's [Concurrency](concurrency) |
| Run work that must not get lost, with retries, even after a quit | [Jobs](jobs) |
| Run work at set times, such as every hour or each morning | [Scheduling](scheduling) |
| Run another program, a long-lived PHP script or an artisan command | [Child processes](child-processes) |

## Async tasks

An async task runs a closure in a separate PHP inside your app and hands the result back to the screen that asked. It starts at once, and your screen stays responsive while it runs:

```php
use SuperNative\Core\AsyncTask;

AsyncTask::dispatch(static fn () => Report::forMonth($month)->toArray())
    ->finished(fn (array $report) => $this->report = $report);
```

A task runs once and does not survive a quit. Reach for it when a user is waiting for the answer. [Read more](async-tasks).

## Concurrency

Laravel's `Concurrency` facade works inside your app, running each closure as an async task. It is the shortest way to run a few things side by side and wait for all of them, which suits a job or a child process best. In a screen, every window waits with it. [Read more](concurrency).

## Jobs

Laravel's jobs run on workers inside your app. A job is kept in your app's database until a worker runs it, so it survives a quit, and Laravel's retries apply. Workers are opt-in: you turn them on in your config. [Read more](jobs).

## Scheduling

Laravel's scheduler runs inside your app while it is open. Write your schedule in `routes/console.php` as you always do. There is no cron entry to add. [Read more](scheduling).

## Child processes

A child process runs another program beside your app, such as a dev server, `rsync` or a PHP script from your app. The app reads its output line by line and hands it to you as events. [Read more](child-processes).

## What they have in common

Async tasks, jobs, scheduled tasks and PHP child processes each run your PHP outside the app's own PHP, with a Laravel of their own. They all share your app's database file and storage folder, so models, `Settings` and the cache work everywhere. They share nothing that lives inside PHP: no objects, no statics and no `$this` from your screen.

Facades behave a little differently outside the app's PHP. `Window::open()` is carried to the app and answered there, and `Window::current()` throws, as no window is handling an event. [Where Your Code Runs](../the-basics/where-your-code-runs) lists what each facade does in each place.

An event that implements `BroadcastsGlobally` is carried to the app from all of them, so a job, a task or a child process may tell your screens that something happened. See [Responding to Events](../the-basics/responding-to-events).
