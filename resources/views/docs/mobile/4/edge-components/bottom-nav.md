---
title: Bottom Navigation
order: 120
---

## Overview

<div class="images-two-up not-prose">

![](/img/docs/edge-bottom-nav-ios.png)

![](/img/docs/edge-bottom-nav-android.png)

</div>

A bottom navigation bar — your app's primary navigation. Placing `<native:bottom-nav>` at the
root of a screen's Blade **hoists it onto the real native chrome root** (a `TabView` on iOS, a `NavigationBar` in a
`Scaffold` on Android), so you get the platform tab bar with Liquid Glass / Material You for free. It renders
identically to the [`TabBar` builder](../the-basics/layouts#tabbar--the-bottom-tabs) a layout produces — inline is
the tool when the tabs belong to *one* screen; a [layout](../the-basics/layouts) is the tool when many screens share
the same tabs.

One bar demonstrates the whole item API — an `active` tab, a `news` dot, and a `badge`:

@verbatim
```blade static
<native:bottom-nav label-visibility="labeled">
    <native:bottom-nav-item
        id="home"
        icon="home"
        label="Home"
        url="/home"
        :active="true"
    />
    <native:bottom-nav-item
        id="friends"
        icon="person.3.fill"
        label="Friends"
        url="/friends"
        :news="true"
    />
    <native:bottom-nav-item
        id="profile"
        icon="person"
        label="Profile"
        url="/profile"
        badge="3"
    />
</native:bottom-nav>
```
@endverbatim

## The override contract

An inline bottom nav **wins over the layout's tab bar for that slot** — the layout's top bar (the *other* slot)
still renders. An inline bar on a screen with **no layout at all** still produces native chrome. Every attribute is
a Blade expression over your screen's state, so a badge count or active tab is **reactive** and re-renders when the
underlying property changes. See [Inline overrides](../the-basics/layouts#inline-overrides).

## Props

- `label-visibility` - `labeled`, `selected`, or `unlabeled` (optional, default: `labeled`)
- `dark` - Force dark mode styling. It darkens the screens inside the tabs too, not just the bar (optional, boolean) [iOS]
- `active-color` - Color of the active tab's icon and label. Hex string (optional). On Android it also tints the pill behind the active icon
- `background-color` - Bar background color. Hex string. Wins over `dark`'s default (optional)
- `text-color` - Color of inactive tab icons and labels. Hex string. Active tabs use `active-color` (optional) [Android]
- `font-name` - Custom font for tab labels: a `resources/fonts/` token or [config alias](text#font-aliases--the-app-wide-default) (optional). Ignored on iOS 26 and later, where the Liquid Glass bar keeps the system font
- `minimize-on-scroll` - Shrink the bar to a pill as content scrolls (optional, boolean). Android and earlier iOS ignore it [iOS 26+]
- `edge-blur` - The blur under the bar at each tab's root: `soft` (a progressive blur), `hard` (the system's opaque fade) or `none` (optional, default: `soft`). Other values are ignored [iOS 26+]
- `hide-on-push` - Hide the bar on screens pushed inside a tab (optional, boolean, default: `true`). Use `:hide-on-push="false"` to keep it on pushed screens
- `label-max-lines` - The most lines a label may wrap onto (optional, int, default: `1`) [Android]
- `label-min-scale` - How far labels may shrink to fit, as a fraction of their size; `1` never shrinks (optional, float, default: `0.3`) [Android]
- `tab-presentation-id` / `tab-presentation-configuration` - Draw the tab strip with a presenter a plugin registered, and the JSON object of settings it takes (optional). The [`TabBar::presentation()`](../the-basics/layouts#tabbar--the-bottom-tabs) builder validates both; the inline attributes are passed through as written
- `custom` - Keep the bar in the content tree as an ordinary drawn element instead of hoisting it (optional, boolean). Still suppresses the layout's tab bar for that slot

The camelCase spellings (`labelVisibility`, `activeColor`, `hideOnPush`, …) are accepted too. Like `<native:top-bar>`,
the bar is only hoisted when it is the root of the screen's Blade or a direct child of the root.

<aside>

The bar handles its own bottom safe-area inset internally — the home-indicator zone on iOS, the gesture-bar zone on
Android. Don't add your own padding for it. The bar's background extends to the screen edge while its content stays
above the indicator, mirroring iOS `UITabBar`.

</aside>

## Children

A `<native:bottom-nav>` holds `<native:bottom-nav-item>` elements. Platform guidelines suggest 3 to 5; NativePHP
doesn't enforce a limit. On iPhone, tabs past the fifth move into the system More tab; Android fits them all into
the bar.

### Props

- `id` - Unique identifier (required). `TabBarOptions::highlight()` matches on it
- `icon` - A named [icon](icon#icon-name-reference) — the cross-platform fallback (optional if a platform icon is given)
- `ios-icon` / `android-icon` - Per-platform icon overrides: an enum case (`App\Icons\Ios`, `App\Icons\Android`, `App\Icons\AndroidOutlined`) or a raw symbol string. `ios` / `android` are accepted as shorthand (optional). See [Platform icons](#platform-icons)
- `material-variant` - Material style hint for Android, e.g. `outlined` (optional). Set automatically by an `AndroidOutlined` enum case. It currently has no effect: Android draws the filled glyph
- `label` - Accessibility / display label (required)
- `url` - A URL to navigate to when tapped. Tab taps **replace** — see below. Required unless the item is a `search` tab or has `@tap`
- `active` - Highlight this item as active (optional, default: `false`). An explicit `active` beats the automatic longest-prefix URL highlight
- `badge` - Badge text/number, e.g. `"2"` — small red pill anchored top-right of the icon (optional)
- `badge-color` - Badge color. Hex string (optional). Without it, badges use the system red on iOS and the Material error color on Android. A plugin's tab presenter doesn't apply it
- `news` - Show a dot anchored top-right of the icon: a small Material dot on Android, a system badge holding `•` on iOS. Mutually exclusive with `badge` (optional, default: `false`)
- `ref` - A handle for UI tests: the tab button's accessibility identifier on iOS and its `testTag` on Android (optional)
- `search` - Make this the [search tab](#search-tab) (optional, boolean)
- `search-placeholder` - Placeholder for the search tab's field (optional, default: `Search`)
- `search-debounce-ms` - Debounce before `onSearchQuery()` runs, in milliseconds (optional, int, default: `250`)

### Events

- `@tap` - Call a screen method when the tab is tapped, instead of navigating to its `url`

<aside>

Tab taps use `replace` semantics — tapping a tab swaps the current screen rather than pushing onto the stack. The
back chevron pops the entire tabs section in one step instead of stepping through tab history.

A `url` that matches no native route exits to the web view, and a URL on another host opens in the system browser
(with the `nativephp/mobile-browser` plugin installed). See [Leaving the app](../the-basics/routing#leaving-the-app).

</aside>

Here's `badge` on a tab item:

<div class="sm:w-1/2">

![](/img/docs/edge-bottom-nav-item-badge.png)

</div>

### Active tab highlighting

If no item is marked `active`, the framework auto-highlights the tab whose `url` is the longest prefix of the
current screen's URI — so `/friends/42` lights the `/friends` tab. Set `:active="true"` on an item to force the
highlight explicitly (a search-results screen reached from the Search tab, say); an explicit choice always wins over
the prefix match.

### Platform icons

`<native:bottom-nav-item>` resolves icons through the same contract as [`<native:icon>`](icon#typed-icon-enums): a
shared `icon` string is the cross-platform fallback, and `:ios-icon` / `:android-icon` (or the `:ios` / `:android`
shorthand) override it per platform. Each override accepts a generated enum case or a raw symbol string; an
`AndroidOutlined` case carries its `material_variant` automatically.

@verbatim
```blade static
@use('App\Icons\Ios')
@use('App\Icons\AndroidOutlined')

<native:bottom-nav>
    <native:bottom-nav-item
        id="home"
        label="Home"
        url="/home"
        :ios="Ios::House"
        :android="AndroidOutlined::Home"
    />
</native:bottom-nav>
```
@endverbatim

[Custom icons](icon#custom-icons) <x-docs.version-badge since="4.7" /> work here too: put an SVG in `resources/icons`
and pass `custom:<name>` as `icon` or as either override.

### Search tab

Mark one item with the boolean `search` attribute to make it present a native search field instead of navigating.
The results come from the active screen's `searchItems()` or `onSearchQuery()` methods, and `onSearchSubmit()`
handles the keyboard's Search key; `search-placeholder` and `search-debounce-ms` tune the field. The tab is hidden on
screens that supply no results. See [Search](../digging-deeper/search#search-tab) for the full flow.

@verbatim
```blade static
<native:bottom-nav-item id="search" label="Search" icon="magnifyingglass" search search-placeholder="Find anything" />
```
@endverbatim

## Builder alternative

When many screens share the same tabs, declare them once with the `TabBar` builder in a
[layout](../the-basics/layouts) instead of repeating the inline element. The builder produces the exact same native
chrome — see the [Builder reference](../the-basics/layouts#tabbar--the-bottom-tabs) for `TabBar` and `Tab`.

## Per-screen tab bar

Screens can adjust their layout's tab bar for the current screen by overriding `tabBarOptions()`. Non-null fields
override the layout's defaults; null fields fall through. This is the tab-bar parallel to the top bar's
[`navigationOptions()`](top-bar#per-screen-overrides). Per-screen tab content edits (inserting or removing tabs) are
out of scope — define your tabs once at the layout level.

```php
use Native\Mobile\Edge\Layouts\Builders\TabBarOptions;
use Native\Mobile\Edge\NativeComponent;

class ChatThread extends NativeComponent
{
    public function tabBarOptions(): ?TabBarOptions
    {
        return TabBarOptions::make()
            ->hidden()              // hide the tab bar on this pushed detail screen
            ->highlight('chats');   // keep the "Chats" tab lit while you're inside it
    }
}
```

For the common "hide the tab bar on this detail screen" case, the shorter `protected bool $hidesTabBar = true;`
property on the screen is equivalent to `TabBarOptions::make()->hidden()`. Use either; if both are set, the explicit
builder wins. `hidden(false)` does the opposite: it keeps the bar on a pushed screen that would otherwise hide it.
`activeColor()`, `backgroundColor()` and `font()` restyle the bar on this screen. See the
[`TabBarOptions` reference](../the-basics/layouts#tabbaroptions--per-screen-tab-bar) in Layouts. To change a layout's
tab bar from a screen method, call [`$this->setTabBar([...])`](../the-basics/layouts#imperative-state-changes); it
wins over `tabBarOptions()` and doesn't apply to an inline bar.

By default the tab bar hides on screens pushed inside a tab (a detail screen opened from a tab's root) and comes back
when you return to the root. Set `:hide-on-push="false"` on the bar, or `TabBar::hideOnPush(false)` in a layout, to
keep it.
