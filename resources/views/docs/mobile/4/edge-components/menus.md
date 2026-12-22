---
title: Menus
order: 275
---

## Overview

A menu is a tap-to-open dropdown (SwiftUI `Menu` / Compose `DropdownMenu`) attached to a component. It isn't a
standalone element — you build a list of actions and attach it with an attribute:

- `:menu` on a [button](button) or [pressable](pressable) — tapping opens the menu instead of firing `@press`.
- `:context-menu` on a [pressable](pressable) — pressing and holding opens the menu; a tap still fires `@press`.
- `:trailing-menu` on a [list item](list) — opens from the row's trailing edge.
- `items()` on a nav-bar action — see [Menus in the nav bar](#menus-in-the-nav-bar) below.

All of them share one item model: an array of `NavAction`, the same builder used
[throughout layouts](../the-basics/layouts#builder-reference). An entry can also be a `TopBarAction` element you
built yourself; anything else in the array is skipped.

## Building the items

Each item is a `NavAction`. Give it an id, an [icon](icon), a label, and a `press()` handler; insert
`NavAction::divider()` for a separator and `->destructive()` to tint an item as dangerous:

```php
use Native\Mobile\Edge\Layouts\Builders\NavAction;

$menu = [
    NavAction::make('export_pdf')->icon('doc')->label('Export as PDF')->press('exportPdf'),
    NavAction::make('export_csv')->icon('tablecells')->label('Export as CSV')->press('exportCsv'),
    NavAction::divider(),
    NavAction::make('delete')->icon('trash')->label('Delete')->press('delete')->destructive(),
];
```

Build the array in your component (in `render()`, `mount()`, or a helper) and pass it to the attribute.

## Attaching to a button or pressable

@verbatim
```blade
{{-- Button: the menu replaces @press --}}
<native:button label="Export" :menu="$menu" />

{{-- Pressable: any content becomes the tap target --}}
<native:pressable :menu="$menu">
    <native:icon name="ellipsis" />
</native:pressable>
```
@endverbatim

When `:menu` is set, tapping opens the menu — it shadows the element's own `@press`.

## Context menus

Use `:context-menu` on a pressable for a menu that opens on a long press while a tap keeps doing its normal job — a
row in a list of conversations that opens on tap and offers Pin, Mute and Delete on press-and-hold:

@verbatim
```blade
<native:pressable @press="open({{ $chat->id }})" :context-menu="$chatMenu">
    <native:text>{{ $chat->name }}</native:text>
</native:pressable>
```
@endverbatim

It's the platform's own context menu: on iOS the element lifts out of the screen with a haptic, on Android a dropdown
opens where the finger is. It takes the same items as `:menu`.

- A pressable takes `:menu` or `:context-menu`, not both — setting both throws an `InvalidArgumentException`.
- Don't combine it with `@longPress`, which wants the same gesture.
- `:contextMenu` is accepted as the camelCase spelling.

## Attaching to a list item

Use `:trailing-menu` to open a menu from a row's trailing edge — a common pattern for per-row actions:

@verbatim
```blade
@foreach ($conversations as $chat)
    <native:list-item
        headline="{{ $chat->name }}"
        supporting="{{ $chat->preview }}"
        :trailing-menu="$rowMenu"
    />
@endforeach
```
@endverbatim

## Menus in the nav bar

The same `NavAction` builder powers pull-down menus on nav-bar (top bar) actions. Give an action sub-items
with `items()` and it renders as a menu that drops from the bar button instead of firing a plain press:

```php
use Native\Mobile\Edge\Layouts\Builders\NavAction;
use Native\Mobile\Edge\Layouts\Builders\NavBarOptions;

public function navigationOptions(): ?NavBarOptions
{
    return NavBarOptions::make()
        ->action(
            NavAction::make('share')
                ->icon('share')
                ->a11yLabel('Share')
                ->press('share')
        )
        ->action(
            NavAction::make('more')
                ->icon('ellipsis')
                ->a11yLabel('More options')
                ->items([
                    NavAction::make('mute')
                        ->label('Mute')
                        ->icon(ios: 'bell.slash', android: 'notifications_off')
                        ->press('mute'),
                    NavAction::make('pin')->label('Pin')->icon('pin')->press('pin'),
                    NavAction::divider(),
                    NavAction::make('delete')
                        ->label('Delete')
                        ->icon('trash')
                        ->press('delete')
                        ->destructive(),
                ])
        );
}
```

Here `share` stays a plain press, while `more` opens a native pull-down (SwiftUI `Menu` / Compose `DropdownMenu`)
with dividers and destructive tinting, exactly like the inline menus above. This works in both stack and tab
layouts — you can also attach it directly in a layout definition via `NavBar::make()->action(...)` in your
layout's `navBar()`.

The inline `<native:top-bar>` builds the same menu from nested `<native:top-bar-action>` elements — see
[Action menus](top-bar#action-menus). Bottom-nav / tab-bar items don't support menus.

## Item reference

The menu-relevant `NavAction` methods:

- `make(string $id)` — create an item with a unique id
- `icon(?string $name = null, ios:, android:)` — a leading [icon](icon)
- `label(string)` — the row text
- `press(string $method)` — the component method to call when chosen
- `url(string)` — navigate to a URL instead of calling a method
- `items(array $items)` — sub-items that turn a nav-bar action into a pull-down menu (nav-bar actions only)
- `a11yLabel(string)` — screen-reader label for icon-only nav-bar actions. A `:menu`, `:context-menu` or
  `:trailing-menu` row reads it in place of its `label`
- `destructive(bool = true)` — tint the item as destructive
- `NavAction::divider()` — a separator row
- `subtitle(?string)` — a smaller second line under the label, such as an account's handle under its name
- `image(?string $url)` — a picture (an avatar, say) drawn in place of the icon. The icon shows until it loads and
  stays if it fails, so set both
- `imageShape(string)` — `circle` (default) or `rounded` (a rounded square); anything else throws
- `checked(bool = true)` — a tick beside the row, for the option that's picked or a setting that's on
- `disabled(bool = true)` — grey the item out and ignore taps: a nav-bar action, one of its menu rows, or a `:menu`,
  `:context-menu` or `:trailing-menu` row

`subtitle()`, `image()`, `imageShape()` and `checked()` are drawn in `:menu`, `:context-menu` and `:trailing-menu`
rows; nav-bar menus don't draw them yet. All of these are re-read on every render, so
`->checked($this->sort === 'name')` follows the screen's state.

See the [`NavAction` builder](../the-basics/layouts#builder-reference) for the full list.
