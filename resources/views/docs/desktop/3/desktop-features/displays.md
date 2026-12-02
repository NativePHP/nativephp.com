---
title: Displays
order: 800
---

The `Display` facade tells you which displays the user has, where the cursor is, and where a window can go.

```php
use SuperNative\Desktop\Facades\Display;
use SuperNative\Desktop\Facades\Window;

$area = Display::active()->workArea;

Window::open('settings')->position($area->x + 40, $area->y + 40);
```

## Using it

### Finding a display

```php
Display::all();            // every display in use
Display::primary();        // the primary display
Display::active();         // the display under the cursor
Display::cursorPosition(); // a Point, such as x 1217 and y 1061
Display::center();         // a Point in the middle of the active display
```

`all()` returns a plain array. When the cursor sits in a gap between two displays, `active()` returns the nearest one. With no display at all, `all()` returns an empty array, and `primary()`, `active()` and `center()` return `null`.

### A display

Each display is a `SuperNative\Desktop\Display\Display` with read-only properties:

```php
$display = Display::primary();

$display->id;                // 5
$display->label;             // 'Thunderbolt Display'
$display->bounds;            // a Rect: x 0, y 0, width 2560, height 1440
$display->workArea;          // a Rect: x 0, y 25, width 2560, height 1415
$display->scaleFactor;       // 1.0
$display->rotation;          // 0
$display->internal;          // false
$display->colorDepth;        // 24
$display->depthPerComponent; // 8
$display->displayFrequency;  // 60.0
$display->monochrome;        // false
$display->primary;           // true
```

`bounds` is the whole display, and `workArea` leaves out the menu bar and the Dock, so it is where a window can go. Both are `Display\Rect` objects with an `x`, a `y`, a `width` and a `height`. A `Display\Point` has an `x` and a `y`.

Every number is in points, from the top left corner of the primary display, with `y` growing downwards. A display to the left of or above the primary one has negative numbers. Windows measure their position the same way, so a display's numbers go to a window unchanged. `id` stays the same while the display stays connected.

### Typing a display

The facade and the object share the name `Display`. To type a display where the facade is imported, import the object under another name:

```php
use SuperNative\Desktop\Display\Display as DisplayInfo;
use SuperNative\Desktop\Facades\Display;

$wide = array_filter(Display::all(), fn (DisplayInfo $display) => $display->bounds->width >= 2560);
```

### From a job, a task or a child process

Each call is answered by the system directly, so `Display` works the same from a job, an async task and a child process.

## Recipe: a window in the corner of the active display

A small timer window opens in the top right corner of the display the user is looking at:

```php
use SuperNative\Desktop\Facades\Display;
use SuperNative\Desktop\Facades\Window;

$area = Display::active()->workArea;

Window::open('timer')
    ->width(240)
    ->height(120)
    ->position($area->x + $area->width - 260, $area->y + 20);
```

See [Opening Windows](../windows/opening-windows) for the window's other settings.

## Testing

`Display` has no fake. `Display::shouldReceive()` works, as on any Laravel facade, and the objects are plain classes you may build yourself:

```php
use SuperNative\Desktop\Display\Display as DisplayInfo;
use SuperNative\Desktop\Display\Rect;

Display::shouldReceive('active')->andReturn(new DisplayInfo(
    id: 1,
    label: 'Built-in Retina Display',
    bounds: new Rect(0, 0, 1512, 982),
    workArea: new Rect(0, 33, 1512, 949),
    scaleFactor: 2.0,
    rotation: 0,
    internal: true,
    colorDepth: 24,
    depthPerComponent: 8,
    displayFrequency: 120.0,
    monochrome: false,
    primary: true,
));
```
