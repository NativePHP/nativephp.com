---
title: Data Binding
order: 20
---

## Overview

`native:model` two-way binds a native input to a public property on your component — the native equivalent of
Livewire's `wire:model`. Type into a field, toggle a switch, drag a slider, and the bound property updates on the
PHP side; change the property in PHP and the control reflects it on the next render.

@verbatim
```blade static
<native:outlined-text-input native:model="name" placeholder="Your name" />
```
@endverbatim

```php
class ProfileScreen extends NativeComponent
{
    public string $name = '';
}
```

That's the whole contract: no `@press`, no manual `onChange` handler. The value lives in `$name`, and every
render sees the current value.

## Supported controls

Any input-style EDGE component binds with `native:model`:

- [`<native:outlined-text-input>`, `<native:filled-text-input>` and `<native:bare-text-input>`](../edge-components/text-input) — string
- [`<native:toggle>`](../edge-components/toggle) / [`<native:checkbox>`](../edge-components/checkbox) — boolean
- [`<native:slider>`](../edge-components/slider) — float
- [`<native:radio-group>`](../edge-components/radio-group) / [`<native:select>`](../edge-components/select) — string
- [`<native:chip>`](../edge-components/chip) / [`<native:button-group>`](../edge-components/button-group) — selection
- [`<native:tab-row>`](../edge-components/tab-row) — int (active index)

The bound value is coerced to match the control: a toggle syncs a `bool`, a slider a `float`, a tab row an `int`,
text and pickers a `string`. Declare your property with the matching type.

## Sync modifiers

By default the property updates on **every** change (each keystroke). Modifiers change *when* the sync fires —
useful for text inputs where syncing on every character is wasteful:

| Modifier | When it syncs |
| --- | --- |
| `native:model` (or `.live`) | On every change — the default. |
| `native:model.blur` | Not while typing. The pending text is sent when the field loses focus, when the user submits, and just before a tap on another control is handled. |
| `native:model.lazy` | Alias for `.blur`. |
| `native:model.debounce.300ms` | After the user stops changing it for the given delay, or straight away in the same three cases as `.blur`. |

The delay is written in milliseconds with an `ms` suffix. `native:model.debounce` with no delay, or with one in any
other form (`.debounce.1s`), uses 300ms. An unknown modifier falls back to a live binding.

For text the user types freely, prefer a short debounce such as `native:model.debounce.150ms`. A live binding sends
every keystroke to PHP, and when someone types quickly an earlier keystroke's value can come back after later ones and
overwrite them, so characters appear to vanish. See
[Text Input › Choosing a sync mode](../edge-components/text-input#choosing-a-sync-mode).

@verbatim
```blade static
{{-- Sync only when the user leaves the field --}}
<native:outlined-text-input native:model.blur="email" />

{{-- Sync 500ms after typing stops --}}
<native:outlined-text-input native:model.debounce.500ms="search" />
```
@endverbatim

## Reacting to changes

When a bound property changes from the UI, the framework fires the matching
[`updated{Property}()`](lifecycle-hooks#updatedproperty) hook, passing the new value — the place to run
validation or trigger side effects:

```php
public string $search = '';
public array $results = [];

public function updatedSearch(string $value): void
{
    $this->results = Product::search($value)->get()->all();
}
```

A change also invalidates every [`#[Computed]`](lifecycle-hooks#related) value, so anything derived from the
property recomputes on the next frame. Together these let you keep components declarative: bind inputs to
properties, derive the rest with computed methods, and let the UI re-render itself.

The full set of hooks, in the order they run:

1. `updating($path, $value)` and `updating{Property}($value, $key)` — before the property is written
2. the property is written
3. `updated($path, $value)` and `updated{Property}($value, $key)` — after

Each hook is only called if your component defines it. `$path` is the bound path as written (`email`,
`profile.name`), and `$key` is the part after the property name, or `null` for a plain property.

## Binding into arrays and objects

Bind to a key inside an array or object property with a dotted path:

@verbatim
```blade static
<native:outlined-text-input native:model.blur="profile.name" label="Name" />
<native:outlined-text-input native:model.blur="profile.address.city" label="City" />
```
@endverbatim

```php
public array $profile = ['name' => '', 'address' => ['city' => '']];
```

A key that doesn't exist yet reads as `null` and is created by the first change. The hooks above run for the root
property (`updatedProfile($value, 'address.city')`), and a nested hook named after the whole path runs too, with the
last key: `updatedProfileAddressCity($value, 'city')`, and `updatingProfileAddressCity()` before it.

## Locking a property

Mark a public property `#[Locked]` when it must never be changed from the UI, such as an id or an owner key:

```php
use Native\Mobile\Attributes\Locked;

#[Locked]
public int $accountId;
```

A `native:model` binding to it, or an inline `@press="$accountId = 5"` handler, throws a `LockedPropertyException`
instead of writing it. Your component's own methods can still assign it.

## Without binding

`native:model` is sugar. If you'd rather handle the event yourself — to transform the value, or to bind to
something other than a public property — set the value and change handler directly:

@verbatim
```blade static
<native:outlined-text-input :value="$name" @change="rename" />
```
@endverbatim

```php
public function rename(string $value): void
{
    $this->name = trim($value);
}
```

You can also keep `native:model` and add `@change` on the same element. The property syncs first, with its hooks,
and then your handler is called with the same value. The handler still runs if the sync throws, for example from a
validation failure in an `updated` hook:

@verbatim
```blade static
<native:outlined-text-input native:model.blur="email" @change="checkAvailability" />
```
@endverbatim

<aside>

The older `@model="name"` shorthand still works and is the same as plain `native:model="name"`. It takes no
modifiers, so prefer `native:model`.

</aside>
