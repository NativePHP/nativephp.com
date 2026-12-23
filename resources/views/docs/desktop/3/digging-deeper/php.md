---
title: PHP
order: 300
---

Your app has PHP built in, so there is nothing for the user to install. There is no `php` program inside it. That PHP runs your components, web view pages, async tasks, jobs, scheduled tasks and PHP child processes.

## The PHP version

`php artisan native:install mac` takes the minor version your machine runs, such as 8.4, or the nearest one there is a build of, and writes the exact version into `nativephp.lock`:

```json
{
    "php": {
        "version": "8.4.27",
        "icu": false
    }
}
```

Commit this file, so everyone who works on the app builds it with the same PHP.

Composer resolves your dependencies against the PHP on your machine, so `php artisan native:run mac` stops when the minor version of your machine's PHP differs from the lock. Switch your machine to the locked version, or set `php.version` in `nativephp.lock` to your machine's minor version and install again:

```shell
php artisan native:install mac --force
```

## Extensions

The extensions come with your app's PHP build, so check for one with `extension_loaded()` when you depend on it. The `intl` extension needs ICU, which makes the app larger, so it is left out unless you ask for it:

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

Your settings win over the defaults, and every PHP of your app starts with them, including settings `ini_set()` cannot change, such as `max_input_vars`. `native:run` writes them into the app when it builds, so run it again after you change `phpIni()`.

A value is a string, a number or a bool, and `true` becomes `1`. PHP reads values as it does in a `php.ini`, where `;` starts a comment and `&`, `|` and `^` are operators, so put such a value in quotes:

```php
'user_agent' => '"Invoicer (Mac; build 42)"',
```

`native:run` stops on a value PHP would cut short or lose, such as one with a `=` or a `(` in it, and shows you how to write it. A value with an operator passes and arrives changed, so quote that one yourself.

OPcache is on, and keeps the code it compiles in memory. Its file cache stays off: `native:run` stops on a setting whose name starts with `opcache.file_cache`.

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

A process's settings show in the system's process list, so they are no place for a secret. `iniSettings` refuses the settings of OPcache's file cache too.

### Jobs

Each job worker has a separate `memory_limit`, set in the `queue_workers` entry of `config/native/desktop.php`. See [Jobs](../background-work/jobs).

## HTTPS certificates

Your app carries a bundle of certificate authorities, which its PHP uses for `curl.cainfo` and `openssl.cafile`. To use another bundle, set both in `phpIni()`:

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

The path is fixed when the app is built, so the file has to exist on every machine your app runs on.

## Starting PHP yourself

Code that starts a `php` program, such as `exec('php ...')`, `Process::run('php artisan ...')` or Symfony's `PhpProcess`, fails on your users' machines. Start PHP through `ChildProcess` instead:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::artisan('projects:import', 'import');
```

To run closures side by side, use [async tasks](../background-work/async-tasks) or Laravel's [`Concurrency`](../background-work/concurrency).
