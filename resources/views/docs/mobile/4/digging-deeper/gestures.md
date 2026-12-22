---
title: Gestures & Animation
order: 70
---

## Overview

Smooth, finger-tracking animation can't wait on a PHP round-trip — at 120fps there's no time to ask the server
where a view should be. SuperNative solves this with **shared values**: a numeric value that lives on the native
side and is mutated on the UI thread by gestures and animations. PHP holds only an opaque handle; the per-frame
numbers never cross the boundary.

If you've used Reanimated in React Native, this is the same idea.

## Shared values

Create one in PHP with `SharedValue::make($initial)`, bind it to a gesture, and read it from any animatable prop:

@verbatim
```blade static
@php $drag = \Native\Mobile\Edge\SharedValue::make(); @endphp

<native:gesture-area :pan-y="$drag">
    <native:column
        :translate-y="$drag"
        :opacity="$drag->interpolate([0, 200], [1, 0])"
        :scale="$drag->interpolate([0, 200], [1, 0.7])"
        class="p-6 bg-theme-surface rounded-2xl">
        <native:text>Pull me down</native:text>
    </native:column>
</native:gesture-area>
```
@endverbatim

As the user drags, `$drag` updates on the UI thread and the bound props follow instantly — the card moves, fades,
and shrinks together, with no PHP involved during the gesture.

To have a drag settle on set points when the finger lifts, like a row that slides aside to show its actions, give the
gesture area [snap points](../edge-components/gesture-area#swipe-to-reveal).

<aside>

PHP can also set a shared value moving, with springs, timings and sequences that play on the UI thread, and you can
write your own functions for elements to follow. [Native Motion](native-motion) covers all of it.

</aside>

### Formulas

Rather than bind the raw value everywhere, derive from it with a chainable formula. Each method returns a new
derived value, so one gesture can drive many props differently:

- `->interpolate([$inMin, $inMax], [$outMin, $outMax])` — linearly remap a range (clamps at the ends).
- `->clamp($min, $max)` — constrain to a range.
- `->multiply($factor)` — scale.
- `->add($offset)` — shift.

[Native Motion](native-motion#formulas) adds more, including ranges with several stops, colors, and functions of your
own.

```php
$drag->interpolate([0, 200], [1, 0]);  // 0→1, 200→0, fully faded past 200
```

Formulas are chainable — each call returns a new derived value, so you can stack them:

```php
$drag->clamp(0, 200)->multiply(0.5)->add(20);
```

Animatable props that accept a shared value: `translate-x`, `translate-y`, `scale`, `rotate`, and `opacity`. From 4.10.2
sizes, corners, colors and more [do too](native-motion#following-a-value).

Everything above runs natively on the UI thread — as the finger moves, the bound props update at the display's
refresh rate with no PHP involved.

### Reading and setting the value in PHP

Gestures move a shared value on the native side and never write it back to PHP. `->value()` returns what PHP
knows: the value the shared value was made with, or the last one you passed to `->setValue()`, with any formula
applied. It doesn't follow a drag.

To keep where a drag ended, take the position the gesture area's [`@dragEnd`](../edge-components/gesture-area#events)
handler receives and store it with `->setValue()`. On a pan with snap points, setting the value from PHP springs the
content to it, which is how you close a swiped row. Keep the shared value in a component property so the same one is used on every render; see
[Swipe to reveal](../edge-components/gesture-area#swipe-to-reveal) for a worked example.

```php
public function settled(float $x, float $y): void
{
    $this->offset->setValue($x);
}
```

## Property animations

Any element animates when a value you bind to it changes between renders — no shared value, no gesture. Wrap the
change in `animate-duration` (milliseconds) and the element eases from its old value to the new one on the next
render. The animatable props are `translate-x`, `translate-y`, `scale`, `rotate`, and `opacity`:

@verbatim
```blade static
{{-- A panel slides up from below when $shown flips to true --}}
<native:column
    :translate-y="$shown ? 0 : 120"
    :animate-duration="450"
    animate-easing="ease-out"
    class="bg-theme-surface rounded-2xl p-4">
    <native:text>Surprise!</native:text>
</native:column>
```
@endverbatim

Toggle `$shown` in a method and the panel eases into place — there's no animation code to write beyond the props.

### Duration & easing

- `animate-duration` — length in milliseconds (e.g. `250`). Without it, a change snaps instantly.
- `animate-easing` — the curve: `linear`, `ease-in`, `ease-out`, or `ease-in-out`.
- `animate-delay` — milliseconds to wait before the animation starts. On a looping animation it offsets the start
  once, so several looping elements with different delays run out of phase.

The transform values are in fixed units: `translate-x` and `translate-y` in points from the element's laid-out
position, `scale` as a factor (`1` is natural size), and `rotate` in degrees.

Combine transforms freely under one duration — a card can slide, fade, and scale at once by animating
`translate-y`, `opacity`, and `scale` together.

### Looping

Set `animate-loop` to repeat an animation continuously — a pulsing dot, a breathing highlight:

@verbatim
```blade static
<native:column :scale="$pulsing ? 1.15 : 1.0" :animate-duration="600" :animate-loop="true">
    <native:icon name="heart.fill" />
</native:column>
```
@endverbatim

### Layout changes

Add `animate-layout` to a container to animate its children between renders: children that are in both renders
slide to their new place and size, new ones fade in, and removed ones fade out. Give children in a loop a
`native:key` so each one is matched to itself:

@verbatim
```blade static
<native:column animate-layout class="gap-2">
    @foreach ($tasks as $task)
        <native:row native:key="task-{{ $task->id }}" class="p-3 bg-theme-surface rounded-xl">
            <native:text>{{ $task->title }}</native:text>
        </native:row>
    @endforeach
</native:column>
```
@endverbatim

A bare `animate-layout` turns it on; `:animate-layout="false"` leaves it off. The fluent form is
`->animateLayout()`.

Children move on a spring. To set the timing yourself <x-docs.version-badge since="4.10.2" />, add any of these to the
container:

- `layout-duration` - In milliseconds (default: `300`)
- `layout-easing` - Any [easing](native-motion#timing), such as `ease-out-back`
- `layout-delay` - How long to wait first, in milliseconds

### Enter and exit

<x-docs.version-badge since="4.10.2" />

`enter` animates an element when it's added, including when its screen opens. `exit` animates it when it's removed from
its container:

@verbatim
```blade static
<native:column stagger="60" class="gap-2">
    @foreach ($tasks as $task)
        <native:row
            native:key="task-{{ $task->id }}"
            enter="fade-up"
            exit="slide-left"
            class="p-3 bg-theme-surface rounded-xl">
            <native:text>{{ $task->title }}</native:text>
        </native:row>
    @endforeach
</native:column>
```
@endverbatim

Both take one of these effects:

- `fade` - Fades in place
- `fade-up`, `fade-down`, `fade-left`, `fade-right` - Moves a little that way as it fades
- `slide-up`, `slide-down`, `slide-left`, `slide-right` - Moves that way by the element's own size, without fading
- `zoom`, `drop` - Grows into place, or shrinks into place, as it fades in
- `bounce` - Like `zoom`, with a bounce
- `bounce-up`, `bounce-down`, `bounce-left`, `bounce-right` - Slides in and bounces to a stop
- `flip-x`, `flip-y` - Turns over like a card
- `stretch-x`, `stretch-y` - Unfolds from its middle
- `rotate-left`, `rotate-right` - Swings in as it fades
- `roll-left`, `roll-right` - Rolls in from the side
- `pinwheel` - Spins as it grows
- `light-speed-left`, `light-speed-right` - Races in, leaning, and brakes

Set the timing with these. Times are in milliseconds:

- `enter-duration` - How long it takes to come in (default: `300`, and longer for the ones that bounce, turn or roll)
- `enter-easing`, `exit-easing` - Any [easing](native-motion#timing), such as `ease-out-back`
- `enter-delay` - How long it waits first
- `exit-duration` - How long it takes to go out (default: `200`)
- `stagger` - Goes on the container. Each child added at the same time comes in this much later than the one before
- `skip-enter` - Goes on the container. What's in it when the screen opens is just there. What comes later still enters

#### Your own effects

Pass an array to say how the element looks before it comes in, or once it's gone:

@verbatim
```blade static
<native:column
    :enter="['opacity' => 0, 'translate-y' => '50%', 'rotate' => -8]"
    :exit="['opacity' => 0, 'scale' => 0.9]">
```
@endverbatim

Or describe looks along the way, by the percentage of the time:

@verbatim
```blade static
<native:column :enter="[0 => ['scale' => 0], 60 => ['scale' => 1.15], 80 => ['scale' => 0.95]]">
```
@endverbatim

A look can have `opacity`, `translate-x`, `translate-y`, `scale`, `scale-x`, `scale-y`, `rotate`, `rotate-x`, `rotate-y`,
`skew-x` and `skew-y`. Moves are in points, or in percent of the element's own size when written like `'50%'`.

#### When it has come in

`@@entered` runs a method once the element is in place:

@verbatim
```blade static
<native:text native:key="count-{{ $count }}" enter="zoom" @entered="countDown">{{ $count }}</native:text>
```
@endverbatim

#### Good to know

Give elements in a loop a `native:key`, so the right one is animated. The elements that stay jump to their new places,
unless the container has `animate-layout` as well.

`exit` plays while the container stays on screen. When the container itself is removed, or the whole screen is, its
children go with it.

With Reduce Motion on, iOS only fades elements in and out. With animations removed, Android shows and hides them
straight away.

## Press feedback

Press feedback is a special case: it reacts the instant a finger touches down — **before any PHP round-trip** — so
a tap feels immediate. Set any of these on a pressable element and the effect holds while pressed, then springs
back on release:

- `press-scale` — scale while pressed (e.g. `0.9` to shrink slightly)
- `press-opacity` — dim while pressed (e.g. `0.55`)
- `press-translate-y` — nudge down while pressed (e.g. `3`)

@verbatim
```blade static
<native:pressable :press-scale="0.92" :press-opacity="0.85" :press-translate-y="3" @press="open">
    <native:text>Press me</native:text>
</native:pressable>
```
@endverbatim

Unlike `animate-*` (which runs when a re-render changes a value), press feedback needs no state and no handler —
the native side plays it locally on touch.

<aside>

Three tools, three jobs: **`animate-*` props** for state-driven motion (a value changed — ease to it), **press
feedback** for instant touch response, and **shared values** for finger-tracking or refresh-rate animation, which
[Native Motion](native-motion) covers in full. For
motion *between screens*, see [Navigation](../the-basics/routing#custom-transitions), and
[Morphing elements between screens](../the-basics/routing#morphing-elements-between-screens) to carry an element from
one screen to the next.

</aside>
