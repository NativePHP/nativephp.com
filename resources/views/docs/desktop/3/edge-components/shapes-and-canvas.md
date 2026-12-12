---
title: Shapes and Canvas
order: 120
---

A rect, a circle and a line are simple shapes, and a canvas is an area in which you place them by coordinates. Together they draw small graphics such as a chart, a gauge or a status dot:

@verbatim
```blade
<native:canvas class="w-64 h-32">
    @foreach ($days as $index => $day)
        <native:rect
            :left="$index * 36"
            :top="120 - $day->height"
            :height="$day->height"
            class="w-6 rounded-sm bg-indigo-500"
        />
    @endforeach

    <native:line from="0,120" to="256,120" class="border border-zinc-300" />
</native:canvas>
```
@endverbatim

## Rects and circles

A rect is a box that its classes paint: a size from `w-*` and `h-*`, or the `:width` and `:height` attributes, a fill from `bg-*`, and `rounded-*`, `border-*` and `opacity-*`. A circle is a rect with round corners, so give it the same width and height:

@verbatim
```blade
<native:row class="items-center gap-2">
    <native:circle class="w-2.5 h-2.5 {{ $online ? 'bg-green-500' : 'bg-zinc-400' }}" />
    <native:text class="text-sm">{{ $online ? 'Online' : 'Offline' }}</native:text>
</native:row>
```
@endverbatim

Outside a canvas, a rect or a circle takes its place in the layout as any other element does. The `dark:` prefix works on its colors.

## Canvas

<x-docs.element-shot name="canvas" alt="A bar chart of builds per day and three status dots, drawn with shapes on a canvas" />

A canvas is an area with its own coordinates, in points from its top left corner. Give it a size with classes, and place each shape in it:

| Shape | Its place |
|---|---|
| `rect`, `circle` | `left` and `top`, the position of its top left corner |
| `line` | `from` and `to`, each a point written as `"x,y"` |

@verbatim
```blade
<native:canvas class="w-24 h-24">
    <native:circle :left="12" :top="12" class="w-[72] h-[72] border-4 border-zinc-200" />
    <native:circle :left="42" :top="42" class="w-3 h-3 bg-rose-500" />
    <native:line
        from="48,48"
        to="{{ 48 + $handX }},{{ 48 + $handY }}"
        class="border-2 border-rose-500"
    />
</native:canvas>
```
@endverbatim

Any other child of a canvas sits in its top left corner. A canvas takes the transforms and the animation a column takes, see [Moving and Animating](../layout/moving-and-animating).

## Lines

A line is drawn in the color of its `border-*` class, or of its `bg-*` class when it has no border color, and in the system's text color without either. Its width is the width of its border, 1 point by default. A line keeps the same color in the dark appearance, so pick one that reads in both.

`left` and `top` mean nothing outside a canvas.
