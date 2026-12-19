---
title: Progress Bar
order: 300
---

## Overview

A linear progress indicator showing determinate progress in `[0.0, 1.0]`. Add `indeterminate` for work of unknown
length: Android animates the Material linear indicator, and iOS shows the system's indeterminate `ProgressView`
spinner. A bar with neither `value` nor `indeterminate` is an empty determinate bar, not an indeterminate one.

For a circular spinner use [`<native:activity-indicator>`](activity-indicator) instead.

The progress fill uses `theme.primary`. On Android the track uses `theme.surfaceVariant`; iOS draws the system
track. The optional `color` prop is an escape hatch for non-theme containers.

@verbatim
```blade
<native:progress-bar :value="0.65" />
```
@endverbatim

## Props

- `value` - Current progress in `[0.0, 1.0]`; values outside are clamped (optional, float, default: `0`)
- `indeterminate` - Show indeterminate progress instead of `value` (optional, boolean, default: `false`). Bind it to
  switch it off (`:indeterminate="$loading"`): a static `indeterminate="false"` is a non-empty string and counts as
  `true`
- `color` - Override the fill color (optional, string). Takes any
  [color value](../digging-deeper/theming#color-values): hex, a palette name such as `green-500`, or `/N` opacity
- `track-color` - Override the track color (optional, string, same values as `color`) [Android]. iOS keeps the
  system track. `trackColor` is also accepted
- `a11y-label` - Accessibility label (optional)

<aside>

`<native:progress-bar />` is a self-closing element. It does not accept children.

</aside>

## Examples

### Determinate

@verbatim
```blade
@php $progress = 0.65; @endphp

<native:column class="w-full gap-2 p-4">
    <native:row class="w-full justify-between">
        <native:text class="text-sm text-theme-on-surface">Uploading</native:text>
        <native:text class="text-sm text-theme-on-surface-variant">{{ round($progress * 100) }}%</native:text>
    </native:row>
    <native:progress-bar :value="$progress" />
</native:column>
```
@endverbatim

Here `$progress` stands in for a public property on your component — declare `public float $progress = 0.65;` and update it as the work advances; the bar and the percentage label track it automatically.

### Indeterminate

@verbatim
```blade
<native:progress-bar indeterminate a11y-label="Loading" />
```
@endverbatim

### With color override

@verbatim
```blade
<native:progress-bar :value="0.4" color="#22C55E" track-color="#DCFCE7" />
```
@endverbatim

<aside>

`track-color` currently applies on Android only — iOS keeps the system track. The `color` fill override works on both platforms. Prefer the theme defaults (fill: `theme.primary`, track: `theme.surfaceVariant` on Android) unless a fixed color is the point, since hex overrides don't adapt to dark mode.

</aside>

## Element

```php
use Native\Mobile\UI\Elements\ProgressBar;

ProgressBar::make()->value(0.65);

ProgressBar::make()->indeterminate();
```

- `make()` - Create a progress bar
- `value(float $val)` - Determinate progress in `[0.0, 1.0]`; also turns `indeterminate` off
- `indeterminate(bool $value = true)` - Force indeterminate mode
- `color(string $color)` - Override the fill tint
- `trackColor(string $color)` - Override the track color [Android]
- `a11yLabel(string $value)` - Accessibility label
