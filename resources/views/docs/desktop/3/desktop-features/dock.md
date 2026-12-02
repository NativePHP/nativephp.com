---
title: Dock
order: 300
---

<x-docs.badge label="macOS" />

The Dock icon is where your app asks for the user's attention and shows its state: a badge, a bounce, another image or a progress bar. On a platform without a Dock, these calls do nothing.

```php
use SuperNative\Desktop\Facades\Dock;

// An export finished while the user works in another app.
Dock::bounce();
Dock::badge('1');
```

## Using it

### Badges

`badge()` puts a short label on the icon. `null` or an empty string clears it:

```php
Dock::badge('5');
Dock::badge('New');
Dock::badge(null);
```

A badge needs no permission from the user.

### Bouncing

`bounce()` asks for the user's attention by bouncing the icon. An informational bounce lasts one second. A critical one lasts until the user comes back to the app:

```php
use SuperNative\Desktop\Dock\Enums\DockBounce;

Dock::bounce();
Dock::bounce('critical');
Dock::bounce(DockBounce::Critical);
```

macOS ignores a bounce while your app is in front, so the icon only bounces when the user is working in another app. `cancelBounce()` cancels every bounce that is still open, for when the user dealt with the matter some other way:

```php
Dock::cancelBounce();
```

Any type other than `informational` or `critical` throws an `InvalidArgumentException`.

### Changing the icon

`icon()` replaces the image on the Dock tile until you call `resetIcon()` or the app quits. It takes a full path, or a relative path to an image, which is read from `public/`:

```php
Dock::icon('icons/recording.png');                  // public/icons/recording.png
Dock::icon(resource_path('icons/recording.png'));   // a full path

Dock::resetIcon();
```

The file may be any image macOS reads, such as PNG, JPEG, TIFF or ICNS. A file that is missing or holds no image changes nothing, and the reason goes to Laravel's log as a warning. A string that is no path to an image, such as `'bolt'`, throws an `InvalidArgumentException`.

### Showing progress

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

`advance($step = 1)` moves the bar on, and `setProgress($step)` moves it to a step. Both send at most one update every tenth of a second, so a loop may call them on every pass. `finish()` takes the bar away. The app has one Dock icon, so it has one bar, and the badge keeps showing beside it.

### Hiding the icon

`hide()` takes the app out of the Dock while it runs, and `show()` puts it back:

```php
Dock::hide();

Dock::show();
```

After `hide()`, the windows stay on screen and the app can still be used, but it has no menu bar of its own. A `hide()` that comes within a second of a `show()` is dropped, with a warning in the log, as macOS can end up with two icons otherwise.

Without a Dock icon, the user cannot click the Dock to bring a closed window back. Give such an app a [menu bar item](menu-bar-apps), or keep a window open.

### Dock modes

The `dock` key in `config/native/desktop.php` says when the app has a Dock icon at all:

```php
'dock' => 'always',   // 'always', 'never' or 'with-windows'
```

| Mode | The app has a Dock icon |
|---|---|
| `always` | From launch to quit. The default |
| `never` | Never. The app lives in the menu bar |
| `with-windows` | While one of its windows is open. A menu bar panel does not count |

The mode is written into the app when it is built, so run `php artisan native:run` again after you change it. With `never`, the icon does not flash up at launch, as it would with `Dock::hide()` in `boot()`. `Dock::show()` and `Dock::hide()` still work on top of each mode.

### The Dock menu

`menu()` sets the menu the icon shows on a right click, above the items macOS adds itself. It takes a menu class name, a closure, a `MenuBuilder` or a list of items, and `refreshMenu()` builds a class name or a closure again:

```php
Dock::menu(DockMenu::class);

Dock::refreshMenu();
```

See [Menus](menus) for building the menu.

### Conditions

`Dock` is `Conditionable`, so `when()` and `unless()` work:

```php
Dock::when($recording, fn ($dock) => $dock->icon('icons/recording.png'));
```

## Responding

A click on an item of the Dock menu runs the item's callback, then fires `MenuItemClicked` for Laravel's listeners and for the screen of the key window, as a click in the menu bar does:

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

You may generate the callback class with `php artisan native:make-callback CreateNote --for=MenuItemClicked`. See [Menus](menus#responding-to-clicks) for every form a callback can take, and [Responding to Events](../the-basics/responding-to-events).

### From a job, a task or a child process

Every `Dock` call works from a job, an async task and a child process. `menu()` and `refreshMenu()` run in the app's PHP, so the menu's callbacks live there. A `ProgressBar` set from a child process stays up after that child exits, until something calls `finish()`.

## Recipe: an export that waits for the user

A job exports a report. When it finishes, the icon bounces and shows a badge until the user comes back to the window:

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
