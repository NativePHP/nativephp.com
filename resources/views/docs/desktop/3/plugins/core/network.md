---
title: Network Status
order: 300
---

The [network status plugin](https://github.com/NativePHP/mobile-network/tree/desktop) tells your app whether it is online, over what kind of connection, and whether that connection is metered. It is the [network plugin of NativePHP for Mobile](/plugins/nativephp/mobile-network), adapted for the desktop. It works as that page describes, apart from the differences on this page:

```php
use NativePHP\Network\Facades\Network;

$status = Network::status();

$status->connected;     // true or false
$status->type;          // 'wifi', 'ethernet' or 'unknown'
$status->isExpensive;   // a metered connection
$status->isConstrained; // a connection set to use less data
```

<aside>

#### This will change

The desktop version lives on the plugin's `desktop` branch, and it will change before the stable release.

</aside>

## Installing

Require the `desktop` branch and register the plugin. Your app's next build includes it:

```shell
composer require nativephp/mobile-network:dev-desktop
php artisan native:plugin:register nativephp/mobile-network
```

## The namespace

The facade is `NativePHP\Network\Facades\Network`, in place of mobile's `Native\Mobile\Facades\Network`. The service provider keeps its name, `Native\Mobile\Providers\NetworkServiceProvider`, so your app's `plugins()` list is the same as on mobile.

## Failing loudly

Where mobile returns `null`, the desktop version throws, so a status you never got can't pass for one:

- Outside your app, and in a build made before you registered the plugin, `status()` throws a `NetworkNotAvailableException`. Its message says what to do.
- When your app cannot answer, such as while it quits, `status()` throws a `NetworkStatusFailedException`, with the reason in its message. The next call asks again.

Both are in `NativePHP\Network\Exceptions`.

Your tests run outside the app too, so mobile's testing helpers, such as `withWifi()`, don't apply. If you would like to fake the status in a test, you may use the facade's `shouldReceive()`:

```php
use NativePHP\Network\Facades\Network;

Network::shouldReceive('status')->andReturn((object) [
    'connected' => false,
    'type' => 'unknown',
    'isExpensive' => false,
    'isConstrained' => false,
]);
```

## From a job, a task or a child process

`status()` works from a job, an async task and a PHP child process too. Each call goes straight to your app's native code, so it answers there as it does in your app's own PHP.

## The connection type

`type` is `wifi` or `ethernet` for those connections, and `unknown` for any other connection, or when there is none. `cellular` only appears for a cellular connection of the computer's own.

`isExpensive` and `isConstrained` say how the operating system rates the connection: metered, or set to use less data.

Mobile's JavaScript API is not on the desktop yet, so call `status()` from PHP.

## See also

- [Introduction](../introduction): installing and registering plugins.
- [Child Processes](../../background-work/child-processes), [Async Tasks](../../background-work/async-tasks) and [Jobs](../../background-work/jobs): the other PHP your app runs.
