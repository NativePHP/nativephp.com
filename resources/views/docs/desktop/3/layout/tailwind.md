---
title: Tailwind
order: 10
---

You style and lay out elements with Tailwind classes in their `class` attribute, as you would on the web. SuperNative Desktop reads the classes when your component renders and draws them with native views:

@verbatim
```blade
<native:column class="p-6 gap-2 rounded-xl bg-white shadow-sm dark:bg-zinc-900">
    <native:text class="text-xl font-semibold">Invoices</native:text>
    <native:text class="text-sm text-zinc-500">12 waiting for payment</native:text>
</native:column>
```
@endverbatim

The classes use Tailwind's spacing scale, where one step is 4 points, so `p-4` is 16 points. A number in brackets is in points: `w-[240]`, `p-[10]`, `text-[15]`.

When `APP_DEBUG` is on, a class that desktop does not know is written to your log, with the view it is in.

## Layout

These classes show and hide an element, pin it to its parent's edges, and set its proportions.

| Class | What it does |
|---|---|
| `hidden` | Takes the element out of the layout |
| `flex`, `inline-flex`, `block`, `inline-block`, `grid` | Shows a hidden element again, as in `hidden md:flex` |
| `relative` | Keeps the element in the layout of its parent, the default |
| `absolute` | Lifts the element out of the layout and pins it to its parent's edges |
| `top-*`, `right-*`, `bottom-*`, `left-*` | The distance from that edge of the parent: `top-2`, `-right-1`, `left-[6]` |
| `inset-*`, `inset-x-*`, `inset-y-*` | The distance from every edge, from the left and right, or from the top and bottom |
| `aspect-square`, `aspect-video`, `aspect-[4/3]` | The ratio of width to height |
| `safe-area-top`, `safe-area` | Keeps the content clear of the window's buttons under a [hidden title bar](../windows/appearance#under-a-hidden-title-bar). A Mac window has no inset at the bottom, so `safe-area-bottom` adds nothing |

### Pinning an element

An `absolute` element is always placed against its parent, so the parent needs no `relative`. Pinned to two opposite edges, the element stretches between them:

<x-docs.tailwind.position />

@verbatim
```blade
<native:column class="p-3 rounded-lg bg-zinc-100">
    <native:icon name="mail" />
    <native:badge :count="$unread" class="absolute -top-1 -right-1" />
</native:column>
```
@endverbatim

### Fitting an image

The `object-*` classes set how an [image](../edge-components/text-and-images#images) fills its frame:

| Class | What it does |
|---|---|
| `object-contain` | Scales the image to fit inside the frame and centers it, the default |
| `object-cover` | Scales it to fill the frame, and crops what does not fit |
| `object-fill` | Stretches it to the frame's width and height |
| `object-none` | Draws it at its original size in the middle of the frame, and crops what does not fit |
| `object-scale-down` | The same as `object-contain` |

<x-docs.tailwind.object-fit />

## Flexbox and grid

A column places its children from top to bottom and a row from left to right, as a flex container does on the web. These classes size, align and space the children.

| Class | What it does |
|---|---|
| `flex-row`, `flex-col` | Lays the children out in a row or in a column |
| `flex-row-reverse`, `flex-col-reverse` | The same, from the end of the line |
| `flex-1` | Takes the room left on the line, shared equally with the other `flex-1` children |
| `grow`, `grow-0` | Lets the element grow into the room left on the line, or not. `flex-grow` and `flex-grow-0` are the same |
| `shrink`, `shrink-0` | Lets the element shrink when the line is short of room, or keeps its size. `flex-shrink` and `flex-shrink-0` are the same |
| `flex-wrap`, `flex-nowrap` | Lets the children of a row run onto more lines, or keeps them on one |
| `items-stretch`, `items-start`, `items-center`, `items-end` | Aligns the children across the line. `items-stretch` is the default |
| `self-stretch`, `self-start`, `self-center`, `self-end` | Aligns one child across the line, whatever its parent's `items-*` |
| `justify-start`, `justify-center`, `justify-end`, `justify-between`, `justify-around`, `justify-evenly` | Places the children along the line |
| `gap-*`, `gap-[6]` | The space between the children |
| `grid-cols-*` | The number of columns of a [lazy grid](../edge-components/lists#grids): `grid-cols-4` |

`flex-row` turns a column into a row, which is how a [breakpoint](#breakpoints) puts a stacked layout side by side: `md:flex-row`. `flex-row` and `flex-col` also set the direction of a [pressable](../edge-components/buttons#pressable), a [gesture area](../edge-components/gestures#gesture-area) and a [split view](split-views-and-sidebars#stacking-and-nesting).

`flex-row-reverse` and `flex-col-reverse` run the line from its end, as in a browser, so `justify-start` puts the children there. The keyboard and VoiceOver still go through the children in the order you wrote them.

### Sharing a line

`flex-1` on the children of a row splits the row between them. `shrink-0` keeps an element's size when the rest of the line is squeezed, such as an icon beside a long title:

@verbatim
```blade
<native:row class="w-full gap-4">
    <native:column class="flex-1">...</native:column>
    <native:column class="flex-1">...</native:column>
</native:row>
```
@endverbatim

As on the web, a size such as `w-64` is where an element starts: it shrinks when the line is short of room, down to its `min-w-*` if it has one. No element is made narrower than what it holds, one with `flex-1` included, so a row that is too narrow for all of its content runs past its end rather than drawing one child over the next. Add `shrink-0` to keep a size, as for a sidebar of a set width. `max-w-*` caps any size. A slider, a text input, a list, a scroll view and a web view take the rest of a row only when you give them `flex-1`.

### Aligning children

`items-*` aligns the children across the line: horizontally in a column, vertically in a row. Without an `items-*` class, the children stretch across the line, as on the web: to the width of a column and to the height of a row. A child with a fixed size across the line keeps it. A control the system draws at a fixed height, such as a button, a toggle, a select or a slider, keeps its height and sits centred in the row. `justify-*` places the children along the line, in the room the container has to spare:

<x-docs.tailwind.justify />

@verbatim
```blade
<native:row class="items-center justify-between px-4 py-2">
    <native:text class="font-semibold">Inbox</native:text>
    <native:button size="sm" @press="compose">New</native:button>
</native:row>
```
@endverbatim

A row in a column stretches to the column's width, so it has room to spare. A column needs `h-full` or `flex-1` before `justify-*` can place its children. A [stack](stacks#stack) has no line, so `items-*` places its layers instead.

### Wrapping

`flex-wrap` lets a row run onto more lines when its children do not fit. Only a row wraps:

<x-docs.tailwind.wrap />

@verbatim
```blade
<native:row class="flex-wrap gap-2">
    @foreach ($tags as $tag)
        <native:text class="px-2.5 py-1 rounded-full bg-violet-100 text-xs text-violet-700">
            {{ $tag }}
        </native:text>
    @endforeach
</native:row>
```
@endverbatim

## Spacing

Padding is the space inside an element, and margin the space around it. Both take the spacing scale, or points in brackets: `p-[10]`.

| Class | What it does |
|---|---|
| `p-*` | Padding on every side |
| `px-*`, `py-*` | Padding on the left and right, or on the top and bottom |
| `pt-*`, `pr-*`, `pb-*`, `pl-*` | Padding on one side |
| `m-*`, `mx-*`, `my-*`, `mt-*`, `mr-*`, `mb-*`, `ml-*` | Margin, on the same sides. A margin may be negative: `-mt-2` |

<x-docs.tailwind.padding />

## Sizing

These classes set an element's width and height, and the limits on them.

| Class | What it does |
|---|---|
| `w-*`, `h-*` | A width or height from the scale: `w-64`, `h-px` |
| `w-[240]`, `h-[120]` | A width or height in points |
| `w-full`, `h-full` | All the room the parent gives |
| `w-1/2`, `w-1/3`, `w-2/3`, `w-1/4` to `w-3/4`, `w-1/5` to `w-4/5`, `w-1/6`, `w-5/6` | A share of the parent's width |
| `h-1/2` and the same fractions of the height | A share of the parent's height |
| `w-[40%]`, `h-[40%]` | A percentage of the parent's width or height |
| `min-w-*`, `max-w-*`, `min-h-*`, `max-h-*` | The smallest or largest size, from the scale or in points: `max-h-96`, `min-w-[200]`. `max-w-none` lifts the limit |
| `max-w-md`, `min-w-xs` | Tailwind's container sizes, from `3xs` (256 points) to `7xl` (1280 points) |

As in a browser, a share of the height needs a parent with a height of its own. In a column that is only as tall as what it holds, the child is as tall as its own content. A `min-*` or `max-*` class takes no fraction.

A form with `w-full max-w-sm` fills a narrow window and stops at 384 points in a wide one:

@verbatim
```blade
<native:column class="h-full items-center justify-center p-6">
    <native:column class="w-full max-w-sm gap-3">
        ...
    </native:column>
</native:column>
```
@endverbatim

## Colors

`bg-*` sets the background, `text-*` the color of text and icons, and `border-*` the color of a border. Each takes a color in one of these forms:

| Class | Color |
|---|---|
| `bg-indigo-500` | A color of Tailwind's palette: `slate`, `gray`, `zinc`, `neutral`, `stone`, `red`, `orange`, `amber`, `yellow`, `lime`, `green`, `emerald`, `teal`, `cyan`, `sky`, `blue`, `indigo`, `violet`, `purple`, `fuchsia`, `pink` or `rose`, with a shade from `50` to `950` |
| `bg-white`, `bg-black`, `bg-transparent` | White, black, or none |
| `bg-[#1E1B4B]` | A hex value |
| `bg-indigo-500/20`, `bg-[#1E1B4B]/50` | The color at an opacity, from 0 to 100 |

The same forms color the [lines between children](#lines-between-children) and the stops of a [gradient](#backgrounds).

## Typography

These classes style text. Without a size class, text is 14 points, the size of text on a Mac, where the web's default is 16.

| Class | What it does |
|---|---|
| `text-xs`, `text-sm`, `text-base`, `text-lg`, `text-xl`, `text-2xl` to `text-9xl`, `text-[15]` | The size |
| `font-thin`, `font-light`, `font-normal`, `font-medium`, `font-semibold`, `font-bold`, `font-extrabold` | The weight |
| `font-sans`, `font-serif`, `font-mono`, `font-rounded` | The system's typeface of that kind. `font-rounded` is SF Pro Rounded |
| `italic`, `not-italic` | The slant |
| `underline`, `line-through`, `no-underline` | A line under or through the text, or neither |
| `uppercase`, `lowercase`, `capitalize`, `normal-case` | The case of the letters |
| `tracking-tighter`, `tracking-tight`, `tracking-normal`, `tracking-wide`, `tracking-wider`, `tracking-widest` | The space between the letters |
| `leading-none`, `leading-tight`, `leading-snug`, `leading-normal`, `leading-relaxed`, `leading-loose`, `leading-[1.4]` | The height of a line, as a multiple of the size. `leading-[24px]` sets it in points |
| `text-left`, `text-center`, `text-right` | How the lines align |
| `text-zinc-500`, `text-[#71717A]` | The color, from the [colors](#colors) |
| `text-outline`, `text-outline-2`, `text-outline-[1.5]` | Draws the letters as outlines of that width, in the text's color. `text-outline` is 1. On macOS 14 the letters are filled |
| `whitespace-normal`, `whitespace-pre-line`, `whitespace-pre-wrap` | How the text keeps its spaces and line breaks, as on the web. `whitespace-normal`, the default, joins them into single spaces |
| `select-text`, `select-none` | Lets the user select the text in the element and the elements in it, or not |

`tracking-*` sets the space between the letters as a share of the size, so it scales with the text:

<x-docs.tailwind.tracking />

### Styling part of a line

To style part of a line, put that part in a `<native:text>` inside the line's text:

@verbatim
```blade
<native:text class="text-zinc-600">
    Due <native:text class="font-semibold text-red-600">Friday</native:text>, in 3 days
</native:text>
```
@endverbatim

A part may answer a click with a `@press`, such as a link in a sentence:

@verbatim
```blade
<native:text>
    Read the <native:text class="underline text-indigo-600" @press="openTerms">terms</native:text> before you continue.
</native:text>
```
@endverbatim

[Text and Images](../edge-components/text-and-images#fonts-of-your-own) shows how to use a custom font.

## Backgrounds

`bg-*` paints the background in one color, and the gradient classes in several.

| Class | What it does |
|---|---|
| `bg-*` | The background color, from the [colors](#colors) |
| `bg-linear-to-t`, `bg-linear-to-r`, `bg-linear-to-b`, `bg-linear-to-l` | A gradient toward that side |
| `bg-linear-to-tr`, `bg-linear-to-br`, `bg-linear-to-bl`, `bg-linear-to-tl` | A gradient toward that corner |
| `from-*`, `via-*`, `to-*` | The first, middle and last color of the gradient |

A gradient needs a direction and at least two colors. `bg-gradient-to-*`, Tailwind 3's name for `bg-linear-to-*`, works too:

<x-docs.tailwind.gradients />

@verbatim
```blade
<native:column class="p-6 rounded-xl bg-linear-to-br from-indigo-500 via-fuchsia-500 to-pink-400">
    <native:text class="text-xl font-semibold text-white">Pro plan</native:text>
</native:column>
```
@endverbatim

## Borders

A border needs a color as well as a width. `border` alone draws nothing, and `border border-zinc-200` draws a line all around.

| Class | What it does |
|---|---|
| `border`, `border-0`, `border-2`, `border-4`, `border-8`, `border-[1.5]` | The width on every side, in points. `border` is 1 |
| `border-t`, `border-r`, `border-b`, `border-l` | The width on one side, with the same sizes: `border-b`, `border-l-4`, `border-t-[3]` |
| `border-x`, `border-y` | The width on the left and right, or on the top and bottom |
| `border-zinc-200`, `border-[#E4E4E7]` | The color, from the [colors](#colors) |
| `border-solid`, `border-dashed`, `border-dotted` | A solid, dashed or dotted line |
| `rounded`, `rounded-none`, `rounded-sm`, `rounded-md`, `rounded-lg`, `rounded-xl`, `rounded-2xl`, `rounded-3xl`, `rounded-full`, `rounded-[10]` | The radius of every corner. `rounded` is 4 |
| `rounded-t-*`, `rounded-r-*`, `rounded-b-*`, `rounded-l-*` | The radius of the two corners of one side: `rounded-t-xl` |
| `rounded-tl-*`, `rounded-tr-*`, `rounded-br-*`, `rounded-bl-*` | The radius of one corner: `rounded-br-none` |

<x-docs.tailwind.borders />

A class for some of the corners wins over `rounded-*` in any order, so `rounded-2xl rounded-br-none` squares one corner.

### Clipping to the corners

A column, a row, a stack or a pressable with rounded corners lets what it holds show past them, as a box does in a browser. That is how a badge [pinned](#pinning-an-element) to a corner sticks out of it. If you would like a box to cut what it holds to its corners, add `overflow-hidden`:

@verbatim
```blade
<native:column class="rounded-2xl overflow-hidden bg-white">
    <native:image src="img/cover.jpg" class="w-full h-40" fit="cover" />
    <native:text class="p-4 font-semibold">{{ $post->title }}</native:text>
</native:column>
```
@endverbatim

An image is always cut to its own rounded corners, and a [scroll view](scroll-views) always cuts what it holds to its frame. iOS cuts every rounded box to its corners, so a view you share with a phone may need `overflow-hidden` on the Mac.

### Lines between children

`divide-y` on a column draws a line between its children, and `divide-x` does the same in a row:

@verbatim
```blade
<native:column class="divide-y divide-zinc-200">
    @foreach ($invoice->lines as $line)
        <native:text>{{ $line->description }}</native:text>
    @endforeach
</native:column>
```
@endverbatim

| Class | What it does |
|---|---|
| `divide-x`, `divide-x-0`, `divide-x-2`, `divide-x-4`, `divide-x-8`, `divide-x-[1.5]` | The thickness of the lines in a row, in points. `divide-x` is 1, and `divide-x-0` draws none |
| `divide-y`, `divide-y-0`, `divide-y-2`, `divide-y-4`, `divide-y-8`, `divide-y-[1.5]` | The same, in a column |
| `divide-zinc-200`, `divide-indigo-500/20`, `divide-[#E4E4E7]` | The color of the lines, from the [colors](#colors) |

Without a color, the lines have the system's separator color, as a [divider](stacks#divider) does. In a [split view](split-views-and-sidebars#dividers), the same classes style the dividers the user drags.

### Scroll snapping

The snap classes make a [scroll view](scroll-views#snapping) come to rest at its children:

| Class | What it does |
|---|---|
| `snap-x`, `snap-y` | On a scroll view, snaps as it scrolls sideways, or down |
| `snap-mandatory`, `snap-proximity` | On a scroll view, always comes to rest at a child, or only near one. `snap-proximity` is the default |
| `snap-start`, `snap-center`, `snap-end` | On a child, the edge of the child that lines up with the scroll view |

## Effects

These classes give an element a shadow, an opacity, a blur, a glow or glass.

| Class | What it does |
|---|---|
| `shadow-sm`, `shadow`, `shadow-md`, `shadow-lg`, `shadow-xl`, `shadow-2xl`, `shadow-none` | A shadow under the element |
| `opacity-0` to `opacity-100`, `opacity-[0.35]` | The opacity of the element and what is in it |
| `blur`, `blur-none`, `blur-sm`, `blur-md`, `blur-lg`, `blur-xl`, `blur-2xl`, `blur-3xl`, `blur-[64]` | Blurs the element and what is in it |
| `glow-indigo`, `glow-emerald`, `glow-rose` | A soft glow of that color around the element. `-sm`, `-md` or `-lg` sets its size: `glow-indigo-lg` |
| `glass` | A glass background: Liquid Glass on macOS 26, a translucent material on earlier versions. A button with `glass` is the glass button of macOS 26, and keeps its usual look on earlier versions |
| `glass:clear`, `glass:interactive`, `glass:prominent` | Clearer glass, glass that reacts to the pointer, or a button's prominent glass style. They combine: `glass:clear:interactive` |
| `glass/80` | The glass at an opacity, with the content kept opaque |

<x-docs.tailwind.shadows />

## Dark mode

The `dark:` prefix applies a class in the dark appearance. It works on background, text, border and divider colors, on `opacity-*`, and on the classes that show and hide an element:

@verbatim
```blade
<native:column class="p-6 bg-white border border-zinc-200 dark:bg-zinc-900 dark:border-zinc-800">
    <native:text class="text-zinc-900 dark:text-white">Settings</native:text>
    <native:text class="text-sm text-zinc-500 dark:text-zinc-400">Saved a minute ago</native:text>
</native:column>
```
@endverbatim

`dark:opacity-0` hides an element in dark mode and keeps its place, where `dark:hidden` takes it out of the layout.

When the user switches macOS between light and dark, the window changes at once, without running your PHP. [Styling](../components/styling#dark-mode) shows how to keep your app in one appearance.

## Hover and pressed

A `hover:` class styles an element while the pointer is over it, and an `active:` class while the user holds the mouse button down on it, as on the web:

@verbatim
```blade
<native:pressable
    class="p-3 rounded-lg bg-white hover:bg-zinc-100 active:bg-zinc-200 dark:bg-zinc-900 dark:hover:bg-zinc-800 dark:active:bg-zinc-700 cursor-pointer"
    @press="open"
>
    <native:text>Open</native:text>
</native:pressable>
```
@endverbatim

Both take a background, the text color, a border, the corners, opacity and a shadow. You may write them before or after `dark:`, and in the dark a `hover:` color applies unless you give a `dark:hover:` one. A control that draws its own box, such as a button, takes from `hover:` only what it takes from its other classes.

The pressed look goes when the user drags the pointer off the element, and comes back if it returns before the button is let go. When `hover:` and `active:` set the same class, `active:` wins. Space and Return flash the pressed look, as on a Mac button, and a disabled element shows neither look.

A [pressable](../edge-components/buttons#pressable) shrinks a little while it is pressed, unless it has an `active:` class. Once a press starts dragging a [sort item](../edge-components/drag-and-drop#styling-a-drag), its `dragging:` look takes over.

A breakpoint in front of `hover:` or `active:`, such as `md:hover:bg-zinc-100`, is not supported, and neither are `group-hover:` and `group-active:`.

## Cursors

A `cursor-*` class sets the cursor over an element, in its padding too but not in its margin:

@verbatim
```blade
<native:text class="underline text-indigo-600 cursor-pointer" @press="openTerms">Terms</native:text>
```
@endverbatim

A disabled element shows the arrow, unless its class is `cursor-not-allowed`. A breakpoint in front of a `cursor-*` class, such as `md:cursor-pointer`, is not supported. Each class shows this cursor of the Mac:

| Class | What the Mac shows |
|---|---|
| `cursor-auto`, `cursor-default` | The arrow |
| `cursor-pointer` | The pointing hand |
| `cursor-text` | The I-beam |
| `cursor-vertical-text` | The I-beam for vertical text |
| `cursor-crosshair`, `cursor-cell` | The crosshair |
| `cursor-grab`, `cursor-move`, `cursor-all-scroll` | The open hand |
| `cursor-grabbing` | The closed hand |
| `cursor-not-allowed`, `cursor-no-drop` | The arrow with a crossed-out circle |
| `cursor-copy` | The arrow with a plus, as for a drag that copies |
| `cursor-alias` | The arrow with a small curved arrow, as for a drag that makes an alias |
| `cursor-context-menu` | The arrow with a small menu |
| `cursor-none` | Nothing: the pointer is hidden while it is over the element |
| `cursor-zoom-in`, `cursor-zoom-out` | The magnifying glass with a plus or a minus. The arrow before macOS 15 |
| `cursor-col-resize`, `cursor-ew-resize` | The left and right resize cursor |
| `cursor-row-resize`, `cursor-ns-resize` | The up and down resize cursor |
| `cursor-n-resize`, `cursor-e-resize`, `cursor-s-resize`, `cursor-w-resize` | The resize cursor of that edge |
| `cursor-ne-resize`, `cursor-nw-resize`, `cursor-se-resize`, `cursor-sw-resize`, `cursor-nesw-resize`, `cursor-nwse-resize` | The resize cursor of that corner. The arrow before macOS 15 |
| `cursor-wait`, `cursor-progress`, `cursor-help` | The arrow, as the Mac has no cursor for these |


## Breakpoints

A breakpoint prefix applies a class from a window width up, as on the web: a class without a prefix applies at every width, and `md:flex-row` takes over from 768 points. Desktop measures the width of the window the element is in, a sidebar included, and redraws as the user resizes it, without running your PHP.

| Prefix | From a window width of |
|---|---|
| `sm:` | 640 points |
| `md:` | 768 points |
| `lg:` | 1024 points |
| `xl:` | 1280 points |
| `2xl:` | 1536 points |
| `medium:` | 600 points |
| `expanded:` | 840 points |

`medium:` and `expanded:` are the window size classes of Material Design.

<x-docs.tailwind.breakpoints />

@verbatim
```blade
<native:column class="gap-4 p-4 md:flex-row lg:p-8">
    <native:column class="md:flex-1">...</native:column>
    <native:column class="md:flex-1">...</native:column>
</native:column>
```
@endverbatim

A breakpoint combines with `dark:` in either order: `md:dark:bg-zinc-900`. Breakpoints apply from a width up only, so write `flex md:hidden` rather than `max-md:flex`.

## A collapsed sidebar

A class with `sidebar-collapsed:` applies while the [sidebar](split-views-and-sidebars#making-room-when-the-sidebar-collapses) of the window is collapsed. It takes the same classes as a breakpoint, and changes without running your PHP:

@verbatim
```blade
<native:row class="pl-3 sidebar-collapsed:pl-32">...</native:row>
```
@endverbatim

It wins over a breakpoint, and combines with one and with `dark:` in any order: `md:sidebar-collapsed:pl-36`, `sidebar-collapsed:dark:bg-zinc-900`. It works on the panes of the split view and on everything in them, except for the size of a pane. In full screen, where the window has no buttons, it applies too.

## Platform prefixes

A class with `macos:` applies on the Mac only, and one with `ios:` or `android:` on that platform only, so one view can serve all three: `p-4 macos:p-6`.

## Important classes

If you would like a class to win over the others, you may add Tailwind's important modifier to it, at the end as in `bg-red-500!`, or in front as in `!bg-red-500`. Behind a prefix it goes at the very end, as in `dark:bg-red-500!`, and Tailwind 3's form in front of the class works there too: `dark:!bg-red-500`.

An important class wins over every class for the same property that is not important, whether that class comes from `dark:`, a breakpoint or a state such as `dragging:`. So this pressable stays red in the dark as well:

@verbatim
```blade
<native:pressable class="p-3 rounded-lg bg-red-500! dark:bg-zinc-900" @press="remove">
    <native:text class="text-white">Remove</native:text>
</native:pressable>
```
@endverbatim

## Not supported

Desktop does not support these classes. They raise no error:

| Classes | |
|---|---|
| `flex-wrap-reverse` | Wraps as `flex-wrap` |
| `gap-x-*`, `gap-y-*` | Use `gap-*` |
| `max-w-full`, `min-w-full`, `max-w-screen` | Use `w-full` |
| `dark:` on any other class, such as `dark:text-lg`, `dark:font-bold`, `dark:border-2`, `dark:shadow-lg` or `dark:from-*` | [Dark mode](#dark-mode) lists the classes it works on |
| `dark:text-*` on a button | A button ignores it |
| `leading-*` on a button or an input | macOS sets the height of a line in a control |
| `focus:`, `group-hover:`, `group-active:` and the other state prefixes | [`hover:` and `active:`](#hover-and-pressed) work, and so do `dragging:` and `drag-over:` on [a drag](../edge-components/drag-and-drop#styling-a-drag) |
| A breakpoint or `sidebar-collapsed:` in front of `hover:`, `active:` or `cursor-*`, such as `md:hover:bg-zinc-100` | Give the class without that prefix |
| `bg-theme-*`, `text-theme-*`, `border-theme-*` | Mobile's theme colors. Desktop has no theme to take them from |
