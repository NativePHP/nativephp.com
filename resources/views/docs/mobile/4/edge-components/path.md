---
title: Path
order: 314
---

## Overview

<x-docs.version-badge since="4.10.2" /> <x-docs.version-badge package="mobile-ui" since="0.12.2" />

Draws a line or a shape from SVG path data. Use it for icons, routes, charts and anything else that should draw itself,
march along or turn into something else.

@verbatim
```blade
<native:path d="M4 12l5 5L20 6" view-box="0 0 24 24" stroke="emerald-500" stroke-width="3" class="w-[48]" />
```
@endverbatim

You can copy the `d` and the `viewBox` straight out of an SVG file. Every SVG path command works.

## Props

- `d` - SVG path data (required). Takes a [morph](#one-shape-into-another) as well
- `view-box` - The part of the drawing to show, as `left top width height`. Without one, the drawing starts at `0 0` and
  is as big as what's in it
- `stroke` - Color of the line
- `fill` - Color inside it
- `stroke-width` - In points (default: `2`)
- `trim-start`, `trim-end` - Draw only this part of the line, from `0` to `1`. The fill isn't trimmed
- `dash` - Lengths of the strokes and the gaps between them, in points, such as `8 4`
- `dash-offset` - How far into the dashes the line starts, in points
- `cap` - Ends of the line: `round` (default), `butt` or `square`
- `join` - Corners: `round` (default), `miter` or `bevel`
- `stretch` - Fill the element's own size, whatever that does to the proportions

Colors are the same as elsewhere, such as `red-500`, `black/50` and `#1E293B`. With neither a `stroke` nor a `fill`, the
line has the color of text.

All [shared layout and style attributes](layout) apply. Without a size, the element takes the size of its box in points.
Give it a width or a height and the other side follows. The drawing grows with the element, but the line stays as thick
as you made it.

## Following a value

`stroke`, `fill`, `stroke-width`, `trim-start`, `trim-end` and `dash-offset` can each follow a
[shared value](../digging-deeper/native-motion#following-a-value).

### A line that draws itself

@verbatim
```blade
<native:path :d="$route" :trim-end="$progress" stroke="orange-500" stroke-width="4" class="w-full" />
```
@endverbatim

```php
public function mount(): void
{
    $this->progress = SharedValue::make();
    $this->progress->timing(to: 1, ms: 1500);
}
```

### Dashes on the move

`SharedValue::clock()` counts the seconds, so this runs for as long as it's on screen:

@verbatim
```blade
<native:path
    :d="$border"
    dash="12 8"
    :dash-offset="SharedValue::clock()->multiply(-40)"
    stroke="slate-400" />
```
@endverbatim

### One shape into another

`interpolatePaths()` turns a value into a path. This menu icon becomes a cross as `$open` goes from `0` to `1`:

@verbatim
```blade
<native:path
    :d="$open->interpolatePaths([0, 1], ['M4 7H20M4 17H20', 'M6 6L18 18M6 18L18 6'])"
    view-box="0 0 24 24"
    stroke="black"
    class="w-[32]" />
```
@endverbatim

The shapes don't need the same number of points. They do need the same number of parts (an `M` starts each one), and
they're either all closed with a `Z` or all open. Otherwise you get an exception that says which it is.

### Moving something along it

See [`along()`](../digging-deeper/native-motion#along-a-path).

## Element

```php
use Native\Mobile\Edge\Elements\Path;

Path::make('M4 12l5 5L20 6')
    ->viewBox('0 0 24 24')
    ->stroke('emerald-500')
    ->strokeWidth(3)
    ->trim(0, $this->progress);
```

- `make($d)`, `d($d)` - SVG path data, or what `interpolatePaths()` gives you
- `viewBox($box)`, `stroke($color)`, `fillColor($color)`, `strokeWidth($width)` - As the attributes above
- `trim($start, $end)` - Both ends at once
- `dash([8, 4], $offset)` - The lengths, and how far in to start
- `stretch()` - Fill the element's own size
