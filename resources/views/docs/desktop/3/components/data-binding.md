---
title: Data Binding
order: 6
---

`native:model` binds an element to a public property of your component. The element shows the property's value, and when the user changes the element, the property changes with it. You write no method for it.

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:input native:model="name" label="Name" />
    <native:toggle native:model="newsletter" label="Send me the newsletter" />

    <native:text>Hello, {{ $name }}</native:text>
</native:column>
```
@endverbatim

```php
public string $name = '';

public bool $newsletter = false;
```

When your code sets the property, the element shows the new value on the next render.

## What each element binds

Declare the property with the type of the value its element sends:

| Element | The property is |
|---|---|
| `toggle`, `checkbox`, `chip` | A boolean |
| `radio-group`, `select` | The chosen value, as a string |
| `button-group`, `tab-row` | The index of the chosen option, as an integer |
| `input`, `textarea` and the other text inputs | A string |
| `slider` | A float. See [Sliders](../edge-components/values-and-dates#sliders) for its rounding |
| `date-picker` | A string |
| `list` | The `value` of the selected row, or an array of them with `multiple`. See [Selecting rows](../edge-components/lists#selecting-rows) |
| `pane` | Whether it is collapsed, as a boolean. See [Split Views and Sidebars](../layout/split-views-and-sidebars#responding-to-a-resize-or-a-collapse) |

## When the property is updated

By default a text input updates its property on every keystroke, and a slider on every move of its thumb. A modifier changes when:

| Modifier | Updates the property |
|---|---|
| `native:model` or `native:model.live` | On every keystroke or move |
| `native:model.blur` or `native:model.lazy` | When the input loses focus, or a drag ends |
| `native:model.debounce.300ms` | When the user pauses for that long |

@verbatim
```blade
<native:input native:model.blur="email" type="email" label="Email" />
<native:input native:model.debounce.300ms="search" placeholder="Search" />
```
@endverbatim

The other elements send a choice as the user makes it, and ignore the modifier. A date picker does not take `.blur` or `.debounce`.

An update that is still waiting goes out before the user's next action in that window. A click on a Save button therefore always finds the text the user typed last, even with `.blur` or `.debounce`.

## Reacting to a change

When the user changes a bound property, the component calls its `updated` hook, named after the property, with the new value: `$search` calls `updatedSearch()`. That is the place to [validate](validation) the field or to load what depends on it. [Lifecycle Hooks](lifecycle-hooks#updating-and-updated) shows the hooks a change runs.

An element may also have an `@change` method beside `native:model`. The property is set first, then the method is called with the same value:

@verbatim
```blade
<native:select native:model="country" :options="$countries" @change="loadRegions" />
```
@endverbatim

## Changing the value in your code

The element shows the user's change at once. Once your component has handled it, the element shows the property's value. So a hook that trims, rounds or refuses a value puts the element right:

```php
use Illuminate\Support\Str;

public function updatedUsername(string $value): void
{
    $this->username = Str::lower(trim($value));
}
```

## Binding into an array

A dotted name binds to a key of an array property:

@verbatim
```blade
<native:input native:model="address.street" label="Street" />
<native:input native:model="address.city" label="City" />
```
@endverbatim

```php
public array $address = ['street' => '', 'city' => ''];

public function updatedAddress(string $value, string $key): void
{
    // $key is 'street' or 'city'
}
```

## Locked properties

A property marked [`#[Locked]`](state#locked-properties) cannot be bound. A change from the element throws a `LockedPropertyException`.

## Without binding

`native:model` is a shorthand. To handle the value yourself, give the element its value and an `@change` method:

@verbatim
```blade
<native:input :value="$name" @change="rename" />
```
@endverbatim

```php
public function rename(string $value): void
{
    $this->name = trim($value);
}
```
