---
title: Your First App
order: 3
---

## Introduction

In this guide you will build Uptime, a small app that checks whether a website is up. It has a window with a component, a field and a button, does its checking in the background, shows a notification when the site is down, keeps its status in the menu bar and remembers the address you typed.

If you have not installed SuperNative Desktop yet, follow the [Installation](../getting-started/installation) guide first.

## A window and its component

A component is a class that extends `NativeComponent`, with a Blade view. Make one with Artisan:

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

Next, replace the contents of `routes/desktop.php`, so the main window shows your component at `/`:

```php
use App\NativeComponents\Uptime;
use Illuminate\Support\Facades\Route;

Route::window('main', function () {
    Route::native('/', Uptime::class);
})->title('Uptime')->width(480)->height(320);
```

The installer's provider opened the welcome component by name. Open the main window instead, in `app/Providers/NativeAppServiceProvider.php`:

```php
namespace App\Providers;

use SuperNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        Window::open()->route('welcome'); // [tl! remove]
        Window::open(); // [tl! highlight]
    }
}
```

<aside>

#### Desktop facades go here, not in `AppServiceProvider`

Desktop facades do not belong in a regular service provider, such as `AppServiceProvider`. Laravel boots those in every artisan command and in every PHP your app starts, such as an async task, a job or a child process. Outside your app, a desktop facade call throws `Error: Call to undefined function nativephp_call()`.

`NativeAppServiceProvider` is not a Laravel service provider, and Laravel never registers it. Its `boot()` runs once, when your app starts and its native side is up. This provider is likely to make way for a different API before the stable release.

</aside>

You may delete `app/NativeComponents/Welcome.php` and `resources/views/native/welcome.blade.php`. Then run your app with hot reload, so the changes you make from here show while it runs:

```shell
php artisan native:run mac --watch
```

Read more: [Components](../components/components), [Declaring Windows](../windows/declaring-windows).

## An element and an action

Elements are the platform's own controls, written as Blade tags. Add a field and a button to the view:

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:text class="text-xl font-semibold">Uptime</native:text>

    <native:input native:model="url" label="Website" /> {{-- [tl! highlight] --}}
    <native:button @press="check">Check now</native:button> {{-- [tl! highlight] --}}

    <native:text>{{ $status }}</native:text>
</native:column>
```
@endverbatim

`native:model` keeps the field and the `$url` property in sync, and `@press` calls a public method of your component. Add that method to `Uptime`:

```php
namespace App\NativeComponents;

use Illuminate\View\View;
use SuperNative\Core\Edge\NativeComponent;

class Uptime extends NativeComponent
{
    public string $url = 'https://laravel.com';

    public string $status = 'Not checked yet';

    public function check(): void // [tl! highlight:start]
    {
        $this->status = "Checking {$this->url}";
    } // [tl! highlight:end]

    public function render(): View
    {
        return view('native.uptime');
    }
}
```

When the method returns, the component renders again with the new status.

Read more: [Actions](../components/actions), [Data Binding](../components/data-binding), [Text Inputs](../edge-components/text-inputs).

## An async task

A request to a website can take seconds, and while your component's code runs, every window of your app waits for it. An async task runs the work in the background and hands the result back to your component:

```php
namespace App\NativeComponents;

use Illuminate\Support\Facades\Http; // [tl! highlight]
use Illuminate\View\View;
use SuperNative\Core\AsyncTask; // [tl! highlight]
use SuperNative\Core\Edge\NativeComponent;
use Throwable; // [tl! highlight]

class Uptime extends NativeComponent
{
    public string $url = 'https://laravel.com';

    public string $status = 'Not checked yet';

    public bool $checking = false; // [tl! highlight]

    public function check(): void
    {
        $this->status = "Checking {$this->url}"; // [tl! remove]
        $this->checking = true; // [tl! highlight:start]
        $url = $this->url;

        AsyncTask::dispatch(static fn () => Http::timeout(10)->get($url)->status())
            ->finished(fn (int $code) => $this->checked($code < 400, "It answered {$code}."))
            ->failed(fn (Throwable $e) => $this->checked(false, $e->getMessage())); // [tl! highlight:end]
    }

    protected function checked(bool $up, string $detail): void // [tl! highlight:start]
    {
        $this->checking = false;
        $this->status = $up ? 'Up' : 'Down';
    } // [tl! highlight:end]

    public function render(): View
    {
        return view('native.uptime');
    }
}
```

The work runs in a PHP of its own, so it is a `static` closure that captures the values it needs, such as `$url`. The `finished` and `failed` callbacks run in your component. Give the button a spinner while the check runs:

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:text class="text-xl font-semibold">Uptime</native:text>

    <native:input native:model="url" label="Website" />
    <native:button @press="check">Check now</native:button> {{-- [tl! remove] --}}
    <native:button @press="check" :loading="$checking">Check now</native:button> {{-- [tl! highlight] --}}

    <native:text>{{ $status }}</native:text>
</native:column>
```
@endverbatim

Read more: [Async Tasks](../background-work/async-tasks).

## A notification

Tell the user when the site is down:

```php
use SuperNative\Desktop\Facades\Notification; // [tl! highlight]

class Uptime extends NativeComponent
{
    // ...

    protected function checked(bool $up, string $detail): void
    {
        $this->checking = false;
        $this->status = $up ? 'Up' : 'Down';

        if (! $up) { // [tl! highlight:start]
            Notification::title("{$this->url} is down")->message($detail);
        } // [tl! highlight:end]
    }

    // ...
}
```

The notification shows when the statement ends. The first time, macOS asks the user to allow notifications from your app.

Read more: [Notifications](../desktop-features/notifications).

## A menu bar item

A menu bar item keeps the status in view when the window is closed. Create it in `app/Providers/NativeAppServiceProvider.php`, and let a click bring the window back:

```php
namespace App\Providers;

use SuperNative\Desktop\Facades\MenuBar; // [tl! highlight]
use SuperNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        Window::open();

        MenuBar::create('uptime') // [tl! highlight:start]
            ->label('Uptime')
            ->clicked(fn () => Window::open()); // [tl! highlight:end]
    }
}
```

Then update its label when a check ends:

```php
use SuperNative\Desktop\Facades\MenuBar; // [tl! highlight]

class Uptime extends NativeComponent
{
    // ...

    protected function checked(bool $up, string $detail): void
    {
        $this->checking = false;
        $this->status = $up ? 'Up' : 'Down';

        MenuBar::label($this->status, 'uptime'); // [tl! highlight]

        if (! $up) {
            Notification::title("{$this->url} is down")->message($detail);
        }
    }

    // ...
}
```

`boot()` runs once, when your app starts, and a hot reload does not run it again. Run `php artisan native:run mac --watch` again to see the item.

Read more: [Menu Bar Apps](../desktop-features/menu-bar-apps), [App Lifecycle](../the-basics/app-lifecycle).

## A setting

Finally, remember the address between launches. Read it when the component mounts, and save it when the user checks:

```php
use SuperNative\Desktop\Facades\Settings; // [tl! highlight]

class Uptime extends NativeComponent
{
    public string $url = 'https://laravel.com'; // [tl! remove]
    public string $url = ''; // [tl! highlight]

    // ...

    public function mount(): void // [tl! highlight:start]
    {
        $this->url = Settings::get('uptime.url', 'https://laravel.com');
    } // [tl! highlight:end]

    public function check(): void
    {
        Settings::set('uptime.url', $this->url); // [tl! highlight]

        $this->checking = true;

        // ...
    }

    // ...
}
```

Settings live in your app's own database, so they are still there after a restart.

Read more: [Settings](../data/settings).

## The finished component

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
