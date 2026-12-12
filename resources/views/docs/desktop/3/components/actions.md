---
title: Actions
order: 4
---

An action is a public method on your component that the view calls when the user does something. Name it in an event attribute, such as `@press`, and it runs on every click. When it returns, the component renders again.

```php
namespace App\NativeComponents;

use App\Models\Invoice;
use SuperNative\Core\Edge\NativeComponent;

class Invoices extends NativeComponent
{
    public array $invoices = [];

    public function mount(): void
    {
        $this->refresh();
    }

    public function refresh(): void
    {
        $this->invoices = Invoice::latest()->get()->all();
    }
}
```

@verbatim
```blade
<native:button @press="refresh">Refresh</native:button>
```
@endverbatim

## Passing arguments

Write the arguments in parentheses. They are literals: numbers, strings in single quotes, `true`, `false` and `null`. To pass a value from the view, echo it:

@verbatim
```blade
@foreach ($invoices as $invoice)
    <native:button @press="archive({{ $invoice->id }})">Archive</native:button>
@endforeach

<native:button @press="filter('overdue')">Overdue</native:button>
```
@endverbatim

## Models, enums and services

Type a parameter with an Eloquent model and the argument is looked up by its route key, as in a Laravel route. A backed enum is made from its value, and any other class is resolved from the container:

```php
use App\Models\Invoice;
use App\Services\InvoiceArchiver;

public function archive(Invoice $invoice, InvoiceArchiver $archiver): void
{
    $archiver->archive($invoice);

    $this->refresh();
}
```

The view passes the id, so `archive(@{{ $invoice->id }})` calls `archive()` with the invoice and the archiver.

## Setting a property without a method

For a change that needs no method, write the assignment in the attribute. The value has to be a literal, and `!` flips a boolean:

@verbatim
```blade
<native:button @press="$tab = 'paid'">Paid</native:button>
<native:button @press="$showArchived = !$showArchived">Show archived</native:button>
```
@endverbatim

The property has to be public. A [locked](state#locked-properties) property refuses the change, as it does a binding.

## Other events

`@press` is the event of a click. Other elements send other events, and the value they carry comes after the arguments you write:

@verbatim
```blade
<native:select :options="['Draft', 'Sent', 'Paid']" @change="statusChanged" />
<native:input placeholder="Search" @submit="search" />
<native:select :options="$sizes" @change="picked('size')" />
```
@endverbatim

```php
public function statusChanged(string $status): void
{
    // ...
}

public function picked(string $field, string $value): void
{
    // picked('size', 'M')
}
```

The events of each element are on its page under [Layout](../layout/stacks) and [Elements](../edge-components/text-and-images). To keep a property in step with an input, use [`native:model`](data-binding) instead of an `@change` method.

## Which methods a view may call

A view may call any public method of your component, except the ones that belong to the framework: `mount()`, `render()`, the `updating` and `updated` hooks, and the methods of `NativeComponent` itself. Make a method `protected` or `private` to keep it from the view. With `APP_DEBUG` on, a view that names a method which does not exist, or which it may not call, shows the error screen when the user clicks.

## Skipping the render

Every action renders the component when it returns. For an action that changes nothing the view shows, mark it `#[Renderless]` and the window keeps the frame it has:

```php
use SuperNative\Core\Attributes\Poll;
use SuperNative\Core\Attributes\Renderless;

#[Poll(5000)]
#[Renderless]
public function sync(): void
{
    $this->async(static fn () => Inbox::fetch())
        ->finished(fn (array $messages) => $this->messages = $messages);
}
```

The attribute works on an action, a [`#[Poll]`](state#polling) method and an [`#[On]`](events) handler. Anything else that asks for a render in the same turn still gets one. Here the `finished()` callback renders the component once the messages arrive.

A method that decides as it runs calls `$this->skipRender()` instead:

```php
public function save(): void
{
    if (! $this->dirty) {
        $this->skipRender();

        return;
    }

    // ...
}
```

With `APP_DEBUG` on, a method that keeps rendering a frame identical to the one on screen is named once in your log, so you can find the methods that would benefit from the attribute.

## Slow work

An action runs in your app's PHP, which every window shares, so a slow action holds up all of them. `$this->async()` runs a closure in the background and hands its result back to the component:

```php
public function export(): void
{
    $this->exporting = true;

    $this->async(static fn () => Report::export())
        ->finished(function (string $path) {
            $this->exporting = false;
            $this->exportPath = $path;
        });
}
```

The closure must be `static`, as `$this` stays with the component. [Async Tasks](../background-work/async-tasks) has the rest.
