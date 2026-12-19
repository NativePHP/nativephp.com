---
title: Activity Indicator
order: 100
---

## Overview

A circular spinner indicating background activity. Always indeterminate — for determinate progress use
[`<native:progress-bar>`](progress-bar). Renders as a SwiftUI `ProgressView` on iOS and Material3
`CircularProgressIndicator` on Android.

@verbatim
```blade
<native:activity-indicator />
```
@endverbatim

## Props

All [shared layout and style attributes](layout) are supported, plus:

- `size` - `"sm"`, `"md"` (default), or `"lg"` (optional, string). `"small"` and `"large"` and the legacy ints
  `1`=large, `2`=small are also accepted. Any other value gives `"md"`
- `color` - Spinner color (optional). Takes a hex value (`#7C3AED`, or with alpha as `#7C3AED80`), a palette name
  (`violet-600`), `white`, `black` or `transparent`, each with an optional `/N` opacity (`white/70`). A `text-*` class
  (`text-white`, `text-theme-on-primary`) sets it too; the attribute wins if both are given. Leave unset to use the
  theme's `primary` token
- `a11y-label` - Accessibility label (optional). On Android it defaults to "Loading", and the spinner is announced
  when it appears
- `a11y-hint` - Accepted, but currently has no effect: only `a11y-label` is read

<aside>

`<native:activity-indicator />` is a self-closing element. It does not accept children.

The default tint comes from the theme's `primary` token. The `color` prop is an escape hatch — useful when the spinner sits on
a non-theme-styled container (e.g. a light spinner over a dark image overlay).

</aside>

## Examples

### Centered loading screen

@verbatim
```blade
<native:column class="w-full h-[200] items-center justify-center">
    <native:activity-indicator size="lg" />
    <native:text class="text-base text-theme-on-surface-variant mt-4">Loading...</native:text>
</native:column>
```
@endverbatim

On a real loading screen, use `<native:column fill center>` at the page root instead — the fixed `h-[200]` here just
gives the example a bounded area to center in.

### Inline loading

@verbatim
```blade
<native:row class="gap-2 items-center">
    <native:activity-indicator size="sm" />
    <native:text class="text-sm text-theme-on-surface-variant">Refreshing</native:text>
</native:row>
```
@endverbatim

### Override the tint

@verbatim
```blade
<native:activity-indicator color="#7C3AED" />
<native:activity-indicator class="text-white/70" />
```
@endverbatim

## Element

```php
use Native\Mobile\UI\Elements\ActivityIndicator;

ActivityIndicator::make()
    ->size('lg')
    ->color('#7C3AED')
    ->a11yLabel('Loading messages');
```

- `make()` - Create a new indicator
- `size(string|int $size)` - `"sm" | "md" | "lg"`, or `"small"` / `"large"`. Legacy: `1`=large, `2`=small
- `color(string $hex)` - Override the theme tint. Takes the same values as the `color` attribute
- `a11yLabel(string $value)` - Accessibility label
- `a11yHint(string $value)` - Accepted, but currently has no effect
