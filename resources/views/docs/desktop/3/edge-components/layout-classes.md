---
title: Layout Classes
order: 10
---

## Introduction

You lay out and style elements with Tailwind classes in their `class` attribute, as you would on the web. SuperNative Desktop reads the classes when your screen renders and draws them with native views:

@verbatim
```blade
<native:column class="p-6 gap-2 bg-white dark:bg-zinc-900 rounded-xl">
    <native:text class="text-xl font-semibold">Invoices</native:text>
    <native:text class="text-sm text-zinc-500">12 waiting for payment</native:text>
</native:column>
```
@endverbatim

The classes use Tailwind's spacing scale, where one step is 4 points, so `p-4` is 16 points. A number in brackets is in points: `w-[240]`, `p-[10]`, `text-[15]`.

If `APP_DEBUG` is on, a class that is not known is written to your log, together with the view it is in.

## Spacing

| Classes | What they set |
|---|---|
| `p-*`, `px-*`, `py-*`, `pt-*`, `pr-*`, `pb-*`, `pl-*` | Padding inside the element |
| `m-*`, `mx-*`, `my-*`, `mt-*`, `mr-*`, `mb-*`, `ml-*` | Margin around the element. A margin may be negative: `-mt-2` |
| `gap-*` | The space between the children of a column, a row, a scroll view or a lazy grid |

## Size

`w-*` and `h-*` give an element a size from the scale, such as `w-64`, or in points, such as `h-[120]`. `w-full` and `h-full` take all the room the parent gives.

`flex-1` (or `grow`) on a child of a row or a column takes the room that is left along that line. Several children with `flex-1` share it equally, which is how you split a row in two:

@verbatim
```blade
<native:row class="w-full gap-4">
    <native:column class="flex-1">...</native:column>
    <native:column class="flex-1">...</native:column>
</native:row>
```
@endverbatim

A fraction such as `w-1/2`, or a percentage such as `w-[50%]`, takes the full width on desktop, so use `flex-1` for shares of a line.

## Alignment

`items-start`, `items-center` and `items-end` align the children across the line: horizontally in a column, vertically in a row. `justify-start`, `justify-center`, `justify-end`, `justify-between`, `justify-around` and `justify-evenly` place them along it.

The `justify-*` classes divide the room a container has to spare, so the container needs room of its own: give a row `w-full` or `flex-1`, and a column `h-full` or `flex-1`.

@verbatim
```blade
<native:row class="w-full items-center justify-between px-4 py-2">
    <native:text class="font-semibold">Inbox</native:text>
    <native:button size="sm" @press="compose">New</native:button>
</native:row>
```
@endverbatim

A [stack](layout#stack) has no line, so `items-*` places its layers instead.

`flex-row` and `flex-col` set the direction of a [pressable](buttons#pressable) and of a [gesture area](gestures#gesture-area). A column and a row keep their own direction.

## Colors

`bg-*` sets the background, `text-*` the color of text and icons, and `border-*` the color of a border. Each takes a name of Tailwind's palette (`slate`, `gray`, `zinc`, `neutral`, `stone`, `red`, `orange`, `amber`, `yellow`, `lime`, `green`, `emerald`, `teal`, `cyan`, `sky`, `blue`, `indigo`, `violet`, `purple`, `fuchsia`, `pink` and `rose`, with shades from 50 to 950), `white`, `black`, `transparent`, or a hex value in brackets:

@verbatim
```blade
<native:column class="bg-indigo-50 border border-indigo-200 dark:bg-[#1E1B4B]">
    ...
</native:column>
```
@endverbatim

A slash sets the opacity of the color alone: `bg-indigo-500/20`.

## Borders and corners

| Classes | What they set |
|---|---|
| `border`, `border-0`, `border-2`, `border-4`, `border-8`, `border-[1.5]` | The width of the border, in points. `border` is 1 |
| `rounded`, `rounded-none`, `rounded-sm`, `rounded-md`, `rounded-lg`, `rounded-xl`, `rounded-2xl`, `rounded-3xl`, `rounded-full`, `rounded-[10]` | The radius of the corners |
| `opacity-*` | The opacity of the element and what is in it: `opacity-50` |

An element with rounded corners clips its children to them. Desktop draws one border width and one radius all around an element. A border on one side, such as `border-b`, is drawn on every side, and a radius on some corners, such as `rounded-t-lg`, rounds none of them. A [text input](text-inputs#the-box-of-an-input) is the exception: it draws each side and each corner as its classes say.

## Text

| Classes | What they set |
|---|---|
| `text-xs`, `text-sm`, `text-base`, `text-lg`, `text-xl`, `text-2xl` to `text-9xl`, `text-[15]` | The size of the text. Without one, text is 14 points |
| `font-thin`, `font-light`, `font-normal`, `font-medium`, `font-semibold`, `font-bold`, `font-extrabold` | The weight |
| `font-sans`, `font-serif`, `font-mono` | The system's typeface of that kind |
| `italic`, `not-italic` | The style |
| `text-left`, `text-center`, `text-right` | How lines of text align |

[Text and Images](text-and-images#text) shows how to use a font of your own.

## Images

`object-contain` scales an image to fit its frame, which is the default. `object-cover` and `object-fill` scale it to fill the frame and crop the rest. `object-none` draws as `object-contain`.

## Showing and hiding

`hidden` takes an element out of the layout, and `flex`, `block` or `grid` puts it back. With the `dark:` prefix you may swap two elements by the appearance, which is how you show a logo for each:

@verbatim
```blade
<native:image class="dark:hidden" src="img/logo-black.png" />
<native:image class="hidden dark:flex" src="img/logo-white.png" />
```
@endverbatim

An element with the `hidden` attribute stays hidden in either appearance.

## The dark appearance

The `dark:` prefix applies a class when the app is in the dark appearance, and the element follows the appearance as it changes. It works on the background, text and border colors and on the classes for showing and hiding.

## Platform prefixes

A view that a phone and a desktop share may set a class for one platform: `macos:` applies on macOS, and `ios:` and `android:` apply on those platforms only. A desktop skips a class for another platform without logging it.

@verbatim
```blade
<native:column class="p-4 macos:p-6">
    ...
</native:column>
```
@endverbatim

## Under a hidden title bar

A window may hide its title bar and run your screen up to its top edge. The `safe-area-top` class keeps an element's content clear of the window's buttons there. See [Appearance](../windows/appearance).

## What desktop ignores

Desktop reads these classes and draws nothing for them. They raise no error, so a view that a phone shares keeps working:

| Classes | |
|---|---|
| `shadow-*`, `glow-*`, `blur-*`, `glass`, `bg-gradient-to-*`, `bg-linear-to-*`, `from-*`, `via-*`, `to-*` | Shadows, glows, blurs, glass and gradients |
| `border-dashed`, `border-dotted` | A border is drawn solid |
| `min-w-*`, `max-w-*`, `min-h-*`, `max-h-*`, `aspect-*` | Use `w-*` and `h-*` |
| `absolute`, `relative`, `inset-*`, `top-*`, `right-*`, `bottom-*`, `left-*` | Use a [stack](layout#stack) to lay one element over another |
| `self-*`, `flex-wrap`, `shrink`, `items-stretch` | `items-stretch` aligns as `items-start` |
| `sm:`, `md:`, `lg:`, `xl:` and `2xl:` | A class with a breakpoint prefix |
| `underline`, `line-through`, `uppercase`, `lowercase`, `capitalize`, `tracking-*`, `leading-*`, `text-outline`, `select-text` | |
| `font-rounded` | Text is drawn in the system's sans |
