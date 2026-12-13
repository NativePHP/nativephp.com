---
title: Security
order: 200
---

A desktop app runs on a machine you do not control, as the user who opened it, with everything that user may read and write. This page gathers the advice that keeps your app, your servers and your users safe. Read it before you hand your app to anyone.

## Secrets

Everything your app needs to run travels inside it: your code, your `vendor` folder and your `.env` file. A user who opens the app's folder can read all of it. So treat every value in the app as public:

- Keep secrets that only your server should know, such as a payment provider's secret key or your cloud credentials, out of the app's `.env`. Put them on your server, and let the app call your server.
- Give each user a token of their own, for example after they log in, and let it expire. A token that one install leaks then opens one account, not all of them.
- Always talk to your servers over HTTPS, and leave certificate checks on. PHP in your app checks every certificate, so never reach for `Http::withoutVerifying()` to get past an error.

A build made with `native:run` carries your `.env` as it stands, and the SQLite files in your project's `database` folder too. Keep that in mind before you share one. To leave files out of the app, list them in `cleanup_exclude_files` in `config/native/desktop.php`:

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

Your app's database, its settings and its logs are files in the user's account, and anyone with access to that account can read them. Encrypt what would hurt if it leaked, such as an access token or an API key the user gave you:

```php
use SuperNative\Desktop\Facades\Settings;

Settings::set('auth.token', $token)->encrypt();
```

For values you store yourself, in a model or a file, use Laravel's `Crypt`:

```php
use Illuminate\Support\Facades\Crypt;

$account->update(['api_key' => Crypt::encryptString($apiKey)]);
```

[Settings](../data/settings) explains how encrypted settings behave.

Keep secrets out of your logs as well. A log line with a token in it sits in a plain file on the user's disk.

## Files and folders

Your app may read and write everything the user may. Keep to the places the user expects your app to touch: the files they picked in a [dialog](../desktop-features/dialogs-and-alerts), and the folders of Laravel's disks, such as `documents` and `downloads`. [Files](../data/files) lists the disks.

<x-docs.badge label="macOS" /> macOS asks the user the first time your app reads or writes their Desktop, Documents or Downloads folder. The user may say no, and then those calls fail. Handle that failure, and only touch those folders when the user asked for something there.

## Input from outside

Treat anything that reaches your app from outside as untrusted, as you treat a web request. Validate it before you act on it:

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

`Browser::open()` hands a link to whichever app handles its scheme, and that can be any app on the machine. Before you open a URL that came from outside, check it against the schemes and hosts you expect:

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

Pass a [child process](../background-work/child-processes) its command as an array, one argument per element. Each element reaches the program as it is, so a file name with a space or a `;` in it stays one argument:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::start(['ffmpeg', '-i', $path, $output], 'encode');
```

A command is never run through a shell. If you start one yourself, as `['sh', '-c', '...']`, never build that string from input you did not write.

## Pages of your app in a web view

A [web view](../edge-components/web-view) may show a page of your own app, served by your app's Laravel. Script on that page can reach the routes of your app, so protect them as you protect a website: with `auth` middleware, with `@csrf` in your forms, and with validation of every request.

A web view that shows a page from the internet runs that site's script once you turn on `javascript`. Turn it on only for sites you trust.

## Your dependencies

Your whole `vendor` folder ships inside your app, so a hole in one of your packages ships too. Run `composer audit` before you share a build, and keep your packages up to date.
