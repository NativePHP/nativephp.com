---
title: Filesystem Watcher
order: 400
---

The [filesystem watcher plugin](https://github.com/NativePHP/plugin-watcher) tells your app when files change in the folders you choose. You give a watch a name and one or more paths, and each batch of changes fires a `PathsChanged` event:

```php
use NativePHP\Watcher\Facades\Watcher;

Watcher::watch('inbox', storage_path('app/inbox'))
    ->recursive()
    ->ignore(['.DS_Store', '*.tmp']);
```

The plugin listens to the operating system's own file change events, so a watch costs next to nothing while nothing changes.

## Installing

Require the package and register it. Your app's next build includes it:

```shell
composer require nativephp/plugin-watcher
php artisan native:plugin:register nativephp/plugin-watcher
```

## Starting a watch

`watch()` takes a name of your choosing and a path, or a list of paths. A path may be a folder or a single file, and it must be absolute. The watch starts at the end of the statement, as a dialog shows:

```php
Watcher::watch('projects', [
    $home.'/Code/acme',
    $home.'/Code/billing',
])->recursive();
```

| Method | What it does |
|---|---|
| `recursive()` | Hear changes in folders inside the watched folders too. Without it, a watch hears the folder itself and what is directly in it. |
| `ignore($patterns)` | Leave out the paths that match. A pattern without a slash, such as `.git` or `*.log`, matches any part of a path. A pattern with a slash, such as `build/*.map`, matches from the watched path onwards. |
| `changed($callback)` | Run a callback for each batch, before the event fires. See [A callback](#a-callback). |
| `event($class)` | Fire your own event class in place of `PathsChanged`. See [Your own event class](#your-own-event-class). |
| `start()` | Start the watch at once, and return its handle. |

A path that does not exist throws a `WatchFailedException`, and a relative path throws an `InvalidArgumentException`, both on the line that started the watch. When a name is already watched, the new watch takes its place. A callback or event class the old watch had carries over, unless you give the new one its own.

### When your app starts

To watch a folder for as long as your app runs, start the watch in the `boot()` method of `app/Providers/NativeAppServiceProvider.php`. A closure there is the simplest way to respond to its changes:

```php
namespace App\Providers;

use App\Jobs\ImportDrops;
use NativePHP\Watcher\Events\PathsChanged;
use NativePHP\Watcher\Facades\Watcher;
use SuperNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        Window::open('main');

        Watcher::watch('drop-folder', storage_path('app/drop'))
            ->ignore('*.part')
            ->changed(fn (PathsChanged $event) => ImportDrops::dispatch($event->changes));
    }
}
```

A watch lasts until you stop it or your app quits. The next launch starts it again through `boot()`. During development, the closure keeps working across a hot reload, as [During development](#during-development) explains.

### From a component

You may also start a watch in a component's action. A closure that updates the component is what most people try first:

```php
public function watchInbox(): void
{
    Watcher::watch('inbox', storage_path('app/inbox'))
        ->changed(fn (PathsChanged $event) => $this->files = $event->changes); // [tl! remove]
}
```

`changed()` throws an `InvalidArgumentException` here, as the closure uses the component's `$this`. Unlike a dialog, a watch outlives the component that started it, and a component the user comes back to is a new one, which never reconnects to the old closure. A closure that does not use `$this` is fine.

Instead, respond in two places. A Laravel listener in your app does the work, and runs whether the component is open or not. `#[On]` on the component updates what it shows. Every open copy of the component hears the batch, with its own window current, including one the user comes back to or opens in a second window:

```php
use NativePHP\Watcher\Events\PathsChanged;
use NativePHP\Watcher\Facades\Watcher;
use SuperNative\Core\Attributes\On;
use SuperNative\Core\Edge\NativeComponent;

class Inbox extends NativeComponent
{
    public array $files = [];

    public function watchInbox(): void
    {
        Watcher::watch('inbox', storage_path('app/inbox'));
    }

    #[On(PathsChanged::class, when: ['alias' => 'inbox'])]
    public function refresh(array $changes): void
    {
        foreach ($changes as $change) {
            $this->files[] = basename($change['path']);
        }
    }
}
```

```php
namespace App\Listeners;

use App\Jobs\ImportFile;
use NativePHP\Watcher\Events\PathsChanged;

class ImportInboxFiles
{
    public function handle(PathsChanged $event): void
    {
        if ($event->alias !== 'inbox') {
            return;
        }

        foreach ($event->changes as $change) {
            if ($change['kind'] === 'created' && is_file($change['path'])) {
                ImportFile::dispatch($change['path']);
            }
        }
    }
}
```

A listener hears every watch, so it checks the name first, as `when` does on the component. The watch goes on when the user navigates away or closes the window, until `Watcher::stop('inbox')` ends it.

#### With your own event class

`event()` gives the watch an event class of its own, so neither the listener nor the component has to check the name. The class reaches components only when it implements `BroadcastsGlobally`. Without it, only Laravel's listeners hear it:

```php
namespace App\Events;

use SuperNative\Core\Contracts\BroadcastsGlobally;

class InboxChanged implements BroadcastsGlobally
{
    public function __construct(public string $alias, public array $changes) {}
}
```

```php
// In the component's action...
Watcher::watch('inbox', storage_path('app/inbox'))->event(InboxChanged::class);

// In the listener...
public function handle(InboxChanged $event): void

// On the component...
#[On(InboxChanged::class)]
public function refresh(array $changes): void
```

[Responding to Events](../../the-basics/responding-to-events) explains [a Laravel listener](../../the-basics/responding-to-events#a-laravel-listener), [`#[On]` on a component](../../the-basics/responding-to-events#on-a-component) and [what runs first](../../the-basics/responding-to-events#what-runs-first). [Filtering with when](../../components/events#filtering-with-when) covers `when`, and [Who hears what](../../digging-deeper/broadcasting#who-hears-what) which windows hear an event.

## Changing a watch

`Watcher::get()` returns the handle of a running watch, or `null` when no watch has that name. `start()` returns the same handle. The handle's methods take effect at once:

```php
$watch = Watcher::get('projects');

$watch->add($home.'/Code/payroll');
$watch->remove($home.'/Code/billing');

$watch->paths();
// ['/Users/ada/Code/acme', '/Users/ada/Code/payroll']
```

A path you add hears only what changes after it was added. Changes in the other paths keep arriving while the watch changes, so none is lost or heard twice.

Removing the last path leaves the watch running with no paths at all, so a name can stay in place while the user picks folders. You may also start a watch without paths, and add them later:

```php
Watcher::watch('projects')->recursive();

// Later, once the user picked a folder...
Watcher::get('projects')->add($folder);
```

| Method | What it does |
|---|---|
| `Watcher::get($name)` | The handle of the watch, or `null` |
| `Watcher::all()` | Every running watch's handle, by name |
| `Watcher::stop($name)` | Stop the watch. Returns `false` when no watch had that name. |
| `$watch->paths()` | The watch's paths, in the order they were added |
| `$watch->add($paths)` | Watch one or more paths more |
| `$watch->remove($paths)` | Stop watching one or more paths |
| `$watch->changed($callback)` | Replace the watch's callback, or pass `null` to remove it |
| `$watch->stop()` | Stop the watch |

## What arrives

Each batch of changes fires `NativePHP\Watcher\Events\PathsChanged`, with two properties:

- `alias`: the name of the watch.
- `changes`: a list of changes, each an array with a `path` and a `kind`.

```php
[
    ['path' => '/Users/ada/Code/acme/notes.md', 'kind' => 'modified'],
    ['path' => '/Users/ada/Code/acme/draft.md', 'kind' => 'renamed'],
    ['path' => '/Users/ada/Code/acme/final.md', 'kind' => 'renamed'],
]
```

| Kind | When |
|---|---|
| `created` | A file or folder was created |
| `modified` | A file's contents or its attributes changed |
| `removed` | A file or folder was removed |
| `renamed` | A file or folder was moved. A rename within a watched folder gives two changes, one for the old path and one for the new. |

A batch gathers what changed within about a third of a second, and names each path once. Copying many files at once arrives as several batches of up to a few dozen changes each. Each path starts with the path you gave the watch, even when that path is a link to another folder.

When a watched folder itself is removed, the batch holds `removed` for it, and the watch goes on. When the folder is created again, the batch holds `created`, and its changes arrive once more.

## Responding to changes

You may respond to a batch with a callback, with a Laravel listener, with `#[On]` on a component, or with your own event class. They run in this order: the callback, then Laravel's listeners, then the components that listen. The callback and the listeners run in your app's PHP, with no window current. [From a component](#from-a-component) shows a listener and `#[On]` working together.

<aside>

#### Writing into a watched folder

A listener that writes into a folder it watches sets off another batch, which runs the listener again. Write your output somewhere else, or `ignore()` the files your listener writes.

</aside>

### A callback

`changed()` takes what a menu item's `clicked()` takes, by the same rules: a closure, an invokable object, a callable array, a callback class or an event class. Anything else throws an `InvalidArgumentException` on the line that gave it. A later `changed()` replaces the earlier one.

```php
use App\Callbacks\ReindexProject;
use App\Events\ProjectFilesChanged;
use NativePHP\Watcher\Events\PathsChanged;

// A closure...
Watcher::watch('notes', $folder)
    ->changed(fn (PathsChanged $event) => Log::info(count($event->changes).' notes changed'));

// A callback class, with a handle() method that receives the event...
Watcher::watch('acme', $home.'/Code/acme')
    ->recursive()
    ->changed(ReindexProject::class);

// An event class, built from the event's values and dispatched...
Watcher::watch('billing', $home.'/Code/billing')
    ->recursive()
    ->changed(ProjectFilesChanged::class);
```

An event class given to `changed()` is built from `alias` and `changes`, as far as its constructor names them, and dispatched before `PathsChanged`, which still fires after it. A component hears it only when it implements `BroadcastsGlobally`.

You may generate a callback class with `native:make-callback`. Give `--for` the event's full class name, so `handle()` receives a `PathsChanged`:

```shell
php artisan native:make-callback ReindexProject --for="NativePHP\Watcher\Events\PathsChanged"
```

`native:make-event` does not know the watcher's event, so write an event class yourself, with a constructor that names `alias` and `changes`.

[Menus](../../desktop-features/menus#responding-to-clicks) and [Dialogs and Alerts](../../desktop-features/dialogs-and-alerts#responding) show the same forms, and [Responding to Events](../../the-basics/responding-to-events) explains each in full. A closure that uses a component's `$this` is the one exception: it throws, as [From a component](#from-a-component) explains.

### Your own event class

`event()` fires your event class in place of `PathsChanged`, as `InboxChanged` does in [From a component](#from-a-component).

- `event()` checks that the class exists. Anything else throws an `InvalidArgumentException`.
- The class is built from `alias` and `changes`, as far as its constructor names them. A constructor that needs anything else is reported through Laravel's exception handler, with the watch's name in the message, and nothing else runs for that batch.
- The callback gets your class, and your listeners and `#[On]` handlers listen for it.
- A component hears your class only when it implements `BroadcastsGlobally`. Without it, the class reaches Laravel's listeners only.

`event()` differs from an event class given to `changed()`. `event()` swaps the class a batch fires: `PathsChanged` does not fire. An event class given to `changed()` is dispatched in its turn as the callback, and `PathsChanged` still fires after it.

## From a job, a task or a child process

`watch()`, `get()`, `all()`, `stop()` and each method of the handle work from a job, an async task and a child process too. They act on the watches of your app's PHP, and the callbacks run there, also after the job has finished. A closure crosses as a copy, so prefer a callback class or an event class. An invokable object cannot cross, and throws a `ForwardingException` on the line that gave it.

```php
use App\Callbacks\ImportReport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use NativePHP\Watcher\Facades\Watcher;

class WatchReports implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $folder) {}

    public function handle(): void
    {
        Watcher::watch('reports', $this->folder)->changed(ImportReport::class);
    }
}
```

## During development

While hot reload is on, as in a build from `php artisan native:run`, your watches keep running across a reload in place, and their changes reach the new PHP. `boot()` does not run again, and does not need to.

- **A class name**, given to `changed()` or `event()`, always works. The new PHP runs the class from the new code.
- **A closure** travels with its watch as text, with the values it captured. After a reload, the new PHP builds it again from that text and runs it. A shipped app sends no text and keeps its closures in PHP.
- **A closure from a component that starts on the same line as another closure** stays in PHP, as whether it uses `$this` cannot be told. A reload loses it, and the log says so once. Write it on a line of its own.
- **A closure that cannot become text**, such as one that captured an open file, stays in PHP. A reload loses it, and the log says so once.

When a reload has to restart the whole app, as it does when a worker is still busy, your watches end with it. They come back at the next launch, through `boot()`.

## Protected folders

The operating system may guard some folders, such as Desktop, Documents and Downloads. The first time your app watches one of them, the user may be asked to allow it.

## Testing

Your tests run without the app, so a watch has no shell to go to. You may stand in for the shell with `SuperNative\Desktop\Testing\BridgeFake`, which records each call and answers with what you set. `watch()` first asks the shell for the watch the name had, so answer `Watcher.All` as well:

```php
use NativePHP\Watcher\Facades\Watcher;
use SuperNative\Desktop\Testing\BridgeFake;

it('watches the drop folder', function () {
    $bridge = BridgeFake::enable()
        ->respondTo('Watcher.All', ['watches' => []])
        ->respondTo('Watcher.Watch', []);

    Watcher::watch('drop-folder', storage_path('app/drop'));

    $bridge->assertCalled('Watcher.Watch', fn (array $params) => $params['alias'] === 'drop-folder');
});
```

No file system event reaches your tests, so to test a listener, fire the event yourself:

```php
use App\Jobs\ImportFile;
use Illuminate\Support\Facades\Bus;
use NativePHP\Watcher\Events\PathsChanged;

it('imports a dropped file', function () {
    Bus::fake();

    event(new PathsChanged('drop-folder', [
        ['path' => base_path('tests/fixtures/invoice.pdf'), 'kind' => 'created'],
    ]));

    Bus::assertDispatched(ImportFile::class);
});
```

## See also

- [Responding to Events](../../the-basics/responding-to-events): every way to respond, side by side.
- [Menus](../../desktop-features/menus#responding-to-clicks): the same callback forms, for a click.
- [Jobs](../../background-work/jobs): handing the work for each file to a job.
