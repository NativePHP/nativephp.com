---
title: Safe Area
order: 180
---

## Overview

Safe areas are the regions of the screen not obscured by device features or system UI — the notch and status bar at the
top, the home indicator or gesture bar at the bottom. The framework lets you inset content past those regions with a
single attribute.

Safe areas take care of all of the necessary calculations to support almost every device, ensuring your UI doesn't get
obscured whatever the user's device. On iOS the insets cover the top and bottom edges only, so in landscape a notch on
the side isn't inset; Android insets the sides as well.

## Component classes

The simplest way to apply a safe area inset is with a class:

@verbatim
```blade
<native:column class="w-full h-full safe-area">
    {{-- Insets both top and bottom --}}
</native:column>

<native:column class="w-full h-full safe-area-top">
    {{-- Insets only the status-bar / notch --}}
</native:column>

<native:column class="w-full h-full safe-area-bottom">
    {{-- Insets only the home-indicator zone --}}
</native:column>
```
@endverbatim

- `safe-area` - Inset both top and bottom edges. Android also insets the left and right edges
- `safe-area-top` - Inset only the top edge (status bar / notch)
- `safe-area-bottom` - Inset only the bottom edge (home indicator)

The same names also work as boolean attributes, e.g. `<native:column safe-area-top>`. The camelCase spellings
(`safeArea`, `safeAreaTop`, `safeAreaBottom`) are accepted too.

## PHP API

The same variants are available as fluent methods when building elements in PHP:

```php
use Native\Mobile\Edge\Elements\Column;

Column::make()->safeArea();        // both edges
Column::make()->safeAreaTop();     // top only
Column::make()->safeAreaBottom();  // bottom only
```

## Layouts already handle this for you

When a screen has a top bar or tab bar — from a [layout](../the-basics/layouts) or an inline `<native:top-bar>` /
`<native:bottom-nav>` — the bars are the platform's own native chrome (a `NavigationStack` / `TabView` on iOS, a
`Scaffold` on Android). The platform places your content between the bars and keeps it clear of the status bar and
home indicator areas they cover, so the screen needs no `safe-area` classes of its own.

A screen with **no bars** gets no wrapper: its content is drawn as written, edge to edge. Apply `safe-area*` to its
root yourself — a login page, an onboarding flow, a full-bleed media screen. (When a plugin adds chrome such as a
mobile-ui drawer or floating overlay to a screen without bars, the framework wraps the content in a full-size `Column`
with `safe-area` on both edges.)

<aside>

Don't apply `safe-area-*` to a screen that has native chrome — the chrome already handles the insets, and stacking
them can push content further in than it should go.

A screen that hides its nav bar with `$hidesNavBar` is full-bleed at the top: on Android its content reaches the very
top edge, under the status bar. Use `safe-area-top` on the elements that must stay clear of it.

</aside>

### Custom-drawn chrome

A layout whose `usesNativeChrome()` returns `false` draws its bars as ordinary elements in a full-size `Column`, and
picks the wrapper's inset from the bars present:

| Chrome         | Wrapper inset      | Why                                           |
|----------------|--------------------|-----------------------------------------------|
| Tab bar only   | `safeAreaTop()`    | The tab bar insets its own bottom edge        |
| Top bar only   | `safeAreaBottom()` | The top bar insets its own top edge           |
| Both bars      | (neither)          | Each bar insets its own edge                  |

This path is slated for removal; native chrome is the default.
