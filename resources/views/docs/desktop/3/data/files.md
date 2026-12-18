---
title: Files
order: 300
---

Inside your app, Laravel's `Storage` facade has a disk for each of the user's common folders, with nothing to add to `config/filesystems.php`:

```php
use Illuminate\Support\Facades\Storage;

Storage::disk('documents')->put('Invoices/2026-10.pdf', $pdf);

Storage::disk('downloads')->exists('export.csv');
```

## The disks

| Disk | Folder |
|---|---|
| `user_home` | `~` |
| `desktop` | `~/Desktop` |
| `documents` | `~/Documents` |
| `downloads` | `~/Downloads` |
| `music` | `~/Music` |
| `pictures` | `~/Pictures` |
| `videos` | `~/Movies` |
| `app_data` | `~/Library/Application Support`, where every app keeps its data |
| `user_data` | A folder for your app, inside its storage folder |

Each disk is a `local` disk with `throw` off, so a read or a write that fails returns `null` or `false`, and a listing leaves symbolic links out. These names are reserved: a disk you define under one of them is replaced inside the app.

The files and programs your app ships with are on two read-only disks of their own, `bundled` and `bundled_bin`. See [Bundled Files](bundled-files).

## Your app's own files

For files that belong to your app, such as exports, caches or attachments, use `user_data`:

```php
Storage::disk('user_data')->put('attachments/'.$note->id.'.png', $image);
```

It sits inside your app's storage folder, beside your logs and your database. Nothing on the disk can reach those.

## Asking the user

The first time your app reads or writes in Desktop, Documents or Downloads, the system asks the user for permission. If they say no, calls on that disk fail until they allow your app in System Settings. Keep your app's files in `user_data`, and let the user pick where an export goes with a save panel:

```php
use SuperNative\Desktop\Dialog\Events\PathsSelected;
use SuperNative\Desktop\Facades\Dialog;

Dialog::saveFile()
    ->title('Export the invoices')
    ->pathsSelected(fn (PathsSelected $event) => $this->export($event->path()));
```

See [Dialogs and Alerts](../desktop-features/dialogs-and-alerts) for the file panels, and [Files and Links](../desktop-features/files-and-links) for showing a file in the Finder or opening it.

## In child processes and tests

A PHP child process started with `ChildProcess::php()` or `artisan()` gets the same disks. A program started with `ChildProcess::start()` does not, so pass it the paths it needs in `env`. See [Child Processes](../background-work/child-processes).

Outside your app, as under `php artisan` in your terminal or in a test, the disks do not exist, and `Storage::disk('documents')` throws. In a test, use Laravel's fake:

```php
use Illuminate\Support\Facades\Storage;

it('exports the invoices', function () {
    Storage::fake('documents');

    // ...press the export button...

    Storage::disk('documents')->assertExists('Invoices/2026-10.pdf');
});
```
