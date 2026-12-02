---
title: App Lifecycle
order: 2
---

## Starting up

When the user opens your app, these steps run in order:

1. The app prepares its storage folder and its database. The first time a version of your app starts, it runs your migrations. A development build runs them on every start.
2. PHP boots your Laravel app, with your service providers, as it would for a request.
3. `boot()` of your `NativeAppServiceProvider` runs, once. It opens the windows your app starts with.
4. `ApplicationBooted` fires, once the starting windows are open.

Your job workers start once the first window shows, or a few seconds later in an app that opens none. Your scheduled tasks run when they are due.

## The provider

`php artisan native:install mac` writes `app/Providers/NativeAppServiceProvider.php`. Its `boot()` method is where your app starts. Nothing opens a window for you, so `boot()` opens the first one:

```php
namespace App\Providers;

use SuperNative\Desktop\Facades\System;
use SuperNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        app()->setLocale(System::language());

        Window::open();
    }
}
```

`Window::open()` with no arguments opens the main window on the screen that the `default_window` option names, `/` by default. Anything a screen can do, `boot()` can do too: open several windows, set your app's menu, create a menu bar item or start a child process.

The package builds the provider through the container, so its constructor may ask for anything your app binds. If you would like it to live elsewhere, point the `provider` option of your [configuration](../getting-started/configuration) at another class.

<aside>

#### Desktop facades go here, not in `AppServiceProvider`

Desktop facades do not belong in a regular service provider, such as `AppServiceProvider`. Laravel boots those in every artisan command and in every PHP your app starts, such as an async task, a job or a child process. Outside your app, a desktop facade call throws `Error: Call to undefined function nativephp_call()`.

`NativeAppServiceProvider` is not a Laravel service provider, and Laravel never registers it. Its `boot()` runs once, when your app starts and its native side is up. This provider is likely to make way for a different API before the stable release.

</aside>

`ApplicationBooted` fires right after `boot()`, so a listener for it runs once per start as well:

```php
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use SuperNative\Desktop\AppShell\Events\ApplicationBooted;

Event::listen(ApplicationBooted::class, function () {
    Log::info('Uptime started');
});
```

## Starting without a window

An app that lives in the menu bar opens no window. It creates its menu bar item in the `boot()` method of `app/Providers/NativeAppServiceProvider.php`:

```php
namespace App\Providers;

use App\Menus\StatusMenu;
use SuperNative\Desktop\Facades\MenuBar;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        MenuBar::create('status')->icon('bolt')->menu(StatusMenu::class);
    }
}
```

Set the `dock` option to `never` as well, so your app has no Dock icon. It has no menu of its own in the menu bar then either, so give `StatusMenu` a Quit item. See [Menu Bar Apps](../desktop-features/menu-bar-apps).

## Closing windows

Closing the main window does not quit your app, as macOS apps go. The app keeps running with no window open, and your job workers, schedule and child processes keep running with it.

A click on the Dock icon while no window is visible opens the main window again, on the `default_window` screen. With a window visible, the click only brings your app to the front. `Window::open()` brings the main window back as well. See [Opening Windows](../windows/opening-windows).

## Opening files and links

When the user opens a file your app handles, or a link with your app's URL scheme, your app gets an `OpenFile` or an `OpenedFromURL` event, whether it was running or not. You set the file types and the scheme in your [configuration](../getting-started/configuration). See [Files and Links](../desktop-features/files-and-links).

## Quitting

Your app quits when the user presses Command-Q or picks Quit from its menu, and when your code calls `AppShell::quit()`. `AppShell::relaunch()` quits and opens your app again.

A quit stops your child processes, and cuts short the jobs and async tasks that are still running. A job that a quit cuts short runs again on a later start, when its tries allow it, so work that has to finish belongs in a job.

When the Mac shuts down or the user logs out, the `Shutdown` event fires first. See [System](../desktop-features/system).

## During development

A hot reload replaces your app's PHP and keeps your windows open. Menus and menu bar items come back on their own, but `boot()` does not run again and `ApplicationBooted` does not fire, so run `native:run` again when you change `boot()`. See [Development](../getting-started/development).
