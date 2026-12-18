---
title: Dock
order: 300
---

<x-docs.badge label="macOS" />

The Dock icon shows your app's state and asks for the user's attention, with a badge, a bounce, another image or a progress bar. On a platform without a Dock, these calls do nothing.

```php
use SuperNative\Desktop\Facades\Dock;

// An export finished while the user works in another app.
Dock::bounce();
Dock::badge('1');
```

## Badges

`badge()` puts a short label on the icon, and needs no permission from the user. `null` or an empty string clears it:

```php
Dock::badge('5');
Dock::badge('New');
Dock::badge(null);
```

## Bouncing

`bounce()` bounces the icon. An informational bounce lasts one second, and a critical one lasts until the user comes back to the app:

```php
use SuperNative\Desktop\Dock\Enums\DockBounce;

Dock::bounce();
Dock::bounce('critical');
Dock::bounce(DockBounce::Critical);
```

macOS ignores a bounce while your app is in front. `Dock::cancelBounce()` cancels every bounce still open. Any type other than `informational` or `critical` throws an `InvalidArgumentException`.

## Changing the icon

`icon()` replaces the image on the Dock tile until you call `resetIcon()` or the app quits. It takes a full path, or a relative path to an image, which is read from `public/`:

```php
Dock::icon('icons/recording.png');                  // public/icons/recording.png
Dock::icon(resource_path('icons/recording.png'));   // a full path

Dock::resetIcon();
```

The file may be any image macOS reads, such as PNG, JPEG, TIFF or ICNS. A file that is missing or holds no image changes nothing and logs a warning. A string that is no path to an image, such as `'bolt'`, throws an `InvalidArgumentException`.

## Showing progress

`ProgressBar` draws a bar under the app's icon while long work runs. Give it the number of steps, and move it on as the work goes:

```php
use SuperNative\Desktop\ProgressBar\ProgressBar;

$bar = ProgressBar::create(count($files));
$bar->start();

foreach ($files as $file) {
    $this->import($file);
    $bar->advance();
}

$bar->finish();
```

`advance($step = 1)` moves the bar on, and `setProgress($step)` moves it to a step. Both send at most one update every tenth of a second, so a loop may call them on every pass. `finish()` takes the bar away. The app has one bar, and the badge keeps showing beside it.

## Hiding the icon

`hide()` takes the app out of the Dock while it runs, and `show()` puts it back:

```php
Dock::hide();

Dock::show();
```

After `hide()`, the windows stay and work, but the app has no app menu in the menu bar, and the user cannot click the Dock to bring a closed window back. Give such an app a [menu bar item](menu-bar-apps), or keep a window open. A `hide()` within a second of a `show()` is dropped, with a warning in the log.

## Dock modes

The `dock` option in `config/native/desktop.php` says when the app has a Dock icon at all:

```php
'dock' => 'always',   // 'always', 'never' or 'with-windows'
```

| Mode | The app has a Dock icon |
|---|---|
| `always` | From launch to quit. The default |
| `never` | Never. The app lives in the menu bar |
| `with-windows` | While one of its windows is open. A menu bar panel does not count |

The mode is written into the app when it is built, so run `php artisan native:run` again after you change it. With `never`, the icon does not flash up at launch, as it would with `Dock::hide()` in `boot()`. `Dock::show()` and `Dock::hide()` work on top of each mode.

## The Dock menu

`menu()` sets the menu the icon shows on a right click, above the items macOS adds itself. It takes a menu class name, a closure, a `MenuBuilder` or a list of items, and `refreshMenu()` builds a class name or a closure again:

```php
Dock::menu(DockMenu::class);

Dock::refreshMenu();
```

See [Menus](menus) for building the menu. A Dock menu set from a component outlives that component, so give it a menu class rather than closures that use the component's `$this`. See [Menus that outlive a component](menus#menus-that-outlive-a-component).

## Conditions

`Dock` is `Conditionable`, so `when()` and `unless()` work:

```php
Dock::when($recording, fn ($dock) => $dock->icon('icons/recording.png'));
```

## Responding

A click on an item of the Dock menu runs the item's callback and fires `MenuItemClicked`, as a click in the menu bar does:

```php
use SuperNative\Desktop\Menu\MenuBuilder;

class DockMenu extends MenuBuilder
{
    public function __construct()
    {
        $this->item('New note')->id('new-note')->clicked(CreateNote::class);
    }
}
```

You may generate the callback class with `php artisan native:make-callback CreateNote --for=MenuItemClicked`. See [Menus](menus#responding-to-clicks) for every form a callback can take.

### From a job, a task or a child process

Every `Dock` call works from a job, an async task and a child process. `menu()` and `refreshMenu()` run in the app's PHP, so the menu's callbacks live there. A `ProgressBar` set from a child process stays up after that child exits, until something calls `finish()`.

## Recipe: an export that waits for the user

When a job finishes an export, the icon bounces and shows a badge until the user comes back to the window:

```php
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use SuperNative\Desktop\Facades\Dock;

class ExportReport implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        // ...write the file

        Dock::bounce();
        Dock::badge('1');
    }
}
```

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Desktop\Facades\Dock;
use SuperNative\Desktop\Window\Events\WindowFocused;

#[On(WindowFocused::class)]
public function focused(): void
{
    Dock::badge(null);
}
```

## Testing

`Dock` has no fake. `Dock::shouldReceive()` works, as on any Laravel facade:

```php
Dock::shouldReceive('badge')->once()->with('1');
```
