---
title: Where Your Code Runs
order: 3
---

## Introduction

Your app runs PHP in more than one place. Your screens run in the app's PHP, which draws every window. Jobs, scheduled tasks, async tasks and child processes each run in a PHP of their own. They share your app's database and storage folder, and nothing that lives in memory. This page shows what you may call in each.

## What each may call

| | A screen | A job | A scheduled task | An async task | A child process |
|---|---|---|---|---|---|
| Runs in | The app's PHP | A job worker, inside your app | A thread inside your app | A worker inside your app | A process of its own |
| Holds up your windows while it runs | Yes | No | No | No | No |
| Models, the cache, files, HTTP, `Settings` | Yes | Yes | Yes | Yes | Yes |
| `Notification`, `Clipboard`, `Dock`, `System`, `AppShell`, `GlobalShortcut`, `ChildProcess` | Yes | Yes | Yes | Yes | Yes |
| `Window`, `MenuBar`, `AppShell::menu()` | Yes | Runs in the app's PHP | Runs in the app's PHP | Runs in the app's PHP | Runs in the app's PHP |
| `Window::current()` | The screen's window | Throws | Throws | Throws | Throws |
| `Dialog` | The screen's dialog | Shown by the app's PHP | Shown by the app's PHP | Shown by the app's PHP | Shown by the app's PHP |
| `AsyncTask`, `Concurrency::run()` | Yes | Yes | Yes | Refused | Yes |
| An event that implements `BroadcastsGlobally` | Every window hears it | Sent to the app | Sent to the app | Sent to the app | Sent to the app |

## A screen

A screen's methods, its `mount()`, its `#[On]` handlers and its render all run in the app's PHP, the one that draws every window. So does `boot()` of your app's provider, and a Laravel listener for an event that a screen or the app fired. The app's PHP handles one thing at a time, so work that takes a while holds every window. Give it to an [async task](../background-work/async-tasks) instead.

Inside a screen's code, `Window::current()` is the window that screen is in, so a window call without a key acts on it.

Laravel's `defer()` runs at the end of the click, event or timer that called it, as no response ever ends in your app.

## Jobs, scheduled tasks and async tasks

A [job](../background-work/jobs) runs on a job worker, a [scheduled task](../background-work/scheduling) on a thread of the scheduler, and the work of an [async task](../background-work/async-tasks) on a task worker. Each runs inside your app, with a PHP of its own, so none of them holds up your windows.

A job and a scheduled task may dispatch async tasks of their own. Dispatching never blocks, and the job or the run waits for its tasks as it ends, so their callbacks still run. An async task may not start tasks of its own: its `failed()` callback runs at once.

The work of an async task is a `static` closure, or a class with a `handle()` method, as it runs in another PHP and cannot share `$this` with your screen.

## Child processes

A [child process](../background-work/child-processes) is a process of its own, started with `ChildProcess::start()` for any program, or with `ChildProcess::php()` and `ChildProcess::artisan()` for PHP. A PHP child runs the PHP inside your app and opens your app's database. It may dispatch async tasks, and it waits for them before it exits.

## Calls that run in the app's PHP

Your windows, your menus and your menu bar items live in the memory of the app's PHP. So when a job, a task or a child process calls `Window::open()`, a `MenuBar` method or a menu method, the call is carried to the app's PHP, which runs it and sends back the answer. Your code waits for that answer, as for any call.

A closure you hand such a call crosses as a copy. Changing `$this` inside it changes the copy, and the job, task or child never sees the change.

A dialog asked for in a job, a task or a child process is shown by the app's PHP. It belongs to no screen, and its callbacks run in the app's PHP when the user answers, also after the job or the process has ended. See [Dialogs and Alerts](../desktop-features/dialogs-and-alerts).

## Events

An event that implements `BroadcastsGlobally` is sent to the app wherever you fire it. Laravel's listeners for it run in the app's PHP, and the screen of every open window hears it. Any other event stays in the PHP that fired it, with the listeners there. See [Responding to Events](../the-basics/responding-to-events).

## What is not shared

Each PHP has its own classes, its own container and its own static properties. A singleton bound in the app's PHP is a different object in a job. What they do share is on disk: the database, the cache when it uses the database or files, the storage folder and your settings.

A job worker runs one job after another in the same PHP, as Laravel's `queue:work` does. A static property set by one job is still there in the next. A scheduled task boots afresh for every run.

## Outside your app

`php artisan` in your terminal runs on the PHP of your machine, outside your app. There, the desktop facades have no app to talk to, an event that implements `BroadcastsGlobally` reaches no window, and async tasks do not run. See [Development](../getting-started/development).
