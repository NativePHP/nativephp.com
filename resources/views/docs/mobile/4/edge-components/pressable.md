---
title: Pressable
order: 290
---

## Overview

A touch-sensitive container that wraps its children in a tappable area. Pressable is structurally identical to a column
but is specifically designed for handling tap and long-press gestures on a group of elements.

While any element can handle `@press` and `@longPress` events, `<native:pressable>` makes the intent explicit and
provides a clear tap target that wraps multiple children.

@verbatim
```blade
<native:pressable @press="openAccount" class="w-full p-4 rounded-xl bg-theme-surface border border-theme-outline">
    <native:text class="text-lg font-semibold text-theme-on-surface">Account</native:text>
    <native:text class="text-sm text-theme-on-surface-variant">Signed in as {{ $name }} — tap anywhere on the card</native:text>
</native:pressable>
```
@endverbatim

`@press` names a method on your component — declare `public function openAccount(): void` and it runs when any
part of the card is tapped.

## Props

All [shared layout and style attributes](layout) are supported, plus:

- `menu` - Attach a tap-to-open dropdown; opening the menu shadows `@press`. See [Menus](menus)
- `context-menu` - Attach the same kind of menu items, opened by a long press instead. A tap still runs `@press`. See
  [Context menu](#context-menu)
- `@navigate` - Navigate directly from the view, with no component method. See [Routing](../the-basics/routing#navigating-from-blade)
- `disabled` - Stops `@press`, `@longPress`, `@doubleTap` and the press-down and press-up handlers, and announces the pressable as unavailable (optional, boolean, default: `false`). Style the disabled look yourself.
- `a11y-role`, `a11y-checked`, `a11y-selected`, `a11y-expanded`, `a11y-state`, `a11y-error`, `a11y-value`, `:a11y-actions` - See [Composing your own controls](../digging-deeper/accessibility#composing-your-own-controls).

## Events

- `@press` - Component method to call on tap
- `@longPress` - Component method to call on long press
- `@doubleTap` - Component method to call on double tap
- `@pressDown` - Component method to call the moment a finger touches down, before the tap completes
- `@pressUp` - Component method to call when the finger lifts or the touch is cancelled (for example, a system
  gesture takes it over). Every `@pressDown` is followed by a `@pressUp`, so a held control is never left stuck down

`@tap`, `@longTap`, `@tapDown` and `@tapUp` are aliases of `@press`, `@longPress`, `@pressDown` and `@pressUp`. Use
whichever spelling you prefer.

## Children

Accepts any EDGE elements as children. Children are arranged vertically (like a column).

## Examples

### Tappable list item

@verbatim
```blade
@foreach($items as $item)
    <native:pressable
        @press="selectItem({{ $item->id }})"
        class="w-full px-4 py-3"
    >
        <native:row :gap="12" class="items-center">
            <native:icon name="folder" :size="24" color="#3B82F6" />
            <native:column :gap="2" class="flex-1">
                <native:text class="text-base font-medium text-theme-on-surface">{{ $item->name }}</native:text>
                <native:text class="text-sm text-theme-on-surface-variant">{{ $item->subtitle }}</native:text>
            </native:column>
            <native:icon name="forward" :size="16" color="#94A3B8" />
        </native:row>
    </native:pressable>
    @unless($loop->last)
        <native:divider />
    @endunless
@endforeach
```
@endverbatim

Interpolate arguments straight into the handler — each row calls `selectItem()` on your component with its own id.

### Card with tap and long press

@verbatim
```blade
@foreach ($posts as $post)
    <native:pressable
        @press="openDetail({{ $post->id }})"
        @longPress="showOptions({{ $post->id }})"
        class="w-full p-4 mb-3 rounded-2xl gap-2 bg-theme-surface"
        :elevation="2"
    >
        <native:text class="text-lg font-bold text-theme-on-surface">{{ $post->title }}</native:text>
        <native:text class="text-base text-theme-on-surface-variant">{{ $post->excerpt }}</native:text>
    </native:pressable>
@endforeach
```
@endverbatim

A tap calls `openDetail()`; holding the card calls `showOptions()` instead — one pressable can route each gesture to
a different component method.

### Navigation with @navigate

@verbatim
```blade
@foreach ($items as $item)
    <native:pressable @navigate="'/detail/' . $item->id" class="w-full px-4 py-3">
        <native:text class="text-base text-theme-on-surface">{{ $item->name }}</native:text>
    </native:pressable>
@endforeach
```
@endverbatim

### Context menu

`:context-menu` takes the same items as `:menu`, but opens them on a long press and leaves the tap to `@press`, like a
row in a list of conversations: tap to open it, press and hold for Pin or Delete. It's the platform's own context menu:
on iOS the element lifts and the haptic plays, and on Android the dropdown opens where the finger is.

Build the items in your component, as for `:menu`:

```php
use Native\Mobile\Edge\Layouts\Builders\NavAction;

public function threadMenu(int $id): array
{
    return [
        NavAction::make('pin')->label('Pin')->press("pin({$id})"),
        NavAction::divider(),
        NavAction::make('delete')->icon('trash')->label('Delete')->press("delete({$id})")->destructive(),
    ];
}
```

@verbatim
```blade
@foreach ($threads as $thread)
    <native:pressable
        @press="open({{ $thread->id }})"
        :context-menu="$this->threadMenu($thread->id)"
        class="w-full px-4 py-3"
    >
        <native:text class="text-base text-theme-on-surface">{{ $thread->subject }}</native:text>
    </native:pressable>
@endforeach
```
@endverbatim

- A pressable takes `:menu` or `:context-menu`, not both. Passing both throws an `InvalidArgumentException`.
- Don't combine `:context-menu` with `@longPress`: both want the same gesture.
- Items can be `NavAction` builders or pre-built `TopBarAction` elements. See [Menus](menus) for the item API.

## Press feedback

Give the pressable a tactile response while it's held down. These run on the native thread with no PHP round-trip, so
the animation stays smooth even while a handler is dispatching:

- `press-scale` - Scale factor while pressed (e.g. `0.92` to shrink slightly)
- `press-opacity` - Opacity while pressed (e.g. `0.85` to dim)
- `press-translate-y` - Vertical offset in points while pressed (e.g. `3` to nudge down)

Without any `press-*` prop, Android shows the Material ripple on a tap and iOS shows no feedback. Setting any `press-*`
prop turns the Android ripple off.

@verbatim
```blade
<native:pressable
    @press="openDetail"
    :press-scale="0.92"
    :press-opacity="0.85"
    :press-translate-y="3"
    class="w-full p-4 rounded-2xl gap-1 bg-theme-surface-variant"
>
    <native:text class="text-lg font-bold text-theme-on-surface">Press and hold</native:text>
    <native:text class="text-sm text-theme-on-surface-variant">The card scales down, dims, and nudges while pressed.</native:text>
</native:pressable>
```
@endverbatim

For the full animation system — shared values, gesture-driven animation, and transitions — see
[Gestures & Animation](../digging-deeper/gestures).

## Element

```php
use Native\Mobile\Edge\Elements\Pressable;

Pressable::make($child1, $child2)
    ->onPress('handleTap')
    ->onLongPress('showOptions');
```

- `make(Element ...$children)` - Create a pressable with children. Inherits the standard layout / style API from
  the base `Element` class
- `onPress(string $method)` / `onTap(string $method)` - Tap handler
- `onLongPress(string $method)` - Long-press handler
- `onDoubleTap(string $method)` - Double-tap handler
- `onPressDown(string $method)` - Touch-down handler
- `onPressUp(string $method)` - Touch-up handler, also run when the touch is cancelled

These `on*()` methods come from the base `Element` class, so every element has them. `:menu` and `:context-menu`
have no fluent equivalent; set them from Blade.
