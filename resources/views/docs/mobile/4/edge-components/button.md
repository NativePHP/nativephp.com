---
title: Button
order: 140
---

## Overview

A native button. Renders as a SwiftUI `Button` with `buttonStyle(...)` on iOS. On Android it's a Material3 `Button`;
`secondary` uses `FilledTonalButton` and `ghost` uses `TextButton`.

Visual styling follows Model 3 — colors, radius, shadow, and typography come from the theme. There are intentionally
**no per-instance** color, background, border, radius, shadow, font-size, or font-weight overrides. For full visual
control drop to a [`<native:pressable>`](pressable) wrapping your own content.

@verbatim
```blade
<native:button label="Get Started" @press="handleStart" />
```
@endverbatim

`@press` names a public method on your component — tapping this button calls `handleStart()`.

## Props

The label can be passed as the `label` attribute or as slot content between the tags. If both are set, `label` wins.
Slot content is treated as plain text — nested tags are stripped and whitespace is collapsed. Use the `icon` /
`icon-trailing` props to add icons rather than nesting elements in the slot.

- `label` - Button text (optional if using slot content)
- `variant` - Semantic style: `primary` (default), `secondary`, `destructive`, `success`, `accent`, `ghost`, or the
  name of any color token in your theme. Each fills its theme token solid; for a softer tonal fill, set opacity on
  the token itself (e.g. `'secondary' => 'fuchsia-500/70'` in `config/native-ui.php`) — see
  [Theming](../digging-deeper/theming). See [Theme token variants](#theme-token-variants)
- `size` - `sm`, `md` (default), `lg`
- `icon` - A leading [icon](icon#icon-name-reference) name (optional)
- `ios-icon` / `android-icon` <x-docs.version-badge package="mobile-ui" since="0.4" /> - Per-platform overrides for the leading icon: an [SF Symbol](icon#ios-sf-symbols)
  name on iOS, a [Material Icon](icon#android-material-icons) name on Android. `icon` is the fallback on whichever
  platform has no override — or skip it and declare only per-platform icons. `iosIcon` / `androidIcon` and the
  `<native:icon>`-style `ios` / `android` are accepted as aliases
- `icon-trailing` - A trailing [icon](icon#icon-name-reference) name (optional). `iconTrailing` is also accepted
- `ios-icon-trailing` / `android-icon-trailing` <x-docs.version-badge package="mobile-ui" since="0.4" /> - Per-platform overrides for the trailing icon, mirroring
  `ios-icon` / `android-icon` (camelCase aliases accepted; no `ios` / `android` shorthand for this slot)
- `font` - Custom font for the label: a `resources/fonts/` file token or a config alias like `accent` (optional, string) — see [Text › Custom fonts](text#custom-fonts)
- `line-height` - Label line height as a multiplier of the font size (optional, float). `lineHeight` is also accepted
- `line-height-px` - Label line height as an absolute value in pixels (optional, float). `lineHeightPx` is also
  accepted
- `disabled` - Disable the button (optional, boolean, default: `false`). Filled variants render with the theme's
  `surface-variant` fill and `on-surface-variant` label on both platforms. `ghost` has no fill and only changes its
  label color. A `glass` button on iOS uses the system's disabled dimming
- `loading` - Show a spinner in place of both icons, next to the label, and prevent presses (optional, boolean,
  default: `false`). Styled like `disabled` while the spinner runs

`disabled` and `loading` are on whenever the value is non-empty, so a static `disabled="false"` still disables the
button. Bind them instead: `:disabled="$saving"`.
- `a11y-label` - Accessibility label override (optional)
- `a11y-hint` - Accessibility hint (optional)
- `menu` - Attach a tap-to-open dropdown menu — an array of [`NavAction`](menus) items. Tapping opens the menu
  instead of firing `@press`. See [Menus](menus)

## Events

- `@press` - Component method to call when tapped

<aside>

Layout attributes (`width`, `height`, `flex-grow`, `margin`, `align-self`) flow through to position the button
inside its parent. Per-instance `padding`, `bg`, `border-*`, `border-radius`, `elevation`, `opacity`, `font-*`
attributes are intentionally dropped before reaching the renderer.

The `glass` classes (`glass`, `glass:prominent`, `glass:clear`, `glass:interactive`) are the exception: on iOS they
give the button a Liquid Glass style, or a bordered style before iOS 26. Android ignores them.

</aside>

## Examples

### Variants

@verbatim
```blade
<native:column class="w-full gap-3 p-4">
    <native:button label="Save"   variant="primary"     @press="save" />
    <native:button label="Cancel" variant="secondary"   @press="cancel" />
    <native:button label="Delete" variant="destructive" @press="delete" />
    <native:button label="Skip"   variant="ghost"       @press="skip" />
</native:column>
```
@endverbatim

### Theme token variants

Any `variant` that isn't one of the built-in names is looked up as a color token in your theme. The button fills with
that token and draws its label in the matching `on-` token (`variant="brand"` uses `brand` and `on-brand`), or in
`on-primary` when the theme has no `on-` token for it. Both are sent in their light and dark shades. A name the theme
doesn't have draws as `primary`.

@verbatim
```blade
<native:button label="Upgrade" variant="brand" @press="upgrade" />
```
@endverbatim

This lets you pick a button's color at runtime, say one per user, while the colors still live in the theme.

### Sizes

@verbatim
```blade
<native:row class="gap-2 items-center">
    <native:button label="Small"  size="sm" @press="action" />
    <native:button label="Medium" size="md" @press="action" />
    <native:button label="Large"  size="lg" @press="action" />
</native:row>
```
@endverbatim

### With icons

@verbatim
```blade
<native:button
    label="Continue"
    icon="check"
    icon-trailing="forward"
    @press="next"
/>
```
@endverbatim

### Platform icons

<x-docs.version-badge package="mobile-ui" since="0.4" />

When one shared name doesn't map well on both platforms, give each platform its own symbol — an
[SF Symbol](icon#ios-sf-symbols) name on iOS, a [Material Icon](icon#android-material-icons) name on Android:

@verbatim
```blade
<native:button
    label="Tap to Pay"
    ios-icon="wave.3.right"
    android-icon="nfc"
    @press="startPayment"
/>
```
@endverbatim

Resolution happens per platform: each side uses its override, falling back to `icon` where none is given. Bound
`:ios-icon` / `:android-icon` also accept `App\Icons` enum cases, exactly like
[`<native:icon>`'s `:ios` / `:android`](icon#typed-icon-enums). The trailing slot works the same way via
`ios-icon-trailing` / `android-icon-trailing`.

On iOS the icon's layout height is pinned to the size-driven icon size, so button height depends only on `size` —
not on which SF Symbol the button carries. Tall glyphs like `wave.3.right` no longer stretch the button.

### Loading state

@verbatim
```blade
<native:button label="Saving..." loading @press="save" />
```
@endverbatim

### Label as slot content

@verbatim
```blade
<native:button @press="save" variant="primary">
    Save Changes
</native:button>
```
@endverbatim

## Element

```php
use Native\Mobile\UI\Elements\Button;

Button::make('Save')
    ->variant('primary')
    ->size('md')
    ->icon('check')
    ->iconTrailing('forward')
    ->disabled(false)
    ->loading(false)
    ->onPress('save');
```

- `make(string $label = '')` - Create a button with an optional label
- `variant(string $value)` - `primary | secondary | destructive | success | accent | ghost`, or a theme color token
- `size(string $value)` - `sm | md | lg`
- `font(string $name)` - Custom label font (file token or config alias)
- `icon(?string $name = null, IosSymbol|string|null $ios = null, AndroidSymbol|string|null $android = null)` -
  Leading icon; pass `ios:` / `android:` for per-platform symbols
- `iconTrailing(?string $name = null, IosSymbol|string|null $ios = null, AndroidSymbol|string|null $android = null)` -
  Trailing icon; pass `ios:` / `android:` for per-platform symbols
- `disabled(bool $value = true)` - Disable the button
- `loading(bool $value = true)` - Show a spinner and prevent presses
- `a11yLabel(string $value)` - Accessibility label override
- `a11yHint(string $value)` - Accessibility hint
- `onPress(string $method)` - Component method to invoke on tap
