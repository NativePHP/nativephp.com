---
title: System
order: 900
---

The `System` facade answers questions about the computer and its user: the platform, the locale and timezone, the light or dark look, how long the user has been away, how hot the machine runs and where its power comes from. Its events tell your app when those change.

```php
use SuperNative\Desktop\Facades\System;

if (System::isOnBatteryPower() || System::thermalState()->isHot()) {
    $this->syncLess();
}
```

## The platform

```php
System::platform();   // 'macos'
System::isMacos();    // true
System::isDesktop();  // true
System::arch();       // 'arm64' or 'x64'
```

`isWindows()` and `isLinux()` check for the other platforms. Outside the app, as under `php artisan` in your terminal, `platform()` answers `null` and `isDesktop()` answers `false`. In a test, they answer what `NATIVEPHP_PLATFORM` in your `phpunit.xml` says, see [Testing](../testing/introduction#setting-up).

## Locale and timezone

These read what the user set up in System Settings:

```php
System::locale();     // 'en-NL'
System::language();   // 'en'
System::region();     // 'NL', or '' when the locale has no region
System::timezone();   // 'Europe/Amsterdam'
```

They leave your app's own locale and timezone alone. If you would like the app to follow the user, set them in the `boot()` method of `app/Providers/NativeAppServiceProvider.php`, which [runs once as your app starts](../the-basics/app-lifecycle#the-provider):

```php
namespace App\Providers;

use SuperNative\Desktop\Facades\System;
use SuperNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        app()->setLocale(System::language()); // [tl! focus:start]

        config(['app.timezone' => System::timezone()]);
        date_default_timezone_set(System::timezone()); // [tl! focus:end]

        Window::open();
    }
}
```

## Light and dark

```php
System::appearance();   // 'light' or 'dark'
System::isDarkMode();
System::isLightMode();
```

These answer what the system shows, whatever look your app is held to. To hold the app to one look, see [The Application](the-application#theme). A component that styles itself with `dark:` classes follows the look on its own.

## Idle time

`idleTime()` answers the whole seconds since the user last pressed a key, clicked, scrolled or moved the mouse. `idleState()` compares that with a threshold:

```php
use SuperNative\Desktop\System\Enums\SystemIdleState;

if (System::idleState(300) === SystemIdleState::Idle) {
    // Nobody has touched the computer for five minutes.
}
```

It answers `Locked` while the screen is locked or the screen saver runs, `Idle` once the threshold has passed, and `Active` before that.

## Heat and power

`thermalState()` answers a `SuperNative\Core\ThermalState`: `Normal`, `Warm`, `Hot` or `Critical`. The enum has `isWarm()`, `isHot()`, `isCritical()`, `isWarmerThan()`, `isCoolerThan()` and `severity()`. `isOnBatteryPower()` answers `true` while the battery powers the computer.

## Responding

The system's events fire for Laravel's listeners first, then for the component of every open window that listens. They live in `SuperNative\Desktop\System\Events`:

| Event | Properties | Fires when |
|---|---|---|
| `PowerStateChanged` | `state`, a `PowerState`: `Ac` or `Battery` | The computer moves to its battery, or back to its charger |
| `ThermalStateChanged` | `state`, `previous` | The thermal state changes. `isWarming()` and `isCooling()` say which way |
| `SpeedLimitChanged` | `limit`, in percent | The CPU speed limit changes. It never fires on Apple silicon |
| `AppearanceChanged` | `mode`, `light` or `dark` | The system switches between light and dark |
| `ScreenLocked`, `ScreenUnlocked` | | The screen locks or unlocks |
| `UserDidResignActive`, `UserDidBecomeActive` | | The user switches to another login session, or back |
| `Shutdown` | | The user logs out, restarts or shuts down |

A handler may type a property with its enum, or as a `string` to get its value. A `when` filter compares the value:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Core\ThermalState;
use SuperNative\Desktop\System\Events\PowerStateChanged;
use SuperNative\Desktop\System\Events\ScreenLocked;
use SuperNative\Desktop\System\Events\ThermalStateChanged;

#[On(PowerStateChanged::class, when: ['state' => 'on-battery'])]
public function unplugged(): void
{
    $this->pauseSync();
}

#[On(ThermalStateChanged::class)]
public function thermalChanged(ThermalState $state, ThermalState $previous): void
{
    if ($state->isWarmerThan($previous) && $state->isHot()) {
        $this->pauseEncoding();
    }
}

#[On(ScreenLocked::class)]
public function locked(): void
{
    $this->hideBalances = true;
}
```

The events start outside your PHP, so an app with no window open hears them too, through `Event::listen`. [Responding to Events](../the-basics/responding-to-events) explains listeners and components in full.

### Shutdown

`Shutdown` fires before the app quits for a logout, a restart or a shutdown. Its listeners run before your app's PHP stops, but only for a few seconds, so keep them to quick work such as writing a file or a row. Opening a window there waits until the process ends. `AppShell::quit()`, Command-Q and the Quit menu item do not fire it.

### From a job, a task or a child process

The methods work the same from a job, an async task and a child process. The events arrive in the app only. A child process that needs to know asks the methods, or the app tells it with `ChildProcess::message()`. See [Child Processes](../background-work/child-processes).

## Recipe: pausing sync on battery

A component that syncs pauses while the computer runs on its battery, and picks up again on the charger:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Desktop\Facades\System;
use SuperNative\Desktop\System\Enums\PowerState;
use SuperNative\Desktop\System\Events\PowerStateChanged;

class SyncStatus extends NativeComponent
{
    public bool $paused = false;

    public function mount(): void
    {
        $this->paused = System::isOnBatteryPower();
    }

    #[On(PowerStateChanged::class)]
    public function powerChanged(PowerState $state): void
    {
        $this->paused = $state === PowerState::Battery;
    }
}
```

## Testing

`System::fake()` counts each idle and power call, and answers `Unknown` for the idle state, `0` for the idle time, `Normal` for the thermal state and `false` for the battery:

```php
use App\NativeComponents\SyncStatus;
use SuperNative\Desktop\Facades\System;

it('reads the power state when it mounts', function () {
    System::fake();

    $component = new SyncStatus;
    $component->mount();

    System::assertIsOnBatteryPowerCount(1);
    expect($component->paused)->toBeFalse();
});
```

The assertions are `assertIdleState()`, `assertIdleStateCount()`, `assertIdleTimeCount()`, `assertThermalStateCount()` and `assertIsOnBatteryPowerCount()`. `Event::fake()` records the system's events like any other. See [Fakes](../testing/fakes).
