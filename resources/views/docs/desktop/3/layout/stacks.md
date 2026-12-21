---
title: Stacks
order: 20
---

A component's view is built from containers that place their children: a column, a row, a stack and a [scroll view](scroll-views). You size and space them with [Tailwind classes](tailwind):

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

## Column

<x-docs.element-shot name="layout" alt="A release card built from rows, columns, dividers and a badge, as macOS draws it" />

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

A [split view](split-views-and-sidebars) places its panes side by side too, and lets the user drag the line between them.

## Stack

A stack lays its children on top of each other, the first at the back. Without a class, each layer is centered in the stack. `items-start` puts the layers in the top left corner and `items-end` in the bottom right.

A stack offers each layer the stack's size, so a row or a column in it is as wide as the stack, while a text keeps to the size it needs. If you would like a stack in a column to be only as wide as what it holds, you may give it `self-start`.

To place one layer in a corner, give that layer the stack's full size and align its content inside it:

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

A stack is also what a [popover](../edge-components/sheets-and-popovers#popovers) points at.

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

To draw a line between every child of a column, use [`divide-y`](tailwind#lines-between-children) on the column.

## Building a layout in PHP

A component's `render()` may return elements built in PHP in place of a view. See [Building elements in PHP](../components/templates#building-elements-in-php).
