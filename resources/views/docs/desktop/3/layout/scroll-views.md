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

## Snapping

A scroll view with `snap-x`, or with `snap-y` for one that scrolls down, comes to rest with a child lined up with its edge. Give each child it should stop at `snap-start`, `snap-center` or `snap-end`, for the edge of the child that lines up. The children may be anywhere in the scroll view, such as in a row inside it, which lets you space them with `gap-*` and `px-*`:

@verbatim
```blade
<native:scroll-view horizontal class="w-full snap-x snap-mandatory">
    <native:row class="gap-3 px-4">
        @foreach ($albums as $album)
            <native:image
                src="{{ $album->cover }}"
                class="w-60 h-40 rounded-2xl snap-start"
                fit="cover"
            />
        @endforeach
    </native:row>
</native:scroll-view>
```
@endverbatim

With `snap-mandatory` the scroll view always comes to rest at a child. With `snap-proximity`, which is the default, it does so only when a scroll ends near one. A list, a lazy stack and a lazy grid do not snap.

## Long lists

A scroll view draws every child, so it suits a page of content. For a long list, or one that changes often, use a [list](../edge-components/lists) or a [lazy stack](../edge-components/lists#lazy-stacks), which draw the rows near the view alone. For cells in columns, a [lazy grid](../edge-components/lists#grids) does the same.
