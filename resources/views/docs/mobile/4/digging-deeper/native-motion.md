---
title: Native Motion
order: 75
---

## Overview

<x-docs.version-badge since="4.11" /> <x-docs.version-badge package="mobile-ui" since="0.13" />

Native Motion animates your screens from PHP. You say what should move and how, once. The phone plays it on the UI
thread, so it stays smooth while PHP is busy.

It's built on [shared values](gestures#shared-values): numbers that live on the native side, which elements follow.
This card follows your finger, holds back the further you pull it, fades as it goes, and springs home when you let go:

```php
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Edge\SharedValue;

class Card extends NativeComponent
{
    public SharedValue $x;

    public SharedValue $y;

    public function mount(): void
    {
        $this->x = SharedValue::make();
        $this->y = SharedValue::make();
    }

    public function released(float $x, float $y): void
    {
        $this->x->spring(to: 0);
        $this->y->spring(to: 0);
    }

    public function render(): View
    {
        return view('native.card', [
            'pull' => $this->x->map(fn (float $x) => $x / (1 + abs($x) / 400)),
            'fade' => SharedValue::derive(fn () => max(0.3, 1 - hypot($this->x->value(), $this->y->value()) / 400)),
        ]);
    }
}
```

@verbatim
```blade static
<native:gesture-area :pan-x="$x" :pan-y="$y" @dragEnd="released" class="w-full h-full">
    <native:column
        :translate-x="$pull"
        :translate-y="$y"
        :opacity="$fade"
        class="m-6 p-6 bg-theme-surface rounded-2xl">
        <native:text>Drag me</native:text>
    </native:column>
</native:gesture-area>
```
@endverbatim

PHP runs twice here: once to describe the screen, and once when the finger lifts. Every frame in between is native.

<aside>

Make a shared value in `mount()` and keep it in a property. One made in `render()` is a new value on every render, so
whatever it was doing starts over.

</aside>

Without a gesture or a sequence to direct, you may not need any of this.
[Property animations](gestures#property-animations) ease an element to its new place when your state changes, and
[`enter` and `exit`](gestures#enter-and-exit) animate elements as they come and go.

## Moving a value

Call one of these on a shared value, from any method. The call returns straight away and the phone plays the motion:

```php
$this->x->timing(to: 200, ms: 300);   // there in 300 ms
$this->x->spring(to: 200);            // there on a spring
$this->x->decay();                    // glide on and slow to a stop
```

A motion starts from where the value is at that moment, even if that's halfway through another one. Pass `from` to
`timing()` or `spring()` to start somewhere else:

```php
$this->flash->timing(to: 0, ms: 500, from: 1);
```

### Timing

`timing()` takes a set time. The defaults are `300` milliseconds and `ease-in-out`. These easings are available:

| Easing | Feel |
|--------|------|
| `linear` | The same speed all the way |
| `ease-in`, `ease-out`, `ease-in-out` | Starts slowly, ends slowly, or both |
| `ease-in-back`, `ease-out-back`, `ease-in-out-back` | Goes a little too far, then comes back |
| `ease-in-bounce`, `ease-out-bounce`, `ease-in-out-bounce` | Bounces like a dropped ball |
| `ease-in-elastic`, `ease-out-elastic`, `ease-in-out-elastic` | Swings like a plucked string |
| `steps(4)` | Jumps there in that many steps |

You can also pass the four numbers of a CSS `cubic-bezier()`, or a closure that maps time (`0` to `1`) to progress:

```php
$this->x->timing(to: 200, easing: [0.3, 0.42, 0.6, 1]);
$this->x->timing(to: 200, easing: fn (float $t) => $t ** 3);
```

PHP samples the closure when you call `timing()`, so unlike [`map()`](#your-own-functions) it can use any PHP you like.

### Springs

`spring()` has no duration. You shape it with physics instead:

- `stiffness` - How hard it pulls. Higher is faster (default: `200`)
- `damping` - How quickly it settles. Lower bounces more (default: `20`)
- `mass` - How heavy it feels. Higher is slower (default: `1`)
- `velocity` - Starting speed, in units per second

Leave out `velocity` and the spring carries on at the speed the value already has. Start one in a `@dragEnd` handler
and it picks up the speed of the finger, so there's no visible seam.

```php
$this->y->spring(to: 0, stiffness: 120, damping: 15);
```

### Decay

`decay()` lets go of the value. It keeps its speed and slows down until it stops, like a flicked list. Give it `min`
and `max` to stop it at an edge:

```php
public function released(float $x, float $y): void
{
    $this->x->decay(min: 0, max: 300);
}
```

`velocity` sets the starting speed, and `deceleration` is the share of the speed left after each millisecond. The
default of `0.998` matches iOS lists; `0.99` stops sooner.

### Sequences, delays and repeats

`sequence()` plays motions one after the other. Describe each with the `Motion` class. This shakes a field that failed
validation:

```php
use Native\Mobile\Edge\Motion;

$this->x->sequence(
    Motion::timing(-10, ms: 50),
    Motion::timing(10, ms: 50),
    Motion::spring(0),
);
```

`animate()` plays any `Motion`, which is how you add a delay or repeat one:

```php
// Wait, then go
$this->x->animate(Motion::spring(200)->delay(100));

// Breathe in and out, forever
$this->scale->animate(Motion::timing(1.1, ms: 600)->repeat(reverse: true));

// Play a whole sequence three times
$this->x->animate(
    Motion::sequence(Motion::timing(20, ms: 80), Motion::timing(0, ms: 80))->repeat(3),
);
```

Put `delay()` after `repeat()` to wait once, or before it to wait on every round. A motion that repeats can't go inside
a sequence, so repeat the whole sequence instead. A sequence holds up to 64 steps, delays included.

### When a motion ends

Pass `finished` to run PHP once a motion reaches its end. This throws a card off the screen, then removes it:

```php
public function released(float $x, float $y): void
{
    if (abs($x) < 120) {
        $this->x->spring(to: 0);

        return;
    }

    $this->x->timing(to: $x > 0 ? 500 : -500, ms: 200, finished: $this->next(...));
}

private function next(): void
{
    array_shift($this->cards);

    $this->x->setValue(0);
}
```

Your screen renders again after the callback, as it does after any other handler. `timing()`, `spring()`, `decay()` and
`animate()` take `finished`. For a sequence, use `animate(Motion::sequence(...), finished: ...)`.

`finished` only runs if the motion gets there. It doesn't run when:

- a finger, another motion, `setValue()` or `stop()` cuts it short
- the screen or child component that started it is no longer showing

A motion that repeats forever never ends, so giving it a `finished` callback throws an exception.

### Stopping and jumping

`stop()` stops the motion where it is. `setValue()` stops it and jumps to a number:

```php
$this->x->stop();
$this->x->setValue(0);
```

On a pan with [snap points](../edge-components/gesture-area#swipe-to-reveal), `setValue()` springs there instead of
jumping.

## Following a value

Bind a shared value to any of these, on any element:

| Attribute | Unit |
|-----------|------|
| `translate-x`, `translate-y` | Points from where the element was laid out |
| `scale`, `scale-x`, `scale-y` | A factor, where `1` is its own size. `scale-x` and `scale-y` apply on top of `scale` |
| `rotate` | Degrees |
| `rotate-x`, `rotate-y` | Degrees, turning in depth like a card being flipped |
| `opacity` | `0` to `1` |
| `width`, `height` | Points |
| `border-radius` | Points |
| `bg`, `border-color`, and `color` on text | A color, from [`interpolateColors()`](#colors) |

Any number of elements can follow the same value.

<aside>

Transforms and opacity are the cheapest to animate, because nothing else on the screen has to move. A changing `width`
or `height` lays out the elements around it again on every frame. If scaling or moving the element looks just as good,
do that instead.

</aside>

### Formulas

Elements rarely want the raw number. These methods each give you a new value that follows the first one:

- `interpolate([0, 100, 200], [0, 1, 0])` - Map one range to another, through two or more stops. Outside the range it
  stays at the first or last output
- `clamp($min, $max)` - Keep it within a range
- `add()`, `subtract()`, `multiply()`, `divide()` - With a number or another shared value
- `min()`, `max()` - The lower or higher of it and a number or another shared value

They chain, and several elements can each follow the same value in their own way:

@verbatim
```blade static
<native:column
    :translate-y="$scroll->multiply(0.5)->add($drag)"
    :opacity="$scroll->interpolate([0, 200], [1, 0])"
/>
```
@endverbatim

A formula only follows. To move it, animate the value it was made from. Calling `spring()` on the formula itself throws
an exception.

### Colors

`interpolateColors()` turns a value into a color. It takes the same colors as the color attributes, such as `red-500`,
`black/50`, `transparent` and `#1E293B`:

@verbatim
```blade static
<native:row :bg="$scroll->interpolateColors([0, 120], ['transparent', 'slate-900'])" class="w-full h-[56]" />
```
@endverbatim

## Your own functions

When the ready-made formulas aren't enough, write a function. `map()` takes one value:

```php
// Follow the finger, but give way less and less past 100
$pull = $this->y->map(fn (float $y) => $y < 100 ? $y : 100 + sqrt($y - 100) * 4);
```

`derive()` works with as many as you like. Read each one with `->value()`:

```php
$distance = SharedValue::derive(fn () => hypot($this->x->value(), $this->y->value()));
```

Both return a shared value, so you can bind it, chain formulas onto it, or use it in another function.

### How it works

PHP never runs during a frame. When you call `map()` or `derive()`, NativePHP reads the source of your function and
translates it into a short list of calculations. The phone repeats those on every frame.

That's why these functions can only do math:

| You can use | You can't use |
|-------------|---------------|
| `+` `-` `*` `/` `%` `**`, comparisons, `&&` `\|\|` `!` | Strings and collections |
| `? :`, `if` / `elseif` / `else`, `match` with a `default` | Loops |
| Local variables | Changing a property, or anything else outside the function |
| `abs`, `min`, `max`, `round`, `floor`, `ceil`, `sqrt`, `pow`, `fmod`, `hypot`, `sin`, `cos`, `tan`, `atan2`, `log`, `exp`, `pi` and similar | Other PHP functions, such as `time()`, `rand()` and `date()` |
| Your own functions and methods, if they stick to this list | Models, facades and new objects |

Anything else throws an `InvalidArgumentException` as soon as you call `map()` or `derive()`. The message names the line
and what it couldn't do.

### What moves and what doesn't

Inside a function, a shared value read with `->value()` is live. Everything else is read once, when you call `map()` or
`derive()`:

```php
$width = 320;

SharedValue::derive(fn () => $this->x->value() / $width);
//                           live                  fixed at 320
```

That makes ordinary variables a good place for work a frame can't do. Look up the model or count the rows first, then
use the number.

### Splitting it up

Functions can call methods of your component, so give the pieces names:

```php
public function dial(): SharedValue
{
    return SharedValue::derive(fn () => 0.94 + 0.09 * $this->revs());
}

private function revs(): float
{
    return min(1, $this->speed->value() / 312);
}
```

### Good to know

- Every path must return a number. `true` and `false` count as `1` and `0`.
- All numbers are floats.
- Dividing by `0` gives `0` instead of throwing.
- Write one function per line. Two on the same line can be impossible to tell apart, and then you get an exception that
  says so.
- For a color, map to a number first: `$x->map(...)->interpolateColors(...)`.

## What can move a value

PHP isn't the only thing that can. Bind a shared value to one of these and it follows along.

### A finger

A [gesture area](../edge-components/gesture-area) writes its drag to `pan-x` and `pan-y`, and its pinch to `zoom`.

### Scrolling

`scroll-y` and `scroll-x` follow a scroll position, in points from the start of the content. They work on
`<native:scroll-view>`, `<native:list>`, `<native:lazy-stack>`, `<native:lazy-grid>`, `<native:virtual-list>` and
`<native:refreshable>`. Here a bar fades in as the page scrolls under it:

@verbatim
```blade static
<native:column class="w-full h-full">
    <native:scroll-view :scroll-y="$scroll" class="w-full flex-1">
        <native:column class="w-full p-4 pt-20 gap-3">
            @foreach ($posts as $post)
                <native:text native:key="post-{{ $post->id }}">{{ $post->title }}</native:text>
            @endforeach
        </native:column>
    </native:scroll-view>

    <native:row
        :bg="$scroll->interpolateColors([0, 80], ['transparent', 'slate-900'])"
        class="absolute top-0 left-0 right-0 h-[56] px-4 items-center">
        <native:text :opacity="$scroll->interpolate([40, 80], [0, 1])" class="text-white font-semibold">Posts</native:text>
    </native:row>
</native:column>
```
@endverbatim

The value only reads the scroll position. Animating it doesn't scroll the page. On iOS it drops below `0` while the
content is pulled past the start.

<aside>

On Android a list only knows the height of rows it has already shown. After a jump past rows that were never on screen,
the position is an estimate based on the average row.

</aside>

### The keyboard

`SharedValue::keyboard()` is the height of the on-screen keyboard, in points. Screens already make room for the
keyboard, so use this for whatever should change along with it:

@verbatim
```blade static
<native:image src="logo.png" :opacity="SharedValue::keyboard()->interpolate([0, 300], [1, 0])" />
```
@endverbatim

In a Blade view, import the class first with `@@use('Native\Mobile\Edge\SharedValue')`.

### Tilt

`SharedValue::tiltX()` is how far the device leans to its right (above `0`) or left (below `0`). `SharedValue::tiltY()`
is how upright it is: `0` lying flat, `90` upright. Both are in degrees, and most people hold a phone at 30 to 60.

@verbatim
```blade static
<native:image
    src="stars.png"
    :translate-x="SharedValue::tiltX()->clamp(-30, 30)->multiply(0.6)"
/>
```
@endverbatim

The sensor only runs while something on the screen follows it.

The device owns the keyboard and tilt values, so PHP can't set or animate them.

## When two things want the same value

The latest one wins:

- **A finger or a scroll during a motion** takes over, and the motion ends.
- **A motion started after a drag** takes over from where the finger left the value, at the speed it had.
- **A second motion** replaces the first, from wherever that one had got to.

Elements that follow a value never write to it, so any number of them can share one. Avoid having two things drive the
same value at once, such as a scroll view and a gesture area. Give each its own and combine them with `add()` or
`derive()`.

## Reading a value in PHP

`->value()` in a handler is what PHP last knew: the number the value was made with, set to, or animated to. PHP isn't
told where a finger or a scroll has moved it, or how far along a motion is.

To find out where a drag ended, use the arguments of
[`@dragEnd`](../edge-components/gesture-area#events).

## Reduce Motion

People can ask their phone for less movement, with Reduce Motion on iOS or by removing animations on Android. Native
Motion follows that setting without any work from you:

- A motion goes straight to its end, and its `finished` callback still runs.
- One that repeats forever doesn't start.
- Tilt stays at its first reading.

Dragging and scrolling still work as usual, because the person is doing the moving.

## Testing

Motions don't play in [tests](../testing/introduction). `finishMotions()` lets every motion with a `finished` callback
reach its end, which runs the callback:

```php
Native::test(CardStack::class)
    ->call('released', 200, 0)
    ->finishMotions()
    ->assertDontSee('First card');
```

A motion started by one of those callbacks waits for the next `finishMotions()`. If nothing is waiting, the assertion
fails.

`value()` works out formulas and your own functions in PHP, so you can test the math on its own:

```php
$x = SharedValue::make(50);

expect($x->interpolate([0, 200], [1, 0])->value())->toBe(0.75);
```
