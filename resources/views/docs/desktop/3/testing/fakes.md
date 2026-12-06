---
title: Fakes
order: 200
---

A fake stands in for a facade during a test. It records each call, answers the way the app would, and gives you assertions on what it recorded. Call `fake()` on the facade to swap it in. The method returns the fake, so you may script it and read its records:

```php
use SuperNative\Desktop\Facades\Clipboard;

it('copies the invite link', function () {
    $clipboard = Clipboard::fake();

    $component = new Invites;
    $component->copyLink();

    Clipboard::assertCopied('https://example.com/invite/abc');
    expect($clipboard->copiedText)->toHaveCount(1);
});
```

A fake follows the rules of the facade it replaces. A mistake that throws in the app throws in a test too, such as a URL with no scheme for `Browser::open()`, or a setting on a window that is not open. Nothing is shown and nothing reaches the operating system.

## Answering for the user

A dialog or a notification waits for the user, and its callbacks run when they answer. The `Dialog` and `Notification` fakes let your test answer in the user's place. Take a component that asks before it deletes a project:

```php
use App\Models\Project;
use SuperNative\Desktop\Facades\Dialog;

public function confirmDelete(Project $project): void
{
    Dialog::alert('Delete project?', 'This cannot be undone.')
        ->action('Delete', fn () => $project->delete(), key: 'delete', style: 'destructive')
        ->action('Cancel', style: 'cancel', primary: true);
}
```

The test shows the alert, checks it, and presses the button:

```php
use App\Models\Project;
use App\NativeComponents\Projects;
use SuperNative\Desktop\Facades\Dialog;

it('deletes the project once the user confirms', function () {
    $fake = Dialog::fake();
    $project = Project::factory()->create();

    $component = new Projects;
    $component->confirmDelete($project);

    Dialog::assertAlerted(fn (array $alert) => $alert['title'] === 'Delete project?');

    $fake->pressButton('delete');

    expect(Project::find($project->id))->toBeNull();
});
```

A notification is answered the same way:

```php
use SuperNative\Desktop\Facades\Notification;

$fake = Notification::fake();

$component->fail($build);

$fake->pressAction('Retry');   // runs RetryBuild, then fires NotificationActionClicked

expect($build->fresh()->status)->toBe('retrying');
```

| Fake | Method | Answers as |
|---|---|---|
| `Dialog` | `pressButton(string\|int $button, ?string $id = null)` | A press of a button of an alert, by its index, its key or its label |
| `Dialog` | `select(array\|string $paths, ?string $id = null)` | A file panel confirmed with these paths |
| `Dialog` | `cancel(?string $id = null)` | A dialog of either kind that ended without an answer |
| `Notification` | `click(?string $id = null)` | A click on the notification |
| `Notification` | `pressAction(string\|int $action, ?string $id = null)` | A press of a button, by its index, its key or its label |
| `Notification` | `reply(string $text, ?string $id = null)` | A reply typed into the notification |
| `Notification` | `close(?string $id = null)` | A close by the user |

Each answer works as it does in the app:

- With no id, it answers the one of its kind that has waited longest: `pressButton()` an alert, `select()` a file panel, and `cancel()` a dialog of either kind.
- Your callbacks run first, in the app's order. Then the answer's own event goes through Laravel's dispatcher, so your listeners run and `Event::fake()` records it.
- An answer is given once. A second answer, or a button that is not there, fails the test.
- The first exception a callback or a listener throws reaches your test. Later ones are reported.
- No `#[On]` method runs, as the fake has no components. Call it yourself to test it.

## Scripting what the app would say

Some fakes can be told how the world looks before your code asks:

| Call | Effect |
|---|---|
| `Window::fake()->handling('settings')` | Your code runs as though the component of the `settings` window were handling an event. A call without a window key goes to that window, and a dialog with `asSheet()` hangs on it |
| `Window::fake()->focusedOn('settings')` | `isFocused()` answers `true` for that window |
| `Notification::fake()->denied()` | The user said no: `checkPermission()` answers `Denied`, and showing a notification throws `PermissionDeniedException` |
| `Notification::fake()->withPermission($permission)` | What `checkPermission()` and `requestPermission()` answer |
| `Notification::fake()->active()` | The app is in front, so a notification with `whenActive()` runs its callback and is not shown |
| `Clipboard::fake()->withText($text)` | The clipboard holds this, as though another app copied it. `withHtml()` and `withImage()` work the same way |
| `GlobalShortcut::fake()->taken('Alt+Space')` | Another app holds the combo, so `register()` answers `false` and `registerOrFail()` throws |

## The assertions

Every fake keeps its records in public properties as well, such as `$fake->shown`, for an `expect()` the assertions do not cover.

| Fake | Assertions |
|---|---|
| `Window` | `assertOpened($key, ?$path)`, `assertNotOpened($key)`, `assertNothingOpened()`, `assertNavigated($key, $path)`, `assertNotNavigated($key, ?$path)`, `assertClosed($key)`, `assertNotClosed($key)`, `assertHidden($key)`, `assertShown($key)`, `assertFocused($key)`, `assertNotFocused($key)`, `assertApplied($key, $property, ?$params)`, `assertNotApplied($key, $property)`, `assertMenuDeclared($window)`, `assertMenuRefreshed($window)` |
| `Dialog` | `assertShown(?$matching, ?$kind)`, `assertAlerted(?$matching)`, `assertPickedFiles(?$matching)`, `assertPickedFolders(?$matching)`, `assertSavePanelShown(?$matching)`, `assertShownAsSheet($window, ?$kind)`, `assertShownTimes($times, ?$kind)`, `assertNothingShown(?$kind)` |
| `Notification` | `assertShown(?$matching)`, `assertShownTimes($times)`, `assertNothingShown()`, `assertRemoved($id)`, `assertRemovedAll()`, `assertPermissionRequested()` |
| `Clipboard` | `assertCopied(?$text)`, `assertCopiedHtml(?$html)`, `assertCopiedImage(?$image)`, `assertCleared()`, `assertNothingCopied()` |
| `GlobalShortcut` | `assertKey($key)`, `assertEvent($event)`, `assertRegisteredCount($count)`, `assertUnregisteredCount($count)` |
| `Settings` | `assertSet($key, ?$value)`, `assertForgotten($key)`, `assertEncrypted($key)` |
| `System` | `assertIdleState($key)`, `assertIdleStateCount($count)`, `assertIdleTimeCount($count)`, `assertThermalStateCount($count)`, `assertIsOnBatteryPowerCount($count)` |
| `AppShell` | `assertShowInFolder($path)`, `assertOpenedFile($path)`, `assertTrashedFile($path)`, `assertOpenedExternal($url)` |
| `Browser` | `assertOpened($url)`, `assertNothingOpened()` |
| `ChildProcess` | See [Background Work](background-work#child-processes) |
| `AsyncTask` | See [Background Work](background-work#async-tasks) |

A `$matching` closure is given one recorded dialog or notification as an array, and returns whether it counts. A dialog has its `title`, its `kind` and its `data`, and a notification its `title`, `message`, `actions` and `data`, among others. The feature pages list every key.

### Windows

The fake starts with `main` open, so a path that `main` shows is recorded as a navigation. It routes `Window::navigate()` and `Window::route()` by your `Route::window()` declarations, as the app does, and records the settings a declared window opens with. Each setting on a handle is recorded with its values, as `$fake->applied` shows:

```php
Window::fake();

Window::open('settings')->title('Preferences');

Window::assertOpened('settings');
Window::assertApplied('settings', 'title', ['title' => 'Preferences']);
```

### Dialogs

`assertShown()`, `assertShownAsSheet()`, `assertShownTimes()` and `assertNothingShown()` count every kind of dialog. Give `kind` as `open`, `save` or `alert` to count one kind. A sheet needs a window, so pair the dialog fake with `Window::fake()->handling('main')`.

### Settings

The settings live in memory, with no table, and read back by the rules of the real store. `assertSet()` with a value compares it strictly. If your tests use the real store with `RefreshDatabase`, call `Settings::fake()` or `SuperNative\Desktop\Settings\Settings::reset()` in your setup, so no test reads the values of the one before.

### System

The fake answers `Unknown` for the idle state, `0` for the idle time, `Normal` for the thermal state and `false` for the battery. The other `System` calls, such as the locale and the platform checks, stay the real ones.

### AppShell and Browser

`AppShell::fake()` covers `showInFolder()`, `openFile()`, `trashFile()` and `openExternal()`, and answers `true` for each. The rest of `AppShell`, such as `quit()`, stays the real one.

## Facades without a fake

`Dock`, `MenuBar`, `Menu` and `Display` have no fake yet, and no fake clicks a menu item. Use `shouldReceive()`, and test a menu's callback class by calling it. See [Callback classes](introduction#callback-classes).
