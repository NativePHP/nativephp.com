---
title: Layouts
order: 154
---

## Overview

Layouts are **optional**. They're the tool for chrome that's shared across *many* screens — a top nav bar, a bottom
tab bar, or both — declared once so those screens stay focused on their content. When chrome belongs to a *single*
screen, put it inline in that screen's Blade instead: a `<native:top-bar>`, `<native:bottom-nav>`, or
[`<native:fab>`](../edge-components/fab) at the root of a screen renders the same real native chrome a layout produces,
with no layout class required. See the [Top Bar](../edge-components/top-bar), [Bottom Navigation](../edge-components/bottom-nav),
and [Floating Action Button](../edge-components/fab) pages for the inline elements.

A `NativeLayout` class declares which chrome to render, and the framework automatically wraps every screen registered
under that layout with the result. Push a detail screen onto a tabs section and the chrome swaps from "tabs" to "stack"
automatically; pop back and it swaps back.

<aside>

**Which do I reach for?** Reuse across a set of screens → a layout. One screen with its own bar → inline chrome in
that screen's Blade. The two compose: a screen under a layout can still place an inline bar to override *just that
slot* for itself — see [Inline overrides](#inline-overrides). To reuse *content* (not chrome) across screens, reach
for [nested components](nested-components) instead.

</aside>

## Attaching a layout to a route

Use `Route::native(...)->layout(...)` for a single screen, or `Route::nativeGroup(...)` for a set of screens that
share the same chrome.

```php
use App\NativeComponents\Browse;
use App\NativeComponents\Home;
use App\NativeComponents\ItemDetail;
use App\NativeComponents\Layouts\StackLayout;
use App\NativeComponents\Layouts\TabsLayout;
use App\NativeComponents\Profile;

// Three screens that share a tab-bar layout
Route::nativeGroup(TabsLayout::class, function () {
    Route::native('/tabs',         Home::class);
    Route::native('/tabs/browse',  Browse::class);
    Route::native('/tabs/profile', Profile::class);
});

// One screen with a stack-style top bar (back chevron + title)
Route::native('/item/{id}', ItemDetail::class)
    ->layout(StackLayout::class);
```

A screen with no layout renders without chrome — useful for splash, onboarding, or full-bleed views.

## Built-in layouts

NativePHP doesn't ship layouts in the framework — you write your own (they're tiny, see below). The sample app
includes two reference layouts you can copy as a starting point:

- `App\NativeComponents\Layouts\StackLayout` - Back chevron + screen title. No bottom tabs.
- `App\NativeComponents\Layouts\TabsLayout` - Title bar plus a 3-tab bottom nav.

@verbatim
If you use the `nativephp/mobile-ui` plugin, its `native-ui-layouts` publish tag scaffolds a starter `<x-layouts.app>`
Blade component that wraps a screen's content with safe-area handling and optional scrolling — copy it to
`feed.blade.php`, `detail.blade.php`, and so on for multiple page archetypes.
@endverbatim

```bash
php artisan vendor:publish --tag=native-ui-layouts
```

## Writing a custom layout

Extend `Native\Mobile\Edge\Layouts\NativeLayout` and override `navBar()` and/or `tabBar()`. Returning `null` from a
method means "don't render that chrome."

```php
namespace App\NativeComponents\Layouts;

use Native\Mobile\Edge\Layouts\Builders\NavAction;
use Native\Mobile\Edge\Layouts\Builders\NavBar;
use Native\Mobile\Edge\Layouts\Builders\Tab;
use Native\Mobile\Edge\Layouts\Builders\TabBar;
use Native\Mobile\Edge\Layouts\NativeLayout;
use Native\Mobile\Edge\NativeComponent;

class SyncUpTabsLayout extends NativeLayout
{
    public function navBar(NativeComponent $screen): ?NavBar
    {
        return NavBar::make()
            ->title($screen->navTitle())
            ->subtitle('All caught up')
            ->back()
            ->backgroundColor('#0891b2')
            ->textColor('#FFFFFF')
            ->elevation(8)
            ->action(NavAction::make('search')->icon('search')->press('openSearch'));
    }

    public function tabBar(NativeComponent $screen): ?TabBar
    {
        return TabBar::make()
            ->dark()
            ->activeColor('#0891b2')
            ->labelVisibility('labeled')
            ->add(Tab::link('Chats',   '/syncup',          icon: 'chat_bubble')->badge('2'))
            ->add(Tab::link('Friends', '/syncup/friends',  icon: 'person.3.fill')->news())
            ->add(Tab::link('Profile', '/syncup/profile',  icon: 'person'));
    }
}
```

The `$screen` parameter is the live `NativeComponent` instance for the current screen, so the layout can read
properties or methods on it (such as `$screen->navTitle()`) to customize the chrome per screen.

## Builder reference

A layout describes its chrome with these fluent builders. (A single screen can instead place an inline
`<native:top-bar>` or `<native:bottom-nav>` in its Blade — see [Inline overrides](#inline-overrides).)

Any icon you pass to these builders can also be one of your own
[custom icons](../edge-components/icon#custom-icons) <x-docs.version-badge since="4.7" />, such as
`Icon::custom('git-commit-vertical')`.

### `NavBar` — the top bar

- `make()` — create a builder
- `title(?string)` / `subtitle(?string)` — title and the small line under it
- `titleView(Element|View)` — render a custom element or Blade view in the bar's centered slot instead of the string title (a logo lockup, wordmark, …)
- `logo(string $src, float $height = 28)` — convenience over `titleView()` for a bundled logo image
- `back(bool $show = true)` — show the back chevron
- `backgroundColor(string)` / `textColor(string)` — bar background and title/icon tint
- `font(string)` — custom font for the title/subtitle: a `resources/fonts/` token or config alias (see [Chrome fonts](#chrome-fonts))
- `elevation(int $px)` — separation under the bar: a hairline on iOS, a shadow on Android. Only the custom-drawn bar
  (`usesNativeChrome()` returning `false`) reads it; the native bars ignore it
- `displayMode(string)` — `inline` (default), `large`, or `automatic` (large at the root of a stack; a pushed screen
  keeps the mode of the screen it came from). On Android, `large` draws Material's large top app bar and
  `automatic` draws the small bar
- `scrollBehavior(string)` — `collapse`, `pinned`, or `enterAlways`. Unset, it is `collapse` with
  `displayMode('large')` and `pinned` otherwise. Android maps these to Material's scroll behaviors. On iOS the value
  only decides whether a `searchBar()` field stays visible (`collapse`, `pinned`) or tucks away as you scroll
- `searchBar(string $placeholder = '', ?string $onQuery = null, int $debounceMs = 300)` — attach a native search
  field. The field only shows when `$placeholder` is non-empty (see [Search](../digging-deeper/search))
- `action(NavAction $action)` — append a trailing action
- `actionElement(TopBarAction $action)` — append an action that is already a `TopBarAction` element, after the
  builder actions

### `NavAction` — a top-bar button or menu

- `make(string $id)` — create an action with a unique id
- `icon(?string $name = null, ios:, android:)` — a named [icon](../edge-components/icon), optionally per-platform
- `label(string)` — the row text when the action is a menu item, and the screen-reader name of a bar button that
  has no `a11yLabel()`. Bar buttons built this way are icon-only; the builder has no way to show the label in the
  bar
- `a11yLabel(string)` — screen-reader label for icon-only actions. A `:menu` / `:context-menu` / `:trailing-menu`
  row reads it in place of its `label`
- `press(string $method)` — screen method to call when tapped. Wins over `url()`
- `url(string)` — navigate to a URL when tapped (see [Routing](routing#leaving-the-app))
- `destructive(bool = true)` — render a menu item in red. A bar button isn't tinted
- `disabled(bool = true)` — grey the action out and ignore taps
- `items(array $actions)` — nest `NavAction`s to render a pull-down menu; `NavAction::divider()` adds a separator
- `image(?string $url)` — show a remote image (an avatar, say) instead of the icon. A bar button draws it as a 28pt
  circle; the icon shows while it loads or if it fails. Null or an empty string clears it
- `imageShape(string)` — `circle` (default) or `rounded`; anything else throws. Only menu rows attached with
  `:menu`, `:context-menu` or `:trailing-menu` read it
- `subtitle(?string)` — a smaller second line under a menu row's label. Only `:menu` / `:context-menu` /
  `:trailing-menu` rows draw it
- `checked(bool = true)` — a tick beside a menu row. Only `:menu` / `:context-menu` / `:trailing-menu` rows draw it

See [Menus](../edge-components/menus) for attaching these to buttons, pressables and list rows.

#### Custom title view / logo

Use `logo()` for the common case — a bundled brand image in place of the string title — or `titleView()` for any
element tree or Blade view:

```php
public function navBar(NativeComponent $screen): ?NavBar
{
    return NavBar::make()
        ->logo('images/logo.png');                       // bundled asset, ~28pt tall
        // ->titleView(Image::make('images/logo.png')->height(24))
        // ->titleView(view('native.brand-lockup'))
}
```

<aside>

A custom title view takes over the bar's centered slot and forces **inline** display mode, replacing the string
title entirely. Bundle the image as an app asset rather than a remote URL so the bar doesn't flash while it loads.
On iOS it renders as a `.principal` toolbar item; on Android it fills the `TopAppBar` title slot.

</aside>

### `TabBar` — the bottom tabs

- `make()` — create a builder; `add(Tab $tab)` — append a tab. Platform guidelines suggest 3 to 5 tabs; NativePHP
  doesn't enforce a limit
- `tabElement(BottomNavItem $item)` — append a tab that is already a `BottomNavItem` element, after the builder tabs
- `activeColor(string)` — color of the active tab's icon and label
- `backgroundColor(string)` — bar background; wins over `dark()`. Setting it gives an opaque bar instead of Liquid
  Glass / Material You
- `textColor(string)` — color of inactive tabs. Android only; iOS ignores it
- `font(string)` — custom font for tab labels: a `resources/fonts/` token or config alias (see [Chrome fonts](#chrome-fonts))
- `labelVisibility(string)` — `labeled` (default), `selected`, or `unlabeled`
- `labelMaxLines(int)` — Android only. The most lines a label may wrap onto (default `1`, minimum `1`)
- `labelMinScale(float)` — Android only. How far labels may shrink to fit, as a fraction of their size (default
  `0.3`, clamped to `0`–`1`; `1` never shrinks)
- `dark(bool = true)` — force dark styling. iOS only, and it darkens the screens inside the tabs as well as the bar
- `minimizeOnScroll(bool = true)` — shrink the bar to a pill as content scrolls. iOS 26+; Android and earlier iOS
  ignore it
- `edgeBlur(string)` — iOS 26+. The blur under the bar at each tab's root: `soft` (default, a progressive blur),
  `hard` (the system's opaque fade) or `none`. Anything else throws
- `hideOnPush(bool = true)` — hide the bar on screens pushed inside a tab. On by default on both platforms; pass
  `false` to keep the bar on pushed screens. A screen can override it with `TabBarOptions::hidden()`
- `presentation(string $identifier, array $configuration = [])` — draw the tab strip with a tab-bar presenter that a
  plugin registered. NativePHP still owns the tabs, selection and navigation. The identifier is lowercase letters,
  numbers, `.`, `-`, `_` and at most one namespace `:` (128 bytes max); the configuration must be a JSON object of
  scalars, arrays and nulls, at most 16 KB encoded. Invalid input throws

To force a tab active from a screen, use [`TabBarOptions::highlight()`](#tabbaroptions--per-screen-tab-bar). Without
it, a tab marked with `Tab::active()` is active; otherwise the framework picks the active tab from the current URL on
every render. A `TabBar` has no highlight method for layouts to call.

### `Tab` — a tab item

- `Tab::link(string $label, string $url, icon:, ios:, android:)` — a tab that navigates to `$url` (with `replace`)
- `Tab::action(string $label, icon:, ios:, android:)` — a tab with no URL. Give it `press()` to run a method
- `Tab::search(string $label, icon:, placeholder:, debounceMs: 250, ios:, android:)` — the search tab (see
  [Search](../digging-deeper/search))
- `id(string)` — the tab's id. Defaults to the label lowercased with each run of other characters replaced by `_`,
  so `'My Tab'` becomes `my_tab`
- `press(string $method)` — call a screen method on tap instead of navigating
- `badge(string $text, ?string $color = null)`, `news(bool = true)` (red dot). `$color` colors the badge on the
  native tab bars; without it, badges use the system red on iOS and the Material error color on Android. A tab-bar
  presenter from a plugin (`presentation()`) doesn't apply it
- `active(bool = true)` — mark the tab active. It wins over matching the current URL; `TabBarOptions::highlight()`
  still wins over it
- `ref(string)` — a handle for UI tests: the tab button's accessibility identifier on iOS and its `testTag` on Android

### `NavBarOptions` — per-screen top bar

Returned from a screen's [`navigationOptions()`](#per-screen-navbar-contributions). Every method is optional; what
you leave unset falls through to the layout's `NavBar`.

- `make()` — create the options
- `hidden(bool = true)` — hide the nav bar on this screen. Same as `protected bool $hidesNavBar = true;`
- `title(?string)`, `subtitle(?string)`, `back(bool = true)`, `backgroundColor(string)`, `textColor(string)`,
  `font(string)`, `elevation(int)`, `displayMode(string)`, `scrollBehavior(string)` — override the matching `NavBar`
  setting
- `searchBar(string $placeholder = '', ?string $onQuery = null, int $debounceMs = 300)` — attach a search field on this
  screen only
- `action(NavAction $action)` — append an action after the layout's actions

`NavBarOptions` apply to a layout's bar, not to an inline `<native:top-bar>`.

### `TabBarOptions` — per-screen tab bar

Returned from a screen's `tabBarOptions()` (see [Per-screen tab bar](../edge-components/bottom-nav#per-screen-tab-bar)).

- `make()` — create the options
- `hidden(bool = true)` — hide the tab bar on this screen. Same as `protected bool $hidesTabBar = true;`.
  `hidden(false)` keeps the bar on a pushed screen that would otherwise hide it
- `highlight(string $tabId)` — mark the tab with this id active, whatever the URL
- `activeColor(string)`, `backgroundColor(string)`, `font(string)` — override the bar's colors and label font on
  this screen

These also apply to an inline `<native:bottom-nav>`.

### Tab accessory

Override `tabBarAccessory()` to pin an element above the tab bar on every screen of a tab layout — Apple's Music
mini-player pattern. Return `null` for none.

```php
use Native\Mobile\Edge\Element;

public function tabBarAccessory(NativeComponent $screen): ?Element
{
    // Return an element tree, or null for no accessory.
}
```

On iOS 26+ it renders in the system's tab-view bottom accessory slot. Earlier iOS versions don't show it. Android
draws it above the navigation bar. Only layouts with a tab bar and native chrome use it.

### `usesNativeChrome()`

Returns `true` by default: the bars render as the platform's own navigation (`NavigationStack` / `TabView` on iOS,
`Scaffold` / `NavigationBar` on Android). Override it to return `false` to fall back to custom-drawn bars in a
`Column` (see [How chrome wraps the screen](#how-chrome-wraps-the-screen)). That fallback will be removed in a future
release, so don't build on it. Inline bars always use native chrome.

## Chrome fonts

Render the chrome in a custom font — a `resources/fonts/` file token or a
[config alias](../edge-components/text#font-aliases--the-app-wide-default)
like `accent` (see [Text › Custom fonts](../edge-components/text#custom-fonts);
download with `php artisan native:font`). Three tiers, most specific wins:

```php
class AppLayout extends NativeLayout
{
    // 1. Layout-wide: nav bar + tab bar of every screen under this layout.
    protected ?string $font = 'accent';

    public function navBar(NativeComponent $screen): ?NavBar
    {
        // 2. Per-bar override.
        return NavBar::make()->title($screen->navTitle())->font('Inter-Bold');
    }
}

// 3. Per-screen override, from the screen itself:
public function navigationOptions(): ?NavBarOptions
{
    return NavBarOptions::make()->font('RockSalt-Regular');
}
```

Unset tiers fall through to the app-wide default font (the `fonts.default`
alias, or the older `font-family` theme token), then the system font.

<aside>

**iOS limits** (UIKit, not configurable): system-drawn **large** titles keep
the app-default font — per-layout fonts apply to inline titles and subtitles.
A tabs layout's nav-bar font isn't applied on iOS; only the tab-bar font is.
Tab-bar label fonts apply before iOS 26 (iOS 18 and earlier); iOS 26 Liquid Glass bars
reject appearance overrides, so labels keep the system font there. Android
honors every tier everywhere.

</aside>

## Drawer navigation

For a slide-out side drawer, mix the mobile-ui `HasLayoutDrawer` trait into your layout and return a `Drawer` from
`drawer()`. The content is any Blade view, so you build the drawer's UI with normal EDGE components:

```php
use Native\Mobile\UI\Builders\Drawer;
use Native\Mobile\UI\Concerns\HasLayoutDrawer;

class AppLayout extends NativeLayout
{
    use HasLayoutDrawer;

    public function drawer(NativeComponent $screen): ?Drawer
    {
        return Drawer::make(view('native.sidebar'))
            ->width(320)
            ->reveal();   // ->modal() (dim + slide over) is the default
    }
}
```

### `Drawer` builder

- `make(View|Element $content)` — the drawer's content: a Blade view, or a pre-built element tree
- `width(int $points)` — drawer width in points/dp. Omit it for the platform default: on iOS ≈85% of the screen width in portrait and 40% in landscape; on Android the Material drawer sheet's own width
- `modal()` — slide the drawer over the content with a dim scrim (default)
- `reveal()` — push the main content aside to expose the drawer behind it

### Built-in interaction

The drawer is fully interactive without any wiring on your part:

- A ☰ hamburger affordance is drawn automatically at the top-leading corner while the drawer is closed, regardless of which chrome (nav bar, tab bar, or none) the screen uses.
- An edge-swipe from the left opens it; a drag back toward the edge or a tap on the scrim closes it.
- An open drawer closes automatically when you navigate to a screen whose layout has no drawer, so it never lingers over a screen that doesn't expect it.

### Per-screen drawer overrides

A single screen can replace or suppress the layout's drawer with the `InteractsWithDrawer` trait — the same shape as `navigationOptions()` for the nav bar:

```php
use Native\Mobile\UI\Builders\Drawer;
use Native\Mobile\UI\Concerns\InteractsWithDrawer;

class AdminScreen extends NativeComponent
{
    use InteractsWithDrawer;

    // Suppress the layout's drawer entirely on this screen…
    protected bool $hidesDrawer = true;

    // …or replace it just for this screen instead:
    public function drawerOverride(): ?Drawer
    {
        return Drawer::make(view('native.admin-sidebar'))->reveal();
    }
}
```

`hidesDrawer` wins outright; otherwise a non-null `drawerOverride()` beats the layout's `drawer()`, and returning `null` falls back to the layout.

## Keyboard-aware bottom content

Beyond the tab bar, a layout or an individual screen can pin its own content to the bottom of the screen — a chat
input, a search field, a contextual action bar. This content **stays above the software keyboard automatically**:
on iOS via `.safeAreaInset(.bottom)`, on Android via the `Scaffold` bottom bar plus `imePadding()`. The main
content region sits above it and keeps its own scroll.

The most ergonomic way is an inline `<native:bottom-bar>` at the root of a screen's Blade. It's lifted out of the
content flow and pinned, and it overrides the layout's `bottomBar()` for that screen:

@verbatim
```blade
<native:column class="w-full h-full">
    <native:scroll-view class="w-full flex-1">
        @foreach($messages as $message)
            <native:text class="p-3">{{ $message->body }}</native:text>
        @endforeach
    </native:scroll-view>

    {{-- Pinned to the bottom, riding above the keyboard while typing --}}
    <native:bottom-bar class="p-2 glass">
        <native:row class="w-full gap-2 items-center">
            <native:outlined-text-input native:model="draft" placeholder="Message…" class="flex-1" />
            <native:button label="Send" @press="send" />
        </native:row>
    </native:bottom-bar>
</native:column>
```
@endverbatim

To pin the same content across every screen under a layout, override `bottomBar()` instead — it returns any
element tree:

```php
public function bottomBar(NativeComponent $screen): ?Element
{
    // Return an element tree, or null for no bottom bar.
    // An inline <native:bottom-bar> on a screen overrides this for that screen.
}
```

Style the bar with the `glass` class for a Liquid Glass capsule on iOS. Android ignores it, so give the bar a
`bg-*` color there too (`android:bg-theme-surface`).

`<native:bottom-bar>` takes one attribute of its own:

- `edge-blur` - iOS 26+. `soft` (a progressive blur) or `hard` (an opaque fade) draws the system's scroll edge effect
  where content scrolls under the bar. On iOS 26+ it stands in for the bar's `glass` background. Unset or `none`
  draws no effect; any other value is ignored. Android and older iOS ignore it (optional)

Rules for where it renders:

- Write it as the root of the screen's Blade or a direct child of the root. Deeper than that, it isn't found.
- It needs native chrome: a top bar or tab bar from a layout with `usesNativeChrome()` returning `true`, or an
  inline `<native:top-bar>` / `<native:bottom-nav>` on a screen with no layout. On a screen with no bar at all, or on
  the custom-drawn chrome path, it renders nothing.
- An inline `<native:bottom-bar>` wins over the layout's `bottomBar()`.

<aside>

Let the bottom bar handle keyboard avoidance — don't add manual padding or shift the screen yourself. The platform
lifts the bar (and the content above it) when the keyboard appears; doubling that up with your own padding pushes
the content too far.

</aside>

## Floating overlay

For a pill or banner that **floats over** every screen — a "servers nearby" chip, a now-playing capsule, a
sync-status badge — mix the mobile-ui `HasFloatingOverlay` trait into your layout and return a `FloatingOverlay`
from `floatingOverlay()`. Unlike `bottomBar()`, it does **not** inset the content: it hovers on a top layer above
the content and the tab bar, so nothing is pushed up. Return `null` and nothing floats.

The content is any element tree or Blade view, so you build the overlay's UI with normal EDGE components:

```php
use Native\Mobile\UI\Builders\FloatingOverlay;
use Native\Mobile\UI\Concerns\HasFloatingOverlay;

class AppLayout extends NativeLayout
{
    use HasFloatingOverlay;

    public function floatingOverlay(NativeComponent $screen): ?FloatingOverlay
    {
        if (NearbyServers::none()) {
            return null;                                  // nothing floats
        }

        return FloatingOverlay::make(view('native.servers-pill'))
            ->offset(88);          // clearance above the tab bar; ->top() floats from the top edge instead
    }
}
```

<aside>

Because it floats over **every** screen under the layout, the overlay's content should read from app-wide state (a
store / singleton), not the active screen's own properties — `floatingOverlay()` is re-evaluated on each publish
from the current `$screen`. A single screen can replace or suppress it with the `InteractsWithFloatingOverlay`
trait. Only rendered by layouts using native chrome (`usesNativeChrome()` is `true`).

</aside>

### `FloatingOverlay` builder

- `make(View|Element $content)` — the floating content: a Blade view, or a pre-built element tree
- `bottom()` — float against the bottom edge, above the tab bar (default)
- `top()` — float against the top edge, 8pt/dp below the status bar. That puts it over the nav bar, so pass an
  `offset()` that clears the bar if the screen has one
- `offset(int $points)` — extra distance between the overlay and its aligned edge, added on top of the safe-area inset. Omit it for the platform default that clears a standard bottom tab bar (60pt on iOS, 72dp on Android); a tab-less stack layout has no tab bar to clear, so pass a small value there instead

### Per-screen overlay overrides

A single screen replaces or suppresses the layout's overlay with the `InteractsWithFloatingOverlay` trait:

```php
use Native\Mobile\UI\Builders\FloatingOverlay;
use Native\Mobile\UI\Concerns\InteractsWithFloatingOverlay;

class CheckoutScreen extends NativeComponent
{
    use InteractsWithFloatingOverlay;

    // Hide the app-wide pill on this screen…
    protected bool $hidesFloatingOverlay = true;

    // …or replace it just for this one instead:
    public function floatingOverlayOverride(): ?FloatingOverlay
    {
        return FloatingOverlay::make(view('native.checkout-hint'));
    }
}
```

`hidesFloatingOverlay` wins outright; otherwise a non-null `floatingOverlayOverride()` beats the layout's `floatingOverlay()`, and returning `null` falls back to the layout.

## How chrome wraps the screen

When a screen renders, the framework:

1. Lifts any inline `<native:top-bar>`, `<native:bottom-nav>` or `<native:side-nav>` out of the screen's root (the
   root itself or a direct child of it). A bar marked `custom` stays in the tree but still stops the layout supplying
   that slot.
2. For each slot without an inline bar, calls the route layout's `navBar($screen)` / `tabBar($screen)`, then merges
   the screen's `navigationOptions()` / `tabBarOptions()`, `$hidesNavBar` / `$hidesTabBar`, any
   `$this->setNavBar([...])` / `$this->setTabBar([...])` state, and the layout's `$font`.
3. Marks the active tab: the id from `TabBarOptions::highlight()`, else a tab marked `active()` or an inline item
   marked `active`, else the tab whose URL is the longest prefix of the current URI.
4. Builds a native chrome root around the screen content: a stack root when there's only a top bar, a tabs root
   when there's a tab bar (the top bar's settings are folded into it). The bar settings, actions, tabs, title view,
   [tab accessory](#tab-accessory), [bottom bar](#keyboard-aware-bottom-content) and search results ride on that root,
   and the screen content is its last child.

The iOS and Android renderers turn that root into a `NavigationStack` / `TabView` or a `Scaffold` with a top app bar /
`NavigationBar`. The platform places the content between the bars and keeps it clear of the areas they cover, so
don't put `safe-area` classes on a screen that has native chrome. Hiding a bar with `$hidesNavBar` or
`$hidesTabBar` keeps the navigation stack and tab view in place, so push, pop and tab switching still work.

A screen with no bars at all is returned as it is, with no wrapper, so give it its own `safe-area` classes where it
needs them. The exception: when something has to ride alongside the content without bars — a hoisted
`<native:side-nav>`, or a plugin's chrome such as a mobile-ui drawer or floating overlay — the content is wrapped in a
full-size `Column` with `safe-area` on both edges.

<aside>

**Custom-drawn chrome.** When the layout's `usesNativeChrome()` returns `false` (and the screen has no inline bar),
the bars are drawn as ordinary elements instead: a full-size `Column` holding the top bar, the content (with
`flex-grow: 1`) and the tab bar. The wrapper takes `safeAreaBottom()` when there's only a top bar, `safeAreaTop()`
when there's only a tab bar, and neither when both are present; each bar insets its own edge. Hidden bars are simply
left out. Bottom bars and tab accessories aren't rendered on this path. This path is slated for removal.

</aside>

## Per-screen NavBar contributions

Screens can add actions or override the title without writing their own layout, by implementing
`navigationOptions()`:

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

Non-null fields on the returned `NavBarOptions` override the layout's defaults; null fields fall through. Actions
are appended to whatever the layout already declared.

A screen can also opt out of the layout's nav bar entirely — the full-bleed pattern for photo viewers, onboarding
flows, and video screens:

```php
class PhotoViewer extends NativeComponent
{
    protected bool $hidesNavBar = true;
}
```

This is equivalent to returning `NavBarOptions::make()->hidden()` from `navigationOptions()`; if both are set, the
explicit builder wins. It mirrors the tab bar's `$hidesTabBar` / `tabBarOptions()->hidden()`. See
[Hiding the nav bar on a screen](../edge-components/top-bar#hiding-the-nav-bar-on-a-screen) for details.

## Per-screen titles

Override `navTitle()` to give a screen its own title that the layout's `NavBar` can read:

```php
class Profile extends NativeComponent
{
    public function navTitle(): string
    {
        return 'My Profile';
    }
}
```

A `StackLayout` that calls `->title($screen->navTitle())` will then show "My Profile" automatically when this screen
is on top.

## Imperative state changes

If you need to mutate the nav bar at runtime — for example, to flip the title between "Edit" and "Done" — call
`$this->setNavBar([...])`:

```php
class Notes extends NativeComponent
{
    public bool $editing = false;

    public function toggleEdit(): void
    {
        $this->editing = ! $this->editing;

        $this->setNavBar([
            'title' => $this->editing ? 'Editing' : 'Notes',
        ]);
    }
}
```

Imperative state is merged onto the layout's NavBar at the next render, after `navigationOptions()`, and stays until
you set the key again. Supported keys mirror the `NavBar` builder methods: `title`, `subtitle`, `back`,
`backgroundColor`, `textColor`, `font`, `elevation`, `displayMode`, `scrollBehavior`. A `null` value is ignored
rather than clearing the key. It applies to the layout's bar only, not to an inline `<native:top-bar>` (bind that
bar's attributes to properties instead).

For the tab bar, return values from `tabBarOptions()` that depend on the screen's properties — it is called again on
every render:

```php
public function tabBarOptions(): ?TabBarOptions
{
    return TabBarOptions::make()->hidden($this->editing);
}
```

To change the tab bar imperatively, call `$this->setTabBar([...])`:

```php
public function startEditing(): void
{
    $this->editing = true;

    $this->setTabBar(['hidden' => true]);
}
```

It works like `setNavBar()`: the state is merged onto the layout's `TabBar` at the next render, wins over
`tabBarOptions()`, and stays until you set the key again. A `null` value is ignored. Supported keys mirror the
`TabBar` builder methods — `activeColor`, `backgroundColor`, `textColor`, `font`, `labelVisibility`, `labelMaxLines`,
`labelMinScale`, `dark`, `minimizeOnScroll`, `edgeBlur`, `hideOnPush` — plus `hidden` and `highlight` (a tab id) from
`TabBarOptions`. It applies to the layout's tab bar only, not to an inline `<native:bottom-nav>`.

## Inline overrides

Inline chrome and a layout compose. A screen can put its own [`<native:top-bar>`](../edge-components/top-bar) or
[`<native:bottom-nav>`](../edge-components/bottom-nav) at the root of its Blade, and the framework skips the
layout-supplied chrome **for that slot only** — the *other* slot still comes from the layout. This is the override
contract for one-off screens (a chat detail with a custom titled top bar, say) without dropping the layout entirely.

@verbatim
```blade
<native:column class="w-full h-full">
    {{-- Override only the top bar — the layout's tab bar still renders --}}
    <native:top-bar :title="$thread->name" />

    <native:scroll-view class="w-full flex-1">
        {{-- ... --}}
    </native:scroll-view>
</native:column>
```
@endverbatim

The same hoisting powers a screen with **no layout at all**: an inline bar alone still produces real native chrome
(a `NavigationStack` / `TabView` on iOS, a `Scaffold` / `NavigationBar` on Android), with edge-swipe back, large
titles, and Liquid Glass / Material You — identical to what the builders emit. The layout is only worth reaching for
when several screens share the same bar. See each element's page for the full attribute surface:
[Top Bar](../edge-components/top-bar), [Bottom Navigation](../edge-components/bottom-nav), and
[Floating Action Button](../edge-components/fab).

<aside>

The `custom` attribute is the escape hatch: `<native:top-bar custom>` keeps the bar in the content tree as an
ordinary drawn element (for a design a system bar can't express) while *still* suppressing the layout's bar for
that slot.

</aside>
