---
title: Chip
order: 200
---

## Overview

A compact selectable tag with a boolean active state and an optional leading icon. Renders as a capsule on iOS and as
a Material 3 `FilterChip`, with its default rounded corners, on Android.

When selected, the chip fills with `theme.primary` and uses `theme.onPrimary` for content. When unselected, it uses
`theme.surfaceVariant` with a `theme.outline` 1pt stroke. Colors and shape come from the theme: style and padding
classes (`bg-*`, `border-*`, `rounded-*`, `p-*`) are ignored, while margins and other layout classes apply.

@verbatim
```blade
@php $filterVerified = false; @endphp

<native:chip label="Verified" icon="check" native:model="filterVerified" />
```
@endverbatim

`filterVerified` is a public boolean property on your component — the `@php` line stands in for
`public bool $filterVerified = false;`.

## Props

- `label` - Chip text (optional, string). Can also be passed as the first argument to `make()`
- `selected` / `value` - Whether the chip is active (optional, boolean, default: `false`). Bind it
  (`:selected="$on"`): a static `selected="false"` is a non-empty string and counts as `true`
- `icon` - Leading [icon](icon#icon-name-reference) name (optional, string)
- `ios-icon` / `android-icon` <x-docs.version-badge package="mobile-ui" since="0.4" /> - Per-platform overrides for the leading icon: an [SF Symbol](icon#ios-sf-symbols)
  name on iOS, a [Material Icon](icon#android-material-icons) name on Android. `icon` is the fallback on whichever
  platform has no override. Bound `:ios-icon` / `:android-icon` also accept
  [enum cases](icon#typed-icon-enums); `iosIcon` / `androidIcon` and `ios` / `android` are accepted as aliases
- `disabled` - Disable the chip (optional, boolean, default: `false`)
- `a11y-label` - Accessibility label (optional)
- `a11y-hint` - Accessibility hint (optional)

## Events

- `@change` - Component method called when toggled. Receives the new boolean value
- `@press` - Component method called on tap. With `@press` set, the chip does not toggle itself and `@change` is not
  called: the handler owns the selection, and the chip shows whatever `selected` you send back. Use it when one
  property drives several chips (see [Filter chip row](#filter-chip-row))

## Two-way Binding

`native:model` binds the selected state to a boolean property on your component:

@verbatim
```blade
@php $filterOnSale = false; @endphp

<native:chip label="On Sale" native:model="filterOnSale" />

<native:text class="text-sm text-theme-on-surface-variant">
    {{ $filterOnSale ? 'Showing sale items only' : 'Showing everything' }}
</native:text>
```
@endverbatim

Toggling the chip syncs the new boolean back to `filterOnSale` automatically, and anything that reads the
property — like the `@{{ $filterOnSale ? ... }}` echo above — re-renders with the new value.

## Examples

### Filter chip row

@verbatim
```blade
@php $filter = 'all'; @endphp

<native:row class="w-full gap-2 p-4">
    <native:chip label="All"     :selected="$filter === 'all'"     @press="setFilter('all')" />
    <native:chip label="Active"  :selected="$filter === 'active'"  @press="setFilter('active')" />
    <native:chip label="Archive" :selected="$filter === 'archive'" @press="setFilter('archive')" />
</native:row>
```
@endverbatim

Here `$filter` is a public string property and `setFilter()` is a public method on your component that assigns it —
driving `selected` from one property keeps the row single-select. `@press` matters here: with `@change`, tapping the
active chip would toggle it off on the device even though `$filter` hasn't changed.

### With icon

@verbatim
```blade
@php $onlyVerified = false; @endphp

<native:chip label="Verified" icon="check" native:model="onlyVerified" />
```
@endverbatim

When the platforms need different symbols, override per platform — an SF Symbol on iOS, a Material name on Android:

@verbatim
```blade
@php $tapToPay = false; @endphp

<native:chip label="Tap to Pay" ios-icon="wave.3.right" android-icon="nfc" native:model="tapToPay" />
```
@endverbatim

## Element

```php
use Native\Mobile\UI\Elements\Chip;

Chip::make('Verified')
    ->icon('check')
    ->selected($onlyVerified)
    ->onChange('toggleVerified');
```

- `make(string $label = '')` - Create a chip with an optional label
- `label(string $label)` - Set the chip text
- `selected(bool $selected = true)` - Active state
- `icon(?string $name = null, IosSymbol|string|null $ios = null, AndroidSymbol|string|null $android = null)` -
  Leading icon; pass `ios:` / `android:` for per-platform symbols
- `disabled(bool $value = true)` - Disable the chip
- `a11yLabel(string $value)`, `a11yHint(string $value)` - Accessibility
- `syncMode(string $mode)` - Set by `native:model` modifiers; no effect on the renderers
- `onChange(string $method)` - Component method invoked on toggle
- `onPress(string $method)` - Tap handler that owns the selection; the chip no longer toggles itself
