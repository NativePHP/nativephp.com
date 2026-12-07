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

Give every row a `native:key`, so it stays the same row when others come and go. Any element can be a row: a list item, a column, or a pressable of your own.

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

A click on the row itself calls its `@press`. A `disabled` row calls nothing, and runs none of its actions. `:trailing-menu` puts a menu on the trailing side, which opens while a click on the rest of the row still calls `@press`. It takes the items a [menu](../desktop-features/menus) takes.

## Row actions

The actions of a row are behind a swipe with two fingers, and in the menu a right click on the row opens:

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

A long list may send a `list-placeholder` in place of each row that is far from the view, with the key of the real row. The placeholder is as tall as the row was when the list drew it, so nothing moves. The list measures its rows while it has `on-visible-range`, which also tells your component which rows are near:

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
| `list` | Rows with lines, sections, actions or menus |
| `lazy-stack` | A feed that changes often |
| `lazy-grid` | Cells in columns |
| `virtual-list` | Any number of rows, of which you send the ones near the view alone |

A [scroll view](layout#scroll-view) draws every child, so keep it for a page of content.

## Lazy stacks

A lazy stack is a scrolling column that builds the rows in view and near it. It has no lines, actions or events of its own. With a key on each row, a row that is added above the view moves nothing the user looks at, which suits a feed of events. `content-padding` pads the content inside the area that scrolls:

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

`scrollVirtualListTo($index)` moves the window to a row, and `:auto-scroll-to="$virtualScrollTo"` scrolls the list there. If you write the rows in the list yourself, in place of an `item`, give each a `native:key`. Without one, a row is known by its place, and what the user typed in it stays at that place as the window moves.

## Refreshable

A refreshable scrolls its content on desktop and never calls `on-refresh`, so give the component a button that refreshes it.

## What desktop ignores

| Element | Attribute | Why |
|---|---|---|
| `list`, `refreshable` | `on-refresh`, `@refresh` | Desktop has no pull to refresh. One line in the log says so |
| `list-item` | `tonalElevation`, `shadowElevation` | They are Android's |

A list has no selection of its own, and its rows cannot be reordered or moved through with the arrow keys.
