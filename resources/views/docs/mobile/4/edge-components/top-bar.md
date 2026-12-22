---
title: Top Bar
order: 450
---

## Overview
<div class="images-two-up not-prose">

![](/img/docs/edge-top-bar-ios.png)

![](/img/docs/edge-top-bar-android.png)

</div>

A top bar with title, subtitle, and action buttons. Placing `<native:top-bar>` at the root of a screen's Blade is a
first-class way to give that screen its own bar — the element **hoists onto the real native chrome root** (a
`NavigationStack` on iOS, a `Scaffold` toolbar on Android), so you get edge-swipe back, predictive back, large
titles, and Liquid Glass / Material You for free. It renders identically to the [`NavBar` builder](../the-basics/layouts#navbar--the-top-bar)
a layout produces — inline is the tool when the bar belongs to *one* screen; a [layout](../the-basics/layouts) is the
tool when many screens share it.

@verbatim
```blade static
<native:top-bar title="Dashboard" subtitle="Welcome back">
    <native:top-bar-action
        id="search"
        label="Search"
        icon="search"
        @tap="openSearch"
    />
    <native:top-bar-action
        id="settings"
        icon="settings"
        label="Settings"
        url="https://yourapp.com/my-account"
    />
</native:top-bar>
```
@endverbatim

## The override contract

An inline top bar **wins over the layout's top bar for that slot** — the layout's tab bar (the *other* slot) still
renders. This lets a single screen customize its title bar without dropping its layout. An inline bar on a screen
with **no layout at all** still produces native chrome. See [Inline overrides](../the-basics/layouts#inline-overrides).

Every attribute is a Blade expression evaluated against your screen's state, so the bar is **reactive**: bind a
subtitle, swap an action icon, or flip a title and it re-renders when the underlying property changes.

@verbatim
```blade static
@php $unread = 3; @endphp

<native:top-bar :title="$unread ? 'Inbox' : 'All caught up'" :subtitle="$unread.' unread'" />
```
@endverbatim

<aside>

`<native:top-bar>` is hoisted out of the content flow when it is the root of your Blade or a direct child of the
root, in any position among its siblings. A bar nested deeper isn't hoisted. Only **one** top bar per screen is
hoisted; a second is left in the tree.

</aside>

## Props

- `title` - The title text (optional, string)
- `subtitle` - A small line under the title (optional, string). On iOS, a subtitle in `large` or `automatic` mode needs iOS 26 or later; `inline` shows it on every version
- `back` - Show the back chevron (optional, boolean, default: `false`). Alias of `show-navigation-icon`
- `show-navigation-icon` - Show the back chevron (optional, boolean, default: `false`)
- `background-color` - Bar background color. Hex string (optional)
- `text-color` - Title and icon color. Also the default tint for `<native:top-bar-action>` icons (optional). On iOS it colors the back chevron, the actions and an `inline` title; a `large` or `automatic` title only switches between light and dark text to suit it. On Android it applies only together with `background-color`, which otherwise gets white text
- `font-name` - Custom font for the title/subtitle: a `resources/fonts/` token or [config alias](text#font-aliases--the-app-wide-default) (optional). On iOS it applies only in `inline` mode
- `display-mode` - Title display mode: `inline`, `large`, or `automatic` (optional, default: `inline`). On Android, `large` draws Material's large top app bar and `automatic` draws the small bar
- `scroll-behavior` - How the bar reacts to content scrolling: `collapse`, `pinned`, or `enterAlways` (optional, default: `collapse` when `display-mode="large"`, otherwise `pinned`). Android maps these to Material's scroll behaviors. On iOS the value only decides whether an attached search field stays visible (`collapse`, `pinned`) or tucks away as you scroll
- `elevation` - Separation under the bar (optional, int). Only a [custom bar](#custom-bars) draws it — a hairline on iOS, a shadow of that many dp on Android; the native bar ignores it
- `search-placeholder` - Placeholder for an attached native search field. The field only shows when this is non-empty (optional). See [Search](../digging-deeper/search#nav-bar-search-field)
- `search-on-query` - Name of the screen method that receives the search text as it changes (optional)
- `search-debounce-ms` - Debounce for `search-on-query` in milliseconds; `0` sends every keystroke (optional, default: `300`)
- `custom` - Keep the bar in the content tree as an ordinary drawn element instead of hoisting it (optional, boolean). See [Custom bars](#custom-bars)

The camelCase spellings (`backgroundColor`, `textColor`, `fontName`, `showNavigationIcon`, `displayMode`,
`scrollBehavior`, `searchPlaceholder`, `searchOnQuery`, `searchDebounceMs`) are accepted too.

## Children

A `<native:top-bar>` holds any number of `<native:top-bar-action>` elements, drawn on the trailing edge, and
optionally one [`<native:top-bar-title>`](#custom-title). The native bar draws every action; there is no automatic
overflow menu, so keep the count small and group extras into a [menu](#action-menus).

### `<native:top-bar-action>` Props

- `id` - Unique identifier (required)
- `icon` - A named [icon](icon#icon-name-reference) — the cross-platform fallback (optional if a platform icon is given)
- `ios-icon` / `android-icon` - Per-platform icon overrides: an enum case (`App\Icons\Ios`, `App\Icons\Android`, `App\Icons\AndroidOutlined`) or a raw symbol string. `ios` / `android` are accepted as shorthand (optional). See [Platform icons](#platform-icons)
- `material-variant` - Material style hint for Android, e.g. `outlined` (optional). Set automatically when you use an `AndroidOutlined` enum case. It currently has no effect: Android draws the filled glyph
- `label` - Text label. The screen-reader name of the button, and the row text when the action is a menu item. Shown in the bar only with `show-label` (optional but recommended)
- `show-label` - Show `label` in the bar, as text or beside the icon (optional, boolean)
- `image` - A remote image (an avatar, say) drawn in a 28pt circle in place of the icon. The icon shows while it loads or if it fails, so set one too (optional)
- `url` - A URL to navigate to when tapped (optional). See the note below
- `transition` - The transition for the `url` navigation, as a snake_case [transition](../the-basics/routing#custom-transitions) value such as `slide_from_bottom` or `fade` (optional, default: `none`)
- `disabled` - Grey the action out and ignore taps (optional, boolean)
- `destructive` - Render a menu item in red. A button in the bar isn't tinted (optional, boolean)
- `divider` - Make this item a separator line inside a menu (optional, boolean)

Boolean props are cast with PHP's `(bool)`, so `disabled="false"` is a non-empty string and counts as `true`. Bind
them instead: `:disabled="false"`, `:disabled="! $canSave"`.

`image-shape`, `subtitle` and `checked` are also accepted, but the top bar doesn't draw them; they're for menus
attached with `:menu` / `:context-menu` (see [Menus](menus#item-reference)).

<aside>

A `url` that matches a native route navigates natively. A path that matches no native route exits to the web view,
and a URL on another host opens in the system browser (with the `nativephp/mobile-browser` plugin installed). See
[Leaving the app](../the-basics/routing#leaving-the-app). To call a method on your screen instead of navigating, use
`@tap="methodName"`; it takes precedence over `url`.

</aside>

### Action menus

Nest `<native:top-bar-action>`s inside an action to turn it into a pull-down menu (SwiftUI `Menu` / Compose
`DropdownMenu`). Tapping the parent opens the menu; each child is a row.

@verbatim
```blade static
<native:top-bar title="Thread">
    <native:top-bar-action id="more" icon="ellipsis" a11y-label="More options">
        <native:top-bar-action id="mute" label="Mute" icon="bell.slash" @tap="mute" />
        <native:top-bar-action id="sep" :divider="true" />
        <native:top-bar-action id="delete" label="Delete" icon="trash" :destructive="true" @tap="delete" />
    </native:top-bar-action>
</native:top-bar>
```
@endverbatim

### Custom title

Put elements inside a `<native:top-bar-title>` to draw them in the bar's centered title slot instead of the `title`
string — a logo or wordmark. It's the Blade form of the [`NavBar` builder's `titleView()`](../the-basics/layouts#custom-title-view--logo).
On iOS it forces the inline display mode. It has no attributes of its own.

@verbatim
```blade static
<native:top-bar>
    <native:top-bar-title>
        <native:image src="images/logo.png" class="h-[24]" />
    </native:top-bar-title>
</native:top-bar>
```
@endverbatim

### Platform icons

`<native:top-bar-action>` resolves icons through the same contract as [`<native:icon>`](icon#typed-icon-enums): a
shared `icon` string is the cross-platform fallback, and `:ios-icon` / `:android-icon` (or the `:ios` / `:android`
shorthand) override it per platform. Each override accepts a generated enum case or a raw symbol string; an
`AndroidOutlined` case carries its `material_variant` automatically.

@verbatim
```blade static
@use('App\Icons\Ios')
@use('App\Icons\AndroidOutlined')

<native:top-bar title="Library">
    <native:top-bar-action
        id="favorite"
        label="Favorite"
        :ios="Ios::StarFill"
        :android="AndroidOutlined::Star"
        @tap="toggleFavorite"
    />
</native:top-bar>
```
@endverbatim

On iOS the SF Symbol wins and no Material variant is emitted; on Android the Material glyph wins (an outlined
variant is passed along but currently draws filled); when the platform can't be determined the shared `icon` string is used verbatim.

[Custom icons](icon#custom-icons) <x-docs.version-badge since="4.7" /> work here too: put an SVG in `resources/icons`
and pass `custom:<name>` as `icon` or as either override.

## Custom bars

Add the boolean `custom` attribute to keep a bar in the content tree as an ordinary drawn element — the escape hatch
for a design the system bar can't express. It is **not** hoisted onto the native chrome root, but it *still*
suppresses the layout's top bar for that slot, so you never get two bars.

A custom bar is drawn by the `nativephp/mobile-ui` plugin as a simple row: back chevron (only with `back`), title and
subtitle, then the actions as icon buttons. It draws `elevation` (a hairline on iOS, a shadow on Android). It doesn't
draw action menus, labels or images. Platform differences:

- Android shows the first three actions in the bar and puts the rest in an overflow (⋮) menu; iOS shows them all.
- On Android, an action whose `url` is an app path, or a URL on the app's own host, navigates in the app. An external
  `http(s)` URL, or a non-web scheme such as `mailto:` or `tel:`, opens in the system.

@verbatim
```blade static
<native:top-bar custom title="Orders" background-color="#0891b2">
    {{-- Renders inline, not as native chrome. Only top-bar actions are drawn as children --}}
    <native:top-bar-action id="filter" icon="filter" label="Filter" @tap="openFilters" />
</native:top-bar>
```
@endverbatim

## Builder alternative

When many screens share the same bar, declare it once with the `NavBar` builder in a [layout](../the-basics/layouts)
instead of repeating the inline element. The builder produces the exact same native chrome — see the
[Builder reference](../the-basics/layouts#builder-reference) for `NavBar`, `NavAction`, and `NavBarOptions`.

## Per-screen overrides

A screen wrapped by a layout can override the title, colors, display behavior, and add actions on top of what its
layout supplies by overriding `navigationOptions()` — without writing an inline bar:

```php
use Native\Mobile\Edge\Layouts\Builders\NavAction;
use Native\Mobile\Edge\Layouts\Builders\NavBarOptions;
use Native\Mobile\Edge\NativeComponent;

class ItemDetail extends NativeComponent
{
    public function navigationOptions(): ?NavBarOptions
    {
        return NavBarOptions::make()
            ->title("Item #{$this->param('id')}")
            ->action(NavAction::make('save')->icon('save')->press('save'));
    }

    public function save(): void
    {
        // ...
    }
}
```

Non-null fields override the layout's `NavBar`; null fields fall through. `action()` appends to whatever the layout
already declared. `navigationOptions()` applies to a layout's bar, not to an inline `<native:top-bar>`. See the
[`NavBarOptions` reference](../the-basics/layouts#navbaroptions--per-screen-top-bar) in Layouts.

### Hiding the nav bar on a screen

Individual screens can opt out of their layout's nav bar entirely — the full-bleed pattern for photo viewers,
onboarding flows, and video screens:

```php
class PhotoViewer extends NativeComponent
{
    protected bool $hidesNavBar = true;
}
```

This is equivalent to returning `NavBarOptions::make()->hidden()` from `navigationOptions()`; if both are set, the
explicit builder wins. It's the top-bar parallel to the tab bar's [`hidden()`](bottom-nav#per-screen-tab-bar).

Navigation keeps working while the bar is hidden — pushes, pops, and `@navigate` all behave normally. With the bar
hidden the screen is full-bleed: on Android the content extends up to the very top edge, under the transparent
status bar; use the safe-area utilities on elements that should stay clear of the clock and status icons. On iOS
the edge-swipe-back gesture is tied to the visible bar, so a pushed screen that hides it should render its own back
control (for example a floating button that uses `@navigate` to return to the parent screen).

See [Layouts](../the-basics/layouts) for the full picture.
