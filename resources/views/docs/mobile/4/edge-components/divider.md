---
title: Divider
order: 220
---

## Overview

A thin horizontal line separator. Renders as a 1pt rule. Its color comes from a `border-*` color class if set. Without
one, a `bg-*` class colors the rule. With neither, it uses the platform separator color (`UIColor.separator` on iOS,
the theme's `outline-variant` on Android).

@verbatim
```blade
<native:divider />
```
@endverbatim

<aside>

`<native:divider />` is a self-closing element. It does not accept children.

The line is **always 1pt high**: a border width (`border-2`, or the width passed to `border()`) doesn't change it.
For thicker rules, drop in a styled column instead:
`<native:column class="h-px bg-theme-outline" />` for 1px, `<native:column class="h-1 bg-theme-outline" />` for 4dp, etc.

</aside>

## Supported Tailwind classes

The classes that affect how a divider renders:

| Class | Effect |
|---|---|
| `border-{palette}-{shade}`, `border-[#hex]`, `border-theme-{token}` | Line color |
| `bg-*` | Line color when no `border-*` color is set |
| `opacity-*`, `opacity-[0.5]` | Line opacity |
| `m-*`, `mx-*`, `my-*`, `mt-*` / `mr-*` / `mb-*` / `ml-*` | Spacing around the divider |
| `dark:border-*`, `dark:bg-*` | Dark-mode color override |
| `ios:border-*`, `android:border-*` | Platform-specific color |

## Examples

### Basic separator

@verbatim
```blade
<native:column class="w-full gap-4 p-4">
    <native:text class="text-lg font-bold text-theme-on-surface-variant">Section One</native:text>
    <native:text class="text-theme-on-surface-variant">Some content here.</native:text>
    <native:divider />
    <native:text class="text-lg font-bold text-theme-on-surface-variant">Section Two</native:text>
    <native:text class="text-theme-on-surface-variant">More content here.</native:text>
</native:column>
```
@endverbatim

### Themed divider with margin

@verbatim
```blade
<native:divider class="border-theme-outline my-2 mx-4" />
```
@endverbatim

### In a list

@verbatim
```blade
<native:column class="w-full">
    @foreach($items as $item)
        <native:column class="w-full p-4">
            <native:text class="text-base text-theme-on-surface-variant">{{ $item->name }}</native:text>
        </native:column>
        @unless($loop->last)
            <native:divider />
        @endunless
    @endforeach
</native:column>
```
@endverbatim

### Thicker rule (use a column)

@verbatim
```blade
<native:column class="w-full h-1 bg-theme-outline my-4" />
```
@endverbatim

## Element

```php
use Native\Mobile\Edge\Elements\Divider;

Divider::make()->borderColor('#E2E8F0');
```

- `make()` - Create a divider
- `borderColor(string $hex)` - Line color
- `border(float $width, string $color)` - Also sets the line color. The width has no effect: the rule stays 1pt
