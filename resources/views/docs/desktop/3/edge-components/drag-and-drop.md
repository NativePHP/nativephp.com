---
title: Drag and Drop
order: 140
---

Add `native:sort` to a list and the user may reorder its items by dragging them. It works like Livewire's [`wire:sort`](https://livewire.laravel.com/docs/4.x/wire-sort): name a method of your component on the list, and give each item a `native:sort:item` value:

@verbatim
```blade
<native:column native:sort="sortTasks" class="gap-2">
    @foreach ($tasks as $task)
        <native:row
            native:key="{{ $task->id }}"
            native:sort:item="{{ $task->id }}"
            class="p-3 rounded-lg bg-white dark:bg-white/10"
        >
            <native:text>{{ $task->title }}</native:text>
        </native:row>
    @endforeach
</native:column>
```
@endverbatim

```php
public function sortTasks($id, $position): void
{
    Task::findOrFail($id)->moveTo($position);
}
```

When the user drops an item, the method gets its `native:sort:item` value and its new position, counted from zero. Saving the new order is up to you, as it is with Livewire. The list shows the move at once and then follows your component's next render, so the order you render is the one that stays.

## Moving items between lists

Lists with the same `native:sort:group` trade items, and `native:sort:group-id` tells your method which list an item landed in. Sorts may nest, so a board may sort its columns as well as the cards in each column:

@verbatim
```blade
<native:row native:sort="sortColumns" class="gap-4">
    @foreach ($columns as $column)
        <native:column
            native:key="{{ $column->id }}"
            native:sort:item="{{ $column->id }}"
            class="w-64 p-2.5 gap-2.5 rounded-2xl bg-black/5 dark:bg-white/5 drag-over:bg-sky-500/15"
        >
            <native:row native:sort:handle class="px-1.5 gap-2 items-center">
                <native:text class="flex-1 font-bold">{{ $column->name }}</native:text>
                <native:badge :count="$column->cards->count()" />
            </native:row>

            <native:column
                native:sort="moveCard"
                native:sort:group="cards"
                native:sort:group-id="{{ $column->id }}"
                class="flex-1 gap-2"
            >
                @foreach ($column->cards as $card)
                    <native:column
                        native:key="{{ $card->id }}"
                        native:sort:item="{{ $card->id }}"
                        class="p-3 rounded-xl bg-white dark:bg-white/10"
                    >
                        <native:text>{{ $card->title }}</native:text>
                    </native:column>
                @endforeach
            </native:column>
        </native:column>
    @endforeach
</native:row>
```
@endverbatim

```php
public function sortColumns($id, $position): void
{
    Column::findOrFail($id)->moveTo($position);
}

public function moveCard($id, $position, $columnId): void
{
    Card::findOrFail($id)->moveTo($position, $columnId);
}
```

<x-docs.gallery-window name="drag-drop-board" alt="A project board while a card is dragged from In progress to Review: a picture of the card follows the pointer, a faded copy shows where it will land, and the Review column is tinted" />

A card dropped in another column calls `moveCard()` once, with the id of the column it landed in, as Livewire does. The column header is a `native:sort:handle`, so the user drags a column by its header, and a drag on a card moves the card.

## Handles and ignored elements

An item may be dragged by any part of it. When it holds a `native:sort:handle`, as each column of the board does, a drag starts only on the handle. `native:sort:ignore` keeps a part of the item out of the drag, so a button in a card still takes its click:

@verbatim
```blade
<native:row native:sort:item="{{ $card->id }}" class="p-3 gap-2 items-center rounded-xl bg-white">
    <native:text class="flex-1">{{ $card->title }}</native:text>
    <native:button native:sort:ignore @press="edit({{ $card->id }})">Edit</native:button>
</native:row>
```
@endverbatim

## Dropping files from other apps

`native:drop="files"` makes an element take files dragged from Finder or another app. When the user drops them, the method that `@drop` names gets their absolute paths:

@verbatim
```blade
<native:column class="w-full h-full p-6 gap-4">
    <native:column
        native:drop="files"
        @drop="process"
        class="h-40 items-center justify-center rounded-2xl border-2 border-black/15 dark:border-white/15 drag-over:border-sky-500 drag-over:bg-sky-500/10"
    >
        <native:text class="text-black/55 dark:text-white/55">Drop files to count their lines</native:text>
    </native:column>

    @foreach ($files as $file)
        <native:row class="gap-3">
            <native:text class="flex-1">{{ $file['name'] }}</native:text>
            <native:text class="text-black/55 dark:text-white/55">{{ $file['size'] }}</native:text>
            <native:text class="text-black/55 dark:text-white/55">{{ $file['lines'] }} lines</native:text>
        </native:row>
    @endforeach
</native:column>
```
@endverbatim

```php
use Illuminate\Support\Facades\File;
use Illuminate\Support\Number;

public array $files = [];

public function process(array $paths): void
{
    foreach (array_filter($paths, 'is_file') as $path) {
        $this->files[] = [
            'name' => basename($path),
            'size' => Number::fileSize(filesize($path)),
            'lines' => File::lines($path)->count(),
        ];
    }
}
```

<x-docs.gallery-window name="drag-drop-files" alt="A file drop zone above a list of dropped files, each with its name, its size and its number of lines" />

The method runs in your app's PHP, and no window draws while it runs. For large files, hand the paths to an [async task](../background-work/async-tasks).

`native:drop="text"` takes text dragged from another app and hands your method a string. `native:drop="urls"` takes links, such as one dragged from a browser's address bar, as an array of URLs.

A drop target reacts only to the drags it takes, so you may wrap a whole window in a `native:drop="files"` target. Sorting cards inside it does not style the target or call its `@drop`, and a file dragged over a sorted list opens no gap in it.

## Dropping items outside a list

`native:drop` may also name a sort group. The element then takes items of that group, and your method gets the item's value and the group id of the list it came from:

@verbatim
```blade
<native:button native:drop="cards" @drop="archive">Archive</native:button>
```
@endverbatim

```php
public function archive($id, $fromColumnId): void
{
    Card::findOrFail($id)->archive();
}
```

## Styling a drag

While the user drags, a picture of the item follows the pointer, and the item itself waits in the list at the spot where it will land. The list makes room for it there, and closes the gap as the pointer moves on.

By default the waiting item is faded. Give it `dragging:` classes to style it your way:

@verbatim
```blade
<native:column
    native:sort:item="{{ $card->id }}"
    class="p-3 rounded-xl border border-transparent bg-white dragging:border-sky-500 dragging:bg-sky-500/10"
>
    <native:text>{{ $card->title }}</native:text>
</native:column>
```
@endverbatim

`drag-over:` classes style a drop target while a drag it takes is over it, or over a list inside it. That is how the board's columns and the file drop zone above light up. Both prefixes work on the same classes as [`dark:`](../components/styling#dark-mode).

## On iOS and Android

Drag and drop is drawn on the Mac only for now. On iOS and Android, a sorted list shows as a plain list, drop targets take nothing, and the log says so once.
