---
title: Global Shortcuts
order: 700
---

A global shortcut is a key combination your app hears while another app is in front. Each press fires a Laravel event that you name.

```php
use App\Events\OpenQuickEntry;
use SuperNative\Desktop\Facades\GlobalShortcut;

GlobalShortcut::name('quick-entry')
    ->key('CmdOrCtrl+Shift+Space')
    ->event(OpenQuickEntry::class)
    ->register();
```

The event class receives the combo as its one argument. You may write it with `php artisan make:event OpenQuickEntry`, and give it a `$key`:

```php
namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class OpenQuickEntry
{
    use Dispatchable;

    public function __construct(public string $key) {}
}
```

## Combos

A combo is modifiers and one key, joined with `+`. Letter case and order do not matter:

| Modifier | On a Mac |
|---|---|
| `CmdOrCtrl`, `CommandOrControl`, `Cmd`, `Command`, `Super`, `Meta` | Command |
| `Ctrl`, `Control` | Control |
| `Alt`, `Option` | Option |
| `Shift` | Shift |

The keys are `A` to `Z`, `0` to `9`, signs such as `,` or `/`, `F1` to `F20`, `Space`, `Tab`, `Return`, `Escape`, `Backspace`, `Delete`, `Insert`, `Up`, `Down`, `Left`, `Right`, `Home`, `End`, `PageUp`, `PageDown` and `Plus`. A letter or a sign is the key that types it in the keyboard layout in use when you register. A key without modifiers works too, such as `'F13'`.

Media keys, `PrintScreen`, `Numlock`, `Scrolllock`, `F21` to `F24` and `AltGr` cannot be registered on a Mac.

## Registering

`register()` answers `true` once your app holds the shortcut. It answers `false`, and writes the reason to Laravel's log, when it could not: for example when another app holds the combo, when the combo cannot be read, or when your app holds it under another name:

```
GlobalShortcut::register() could not register [Alt+Space] as [quick-entry]: Another app has taken it.
```

`registerOrFail()` throws a `ShortcutNotRegisteredException` wherever `register()` would answer `false`, with the combo in `$key`, the name in `$name` and the reason in `$reason`. Use `register()` in `boot()`, so a failure does not stop the rest of `boot()`, and `registerOrFail()` where the user picks the combo and should see why it failed.

macOS keeps the combos it uses itself, such as Command-Space for Spotlight. Registering one succeeds, and a press then reaches both your app and Spotlight.

## Names

The name is optional. It lets your app find the shortcut again and move it to another combo without knowing the combo it has:

```php
GlobalShortcut::name('quick-entry')->key('Alt+Space')->register();
```

The new combo is taken first, and the old one is let go of only once that worked. When the new one fails, the old one keeps working. The event carries over, so the move needs no `event()`.

`get()` returns the shortcut with a name, or `null`, and `all()` returns every shortcut your app holds, keyed by combo. Each has public `name`, `key` and `event` properties:

```php
GlobalShortcut::get('quick-entry')?->key;   // 'Alt+Space'
```

## Letting go

`unregister()` lets go of a shortcut by its name, or by its combo in any spelling:

```php
GlobalShortcut::name('quick-entry')->unregister();
GlobalShortcut::key('CmdOrCtrl+Shift+Space')->unregister();
```

While your app holds a key, the app in front never receives it. A shortcut needed only for a moment, such as Escape while the app records, should be let go of as soon as it is done:

```php
public function startRecording(): void
{
    GlobalShortcut::key('Escape')->event(StopRecording::class)->register();
}

#[On(StopRecording::class)]
public function stopRecording(): void
{
    GlobalShortcut::key('Escape')->unregister();
}
```

Shortcuts last until your app quits, so register them again in `boot()` at each launch.

## Responding

A press dispatches your event to Laravel's listeners first. Then the component of every open window with an `#[On]` handler for it hears the event, with that component's window as the current window:

```php
use App\Events\OpenQuickEntry;
use SuperNative\Core\Attributes\On;
use SuperNative\Desktop\Facades\Window;

#[On(OpenQuickEntry::class)]
public function quickEntry(string $key): void
{
    Window::open('quick-entry');
}
```

A listener works as for any Laravel event:

```php
Event::listen(OpenQuickEntry::class, fn () => AppShell::focus());
```

An event class that implements `BroadcastsGlobally` reaches each component once. `event()` also takes a plain string, such as `'quick-entry'`, which `Event::listen('quick-entry', ...)` hears and components do not. [Responding to Events](../the-basics/responding-to-events) explains each form in full.

### From a job, a task or a child process

`register()`, `registerOrFail()`, `unregister()`, `get()` and `all()` work from a job, an async task and a child process. A press always arrives in the app's PHP, also after the child that registered it has exited.

## Recipe: a shortcut the user picks

Keep the combo in [Settings](../data/settings) and register it under a name in the `boot()` method of `app/Providers/NativeAppServiceProvider.php`, which [runs once as your app starts](../the-basics/app-lifecycle#the-provider):

```php
namespace App\Providers;

use App\Events\OpenQuickEntry;
use SuperNative\Desktop\Facades\GlobalShortcut;
use SuperNative\Desktop\Facades\Settings;
use SuperNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        GlobalShortcut::name('quick-entry') // [tl! focus:start]
            ->key(Settings::get('shortcuts.quick-entry', 'CmdOrCtrl+Shift+Space'))
            ->event(OpenQuickEntry::class)
            ->register(); // [tl! focus:end]

        Window::open();
    }
}
```

When the user saves a new combo in a settings component, register it under the same name. If it fails, the old combo keeps working and the component shows why:

```php
use SuperNative\Desktop\GlobalShortcut\Exceptions\ShortcutNotRegisteredException;

public function save(): void
{
    try {
        GlobalShortcut::name('quick-entry')->key($this->combo)->registerOrFail();
    } catch (ShortcutNotRegisteredException $e) {
        $this->error = $e->reason;

        return;
    }

    Settings::set('shortcuts.quick-entry', $this->combo);
}
```

## Testing

`GlobalShortcut::fake()` records each shortcut and reaches nothing on your Mac. `taken()` makes it refuse a combo, as though another app held it:

```php
use App\Events\OpenQuickEntry;
use SuperNative\Desktop\Facades\GlobalShortcut;

GlobalShortcut::fake()->taken('Alt+Space');

GlobalShortcut::name('quick-entry')
    ->key('CmdOrCtrl+Shift+Space')
    ->event(OpenQuickEntry::class)
    ->register();

$component->combo = 'Alt+Space';
$component->save();

expect($component->error)->toBe('Another app has taken it.');
expect(GlobalShortcut::get('quick-entry')->key)->toBe('CmdOrCtrl+Shift+Space');

GlobalShortcut::assertKey('Alt+Space');
GlobalShortcut::assertEvent(OpenQuickEntry::class);
GlobalShortcut::assertRegisteredCount(1);
GlobalShortcut::assertUnregisteredCount(0);
```

`assertKey()` and `assertEvent()` take a string or a closure, and count every combo and event your code gave. `assertRegisteredCount()` counts only the registrations that went through. The fake follows the rules of names, and compares combos as they are written, so `'Cmd+K'` and `'CmdOrCtrl+K'` are two combos to it. See [Fakes](../testing/fakes).
