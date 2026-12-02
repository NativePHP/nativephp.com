---
title: Layout
order: 20
---

## Introduction

A screen is built from containers that place their children: a column, a row, a stack and a scroll view. You size and space them with [layout classes](layout-classes):

@verbatim
```blade
<native:column class="w-full h-full p-6 gap-4">
    <native:row class="w-full items-center justify-between">
        <native:text class="text-xl font-semibold">Projects</native:text>
        <native:button @press="create">New project</native:button>
    </native:row>

    <native:scroll-view class="flex-1 gap-2">
        @foreach ($projects as $project)
            <native:text>{{ $project->name }}</native:text>
        @endforeach
    </native:scroll-view>
</native:column>
```
@endverbatim

You may leave the `native:` prefix out in a view of a screen, so `<column>` is the same tag as `<native:column>`.

## Column

A column places its children from top to bottom. `gap-*` spaces them, `items-*` aligns them left, center or right, and `justify-*` places them along the column when it has room to spare, such as with `h-full` or `flex-1`:

@verbatim
```blade
<native:column class="h-full items-center justify-center gap-3">
    <native:icon name="mail" :size="48" class="text-zinc-400" />
    <native:text class="text-zinc-500">No messages</native:text>
</native:column>
```
@endverbatim

## Row

A row places its children from left to right, and `items-*` aligns them top, center or bottom:

@verbatim
```blade
<native:row class="w-full items-center gap-3">
    <native:icon name="person" />
    <native:text class="flex-1">{{ $user->name }}</native:text>
    <native:text class="text-sm text-zinc-500">{{ $user->role }}</native:text>
</native:row>
```
@endverbatim

The `flex-1` on the name takes the room that is left, which pushes the role to the right edge.

## Stack

A stack lays its children on top of each other, the first at the back. Without a class, each layer is centered in the stack. `items-start` puts the layers in the top left corner and `items-end` in the bottom right.

To place one layer in a corner of its own, give that layer the stack's full size and align its content inside it:

@verbatim
```blade
<native:stack class="w-16 h-16">
    <native:image src="img/avatar.png" class="w-16 h-16 rounded-full" />

    <native:column class="w-full h-full items-end justify-end">
        <native:badge :count="$unread" />
    </native:column>
</native:stack>
```
@endverbatim

A stack is also what a [popover](sheets-and-popovers#popovers) points at.

## Scroll view

A scroll view is a column that scrolls when its content is taller than the scroll view. It takes the room it is given, so give it `flex-1` in a column, or a height:

@verbatim
```blade
<native:scroll-view class="flex-1 p-4 gap-2">
    ...
</native:scroll-view>
```
@endverbatim

With `horizontal` it is a row that scrolls sideways. `:shows-indicators="false"` hides its scroll bars.

A scroll view draws every child, so it suits a page of content. For a long list, or one that changes often, use a [list](lists) or a lazy stack, which draw the rows near the view alone.

## Spacer

A spacer takes all the room that is left in its row or column, and pushes what comes after it to the end:

@verbatim
```blade
<native:row class="w-full items-center">
    <native:text class="font-semibold">Settings</native:text>
    <native:spacer />
    <native:button variant="ghost" icon="close" a11y-label="Close" @press="close" />
</native:row>
```
@endverbatim

With a size, such as `<native:spacer class="h-6" />`, it is a gap of that size.

## Divider

A divider is a thin line in the system's separator color. It runs across a column, and from top to bottom in a row. Margin classes give it room, and the line keeps the system's color:

@verbatim
```blade
<native:column class="w-full">
    <native:text>Account</native:text>
    <native:divider class="my-3" />
    <native:text>Billing</native:text>
</native:column>
```
@endverbatim

## Moving and animating

A column, a row, a stack, a scroll view, a pressable and a canvas take transforms: `:scale`, `:rotate` (in degrees), `:translate-x` and `:translate-y` (in points). With `animate-duration`, in milliseconds, a change of a transform or of the opacity animates:

@verbatim
```blade
<native:column
    class="p-4 rounded-xl bg-white"
    :translate-y="$expanded ? 0 : 12"
    animate-duration="250"
    animate-easing="ease-out"
>
    ...
</native:column>
```
@endverbatim

`animate-easing` is `linear`, `ease-in`, `ease-out`, `ease-in-out` (the default) or `spring`, and `animate-delay` waits that many milliseconds first. With `animate-loop`, the element moves back and forth between its normal state and its transforms for as long as it is shown:

@verbatim
```blade
<native:column class="w-3 h-3 rounded-full bg-green-500" :scale="1.4" animate-loop animate-duration="800" />
```
@endverbatim

## Building a layout in PHP

A screen's `render()` may return elements built in PHP in place of a view. Each attribute is a method of the element's class, and each event a method that starts with `on`:

```php
use SuperNative\Core\Edge\Element;
use SuperNative\Core\Edge\Elements\Column;
use SuperNative\Core\Edge\Elements\Text;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Core\UI\Elements\Button;

class Counter extends NativeComponent
{
    public int $count = 0;

    public function increment(): void
    {
        $this->count++;
    }

    public function render(): Element
    {
        return Column::make(
            Text::make("Clicked {$this->count} times"),
            Button::make('Add one')->onPress('increment'),
        )->class('p-6 gap-4');
    }
}
```

The containers and the text are in `SuperNative\Core\Edge\Elements`, and the controls in `SuperNative\Core\UI\Elements`. See [Templates](../screens/templates) for the other ways a screen renders.
