---
title: PHP
order: 300
---

Your app carries its own PHP, built into the app itself. There is no `php` program inside it and nothing for the user to install. That PHP runs your components, your web view pages, your async tasks, your jobs, your scheduled tasks and your PHP child processes.

## The PHP version

`php artisan native:install mac` picks the PHP version for your app. It takes the minor version your own machine runs, such as 8.4, or the nearest one there is a build of, and writes the exact version into `nativephp.lock` at the root of your project:

```json
{
    "php": {
        "version": "8.4.27",
        "icu": false
    }
}
```

Commit this file, so everyone who works on the app builds it with the same PHP.

Composer resolves your dependencies against the PHP on your machine, and the app runs the PHP in the lock. So `php artisan native:run mac` stops when the two minor versions differ. Switch your machine to the locked version, or move the app to yours: set `php.version` in `nativephp.lock` to your machine's minor version, then install again:

```shell
php artisan native:install mac --force
```

## Extensions

The extensions come with your app's PHP build. Check for one with `extension_loaded()` in your app when you depend on it.

The `intl` extension needs ICU, which makes the app larger, so it is left out unless you ask for it:

```shell
php artisan native:install mac --with-icu
```

The choice is recorded as `icu` in `nativephp.lock`, so later installs keep it.

## Ini settings

Your app's PHP reads no `php.ini`. It starts with these settings:

| Setting | Value |
|---|---|
| `memory_limit` | `512M` |
| `max_execution_time` | `0` |
| `display_errors` | `1` |
| `error_reporting` | `E_ALL` |
| `date.timezone` | `UTC` |

To change a setting, return it from the `phpIni()` method of your `NativeAppServiceProvider`:

```php
namespace App\Providers;

class NativeAppServiceProvider
{
    public function phpIni(): array
    {
        return [
            'memory_limit' => '1G',
            'max_input_vars' => 5000,
        ];
    }
}
```

Your settings come after the app's own, so yours win. Every PHP of your app starts with them: the app's own, every web view's, every async task's, and every PHP child's. That includes settings `ini_set()` cannot change, such as `max_input_vars`.

`native:run` writes the settings into the app when it builds it. A hot reload does not read `phpIni()` again, so run `native:run` once more after you change it.

A key is the name of a setting. A value is a string, a number or a bool, and `true` becomes `1`. PHP reads most values the way it reads them in a `php.ini`, so a few characters mean something there: `;` starts a comment, and `&`, `|` and `^` are operators. Put such a value in quotes of its own:

```php
'user_agent' => '"Invoicer (Mac; build 42)"',
```

`native:run` reads every setting back before it writes it. For a value PHP would cut short or lose, such as one with a `=` or a `(` in it, it stops, names the setting and shows you how to write it. A value with an operator in it passes and arrives changed, so quote that one yourself.

### A PHP child process

A [child process](../background-work/child-processes) started with `ChildProcess::php()` or `ChildProcess::artisan()` gets your `phpIni()` settings too, and you may add settings for that one process with `iniSettings`:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::php(
    [base_path('scripts/import.php'), '--since=yesterday'],
    'import',
    iniSettings: ['memory_limit' => '2G'],
);
```

A process's settings show in the system's process list, so they are no place for a secret.

### Jobs

Each job worker has a `memory_limit` of its own, set in the `queue_workers` entry of `config/native/desktop.php`. See [Jobs](../background-work/jobs).

## HTTPS certificates

PHP needs a bundle of certificate authorities to check the certificate of every HTTPS server it talks to. Your app carries one, and its PHP uses it for `curl.cainfo` and `openssl.cafile`. To use another bundle, set both in the `phpIni()` method of `app/Providers/NativeAppServiceProvider.php`:

```php
namespace App\Providers;

class NativeAppServiceProvider
{
    public function phpIni(): array
    {
        return [
            'curl.cainfo' => '/etc/ssl/cert.pem', // [tl! focus:start]
            'openssl.cafile' => '/etc/ssl/cert.pem', // [tl! focus:end]
        ];
    }
}
```

The path is fixed when the app is built, so the file has to be there on every machine your app runs on.

## Starting PHP yourself

Since the app has no `php` program, code that starts one fails on your users' machines. That includes `exec('php ...')`, `Process::run('php artisan ...')` and Symfony's `PhpProcess`. Start PHP through `ChildProcess` instead:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::artisan('projects:import', 'import');
```

A script you start with `ChildProcess::php()` has to be inside your app. To run closures side by side, use [async tasks](../background-work/async-tasks) or Laravel's `Concurrency`, which runs each closure as an async task inside the app.
