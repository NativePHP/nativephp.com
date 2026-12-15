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

Encryption covers the whole top-level key: everything under `auth` is encrypted, and so is every later write under it, until you `forget('auth')`. Keep secrets under a separate top-level key.

Chain `encrypt()` onto the `set()` statement itself, as the write happens at its end. `encrypt()` on a setting already written throws a `LogicException`. See [Security](../digging-deeper/security) for what encryption protects.

## Many writes at once

Each `set()` is a write to your database. To share one write, you may wrap several in a transaction:

```php
use Illuminate\Support\Facades\DB;

DB::transaction(function () use ($width, $height) {
    Settings::set('window.width', $width);
    Settings::set('window.height', $height);
});
```

Settings are for preferences. A value that grows with use, such as a history, belongs in a table or a file. A setting larger than `settings.max_row_bytes`, one megabyte by default, is still written, and a line in your app's [`php-stderr.log`](../getting-started/debugging#logs) names its key.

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

`value` is everything under the top-level key, and `null` once the key is forgotten or for an encrypted setting. `clear()` fires once for each key it removed, and a `set()` of the value already stored fires nothing.

The event fires in the PHP that wrote the setting, and a component's `#[On]` does not hear it. To tell your components, fire an event that implements `BroadcastsGlobally` from a listener:

```php
Event::listen(function (SettingChanged $event) {
    if ($event->key === 'theme') {
        ThemeChanged::dispatch($event->value);
    }
});
```

See [Responding to Events](../the-basics/responding-to-events).

## Outside the app's PHP

`Settings` works in [async tasks](../background-work/async-tasks), [jobs](../background-work/jobs), [scheduled tasks](../background-work/scheduling) and [PHP child processes](../background-work/child-processes), on the same settings, and the app's next `get()` reads their changes.

## The settings table

Settings live in a `_nativephp_settings` table, whose migration `native:install` adds. You may also publish it yourself:

```shell
php artisan vendor:publish --tag=native-desktop-migrations
```

Since the table lives beside your tables, `migrate:fresh` and `php artisan native:db fresh` drop your settings too.

## Testing

`Settings::fake()` keeps settings in memory, by the same rules as the real store:

```php
use SuperNative\Desktop\Facades\Settings;

it('remembers the theme', function () {
    Settings::fake();

    // ...pick the dark theme...

    Settings::assertSet('theme', 'dark');
});
```

The fake has `assertSet()`, which takes a key and an optional value, `assertForgotten()` and `assertEncrypted()`.

If your tests use the real store with `RefreshDatabase`, call `Settings::fake()` or `SuperNative\Desktop\Settings\Settings::reset()` in your setup, as settings keep what they read in memory past the rollback. See [Fakes](../testing/fakes).
