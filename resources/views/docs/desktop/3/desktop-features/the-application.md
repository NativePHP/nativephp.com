---
title: The Application
order: 1000
---

The `AppShell` facade controls your app as a whole: quitting and relaunching it, bringing it to the front, its version, its recent documents, opening at login and its light or dark look.

```php
use SuperNative\Desktop\Facades\AppShell;

AppShell::focus();

AppShell::theme('dark');
```

## Using it

### Quitting and relaunching

```php
AppShell::quit();
AppShell::relaunch();
```

`quit()` ends the app the way Command-Q does. Called from a screen's handler, it lets that handler finish first. `relaunch()` quits and starts the app again as a new process.

### Bringing the app forward

`focus()` brings the app to the front with its windows, even while the user works in another app. `hide()` hides every window, as Command-H does, and `show()` brings them back:

```php
AppShell::hide();

// Later, from a menu item or a timer
AppShell::show();

AppShell::isHidden();
```

Use `show()` after your own `hide()`, and `focus()` everywhere else. An app that is behind another app is not hidden, so `show()` leaves it there, where `focus()` brings it forward.

### The version and the process

```php
AppShell::version();   // '1.4.0'
AppShell::pid();       // 48213
AppShell::uptime();    // 312.4, the seconds since the app started
```

`version()` answers the `version` from `config/native/desktop.php` that the app was built with, followed by `-dev` in a development build. `pid()` and `uptime()` answer `null` outside the app, as in a test.

### Recent documents

macOS keeps a list of the documents a user opened in your app:

```php
AppShell::addRecentDocument(storage_path('projects/atlas.json'));

AppShell::recentDocuments();   // a list of full paths

AppShell::clearRecentDocuments();
```

A file your app opens is not added on its own. Call `addRecentDocument()` from your `OpenFile` listener when you want it there. See [Files and Links](files-and-links).

### Opening at login

```php
AppShell::openAtLogin(true);

$opens = AppShell::openAtLogin();
```

The getter asks the system each time, as the user may switch it off in System Settings, under General, Login Items. The setter answers what the system says afterwards. That is `false` while macOS waits for the user to approve the item.

### Theme

`theme()` sets the look your app is drawn in: `system` follows the computer, and `light` or `dark` hold the app to one look. It applies at once to every window, and to the title bars, menus and controls macOS draws:

```php
use SuperNative\Desktop\AppShell\Enums\Theme;

AppShell::theme('dark');
AppShell::theme(Theme::System);

AppShell::theme();   // 'system', 'light' or 'dark'
```

The choice is kept, and the app starts in it at the next launch, so a settings screen calls `theme()` and stores nothing itself. The getter answers what the app is set to. `System::appearance()` answers what the computer shows, see [System](system#light-and-dark).

An app that is always dark calls `theme('dark')` in `boot()`, so its first window and the controls macOS draws are dark too.

### The app's menu

`AppShell::menu()` sets the menu the menu bar shows while the key window has no menu of its own, and `AppShell::refreshMenu()` builds it again:

```php
AppShell::menu(AppMenu::class);
```

See [Menus](menus).

## Responding

`ApplicationBooted` fires once when the app starts, after `boot()` has run and the starting windows are open. A hot reload during development does not fire it again:

```php
use SuperNative\Desktop\AppShell\Events\ApplicationBooted;

Event::listen(ApplicationBooted::class, fn () => SyncProjects::dispatch());
```

`OpenFile` and `OpenedFromURL` fire when the user opens a file or a link with your app. See [Files and Links](files-and-links#opening-files-and-links-with-your-app). The look of the computer changing fires `AppearanceChanged`, see [System](system#responding). [App Lifecycle](../the-basics/app-lifecycle) explains the whole start of the app.

### From a job, a task or a child process

`version()`, `pid()`, `uptime()` and the calls for files and links work from a job, an async task and a child process. `pid()` and `uptime()` answer for the app, not for the child. `menu()` and `refreshMenu()` run in the app's PHP, where the menu's callbacks live.

## Recipe: an "open at login" switch

```php
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Desktop\Facades\AppShell;

class GeneralSettings extends NativeComponent
{
    public bool $openAtLogin = false;

    public function mount(): void
    {
        $this->openAtLogin = AppShell::openAtLogin();
    }

    public function toggleOpenAtLogin(): void
    {
        $this->openAtLogin = AppShell::openAtLogin(! $this->openAtLogin);
    }
}
```

The switch shows what the system answered, so it reads off while macOS waits for the user's approval.

## Testing

`AppShell::fake()` records the calls for files and links, see [Files and Links](files-and-links#testing). The other calls stay real on it. `AppShell::shouldReceive()` works for those, as on any Laravel facade:

```php
AppShell::shouldReceive('openAtLogin')->with(true)->andReturn(true);
```
