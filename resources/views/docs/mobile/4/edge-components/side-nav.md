---
title: Side Navigation
order: 370
---

> [!IMPORTANT]
> **Use the [Drawer layout](../the-basics/layouts#drawer-navigation).** Unlike the other inline chrome elements
> ([`top-bar`](top-bar), [`bottom-nav`](bottom-nav), [`fab`](fab)), an inline `<native:side-nav>` currently has
> **no built-in drawer host**: the element compiles and is hoisted onto the chrome root, but nothing consumes it
> yet, so it renders nothing on either platform. Provide drawers with the `Drawer` builder in a `NativeLayout` —
> its contents are any Blade view. The element reference below is kept for when the inline drawer host lands.

## Overview

<div class="images-two-up not-prose">

![](/img/docs/edge-side-nav-ios.png)

![](/img/docs/edge-side-nav-android.png)

</div>

A slide-out navigation drawer with support for groups, headers, and dividers.

@verbatim
```blade static
<native:side-nav gestures-enabled="true">
    <native:side-nav-header
        title="My App"
        subtitle="user@example.com"
        icon="person"
    />

    <native:side-nav-item
        id="home"
        label="Home"
        icon="home"
        url="/home"
        :active="true"
    />

    <native:side-nav-group heading="Account" :expanded="false">
        <native:side-nav-item
            id="profile"
            label="Profile"
            icon="person"
            url="/profile"
        />
        <native:side-nav-item
            id="settings"
            label="Settings"
            icon="settings"
            url="/settings"
        />
    </native:side-nav-group>

    <native:side-nav-item
        id="help"
        label="Help"
        icon="help"
        url="https://help.example.com"
        open-in-browser="true"
    />
</native:side-nav>
```
@endverbatim

## Props

- `gestures-enabled` - Swipe to open (default: `false`)
- `label-visibility` - `labeled` (default), `selected`, or `unlabeled` (optional)
- `dark` - Force dark mode (optional, boolean)
- `custom` - Leave the side nav in the content tree instead of hoisting it (optional, boolean)

The camelCase spellings (`gesturesEnabled`, `labelVisibility`, `showCloseButton`, `backgroundColor`, `imageUrl`,
`openInBrowser`, `badgeColor`) are accepted too.

<aside>

Because nothing renders `<native:side-nav>` yet, none of the props on this page currently has an effect on either
platform, including `gestures-enabled`, `show-close-button` and `pinned`.

</aside>

## Children

> [!IMPORTANT]
> In the [Layout model](../the-basics/layouts#drawer-navigation) a drawer's contents are any Blade view — build
> the header, items, and groups below with standard EDGE components inside a `Drawer`, rather than the
> `<native:side-nav-*>` elements.

### `<native:side-nav-header>`

- `title` - Title text (optional)
- `subtitle` - Subtitle text (optional)
- `icon` - A named [icon](icon#icon-name-reference) (optional)
- `background-color` - Background color. Hex code (optional)
- `image-url` - A header image URL (optional)
- `show-close-button` - Show a close &times; (optional, default: `true`)
- `pinned` - Keep header visible when scrolling (optional, default: `false`)

### `<native:side-nav-item>`

- `id` - Unique identifier (required)
- `label` - Display text (required)
- `icon` - A named [icon](icon#icon-name-reference) (required)
- `url` - A URL to navigate to when tapped (required unless the item has `@tap`)
- `open-in-browser` - Force the `url` to open in the device's default browser instead of the web view, whatever its domain (optional, default: `false`)
- `active` - Highlight this item as active (optional, default: `false`)
- `badge` - Badge text (optional)
- `badge-color` - Hex code or named color (optional)

<aside>

A `url` is wired to native navigation, like `navigate()`: a native route opens as a screen, a path that matches no
native route exits to the web view, and a URL on another host opens in the system browser. See
[Leaving the app](../the-basics/routing#leaving-the-app). `@tap="method"` on an item calls a screen method instead
of navigating.

</aside>

### `<native:side-nav-group>`

- `heading` - The group's heading (required)
- `expanded` - Initially expanded (optional, default: `false`)
- `icon` - Material icon (optional)

There is currently no divider child for a side nav. `<native:horizontal-divider>` has been removed and now fails
with an unknown-element error.
