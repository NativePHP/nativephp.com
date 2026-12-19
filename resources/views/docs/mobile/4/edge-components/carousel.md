---
title: Carousel
order: 180
---

## Overview

A horizontally scrolling carousel. On iOS each child is `item-width` wide, laid out in a lazy horizontal stack with
`item-spacing` between items and 16pt of padding at each end; it scrolls freely, without snapping, and the
scroll indicator is hidden. On Android it is a
Material 3 carousel: by default a multi-browse carousel, where `item-width` is the preferred width of the large item
and the items beside it shrink as they scroll out, and a swipe snaps to an item.

@verbatim
```blade
<native:carousel :item-width="280" :item-spacing="12">
    @foreach($posts as $post)
        <native:column :height="200" :padding="16" class="bg-theme-surface-variant">
            <native:text class="text-lg font-bold text-theme-on-surface">{{ $post->title }}</native:text>
            <native:text class="text-sm text-theme-on-surface-variant">{{ $post->excerpt }}</native:text>
        </native:column>
    @endforeach
</native:carousel>
```
@endverbatim

## Props

- `item-width` - Width of each child in dp (optional, float, default: `200`). `itemWidth` is also accepted
- `item-spacing` - Spacing between items in dp (optional, float, default: `8`). `itemSpacing` is also accepted.
  `0` puts the items edge to edge; a negative value uses the default
- `variant` - Android carousel type (optional, string, default: `multi_browse`) [Android]:
    - `multi_browse` — Material multi-browse carousel; `item-width` is the preferred width of the large item
    - `uncontained` — every item keeps `item-width`, and items scroll past the edge

  iOS ignores `variant` and always draws fixed-width items
- `a11y-label` - Accessibility label (optional)
- `a11y-hint` - Accessibility hint (optional) [Android]. iOS doesn't read it

## Children

Accepts any EDGE elements as children. Each child is clipped to a rounded rectangle by the renderer — 16pt on iOS,
and the Material `extraLarge` shape (~28dp) on Android — so border-radius styling on the child itself is optional.

<aside>

For more control over snapping, indicators, or vertical paging, use a [`<native:scroll-view>`](scroll-view)
wrapping a [`<native:row>`](row).

</aside>

## Examples

### Featured cards

@verbatim
```blade
<native:carousel :item-width="320" :item-spacing="16">
    @foreach($features as $feature)
        <native:column :height="180" bg="{{ $feature->color }}" :padding="20">
            <native:text class="text-2xl font-bold text-white">{{ $feature->title }}</native:text>
            <native:spacer />
            <native:text class="text-base text-white">{{ $feature->subtitle }}</native:text>
        </native:column>
    @endforeach
</native:carousel>
```
@endverbatim

### Avatar strip

@verbatim
```blade
<native:carousel :item-width="80" :item-spacing="8">
    @foreach($contacts as $contact)
        <native:column :height="100" center :gap="6">
            <native:stack class="w-[64] h-[64]">
                <native:column class="w-full h-full rounded-full bg-theme-surface-variant items-center justify-center">
                    <native:text class="text-base font-bold text-theme-on-surface-variant">{{ $contact->initials }}</native:text>
                </native:column>
                <native:image src="{{ $contact->avatar }}" :width="64" :height="64" class="rounded-full" fit="cover" alt="{{ $contact->name }}" />
            </native:stack>
            <native:text class="text-xs text-theme-on-surface">{{ $contact->name }}</native:text>
        </native:column>
    @endforeach
</native:carousel>
```
@endverbatim

`rounded-full` makes the avatar circular. The initials layer underneath the image acts as a fallback: it shows while the
avatar is loading, or whenever `$contact->avatar` is empty.

## Element

```php
use Native\Mobile\UI\Elements\Carousel;

Carousel::make($child1, $child2, $child3)
    ->itemWidth(280)
    ->itemSpacing(12);
```

- `make(Element ...$children)` - Create a carousel with children
- `itemWidth(float $width)` - Width per item
- `itemSpacing(float $spacing)` - Spacing between items
- `variant(string $variant)` - `multi_browse` (default) or `uncontained` [Android]
- `a11yLabel(string $value)` - Accessibility label
- `a11yHint(string $value)` - Accessibility hint [Android]
