---
title: Lazy Stack
order: 257
package: mobile-ui
---

## Overview

A vertical scroll of children drawn lazily: only the children on screen and near it are built. It is meant for long
feeds that change often, such as a live log, a chat or a stream of events. iOS draws it with a `LazyVStack` in a
`ScrollView`, Android with a `LazyColumn`.

Unlike [`<native:list>`](list), it has no separators, swipe actions, pull-to-refresh, sections or row callbacks: each
child draws itself. In return, a stack that has taken thousands of inserts updates as fast as a new one, where a list
gets slower with every insert.

@verbatim
```blade static
<native:lazy-stack class="w-full flex-1 gap-2" :content-padding="16">
    @foreach ($events as $event)
        <native:list-item :native:key="'event-'.$event->id" :headline="$event->title" />
    @endforeach
</native:lazy-stack>
```
@endverbatim

Give each child a stable `native:key`. A child added above the screen then doesn't move what's on it, and a reader at
the very top sees new children come in.

## Props

- `content-padding` - Padding around the scrolled content, in points (optional, default: `0`). Like CSS `padding` it
  takes one to four values, as a string (`"16"`, `"8 16"`, `"8,16,24"`) or an array: all sides; vertical and
  horizontal; top, horizontal and bottom; or top, right, bottom and left. The first and last child sit this far from
  the ends, and the content scrolls through the padding. `contentPadding` is also accepted
- `shows-indicators` - Show the scroll indicator (optional, boolean, default: `true`) [iOS]. Android's lazy column has
  no scroll indicator. Bind it to turn it off: `:shows-indicators="false"`. `showsIndicators` is also accepted
- `scroll-y` <x-docs.version-badge since="4.10.2" /> <x-docs.version-badge package="mobile-ui" since="0.12.2" /> - A
  [`SharedValue`](../digging-deeper/native-motion#scrolling) that follows the scroll position, in points from the start
  of the content (optional)

`gap-*` classes space the children. `p-*` classes pad the stack's frame, like any element, while `content-padding`
pads the content inside the scroll.

## Element

```php
use Native\Mobile\UI\Elements\LazyStack;

LazyStack::make(...$rows)
    ->contentPadding(16, 12)
    ->showsIndicators(false);
```

- `make(Element ...$children)` - Create a stack with its children
- `contentPadding(float $top, ?float $right = null, ?float $bottom = null, ?float $left = null)` - Pad the scrolled
  content, CSS-style
- `showsIndicators(bool $value = true)` - Show the scroll indicator [iOS]
