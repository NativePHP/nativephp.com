---
title: Dialogs and Alerts
order: 400
---

An alert asks the user a question with buttons. A file panel lets them pick files or folders, or a place to save one. Both return at once and run your callback when the user answers, so every window keeps working while the dialog shows.

```php
use SuperNative\Desktop\Dialog\Events\PathsSelected;
use SuperNative\Desktop\Facades\Dialog;

Dialog::alert('Delete project?', 'This cannot be undone.')
    ->action('Delete', fn () => $this->delete(), key: 'delete', style: 'destructive')
    ->action('Cancel', style: 'cancel', primary: true);

Dialog::pickFiles()
    ->filter('Documents', ['pdf', 'docx'])
    ->pathsSelected(fn (PathsSelected $event) => $this->import($event->path()));
```

A dialog shows at the end of its statement. Written in a screen's method, `$this` in a closure is that screen.

## Alerts

`Dialog::alert($title, $message)` shows a message with buttons. Each `action()` adds a button:

```php
use SuperNative\Desktop\Dialog\Enums\AlertType;

Dialog::alert('Unsaved changes', 'Save before closing?')
    ->type(AlertType::Warning)
    ->action('Save', fn () => $this->save(), key: 'save', primary: true)
    ->action("Don't save", DiscardDraft::class, key: 'discard', style: 'destructive')
    ->action('Cancel', style: 'cancel');
```

| Argument | Meaning |
|---|---|
| `$label` | The text on the button |
| `$callback` | What a press of this button runs. See [Responding](#responding) |
| `key` | A name for the button that comes back with the answer, whatever the label's language |
| `style` | `default`, `cancel` or `destructive`. macOS draws a destructive button in red |
| `primary` | The button Return presses. Without one, Return presses the first button |

Escape presses the first button with the `cancel` style. An alert with no buttons gets one OK button. `type()` takes `AlertType::Info`, the default, `Warning` or `Error`, which shows a caution triangle.

`alert()` also takes its buttons as a third argument, the way mobile's `Dialog::alert()` does, so a line written for a phone runs here too:

```php
Dialog::alert('Delete project?', 'This cannot be undone.', [
    ['label' => 'Delete', 'style' => 'destructive'],
    ['label' => 'Cancel', 'style' => 'cancel'],
]);
```

## File panels

```php
// Several files.
Dialog::pickFiles()->multiple()
    ->pathsSelected(fn (PathsSelected $event) => $this->files = $event->paths);

// A folder.
Dialog::pickFolders()
    ->pathsSelected(fn (PathsSelected $event) => $this->folder = $event->path());

// Where to save. The panel saves nothing itself.
Dialog::saveFile()->defaultPath(storage_path('exports/report.pdf'))
    ->pathsSelected(fn (PathsSelected $event) => $this->export($event->path()));
```

`$event->paths` is always a list of absolute paths, and `path()` gives the first one.

| Option | What it does |
|---|---|
| `title($title)` | The text that tells the user what to pick |
| `defaultPath($path)` | A folder to open in, or a file path whose name a save panel fills in |
| `button($label)` | The label of the confirm button |
| `multiple()` | More than one item may be picked |
| `files()`, `folders()` | Only files, or only folders, may be picked |
| `withHiddenFiles()` | Hidden files are shown |
| `dontResolveSymlinks()` | An alias is answered as the alias file itself |
| `filter($name, $extensions)` | Allows these extensions. More than one filter adds a "Format:" pop-up |

`filter('Everything', ['*'])` allows every file.

## Sheets

`asSheet()` shows the dialog as a sheet on the window of the screen that asks, or on the window you name:

```php
Dialog::alert('Delete project?', 'This cannot be undone.')->asSheet();
Dialog::pickFiles()->asSheet('settings');
```

Use a sheet for anything about one window. A sheet holds up its own window only, where an alert on its own holds up every window of the app until it is answered. A window shows one sheet at a time, and the next one waits its turn.

## Ids and data

Each dialog has an id, which every answer carries. `id()` sets one, and without it the dialog makes one up. A dialog shown under the id of an open one replaces it, and the one it replaces hears `Cancelled`.

`data()` gives a dialog small values that every answer carries, so a listener knows what the answer is about:

```php
Dialog::alert('Delete project?', 'This cannot be undone.')
    ->id('delete-project')
    ->data(['project' => $project->id])
    ->action('Delete', key: 'delete', style: 'destructive')
    ->action('Cancel', style: 'cancel');
```

Data takes strings, numbers, booleans, `null` and arrays of those, two levels deep. Pass a model's id, and look the model up when the answer arrives.

## Showing it yourself

A dialog held in a variable shows when you call `show()`, or when the variable goes away:

```php
$dialog = Dialog::pickFiles()->title('Pick a report');

if ($this->wantsFolders) {
    $dialog->folders();
}

$dialog->show();
```

Call `show()` yourself whenever the dialog lives longer than one statement. It throws when the dialog is refused, where a dialog that shows itself reports the refusal to Laravel's exception handler.

## Responding

Every place that takes a callback takes a closure, an invokable object, a callable array, a callback class or an event class. Besides a button's own callback, each answer has a method: `buttonPressed()`, `pathsSelected()` and `cancelled()`.

```php
use App\Callbacks\ConfirmImport;
use App\Events\ImportPostponed;
use SuperNative\Desktop\Dialog\Events\ButtonPressed;

Dialog::alert('Import 2,000 rows?', 'This replaces the current list.')
    ->data(['import' => $import->id])
    ->action('Import', ConfirmImport::class, key: 'import', primary: true)
    ->action('Later', ImportPostponed::class, key: 'later')
    ->action('Cancel', style: 'cancel')
    ->buttonPressed(fn (ButtonPressed $event) => Log::info("Pressed {$event->label}"));
```

A callback class has a `handle()` method that receives the answer. An event class is built from the answer's values that its constructor names, and dispatched. Generate either one:

```shell
php artisan native:make-callback ConfirmImport --for=ButtonPressed
php artisan native:make-event ImportPostponed --for=ButtonPressed
```

Then the answer fires as an event, for Laravel's listeners and then for the screen that asked:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Desktop\Dialog\Events\ButtonPressed;
use SuperNative\Desktop\Dialog\Events\Cancelled;

#[On(ButtonPressed::class, when: ['key' => 'delete'])]
public function deleteConfirmed(array $data): void
{
    Project::find($data['project'])?->delete();
}

#[On(Cancelled::class, when: ['id' => 'delete-project'])]
public function deleteAbandoned(): void
{
    $this->status = 'Kept the project';
}
```

`Event::listen(ButtonPressed::class, ...)` hears every press of every alert in the app.

| Answer | Properties | When |
|---|---|---|
| `ButtonPressed` | `index`, `label`, `id`, `key`, `data` | A button was pressed, also with Return or Escape |
| `PathsSelected` | `paths`, `id`, `data`, and `path()` | The user confirmed a panel |
| `Cancelled` | `id`, `data` | A panel was cancelled, or a sheet's window closed |

A press runs the button's own callback, then `buttonPressed()`, then Laravel's listeners, then the screen. `event()` on an alert fires a class of your own in place of `ButtonPressed`. [Responding to Events](../the-basics/responding-to-events) explains each form in full.

### Who owns a dialog

A dialog belongs to the screen that asked for it. Its callbacks run with that screen's window as the current window, and the screen paints afterwards. When the screen goes, by a navigation or a closed window, the dialog closes and nothing runs.

A dialog asked for outside a screen, as in `boot()` or a listener, has no owner. Its callbacks run with no window current, and every open screen that listens hears the answer. So when the work must happen even if the user navigates away, ask for the dialog outside a screen, or give it a callback class.

### From a job, a task or a child process

A dialog asked for in a job, an async task or a child process is shown by the app, with no owner. Its callbacks run in the app's PHP when the user answers, even when the job has long finished. A class name travels as it is and the app builds it fresh, so give such a dialog a callback class or an event class:

```php
use App\Callbacks\ConfirmImport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use SuperNative\Desktop\Facades\Dialog;

class ImportRows implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $importId) {}

    public function handle(): void
    {
        Dialog::alert('Import 2,000 rows?', 'This replaces the current list.')
            ->data(['import' => $this->importId])
            ->action('Import', ConfirmImport::class, primary: true)
            ->action('Cancel', style: 'cancel');
    }
}
```

A closure travels as a copy, so assigning to `$this` inside it changes the copy, which nobody sees. A sheet needs a window key there: `asSheet('editor')`.

## Recipe: choosing an export folder

A settings screen lets the user pick the folder exports go to, and remembers it in [Settings](../data/settings):

```php
use SuperNative\Desktop\Dialog\Events\PathsSelected;
use SuperNative\Desktop\Facades\Dialog;
use SuperNative\Desktop\Facades\Settings;

public function chooseExportFolder(): void
{
    Dialog::pickFolders()
        ->title('Choose where exports go')
        ->button('Use this folder')
        ->asSheet()
        ->pathsSelected(function (PathsSelected $event) {
            Settings::set('exports.folder', $event->path());

            $this->exportFolder = $event->path();
        });
}
```

## Testing

`Dialog::fake()` records each dialog and lets your test answer it:

```php
use SuperNative\Desktop\Facades\Dialog;

$fake = Dialog::fake();

$screen->confirmDelete();

Dialog::assertAlerted(fn (array $alert) => $alert['title'] === 'Delete project?');

$fake->pressButton('delete');

expect($screen->deleted)->toBeTrue();
```

`pressButton()` takes a key, a label or an index. `select($paths)` confirms a panel with those paths, and `cancel()` cancels a dialog. Without an id, each answers the dialog of its kind that has waited longest. The callbacks run as in the app and the answer goes through Laravel's dispatcher, so `Event::fake()` records it. `#[On]` handlers do not run, as the fake has no screens.

The assertions are `assertShown()`, `assertAlerted()`, `assertPickedFiles()`, `assertPickedFolders()`, `assertSavePanelShown()`, `assertShownAsSheet()`, `assertShownTimes()` and `assertNothingShown()`. See [Fakes](../testing/fakes).
