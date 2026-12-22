---
title: Popover
order: 295
package: mobile-ui
---

## Overview

A small bubble that floats beside a view while `visible` is true, such as a row of reactions above a message. Its
children are the bubble's content. iOS shows a system popover with its arrow (kept a popover on iPhone too); Android
shows a raised Material surface in a popup. The bubble's color is the theme's `surface`.

The element itself draws nothing and takes no touches: it marks the spot the bubble points at. Lay it over the view
it belongs to, usually in a [stack](stack) with `class="absolute top-0 bottom-0 left-0 right-0"`.

@verbatim
```blade
@php $reacting = false; @endphp

<native:stack>
    <native:pressable @longPress="$reacting = true">
        <native:text class="p-3 rounded-xl bg-theme-surface-variant">Long-press to react</native:text>
    </native:pressable>

    <native:popover
        class="absolute top-0 bottom-0 left-0 right-0"
        :visible="$reacting"
        @dismiss="$reacting = false"
    >
        <native:row class="gap-2 p-2">
            <native:button label="👍" @press="react('👍')" />
            <native:button label="❤️" @press="react('❤️')" />
        </native:row>
    </native:popover>
</native:stack>
```
@endverbatim

## Props

- `visible` - Whether the bubble is shown (required, boolean). `"false"`, `"0"` and `"off"` read as false
- `placement` - The side the bubble prefers: `top` or `bottom` (optional, string, default: `top`). It takes the other
  side when there isn't room between the view and the screen's safe area. Any other value throws
- `a11y-label` - Accessibility label (optional)

Style classes (`bg-*`, `border-*`, `rounded-*`) are ignored: the bubble's look comes from the platform and the theme.

## Events

- `@dismiss` - Component method called when the person closes the bubble: a tap outside it, or Android's back button.
  Setting `visible` to `false` from PHP never calls it. Handle it to keep `visible` in sync

## Element

```php
use Native\Mobile\UI\Elements\Popover;

Popover::make()
    ->visible($reacting)
    ->placement('bottom')
    ->onDismiss('closeReactions')
    ->addChild($reactionRow);
```

- `make()` - Create a popover; add the bubble's content with `addChild()`
- `visible(bool $value = true)` - Show or hide the bubble
- `placement(string $placement)` - `top` or `bottom`
- `onDismiss(string $method)` - Component method called when the person closes it
