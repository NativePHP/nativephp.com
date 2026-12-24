---
title: Virtual List
order: 455
---

## Overview

Renders only the visible slice of a large collection. Where [`<native:list>`](list) builds every row, a virtual
list emits just the rows inside the current window — so a 10,000-item list paints instantly and stays smooth,
because PHP only ever builds ~80 rows at a time. The native side fires a window-change callback as the user
scrolls, and the next render emits the new slice.

@verbatim
```blade
<native:virtual-list
    :count="$total"
    :from="$virtualWindowFrom"
    :to="$virtualWindowTo"
    item="native.rows.contact"
    on-window-change="setVirtualWindow" />
```
@endverbatim

## Props

- `count` - Total number of items in the full collection (required, int). Native lays out this many slots, and no
  rows are emitted while it is `0`.
- `from` - Absolute index of the first row to emit (optional, int, default: `0`). `windowFrom` and `window_from` are
  also accepted. There is no kebab-case `window-from` spelling.
- `to` - Absolute index of the last row to emit, inclusive (optional, int, default: `from + 29`). `windowTo` and
  `window_to` are also accepted. Always pass `to` along with `from`: native compares the visible rows against both
  ends to decide when to ask for a new window, so a missing `to` makes it ask straight away.
- `item` - Name of a Blade view rendered once per index in the window (required, string). The view receives only
  `$index`, the row's absolute index: it doesn't see the screen's other variables, so look the row up from there.
- `on-window-change` - Component method called with `(int $from, int $to)` when the visible rows come near either
  end of the window (optional, string). `onWindowChange` is also accepted.
- `overscan` - Rows to request on each side of the visible ones (optional, int, default: `30`). Native asks for a
  new window, from the first visible row minus `overscan` to the last plus `overscan`, once the visible rows come
  within a third of `overscan` of either end of the current window.
- `estimated-row-height` - Height in points of the empty slot drawn for a row outside the window (optional, float,
  default: `56`). Set it close to your real row height so the scroll position doesn't jump as rows arrive.
  `estimatedRowHeight` is also accepted.
- `auto-scroll-to` <x-docs.version-badge package="mobile-ui" since="0.9" /> - Open the list with this absolute row
  at the top (optional, int). The list scrolls when it is
  created and again when the index changes, never while it stays the same. A negative index turns it off, and an
  index past `count` waits until that slot exists. The window has to hold the row, or native draws an empty slot
  there: use [`scrollVirtualListTo()`](#jumping-to-a-row). `autoScrollTo` is also accepted.
- `shows-indicators` - Show the scroll indicator (optional, boolean, default: `true`) [iOS]. Bind it to turn it off:
  `:shows-indicators="false"`. `showsIndicators` is also accepted.
- `transparent` - Let the screen behind the list show through instead of the system list background (optional,
  boolean, default: `false`) [iOS]
- `scroll-y` / `scroll-x` <x-docs.version-badge since="4.10.2" /> <x-docs.version-badge package="mobile-ui" since="0.12.2" /> - A
  [`SharedValue`](../digging-deeper/native-motion#scrolling) that follows the scroll position, in points from the start
  of the content (optional)

`<native:virtual-list />` is self-closing — the `item` view is the row template, not slot content.

## Windowing with the trait

Use the `HasVirtualListWindow` trait on your component. It supplies the `$virtualWindowFrom` / `$virtualWindowTo`
state (defaulting to a `0–79` first-paint window) and the `setVirtualWindow()` handler you point `on-window-change`
at:

```php
use Native\Mobile\Edge\Concerns\HasVirtualListWindow;

class ContactsScreen extends NativeComponent
{
    use HasVirtualListWindow;

    public function render(): View
    {
        return view('native.contacts', [
            'total' => Contact::count(),
        ]);
    }
}
```

The row view renders one item by absolute index:

@verbatim
```blade static
{{-- resources/views/native/rows/contact.blade.php --}}
@php $contact = \App\Models\Contact::orderBy('id')->skip($index)->first(); @endphp

<native:list-item headline="{{ $contact->name }}" supporting="{{ $contact->email }}" />
```
@endverbatim

### `HasVirtualListWindow` state

- `$virtualWindowFrom` - Absolute index of the first row to emit (int, default: `0`)
- `$virtualWindowTo` - Absolute index of the last row to emit, inclusive (int, default: `79`). The 80-row first window
  covers the first paint on any phone, with room to scroll before native asks for another
- `$virtualScrollTo` - The row last passed to `scrollVirtualListTo()`, for the list's `:auto-scroll-to` (?int,
  default: `null`)

### `HasVirtualListWindow` methods

- `setVirtualWindow(int $from, int $to)` - Record the window native asked for. `from` is clamped to `0` and `to` to
  at least `from`
- `scrollVirtualListTo(int $index)` <x-docs.version-badge since="4.7" /> - Show absolute row `$index`:
  move the window so it starts a little above the row, keeping its size, and set `$virtualScrollTo`.
  Pass a zero-based index across the whole list, not an offset within the window. A negative argument selects
  row `0` rather than turning off scrolling.

### Jumping to a row

To open the list at a row, or jump to one later, call `scrollVirtualListTo()` and bind `$virtualScrollTo` to
`auto-scroll-to`. The row is in the same render that scrolls to it, so it draws in place of an empty slot:

```php
public function mount(int $contactIndex): void
{
    $this->scrollVirtualListTo($contactIndex);
}
```

@verbatim
```blade static
<native:virtual-list
    :count="$total"
    :from="$virtualWindowFrom"
    :to="$virtualWindowTo"
    :auto-scroll-to="$virtualScrollTo"
    item="native.rows.contact"
    on-window-change="setVirtualWindow" />
```
@endverbatim

A `null` `$virtualScrollTo` leaves the list where it is.

<aside>

One virtual list per screen for now: the trait holds a single window. For small collections, plain
[`<native:list>`](list) is simpler — reach for virtualization when the row count is large enough that building them
all would stutter. To keep a `<native:list>` but send only the rows near the screen, see
[Placeholder rows](list#placeholder-rows).

</aside>

## Element

```php
use Native\Mobile\UI\Elements\NativeVirtualList;

NativeVirtualList::make(...$rows)
    ->showsIndicators(false)
    ->autoScrollTo($index);
```

- `make(Element ...$children)` - Create a virtual list from the rows of the current window
- `showsIndicators(bool $value = true)` - Show the scroll indicator [iOS]
- `autoScrollTo(int $index)` - Open the list with this absolute row at the top
- `transparent(bool $value = true)` - Let the screen behind show through [iOS]

`count`, the window and `on-window-change` have no fluent setters; set them through Blade attributes.
