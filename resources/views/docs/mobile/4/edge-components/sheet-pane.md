---
title: Sheet Pane
order: 355
package: mobile-ui
---

## Overview

An always-on pane drawn inside the screen that the user drags between resting heights, like the sheet in a maps app.
Unlike a [bottom sheet](bottom-sheet), it is not presented over the screen: it is part of the screen's layout, so the
screen behind it stays usable and floating chrome such as a tab bar stays above it. It tracks a drag continuously and
springs to the nearest resting height ("detent") when let go.

The pane is anchored to the bottom of the area it is placed in, inset from the sides and bottom, with rounded
corners and the theme's `background` color. Lay it over the screen's content in a [stack](stack):

@verbatim
```blade static
<native:stack class="w-full h-full">
    <native:column class="absolute top-0 bottom-0 left-0 right-0">
        {{-- the screen's main content, e.g. a map --}}
    </native:column>

    <native:sheet-pane
        class="absolute top-0 bottom-0 left-0 right-0"
        detents="120,420,fit"
        :detent="$detent"
        @change="setDetent"
    >
        <native:column class="w-full p-4 gap-3">
            <native:text class="text-lg font-bold">Nearby</native:text>
        </native:column>

        <native:scroll-view class="w-full flex-1">
            {{-- results --}}
        </native:scroll-view>
    </native:sheet-pane>
</native:stack>
```
@endverbatim

```php
public float|string $detent = 120;

public function setDetent(string $detent): void
{
    $this->detent = $detent === 'fit' ? 'fit' : (float) $detent;
}
```

Dragging a part of the pane that doesn't scroll moves the pane; dragging inside a child scroll view or list scrolls
it. The content is laid out once at the tallest detent and revealed as the pane grows, so it never reflows mid-drag,
and its children are laid out like a [column](column) (a `flex-1` scroll view fills what's left).

## Props

- `detents` - Comma-separated resting heights in points (optional, string, default: `"200,560,780"`). `fit` is a
  resting height equal to the content's measured height, capped at the screen, and combines with point heights
  (`"88,fit"`). With `fit` listed, the content takes its natural height pinned to the top of the pane, and is cut off
  at the bottom when the pane rests lower
- `detent` - The current resting height: a number of points or `fit` (optional, default: the first point height in
  `detents`). Bind it to the value `@change` last reported, so re-renders keep the pane where the user left it. The
  pane only moves when this value changes
- `corner-radius` - Corner radius in points (optional, float, default: `44`). Match the device's screen corners:
  the screen's radius minus the inset. `cornerRadius` is also accepted
- `inset-x` - Space between the pane and the left and right edges, in points (optional, float, default: `8`).
  `insetX` is also accepted
- `inset-bottom` - Space between the pane and the bottom edge, in points (optional, float, default: `8`). On iOS the
  pane reaches down behind the tab bar to the screen's edge. `insetBottom` is also accepted

Style classes (`bg-*`, `border-*`, `rounded-*`) are ignored: the pane paints its own background and shape.

## Events

- `@change` - Component method called when the pane settles on a different detent. It receives the detent as a
  string: the height in points (`"420"`), or `"fit"`. Dragging and springing back to the same detent doesn't call it

## Element

```php
use Native\Mobile\UI\Elements\SheetPane;

SheetPane::make()
    ->detents('120,420,fit')
    ->detent($this->detent)
    ->cornerRadius(48)
    ->onChange('setDetent')
    ->addChild($header)
    ->addChild($results);
```

- `make()` - Create a pane; add its content with `addChild()`
- `detents(string $detents)` - Comma-separated resting heights; `fit` for the content's height
- `detent(float|int|string $height)` - Current resting height, or `'fit'`
- `cornerRadius(float $radius)` - Corner radius
- `insetX(float $points)`, `insetBottom(float $points)` - Insets from the edges
- `onChange(string $method)` - Component method called with the settled detent
