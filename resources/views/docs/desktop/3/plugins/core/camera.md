---
title: Camera
order: 100
---

The [camera plugin](https://github.com/NativePHP/mobile-camera/tree/desktop) takes photos, records videos and lets the user pick images and videos from their files. It is the [camera plugin of NativePHP for Mobile](/plugins/nativephp/mobile-camera), adapted for the desktop.

A phone opens its system camera screen for each photo. A desktop has no such screen, so your app runs a camera of its own. You start it by a name, show it in a preview, and take photos and record from it by that name:

```php
use NativePHP\Camera\Events\PhotoTaken;
use NativePHP\Camera\Facades\Camera;

Camera::start('booth');

Camera::getPhoto()
    ->from('booth')
    ->photoTaken(fn (PhotoTaken $event) => $this->photo = $event->path);
```

@verbatim
```blade
<native:camera-preview from="booth" />
```
@endverbatim

<aside>

#### This will change

The desktop version lives on the plugin's `desktop` branch, and it will change before the stable release.

</aside>

## Installing

Require the `desktop` branch and register the plugin:

```shell
composer require nativephp/mobile-camera:dev-desktop
php artisan native:plugin:register nativephp/mobile-camera
```

Your app's next build includes it, with the camera and microphone entitlements and the usage descriptions macOS shows when it asks the user for access.

The facade is `NativePHP\Camera\Facades\Camera`, in place of mobile's `Native\Mobile\Facades\Camera`. The service provider keeps its name, `Native\Mobile\Providers\CameraServiceProvider`, so your app's `plugins()` list is the same as on mobile.

## Starting a camera

`start()` takes a name of your choosing. You may choose the devices and how the camera behaves in the same chain:

```php
Camera::start('booth')
    ->camera($cameraId)
    ->microphone($microphoneId)
    ->mirrored()
    ->stopWithPreview();
```

The camera starts at the end of the statement, with every setting of the chain at once, so it never turns on the default camera before the one you chose.

`mirrored()` flips the picture, as a mirror shows you. It covers the preview, the photos and the recordings, so what your app saves is what the user saw.

### Choosing the devices

`Camera::devices()` lists the cameras of the Mac, each with the `id` that `camera()` takes:

```php
Camera::devices();

// [
//     ['id' => '...', 'name' => 'FaceTime HD Camera', 'default' => true],
//     ['id' => '...', 'name' => 'Desk View Camera', 'default' => false],
// ]
```

The `NativePHP\Camera\Events\DevicesChanged` event fires as a camera is plugged in or taken out, with the new list in its `cameras` property. You may listen for it with a Laravel listener or with `#[On]` on a component.

`microphone()` takes the id of any microphone of the Mac. The camera plugin lists only cameras. The microphone plugin's `Microphone::devices()` lists microphones, in the same shape.

A camera or microphone you leave out is the Mac's default. An id that is not plugged in throws a `CameraDeviceNotFoundException`, and the camera never falls back to another device.

### How long a camera runs

A camera runs until you stop it, and quitting your app stops every camera:

```php
Camera::stop('booth');
```

With `stopWithPreview()`, the camera also stops a moment after its last preview leaves the screen: when its window closes, the screen changes, or an `@@if` takes the preview out. It never stops before its first preview appears, and it keeps running through a render.

`stop()` ends a recording in progress and saves it. A recording still running when your app quits is stopped and its file deleted, with no event.

### Reading and changing a camera

`Camera::get()` returns the camera, or `null` when none of that name runs. Its answers come from the camera at once:

```php
$camera = Camera::get('booth');

$camera?->isRecording(); // true or false
$camera?->duration();    // the seconds recorded so far, or 0
```

`camera()`, `microphone()`, `mirrored()` and `stopWithPreview()` on it change the running camera.

## Showing a preview

The `<native:camera-preview>` element shows a camera that runs, by its name. It is 280 points high until you give it a height:

@verbatim
```blade
<native:camera-preview from="booth" class="h-96" />
```
@endverbatim

Every preview of one camera shows the same picture, as the devices and the mirroring belong to the camera. A camera needs no preview to take a photo or record.

## Taking a photo

`getPhoto()` takes a photo from the camera you name with `from()`:

```php
use NativePHP\Camera\Events\PhotoTaken;

Camera::getPhoto()
    ->from('booth')
    ->photoTaken(fn (PhotoTaken $event) => $this->photo = $event->path);
```

The photo is a JPEG file in `storage_path('Camera')`. `PhotoTaken` carries its `path`, its `mimeType`, and the name of the camera in `camera`.

A photo from a camera that does not run throws a `CameraNotStartedException`. `getPhoto()` without `from()` throws a `NamedCameraRequiredException`, as a desktop has no system camera screen to open.

## Recording a video

`recordVideo()` records from the camera you name, until you stop it or until its `maxDuration()` runs out:

```php
use App\Camera\SaveRecording;

Camera::recordVideo()
    ->from('booth')
    ->maxDuration(30)
    ->videoRecorded(SaveRecording::class);

Camera::stopRecording('booth');
```

The recording is a QuickTime file (`video/quicktime`) in `storage_path('Camera')`, with sound from the camera's microphone. `stopRecording()` answers `false` when nothing was recording, such as when `maxDuration()` had ended it already.

`NativePHP\Camera\Events\VideoStarted` fires as the recording starts, with its `id` and its `camera`. It goes to your app's listeners and to every component that listens with `#[On]`, whoever started the recording.

The user may refuse your app the microphone. The recording then ends with nothing saved, and `PermissionDenied` fires, as it does for a refused camera.

## Picking files

`pickImages()` opens a file dialog for images, videos or both, and answers with `MediaSelected`, as on a phone:

```php
use NativePHP\Camera\Events\MediaSelected;

Camera::pickImages()
    ->images()
    ->multiple(maxItems: 5)
    ->mediaSelected(fn (MediaSelected $event) => $this->files = $event->files);
```

`images()`, `videos()` and `all()` choose the kinds of file the dialog shows. It allows one file unless you call `multiple()`, and then up to the `maxItems` you give. Your app gets copies of the files in `storage_path('Gallery')`, and the files the user picked stay where they are.

## Responding

You may respond to a photo, a recording or a pick with a callback, with a Laravel listener, or with `#[On]` on a component. The events of a photo and a recording carry the `id` of the capture and the name of its `camera`, so `when` on `#[On]` may pick one out.

They run in this order: the callback, then Laravel's listeners, then the components that listen. [Responding to Events](../../the-basics/responding-to-events) explains each in full.

### A callback in a component

A photo or a pick taken in a component answers that component, so its callbacks may use `$this`, as a dialog's do:

```php
public function takePhoto(): void
{
    Camera::getPhoto()
        ->from('booth')
        ->photoTaken(function (PhotoTaken $event) {
            $this->photos[] = $event->path;
        });
}
```

### Callbacks outside a component

A recording keeps going when the user closes the window or moves to another screen, so the component that started it may be gone by the time the recording is saved. If the user comes back, they get a new copy of the component, not the one that gave the callback. So a recording's callback never runs on a component. The same goes for a photo or a pick started outside a component, such as from a Laravel listener.

In these cases, a callback may be a closure that does not use `$this`, a callable array, or the name of a class, which the container builds and calls with the event. A closure that uses `$this` throws an `InvalidArgumentException` as soon as you pass it.

Instead, respond in two places. A Laravel listener in your app does the work, and runs whether the component is open or not. `#[On]` on the component updates what it shows:

```php
use NativePHP\Camera\Events\VideoRecorded;
use SuperNative\Core\Attributes\On;

#[On(VideoRecorded::class, when: ['camera' => 'booth'])]
public function recorded(string $path): void
{
    $this->videos[] = basename($path);
}
```

## Show that a camera is recording

A component renders only after an action, an event or a poll, so it reads the state once and then keeps it current:

- `mount()` reads whether the camera records, so a recording that began before the component opened shows at once.
- `#[On]` hears `VideoStarted`, so a recording that a listener, a menu or another window starts shows at once.
- A method marked `#[Poll(1000)]` reads the camera again every second, which ticks the timer.
- `#[On]` hears that the recording ended, however it ended, and stops the timer at once.

```php
use NativePHP\Camera\Events\PermissionDenied;
use NativePHP\Camera\Events\VideoCancelled;
use NativePHP\Camera\Events\VideoRecorded;
use NativePHP\Camera\Events\VideoStarted;
use NativePHP\Camera\Facades\Camera;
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
            Camera::stopRecording('booth');

            return;
        }

        Camera::recordVideo()->from('booth')->start();

        $this->recording = true;
    }

    #[Poll(1000)]
    public function tick(): void
    {
        $camera = Camera::get('booth');

        $this->recording = $camera?->isRecording() ?? false;
        $this->duration = $camera?->duration() ?? 0;
    }

    #[On(VideoStarted::class, when: ['camera' => 'booth'])]
    public function started(): void
    {
        $this->recording = true;
        $this->duration = 0;
    }

    #[On(VideoRecorded::class, when: ['camera' => 'booth'])]
    #[On(VideoCancelled::class, when: ['camera' => 'booth'])]
    #[On(PermissionDenied::class, when: ['camera' => 'booth'])]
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

## From a job, a task or a child process

`start()`, the captures, `pickImages()` and the rest work from a job, an async task and a PHP child process too. A start or a capture runs in your app's PHP, where its callbacks run as they do [outside a component](#callbacks-outside-a-component). A closure that uses `$this` throws, and a callable array must name a class, as an object cannot leave the process that made it.

`get()`, `stop()`, `stopRecording()` and `devices()` go straight to your app's native code, so they answer there as they do in your app's own PHP.

## Failing loudly

Where mobile returns `null` or fails silently, the desktop version throws:

- Outside your app, and in a build made before you registered the plugin, a call throws a `CameraNotAvailableException`. Its message says what to do.
- A photo or a recording from a camera that does not run throws a `CameraNotStartedException`.
- A device id that is not plugged in throws a `CameraDeviceNotFoundException`.
- When your app refuses a call, it throws a `CameraFailedException`, with the reason in its message.

All of them are in `NativePHP\Camera\Exceptions`.

## Testing

Your tests run outside the app, where the camera throws, and mobile's testing helpers, such as `assertPhotoRequested()`, don't apply. If you would like to fake a call in a test, you may use the facade's `shouldReceive()`:

```php
use NativePHP\Camera\Facades\Camera;

Camera::shouldReceive('devices')->andReturn([
    ['id' => 'built-in', 'name' => 'FaceTime HD Camera', 'default' => true],
]);
```

Mobile's JavaScript API is not on the desktop yet, so use the camera from PHP.

## See also

- [Introduction](../introduction): installing and registering plugins.
- [Responding to Events](../../the-basics/responding-to-events): callbacks, listeners and `#[On]`.
- [Polling](../../components/state#polling) and [Events](../../components/events): keeping a component current.
- [Child Processes](../../background-work/child-processes), [Async Tasks](../../background-work/async-tasks) and [Jobs](../../background-work/jobs): the other PHP your app runs.
