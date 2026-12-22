---
title: Lazy Grid
order: 255
---

## Overview

A self-scrolling grid that only materializes the cells currently in — or about to enter — the viewport. On iOS it
maps to SwiftUI `ScrollView { LazyVGrid }`; on Android to Compose `LazyVerticalGrid`. Both platforms build and lay
out just the visible rows, so a grid of thousands of cells paints instantly and stays smooth.

Lazy grid needs the [`nativephp/mobile-ui`](https://github.com/NativePHP/mobile-ui) plugin, which provides its
native renderers. Without it, `<native:lazy-grid>` throws an unknown-element error.

Reach for it in place of a [`<native:scroll-view>`](scroll-view) wrapping a manually-chunked
[`<native:row>`](row) grid whenever the cell count is large enough to be felt at parse or layout time — a good rule
of thumb is around 50 or more cells.

@verbatim
```blade
<native:lazy-grid :columns="4" :gap="12" class="w-full">
    @foreach (['star', 'heart', 'bell', 'bookmark', 'camera', 'share', 'search', 'settings'] as $icon)
        <native:column class="items-center p-3 rounded-lg bg-theme-surface-variant">
            <native:icon :name="$icon" :size="28" />
        </native:column>
    @endforeach
</native:lazy-grid>
```
@endverbatim

In a real app you would typically loop a collection property on your component (`$icons`) rather than a literal list.

## Props

- `columns` - Number of equal-width tracks the cells flow across. When `horizontal` is set, this becomes the number
  of fixed rows instead (optional, int, default: `2`, minimum `1`). The `grid-cols-N` class sets the same value; if
  both are given, the attribute wins
- `gap` - Spacing in dp applied to **both** axes — between rows and between columns. A `gap-N` class sets it too
  (`gap-3` is 12). Match the surrounding column's `gap-N` if you want flush alignment with neighbouring content
  (optional, float, default: `0`)
- `horizontal` - Flip the scroll orientation. Rows become the cross axis, `columns` is the number of fixed-height
  rows, and the grid scrolls horizontally (SwiftUI `LazyHGrid` / Compose `LazyHorizontalGrid`) (optional, boolean,
  default: `false`)
- `shows-indicators` - Show scroll indicators (optional, boolean, default: `false`) [iOS]. Android's lazy grids draw
  none. `showsIndicators` works too
- `scroll-y` / `scroll-x` <x-docs.version-badge since="4.10.2" /> <x-docs.version-badge package="mobile-ui" since="0.12.2" /> - A
  [`SharedValue`](../digging-deeper/native-motion#scrolling) that follows the scroll position, in points from the start
  of the content (optional)

Bind boolean attributes with `:` (`:horizontal="false"`). A static string such as `horizontal="false"` is a
non-empty string, so it counts as `true`. A bare `horizontal` means `true`.

## Children

Each child becomes one grid cell. Cells fill their column width by default and size to their intrinsic height — wrap
a child in a [`<native:column>`](column) with explicit sizing if you need uniform cell heights.

<aside>

On Android, when a lazy grid sits inside another scrolling container (a scroll view or scrollable column), its main
axis is unbounded and Compose's lazy grids can't measure. In that case the renderer falls back to a non-lazy chunked
grid that wraps its content — the same visual result, without virtualization. Give the grid a bounded height (or let
it be the screen's scroll container) to keep lazy composition.

</aside>

## Examples

### Photo grid

@verbatim
```blade
<native:lazy-grid :columns="3" :gap="2" class="w-full">
    @foreach (range(1, 9) as $i)
        <native:column :height="120">
            <native:image src="https://picsum.photos/seed/grid{{ $i }}/300" class="w-full h-full" fit="cover" />
        </native:column>
    @endforeach
</native:lazy-grid>
```
@endverbatim

Swap `range(1, 9)` for your own `$photos` collection and bind `src` from each item (e.g. `$photo->url`).

### Responsive columns

<x-docs.version-badge since="4.5" />

Set the column count with `grid-cols-N` and add a [breakpoint](layout#responsive-breakpoints) prefix to change it
as the window widens. The grid re-tracks live when an iPad rotates or the app is resized in Split View.

@verbatim
```blade static
<native:lazy-grid :gap="12" class="w-full grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
    @foreach($projects as $project)
        <native:column class="p-4 gap-2 rounded-xl bg-theme-surface">
            <native:text class="font-semibold">{{ $project->name }}</native:text>
        </native:column>
    @endforeach
</native:lazy-grid>
```
@endverbatim

Leave out the `columns` attribute when you use the classes. An explicit `:columns` overrides `grid-cols-*` at every
width.

### Horizontal category shelves

@verbatim
```blade static
<native:lazy-grid :columns="2" :gap="12" horizontal>
    @foreach($products as $product)
        <native:column :width="160" class="p-3 gap-2 rounded-lg bg-theme-surface">
            <native:image src="{{ $product->image }}" :width="136" :height="100" class="rounded-lg" fit="cover" />
            <native:text class="text-sm font-medium">{{ $product->name }}</native:text>
        </native:column>
    @endforeach
</native:lazy-grid>
```
@endverbatim

## Element

```php
use Native\Mobile\Edge\Elements\LazyGrid;
use Native\Mobile\Edge\Elements\Column;
use Native\Mobile\Edge\Elements\Icon;

LazyGrid::make(
    Column::make(Icon::make('star')),
    Column::make(Icon::make('heart')),
)
    ->columns(4)
    ->gap(12);
```

- `make(Element ...$children)` - Create a lazy grid with children
- `columns(int $count)` - Number of tracks (clamped to a minimum of `1`)
- `gap(float $gap)` - Spacing applied to both axes
- `horizontal(bool $value = true)` - Scroll horizontally with fixed rows
- `showsIndicators(bool $value = true)` - Show scroll indicators [iOS]
