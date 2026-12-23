---
title: Gesture Area
order: 225
---

## Overview

Captures drag and pinch gestures over its content and writes them to bound
[shared values](../digging-deeper/gestures), so the gesture can drive animation on the UI thread with no PHP
round-trip. Children render normally — gesture detection wraps the whole content frame.

@verbatim
```blade static
@php $drag = \Native\Mobile\Edge\SharedValue::make(); @endphp

<native:gesture-area :pan-y="$drag">
    <native:column :translate-y="$drag" class="p-6 bg-theme-surface rounded-2xl">
        <native:text>Drag me</native:text>
    </native:column>
</native:gesture-area>
```
@endverbatim

This example needs a real app to try out: the drag runs entirely on the UI thread against a live
`SharedValue` bound from your component, so there's no inline preview here — drop the snippet into a
screen in your app and drag the card.

## Props

Gesture area attributes are kebab-case only: `pan-x` works, `panX` is ignored.

- `pan-y` - A [`SharedValue`](../digging-deeper/gestures) that receives the vertical drag translation, in points. Bind
  it, then read it from animatable props (`translate-y`, `opacity`, `scale`, …) on the children.
- `pan-x` - The same for the horizontal drag translation. Bind one axis or both.
- `zoom` - A `SharedValue` that receives the pinch scale factor, where `1` is the content's own size. Read it from
  `scale` on the children.
- `zoom-min` / `zoom-max` - The smallest and largest the zoom scale can go (optional, float). The limit is applied
  as the fingers move, so the scale never runs past it and a pinch that changes direction responds straight away. It
  also applies when only `@zoomEnd` is set and nothing is bound.
- `bounded` <x-docs.version-badge since="4.7" /> <x-docs.version-badge package="mobile-ui" since="0.9" /> - Keep zoomed content on screen (optional, boolean). It also
  clips the content to the area. See [Zoomable images](#zoomable-images).
- `content-ratio` <x-docs.version-badge since="4.7" /> <x-docs.version-badge package="mobile-ui" since="0.9" /> - The content's width over height, for `bounded` (optional, float).
  The content is taken to be that shape fitted inside the area, which is where an image with `fit="contain"` draws.
  Leave it out when the content fills the area.
- `snap-x` / `snap-y` <x-docs.version-badge since="4.7" /> <x-docs.version-badge package="mobile-ui" since="0.9" /> - The points a bound pan settles on when the finger lifts
  (optional), as an array of numbers or a comma-separated string. Duplicates are dropped and the order doesn't matter.
  Fewer than two distinct points turns snapping off. On iOS, snapping needs a pan bound on that one axis only, with no
  `zoom` and no `bounded`; Android snaps any pan that isn't `bounded`. See [Swipe to reveal](#swipe-to-reveal).
- `trigger-x` / `trigger-y` - How far from rest a pull on a bound pan goes to fire `@trigger` (optional, float, in
  points). The sign is the direction: `trigger-x="64"` pulls right, `trigger-x="-64"` pulls left. `0` turns it off.
  On an axis with a trigger, `snap-x` / `snap-y` are ignored. See [Swipe to reply](#swipe-to-reply).
- `swipe-fingers` - How many fingers a `@swipe` needs (optional, integer, default `1`).

`pan-x`, `pan-y` and `zoom` must be bound to a `SharedValue`. Any other value, such as a plain number, is ignored as
if the attribute weren't there.

The older names `pinch`, `pinch-min` and `pinch-max` still work and do the same as `zoom`, `zoom-min` and `zoom-max`.

<aside>

Per-frame drag values stay on the native side and drive the bound props on the UI thread — nothing round-trips
through PHP during the gesture. PHP never receives those values, either: a bound `SharedValue`'s `value()` in PHP is
still the value it was made with, or the last one you set. See [Gestures & Animation](../digging-deeper/gestures) for
shared values and interpolation formulas, and [Native Motion](../digging-deeper/native-motion) for moving them from PHP.

</aside>

## Events

- `@dragEnd` <x-docs.version-badge since="4.5" /> <x-docs.version-badge package="mobile-ui" since="0.5" /> - Component method to call when the finger lifts after a drag.
  It gets the final translation on each axis as two floats, `x` then `y`. A bound axis reports its shared value,
  which with snap points is the point it settled on. An unbound axis reports how far the finger moved.
- `@zoomEnd` - Component method to call when a zoom finishes, with the final scale as a float. It runs after a pinch
  and after a [double-tap zoom](#double-tap-to-zoom). `@pinchEnd` is the older name and still works.
- `@doubleTap.zoom` - Not a handler: the value is the scale a double tap zooms to, such as `@doubleTap.zoom="2"`. See
  [Double tap to zoom](#double-tap-to-zoom).
- `@trigger` - Component method to call, with no arguments, when a pull is let go past its `trigger-x` /
  `trigger-y` point.
- `@swipe` - Component method to call on a quick swipe, with its direction as a string: `left`, `right`, `up` or
  `down`.

## Springing back

<x-docs.version-badge since="4.10.2" /> <x-docs.version-badge package="mobile-ui" since="0.12.2" />

Without snap points, content stays where the finger leaves it. Start a motion in the `@dragEnd` handler to send it
somewhere. It carries on at the speed the finger had:

@verbatim
```blade static
<native:gesture-area :pan-x="$x" :pan-y="$y" @dragEnd="released" class="w-full h-full">
    <native:column :translate-x="$x" :translate-y="$y" class="m-6 p-6 bg-theme-surface rounded-2xl">
        <native:text>Let go of me</native:text>
    </native:column>
</native:gesture-area>
```
@endverbatim

```php
public function released(float $x, float $y): void
{
    $this->x->spring(to: 0);
    $this->y->spring(to: 0);
}
```

The motion also takes over from a snap or glide that is still settling. A finger that drags the content again takes it
back. [Native Motion](../digging-deeper/native-motion#moving-a-value) covers the other motions, and how to run PHP when
one ends.

The gesture area takes touches over its whole size, even where its content has been dragged away. Make it as large as
the space the content can move in, so it can always be picked up again.

## Scrolling and swipe back

<x-docs.version-badge package="mobile-ui" changed="0.9" />

A gesture area shares its touches with the scroll view around it and with the system's back gesture:

- A pan bound on one axis only takes drags along that axis, so a list of rows that each pan sideways still scrolls
  up and down. On iOS, before mobile-ui 0.9, a one-axis pan took every touch from the moment the finger went down. It
  still does on iOS when the area also binds a `zoom`.
- On iOS 26, which lets you swipe back from anywhere on a screen, a sideways drag that starts on a `pan-x` area or a
  `@swipe` area moves the area and leaves the screen where it is. A swipe in from the left edge of the screen still
  goes back.
- A swipe across a pressable inside the area, or one around it, doesn't press it. On Android, before mobile-ui 0.9,
  it pressed it as well.

## Zoomable images

<x-docs.version-badge since="4.7" /> <x-docs.version-badge package="mobile-ui" since="0.9" />

With `bounded`, the gesture area keeps zoomed content inside its own edges, the way a photo viewer does:

- Zoomed in, the content pans until its edges meet the area's edges, and no further.
- On an axis where the zoomed content still fits, such as the height of a wide photo, it stays centered. At its own
  size it fits both ways, so it doesn't move at all.
- A drag that reaches an edge carries on into a pager or scroll view around the area, so the next picture can slide in.
  With nothing around to take it, the drag moves with resistance.
- When the finger lifts, the content glides on at the finger's speed and bounces back off the edges.
- At its own size the content has nowhere to go, so one-finger drags are left to whatever is around the area. Keep the
  pans bound all the time anyway.
- A pinch zooms around the point between the fingers, and two fingers pan as they pinch.

Bind both pan axes and the zoom, bind the content's transforms to the same values, and pass the image's shape as
`content-ratio`:

@verbatim
```blade static
<native:gesture-area
    :zoom="$zoom" zoom-min="1" zoom-max="4"
    :pan-x="$panX" :pan-y="$panY"
    bounded :content-ratio="$width / $height"
    class="w-full flex-1">
    <native:image
        :src="$url"
        fit="contain"
        :scale="$zoom"
        :translate-x="$panX"
        :translate-y="$panY"
        class="w-full h-full"
    />
</native:gesture-area>
```
@endverbatim

The shared values live on the component. Making fresh ones puts the image back at its own size, in the middle:

```php
use Native\Mobile\Edge\SharedValue;

public ?SharedValue $zoom = null;
public ?SharedValue $panX = null;
public ?SharedValue $panY = null;

public function showImage(): void
{
    $this->zoom = SharedValue::make(1.0);
    $this->panX = SharedValue::make();
    $this->panY = SharedValue::make();
}
```

<aside>

Without `content-ratio` the bounds are the area itself. That's right for content that fills the area, but an image
drawn smaller than the area (with bars above and below, or at the sides) could then be pulled partly off screen.
Pass its width over height so the bounds match the picture.

</aside>

## Double tap to zoom

`@doubleTap.zoom="2"` zooms content at its own size to that scale on a double tap, bringing the tapped point to the
middle of the area as far as `bounded` allows. A double tap on zoomed content takes it back to its own size. The phone
does this on its own, without calling PHP. Both directions animate, and `@zoomEnd` runs with the new scale once the
zoom settles, so one handler hears every zoom.

The value must be greater than `1`; anything else turns double-tap zoom off. The zoom is aimed by moving the bound
pans, so bind `zoom`, `pan-x` and `pan-y` together:

@verbatim
```blade static
<native:gesture-area
    :zoom="$zoom" zoom-min="1" zoom-max="4" @doubleTap.zoom="2" @zoomEnd="zoomed"
    :pan-x="$panX" :pan-y="$panY"
    bounded :content-ratio="$width / $height"
    class="w-full flex-1">
    <native:image :src="$url" fit="contain" :scale="$zoom" :translate-x="$panX" :translate-y="$panY" class="w-full h-full" />
</native:gesture-area>
```
@endverbatim

## Swipe to reveal

<x-docs.version-badge since="4.7" /> <x-docs.version-badge package="mobile-ui" since="0.9" />

With `snap-x` (or `snap-y`), a bound pan settles on set points, the way a row in a mail app slides aside to show its
actions:

- Between the lowest and highest point, the content follows the finger. Past them it moves a third as far as the
  finger does.
- When the finger lifts, the content springs to the nearest point. A flick counts by where it was heading, so a quick
  flick opens a row the finger only moved part of the way.
- `@dragEnd` gets the point it settled on.

Here a card slides left to show a Reply button beside it. The button is there the whole time, shrunk to nothing, and
grows in as the card moves:

@verbatim
```blade static
@php $shown = $offset->interpolate([-48, 0], [1, 0]); @endphp

<native:gesture-area :pan-x="$offset" :snap-x="[-48, 0]" @dragEnd="settled" class="w-full">
    <native:row :translate-x="$offset" class="w-full gap-2 items-center">
        <native:column class="flex-shrink px-4 py-3 rounded-2xl bg-theme-surface">
            <native:text>Swipe me left</native:text>
        </native:column>

        @if ($open)
            <native:pressable @press="reply" :scale="$shown" :opacity="$shown" a11y-label="Reply">
                <native:icon ios="arrowshape.turn.up.left" android="reply" :size="20" class="text-theme-primary" />
            </native:pressable>
        @else
            <native:stack :scale="$shown" :opacity="$shown">
                <native:icon ios="arrowshape.turn.up.left" android="reply" :size="20" class="text-theme-primary" />
            </native:stack>
        @endif
    </native:row>
</native:gesture-area>
```
@endverbatim

The shared value lives on the component, so the card stays where it settled when the screen renders again. A fresh
one each render would put it back at rest every time.

PHP doesn't hear about the drag frame by frame, so `settled()` records where the card came to rest with `setValue()`.
Setting a snapping pan's value from PHP springs the content there, so closing the card is one more `setValue()`:

```php
use Native\Mobile\Edge\SharedValue;

public ?SharedValue $offset = null;

public bool $open = false;

public function mount(): void
{
    $this->offset = SharedValue::make();
}

public function settled(float $x, float $y): void
{
    $this->offset->setValue($x);
    $this->open = $x < 0;
}

public function reply(): void
{
    $this->offset->setValue(0);
    $this->open = false;

    // ...
}
```

<aside>

A button shrunk or faded to nothing still takes taps where it sits. That's why the example only makes Reply pressable
once the card has settled open. Otherwise a tap beside a closed card would reply.

</aside>

## Swipe to reply

With `trigger-x` (or `trigger-y`), a bound pan becomes a pull that acts when it's let go far enough, the way a
message slides aside to reply:

- The pull only starts when the finger moves the trigger's way, so a drag the other way is left to whatever else wants
  it, such as the swipe back.
- The content follows the finger up to the trigger point, then moves with growing resistance.
- A light haptic plays each time the pull goes out past the point.
- When the finger lifts, the content springs back to rest. If it was past the point, `@trigger` runs.

Drive whatever comes in behind from the same shared value, so it follows the finger and is in place at the point:

@verbatim
```blade static
<native:gesture-area :pan-x="$offset" trigger-x="64" @trigger="reply({{ $message->id }})" class="w-full">
    <native:stack class="w-full">
        <native:icon ios="arrowshape.turn.up.left" android="reply" :size="20" class="m-4 text-theme-primary"
            :opacity="$offset->interpolate([0, 64], [0, 1])" />
        <native:row :translate-x="$offset" class="w-full px-4 py-3 rounded-2xl bg-theme-surface">
            <native:text>{{ $message->body }}</native:text>
        </native:row>
    </native:stack>
</native:gesture-area>
```
@endverbatim

As with snap points, keep `$offset` on the component so it survives renders. A trigger needs a pan bound on its axis
alone, and takes the place of snap points on that axis.

## Element

```php
use Native\Mobile\Edge\Elements\GestureArea;

GestureArea::make()
    ->onSwipe('swiped')
    ->addChild($card);
```

- `make()` - Create an empty gesture area; add content with `addChild()`. Inherits the standard layout / style API
  from the base `Element` class
- `snapX(array $points)` / `snapY(array $points)` - Snap points for a bound pan. Fewer than two distinct points turns
  snapping off
- `triggerX(float $distance)` / `triggerY(float $distance)` - Trigger distance for a bound pan, its sign the
  direction. `0` turns it off
- `doubleTapZoom(float $scale)` - The scale a double tap zooms to. `1` or less turns it off
- `bounded(bool $bounded = true)` - Keep zoomed content inside the area
- `contentRatio(float $ratio)` - The content's width over height, for `bounded`. `0` or less means the content fills
  the area
- `onDragEnd(string $method)` - Drag-end handler, called with `x` and `y` floats
- `onZoomEnd(string $method)` - Zoom-end handler, called with the final scale. `onPinchEnd()` is the older name
- `onTrigger(string $method)` - Trigger handler, called with no arguments
- `onSwipe(string $method)` - Swipe handler, called with the direction string

`pan-x`, `pan-y`, `zoom`, `zoom-min` / `zoom-max` and `swipe-fingers` have no fluent method, so the snap, trigger and
double-tap settings only take effect on a gesture area written in Blade, where the pans and zoom can be bound.
