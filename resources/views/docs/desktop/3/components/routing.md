---
title: Routing
order: 8
---

Every component has a path, which you give it with `Route::native()`. A window shows a component by its path, and links between components use paths too. Declare the components of your desktop app in `routes/desktop.php`:

```php
use App\NativeComponents\InvoiceList;
use App\NativeComponents\ShowInvoice;
use Illuminate\Support\Facades\Route;

Route::native('/', InvoiceList::class);
Route::native('/invoices/{invoice}', ShowInvoice::class)->name('invoices.show');
```

## Route files

SuperNative Desktop reads `Route::native()` in any of these files:

| File | For |
|---|---|
| `routes/desktop.php` | The components and windows of your desktop app. The package loads it. |
| `routes/web.php` | Components declared beside your web routes. |

`native:install` writes `routes/desktop.php` for you. The [Declaring Windows](../windows/declaring-windows) page shows the window groups it may also hold.

## Route parameters

A part of the path in braces is a parameter, as in a Laravel route. The component reads it with `$this->param()`, which takes a default:

```php
public function mount(): void
{
    $this->invoice = Invoice::findOrFail($this->param('invoice'));
}
```

You may also take it as a parameter of `mount()` with the same name. Type it with an Eloquent model, and the model is looked up by its route key. Type it with a backed enum, and the enum is made from its value:

```php
use App\Models\Invoice;

public Invoice $invoice;

public function mount(Invoice $invoice): void
{
    $this->invoice = $invoice;
}
```

A typed public property with the parameter's name is filled the same way, before `mount()` runs, so the property alone is enough:

```php
use App\Models\Invoice;
use SuperNative\Core\Attributes\Locked;

#[Locked]
public Invoice $invoice;
```

A model that does not exist throws a `ModelNotFoundException`, and the window shows the error screen. A parameter named in snake case, such as `{invoice_id}`, also fills `$invoiceId`.

When a literal path and a pattern both match, the literal path wins, so `/invoices/new` is reachable beside `/invoices/{invoice}`.

## Named components

Chain `name()` to give a component a name, then build its path with `$this->route()`. Pass a model and its route key goes in the path:

```php
$this->navigate($this->route('invoices.show', $invoice));
```

Outside a component, `Window::route('invoices.show', $invoice)` shows a named component in the window that owns it, as [`Window::navigate()`](navigation#navigating-from-outside-a-component) does with a path. A window handle takes a name too, with `$window->route('invoices.show', $invoice)`. On desktop a component has no HTTP route, so Laravel's `route()` helper does not know its name. Use `$this->route()`, `Window::route()` or a handle's `route()` instead.

## Which window shows a component

A component in no window group opens in the window that navigates to it, or in the window you open on its path. To keep a set of components in a window of their own, wrap them in a `Route::window()` group:

```php
Route::window('settings', function () {
    Route::native('/settings', Settings::class);
    Route::native('/settings/{section}', Settings::class);
});
```

A link to `/settings` from any window then opens the settings window. [Declaring Windows](../windows/declaring-windows) covers groups, and [Navigation](navigation) covers moving between components.

## Components are not HTTP routes

A component runs in your app, with no request and no response. Route middleware does not run for it, and of the methods you may chain onto `Route::native()`, only `name()` has an effect on desktop. The others are ignored, with a line in the log.

When two declarations use the same path, the last one wins, and the log says so.

A path that no component claims cannot be opened. `Window::open()` throws a `ScreenNotFoundException` that names the path and the route files to declare it in.
