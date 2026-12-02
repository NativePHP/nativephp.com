---
title: How It Works
order: 1
---

## Your app is a native app

When you run `native:run`, your Laravel app is copied into a Mac app and built with Xcode. PHP is built into that app, so it needs no `php` on the user's machine, no web server and no open port. When the app starts, it boots your Laravel app inside itself, with your service providers, your config and your routes.

## Screens are drawn by the Mac

A window shows a screen: a component class with a Blade view. When a screen renders, its view becomes a tree of elements, such as columns, text, buttons and lists, and the Mac draws each one with its own controls. A click, a keystroke or a toggle calls a method of your screen, which changes its state, and the screen renders again.

Your screens never run in a browser. The [Web View](../edge-components/web-view) element is the exception you opt into, for a web page inside a screen.

## One PHP runs every window

All of your windows are run by one PHP, the app's own. It handles one thing at a time: a click in one window, a timer in another, an answer to a dialog. A screen's method that takes a second holds every window for that second.

So slow work belongs elsewhere. Your app has more PHP to give it to:

- An [async task](../background-work/async-tasks) runs a closure in the background and hands its result back to the screen that asked.
- A [job](../background-work/jobs) runs on a job worker inside your app.
- The [scheduler](../background-work/scheduling) runs your schedule inside your app.
- A [child process](../background-work/child-processes) is a program of its own, a PHP script or anything else.

Each of these runs apart from the app's PHP. They share your app's database and storage folder with it, and nothing that lives in memory. [Where Your Code Runs](../the-basics/where-your-code-runs) shows what each of them may call.

## Facades talk to the Mac

A facade such as `Notification`, `Dock` or `Clipboard` asks the app's native side to do the work, and the answer comes straight back. That works the same from a screen, a job, a task and a child process.

A few calls need the memory of the app's PHP, because that is where your windows and menus live. `Window::open()` mounts a screen, for one. Made from a job, a task or a child process, such a call is carried to the app's PHP, which runs it and sends the result back.

## Events reach every window

Your code responds to what the user does with callbacks, Laravel's listeners and the `#[On]` attribute on a screen. An event class that implements `BroadcastsGlobally` reaches the screen of every open window, wherever it was fired: in a screen, a job, a task or a child process. See [Responding to Events](../the-basics/responding-to-events).

## Your app's data

A running app keeps its data in its own folder, `~/Library/Application Support/<bundle id>`: Laravel's storage, its logs and an SQLite database. Each time a new version of your app starts for the first time, it runs your migrations. A development build runs them on every start. See [Databases](../data/databases).
