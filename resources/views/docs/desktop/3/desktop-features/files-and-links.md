---
title: Files and Links
order: 1100
---

Your app may open links in the user's other apps, open and reveal files, and move files to the Trash. It may also be the app that opens a file type or a link scheme of its own.

```php
use SuperNative\Desktop\Facades\AppShell;
use SuperNative\Desktop\Facades\Browser;

Browser::open('https://nativephp.com/docs');

AppShell::showInFolder(storage_path('exports/report.pdf'));
```

## Using it

### Opening a link

`Browser::open()` hands a URL to the app the user has set as the default for its scheme: a browser for `https://`, a mail app for `mailto:`, Slack for `slack://`. `AppShell::openExternal()` is the same call under another name:

```php
Browser::open('https://nativephp.com');
Browser::open('mailto:support@example.com');
AppShell::openExternal('slack://open');
```

A link can reach any app on the computer. Check a URL that came from outside, such as the user's input or a server's response, against the schemes and hosts you expect before you open it.

### Files

```php
AppShell::showInFolder(storage_path('exports/report.pdf'));   // reveals it in Finder
AppShell::openFile(storage_path('exports/report.pdf'));       // opens it in its default app
AppShell::trashFile(storage_path('exports/old.csv'));         // moves it to the Trash
```

Each path must be absolute, so build it with `storage_path()` or `base_path()`. Opening a file does not add it to the app's recent documents. Call `AppShell::addRecentDocument()` as well when you want it there.

### When a call fails

Every call above answers `true` when it worked and `false` when the system refused. A refusal never throws: the reason goes to Laravel's log as a warning, so the call can sit in a button's handler without a `try`:

```php
if (! AppShell::trashFile(storage_path('exports/old.csv'))) {
    $this->error = 'The file could not be moved to the Trash.';
}
```

```
local.WARNING: AppShell::trashFile() could not act on /Users/me/app/storage/exports/old.csv: “old.csv” doesn’t exist.
```

A mistake in your own code throws an `InvalidArgumentException` before anything happens: a URL without a scheme, such as `'nativephp.com'`, or a path that is relative or starts with `~`. `Browser::open()` answers `false` for a `file:` URL, and points you to `openFile()`.

### Opening files and links with your app

Your app may open its own link scheme, such as `atlas://projects/7`, and its own file types. Name them in `config/native/desktop.php`:

```php
'deeplink_scheme' => env('NATIVEPHP_DEEPLINK_SCHEME'),   // 'atlas', without '://'

'document_types' => ['atlas', 'public.json'],
```

`document_types` takes file extensions, with or without the dot, and type identifiers such as `public.json`. Both keys are written into the app when it is built, so run `php artisan native:run` again after you change them.

A link with your scheme fires `OpenedFromURL`, and a file opened from Finder or dropped on the Dock icon fires `OpenFile`. A file or a link that starts the app waits until the app has finished starting, so it arrives after `ApplicationBooted`.

## Responding

`OpenFile` and `OpenedFromURL` go to Laravel's listeners first, then to the screen of every open window that listens:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Desktop\AppShell\Events\OpenedFromURL;
use SuperNative\Desktop\AppShell\Events\OpenFile;

#[On(OpenFile::class)]
public function openFile(string $path): void
{
    $this->document = file_get_contents($path);
}

#[On(OpenedFromURL::class)]
public function openLink(string $url): void
{
    $this->navigate(parse_url($url, PHP_URL_PATH) ?? '/');
}
```

A listener in a service provider hears them while no window is open, too. [Responding to Events](../the-basics/responding-to-events) explains listeners and screens in full.

### From a job, a task or a child process

`Browser::open()` and the file calls work the same from a job, an async task and a child process. The `OpenFile` and `OpenedFromURL` events arrive in the app only.

## Recipe: opening a project file

A project file double-clicked in Finder opens in the editor window, and joins the recent documents:

```php
use App\Models\Project;
use Illuminate\Support\Facades\Event;
use SuperNative\Desktop\AppShell\Events\OpenFile;
use SuperNative\Desktop\Facades\AppShell;
use SuperNative\Desktop\Facades\Window;

Event::listen(OpenFile::class, function (OpenFile $event) {
    $project = Project::firstOrCreate(['path' => $event->path]);

    AppShell::addRecentDocument($event->path);

    Window::navigate("/projects/{$project->id}");
});
```

## Testing

`Browser::fake()` and `AppShell::fake()` record each call, answer `true`, and reach nothing on your computer. A mistake in your code still throws on the fakes:

```php
use SuperNative\Desktop\Facades\AppShell;
use SuperNative\Desktop\Facades\Browser;

it('opens the docs', function () {
    Browser::fake();

    $screen->openDocs();

    Browser::assertOpened('https://nativephp.com/docs');
});

it('reveals the export', function () {
    $shell = AppShell::fake();

    $screen->export();

    AppShell::assertShowInFolder(storage_path('exports/report.pdf'));
    expect($shell->openExternalCalls)->toBe([]);
});
```

`Browser::fake()` has `$openCalls`, `assertOpened()` and `assertNothingOpened()`. `AppShell::fake()` has `$showInFolderCalls`, `$openFileCalls`, `$trashFileCalls` and `$openExternalCalls`, with `assertShowInFolder()`, `assertOpenedFile()`, `assertTrashedFile()` and `assertOpenedExternal()`. See [Fakes](../testing/fakes).
