---
title: Microphone
order: 200
---

The [microphone plugin](https://github.com/NativePHP/mobile-microphone/tree/desktop) records audio, with pause and resume, a level for a meter, and a choice of microphone. It is the [microphone plugin of NativePHP for Mobile](/plugins/nativephp/mobile-microphone), adapted for the desktop. It works as that page describes, apart from the differences on this page:

```php
use NativePHP\Microphone\Events\MicrophoneRecorded;
use NativePHP\Microphone\Facades\Microphone;

Microphone::record()
    ->id('voice-note')
    ->maxDuration(60)
    ->microphoneRecorded(fn (MicrophoneRecorded $event) => logger($event->path))
    ->start();

Microphone::stop();
```

<aside>

#### This will change

The desktop version lives on the plugin's `desktop` branch, and it will change before the stable release.

</aside>

## Installing

Require the `desktop` branch and register the plugin:

```shell
composer require nativephp/mobile-microphone:dev-desktop
php artisan native:plugin:register nativephp/mobile-microphone
```

Your app's next build includes it, with the audio input entitlement and the usage description macOS shows when it asks the user for the microphone.

The facade is `NativePHP\Microphone\Facades\Microphone`, in place of mobile's `Native\Mobile\Facades\Microphone`, and the events are in `NativePHP\Microphone\Events`. The service provider keeps its name, `Native\Mobile\Providers\MicrophoneServiceProvider`, so your app's `plugins()` list is the same as on mobile.

## Recording

`record()` starts a recording at the end of the statement, with the settings of its chain, as on a phone. `pause()`, `resume()` and `stop()` act on the recording that runs:

```php
Microphone::record()->wav(44100)->start();

Microphone::pause();
Microphone::resume();
Microphone::stop();

$path = Microphone::getRecording();
```

The recording is an M4A file (`audio/m4a`), or a WAV file (`audio/wav`) with `wav()`, in `storage_path('Microphone')`. `stop()` returns once the file is written, so `getRecording()` returns its path straight after. `MicrophoneRecorded` carries the `path`, the `mimeType` and the recording's `id`.

Your app records one thing at a time. Starting a second recording while one runs throws a `MicrophoneFailedException`.

The first recording asks the user for the microphone. If they refuse, the recording ends with nothing saved, and `MicrophoneCancelled` fires. Unlike on a phone, it carries no `reason` on the desktop, so a refusal and a failed recording look the same.

A recording goes on when the window that started it closes, or when its component navigates away, until you stop it or its `maxDuration()` runs out. A recording still running when your app quits is stopped and its file deleted, with no event.

### Choosing a microphone

`Microphone::devices()` lists the microphones, each with an `id`, a `name` and whether it is the `default`. You may pass an `id` to `microphone()` to record from that microphone:

```php
$microphones = Microphone::devices();

// [['id' => 'BuiltInMicrophoneDevice', 'name' => 'MacBook Pro Microphone', 'default' => true], ...]

Microphone::record()
    ->microphone($microphones[0]['id'])
    ->start();
```

Without `microphone()`, or with `null`, a recording uses the Mac's default input. An id that is not plugged in throws a `MicrophoneNotFoundException` as the recording starts, and a recording never falls back to another microphone. The ids are the ones the [camera plugin's](camera#choosing-the-devices) `microphone()` takes.

`NativePHP\Microphone\Events\MicrophonesChanged` fires when a microphone is plugged in or taken out, with the new list in its `microphones` property. Your app hears it once it has called `devices()` or started a recording.

### Reading a recording

`isRecording()` says whether a recording runs, paused or not, and `duration()` returns the seconds it has recorded so far, with its pauses left out, or 0 when none runs. Both answer at once:

```php
Microphone::isRecording(); // true or false
Microphone::duration();    // 12.4
```

`NativePHP\Microphone\Events\MicrophoneStarted` fires as a recording starts, once the user has given access to the microphone, with the recording's `id`. It goes to your app's listeners and to every component that listens with `#[On]`, whoever started the recording.

## Responding

You may respond to the end of a recording with a callback, with a Laravel listener, or with `#[On]` on a component. The callback runs with your app's Laravel listeners, before the components that listen. [Responding to Events](../../the-basics/responding-to-events) explains each in full.

`microphoneRecorded()` and `microphoneCancelled()` take a callback for each way a recording ends. A callback may be a closure that does not use `$this`, a callable array, or the name of a class, which the container builds and calls with the event:

```php
use App\Microphone\SaveVoiceNote;

Microphone::record()
    ->id('voice-note')
    ->microphoneRecorded(SaveVoiceNote::class)
    ->start();
```

A callback that throws is reported, and your listeners and components still hear the event.

### From a component

You may also start a recording in a component's action. A closure that updates the component is what most people try first:

```php
public function record(): void
{
    Microphone::record()
        ->microphoneRecorded(fn (MicrophoneRecorded $event) => $this->notes[] = $event->path); // [tl! remove]
}
```

`microphoneRecorded()` throws an `InvalidArgumentException` here, as the closure uses the component's `$this`. Unlike a dialog, a recording outlives the component that started it, and a component the user comes back to is a new one, which never reconnects to the old closure. A closure that does not use `$this` is fine.

Instead, respond in two places. A Laravel listener in your app does the work, and runs whether the component is open or not. `#[On]` on the component updates what it shows. Every open copy of the component hears the event, with its own window current, including one the user comes back to or opens in a second window:

```php
use NativePHP\Microphone\Events\MicrophoneRecorded;
use NativePHP\Microphone\Facades\Microphone;
use SuperNative\Core\Attributes\On;
use SuperNative\Core\Edge\NativeComponent;

class VoiceNotes extends NativeComponent
{
    public array $notes = [];

    public function record(): void
    {
        Microphone::record()->id('voice-note')->start();
    }

    #[On(MicrophoneRecorded::class, when: ['id' => 'voice-note'])]
    public function recorded(string $path): void
    {
        $this->notes[] = basename($path);
    }
}
```

```php
namespace App\Listeners;

use App\Jobs\TranscribeVoiceNote;
use NativePHP\Microphone\Events\MicrophoneRecorded;

class SaveVoiceNote
{
    public function handle(MicrophoneRecorded $event): void
    {
        if ($event->id === 'voice-note') {
            TranscribeVoiceNote::dispatch($event->path);
        }
    }
}
```

A listener hears every recording, so it checks the id first, as `when` does on the component.

## Showing a recording in progress

A component renders only after an action, an event or a poll, so it reads the state once and then keeps it current:

- `mount()` reads whether the microphone records, so a recording that began before the component opened shows at once.
- `#[On]` hears `MicrophoneStarted`, so a recording that a listener, a menu or another window starts shows at once, and not at the next poll.
- A method marked `#[Poll(1000)]` reads the microphone again every second, which ticks the timer.
- `#[On]` hears that the recording ended, however it ended, and stops the timer at once.

```php
use NativePHP\Microphone\Events\MicrophoneCancelled;
use NativePHP\Microphone\Events\MicrophoneRecorded;
use NativePHP\Microphone\Events\MicrophoneStarted;
use NativePHP\Microphone\Facades\Microphone;
use SuperNative\Core\Attributes\On;
use SuperNative\Core\Attributes\Poll;
use SuperNative\Core\Edge\Element;
use SuperNative\Core\Edge\Elements\Button;
use SuperNative\Core\Edge\Elements\Column;
use SuperNative\Core\Edge\Elements\Text;
use SuperNative\Core\Edge\NativeComponent;

class RecordButton extends NativeComponent
{
    public bool $recording = false;

    public float $duration = 0;

    public function mount(): void
    {
        $this->tick();
    }

    public function toggle(): void
    {
        if ($this->recording) {
            Microphone::stop();

            return;
        }

        Microphone::record()->start();

        $this->recording = true;
    }

    #[Poll(1000)]
    public function tick(): void
    {
        $this->recording = Microphone::isRecording();
        $this->duration = Microphone::duration();
    }

    #[On(MicrophoneStarted::class)]
    public function started(): void
    {
        $this->recording = true;
        $this->duration = 0;
    }

    #[On(MicrophoneRecorded::class)]
    #[On(MicrophoneCancelled::class)]
    public function stopped(): void
    {
        $this->recording = false;
        $this->duration = 0;
    }

    public function render(): Element
    {
        return Column::make(
            Text::make($this->recording ? 'Recording '.gmdate('i:s', (int) $this->duration) : 'Not recording'),
            Button::make($this->recording ? 'Stop' : 'Record')->onPress('toggle'),
        );
    }
}
```

Your app records one thing at a time, so this component listens without `when`, and shows any recording, wherever it started.

## From a job, a task or a child process

Every call works from a job, an async task and a PHP child process too. `start()` runs in your app's PHP, where its callbacks run as they do [in a component](#from-a-component). A closure that uses `$this` throws, and a callable array must name a class, as an object cannot leave the process that made it.

The other calls, such as `stop()`, `isRecording()` and `devices()`, go straight to your app's native code, so they answer there as they do in your app's own PHP.

## Failing loudly

Where mobile returns `null` or fails silently, the desktop version throws:

- Outside your app, and in a build made before you registered the plugin, a call throws a `MicrophoneNotAvailableException`. Its message says what to do.
- A microphone id that is not plugged in throws a `MicrophoneNotFoundException`.
- When your app refuses a call, such as a second recording while one runs, it throws a `MicrophoneFailedException`, with the reason in its message.

All of them are in `NativePHP\Microphone\Exceptions`.

## Testing

Your tests run outside the app, where the microphone throws, and mobile's testing helpers, such as `assertRecordingStarted()`, don't apply. If you would like to fake a call in a test, you may use the facade's `shouldReceive()`:

```php
use NativePHP\Microphone\Facades\Microphone;

Microphone::shouldReceive('isRecording')->andReturn(true);
Microphone::shouldReceive('duration')->andReturn(12.4);
```

Mobile's JavaScript API is not on the desktop yet, so use the microphone from PHP.

## See also

- [Introduction](../introduction): installing and registering plugins.
- [Camera](camera): recording video with sound from a microphone of this list.
- [Responding to Events](../../the-basics/responding-to-events): callbacks, listeners and `#[On]`.
- [Polling](../../components/state#polling) and [Events](../../components/events): keeping a component current.
- [Child Processes](../../background-work/child-processes), [Async Tasks](../../background-work/async-tasks) and [Jobs](../../background-work/jobs): the other PHP your app runs.
