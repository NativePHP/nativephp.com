---
title: Web View
order: 110
---

A web view shows a web page inside your component. It may show an address, HTML that you write in the tag, or a page of your app:

@verbatim
```blade
<native:webview src="https://laravel.com/docs" class="flex-1" />

<native:webview class="h-64">
    <h1>{{ $release->title }}</h1>
    <p>{{ $release->summary }}</p>
</native:webview>

<native:webview php src="/reports" class="flex-1" />
```
@endverbatim

Give a web view a size, such as `flex-1` in a column or `h-64`. With `fullscreen` it fills the window, also under a hidden title bar.

## Showing an address

`src` is the address the web view loads. A page runs JavaScript only if you give the web view `javascript`:

@verbatim
```blade
<native:webview
    src="https://status.example.com"
    javascript
    class="flex-1"
    @navigated="visited"
/>
```
@endverbatim

`@navigated` calls your method with the address of each page that loads:

```php
public string $lastPage = '';

public function visited(string $url): void
{
    if (str_starts_with($url, 'https://status.example.com/')) {
        $this->lastPage = $url;
    }
}
```

The page decides that address, so validate it before you use it.

## Writing HTML in the tag

What you write between the tags is HTML, and Blade fills it in as usual. A tag such as `<button>` stays HTML there, while a `<native:button>` is still an element.

## A page of your app

With `php`, your app's Laravel answers the route in `src`, with no web server. A page is an ordinary Laravel route, so it may be plain Blade, Livewire, Inertia or your own JavaScript, and it always runs JavaScript:

```php
// routes/web.php
Route::get('/reports', fn () => view('reports'))->middleware('auth');
```

@verbatim
```blade
<native:webview php src="/reports" class="flex-1" />
```
@endverbatim

The page's address, and `config('app.url')` in it, is `php://127.0.0.1`, so `route()`, `url()`, `asset()`, Vite's assets, signed URLs and `Storage::url()` point back into your app, as in a browser. A link written with `http://127.0.0.1` loads as the page it means, and a link to any other site opens in the user's browser.

Run `npm run build` before you run the app. The files in `public` are served as they are, and your `public` disk is served at `/storage` without `storage:link`.

### Forms, logins and storage

Forms, uploads, redirects and the requests that axios or Inertia send work as in a browser. Cookies, `localStorage`, `sessionStorage` and IndexedDB are kept when the app quits, so a user who logged in stays logged in. Every web view of your app shares one session.

### Files and prompts

A file input opens the file panel as a sheet of the window, and takes `multiple`, but its `accept` does not filter the files. `alert()`, `confirm()` and `prompt()` show as sheets of the window.

A response sent as an attachment, such as `response()->download()`, is saved in the user's Downloads folder, and so are a link with the `download` attribute and a file the web view cannot show. The page stays where it is.

### Using NativePHP in a page

A page runs in a PHP of its own, apart from the app's PHP that runs your components. You may call the desktop facades in its controllers all the same:

```php
use App\Callbacks\ArchiveReport;
use App\Models\Report;
use SuperNative\Desktop\Facades\Dialog;
use SuperNative\Desktop\Facades\Window;

class ReportController
{
    public function archive(Report $report)
    {
        Dialog::alert('Archive this report?', $report->name)
            ->data(['report' => $report->id])
            ->action('Archive', ArchiveReport::class, primary: true)
            ->action('Cancel', style: 'cancel');

        return back();
    }

    public function compare(Report $report)
    {
        Window::open('compare', "/compare/{$report->id}");

        return back();
    }
}
```

A page uses the facades as a [job](../background-work/jobs) does:

- Your windows, menus and menu bar items live in the app's PHP. So a call to `Window`, `MenuBar` or the menus of `Dock` and `AppShell` is carried there, and the request waits for the answer.
- A dialog is shown by the app's PHP, and its callbacks run there when the user answers, after the request has ended. Give it a callback class or an event class. See [Dialogs and Alerts](../desktop-features/dialogs-and-alerts#from-a-page).
- An event that implements `BroadcastsGlobally` is sent to the app. Its listeners run there, and every open window and every page hears it.
- `Notification`, `Clipboard`, `System`, `ChildProcess` and the other facades work as they do in a component.
- A page does not know which window it is in yet, so `Window::current()` and a window call with no key throw. Name the window, as in `Window::close('settings')`.
- A page cannot start [async tasks](../background-work/async-tasks) or call `Concurrency::run()`, as its PHP is done once it has answered the request.

See [Where Your Code Runs](../the-basics/where-your-code-runs) for each of them side by side.

### JavaScript

A page's script may call native code through NativePHP's JavaScript library, the one that pages of NativePHP for Mobile use. Add it to the `imports` of your `package.json`:

```json
{
    "imports": {
        "#nativephp": "./vendor/supernative/desktop/resources/dist/native.js"
    }
}
```

Then import the functions you need:

```js
import { BridgeCall, Browser, Device } from '#nativephp';

await Browser.open('https://laravel.com/docs');

const scan = await BridgeCall('AcmeScanner.Scan', { folder: '/Users/ada/Desktop' });

const device = JSON.parse((await Device.getInfo()).info);
```

`BridgeCall()` calls a [bridge function of one of your plugins](../digging-deeper/plugins#bridge-functions) by name, and returns what it answers. Besides those, a page's script may show an alert with `Dialog.alert()`, open a web or mail link with `Browser.open()`, and read `Device.getInfo()`. Any other call throws. For the rest of the desktop, call one of your routes and use the facades in its controller.

An alert from script has no callbacks, so give it an id and listen for its answer:

```js
import { Dialog, On, Events } from '#nativephp';

On(Events.Alert.ButtonPressed, (payload) => {
    if (payload.id === 'delete-report' && payload.label === 'Delete') {
        // ...
    }
});

await Dialog.alert('Delete this report?', 'This cannot be undone.', ['Cancel', 'Delete'], 'delete-report');
```

The library comes with TypeScript declarations, so your editor can complete its functions and event names.

### Native events

Every page hears what your components hear: window, system, child process and notification events, dialog answers, menu clicks, and your events that implement `BroadcastsGlobally`. Each one arrives with the event's public properties.

`window.Native.on()` is there before your own script runs:

```js
Native.on('SuperNative\\Desktop\\Window\\Events\\WindowFocused', (payload) => {
    console.log(`${payload.id} has focus`);
});
```

With the library, `On()` and `Off()` take the names from `Events`:

```js
import { On, Off, Events } from '#nativephp';

const focused = (payload) => console.log(payload.id);

On(Events.Window.Focused, focused);

// Later, when you no longer need it.
Off(Events.Window.Focused, focused);
```

A Livewire component in a page hears each event as `native:` and the class name, with the properties as named arguments:

```php
use Livewire\Attributes\On;
use Livewire\Component;
use SuperNative\Desktop\Window\Events\WindowFocused;

class Inbox extends Component
{
    #[On('native:'.WindowFocused::class)]
    public function windowFocused(string $id): void
    {
        // ...
    }
}
```

A page hears the events of every window, so check the `id` of a window event. A page hears events only while it is open, and `native:init` fires on `window` once its document has loaded. A web view that shows an address, or HTML you wrote in the tag, hears none of them.

<aside>

#### Only load script you trust

A page of your app runs its script with your app's reach: it may call your plugins' bridge functions, show alerts and hear every native event. So may any script the page loads, from another site or from HTML built out of user input. Prefer script that ships with your app, and take extra care with anything that comes from the network or from your users.

</aside>

### Not yet

- A page does not know which window it is in, so a window call in a page names its window.
- A page in a separate window, `window.open()`, and a link with `target="_blank"` to a page of your app.
- Vite's dev server, a page that reloads after you save a file, and the web inspector and console.
- A streamed response, such as `wire:stream` or server-sent events. The page gets the whole response at once.

## What desktop ignores

| Attribute | Why |
|---|---|
| `dom-storage` | What a page stores goes with the web view |
