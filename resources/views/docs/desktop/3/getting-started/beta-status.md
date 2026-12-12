---
title: Beta Status
order: 8
---

## Where things stand

SuperNative Desktop is in beta. It runs on macOS, on Macs with Apple silicon, and it is under active development. You may build real apps with it, but class names, method names and behavior may still change before the stable release, and so may the package name, which is `supernative/desktop` for now.

The package is not released yet. Until it is, these docs are a preview, and the [installation](../getting-started/installation) steps won't work.

<aside>

#### Sponsor the project

Sponsors help us reach the stable release, and Windows and Linux, sooner. If SuperNative Desktop is useful to you, please [sponsor the project](/sponsor).

</aside>

## What works

- **Components.** Components with state and actions, Blade views, the Tailwind classes the Mac draws, routing, navigation and transitions, validation, polling and nested components.
- **Elements.** Layout, text and images, buttons, text inputs, choices, sliders and dates, lists, sheets and popovers, disclosure and paging, web views, shapes and canvas.
- **Windows.** Several windows at once, each declared with its components, its size and its title bar, and window events.
- **The desktop.** Menus, menu bar apps, the Dock and its progress bar, dialogs and alerts, notifications, the clipboard, global shortcuts, displays, system information and power events, deep links and the files your app opens.
- **Background work.** Async tasks, Laravel's `Concurrency`, jobs, the scheduler and child processes.
- **Data.** Your app's own SQLite database, settings, encrypted settings and the user's folders as disks.
- **Events.** One way to respond to a click or an answer, and events that reach every window from any part of your app.
- **Testing.** A fake for most facades, and for async tasks.

## What is coming

- **Windows and Linux.** The facades and components are written for every desktop platform.
- **Intel Macs.** The PHP inside your app is built for Apple silicon only.
- **Distribution.** Building your app for your users, with signing, notarizing and updates. Until then, `native:run` makes development builds. See [Publishing](../publishing/publishing).
- **Plugins shared with mobile.** First-party plugins that work in a phone app and a desktop app from one package, with one API on both. [Plugins](../digging-deeper/plugins) describes how plugins work now.
- **Testing components.** A way to test a component from your test suite in an app that runs on the desktop only.

## Reporting a problem

If something does not work as these pages describe, or you miss a feature, please tell us on [Discord](/discord). Include what you ran, what you expected, and what `php artisan native:debug` prints.
