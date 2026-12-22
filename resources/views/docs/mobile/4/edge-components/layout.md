---
title: Layout & Styling
order: 260
---

## Overview

Every EDGE element shares a common set of layout, styling, and event attributes. These are inherited from the base
`Element` class and can be applied to any native component -- containers, text, buttons, images, and more.

This page documents the shared attribute system that powers the layout engine across all EDGE elements.

Attributes are written in kebab-case here (`fill-width`, `align-items`, `border-radius`). The camelCase spelling
(`fillWidth`, `alignItems`, `borderRadius`) is accepted too; if you write both on one tag, the camelCase one wins.
An attribute written on the tag always beats a [class](#tailwind-classes) that sets the same thing.

## Sizing

Control element dimensions with width, height, and fill attributes.

@verbatim
```blade static
{{-- Fixed dimensions (in dp) --}}
<native:column :width="200" :height="100">
    ...
</native:column>

{{-- Fill available space --}}
<native:column fill-width>
    ...
</native:column>

{{-- Fill both axes --}}
<native:column fill>
    ...
</native:column>

{{-- Percentage width --}}
<native:column width="50%">
    ...
</native:column>
```
@endverbatim

- `width` - Width in dp (float) or percentage string (e.g. `"50%"`)
- `height` - Height in dp (float) or percentage string
- `fill` - Fill both width and height of parent (boolean)
- `fill-width` - Fill parent width (boolean)
- `fill-height` - Fill parent height (boolean)
- `min-width` - Minimum width in dp (float)
- `max-width` - Maximum width in dp (float)
- `min-height` - Minimum height in dp (float)
- `max-height` - Maximum height in dp (float)
- `aspect-ratio` - Width-to-height ratio (float, e.g. `1.0` for square)

## Spacing

Padding and margin follow CSS shorthand conventions. Pass a single value for uniform spacing, or an array for
per-side control.

@verbatim
```blade static
{{-- Uniform padding --}}
<native:column :padding="16">
    ...
</native:column>

{{-- Vertical | Horizontal --}}
<native:column :padding="[12, 16]">
    ...
</native:column>

{{-- Top | Right | Bottom | Left --}}
<native:column :padding="[8, 16, 24, 16]">
    ...
</native:column>

{{-- Uniform margin --}}
<native:column :margin="8">
    ...
</native:column>

{{-- Gap between children --}}
<native:column :gap="12">
    ...
</native:column>
```
@endverbatim

- `padding` - Inner spacing. Single value (float) or array of 2-4 values
- `margin` - Outer spacing. Single value (float) or array of 2-4 values
- `gap` - Space between children in dp (float)

Arrays follow CSS shorthand: two values are vertical and horizontal, three are top, horizontal and bottom, and four
are top, right, bottom and left. The fluent `padding()` and `margin()` take the same one to four values as
arguments: `->padding(8, 16, 24)`.

## Flex Layout

The layout engine uses a Flexbox-based system. Containers (column, row) arrange children along a main axis, and flex
properties control how children grow, shrink, and align.

@verbatim
```blade static
{{-- Grow to fill remaining space --}}
<native:column :flex-grow="1">
    ...
</native:column>

{{-- Prevent shrinking --}}
<native:row :flex-shrink="0">
    ...
</native:row>
```
@endverbatim

- `flex-grow` - How much this element grows relative to siblings (float, default: `0`)
- `flex-shrink` - How much this element shrinks when space is limited (float)
- `flex-basis` - Initial main-axis size in dp before free space is shared out (float). In a row, a child with a basis
  takes that width; in a column, it takes at least that height. On Android, a child that also has `flex-grow` and a
  basis above `0` gets only its weighted share of the free space, while iOS adds the basis to its share
- `flex-direction` - Main axis of a container: `0` column, `1` row (int). Same as the `flex-col` / `flex-row` classes
- `flex-wrap` - `0` no wrap, `1` wrap, `2` wrap-reverse (int). Same as the `flex-nowrap` / `flex-wrap` /
  `flex-wrap-reverse` classes. Only rows wrap, and `2` wraps forwards, the same as `1`

<aside>

The Tailwind `flex-1` class is shorthand for `flex-grow: 1; flex-shrink: 1; flex-basis: 0` — the most common pattern
for "fill the remaining space along the parent's main axis."

</aside>

## Alignment

Alignment attributes accept a **readable label**, a backing **enum**, or the raw **integer** — all three resolve to
the same value the native layout reads. Labels read best in Blade; enums give you autocomplete and type-safety when
building elements fluently in PHP.

@verbatim
```blade static
{{-- Center children on both axes --}}
<native:column center>
    ...
</native:column>

{{-- Cross-axis alignment (horizontal in a column) --}}
<native:column align-items="center">
    <native:text>Centered text</native:text>
</native:column>

{{-- Main-axis distribution --}}
<native:row justify-content="space-between">
    <native:text>Left</native:text>
    <native:text>Right</native:text>
</native:row>
```
@endverbatim

- `align-items` - Cross-axis alignment for children — `start`, `center`, `end`, `stretch`
- `justify-content` - Main-axis distribution — `start`, `center`, `end`, `space-between`, `space-around`, `space-evenly`
- `align-self` - Override the parent's `align-items` for this element — `start`, `center`, `end`, `stretch`
- `center` - Shorthand: sets both `align-items` and `justify-content` to center (boolean)

The labels are case-insensitive and also accept `flex-start` / `flex-end`, and `between` / `around` / `evenly` for
`justify-content`.

### Underlying values

Labels map to these integers, which still work if you prefer them (`align-items="1"`):

| Integer | `align-items` / `align-self` | `justify-content` |
|---------|------------------------------|-------------------|
| `0` | *unset* — see below | start |
| `1` | center | center |
| `2` | end | end |
| `3` | stretch | space-between |
| `4` | start | space-around |
| `5` | — | space-evenly |

<aside>

For `align-items` and `align-self`, `0` means **unset** — not `start`. Start is `4`.

The renderers have to tell an element that explicitly asked for `items-start` apart from one that never specified
an alignment at all, because the two mean different things. Sharing a value made the first impossible to fix
without changing the second for every element in every app.

Passing `align-items="0"` therefore resolves to nothing and leaves the platform default in place, which differs:
iOS stretches every child across the cross axis, while Android stretches child containers and leaves other
children at their content size. Use the label (`align-items="start"`) or the enum rather than the integer — they
are unambiguous.

</aside>

### In PHP

When you build elements fluently, pass a label, an enum case, or an integer. The enums live in
`Native\Mobile\Edge\Enums` — `AlignItems`, `AlignSelf`, `JustifyContent`, and `TextAlign`:

```php
use Native\Mobile\Edge\Elements\Column;
use Native\Mobile\Edge\Enums\AlignItems;

Column::make()
    ->alignItems(AlignItems::Center)     // enum — autocompletes, type-checked
    ->justifyContent('space-between');   // label string — also fine
```

<aside>

A child with `w-full` (or `h-full`) overrides its parent's `items-center` along that axis — same semantics as CSS
`align-self: stretch`. This is the easiest way to make one row in a centered column span the full width.

</aside>

## Style

Visual styling attributes that apply to any element.

@verbatim
```blade static
<native:column
    bg="#F0F0FF"
    :border-radius="12"
    :border-width="1"
    border-color="#E2E8F0"
    :opacity="0.9"
    :elevation="4"
>
    ...
</native:column>
```
@endverbatim

- `bg` - Background color as a hex string: `#RGB`, `#RRGGBB`, or `#AARRGGBB` (see below)
- `border-radius` - Corner rounding in dp (float). Applies to all four corners — for per-side or per-corner
  rounding, use the `rounded-*` classes below
- `border-width` - Border width in dp (float). Only drawn when the element also has a border color; a width on its
  own is dropped
- `border-color` - Border color as a hex string, in the same format as `bg`. A color with no width draws no border,
  but a [divider](divider) or [line](shapes#line) uses it as its own color
- `border-style` - `0` solid, `1` dashed, `2` dotted (int). Same as the `border-solid` / `border-dashed` /
  `border-dotted` classes
- `opacity` - Element opacity from 0.0 to 1.0 (float)
- `elevation` - Shadow depth (float). Maps to platform shadow/elevation
- `glow-color` - Color of a soft, zero-offset glow around the element (hex string). Alone, it uses a radius of `16`
  and an opacity of `0.55`
- `glow-radius` - Glow radius in dp (float)
- `glow-opacity` - Glow opacity from 0.0 to 1.0 (float)
- `blur` - Gaussian blur radius in points applied to the element's own pixels (float)

The `bg` and `border-color` attributes are passed to the renderer as written. An 8-digit value is read alpha
first, `#AARRGGBB`, so `bg="#80FF0000"` is red at 50%. That is the opposite of the CSS `#RRGGBBAA` order that
color classes use (`bg-[#FF000080]` is the same red), and palette names and `/N` opacity only work in classes. In
Blade, prefer the classes; see [Theming › Color values](../digging-deeper/theming#color-values).

The same styles are available fluently: `bg()`, `borderRadius()`, `border($width, $color)`, `borderColor()`,
`opacity()`, `elevation()`, `glow($color, $radius = 16, $opacity = 0.55)`, `glowColor()`, `glowRadius()`,
`glowOpacity()` and `blur()`.

## Events

Any element can respond to tap, double-tap, and long-press gestures. Use `@press`, `@doubleTap`, and `@longPress`
directives to bind methods on the route's PHP component class.

@verbatim
```blade static
<native:column @press="handleTap" @doubleTap="handleDoubleTap" @longPress="handleLongPress">
    <native:text>Tap, double tap, or long press me</native:text>
</native:column>
```
@endverbatim

- `@press` - PHP method to call on tap
- `@doubleTap` - PHP method to call on double tap
- `@longPress` - PHP method to call on long press

## Safe Area

Respect the device's safe area insets (notch, home indicator, status bar) by adding the `safe-area` attribute. This is
typically applied to your outermost column.

@verbatim
```blade static
<native:column fill safe-area>
    {{-- Content will not overlap the notch or home indicator --}}
</native:column>
```
@endverbatim

- `safe-area` - Inset content on both top and bottom edges (boolean). Android also insets the left and right
  edges; iOS doesn't
- `safe-area-top` - Inset only the top edge (status bar / notch)
- `safe-area-bottom` - Inset only the bottom edge (home indicator)

See [Safe Area](../the-basics/safe-area) for the full picture, including how the framework's [layout](../the-basics/layouts)
chrome already handles safe-area insets for you.

## Visibility

Hide elements without removing them from the tree. A hidden element takes up no space in its parent's layout.

@verbatim
```blade static
<native:column hidden>
    {{-- This element is not displayed --}}
</native:column>

{{-- Bind it to component state --}}
<native:column :hidden="$collapsed">
    ...
</native:column>
```
@endverbatim

- `hidden` - Hide this element (boolean). Takes precedence over any display class
- `display` - `0` shown, `1` hidden (int). The value the `hidden` / `flex` classes set

The `hidden` class does the same job, and `flex` (or `block`) shows the element again. Pair them with a
[breakpoint](#responsive-breakpoints) to show something only on wider windows:

@verbatim
```blade static
{{-- A sidebar that only appears from tablet width up --}}
<native:column class="hidden md:flex w-[280] p-4 bg-theme-surface">
    ...
</native:column>
```
@endverbatim

## More shared attributes

These also work on any element. Each is covered in full on the linked page:

- `native:key` - A stable identity for an element in a loop, so the renderer keeps its state when siblings are added,
  removed or reordered. The fluent form is `->key()`. See [Subtree reuse](../architecture/subtree-reuse#helping-the-diff-keys)
- `@navigate` - Navigate when the element is tapped, without a PHP method. See
  [Navigating from Blade](../the-basics/routing#navigating-from-blade)
- `ref` - Names the element, for [morphing between screens](../the-basics/routing#morphing-elements-between-screens)
  and for tests
- `a11y-label`, `a11y-hint` - See [Accessibility](../digging-deeper/accessibility)
- `translate-x`, `translate-y`, `scale`, `rotate`, `animate-duration`, `animate-easing`, `animate-delay`,
  `animate-loop`, `animate-layout`, `press-scale`, `press-opacity`, `press-translate-y` - See
  [Gestures & Animation](../digging-deeper/gestures)
- `scale-x`, `scale-y`, `rotate-x`, `rotate-y` <x-docs.version-badge since="4.10.2" /> - Scale along one axis, or turn in depth. They work like
  `scale` and `rotate`, and can [follow a shared value](../digging-deeper/native-motion#following-a-value) too
- `enter`, `exit`, `enter-duration`, `enter-delay`, `exit-duration`, `stagger` <x-docs.version-badge since="4.10.2" /> - Animate elements as they
  come and go. See [Enter and exit](../digging-deeper/gestures#enter-and-exit)
- `selectable` - Makes the element's text selectable (`true`), or opts a subtree back out (`false`). Same as the
  `select-text` / `select-none` classes; see [Text › Text selection](text#text-selection)
- `native:poll` - Re-render the screen on an interval. See [Reactivity](../digging-deeper/reactivity#polling-from-blade)

### Classes in PHP

When you build elements fluently, `->class()` takes the same class string as the Blade attribute, variants included:

```php
Column::make()->class('p-4 gap-3 rounded-2xl bg-theme-surface md:flex-row');
```

The fluent methods for each attribute are named after its camelCase form: `fillWidth()`, `minWidth()`, `flexGrow()`,
`flexBasis()`, `flexWrap()`, `flexDirection()`, `aspectRatio()`, `safeArea()`, `hidden()`, and so on.
`setProp($key, $value)` sets a raw prop for a custom element's renderer.

## Dark Mode

Override styles for dark mode using the `dark:` prefix with Tailwind classes, or pass a `dark` attribute array.

@verbatim
```blade static
{{-- Tailwind dark mode --}}
<native:column class="bg-white dark:bg-slate-900">
    <native:text class="text-black dark:text-white">
        Adapts to dark mode
    </native:text>
</native:column>
```
@endverbatim

Dark mode overrides support background color, text color, border color and opacity: the `dark:` forms of the
`bg-*`, `text-*` color, `border-*` color and `opacity-*` classes. `dark:text-{size}` sets the font size of
[text](text) in dark mode. Any other class behind `dark:` (`dark:p-4`, `dark:rounded-xl`, `dark:bg-gradient-to-b`) is
dropped without a warning.

The `dark` attribute takes the same overrides as an array, with the keys `bg`, `color`, `borderColor`, `opacity` and
`fontSize` (text only):

@verbatim
```blade static
<native:column bg="#FFFFFF" :dark="['bg' => '#0F172A', 'borderColor' => '#334155']">
    ...
</native:column>
```
@endverbatim

The array merges key by key with the dark values the element's classes set, from `dark:` classes and from
`bg-theme-*` tokens: a `bg-theme-*` class keeps its dark background, and the array's own keys win. Its colors are
passed through as written, like the [`bg` attribute](#style).

## Responsive Breakpoints

<x-docs.version-badge since="4.5" />

Prefix a class with a breakpoint to apply it only when the window is at least that wide. Breakpoints are
mobile-first, exactly as in Tailwind: an unprefixed class applies at every width, and `md:flex-row` takes over from
768 up.

@verbatim
```blade static
{{-- Stacked on a phone, side by side on a tablet --}}
<native:column class="w-full gap-6 p-4 md:flex-row md:gap-8 lg:p-8">
    <native:column class="md:flex-1">
        <native:text class="text-3xl md:text-5xl font-bold">Your jobs</native:text>
    </native:column>
    <native:column class="md:flex-1">
        ...
    </native:column>
</native:column>
```
@endverbatim

| Prefix | Applies from |
|--------|--------------|
| `sm:` | 640 |
| `medium:` | 600 |
| `md:` | 768 |
| `expanded:` | 840 |
| `lg:` | 1024 |
| `xl:` | 1280 |
| `2xl:` | 1536 |

Widths are points on iOS and dp on Android. `sm:` to `2xl:` are Tailwind's breakpoints; `medium:` and `expanded:`
follow the medium and expanded window size classes in Material Design, if you'd rather design to those.

Breakpoints are measured against the app's **window**, not the device's screen, and resolved on the device. The same
screen re-flows as soon as the window changes width, whether the device rotates or the app is resized in Split View,
without a round trip to PHP. An iPad in portrait and in landscape can land on different breakpoints.

Each breakpoint builds on everything narrower. Only the classes you prefix change, so `p-4 md:px-8` keeps its
vertical padding at `md`, and `rounded-xl md:rounded-t-3xl` keeps its rounded bottom corners.

Any class from the [supported classes](#supported-tailwind-classes) can take a breakpoint prefix, except
`whitespace-*`, which is applied to text content before it reaches the device. Breakpoints combine with the other
variants in either order, so `md:dark:bg-zinc-900`, `dark:md:bg-zinc-900` and `ios:md:p-6` all work.

### Customizing breakpoints

The thresholds live in `config/nativephp.php`. Change a width, remove the breakpoints you don't use, or add your
own names:

```php
'breakpoints' => [
    'sm' => 640,
    'md' => 768,
    'tablet' => 700, // enables `tablet:` classes
    'lg' => 1024,
],
```

The table replaces the defaults entirely, so keep every name you still use in your views. If the key is missing or
empty, the defaults above apply.

<aside>

Breakpoints are min-width only. Tailwind's `max-*:` range variants (`max-md:hidden`) and arbitrary breakpoints
(`min-[900px]:`) are not supported and are dropped. Write the mobile-first form instead: `flex md:hidden` rather
than `max-md:flex`.

</aside>

## Tailwind Classes

EDGE includes a built-in Tailwind CSS parser that converts familiar utility classes into native layout attributes. Use
the `class` attribute on any element.

@verbatim
```blade static
<native:column class="w-full p-4 gap-3 bg-white rounded-xl shadow-md items-center">
    <native:text class="text-2xl font-bold text-slate-900">
        Styled with Tailwind
    </native:text>
</native:column>
```
@endverbatim

### Supported Tailwind classes

The parser recognizes the classes listed below. `N` is Tailwind's spacing scale, where each unit is 4dp (`p-4` is
16dp): `0`, `px` (1dp), `0.5`, `1`, `1.5`, `2`, `2.5`, `3`, `3.5`, `4` to `12`, `14`, `16`, `20` and every 4 up to
`64`, then `72`, `80` and `96`.

| Category | Classes |
|----------|---------|
| Width | `w-full`, `w-N`, fractional (`w-1/2`, `w-1/3`, `w-2/3`, `w-1/4`, `w-3/4`, `w-1/5`…`w-4/5`, `w-1/6`, `w-5/6`), arbitrary `w-[N]` and `w-[50%]` |
| Height | `h-full`, `h-N`, arbitrary `h-[N]` and `h-[50%]` |
| Min / max size | `min-w-N`, `max-w-N`, `min-h-N`, `max-h-N`; `min-w-none`, `max-w-none`, `min-h-none`, `max-h-none` (no constraint); the container scale on `min-w` and `max-w` (`max-w-3xs` … `max-w-7xl`); arbitrary `max-w-[N]` etc. (points only, not percentages) |
| Aspect ratio | `aspect-square`, `aspect-video`, arbitrary `aspect-[1.5]` or `aspect-[16/9]` |
| Object fit (images) | `object-contain`, `object-cover`, `object-fill`, `object-none`, `object-scale-down` |
| Padding | `p-N`, `px-N`, `py-N`, `pt-N`, `pr-N`, `pb-N`, `pl-N`, arbitrary `p-[N]` etc. |
| Margin | `m-N`, `mx-N`, `my-N`, `mt-N`, `mr-N`, `mb-N`, `ml-N`, arbitrary `m-[N]` etc., and negatives (`-mt-4`, `-mx-[12]`) |
| Gap | `gap-N`, `gap-[N]` (uniform — no `gap-x-*` or `gap-y-*`) |
| Position | `absolute`, `relative`, `top-N`, `right-N`, `bottom-N`, `left-N`, `inset-N`, `inset-x-N`, `inset-y-N`, arbitrary `top-[N]` etc., and negatives (`-right-2`, `-top-[6]`). See [Positioning](../the-basics/positioning) |
| Clipping <x-docs.version-badge since="4.10.2" /> | `overflow-hidden`, `overflow-visible`. See [Clipping](#clipping) |
| Flex direction | `flex-row`, `flex-col` |
| Flex | `flex-1`, `flex-grow` / `grow`, `flex-grow-0` / `grow-0`, `flex-shrink` / `shrink`, `flex-shrink-0` / `shrink-0`, `flex-wrap`, `flex-nowrap`, `flex-wrap-reverse` |
| Display <x-docs.version-badge since="4.5" /> | `hidden`; `flex`, `inline-flex`, `block`, `inline-block` and `grid` show the element again (for `hidden md:flex`) |
| Grid columns <x-docs.version-badge since="4.5" /> | `grid-cols-N` — sets the column count of a [lazy grid](lazy-grid) |
| Items (cross-axis) | `items-start`, `items-center`, `items-end`, `items-stretch` |
| Justify (main-axis) | `justify-start`, `justify-center`, `justify-end`, `justify-between`, `justify-around`, `justify-evenly` |
| Self | `self-start`, `self-center`, `self-end`, `self-stretch` |
| Background | `bg-{palette}-{shade}` (e.g. `bg-red-500`), `bg-white`, `bg-black`, `bg-transparent`, `bg-[#hex]`, `bg-theme-{token}` |
| Gradient | `bg-gradient-to-{t,b,l,r,tl,tr,bl,br}` (or the v4 spelling `bg-linear-to-*`) with `from-*`, optional `via-*`, and `to-*`. See [Gradients](#gradients) |
| Text color | `text-{palette}-{shade}`, `text-white`, `text-black`, `text-transparent`, `text-[#hex]`, `text-theme-{token}` |
| Border color | `border-{palette}-{shade}`, `border-white`, `border-black`, `border-transparent`, `border-[#hex]`, `border-theme-{token}` |
| Border width | `border` (1dp), `border-0`, `border-2`, `border-4`, `border-8`, arbitrary `border-[N]` |
| Border width (per side) <x-docs.version-badge since="4.7" /> | `border-t`, `border-r`, `border-b`, `border-l`, and `border-x` / `border-y` for two sides at once. Each takes the same `-0`, `-2`, `-4`, `-8` scale and arbitrary values (`border-l-[1.5]`). A bare side (`border-l`) is 1dp. See [Dashed, dotted and per-side borders](#dashed-dotted-and-per-side-borders) |
| Border style <x-docs.version-badge since="4.7" /> | `border-solid`, `border-dashed`, `border-dotted` |
| Rounded | `rounded` (4dp), `rounded-sm`, `rounded-md`, `rounded-lg`, `rounded-xl`, `rounded-2xl`, `rounded-3xl`, `rounded-full`, `rounded-[N]` |
| Rounded (per side) <x-docs.version-badge since="4.2" /> | `rounded-t-*`, `rounded-r-*`, `rounded-b-*`, `rounded-l-*` — each rounds that side's two corners. A bare side (`rounded-b`) uses the same 4dp default as `rounded` |
| Rounded (per corner) <x-docs.version-badge since="4.2" /> | `rounded-tl-*`, `rounded-tr-*`, `rounded-br-*`, `rounded-bl-*`, including arbitrary values (`rounded-br-[4]`) |
| Shadow | `shadow`, `shadow-sm`, `shadow-md`, `shadow-lg`, `shadow-xl`, `shadow-2xl`, `shadow-none` |
| Glow | `glow-emerald`, `glow-indigo`, `glow-rose`, each with an optional size: `-sm`, `-md`, `-lg` (`glow-rose-lg`). A soft colored halo with no offset, separate from `shadow-*` |
| Blur | `blur` (8pt), `blur-none`, `blur-sm`, `blur-md`, `blur-lg`, `blur-xl`, `blur-2xl`, `blur-3xl`, arbitrary `blur-[N]`. Blurs the element's own pixels, e.g. a soft background orb |
| Opacity | `opacity-{0..100}`, arbitrary `opacity-[0.5]` |
| Text size | `text-xs`, `text-sm`, `text-base`, `text-lg`, `text-xl`, `text-2xl`, `text-3xl`, `text-4xl`, `text-5xl`, `text-6xl`, `text-7xl`, `text-8xl`, `text-9xl`, arbitrary `text-[N]` |
| Font weight | `font-thin`, `font-light`, `font-normal`, `font-medium`, `font-semibold`, `font-bold`, `font-extrabold` |
| Font family | `font-sans`, `font-serif`, `font-mono`, `font-rounded` (SF Pro Rounded on iOS; Android keeps the default sans) |
| Font style | `italic`, `not-italic` |
| Text decoration | `underline`, `line-through`, `no-underline` |
| Text transform | `uppercase`, `lowercase`, `capitalize`, `normal-case` |
| Letter spacing | `tracking-tighter`, `tracking-tight`, `tracking-normal`, `tracking-wide`, `tracking-wider`, `tracking-widest` |
| Line height | `leading-none`, `leading-tight`, `leading-snug`, `leading-normal`, `leading-relaxed`, `leading-loose`, arbitrary `leading-[1.4]` / `leading-[24px]` |
| Text align | `text-left`, `text-center`, `text-right` |
| Text selection | `select-text`, `select-none` (container-scoped; descendants inherit) |
| Safe area | `safe-area` (top + bottom; Android also insets the sides), `safe-area-top`, `safe-area-bottom` |
| Liquid Glass | `glass`, `glass:prominent`, `glass:interactive`, `glass:clear` (compose: `glass:clear:interactive`). An opacity suffix at the end (`glass/80`, `glass:clear/60`) draws the glass itself at that opacity while the content stays opaque. iOS only: real Liquid Glass on iOS 26+, a blur material on older versions. Android ignores these classes |

**Variants** — prepend any class:

| Prefix | Effect |
|----------|---------|
| `dark:` | Applies in dark mode (e.g. `dark:bg-zinc-900`) |
| `ios:` | Applies on iOS only — drops silently on Android |
| `android:` | Applies on Android only — drops silently on iOS |
| `sm:` `medium:` `md:` `expanded:` `lg:` `xl:` `2xl:` | Applies from that window width up — see [Responsive Breakpoints](#responsive-breakpoints) |

Variants compose freely, in either order: `ios:dark:bg-zinc-800`, `dark:ios:bg-zinc-800` and `md:dark:bg-zinc-800`
all work.

**Alpha suffix** — append `/N` to any color class for opacity (Tailwind v3+ syntax):

```
bg-purple-500/40      bg-[#FF0000]/60      text-white/80
border-theme-outline/50      bg-black/[27]
```

The suffix goes after the closing bracket of an arbitrary color: `bg-[#8B5CF6]/50` works, `bg-[#8B5CF6/50]` is
dropped. Inside the brackets, only hex works (`#RGB`, `#RGBA`, `#RRGGBB`, `#RRGGBBAA`); palette names don't.

**Arbitrary values** — `prefix-[value]` for the prefixes shown above: `w`, `h`, `min-w`/`max-w`/`min-h`/`max-h`,
`p`/`px`/`py`/`pt`/`pr`/`pb`/`pl`, `m`/`mx`/`my`/`mt`/`mr`/`mb`/`ml`, `gap`, `bg`, `text`, `border`
(and its per-side forms, `border-l`, `border-y` and so on, which take a width only), `rounded`
(and its per-side / per-corner forms — `rounded-t`, `rounded-br`, …), `opacity`, `leading`, `aspect`, `blur`, `top`,
`right`, `bottom`, `left`.

### Clipping

<x-docs.version-badge since="4.10.2" />

`overflow-hidden` cuts off whatever hangs over an element's edges, following its rounded corners. `overflow-visible` is
the default. On Android a corner radius alone doesn't cut off the children, so add `overflow-hidden` when they should
follow the corners:

@verbatim
```blade static
<native:column class="w-[200] h-[120] rounded-2xl overflow-hidden">
    <native:image src="cover.jpg" class="absolute top-0 left-0 w-[300] h-[180]" />
</native:column>
```
@endverbatim

Before 4.10.2 these classes were ignored. If your views already use `overflow-hidden`, check them when you upgrade, as
they now clip.

### Gradients

A linear gradient needs a direction and at least two color stops. It's drawn in place of the background color:

@verbatim
```blade static
<native:column class="bg-gradient-to-b from-theme-primary to-transparent rounded-2xl p-6">
    ...
</native:column>

<native:column class="bg-linear-to-br from-indigo-500 via-purple-500/80 to-pink-500 h-40" />
```
@endverbatim

The direction is the edge or corner the gradient runs toward: `t`, `b`, `l`, `r`, `tl`, `tr`, `bl` or `br`.
Stops take palette colors, `white`, `black`, `transparent` and `theme-*` tokens, each with an optional `/N`
opacity. A `theme-*` stop switches with the theme in dark mode. Arbitrary stops such as `from-[#fff]` aren't
supported, and a direction or stop on its own draws nothing.

Per-corner rounding composes with the uniform class rather than replacing it — set the shape once, then override the
corners you want different. Class order doesn't matter; the more specific class always wins, as it does in Tailwind:

@verbatim
```blade static
{{-- A chat bubble with its tail corner squared off toward its sender --}}
<native:column class="rounded-2xl rounded-br-none bg-theme-primary px-4 py-2">
    <native:text class="text-theme-on-primary">Yep — 7pm works</native:text>
</native:column>
```
@endverbatim

### Dashed, dotted and per-side borders

<x-docs.version-badge since="4.7" />

`border-dashed` and `border-dotted` change how a border is drawn, and `border-solid` changes it back, so
`border-dashed md:border-solid` is dashed on a phone and solid from tablet width up.

Per-side widths compose with the uniform width the same way per-corner rounding does. The sides you name take their
own width and the rest keep the uniform one, or have no border if there isn't one. So `border-l` on its own is a left
border only, and `border border-l-0` is a box without its left side.

The border is drawn natively along the element's edges, so its length comes from layout. You don't have to work out
in PHP how tall a line needs to be:

@verbatim
```blade static
{{-- A dashed line down the side of a row, however tall the text makes it --}}
<native:row class="relative pl-4">
    <native:column class="absolute top-0 bottom-0 left-0 w-[1] border-l border-dashed border-theme-outline" />
    <native:text>{{ $reply->body }}</native:text>
</native:row>

{{-- A dashed ring --}}
<native:column class="w-12 h-12 rounded-full border-2 border-dashed border-theme-primary" />

{{-- An elbow: dashes run down the left side, round the corner and along the bottom --}}
<native:column class="w-6 h-4 border-l border-b rounded-bl-xl border-dashed border-theme-outline" />
```
@endverbatim

Dashes are the border width plus 3 long, with gaps of the width plus 2. That makes 4dp dashes with 3dp gaps on a 1dp
border, and 5dp dashes with 4dp gaps at `border-2`. Dots are round, as wide as the border and one width apart.

Sides of the same width that meet are drawn as one line, so the dashes carry on round a corner unbroken. On a closed
shape, like a ring or a full box, the gaps stretch slightly so that a whole number of dashes fits all the way round.
A border that doesn't go all the way round starts with a dash at its top or left end, or with a dash centred on its
first corner if it turns one.

<aside>

A border is only drawn when it has a color. A `border-theme-*` color on its own still gives a 1dp border all the
way round, but not once you've set a side: `border-l border-theme-outline` is a left border only.

Where a rounded corner sits between a side with a border and a side without one, the border runs halfway round the
corner at full width. A browser tapers it to nothing instead.

</aside>

### Deliberately unsupported

A handful of Tailwind classes are recognised as real Tailwind but left unparsed on purpose, rather than mapped to
something approximate. They are reported in the dropped-class log in debug builds:

| Class | Why | Use instead |
|-------|-----|-------------|
| `max-w-full`, `max-w-screen`, `min-w-full` | Min and max ride the wire as plain numbers with no accompanying size mode, so "100% of the parent" has nowhere to go | `w-full` |
| `rounded-s-*`, `rounded-e-*`, `rounded-ss-*`, `rounded-se-*`, `rounded-es-*`, `rounded-ee-*` | These are *logical* corners that flip with writing direction, and the renderers do not mirror layout for RTL — accepting them would silently draw left-to-right geometry in a right-to-left layout | the physical `rounded-l-*` / `rounded-tl-*` forms |
| `border-s-*`, `border-e-*` | Logical sides, dropped for the same reason as `rounded-s-*` | the physical `border-l-*` / `border-r-*` forms |
| Per-side colors (`border-l-red-500`, `border-t-[#hex]`) | An element has one border color, so a side's own color would end up painting every side | one `border-*` color for the element |

### Not supported

Any class not listed under [Supported Tailwind classes](#supported-tailwind-classes) is dropped, and logged with the
view's name when `APP_DEBUG` is on. Some you might reach for:

- `z-*` — children paint in source order; put the one that should be on top last
- `overflow-auto`, `overflow-scroll` and the `overflow-x-*` / `overflow-y-*` classes — use a
  [scroll view](scroll-view)
- `transition`, `duration-*`, `ease-*`, and the transform classes `scale-*`, `rotate-*`, `translate-*` — use the
  [`animate-*` and transform attributes](../digging-deeper/gestures#property-animations) instead
- `items-baseline`, `self-auto`
- fractions other than the `w-*` ones listed above (`h-1/2`, `top-1/2`, `inset-1/2`)
- `gap-x-*`, `gap-y-*`, `space-x-*`, `space-y-*`
- `shadow-inner`, `font-extralight`, `font-black`
- arbitrary gradient stops (`from-[#fff]`) and anything other than hex inside a color's brackets (`bg-[red-500]`)
- `max-*:` range variants and arbitrary breakpoints (`min-[900px]:`)

`flex-row-reverse`, `flex-col-reverse` and `flex-wrap-reverse` are accepted but the reverse is ignored: they lay out
like `flex-row`, `flex-col` and `flex-wrap`.

<aside>

Tailwind classes are the canonical styling API. The element-level attributes documented above (`bg`, `border-radius`,
`align-items`, etc.) exist as the underlying primitives — use them when building elements fluently in PHP. In Blade,
prefer classes.

</aside>

