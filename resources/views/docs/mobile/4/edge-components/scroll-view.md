---
title: Scroll View
order: 340
---

## Overview

A scrollable container for content that exceeds the available screen space. By default it scrolls vertically, but can
be configured for horizontal or two-axis (2D pan) scrolling. On the native side, this uses `LazyColumn`/`LazyRow` on
Android and `ScrollView` on iOS for efficient rendering.

@verbatim
```blade
<native:scroll-view class="w-full h-[240] rounded-xl border border-theme-outline">
    <native:column class="w-full p-4 gap-3">
        @foreach (range(1, 20) as $i)
            <native:text class="text-theme-on-surface-variant">Scrollable row {{ $i }}</native:text>
        @endforeach
    </native:column>
</native:scroll-view>
```
@endverbatim

The fixed `h-[240]` here just gives the preview a bounded viewport so the content overflows and scrolls. On a real
screen you'd typically let the scroll view fill the page instead:

@verbatim
```blade static
<native:scroll-view fill>
    <native:column :padding="16" :gap="12">
        @foreach($items as $item)
            <native:text>{{ $item->name }}</native:text>
        @endforeach
    </native:column>
</native:scroll-view>
```
@endverbatim

## Props

All [shared layout and style attributes](layout) are supported, plus:

- `axis` - Scroll direction: `vertical`, `horizontal`, or `both` (optional, default: `vertical`). `both` enables 2D
  panning for content that's larger than the viewport in both dimensions — give the inner content explicit dimensions
  larger than the viewport for there to be anything to pan to. `both` is iOS-only: Android scrolls vertically
- `horizontal` - Scroll horizontally instead of vertically (optional, boolean, default: `false`). `axis="horizontal"` is
  the modern equivalent
- `shows-indicators` - Show scroll indicators (optional, boolean, default: `true`) [iOS]. `showsIndicators` works too
- `scroll-anchor` - Set to `bottom` for chat-style behavior: the view opens at the latest item and auto-scrolls on new
  content (optional). iOS follows only while the user is within about 24pt of the bottom; Android always scrolls to new
  content
- `auto-scroll-to` - Scroll the child at this index into view (optional, int). It indexes the scroll view's own
  children, so content wrapped in one `<native:column>` is index `0`. The view moves when the value changes, not on
  every render. An index past the last child waits until that child exists. Wins over `scroll-anchor="bottom"`.
  Ignored when `axis="both"`. See [Scrolling to a child](#scrolling-to-a-child)
- `auto-scroll-animated` - Animate every `auto-scroll-to` move (optional, boolean, default: `false`). Without it the
  first move jumps and later ones animate. The position the view opens at always jumps
- `auto-scroll-token` - Ask for the same `auto-scroll-to` child again: a new token counts as a new request, so the view
  scrolls back even when the index hasn't changed (optional, string or int)
- `scroll-y` / `scroll-x` <x-docs.version-badge since="4.10.2" /> <x-docs.version-badge package="mobile-ui" since="0.12.2" /> - A
  [`SharedValue`](../digging-deeper/native-motion#scrolling) that follows the scroll position, in points from the start
  of the content (optional)

<aside>

Android `LazyRow` / `LazyColumn` don't render scrollbars by default, so `shows-indicators` is effectively iOS-only.
The prop is silently accepted on Android.

Bind boolean attributes with `:` — `:horizontal="false"`, `:shows-indicators="false"`. A static string such as
`horizontal="false"` is a non-empty string, so it counts as `true`. A bare `horizontal` means `true`.

</aside>

## Children

Accepts any EDGE elements as children. Typically wraps a single `<native:column>` or `<native:row>` that contains the
scrollable content.

## Examples

### Vertical list

A full-screen list of posts. `safe-area` keeps the content clear of the notch and home indicator, so this one is
meant for a real page root — run it in your app to see it edge-to-edge:

@verbatim
```blade static
<native:scroll-view fill class="bg-theme-background">
    <native:column class="w-full gap-3 p-4 safe-area">
        @foreach($posts as $post)
            <native:column class="w-full p-4 gap-2 bg-theme-surface rounded-xl">
                <native:text class="text-lg font-semibold">{{ $post->title }}</native:text>
                <native:text class="text-base text-theme-on-surface-variant">{{ $post->excerpt }}</native:text>
            </native:column>
        @endforeach
    </native:column>
</native:scroll-view>
```
@endverbatim

### Horizontal carousel

@verbatim
```blade
<native:scroll-view horizontal :shows-indicators="false">
    <native:row :gap="12" :padding="16">
        @foreach($categories as $category)
            <native:column
                :width="120"
                :height="80"
                center
                class="bg-theme-surface-variant rounded-xl"
            >
                <native:text class="text-sm font-medium text-theme-on-surface-variant">{{ $category->name }}</native:text>
            </native:column>
        @endforeach
    </native:row>
</native:scroll-view>
```
@endverbatim

### Full-page scrollable layout

Another page-root pattern — `h-full` and `safe-area` only make sense against a real screen, so try this one in your
app:

@verbatim
```blade static
<native:scroll-view class="w-full h-full bg-theme-background">
    <native:column class="w-full gap-4 safe-area p-4">
        <native:text class="text-3xl font-bold">Welcome</native:text>
        <native:text class="text-base text-theme-on-surface-variant">
            Scroll down to see more content.
        </native:text>
        {{-- Long content here --}}
    </native:column>
</native:scroll-view>
```
@endverbatim

### Chat-style stick-to-bottom

The view opens at the latest message and stays pinned to the bottom as new content arrives. The fixed `h-[200]`
bounds the preview so there's something to scroll — in a real chat screen you'd use `fill` instead:

@verbatim
```blade
<native:scroll-view scroll-anchor="bottom" class="w-full h-[200] rounded-xl border border-theme-outline">
    <native:column class="w-full gap-2 p-4">
        @foreach($messages as $message)
            <native:text class="text-base text-theme-on-surface-variant">{{ $message->body }}</native:text>
        @endforeach
    </native:column>
</native:scroll-view>
```
@endverbatim

<aside>

When using vertical scrolling, make sure to set width to fill on both the scroll view and its child column so content
stretches across the full screen width.

</aside>

### Scrolling to a child

Bind `auto-scroll-to` to the index of the child to bring into view. Change the token to scroll back to the same child
after the user has scrolled away:

@verbatim
```blade static
<native:scroll-view
    fill
    :auto-scroll-to="$selectedIndex"
    :auto-scroll-token="$scrollRequest"
    auto-scroll-animated
>
    @foreach($sections as $section)
        <native:column class="w-full p-4 gap-2">
            <native:text class="text-lg font-semibold">{{ $section->title }}</native:text>
        </native:column>
    @endforeach
</native:scroll-view>
```
@endverbatim

Here each section is a direct child of the scroll view, so `$selectedIndex` counts sections. Increment
`$scrollRequest` in your component each time you want the view to go back to `$selectedIndex`.

### Centering short content

A login screen, an empty state, a confirmation — content that should sit in the middle of the page but must still
scroll once the keyboard appears or the content grows.

Give the scroll view's child `fill`. It then stretches to at least the height of the scroll view's visible area, which
is what gives `justify-center` room to work:

@verbatim
```blade static
<native:scroll-view fill class="bg-theme-background">
    <native:column fill class="w-full items-center justify-center p-6 gap-4">
        <native:column class="w-full max-w-[360px] bg-theme-surface rounded-2xl p-6 gap-4">
            <native:text class="text-2xl font-bold">Welcome back</native:text>
            <native:outlined-text-input native:model="email" label="Email" keyboard="email" />
            <native:outlined-text-input native:model="password" label="Password" secure />
            <native:button class="w-full">Sign in</native:button>
        </native:column>
    </native:column>
</native:scroll-view>
```
@endverbatim

<aside>

`fill` inside a scroll view is a **minimum**, not a fixed height — the same as `min-height: 100%` on the web. Content
taller than the visible area still grows and scrolls normally, so this is safe to use even when you're not sure how
tall the content will end up.

Without `fill` on that child, the column hugs its own content and `justify-center` has nothing to distribute, leaving
everything pinned to the top.

</aside>

## Element

```php
use Native\Mobile\Edge\Elements\ScrollView;

ScrollView::make()
    ->horizontal()
    ->showsIndicators(false)
    ->autoScrollTo(0)
    ->autoScrollAnimated();
```

- `make(Element ...$children)` - Create a scroll view with children
- `horizontal(bool $value = true)` - Scroll horizontally instead of vertically
- `both()` - Enable 2D panning on both axes [iOS]. Use it instead of `horizontal()`, not with it
- `showsIndicators(bool $value = true)` - Toggle scroll indicators [iOS]
- `autoScrollTo(int $index)` - Programmatically scroll to the child at `$index`
- `autoScrollAnimated(bool $value = true)` - Animate every `autoScrollTo()` move
- `autoScrollToken(string|int|null $token)` - A new token asks for the `autoScrollTo()` child again; `null` or `''` clears it
