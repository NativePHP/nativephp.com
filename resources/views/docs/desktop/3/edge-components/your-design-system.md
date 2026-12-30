---
title: Your Design System
order: 10
---

With Blade and Livewire, you build a design system by wrapping elements in Blade components and passing on their attributes. The native elements work the same way. This Blade component gives an [input](text-inputs) the look of your app, and `$attributes` passes on everything else:

@verbatim
```blade
{{-- resources/views/components/field.blade.php --}}
<native:input {{ $attributes->class('px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800') }} />
```

You may then write `<x-field>` wherever you would write `<native:input>`:

```blade
<x-field
    native:model.blur="email"
    label="Email"
    placeholder="ada@example.com"
    @submit="subscribe"
/>
```

Everything you write on `<x-field>` goes to the input: options, classes, events, and `native:model` with any modifier. `email` and `subscribe` are a property and a method of the component whose view uses `<x-field>`. To pass a boolean or another PHP value, prefix the attribute with a colon, as on any Blade component: `:disabled="$invoice->isPaid()"`.
@endverbatim

Add a button, a card and a few others in the same way, and you have a design system. Change the look of one in its view, and it changes everywhere you use it. This form is made of the Blade components on this page:

<x-docs.element-shot name="design-system" alt="A form with two fields, a textarea on a card and two buttons, all with the same rounded corners and colors" />

## Overriding the defaults

The attributes in the view are the defaults, and what you write on the Blade component wins over them. Your classes come after those of the view, and where two classes set the same thing, the last one wins:

@verbatim
```blade
{{-- resources/views/components/search.blade.php --}}
<native:input
    icon="search"
    placeholder="Search"
    {{ $attributes->class('w-full rounded-full bg-slate-100 dark:bg-slate-800') }}
/>
```

```blade
<x-search native:model="query" placeholder="Search invoices" class="w-64 rounded-lg" />
```

This field takes its width, corners and placeholder from `<x-search>`, and its icon and background from the view.
@endverbatim

A fixed size is the exception: `w-64` or `h-10` wins over `w-full` or `h-full` wherever you write it. With `w-64` in the view, `w-full` on the Blade component does nothing, so leave fixed sizes out of a view you also want to use at full width.

## Variants

To offer more than one look, declare a prop with `@@props` and let it choose the classes. A `<native:button>` draws its own box and ignores classes for the background and the padding, so this button is a [pressable](buttons#pressable), which draws only what you give it:

@verbatim
```blade
{{-- resources/views/components/button.blade.php --}}
@props(['variant' => 'primary'])

<native:pressable {{ $attributes->class([
    'items-center px-4 py-2 rounded-xl',
    'bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700' => $variant === 'primary',
    'bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600' => $variant === 'quiet',
]) }}>
    <native:text class="font-medium {{ $variant === 'primary' ? 'text-white' : '' }}">
        {{ $slot }}
    </native:text>
</native:pressable>
```

```blade
<x-button @press="save">Save</x-button>
<x-button variant="quiet" @navigate='/contacts'>Cancel</x-button>
```
@endverbatim

A pressable takes no `disabled`. Leave out the `@press` while the button should do nothing.

## Wrapping several elements

When the view has several elements, `only()` and `except()` choose which attributes each one gets. Here the column gets the classes, and the textarea gets the rest:

@verbatim
```blade
{{-- resources/views/components/notes.blade.php --}}
@props(['title'])

<native:column {{ $attributes->only('class')->class('gap-2 p-4 rounded-2xl bg-white dark:bg-slate-900') }}>
    <native:text class="font-semibold">{{ $title }}</native:text>
    <native:textarea class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800" {{ $attributes->except('class') }} />
</native:column>
```

```blade
<x-notes title="Notes" native:model.debounce.300ms="notes" rows="4" class="w-full" />
```
@endverbatim

The other methods of Blade's [attribute bag](https://laravel.com/docs/blade#component-attributes) work too. `$attributes->whereStartsWith('native:model')` returns the binding, with or without a modifier.

## State and methods

A Blade component keeps no state between renders. When a part of your design system needs state or methods, make it a [nested component](../components/nested-components).

## See also

- [Styling](../components/styling): sizes, colors and the dark appearance.
- [Templates](../components/templates#blade-components-and-layouts): slots and layouts in Blade components.
- [Tailwind](../layout/tailwind): every class the Mac draws.
