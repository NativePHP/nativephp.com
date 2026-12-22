---
title: Positioning
order: 190
---

## Overview

Most layouts use the flex engine — children flow inside their parent column or row. For overlays like floating
action buttons, badges that hang off the edge of an avatar, or a "skip" button pinned to a corner, the framework
also supports CSS-style absolute positioning.

## Tailwind classes

@verbatim
```blade
<native:column class="absolute bottom-[20] right-[20]">
    {{-- Pinned to the bottom-right corner of the parent --}}
</native:column>
```
@endverbatim

- `absolute` - Take this element out of flex flow and position it within its parent
- `relative` - Default; element flows normally
- `top-[N]` - Inset from the parent's top edge (dp)
- `right-[N]` - Inset from the parent's right edge (dp)
- `bottom-[N]` - Inset from the parent's bottom edge (dp)
- `left-[N]` - Inset from the parent's left edge (dp)
- `inset-N`, `inset-x-N`, `inset-y-N` - The same inset on all four edges, on left and right, or on top and bottom.
  `inset-0` stretches the child over its whole parent

The edges also take the spacing scale (`top-4` is 16dp), and negative values hang the child outside its parent:
`-top-2`, `-right-[6]`.

## Attributes and PHP

The classes set the same layout fields as these attributes:

- `position-type` - `0` relative, `1` absolute (int)
- `position-top`, `position-right`, `position-bottom`, `position-left` - Insets in dp (float)

In PHP, `->absolute()` takes the element out of the flow and `->insets()` sets the edges: one value for all four,
two for vertical and horizontal, or four for top, right, bottom and left.

<aside>

An edge set to `0` through an attribute or `insets()` counts as not set, so `position-bottom="0"` doesn't anchor
anything. To pin an edge at zero, use a class: `bottom-0`, `inset-0`, `inset-x-0`.

</aside>

## Anchor convention

When `right-[N]` is set and `left-` is unset, the child anchors to the parent's right edge offset by N. Same for
`bottom-`. This mirrors CSS `position: absolute` shorthand.

If both `left-` and `right-` are set, the child stretches between them. Likewise for `top-` and `bottom-`.

## Children larger than their parent

<x-docs.version-badge changed="4.10.2" />

An absolute child with a fixed size keeps it, even when its parent is smaller, and hangs over the edges. Add
`overflow-hidden` to the parent to [cut off](../edge-components/layout#clipping) what sticks out.

## Common pattern: floating action button

A FAB pinned to the bottom-right of a screen:

@verbatim
```blade
<native:column class="w-full h-full bg-[#f7f9fb]">
    <native:scroll-view class="w-full flex-1">
        {{-- main content --}}
    </native:scroll-view>

    <native:column @press="newMessage"
        class="absolute bottom-[20] right-[20] w-[56] h-[56] rounded-2xl bg-[#00677d] items-center justify-center">
        <native:icon name="plus.message.fill" :size="24" color="#FFFFFF" />
    </native:column>
</native:column>
```
@endverbatim

Absolute children only occupy their placed bounds — siblings receive scroll and touch events normally.

<aside>

Inside a `<native:stack>`, an absolute child is pinned by its insets, which is handy for a badge over an icon, but it
isn't stretched: when both `left-` and `right-` (or `top-` and `bottom-`) are set, `left-` and `top-` win. Use a
`<native:row>` or `<native:column>` as the parent when you need `inset-0` to fill it.

</aside>
