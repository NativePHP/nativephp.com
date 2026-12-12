---
title: Scroll Views
order: 30
---

A scroll view is a column that scrolls when its content is taller than the scroll view. It takes the room it is given, so give it `flex-1` in a column, or a height:

@verbatim
```blade
<native:scroll-view class="flex-1 p-4 gap-2">
    ...
</native:scroll-view>
```
@endverbatim

With `horizontal` it is a row that scrolls sideways. `:shows-indicators="false"` hides its scroll bars.

A scroll view draws every child, so it suits a page of content. For a long list, or one that changes often, use a [list](../edge-components/lists) or a lazy stack, which draw the rows near the view alone.
