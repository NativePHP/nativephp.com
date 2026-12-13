---
title: Debugging
order: 8
---

Your app runs outside your terminal, so what it prints does not show up there. This page covers what your app gives you to find out what it is doing: the error screen, the Develop menu, the dump window, `dd()` and the logs.

## The error screen

When your component throws in `mount()`, while it renders, in an action, or while it handles an event, a poll or the callback of a menu, a dialog or an async task, its window shows the error screen in place of your component. The other windows keep working.

The exception goes to Laravel's exception handler once, as it would for a request, so your log and any service that collects your errors see it. While the error screen shows, your component does not poll and runs none of its actions.

### With `APP_DEBUG` off

With `APP_DEBUG` off, the error screen says "Something went wrong" and "Please try again." It shows nothing of the exception: no message, no class and no file. The person reading it may be one of your users, and a message can hold things they should not see. A missing `APP_DEBUG` counts as off.

**Try again** renders your component again, with its state as it was. **Go back** is there when the window has a component below this one.

### With `APP_DEBUG` on

With `APP_DEBUG` on, the error screen shows what you need to fix the error:

- The exception's class, the component that threw it, and the message.
- Where it happened in your code, as a path and a line. When the exception was thrown in a package, a second line says where.
- The versions of SuperNative Desktop, Laravel and PHP.
- The stack trace. The first frame in your code shows the lines around it. Each run of frames from your `vendor` folder is folded into one row, such as "12 vendor frames", which you may open.
- Your component's class, the path it was opened at, and its window.

<x-docs.gallery-window name="error-screen" alt="The error screen for an ErrorException in OrderSummary, Attempt to read property number on null, at app/NativeComponents/OrderSummary.php line 25, with the versions, the stack trace showing the lines around the call and two folded runs of vendor frames, and the screen's class, path and window" />

Every path is relative to your project, so you may open `app/NativeComponents/OrderSummary.php:42` in your editor as it is. A frame in a compiled Blade view is named by its `.blade.php` file and line.

**Copy as Markdown**, in the top bar, copies the error to your clipboard, ready to paste into a coding agent or an issue. It follows the shape of the Markdown that Laravel's exception page copies, with a section on your component where Laravel's has the request.

### Starting a component over

**Try again** renders your component again, which is enough for an error in a render or an action. It does not run `mount()` again. For an error in `mount()`, choose **Reload Screen** from the [Develop menu](#the-develop-menu), or press Command-R. It starts the window's component over at the same path, so `mount()` runs again. The components below it in the window stay where they are.

Run `native:watch` while you fix the error. Without it, your app runs a copy of your project, so a fix you save does not reach it, and Reload Screen shows the same error again. The error screen's bottom bar reminds you of this while the Develop menu is there.

### With hot reload

While `native:watch` runs, saving a Blade view tries each error screen again, as **Try again** does, so a fix in a view shows as soon as you save it. If your component still throws, the error screen shows the new error. Saving any other PHP file reloads your app's PHP, and each window mounts its component again, which clears the error screen too. See [Hot reload](../getting-started/development#hot-reload).

## The Develop menu

In a development build with `APP_DEBUG` on, every menu bar of your app has a Develop menu. It is always the last menu, after Help:

| Item | Key | What it does |
|---|---|---|
| Show Dumps | | Opens the [dump window](#the-dump-window) |
| NativePHP Documentation | | Opens these docs in your browser |
| Reload Screen | Command-R | Starts the window's component over, so `mount()` runs again. Only while the window shows the error screen |
| Copy Error as Markdown | Option-Command-C | Copies the error, as **Copy as Markdown** does. Only while the window shows the error screen |

A development build is one that `native:run` makes. With `APP_DEBUG` off, your app has no Develop menu.

The Develop menu is added to the menu you set with `AppShell::menu()`, to the menu of each window that has one, and to the standard menus of an app that sets none. Your menus do not change, and the Dock menu and the menus of [menu bar items](../desktop-features/menu-bar-apps) stay as you set them. A click in the Develop menu never reaches your app: no callback runs, and no `MenuItemClicked` event fires.

When one of your menus already uses Command-R, your item keeps that key, and Reload Screen has none. The same goes for Option-Command-C.

## The dump window

In a development build with `APP_DEBUG` on, each `dump()` in your app shows in the dump window, with the newest at the top. Choose **Show Dumps** from the Develop menu to open it. The window never opens automatically, and Show Dumps has no key. While the window is closed, the menu item counts the dumps you have not seen yet, such as "Show Dumps (3)".

<x-docs.gallery-window name="dump-window" alt="The dump window, listing dumps from a job, a component, a schedule run and a PHP child, each with its file and line, where it came from and the time, and a dd() mark on the dumps that dd() made" />

### What a dump shows

Each dump starts with a header: the file and line that called `dump()` on the left, and where it came from and the time on the right:

```
app/NativeComponents/OrderSummary.php:42           main · OrderSummary  14:02:11
```

Where it came from is the window and your component's class. A `dump()` in a class your component calls, such as a service, still names your component. A dump from a Blade view is named by its `.blade.php` file. A dump that no component made reads "App", and the dumps of [background work](#where-output-goes) read "Job", "Schedule" or "Async task". A PHP child's dumps read "PHP child" and the child's alias, such as "PHP child · sync-orders", and those of a page in a web view read "Web view".

A `dump()` made right in the closure you hand to an async task shows no file and no line, as the task runs a copy of that closure's code and not one of your app's files. Its origin still says "Async task".

`dump($order, $total)` shows as two dumps, labelled 1 and 2, and `dump(total: $total)` keeps its name as its label.

Below the header, the value shows as a tree, colored by type:

- Strings, numbers, `true`, `false` and `null`, each in its own color.
- An array with its count, such as `array:3`, and an object with its class and its id, such as `App\Models\Order #12`.
- An object's properties, marked as Laravel's `dump()` marks them: `+` for public, `#` for protected and `-` for private.
- An enum as its case, such as `App\Enums\Status::Active`.

The top level of each dump is open, and the levels below it are closed, so a large object takes one line until you open it. An object that shows up again in the same dump says "(seen above)" in place of its properties.

Click a triangle to open a part, or use the arrow keys, and Option-click it to open everything inside it as well. The triangle beside a header folds the whole dump. A line that is too long for the window ends in an ellipsis, and you may hover over it to read the whole value.

To copy, select lines and press Command-C, and they are copied as text, indented as they show. You may also right-click a line for **Copy**, or a header for **Copy Location**, which copies its file and line.

A dump is cut short where it gets large, so a big object costs your app little: after 2,500 items, at 20 levels deep, and after 10,000 characters of a string. The window shows where it cut, such as "… 25 more".

### Searching and clearing

The bar along the top of the window holds:

- **Search**, which matches the keys, values and class names in each dump, and where it came from: its file, window and component, or "Job", "Schedule", "Async task", a PHP child's alias or "Web view".
- **All Origins**, a list of the places your dumps came from, to show only the dumps of one window and component, of your jobs, of one PHP child, and so on.
- **Keep on Top**, which keeps the dump window above your other windows while you use your app.
- **Clear**, which empties the window.

The bar at the bottom says how many dumps there are, how many match your search, and how much memory they take.

### What your app keeps

Your app keeps its dumps in memory for as long as it runs, up to 32 MB of them, whether the window is open or not. When more arrive, the oldest go first. The newest dump always stays, however large it is. A hot reload keeps your dumps, and the window stays open while your PHP reloads. Quitting your app clears them.

Dumps are never written to disk: not to a file, not to Laravel's log, and not to your app's output.

The window lists the newest 200 dumps, and loads older ones as you scroll to the end of the list.

### Where dumps come from

The dump window shows each `dump()` in your app's PHP once your first component has booted: in `mount()`, while a component renders, in a Blade view, an action, a poll or an event, and in the callbacks of menus, dialogs, notifications and async tasks. It also shows the dumps of jobs, scheduled runs and the work of async tasks.

These places keep their dumps where they were, and send a copy to the dump window as well:

- A `dump()` in a PHP child still goes to the child's output, which your app hears as `MessageReceived` events, so what your app hears does not change. See [Child Processes](../background-work/child-processes#responding). The copy needs Laravel booted in the child, as `ChildProcess::artisan()` boots it, so a `php()` script that never boots Laravel sends none.
- A `dump()` in a [page of your app in a web view](../edge-components/web-view#a-page-of-your-app) still shows in that page.

A `dump()` that runs before your first component boots, such as one in a service provider, goes to `/tmp/nphp-stderr.log` (see [Logs](#logs)).

With `APP_DEBUG` off, a `dump()` that would show in the dump window is dropped, and so is the copy of a PHP child or a page. It is written nowhere.

## Stopping with `dd()`

`dd()` goes where `dump()` goes, and then stops your code. Its values show in the dump window marked "dd()" beside the file and line, so you can see where your code stopped.

### In a component

`dd()` in a component stops your code and shows its dump in that component's window, in the shape of the error screen, with blue where the error screen has red. The dump window gets a copy of each value too. The `dd()` screen shows:

- "dd() in OrderSummary", and what it dumped: the type of its value, such as `array:3` or `App\Models\Order`, or how many values it was given, such as "3 values".
- Where `dd()` was called, as a path and a line in your project, and the versions of SuperNative Desktop, Laravel and PHP.
- **Called from**: the lines around the call, with the call's line marked, and the function it was called in.
- **Dump**: each value as a tree, with every level open. With more than one value, each is named by its place, or by its name for `dd(total: $total)`.

A large dump is cut short, as in the dump window. **Continue** renders your component again, **Go back** is there as on the error screen, and **Copy as Markdown** copies the dump.

With `APP_DEBUG` off, `dd()` shows the plain "Something went wrong" screen, with nothing of the dump and nothing to copy. So a `dd()` you forgot never shows its data to your users.

### In background work

In a job, a scheduled run or the work of an async task, the dump window is the only place `dd()` sends its values, and then that work stops. Nothing is written to `/tmp/nphp-stderr.log` or to Laravel's log. The `dd()` screen is only for a `dd()` in a component's code, so an async task you start from a component does not show it: the task does not run in the component.

An async task that `dd()` stopped ends in its `failed()` callback, with this message:

```
dd() stopped the async task. Its value is in the dump window: choose Show Dumps in the Develop menu.
```

With `APP_DEBUG` off, its values are dropped and the message is "dd() stopped the async task." alone.

A job that `dd()` stopped did not finish, so Laravel takes it up again once the connection's `retry_after` has passed, 90 seconds by default. With Laravel's default of one try, it then lands in `failed_jobs` without running again. With a higher `$tries`, it runs again from the start, and you see its dump once more on each try.

### In a PHP child or a web view

In a PHP child, `dd()` still writes its values to the child's output, and the child exits. In a page in a web view, `dd()` ends the request. Both send a copy of the values to the dump window, and neither shows the `dd()` screen.

## Where output goes

Jobs, scheduled runs, async tasks and PHP children each run in a separate PHP, and a page in a web view answers like a request in a browser. So what they print goes to different places:

| Where the code runs | `dump()` | `echo` and other output |
|---|---|---|
| A component | The dump window | `/tmp/nphp-stderr.log` |
| A [job](../background-work/jobs) | The dump window, as "Job" | `/tmp/nphp-stderr.log` |
| A [scheduled run](../background-work/scheduling) | The dump window, as "Schedule" | A closure's goes to `/tmp/nphp-stderr.log`. A `command()` entry writes to the file you name with `sendOutputTo()` or `appendOutputTo()`, and without one its output is dropped |
| The work of an [async task](../background-work/async-tasks) | The dump window, as "Async task" | `/tmp/nphp-stderr.log`. It is never part of the task's result |
| A [PHP child](../background-work/child-processes) | The child's output, and a copy in the dump window, as "PHP child" and its alias | The child's output, as `MessageReceived` events, and `ErrorReceived` for what it writes to stderr |
| A [page in a web view](../edge-components/web-view#a-page-of-your-app) | The page, and a copy in the dump window, as "Web view" | The page |

Laravel's `Log` works in each of them. See [Logs](#logs) for where it writes.

## Logs

Look in these files for what your app writes while it runs.

### `laravel.log`

Laravel's log, as `Log::info()` writes it, sits in the `logs` folder of your app's [data folder](../getting-started/project-structure#where-your-app-keeps-its-data). That folder is named after the build's app id, so on macOS, for the development build of `com.example.uptime`, you may follow the log with:

```shell
tail -f ~/Library/Application\ Support/com.example.uptime.dev/logs/laravel.log
```

Your components, pages in web views, jobs, scheduled runs, async tasks and the commands you start with `ChildProcess::artisan()` all write to this one log.

### `/tmp/nphp-stderr.log`

This file holds what your app's PHP writes to its output, PHP's errors, and what the app's native side reports.

### `/tmp/nphp-swift.log`

The app's native side writes here as it starts your app's PHP, prepares its database, and reloads your PHP after a change. When your app does not open at all, look in this file and in `/tmp/nphp-stderr.log`.

## Pages in a web view

A [page of your app in a web view](../edge-components/web-view#a-page-of-your-app) is answered by Laravel's HTTP kernel, as a request from a browser is. A `dump()` in it shows in the page, with a copy in the [dump window](#the-dump-window), and an exception shows as Laravel shows it in a browser, so with `APP_DEBUG` on you see Laravel's exception page. A page has no web inspector or console.

## Your setup

When the build itself fails, or your app does not open, these commands show what is going on:

- `php artisan native:run mac -v` prints every line of the build as it happens.
- `php artisan native:debug` prints what your setup looks like: PHP, the platform's tools such as Xcode, and the installed PHP builds. Add `--json` to print it as JSON. Include its output when you ask for help.

## See also

- [Development](../getting-started/development): running your app and hot reload.
- [Child Processes](../background-work/child-processes): a child's output, as events.
- [Web View](../edge-components/web-view): a page of your app in a web view.
