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
public function sortTasks(int $id, int $position): void
{
    Task::findOrFail($id)->moveTo($position);
}
```

When the user drops an item, the method gets its `native:sort:item` value and its new position, counted from zero. The value keeps its type when the attribute holds a single echo, so `native:sort:item="@{{ $task->id }}"` hands your method an integer. A value written as text, such as `native:sort:item="todo-7"`, is a string. An item dropped back where it started calls nothing.

Saving the new order is up to you, as it is with Livewire. The list shows the move at once and then follows your component's next render, so the order you render is the one that stays.

The items must be the direct children of the list. A `native:row` sorts from left to right, and any other list from top to bottom. Each item also has the VoiceOver actions Move up and Move down, which call your method as a drag would. The rows of a [`native:list`](lists) do not sort yet, so sort a `native:column` instead.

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
public function sortColumns(int $id, int $position): void
{
    Column::findOrFail($id)->moveTo($position);
}

public function moveCard(int $id, int $position, int $columnId): void
{
    Card::findOrFail($id)->moveTo($position, $columnId);
}
```

<x-docs.gallery-window name="drag-drop-board" alt="A project board while a card is dragged from In progress to Review: a picture of the card follows the pointer, a faded copy shows where it will land, and the Review column is tinted" />

A card dropped in another column calls `moveCard()` once, with the id of the column it landed in. Only the list an item lands in calls its method, and the list it left is not told. The group id keeps its type, as the item does. A group also reaches across your app's windows, so a card dragged to a list in another window calls the method of that window's component.

The column header is a `native:sort:handle`, so the user drags a column by its header, and a drag on a card moves the card.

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

`native:drop="files"` makes an element take files dragged from Finder or another app. When the user drops them, the method that `@drop` names gets their absolute paths. A dropped folder comes as a path too, so the method below keeps the files alone:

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

`@drop` needs `native:drop`: an element without it takes no drops, whatever its `@drop` says. `native:drop="text"` takes text dragged from another app and hands your method a string. `native:drop="urls"` takes links, such as one dragged from a browser's address bar, as an array of URLs. Files go to a `files` target only, so a `urls` or `text` target does not take them.

A drop target reacts only to the drags it takes, so you may wrap a whole window in a `native:drop="files"` target. Sorting cards inside it does not style the target or call its `@drop`, and a file dragged over a sorted list opens no gap in it. When targets lie inside each other, a drop lands on the innermost one that takes it.

## Dropping items outside a list

`native:drop` may also name a sort group. The element then takes the items of that group, and your method gets the item's value and the group id of the list it came from, or `null` when that list has none:

@verbatim
```blade
<native:row
    native:drop="cards"
    @drop="archive"
    class="px-4 py-2 rounded-full border-2 border-black/15 drag-over:border-rose-500 drag-over:bg-rose-500/15"
>
    <native:text>Archive</native:text>
</native:row>
```
@endverbatim

```php
public function archive(int $id, int $fromColumnId): void
{
    Card::findOrFail($id)->archive();
}
```

## Styling a drag

While the user drags, a picture of the item follows the pointer, and the item itself waits in the list at the spot where it will land. The list makes room for it there, and closes the gap as the pointer moves on. The picture shows the item as it looks in the list.

`dragging:` classes style the waiting item:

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

Without `dragging:` classes, the waiting item is faded to 40 percent of its opacity. Any `dragging:` class turns the fade off, so add `dragging:opacity-50` if you would like the item faded as well.

`drag-over:` classes style a list or a drop target while a drag it takes is over it. On an element around a list or a target, such as each column of the board, they apply while the drag would land inside it. That is how the board's columns and the file drop zone above light up.

Both prefixes take a background color, a border color, a border width such as `border-2`, a radius such as `rounded-lg`, and `opacity-*`. The colors also take `dark:`, as in `dark:drag-over:bg-sky-950`.

## On iOS and Android

Drag and drop is drawn on the Mac only for now. On iOS and Android, a sorted list shows as a plain list, drop targets take nothing, and the log says so once.
