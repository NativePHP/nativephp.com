---
title: Scroll Views
order: 30
---

A `<native:scroll-view>` is a [column](stacks#column) that scrolls when its content is taller than the scroll view. It takes the room it is given, so give it `flex-1` in a column, or a height:

@verbatim
```blade
<native:scroll-view class="flex-1 p-4 gap-2">
    ...
</native:scroll-view>
```
@endverbatim

It places its children as a column does: `gap-*` spaces them, and `items-*` aligns them left, center or right.

## Scrolling sideways

With `horizontal` it is a row that scrolls sideways, and `items-*` aligns its children top, center or bottom:

@verbatim
```blade
<native:scroll-view horizontal class="w-full h-40 items-center gap-3">
    @foreach ($albums as $album)
        <native:image
            src="{{ $album->cover }}"
            class="w-32 h-32 rounded-lg"
            fit="cover"
        />
    @endforeach
</native:scroll-view>
```
@endverbatim

`:shows-indicators="false"` hides its scroll bars.

## Long lists

A scroll view draws every child, so it suits a page of content. For a long list, or one that changes often, use a [list](../edge-components/lists) or a [lazy stack](../edge-components/lists#lazy-stacks), which draw the rows near the view alone. For cells in columns, a [lazy grid](../edge-components/lists#grids) does the same.
