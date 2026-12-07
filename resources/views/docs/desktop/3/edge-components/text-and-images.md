---
title: Text and Images
order: 30
---

Text, images, icons and badges show content and take no input of their own. Each of them may answer a click with `@press`, as any element does:

@verbatim
```blade
<native:row class="items-center gap-3">
    <native:image
        src="img/avatar.png"
        class="w-10 h-10 rounded-full"
        alt="Ada Lovelace"
    />

    <native:column>
        <native:text class="font-semibold">Ada Lovelace</native:text>
        <native:text class="text-sm text-zinc-500">
            {{ $unread }} unread messages
        </native:text>
    </native:column>

    <native:badge :count="$unread" />
</native:row>
```
@endverbatim

## Text

<x-docs.element-shot name="text-images" alt="An image beside text in several sizes and weights, icons and a count badge, as macOS draws them" />

The text goes between the tags. It wraps onto as many lines as it needs, and its classes set its size, weight, typeface, color and alignment:

@verbatim
```blade
<native:text class="text-2xl font-bold">Welcome back</native:text>
<native:text class="text-sm text-zinc-500 dark:text-zinc-400">
    Last synced {{ $syncedAt->diffForHumans() }}
</native:text>
<native:text class="font-mono text-center">{{ $licenseKey }}</native:text>
```
@endverbatim

Without classes, text is 14 points in the system font, in the system's text color, which follows the light and the dark appearance. The classes are listed in [Layout Classes](layout-classes#text).

### Fonts of your own

If you would like to use a font of your own, put its `.ttf`, `.otf` or `.ttc` file in your app's `resources/fonts` folder and name it, without the extension, in the `font` attribute:

@verbatim
```blade
<native:text font="Inter-SemiBold" class="text-lg">Quarterly report</native:text>
```
@endverbatim

A name that has no file draws in the system font, and is written to the log once. A [button](buttons) and a [text input](text-inputs) take a `font` as well.

### Animating a change

When a value in a text changes, `content-transition` animates the change in place. `numeric` rolls the digits, up as the number grows and down as it shrinks, which suits a counter or a timer. `opacity` crossfades the old text into the new, and `interpolate` blends the shapes of the letters:

@verbatim
```blade
<native:text class="text-4xl font-semibold" content-transition="numeric">
    {{ $count }}
</native:text>
```
@endverbatim

## Images

An image shows the file or the address in its `src`. Give it a size with classes, and `rounded-*` to clip its corners:

@verbatim
```blade
<native:image src="img/cover.jpg" class="w-full h-48 rounded-lg" fit="cover" />
```
@endverbatim

The `src` may be:

| Source | Example |
|---|---|
| A path in your app's `public` folder | `img/logo.png` |
| An absolute path | `:src="storage_path('app/avatars/ada.png')"` |
| A `file://` address | `file:///Users/ada/Pictures/cat.jpg` |
| A web address | `https://example.com/photo.jpg` |
| A base64 `data:` URI | `data:image/png;base64,iVBORw0K...` |

An image from the web shows a small spinner while it loads. An image that cannot be drawn takes its place in the layout and draws nothing, and its `src` is written to the log once, with the reason.

`fit` says how the image fills its frame. `contain`, the default, scales the whole image into the frame. `cover` and `fill` scale it to fill the frame and crop what does not fit. The `object-contain` and `object-cover` classes do the same.

`alt` is what VoiceOver reads for the image.

To show one image in the light appearance and another in the dark, give each a display class. See [Showing and hiding](layout-classes#showing-and-hiding).

## Icons

An icon draws a symbol by its `name`. You may use the name of a Material icon, such as `home`, `settings`, `search` or `arrow_back`, and desktop draws the SF Symbol that matches it. A name with a dot, such as `car.side.fill`, is an SF Symbol of its own:

@verbatim
```blade
<native:icon name="settings" />
<native:icon name="star" :size="32" class="text-amber-500" />
<native:icon name="delete" ios="trash" a11y-label="Delete" @press="delete" />
```
@endverbatim

`:size` is the width and height of the icon in points, 24 by default. A `text-*` class or a `color` attribute colors it, and `dark:text-*` colors it in the dark. `ios` names an SF Symbol, which desktop uses in place of `name` when you give both.

A name that matches no symbol draws a dashed question mark, and the name is written to the log once.

VoiceOver skips an icon, unless the icon has an `a11y-label` or a `@press`. An icon that answers a click is read as a button, so give it an `a11y-label`.

## Badges

A badge is a small pill with a count or a word, for unread messages or a status:

@verbatim
```blade
<native:badge :count="$unread" />
<native:badge label="New" variant="accent" />
<native:badge label="Paid" variant="success" />
```
@endverbatim

A count above 99 shows as `99+`. `label` shows a word in place of the count. The `variant` colors the badge: red by default, the system's accent color with `primary` or `accent`, and green with `success`. A `bg-*` class paints a background of your own in place of the variant's.

## What desktop ignores

Desktop draws nothing for these. They raise no error:

| Element | Attribute |
|---|---|
| `text` | `max-lines`, `min-scale`, `underline`, `line-through`, `text-transform`, `letter-spacing`, `line-height`, and the classes for them |
| `text` | A `<native:text>` inside another. The outer text then draws nothing, so give each style a text of its own, side by side in a row |
| `icon` | `android`, which is the name for Android |
