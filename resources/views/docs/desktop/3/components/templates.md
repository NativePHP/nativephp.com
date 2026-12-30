---
title: Templates
order: 2
---

A component's view is a Blade template made of elements, such as `<native:column>`, `<native:text>` and `<native:button>`, which are drawn as native controls. Blade works as it does in a web page.

@verbatim
```blade
<native:column class="p-6 gap-3">
    <native:text class="text-xl font-semibold">Invoices</native:text>

    @foreach ($invoices as $invoice)
        <native:text>{{ $invoice->number }}: {{ $invoice->total }}</native:text>
    @endforeach
</native:column>
```
@endverbatim

## Choosing the view

A component without a `render()` method renders the view named after its class in kebab case, in `resources/views/native`. `InvoiceList` renders `resources/views/native/invoice-list.blade.php`. Only the class name counts, so a class in a subfolder of `app/NativeComponents` still renders a view from `resources/views/native` itself.

To render another view, or to give the view extra data, return it from `render()`:

```php
use Illuminate\View\View;

public function render(): View
{
    return view('native.invoices.index', [
        'overdue' => $this->invoices->where('overdue', true)->count(),
    ]);
}
```

## What the view can read

Every public property of the component is a variable in its view, so `public array $invoices` is `$invoices`. `$this` is the component, so you may call its methods and read its [computed properties](state#computed-properties) with `$this->total`. Data you pass to `view()` is added to the properties.

## Writing the tags

Every element tag starts with `native:`. In a component's view you may leave the prefix out, so `<button>` is the same tag as `<native:button>`:

@verbatim
```blade
<column class="p-6 gap-3">
    <text class="text-xl font-semibold">Invoices</text>

    <button @press="refresh">Refresh</button>
</column>
```
@endverbatim

The short form only applies to views a component renders, so a `<button>` in a web page stays HTML. A [nested component](nested-components) always needs the prefix: write `<native:invoice-row>`, never `<invoice-row>`.

A tag that looks like an element, such as one with a hyphen in its name, but that no element claims fails to compile with `APP_DEBUG` on, and the error screen names it. With it off, the tag is logged and left out.

To show text that looks like a tag, such as a code sample, keep it in PHP and echo it. Written in the view itself, even as a string inside `@{{ }}` or `@@include`, it is read as a tag:

@verbatim
```blade
@php
    $sample = '<invoice-row paid>';
@endphp

<native:text>{{ $sample }}</native:text>
```
@endverbatim

A property of the component works the same way.

## Attributes

An element takes its options as attributes. A plain attribute is a string. Prefix it with a colon to pass a PHP expression, as you would on a Blade component:

@verbatim
```blade
<native:progress-bar :value="$progress" />
<native:select native:model="status" :options="['Draft', 'Sent', 'Paid']" />
<native:text class="text-sm {{ $invoice->overdue ? 'text-red-600' : 'text-gray-500' }}">
    Due {{ $invoice->due_at->diffForHumans() }}
</native:text>
```
@endverbatim

Attributes that start with `@` call your component: `@press="refresh"` runs the `refresh()` method on a click. [Actions](actions) covers those, and [Data Binding](data-binding) covers `native:model`. The attributes of each element are on its page under [Layout](../layout/stacks) and [Elements](../edge-components/text-and-images).

## Partials

Blade's `@@include` works in a component's view, and the partial may use the same tags:

@verbatim
```blade
@foreach ($invoices as $invoice)
    @include('native.partials.invoice-row', ['invoice' => $invoice])
@endforeach
```
@endverbatim

A partial shares the component it is included in, so its `@press` calls that component. When a part of a view needs state or methods, make it a [nested component](nested-components) instead.

## Blade components and layouts

A Blade component works in a component's view too. Its view places what you write between its tags where it echoes `@{{ $slot }}`, and named slots work as they do on the web:

@verbatim
```blade
{{-- resources/views/components/panel.blade.php --}}
<native:column class="p-4 gap-3 rounded-xl bg-white dark:bg-white/10">
    <native:row class="items-center gap-2">{{ $header }}</native:row>
    {{ $slot }}
</native:column>
```

```blade
<x-panel>
    <x-slot:header>
        <native:text class="font-semibold">Invoices</native:text>
    </x-slot>

    <native:text>12 waiting for payment</native:text>
</x-panel>
```
@endverbatim

That makes a Blade component a good layout: put what several views share in it, and each view wraps its own content in the component. A layout may sit inside another one. Like a partial, a Blade component shares the component whose view uses it, so a `@press` in it or in its slot calls that component. [A layout for several components](../layout/split-views-and-sidebars#a-layout-for-several-components) puts a sidebar in one.

You may also wrap an element in a Blade component and pass on its attributes, `native:model` and events included. [Your Design System](../edge-components/your-design-system) shows how to build one that way.

## Building elements in PHP

`render()` may also return elements you build in PHP. Each tag has a class with a static `make()` method, and each attribute is a method on it:

```php
use SuperNative\Core\Edge\Element;
use SuperNative\Core\Edge\Elements\Column;
use SuperNative\Core\Edge\Elements\Text;
use SuperNative\Core\UI\Elements\Button;

public function render(): Element
{
    return Column::make(
        Text::make("{$this->count} invoices")->class('text-xl font-semibold'),
        Button::make('Refresh')->onPress('refresh'),
    )->class('p-6 gap-3');
}
```

The layout elements, `text` and `image` are in `SuperNative\Core\Edge\Elements`, and the controls are in `SuperNative\Core\UI\Elements`. The split view, its panes and the sidebar elements are the desktop's own, in `SuperNative\Desktop\Element`. An event attribute becomes a method that starts with `on`, so `@press` is `onPress()`.
