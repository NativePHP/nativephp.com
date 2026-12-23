---
title: Child Processes
order: 600
---

A child process runs another program beside your app, such as a dev server, a log tail or a PHP script. Your app starts it under an alias, hands you its output line by line as events, and stops it when your app quits:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::start(
    ['tail', '-n', '0', '-f', storage_path('logs/laravel.log')],
    'log',
);
```

<x-docs.diagrams.child-process />

## Starting a program

`start()` takes the command, as an array with one element per argument, and an alias of your choosing. Nothing goes through a shell, so pipes and `$VARIABLES` mean nothing. Use `['sh', '-c', '...']` when you need one:

```php
$server = ChildProcess::start(
    ['npm', 'run', 'dev'],
    'vite',
    cwd: base_path(),
    env: ['PATH' => '/opt/homebrew/bin:/usr/bin:/bin'],
);

$server->pid;
```

The working directory defaults to `base_path()`, and must be an absolute path. While a process runs under an alias, `start()` with that alias returns the running process and starts nothing.

An app opened from the Dock or the Finder gets a short `PATH`, without Homebrew or nvm, so give a program its full path, or pass a `PATH` in `env`, as above. Your `.env` does not reach the program either, so pass any key it needs in `env`. A key set to `null` is removed.

To run a program you ship with your app, start it with the path [`Bundled::bin()`](../data/bundled-files#finding-your-files) gives. To run a JavaScript file, use the [Node runtime plugin](../plugins/core/node-runtime), which adds `ChildProcess::node()`.

When the program cannot start, nothing throws: `start()` returns a process whose `pid` is `null`, your log gets the reason, and a `StartupError` event follows.

## Running PHP

`php()` runs a PHP script from your app with your app's PHP, and `artisan()` runs one of your artisan commands:

```php
ChildProcess::php(
    [base_path('scripts/import.php'), '--since=yesterday'],
    'import',
    iniSettings: ['memory_limit' => '1G'],
);

ChildProcess::artisan(['reports:build', '--month=3'], 'reports');
```

The script must be inside the folder `base_path()` points at. Anything else is refused with a `StartupError`.

A PHP child opens your app's database and gets its [storage disks](../data/files), so models and `Settings` work as they do in the app. Your app has no `php` binary, so code that starts `php` itself, such as `exec('php artisan ...')` or Symfony's `PhpProcess`, fails inside your app. Facades work as they do in a job. See [Where Your Code Runs](../the-basics/where-your-code-runs).

## Managing processes

```php
ChildProcess::get('vite');          // the running process, or null
ChildProcess::all();                // every running process, by alias
ChildProcess::message("reload\n", 'vite');
ChildProcess::restart('vite');
ChildProcess::stop('vite');
```

A process you get back is a snapshot, with public `pid`, `alias`, `cmd`, `cwd`, `env` and `persistent` properties.

`message()` writes to the program's stdin as given, with no newline added. It is the only way to send something to a child: events fired in your app never reach one.

`stop()` asks the program and the programs it started to stop, returns at once, and kills whatever is still running five seconds later. For a program that stops its children itself, such as a supervisor, pass `handlesOwnShutdown: true` to `start()`, and only the program itself is asked.

`restart()` starts the program again with its last settings. Pass `persistent: true` to `start()`, and the app restarts the program one second after it exits, until you stop it.

When your app quits, it stops every child and waits for them, up to twelve seconds. A hot reload leaves children running with the code they started with, so call `restart()` to give a PHP child your changes.

## Responding

A child process fires these events, all in `SuperNative\Desktop\ChildProcess\Events`:

| Event | Properties | When |
|---|---|---|
| `ProcessSpawned` | `alias`, `pid` | The program started |
| `MessageReceived` | `alias`, `data` | A line on stdout |
| `ErrorReceived` | `alias`, `data` | A line on stderr |
| `ProcessExited` | `alias`, `code`, `pid` | The program exited |
| `StartupError` | `alias`, `error` | The program could not start |

Each line arrives with its newline. A line without one, such as a prompt, arrives after 100 ms without more output. Listen for them as for any Laravel event:

```php
use Illuminate\Support\Facades\Event;
use SuperNative\Desktop\ChildProcess\Events\ProcessExited;

Event::listen(function (ProcessExited $event) {
    if ($event->alias === 'import' && $event->code !== 0) {
        logger()->error("The import failed with {$event->code}.");
    }
});
```

A component in any open window hears them with `#[On]`. Give it a `when` filter to hear one alias only:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Desktop\ChildProcess\Events\MessageReceived;

class LogViewer extends NativeComponent
{
    public array $lines = [];

    #[On(MessageReceived::class, when: ['alias' => 'log'])]
    public function line(string $data): void
    {
        $this->lines = array_slice([...$this->lines, rtrim($data)], -40);
    }
}
```

A PHP child may also fire other events. See [Events from a PHP child](#events-from-a-php-child).

## Events from a PHP child

An event a PHP child fires stays in the child. To tell your app and its windows, fire an event that implements `BroadcastsGlobally`:

```php
namespace App\Events;

use App\Models\Import;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use SuperNative\Core\Contracts\BroadcastsGlobally;

class ImportFinished implements BroadcastsGlobally
{
    use Dispatchable, SerializesModels;

    public function __construct(public Import $import, public int $rows) {}
}
```

Fire it as any Laravel event, here from an artisan command that runs as a child with `ChildProcess::artisan('imports:run', 'imports')`:

```php
use App\Events\ImportFinished;

public function handle(): void
{
    foreach ($this->pendingImports() as $import) {
        $rows = $import->run();

        ImportFinished::dispatch($import, $rows);
    }
}
```

The child sends the event to the app and goes on at once. Your listeners run once, in the app and not in the child, and then the component of every open window hears it, as [Broadcasting](../digging-deeper/broadcasting#how-it-reaches-your-windows) describes. A model the event carries with `SerializesModels` is fetched again from the database.

- Events from one child reach the app in the order the child fired them.
- An event that implements `ShouldDispatchAfterCommit` waits until the child's transaction commits, and is dropped when it rolls back. Without it, the app may not see the rows of an open transaction yet.
- Don't fire a marked event from a service provider: your app and every PHP child boot your providers, so the app would hear it once from each.
- The events Laravel fires, and model events such as `saved`, stay in the child.
- An event that cannot be sent stays in the child, and the child's listeners run.

## Filtering output with middleware

Output middleware picks the lines you want from a busy program before they become events, so the rest cost your app nothing:

```php
use App\ChildProcess\DevServerWarnings;

ChildProcess::start(
    ['npm', 'run', 'dev'],
    'vite',
    middleware: [DevServerWarnings::class],
);
```

A middleware works as Laravel's route middleware does. `$output` holds a batch of lines, and you pass on what you keep to `$next`:

```php
namespace App\ChildProcess;

use Closure;

class DevServerWarnings
{
    public function handle(string $output, Closure $next, string $type)
    {
        preg_match_all('/^\[(?:WARN|ERROR)\].*\n?/m', $output, $matches);

        return $next(implode('', $matches[0]));
    }
}
```

`$type` is `'out'` or `'err'`. Pass class names: a closure or an object throws an `InvalidArgumentException`. The container builds each class once for each run of the program.

A middleware sees every line the program prints, so keep it to string work, and do slow work in a listener. When a middleware throws, its batch is dropped, and the first failure is reported as a `MiddlewareFailedException`.

## Async tasks in a child process

A PHP child may dispatch [async tasks](async-tasks), and call [`Concurrency::run()`](concurrency) as well. The work runs inside your app, and the callbacks in the child, where `$this` is the command. Before the child exits, it waits for its tasks and runs their callbacks.

A child that runs an endless loop never exits, so call `wait()` in the loop, once a round of work is done:

```php
use SuperNative\Core\AsyncTask;

public function handle(): void
{
    while (true) {
        $tasks = [];

        foreach ($this->nextBatch() as $file) {
            $tasks[$file] = static fn () => Import::rows($file);
        }

        $import = AsyncTask::all($tasks)
            ->finished(fn (array $rows) => $this->info(array_sum($rows).' rows imported.'));

        $import->start();

        $this->pruneOldImports();

        $import->wait(); // [tl! focus]
    }
}
```

When a task fails with no `failed()` callback, or a callback throws, the child reports the exception and exits with 1. A child you stop does not wait for its tasks.

## Macros

`ChildProcess` is macroable, so your app or a plugin may add a method of its own, usually in the `boot()` method of a service provider. A macro runs on the instance you call it on, so `$this->start()` inside it starts the program as any other start does:

```php
use SuperNative\Desktop\Facades\ChildProcess;

ChildProcess::macro('ruby', function (array $cmd, string $alias, ?array $env = null) {
    return $this->start(['ruby', ...$cmd], $alias, base_path(), $env);
});

ChildProcess::ruby(['scripts/import.rb', '--since=yesterday'], 'import');
```

You may register a macro through the facade, as above, or on the `SuperNative\Desktop\ChildProcess\ChildProcess` class. Under `ChildProcess::fake()`, the macro runs on the fake, so the start it makes is recorded like any other, and `assertStarted()` sees it. A method that is neither the class's own nor a macro throws a `BadMethodCallException`.

## Testing

`ChildProcess::fake()` records every call, and starts nothing:

```php
use SuperNative\Desktop\Facades\ChildProcess;

it('starts the dev server', function () {
    ChildProcess::fake();

    // ...press the button...

    ChildProcess::assertStarted(
        fn ($cmd, $alias, $cwd, $env, $persistent) => $alias === 'vite'
    );
});
```

The fake has `assertStarted()`, `assertPhp()`, `assertArtisan()`, `assertMessage()`, `assertGet()`, `assertStop()`, `assertRestart()` and `assertNothingStarted()`. A closure gets the recorded call as named arguments. The fake runs no middleware. See [Fakes](../testing/fakes).

## Reference

| Method | What it does |
|---|---|
| `start($cmd, $alias, $cwd, $env, $persistent, $handlesOwnShutdown, $middleware)` | Starts a program |
| `php($cmd, $alias, $env, $persistent, $iniSettings, $handlesOwnShutdown, $middleware)` | Runs a PHP script from your app |
| `artisan($cmd, $alias, $env, $persistent, $iniSettings, $handlesOwnShutdown, $middleware)` | Runs an artisan command |
| `get($alias)` | The running process, or `null` |
| `all()` | Every running process, by alias |
| `message($message, $alias)` | Writes to the program's stdin |
| `stop($alias)` | Stops the program |
| `restart($alias)` | Starts the program again, with its last settings |
