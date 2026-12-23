---
title: Lists
order: 80
---

A list scrolls its rows, and a `list-item` looks like a row of a list in macOS:

@verbatim
```blade
<native:list class="flex-1" separator>
    @foreach ($contacts as $contact)
        <native:list-item
            native:key="{{ $contact->id }}"
            headline="{{ $contact->name }}"
            supporting="{{ $contact->email }}"
            leadingMonogram="{{ $contact->initials }}"
            @press="open({{ $contact->id }})"
        />
    @endforeach
</native:list>
```
@endverbatim

Give every row a `native:key`, so it stays the same row when others come and go. Any element can be a row: a list item, a column, or a pressable.

## List items

<x-docs.element-shot name="lists" alt="A list with section headers and rows with a photo, a subtitle and a time, beside a grid of photos, as macOS draws them" />

A list item has up to three lines of text, `overline`, `headline` and `supporting`, and something on either side of them. Its attributes are written in camel case:

| Side | Attributes |
|---|---|
| Before the text | `leadingIcon`, `leadingAvatar` (a picture in a circle), `leadingMonogram` (initials), `leadingImage` (a picture in a square), `leadingCheckbox`, `leadingRadio` |
| After the text | `trailingText`, `trailingIcon`, `trailingSwitch`, `trailingCheckbox`, `trailingIconButton` |

A control on a side calls the method `on-leading-change` or `on-trailing-change` names, with its new state, and a `trailingIconButton` calls `on-trailing-press`:

@verbatim
```blade
<native:list-item
    headline="Wi-Fi"
    leadingIcon="wifi"
    :trailingSwitch="$wifi"
    on-trailing-change="setWifi"
/>
```
@endverbatim

A click on the row calls its `@press`, unless the user selects rows in the list, as [Selecting rows](#selecting-rows) shows. A `disabled` row calls nothing. `:trailing-menu` puts a menu on the trailing side, with the items a [menu](../desktop-features/menus) takes, and leaves the click on the rest of the row as it is. A row may also have a menu that opens on a right click, see [Row menus](#row-menus).

## Row actions

The actions of a row show on a two-finger swipe, and in the menu a right click opens:

@verbatim
```blade
<native:list-item
    native:key="{{ $message->id }}"
    headline="{{ $message->subject }}"
    :trailing-actions="[
        [
            'method' => 'archive('.$message->id.')',
            'label' => 'Archive',
            'icon' => 'archivebox',
            'tint' => 'green-500',
        ],
        [
            'method' => 'delete('.$message->id.')',
            'label' => 'Delete',
            'icon' => 'trash',
            'role' => 'destructive',
        ],
    ]"
/>
```
@endverbatim

`:leading-actions` takes the same shape for the other edge. A row with `@swipeDelete` and no trailing actions gets a Delete action that calls it.

## Selecting rows

If you would like the user to select rows, bind the list to a property with `native:model`, and give each row a `value`:

@verbatim
```blade
<native:list class="flex-1" native:model="selected" multiple>
    @foreach ($messages as $message)
        <native:list-item
            native:key="{{ $message->id }}"
            value="{{ $message->id }}"
            headline="{{ $message->subject }}"
            @press="open({{ $message->id }})"
        />
    @endforeach
</native:list>
```
@endverbatim

```php
public array $selected = [];
```

With `multiple`, your property holds an array of the values of the selected rows, in the order of the rows. Without it, the property holds the value of the one selected row, or `null`. A value keeps its type when you echo it alone, as `value="@{{ $message->id }}"` does, so the ids above arrive as integers.

Any element can be a row. A row without a `value` cannot be selected, and neither can a `disabled` one. An `@change` beside `native:model` is called with the new selection, see [Data Binding](../components/data-binding#reacting-to-a-change).

### The mouse and the keyboard

The user selects rows as in any list on a Mac:

- A click selects one row. A Command-click adds a row to the selection or takes it out, and a Shift-click selects every row up to the one clicked.
- Command-A, or Select All in the Edit menu, selects every row.
- The up and down arrow keys move the selection, and extend it while Shift is held.

The selected rows are drawn in the accent color while the list has the focus in the front window, and in gray otherwise. Text and icons on the accent color turn white, unless you gave them a color of their own.

### Pressing a row

In a list the user selects rows in, a click on a row selects it and does not call the row's `@press`. A double click on the row calls it, and so does Return, once for each selected row from the top down. A button, a toggle or a text with a `@press` in the row keeps its own click, and leaves the selection as it is. The row's own `@longPress` and `@doubleTap` are not called.

### Setting the selection in your code

The binding goes both ways. When your code sets the property, the list selects the rows that have those values. A value that no row has is left out of the selection, but it stays in your property. So when your component removes a row the user had selected, take its value out yourself:

```php
public function delete(int $id): void
{
    Message::destroy($id);

    $this->selected = array_values(array_diff($this->selected, [$id]));
}
```

While your app has yet to handle a change of the selection, the list holds back the changes after it and sends only the newest, so a held arrow key does not flood your component with them. A press, a menu item or anything else the user does next is sent after that change, so your method always finds the selection the user saw.

## Row menus

A row may have a `:context-menu`, which opens on a right click, with the items a [menu on an element](../desktop-features/menus#an-element) takes. A `list-item` takes one, and so does a `pressable` row. A `list-item` with [actions](#row-actions) shows them after the items of its menu.

In a list the user selects rows in, a right click opens the row's menu and leaves the selection as it is. The row has a ring around it while its menu is open. Pass each item what it needs to know about its row. A menu often acts on the whole selection when its row is part of it, and on its own row otherwise:

@verbatim
```blade
@use('SuperNative\Desktop\Facades\Menu')

<native:list-item
    native:key="{{ $message->id }}"
    value="{{ $message->id }}"
    headline="{{ $message->subject }}"
    :context-menu="[
        Menu::item('Archive')->clicked(fn () => $this->archive($message->id)),
    ]"
/>
```
@endverbatim

```php
public function archive(int $id): void
{
    $ids = in_array($id, $this->selected, true) ? $this->selected : [$id];

    Message::whereIn('id', $ids)->update(['archived' => true]);
}
```

## Animated changes

A list animates its rows when your component moves, adds or removes them, as a [sorted list](drag-and-drop#animating-changes) does. A row that moves slides to its new place, a new row fades in, and a row that goes away fades out. The `native:key` of each row is how the list knows it is the same row.

Nothing animates when a window first shows a component, after a hot reload or after `Window::reload()`. When the user has turned on Reduce Motion in macOS, the rows change without animating. A virtual list and a lazy stack do not animate their rows.

## Sections and headers

Rows may be grouped in a `list-section` with a `header` and a `footer`. A list with sections is drawn grouped, unless it is `plain`. A `sticky-header` stays in view over the rows after it:

@verbatim
```blade
<native:list class="flex-1">
    @foreach ($groups as $letter => $people)
        <native:sticky-header class="px-4 py-1 bg-zinc-100 dark:bg-zinc-800">
            <native:text class="text-xs font-semibold">{{ $letter }}</native:text>
        </native:sticky-header>

        @foreach ($people as $person)
            <native:list-item native:key="{{ $person->id }}" headline="{{ $person->name }}" />
        @endforeach
    @endforeach
</native:list>
```
@endverbatim

`separator` draws a line between rows, and `row-color` gives each row a background. A list has the background of the system, and `transparent` or a `bg-*` class replaces it. With `horizontal`, a list is a strip that scrolls sideways.

## Loading more

A list tells your component how the user scrolls through it:

| Attribute | Your method is given |
|---|---|
| `on-end-reached` | Nothing. It is called as the last rows come into view, three rows ahead unless you give an `end-reached-buffer` |
| `on-visible-range` | The first and the last row in view, each time either moved ten rows, or `visible-range-step` rows |
| `on-scroll-end` | The first and the last row in view, when a scroll has come to rest |

@verbatim
```blade
<native:list class="flex-1" on-end-reached="loadMore">
    @foreach ($orders as $order)
        <native:list-item native:key="{{ $order->id }}" headline="{{ $order->number }}" />
    @endforeach
</native:list>
```
@endverbatim

```php
public function loadMore(): void
{
    $this->perPage += 50;
}
```

With `:auto-scroll-to="$index"` the list scrolls to the row at that index, once each time the index is another one.

### Placeholders for rows far away

A long list may send a `list-placeholder`, with the key of the real row, in place of each row far from the view. The placeholder keeps the height the row had, so nothing moves. The list measures its rows while it has `on-visible-range`, which also tells your component which rows are near:

@verbatim
```blade
<native:list class="flex-1" on-visible-range="showRange">
    @foreach ($messages as $index => $message)
        @if ($index >= $first - 20 && $index <= $last + 20)
            <native:list-item native:key="{{ $message->id }}" headline="{{ $message->subject }}" />
        @else
            <native:list-placeholder native:key="{{ $message->id }}" />
        @endif
    @endforeach
</native:list>
```
@endverbatim

```php
public int $first = 0;

public int $last = 30;

public function showRange(int $first, int $last): void
{
    $this->first = $first;
    $this->last = $last;
}
```

## Which element to use

| Element | Use it for |
|---|---|
| `list` | Rows with lines, sections, actions, menus or a selection |
| `lazy-stack` | A feed that changes often |
| `lazy-grid` | Cells in columns |
| `virtual-list` | Any number of rows, of which you send the ones near the view alone |

A [scroll view](../layout/scroll-views) draws every child, so keep it for a page of content.

## Lazy stacks

A lazy stack is a scrolling column that builds only the rows in view and near it, with no lines, actions or events. With a key on each row, a row added above the view moves nothing the user looks at. `content-padding` pads the content inside the area that scrolls:

@verbatim
```blade
<native:lazy-stack class="w-full flex-1 gap-2" content-padding="16">
    @foreach ($events as $event)
        <native:list-item native:key="{{ $event->id }}" headline="{{ $event->title }}" />
    @endforeach
</native:lazy-stack>
```
@endverbatim

## Grids

A lazy grid places its children in `columns`, 2 by default, and scrolls. The `gap-*` class or a `:gap` spaces the cells, and `grid-cols-4` is the same as `:columns="4"`:

@verbatim
```blade
<native:lazy-grid :columns="4" class="flex-1 gap-3">
    @foreach ($photos as $photo)
        <native:image
            native:key="{{ $photo->id }}"
            src="{{ $photo->url }}"
            class="h-32 rounded-md"
            fit="cover"
        />
    @endforeach
</native:lazy-grid>
```
@endverbatim

Each cell fills the width of its column. With `horizontal`, `columns` is the number of rows and the grid scrolls sideways.

## Virtual lists

A virtual list asks for the rows it needs, so your component loads only those. The `HasVirtualListWindow` trait keeps track of them, and `item` names a view that draws one row, with its `$index`:

@verbatim
```blade
<native:virtual-list
    class="w-full flex-1"
    :count="$total"
    :from="$virtualWindowFrom"
    :to="$virtualWindowTo"
    item="contacts.row"
    on-window-change="setVirtualWindow"
/>
```
@endverbatim

```php
use SuperNative\Core\Edge\Concerns\HasVirtualListWindow;
use SuperNative\Core\Edge\NativeComponent;

class Contacts extends NativeComponent
{
    use HasVirtualListWindow;

    public int $total = 0;

    public function mount(): void
    {
        $this->total = Contact::count();
    }
}
```

`scrollVirtualListTo($index)` moves the window to a row, and `:auto-scroll-to="$virtualScrollTo"` scrolls the list there. If you write the rows yourself, in place of an `item`, give each a `native:key`, or what the user typed in a row stays at its place as the window moves.

## What desktop ignores

A Mac has no pull to refresh, so a list ignores `on-refresh` and `@refresh`, with one line in the log. Put a button that loads the content again above the list instead.

The user cannot drag the rows of a list into a new order. A `native:column` with `native:sort` can, see [Sorting a list](drag-and-drop#sorting-a-list).
