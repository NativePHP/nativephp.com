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

With `php`, your app's Laravel answers the route in `src`, with no web server. The page may be plain Blade, Livewire, or a page with JavaScript, and it always runs JavaScript:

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

### What a page cannot use

A page runs in a PHP apart from the one that runs your components. These do not work in a page:

- `Window` and the other calls that need your components' PHP, such as `MenuBar` and the menus of `Dock` and `AppShell`. In a page they throw a `SuperNative\Desktop\Forwarding\Exceptions\CalledFromPageException` that says so. A `Dialog`, an async task and `Concurrency` refuse as well.
- Native events in a page, `window.Native`, and sending your components an event that implements `BroadcastsGlobally` from a page.
- A page in a separate window, `window.open()`, and a link with `target="_blank"` to a page of your app.
- Vite's dev server, a page that reloads after you save a file, and the web inspector and console.
- A streamed response, such as `wire:stream` or server-sent events. The page gets the whole response at once.

## What desktop ignores

| Attribute | Why |
|---|---|
| `dom-storage` | What a page stores goes with the web view |
