---
title: Settings
order: 200
---

The `Settings` facade keeps your app's preferences, such as a theme, a window size or a sign-in token, in your app's [database](databases):

```php
use SuperNative\Desktop\Facades\Settings;

Settings::set('theme', 'dark');

Settings::get('theme');            // 'dark'
```

## Reading and writing

`get()` takes a default for a key that is missing. A closure as the default is only called when the key is missing:

```php
Settings::get('theme', 'light');
Settings::get('theme', fn () => config('app.theme'));
```

`forget()` removes a key, and `clear()` removes every setting:

```php
Settings::forget('theme');
Settings::clear();
```

Values are stored as JSON. Strings, numbers, booleans and arrays come back with their types, `false`, `0` and `''` included. An object comes back as an array. A stored `null` reads as missing, so `get()` returns the default.

## Nested keys

You may use dot notation to reach inside a setting:

```php
Settings::set('window.width', 1200);
Settings::set('window.height', 800);

Settings::get('window.width');     // 1200
Settings::get('window');           // ['width' => 1200, 'height' => 800]

Settings::forget('window.width');
```

A key with an empty part, such as `window..width`, one that starts or ends with a dot, and one with a `*` in it throw an `InvalidArgumentException`.

## Encrypted settings

For a secret, such as a token, you may chain `encrypt()` onto `set()`:

```php
Settings::set('auth.token', $token)->encrypt();

Settings::get('auth.token');       // the token, decrypted
```

`get()` decrypts it for you. Encryption covers the whole top-level key: everything under `auth` is encrypted, and stays encrypted, so a later `set()` into it is encrypted as well. Keep secrets under a separate top-level key. Once you `forget('auth')`, the key starts over as a plain one.

The write happens at the end of the `set()` statement, so chain `encrypt()` onto that same statement. Calling `encrypt()` on a setting that was already written throws a `LogicException`. See [Security](../digging-deeper/security) for what encryption protects.

## Many writes at once

Each `set()` is a write to your database. If you would like several to share one write, you may wrap them in a transaction:

```php
use Illuminate\Support\Facades\DB;

DB::transaction(function () use ($width, $height) {
    Settings::set('window.width', $width);
    Settings::set('window.height', $height);
});
```

Settings are for preferences. A value that grows with use, such as a history or a log, belongs in a separate table or file. A setting larger than one megabyte is still written, and a line in your app's [`php-stderr.log`](../getting-started/debugging#logs) names its key. You may change that size with `settings.max_row_bytes` in `config/native/desktop.php`.

## Responding to changes

`SettingChanged` fires after every write that changes a setting:

```php
use Illuminate\Support\Facades\Event;
use SuperNative\Desktop\Settings\Events\SettingChanged;

Event::listen(function (SettingChanged $event) {
    $event->key;      // 'window', the top-level key
    $event->value;    // ['width' => 1200, 'height' => 800]
});
```

`key` is the top-level key, and `value` is everything under it. It is `null` once the key is forgotten, and for an encrypted setting, so a listener never sees a secret. `clear()` fires once for each key it removed. A `set()` of the value already stored fires nothing.

The event fires in the PHP that wrote the setting, and a component's `#[On]` does not hear it. To tell your components, you may fire an event from a listener, such as a `ThemeChanged` that implements `BroadcastsGlobally`:

```php
Event::listen(function (SettingChanged $event) {
    if ($event->key === 'theme') {
        ThemeChanged::dispatch($event->value);
    }
});
```

See [Responding to Events](../the-basics/responding-to-events).

## Outside the app's PHP

`Settings` works in [async tasks](../background-work/async-tasks), [jobs](../background-work/jobs), [scheduled tasks](../background-work/scheduling) and [PHP child processes](../background-work/child-processes), on the same settings. A change one of them makes is read by the app's next `get()`. `SettingChanged` fires only where the write happened.

## The settings table

Settings live in a `_nativephp_settings` table. `native:install` adds its migration to your app. You may also publish it yourself:

```shell
php artisan vendor:publish --tag=native-desktop-migrations
```

Since the table lives beside your tables, `migrate:fresh` and `php artisan native:db fresh` drop your settings too.

## Testing

`Settings::fake()` keeps settings in memory, by the same rules as the real store. No table is needed:

```php
use SuperNative\Desktop\Facades\Settings;

it('remembers the theme', function () {
    Settings::fake();

    // ...pick the dark theme...

    Settings::assertSet('theme', 'dark');
});
```

The fake has `assertSet()`, which takes a key and an optional value, `assertForgotten()` and `assertEncrypted()`.

If your tests use the real store with `RefreshDatabase`, call `Settings::fake()` or `SuperNative\Desktop\Settings\Settings::reset()` in your setup. Settings keep what they read in memory, and that would survive the rollback between tests. See [Fakes](../testing/fakes).
