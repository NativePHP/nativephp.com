---
title: Sharing with Mobile
order: 500
---

SuperNative Desktop and NativePHP for Mobile are built on one shared layer, `supernative/core`. Screens, elements, `Route::native()`, `#[On]` and the events between them come from that layer, so one Laravel app may have both packages and show the same screens on a phone and on a desktop.

```shell
composer require nativephp/mobile supernative/desktop
```

Each platform keeps what only it has. The windows, the menu bar and the Dock belong to the desktop, and the top bar, the bottom navigation and the hardware back button to the phone.

## Commands

The `native:*` commands are shared, and each takes the platform you want:

```shell
php artisan native:install mac
php artisan native:install ios

php artisan native:run mac
php artisan native:run android
```

Your app runs one PHP version on every platform, the one in `nativephp.lock`. See [PHP](php).

## Routes

Declare the screens both platforms show in `routes/native.php`. Your app reads this file whichever packages are installed. Publish it once:

```shell
php artisan vendor:publish --tag=native-routes
```

```php
// routes/native.php
use App\NativeComponents\Inbox;
use App\NativeComponents\Message;
use Illuminate\Support\Facades\Route;

Route::native('/inbox', Inbox::class)->name('inbox');
Route::native('/messages/{message}', Message::class)->name('messages.show');
```

A screen declared with `Route::native()` in `routes/web.php` reaches both platforms too.

What only the desktop has goes in `routes/desktop.php`: windows, their settings and the menu bar. A `Route::window()` group may claim a shared screen by its path, without declaring it again:

```php
// routes/desktop.php
use Illuminate\Support\Facades\Route;

Route::window('message', ['/messages/{message}'])->width(640)->height(720);
```

`Route::nativeGroup()` is mobile's, since it gives screens a mobile layout. Keep it in `routes/web.php`.

## Screens

A screen that only a desktop shows extends `SuperNative\Core\Edge\NativeComponent`. A screen that a phone shows as well may extend mobile's `Native\Mobile\Edge\NativeComponent`, which builds on core's class and adds what a phone needs. The same screen opens in a desktop window.

A screen is a window's contents on a desktop and a page of the stack on a phone. `navigate()` moves to another screen on both. On a desktop, a path that another window claims opens in that window.

## Blade

Your Blade views and their elements are shared. To show part of a view on one kind of platform only, wrap it in `@desktop` or `@mobile`:

@verbatim
```blade
<native:column class="flex-1">
    @desktop
        <native:text class="text-sm text-gray-500">Press ⌘N for a new message</native:text>
    @enddesktop

    @mobile
        <native:text class="text-sm text-gray-500">Tap + for a new message</native:text>
    @endmobile
</native:column>
```
@endverbatim

`@macos`, `@ios` and `@android` narrow it to one platform, and each has an `@@else`. A class may carry a platform too, as `macos:`, `ios:` or `android:`:

@verbatim
```blade
<native:text class="text-base macos:text-sm">{{ $message->subject }}</native:text>
```
@endverbatim

A class for another platform is skipped, without a line in the log. Platform prefixes combine with `dark:`, as in `macos:dark:bg-zinc-900`.

## PHP

In PHP, `SuperNative\Core\Platform` tells you which platform the code runs on:

```php
use SuperNative\Core\Platform;
use SuperNative\Desktop\Facades\Window;

public function open(int $id): void
{
    if (Platform::isDesktop()) {
        Window::open('message', "/messages/{$id}");

        return;
    }

    $this->navigate("/messages/{$id}");
}
```

Wrap every call to a desktop facade, such as `Window`, `Dock` or `MenuBar`, in such a check when the code runs on a phone too. `Platform::isMobile()` and `Platform::is('macos')` work the same way.

## Events

An event that implements `BroadcastsGlobally` works on both platforms, and so does `#[On]`. What hears it differs:

| | On a phone | On a desktop |
|---|---|---|
| Which screens hear it | The screen on show | The screen of every open window |
| Fired in a job or an async task | Reaches the screen on show | Reaches the screen of every open window |

See [Broadcasting](broadcasting).

## Async tasks

Async tasks have a class on each platform. A phone runs `Native\Mobile\AsyncTask`, and a desktop runs `SuperNative\Core\AsyncTask`. Neither runs on the other platform, so code that runs on both picks the class by platform:

```php
use Native\Mobile\AsyncTask as MobileAsyncTask;
use SuperNative\Core\AsyncTask;
use SuperNative\Core\Platform;

$asyncTask = Platform::isDesktop() ? AsyncTask::class : MobileAsyncTask::class;

$asyncTask::dispatch(static fn () => Report::forMonth($month)->toArray())
    ->finished(fn (array $report) => $this->report = $report);
```

In a screen that extends mobile's class, `$this->async()` dispatches mobile's task, so code that a desktop runs names the class as above.

The calls are the same on both: a static closure as the work, `finished()`, `failed()`, `shared()` and `timeout()`. [Async Tasks](../background-work/async-tasks) has what differs.
