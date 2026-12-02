---
title: Your First App
order: 3
---

## Introduction

In this guide you will build Uptime, a small app that checks whether a website is up. It has a window with a screen, a field and a button, does its checking in the background, shows a notification when the site is down, keeps its status in the menu bar and remembers the address you typed.

If you have not installed SuperNative Desktop yet, follow the [Installation](../getting-started/installation) guide first.

## A window and its screen

A screen is a class that extends `NativeComponent`, with a Blade view. Make one with Artisan:

```shell
php artisan native:make Uptime
```

The command writes `app/NativeComponents/Uptime.php` and `resources/views/native/uptime.blade.php`. Put this in the class:

```php
namespace App\NativeComponents;

use Illuminate\View\View;
use SuperNative\Core\Edge\NativeComponent;

class Uptime extends NativeComponent
{
    public string $url = 'https://laravel.com';

    public string $status = 'Not checked yet';

    public function render(): View
    {
        return view('native.uptime');
    }
}
```

And this in its view:

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:text class="text-xl font-semibold">Uptime</native:text>
    <native:text>{{ $status }}</native:text>
</native:column>
```
@endverbatim

Next, replace the contents of `routes/desktop.php`, so the main window shows your screen at `/`:

```php
use App\NativeComponents\Uptime;
use Illuminate\Support\Facades\Route;

Route::window('main', function () {
    Route::native('/', Uptime::class);
})->title('Uptime')->width(480)->height(320);
```

The installer's provider opened the welcome screen by name. Open the main window instead, in `app/Providers/NativeAppServiceProvider.php`:

```php
namespace App\Providers;

use SuperNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        Window::open();
    }
}
```

<aside>

#### A provider of its own

`NativeAppServiceProvider` is not a Laravel service provider, and Laravel never registers it. Its `boot()` runs once, when your app starts and its native side is up.

Desktop facades do not belong in a regular service provider, such as `AppServiceProvider`. Laravel boots those in every artisan command and in every PHP your app starts, such as an async task, a job or a child process. Outside your app, a desktop facade call throws `Error: Call to undefined function nativephp_call()`.

</aside>

You may delete `app/NativeComponents/Welcome.php` and `resources/views/native/welcome.blade.php`. Then run your app with hot reload, so the changes you make from here show while it runs:

```shell
php artisan native:run mac --watch
```

Read more: [Screens](../screens/screens), [Declaring Windows](../windows/declaring-windows).

## An element and an action

Elements are the controls of the Mac, written as Blade tags. Add a field and a button to the view:

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:text class="text-xl font-semibold">Uptime</native:text>

    <native:input native:model="url" label="Website" />
    <native:button @press="check">Check now</native:button>

    <native:text>{{ $status }}</native:text>
</native:column>
```
@endverbatim

`native:model` keeps the field and the `$url` property in sync, and `@press` calls a public method of your screen. Add that method:

```php
public function check(): void
{
    $this->status = "Checking {$this->url}";
}
```

When the method returns, the screen renders again with the new status.

Read more: [Actions](../screens/actions), [Data Binding](../screens/data-binding), [Text Inputs](../edge-components/text-inputs).

## An async task

A request to a website can take seconds, and while your screen's code runs, every window of your app waits for it. An async task runs the work in the background and hands the result back to your screen:

```php
use Illuminate\Support\Facades\Http;
use SuperNative\Core\AsyncTask;
use Throwable;

public bool $checking = false;

public function check(): void
{
    $this->checking = true;
    $url = $this->url;

    AsyncTask::dispatch(static fn () => Http::timeout(10)->get($url)->status())
        ->finished(fn (int $code) => $this->checked($code < 400, "It answered {$code}."))
        ->failed(fn (Throwable $e) => $this->checked(false, $e->getMessage()));
}

protected function checked(bool $up, string $detail): void
{
    $this->checking = false;
    $this->status = $up ? 'Up' : 'Down';
}
```

The work runs in a PHP of its own, so it is a `static` closure that captures the values it needs, such as `$url`. The `finished` and `failed` callbacks run in your screen. Give the button a spinner while the check runs:

@verbatim
```blade
<native:button @press="check" :loading="$checking">Check now</native:button>
```
@endverbatim

Read more: [Async Tasks](../background-work/async-tasks).

## A notification

Tell the user when the site is down, in `checked()`:

```php
use SuperNative\Desktop\Facades\Notification;

if (! $up) {
    Notification::title("{$this->url} is down")->message($detail);
}
```

The notification shows when the statement ends. The first time, macOS asks the user to allow notifications from your app.

Read more: [Notifications](../desktop-features/notifications).

## A menu bar item

A menu bar item keeps the status in view when the window is closed. Create it in `app/Providers/NativeAppServiceProvider.php`, and let a click bring the window back:

```php
namespace App\Providers;

use SuperNative\Desktop\Facades\MenuBar;
use SuperNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        Window::open();

        MenuBar::create('uptime')
            ->label('Uptime')
            ->clicked(fn () => Window::open());
    }
}
```

Then update its label from `checked()`:

```php
MenuBar::label($this->status, 'uptime');
```

`boot()` runs once, when your app starts, and a hot reload does not run it again. Run `php artisan native:run mac --watch` again to see the item.

Read more: [Menu Bar Apps](../desktop-features/menu-bar-apps), [App Lifecycle](../the-basics/app-lifecycle).

## A setting

Finally, remember the address between launches. Read it when the screen mounts, and save it when the user checks:

```php
use SuperNative\Desktop\Facades\Settings;

public function mount(): void
{
    $this->url = Settings::get('uptime.url', 'https://laravel.com');
}

public function check(): void
{
    Settings::set('uptime.url', $this->url);

    // ...
}
```

Settings live in your app's own database, so they are still there after a restart.

Read more: [Settings](../data/settings).

## The finished screen

```php
namespace App\NativeComponents;

use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use SuperNative\Core\AsyncTask;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Desktop\Facades\MenuBar;
use SuperNative\Desktop\Facades\Notification;
use SuperNative\Desktop\Facades\Settings;
use Throwable;

class Uptime extends NativeComponent
{
    public string $url = '';

    public string $status = 'Not checked yet';

    public bool $checking = false;

    public function mount(): void
    {
        $this->url = Settings::get('uptime.url', 'https://laravel.com');
    }

    public function check(): void
    {
        Settings::set('uptime.url', $this->url);

        $this->checking = true;
        $url = $this->url;

        AsyncTask::dispatch(static fn () => Http::timeout(10)->get($url)->status())
            ->finished(fn (int $code) => $this->checked($code < 400, "It answered {$code}."))
            ->failed(fn (Throwable $e) => $this->checked(false, $e->getMessage()));
    }

    protected function checked(bool $up, string $detail): void
    {
        $this->checking = false;
        $this->status = $up ? 'Up' : 'Down';

        MenuBar::label($this->status, 'uptime');

        if (! $up) {
            Notification::title("{$this->url} is down")->message($detail);
        }
    }

    public function render(): View
    {
        return view('native.uptime');
    }
}
```

## Next steps

From here, you may give your app [a menu](../desktop-features/menus), check the site on a [schedule](../background-work/scheduling), open [more windows](../windows/opening-windows), [test it](../testing/introduction), or read how your app [works under the hood](../the-basics/how-it-works).
