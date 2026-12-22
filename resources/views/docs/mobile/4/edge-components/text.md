---
title: Text
order: 420
---

## Overview

Displays text content using platform-native typography. Text content goes between the opening and closing tags, or
in the `text` attribute of a self-closing tag.

@verbatim
```blade
<native:text class="text-lg font-bold text-theme-on-surface">
    Hello, world!
</native:text>

<native:text text="Hello, world!" class="text-lg font-bold text-theme-on-surface" />
```
@endverbatim

## Props

All [shared layout and style attributes](layout) are supported, plus:

- `text` - The text to show, in place of slot content. When the tag has both, the slot wins (optional, string)
- `font-size` - Text size in sp/pt (optional, float, default: `16`)
- `font-weight` - Weight 1-7 (optional, int, default: `3`):
    - `1` thin
    - `2` light
    - `3` regular (normal)
    - `4` medium
    - `5` semibold
    - `6` bold
    - `7` heavy (extrabold)

    Values outside 1-7 are clamped to the nearest supported weight.
- `color` - Text color as hex string (optional, default: the theme's text color, which follows dark mode). It can also
  [follow a shared value](../digging-deeper/native-motion#colors) <x-docs.version-badge since="4.10.2" /> <x-docs.version-badge package="mobile-ui" since="0.12.2" />
- `text-align` - Alignment: `left`, `center`, or `right` — a label, a `TextAlign` case, or the integer `0`/`1`/`2` (optional, default: `left`).
  `start` and `leading` also mean left, `end` and `trailing` right, `centre` and `middle` center
- `max-lines` - Maximum lines before truncating with ellipsis (optional, int)
- `min-scale` - Lets text that doesn't fit shrink, down to this fraction of its font size, before it truncates.
  Pair it with `max-lines="1"` to keep a value on one line. On Android, text with [inline runs](#inline-runs) keeps
  its size (optional, float `0`-`1`, default: `1`, which never shrinks)
- `font-style` - `0`=normal, `1`=italic (optional, int)
- `font-family` - Typeface: `0`=sans, `1`=serif, `2`=mono, `3`=rounded (optional, int). Rounded uses the iOS rounded
  system design; Android uses the default sans
- `underline` - Underline: `1`=on, `0`=off (optional, int)
- `line-through` - Strikethrough: `1`=on, `0`=off (optional, int)
- `text-transform` - Case: `0`=none, `1`=uppercase, `2`=lowercase, `3`=capitalize (optional, int). On iOS, capitalize
  also lowercases the rest of each word; Android only uppercases the first letter
- `letter-spacing` - Tracking in em relative to font size (optional, float)
- `line-height` - Line height as a multiple of the font size (optional, float). Same as `leading-*` — see [Line height](#line-height)
- `line-height-px` - Absolute line height in points. Wins over `line-height` (optional, float)
- `text-outline` - Draws the glyphs hollow, as an outline this many points wide in the text color. Nested runs
  inherit it; `0` turns it off (optional, float)
- `content-transition` - Animates changes to the text: `numeric`, `opacity` or `interpolate` (optional, string) — see
  [Animated text changes](#animated-text-changes)
- `font` - Custom font: a `resources/fonts/` file token or a config alias like `accent` (optional, string) — see [Custom fonts](#custom-fonts)

Line height can also be set with `leading-*` classes — see [Line height](#line-height). The camelCase spellings of
these attributes (`fontSize`, `maxLines`, …) work too. An attribute written on the tag beats a class that sets the
same thing.

<aside>

Put content between the tags, or use a self-closing tag with a `text` attribute: `<native:text :text="$title" />`.
Nested `<native:text>` elements are supported as [inline runs](#inline-runs); any other HTML tags in the slot are
stripped.

</aside>

## Custom fonts

Ship a font with your app and use it by name. Drop `.ttf`, `.otf`, or `.ttc` files
into your app's `resources/fonts/` directory, then reference one by its filename
(without the extension) with the `font` attribute:

@verbatim
```blade
<native:text font="RockSalt-Regular" class="text-2xl text-theme-on-surface">
    Custom heading
</native:text>
```
@endverbatim

So `resources/fonts/Inter-Bold.ttf` becomes `font="Inter-Bold"`. The build bundles
the files into the native project automatically — no configuration needed. On iOS
the font is registered and matched by its PostScript name; on Android it's loaded
from the app's assets. An unresolved name falls back to the system font on iOS. Android tries the `font-family`
class next, then the app [`default`](#font-aliases--the-app-wide-default) font, then the system font.

`font` also works on [`<native:button>`](button) and the [text inputs](text-input),
and is available fluently as `->font('Inter-Bold')`.

### Downloading from Google Fonts

<x-docs.version-badge package="mobile-ui" changed="0.4" />

The `native:font` command downloads a [Google Fonts](https://fonts.google.com)
family into `resources/fonts/` and registers it in your config — no API key
needed:

```bash
php artisan native:font
php artisan native:font "Rock Salt"
php artisan native:font Inter --default
```

Run bare, the command opens a searchable list of the whole catalog; pass a
family name (quoted when it contains spaces, matched case-insensitively) to
skip the search. Either way you then pick which styles to download from a
multiselect — Regular (400) is preselected — and the command handles one
family per run.

Files are named `<Family>-<Style>.ttf` (`Inter-Bold.ttf`, `Inter-BoldItalic.ttf`, …),
so the basename is ready to use as a `font` token. Every downloaded style is
also written to the `fonts` array in `config/native-ui.php` as an
[alias](#font-aliases--the-app-wide-default) — the command suggests a key per
style (`inter`, `inter-bold`, …) that you can rename at the prompt, and asks
whether one style should become the app-wide `default`. Google Fonts are
libre-licensed (OFL / Apache), so bundling them in your app is permitted.

- `--default` — make the downloaded font the app-wide `default` alias without asking
- `--force` <x-docs.version-badge package="mobile-ui" since="0.4" /> — overwrite files that already exist in `resources/fonts/` (and skip the `--reset` confirmation)
- `--reset` <x-docs.version-badge package="mobile-ui" since="0.4" /> — delete every font file in `resources/fonts/` and reset the config to `'default' => 'System'` (asks first)
- `--clear-cache` <x-docs.version-badge package="mobile-ui" since="0.4" /> — clear the cached catalog (the family list is cached for 24 hours)

Non-interactive runs (`--no-interaction`, CI) require the family argument,
download only Regular (400) — or the first listed style for families without
one — write the suggested alias keys as-is, and skip existing files unless
`--force` is passed.

<aside>

**Upgrading**: the old `--weights=…` / `--italic` flags and multi-family
arguments are gone. Run the command once per family and pick weights and
italics in the style multiselect instead.

</aside>

### Font aliases & the app-wide default

Give bundled fonts semantic names in `config/native-ui.php` and use the alias
anywhere a font token works — the `font` attribute, chrome `->font()` builders,
or a layout's `$font`:

```php
'fonts' => [
    'default' => 'Inter-Regular',      // the app-wide default font
    'accent'  => 'DynaPuff-Regular',
],
```

```blade
<native:text font="accent">Playful headline</native:text>
```

Alias names are yours to choose (`brand`, `heading`, …) — only `default` is
special: it applies everywhere — text, buttons, inputs, and navigation chrome —
without touching individual elements. Per-element `font` attributes and
explicit `font-serif` / `font-mono` classes still win over it. Swapping a font
app-wide becomes a one-line config change; blades keep their semantic names.
Each alias must point directly at a file token (no alias-to-alias chaining).

`native:font` <x-docs.version-badge package="mobile-ui" changed="0.4" /> maintains this array for you — every downloaded style gets an
entry, and the `--default` flag (or the prompt) sets `default`. Prefer aliases
over the older `font-family` theme token (which `fonts.default` supersedes when
both are set); `native:font --default` only falls back to writing `font-family`
when the config has no `fonts` block.

<aside>

Font size and weight still come from `text-*` / `font-*` classes (or `font-size` /
`font-weight`) and the theme — `font` only changes the typeface.

**Weights with custom fonts**: bundle each weight's file (`Inter-Regular`,
`Inter-Bold`, …, as `native:font` names them) and reference `Inter-Regular` or
the bare family name `Inter`. `font-*` classes then pick the matching file. A
variable font with a `wght` axis follows the weight too. A face that names its
own weight (`font="Inter-Bold"`) is drawn as-is. A lone static file with no
siblings can't change weight: Android fakes a bold, and iOS draws the file's
own weight.

</aside>

## Line height

Control the leading (line spacing) with Tailwind `leading-*` classes — unitless
multipliers of the font size:

- `leading-none` (1) · `leading-tight` (1.25) · `leading-snug` (1.375)
- `leading-normal` (1.5) · `leading-relaxed` (1.625) · `leading-loose` (2)

Arbitrary values are supported too: `leading-[1.4]` (multiplier) or `leading-[24px]`
(absolute).

@verbatim
```blade
<native:text class="text-base leading-relaxed text-theme-on-surface">
    A comfortably spaced paragraph that wraps across several lines with a little
    extra breathing room between them.
</native:text>
```
@endverbatim

Line height only affects multi-line text.

<aside>

On iOS, *increasing* leading (`relaxed`, `loose`, or a large `leading-[…px]`) is
exact; tightening below the font's natural line height (`none`, `tight`) is limited
by SwiftUI and may bottom out at the natural spacing. Android is exact both ways.

</aside>

## Text styling

Style text with Tailwind classes — these compose with `text-*` size and `font-*` weight:

- **Italic** — `italic`, `not-italic`
- **Decoration** — `underline`, `line-through`, `no-underline`. `underline` and
  `line-through` are independent flags, so they combine; `no-underline` clears both.
- **Transform** — `uppercase`, `lowercase`, `capitalize`, `normal-case`
- **Letter spacing (tracking)** — `tracking-tighter`, `tracking-tight`,
  `tracking-normal`, `tracking-wide`, `tracking-wider`, `tracking-widest` (in em,
  relative to the font size)
- **Font family** — `font-sans` (default), `font-serif`, `font-mono`, `font-rounded` (iOS rounded system design;
  Android keeps sans)
- **Outline** — `text-outline` (1pt), `text-outline-N` (N points), `text-outline-[1.5]`. Draws the glyphs hollow in
  the text color

@verbatim
```blade
<native:text class="text-lg font-semibold italic underline tracking-wide text-theme-on-surface">
    Styled with Tailwind
</native:text>
```
@endverbatim

## Whitespace

Whitespace in the slot or the `text` attribute collapses the way a browser collapses it: runs of spaces and line
breaks become one space, and the ends are trimmed. Change that with a `whitespace-*` class:

- `whitespace-normal` (default) — collapse and trim
- `whitespace-pre-line` — keep line breaks, collapse the spaces around them
- `whitespace-pre-wrap` — keep all whitespace as written

Nested runs inherit the mode of the closest ancestor that sets one. Text built with `Text::make()` is sent as
written.

@verbatim
```blade static
<native:text class="whitespace-pre-line text-theme-on-surface" :text="$address" />
```
@endverbatim

## Animated text changes

`content-transition` animates the text when its value changes, instead of swapping it:

- `numeric` — digits roll up as the number grows and down as it shrinks. iOS uses SwiftUI's numeric text transition;
  Android approximates it with a slide and fade. The direction only follows the value for plain numbers (`42`,
  `3.14`); other text still animates, without a direction
- `opacity` — crossfade on both platforms
- `interpolate` — iOS glyph interpolation; a crossfade on Android

The element needs a stable identity across renders, so give it a `native:key` inside loops.

@verbatim
```blade static
<native:text content-transition="numeric" class="text-4xl font-bold text-theme-on-surface">
    {{ $count }}
</native:text>
```
@endverbatim

## Inline runs

Nest `<native:text>` elements inside a `<native:text>` to style spans within a single paragraph. The nested runs
and the surrounding text compose into **one** attributed string that wraps together as a unit — each run carries
its own classes (weight, color, size):

@verbatim
```blade
<native:text class="text-base text-theme-on-surface">
    Use <native:text class="font-bold">bold</native:text> and
    <native:text class="text-theme-primary font-semibold">color</native:text> inline.
</native:text>
```
@endverbatim

Runs render in document order, so interleaved text and nested `<native:text>` stay in sequence. A `<native:text>`
with no nested runs behaves exactly like a plain string.

## Text selection

Text isn't selectable by default. Add `select-text` to make a subtree long-press-selectable (the native Copy
menu). It's container-scoped and inherited, so it covers every descendant — put it on a wrapping element to make a
whole region selectable. Use `select-none` to opt a nested subtree back out:

@verbatim
```blade
<native:column class="select-text">
    <native:text class="text-lg font-bold text-theme-on-surface">Selectable heading</native:text>
    <native:text class="text-base text-theme-on-surface">This body copy can be selected and copied.</native:text>

    <native:text class="select-none text-xs text-theme-on-surface-variant">Not selectable</native:text>
</native:column>
```
@endverbatim

<aside>

`select-text` / `select-none` work on **any** element, not just text — they scope selection for the whole
subtree. The programmatic equivalent is `->selectable()` / `->selectable(false)`.

</aside>

## Dark Mode

Use the `dark:` prefix with Tailwind classes. `dark:text-*` sets the color used in dark mode, and
`dark:text-{size}` the font size. Text has no `dark-color` attribute.

@verbatim
```blade
<native:text class="text-slate-900 dark:text-white text-lg">
    Adapts to dark mode
</native:text>
```
@endverbatim

## Examples

### Font weight scale

@verbatim
```blade
<native:text :font-weight="1" :font-size="18" class="text-theme-on-surface">Thin (1)</native:text>
<native:text :font-weight="2" :font-size="18" class="text-theme-on-surface">Light (2)</native:text>
<native:text :font-weight="3" :font-size="18" class="text-theme-on-surface">Regular (3)</native:text>
<native:text :font-weight="4" :font-size="18" class="text-theme-on-surface">Medium (4)</native:text>
<native:text :font-weight="5" :font-size="18" class="text-theme-on-surface">SemiBold (5)</native:text>
<native:text :font-weight="6" :font-size="18" class="text-theme-on-surface">Bold (6)</native:text>
<native:text :font-weight="7" :font-size="18" class="text-theme-on-surface">Heavy (7)</native:text>
```
@endverbatim

### Truncated text

@verbatim
```blade
<native:text class="text-base text-theme-on-surface-variant" :max-lines="2">
    This text will be truncated with an ellipsis after two lines if it overflows
    the available space in its container.
</native:text>
```
@endverbatim

### Centered heading

@verbatim
```blade
<native:text class="text-3xl font-extrabold text-center text-theme-primary">
    Welcome Back
</native:text>
```
@endverbatim

### Tappable text

@verbatim
```blade
<native:text class="text-base font-semibold text-theme-primary" @press="openLink">
    Learn more
</native:text>
```
@endverbatim

### Dynamic content

@verbatim
```blade
@php $score = 1250; @endphp

<native:text class="text-lg font-semibold text-theme-primary">
    Score: {{ $score }}
</native:text>
```
@endverbatim

Here `$score` stands in for a public property on your component — `public int $score = 1250;`.

<aside>

Blade expressions like `@{{ $variable }}` work inside text slots. The content is evaluated by PHP before being passed
to the native renderer.

</aside>

## Element

```php
use Native\Mobile\Edge\Elements\Text;
use Native\Mobile\Edge\Enums\TextAlign;

Text::make('Hello')
    ->fontSize(18)
    ->fontWeight(6)
    ->color('#1E293B')
    ->textAlign(TextAlign::Center)
    ->maxLines(2);
```

- `make(string $text = '')` - Create text with content
- `fontSize(float $size)` - Text size
- `font(string $name)` - Custom font (file token or config alias)
- `fontWeight(int $weight)` - 1-7 (clamped to the nearest supported weight)
- `bold()` - Shortcut for `fontWeight(6)`, the same weight as `font-bold`
- `fontStyle(int $style)` - `0`=normal, `1`=italic
- `italic()` - Shortcut for `fontStyle(1)`
- `color(string $hex)` - Text color
- `textAlign(int|string|TextAlign $align)` - `left`/`center`/`right`, a `TextAlign` case, or `0`/`1`/`2`
- `maxLines(int $lines)` - Truncate after N lines
- `minScale(float $scale)` - Shrink down to this fraction of the font size before truncating (clamped to `0`-`1`)
- `contentTransition(string $transition)` - `numeric`, `opacity` or `interpolate`
- `numericTransition()` - Shortcut for `contentTransition('numeric')`
- `selectable(bool $on = true)` - Make the subtree selectable (mirrors `select-text` / `select-none`)
