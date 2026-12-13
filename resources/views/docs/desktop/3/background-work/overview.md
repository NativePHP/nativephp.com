---
title: Overview
order: 100
---

Your app's PHP draws every window. While a handler runs, no window draws a frame or takes a click, so a handler that takes two seconds freezes the whole app for two seconds. Slow work belongs in one of the places below.

<x-docs.diagrams.background-work />

## Which one do I need?

| I want to… | Use |
|---|---|
| Run slow work for a component and show the result when it is ready | [Async tasks](async-tasks) |
| Run a few pieces of work side by side and wait for all of them | [Async tasks](async-tasks) with `AsyncTask::all()`, or Laravel's [Concurrency](concurrency) |
| Run work that must not get lost, with retries, even after a quit | [Jobs](jobs) |
| Run work at set times, such as every hour or each morning | [Scheduling](scheduling) |
| Run another program, a long-lived PHP script or an artisan command | [Child processes](child-processes) |

## Async tasks

An async task runs a closure in a separate PHP inside your app and hands the result back to the component that asked. It starts at once, and your component stays responsive while it runs:

```php
use SuperNative\Core\AsyncTask;

AsyncTask::dispatch(static fn () => Report::forMonth($month)->toArray())
    ->finished(fn (array $report) => $this->report = $report);
```

A task runs once and does not survive a quit. Reach for it when a user is waiting for the answer. [Read more](async-tasks).

## Concurrency

Laravel's `Concurrency` facade works inside your app, running each closure as an async task. It is the shortest way to run a few things side by side and wait for all of them, which suits a job or a child process best. In a component, every window waits with it. [Read more](concurrency).

## Jobs

Laravel's jobs run on workers inside your app. A job is kept in your app's database until a worker runs it, so it survives a quit, and Laravel's retries apply. Workers are opt-in: you turn them on in your config. [Read more](jobs).

## Scheduling

Laravel's scheduler runs inside your app while it is open. Write your schedule in `routes/console.php` as you always do. There is no cron entry to add. [Read more](scheduling).

## Child processes

A child process runs another program beside your app, such as a dev server, `rsync` or a PHP script from your app. The app reads its output line by line and hands it to you as events. [Read more](child-processes).

## What they have in common

Async tasks, jobs, scheduled tasks and PHP child processes each run your PHP outside the app's PHP, and each boots Laravel separately. They share your app's database and storage folder, and nothing that lives in memory. [Where Your Code Runs](../the-basics/where-your-code-runs) shows what each of them may call, and [Responding to Events](../the-basics/responding-to-events#from-a-job-a-task-or-a-child-process) how each tells your components that something happened.
