---
title: Web View
order: 110
---

A web view shows a web page inside your component. It may show an address, HTML that you write in the tag, or a page of your own app:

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

What you write between the tags is HTML, and Blade fills it in as usual. A tag in it that has the name of an element, such as `<button>` or `<input>`, stays HTML. A `<native:button>` in it is an element all the same.

## A page of your app

With `php`, the web view asks your app's own Laravel for the route in `src`. There is no web server: the web view asks for `php://127.0.0.1/reports`, and your app answers from its PHP. The page may be plain Blade, Livewire, or a page with JavaScript of its own, and it always runs JavaScript:

```php
// routes/web.php
Route::get('/reports', fn () => view('reports'))->middleware('auth');
```

@verbatim
```blade
<native:webview php src="/reports" class="flex-1" />
```
@endverbatim

The page has the address `php://127.0.0.1`, and in a page `config('app.url')` is that address too. So `route()`, `url()`, `asset()`, Vite's assets, `back()`, pagination links, signed URLs and `Storage::url()` all point back into your app, as they do in a browser. A link that you wrote with `http://127.0.0.1` loads as the page it means, and a link to any other site opens in the user's browser.

Run `npm run build` before you run the app. The files in `public` are served as they are, without PHP, and the files of your `public` disk are served at `/storage`, so you do not need `storage:link`. A video may be sought, and a large file is sent in pieces.

### Forms, logins and storage

A form posts as it would in a browser, uploads included, and so do the requests that axios or Inertia send. A redirect is followed in the app, and the page shows the address it landed on.

The cookies of your pages are kept when the app quits, so a user who logged in is still logged in when it starts again, unless the cookie has expired. `localStorage`, `sessionStorage` and IndexedDB are kept as well. Every web view of your app shares one session.

### Files and prompts

A file input opens the file panel as a sheet of the window, and takes `multiple`. `alert()`, `confirm()` and `prompt()` show as sheets of the window, under the name of your app.

A download is saved in the user's Downloads folder, and the page stays where it is. A response that Laravel sends as an attachment, such as `response()->download()` or `Storage::download()`, is a download. So is a link with the `download` attribute, and a file the web view cannot show. The file is named as the response names it, or after its address, and gets a number when that name is taken, such as `report 2.csv`.

### What a page cannot use

A page runs in a PHP of its own, apart from the PHP that runs your components. These do not work in a page:

- `Window` and the other calls that need your components' PHP, such as `MenuBar` and the menus of `Dock` and `AppShell`. In a page they throw a `SuperNative\Desktop\Forwarding\Exceptions\CalledFromPageException` that says so. A `Dialog`, an async task and `Concurrency` refuse as well.
- Native events in a page, `window.Native`, and sending your components an event that implements `BroadcastsGlobally` from a page.
- A page in a window of its own, `window.open()`, and a link with `target="_blank"` to a page of your app.
- Vite's dev server, a page that reloads after you save a file, and the web inspector and console.
- A streamed response, such as `wire:stream` or server-sent events. The page gets the whole response at once.

The `accept` attribute of a file input does not filter the files.

## What desktop ignores

| Attribute | Why |
|---|---|
| `dom-storage` | What a page stores goes with the web view |
