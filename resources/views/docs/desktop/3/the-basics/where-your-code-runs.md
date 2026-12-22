---
title: Where Your Code Runs
order: 3
---

## Introduction

Your components run in the app's PHP, which draws every window. Jobs, scheduled tasks, async tasks, child processes and the pages of your app in a web view each run in a separate PHP. They share your app's database and storage folder, and nothing that lives in memory. This page shows what you may call in each.

<x-docs.diagrams.where-code-runs />

## A component

A component's methods, its `mount()`, its `#[On]` handlers and its render all run in the app's PHP. So does `boot()` of your app's provider, and a Laravel listener for an event that a component or the app fired. The app's PHP handles one thing at a time, so work that takes a while holds every window. Give it to an [async task](../background-work/async-tasks) instead.

Inside a component's code, `Window::current()` is the window that component is in, so a window call without a key acts on it. Laravel's `defer()` runs at the end of the click, event or timer that called it.

## Jobs, scheduled tasks and async tasks

A [job](../background-work/jobs), a [scheduled task](../background-work/scheduling) and the work of an [async task](../background-work/async-tasks) each run inside your app with a separate PHP, so none of them holds up your windows.

A job and a scheduled task may dispatch async tasks, and an async task may not. See [Async Tasks](../background-work/async-tasks#from-jobs-scheduled-tasks-and-child-processes). The work of an async task is a `static` closure, or a class with a `handle()` method, as it cannot share `$this` with your component.

## Child processes

A [child process](../background-work/child-processes) is a separate process, started with `ChildProcess::start()` for any program, or with `ChildProcess::php()` and `ChildProcess::artisan()` for PHP. A PHP child runs the PHP inside your app, opens your app's database and may dispatch async tasks.

## A page in a web view

A [page of your app in a web view](../edge-components/web-view#a-page-of-your-app) is an ordinary Laravel route, built with Blade, Livewire, Inertia or your own JavaScript. Each web view runs its pages in a separate PHP inside your app, so a slow request does not hold up your windows. A page uses the facades as a job does, and cannot start async tasks, as its PHP is done once it has answered. Unlike a job, a page has a current window: `Window::current()` is the window the page is in, so a window call without a key acts on it. Its script may call your plugins' bridge functions and hears the same events as your components. See [Web View](../edge-components/web-view#using-nativephp-in-a-page).

## Calls that run in the app's PHP

Your windows, menus and menu bar items live in the memory of the app's PHP. So when a job, a task, a child process or a page calls `Window::open()`, a `MenuBar` method or a menu method, the call is carried to the app's PHP, which runs it and sends back the answer.

A closure you hand such a call crosses as a copy, so changing `$this` inside it never reaches the job, task, child or page.

A dialog asked for in a job, a task, a child process or a page belongs to no component. Its callbacks run in the app's PHP when the user answers, even after the job or the process has ended. See [Dialogs and Alerts](../desktop-features/dialogs-and-alerts).

## Events

An event that implements `BroadcastsGlobally` is sent to the app wherever you fire it. Laravel's listeners for it run in the app's PHP, and the component of every open window hears it, as does the script of every page in a web view. Any other event stays in the PHP that fired it, with the listeners there. See [Responding to Events](../the-basics/responding-to-events).

## What is not shared

Each PHP has its own container and its own static properties, so a singleton bound in the app's PHP is a different object in a job. What they share is on disk: the database, the cache when it uses the database or files, the storage folder and your settings.

A job worker runs one job after another in the same PHP, as Laravel's `queue:work` does, so a static property set by one job is still there in the next. A scheduled task boots afresh for every run.

## Outside your app

`php artisan` in your terminal runs on the PHP of your machine, outside your app. There, the desktop facades have no app to talk to, an event that implements `BroadcastsGlobally` reaches no window, and async tasks do not run. See [Development](../getting-started/development).

## Reference

| | A component | A job | A scheduled task | An async task | A child process | A page in a web view |
|---|---|---|---|---|---|---|
| Runs in | The app's PHP | A job worker, inside your app | A thread inside your app | A worker inside your app | A separate process | Its web view's PHP, inside your app |
| Holds up your windows while it runs | Yes | No | No | No | No | No |
| Models, the cache, files, HTTP, `Settings` | Yes | Yes | Yes | Yes | Yes | Yes |
| `Notification`, `Clipboard`, `Dock`, `System`, `AppShell`, `GlobalShortcut`, `ChildProcess` | Yes | Yes | Yes | Yes | Yes | Yes |
| `Window`, `MenuBar`, `AppShell::menu()` | Yes | Runs in the app's PHP | Runs in the app's PHP | Runs in the app's PHP | Runs in the app's PHP | Runs in the app's PHP |
| `Window::current()` | The component's window | Throws | Throws | Throws | Throws | The page's window |
| `Dialog` | The component's dialog | Shown by the app's PHP | Shown by the app's PHP | Shown by the app's PHP | Shown by the app's PHP | Shown by the app's PHP |
| `AsyncTask`, `Concurrency::run()` | Yes | Yes | Yes | Refused | Yes | Refused |
| An event that implements `BroadcastsGlobally` | Every window hears it | Sent to the app | Sent to the app | Sent to the app | Sent to the app | Sent to the app |
