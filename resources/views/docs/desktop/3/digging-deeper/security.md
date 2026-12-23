---
title: Security
order: 200
---

A desktop app runs on a machine you do not control, as the user who opened it, with everything that user may read and write. Read this page before you hand your app to anyone.

## Secrets

Your code, your `vendor` folder and your `.env` file travel inside your app, and a user who opens the app's folder can read all of it. So treat every value in the app as public:

- Keep secrets that only your server should know, such as a payment provider's secret key or your cloud credentials, out of the app's `.env`. Put them on your server, and let the app call your server.
- Give each user a separate token, for example after they log in, and let it expire. A token that one install leaks then opens one account, not all of them.
- Always talk to your servers over HTTPS, and leave certificate checks on. PHP in your app checks every certificate, so never reach for `Http::withoutVerifying()` to get past an error.

A build made with `native:run` carries your `.env` as it stands, and the SQLite files in your project's `database` folder too, so keep that in mind before you share one. To leave files out of the app, list them in `cleanup_exclude_files` in `config/native/desktop.php`:

```php
'cleanup_exclude_files' => [
    'build',
    'temp',
    'content',
    'node_modules',
    'auth.json',
    '*/tests',
    'resources/designs',
],
```

## Storing the user's data

Your app's database, its settings and its logs are files anyone with access to the user's account can read. Encrypt what would hurt if it leaked, such as an access token the user gave you:

```php
use SuperNative\Desktop\Facades\Settings;

Settings::set('auth.token', $token)->encrypt();
```

For values you store yourself, in a model or a file, use Laravel's `Crypt`:

```php
use Illuminate\Support\Facades\Crypt;

$account->update(['api_key' => Crypt::encryptString($apiKey)]);
```

Keep secrets out of your logs too, as a log is a plain file on the user's disk.

## Files and folders

Your app may read and write everything the user may, so keep to the places the user expects your app to touch: the files they picked in a [dialog](../desktop-features/dialogs-and-alerts), and the folders of Laravel's [disks](../data/files), such as `documents` and `downloads`.

<x-docs.badge label="macOS" /> macOS asks the user the first time your app reads or writes their Desktop, Documents or Downloads folder, and calls fail when they say no. Handle that failure, and only touch those folders when the user asked for something there.

## Input from outside

Treat anything that reaches your app from outside as you treat a web request, and validate it before you act on it:

- A link with your app's scheme, which any web page or app may open. `OpenedFromURL` hands you the whole URL.
- A file the user opened with your app, through `OpenFile`.
- The address a [web view](../edge-components/web-view) reports when a page loads. The page picks it.
- What the clipboard holds, the output of a child process, and the answer of any server.

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Desktop\AppShell\Events\OpenedFromURL;

#[On(OpenedFromURL::class)]
public function openLink(string $url): void
{
    $path = parse_url($url, PHP_URL_PATH);

    if (! is_string($path) || ! preg_match('#^/invoices/\d+$#', $path)) {
        return;
    }

    $this->navigate($path);
}
```

Never pass such input to `unserialize()`. It can build any class your app has and run its code. Use `json_decode()` for data from outside.

## Opening links and files

`Browser::open()` hands a link to whichever app handles its scheme, which can be any app on the machine. Check a URL that came from outside against the schemes and hosts you expect:

```php
use SuperNative\Desktop\Facades\Browser;

$host = parse_url($url, PHP_URL_HOST);

$allowed = ['example.com', 'docs.example.com'];

if (str_starts_with($url, 'https://') && in_array($host, $allowed, true)) {
    Browser::open($url);
}
```

`AppShell::openFile()` opens a file with its default app. Open the files your app wrote, or the ones the user picked, and not a path that came from outside.

## Running other programs

Pass a [child process](../background-work/child-processes) its command as an array, so a file name with a space or a `;` in it stays one argument:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::start(['ffmpeg', '-i', $path, $output], 'encode');
```

If you start a shell yourself, as `['sh', '-c', '...']`, never build its string from input you did not write.

## Pages of your app in a web view

Script on a [page of your app in a web view](../edge-components/web-view) can reach your app's routes, so protect them as you protect a website: with `auth` middleware, `@csrf` in your forms and validation of every request.

That script may also call your plugins' bridge functions, show alerts and hear every native event, and so may any script the page loads. Load script that ships with your app, and take extra care with script from other sites or HTML built from user input.

A web view that shows a page from the internet runs that site's script once you turn on `javascript`. Turn it on only for sites you trust.

## Your dependencies

Your whole `vendor` folder ships inside your app, so a hole in one of your packages ships too. Run `composer audit` before you share a build, and keep your packages up to date.
