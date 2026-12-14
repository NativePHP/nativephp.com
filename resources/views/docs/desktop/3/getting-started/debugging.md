---
title: Debugging
order: 8
---

Your app runs outside your terminal, so what it prints does not show up there. This page covers where to look instead: the error screen, the dump window, `dd()` and the logs.

## The error screen

When your component throws, its window shows the error screen in place of your component. Your other windows keep working, and Laravel's exception handler reports the exception as it would for a request.

With `APP_DEBUG` on, the error screen shows the exception, where it happened in your code and the stack trace. **Copy as Markdown** copies it, ready to paste into a coding agent or an issue.

<x-docs.gallery-window name="error-screen" alt="The error screen for an ErrorException in OrderSummary, Attempt to read property number on null, at app/NativeComponents/OrderSummary.php line 25, with the versions, the stack trace showing the lines around the call and two folded runs of vendor frames, and the screen's class, path and window" />

With `APP_DEBUG` off, the screen only says "Something went wrong", so your users never see the details of an exception.

**Try again** renders your component again. For an error in `mount()`, choose **Reload Screen** from the [Develop menu](#the-develop-menu), or press Command-R, so `mount()` runs again.

Keep `native:watch` running while you fix the error. Without it, your app runs a copy of your project and never sees your fix. With it, the window tries again as soon as you save. See [Hot reload](../getting-started/development#hot-reload).

## The Develop menu

A development build, which `native:run` makes, has a Develop menu at the end of its menu bar while `APP_DEBUG` is on. It opens the [dump window](#the-dump-window), [Agent Access](../getting-started/agent-access) and these docs. While a window shows the error screen, it also has **Reload Screen** (Command-R) and **Copy as Markdown** (Command-C).

## The dump window

In a development build with `APP_DEBUG` on, every `dump()` in your app shows in the dump window, newest first. Choose **Show Dumps** from the Develop menu to open it.

<x-docs.gallery-window name="dump-window" alt="The dump window, listing dumps from a job, a component, a schedule run and a PHP child, each with its file and line, where it came from and the time, and a dd() mark on the dumps that dd() made" />

Each dump says which file and line made it, and where it came from: a window and its component, a job, a scheduled run, an async task, a PHP child or a page in a web view.

Your app keeps its dumps in memory until it quits, up to 32 MB, and drops the oldest first. They are never written to disk. A `dump()` that runs before your first component boots, such as one in a service provider, goes to `/tmp/nphp-stderr.log` instead.

## Stopping with `dd()`

`dd()` sends its values to the dump window and stops your code.

In a component, the window shows the values in place of your component, much like the error screen, and **Continue** renders your component again. With `APP_DEBUG` off, it shows the plain "Something went wrong" screen, so a `dd()` you forgot never shows its data to your users.

In a job, a scheduled run or an async task, that work stops. An async task stopped this way ends in its `failed()` callback.

In a PHP child or a page in a web view, `dd()` works as it does in a terminal or a browser, and sends a copy of its values to the dump window.

## Where output goes

Jobs, scheduled runs, async tasks and PHP children each run in a separate PHP, so their output goes to different places:

| Where the code runs | `dump()` | `echo` and other output |
|---|---|---|
| A component | The dump window | `/tmp/nphp-stderr.log` |
| A [job](../background-work/jobs), a [scheduled run](../background-work/scheduling) or an [async task](../background-work/async-tasks) | The dump window | `/tmp/nphp-stderr.log` |
| A [PHP child](../background-work/child-processes) | The child's output, and the dump window | The child's output, as `MessageReceived` events |
| A [page in a web view](../edge-components/web-view#a-page-of-your-app) | The page, and the dump window | The page |

`Log` writes to `laravel.log` from all of them. A page in a web view shows its exceptions as Laravel does in a browser, and has no web inspector.

## Logs

| File | What it holds |
|---|---|
| `laravel.log` | Laravel's log, from every part of your app |
| `/tmp/nphp-stderr.log` | Your PHP's output and errors |
| `/tmp/nphp-swift.log` | What the app's native side does as it starts and reloads your PHP |

`laravel.log` is in the `logs` folder of your app's [data folder](../getting-started/project-structure#where-your-app-keeps-its-data). For the development build of `com.example.uptime`, you may follow it with:

```shell
tail -f ~/Library/Application\ Support/com.example.uptime.dev/logs/laravel.log
```

When your app does not open at all, look in the two files in `/tmp`.

## When the build fails

- `php artisan native:run mac -v` prints every line of the build.
- `php artisan native:debug` prints your setup: PHP, Xcode and the installed PHP builds. Include its output when you ask for help.

## See also

- [Development](../getting-started/development): running your app and hot reload.
- [Child Processes](../background-work/child-processes): a child's output, as events.
- [Web View](../edge-components/web-view): a page of your app in a web view.
