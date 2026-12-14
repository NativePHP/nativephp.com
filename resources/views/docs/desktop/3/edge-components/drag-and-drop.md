---
title: Drag and Drop
order: 140
---

Drag and drop covers sorting and dropping, which you write differently:

- **Sorting** lets the user reorder the items of a list, or move them to another list. The list names its method with `native:sort`.
- **Dropping** lets an element take files, text or links dragged in from other apps. The element names its method with `@drop`.

An item the user sorts never reaches a `@drop`, and a file from Finder never lands in a sorted list.

## Sorting a list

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

Saving the new order is up to you: the list shows the move at once, and then the order you render.

The items must be the direct children of the list. A `native:row` sorts from left to right, and any other list from top to bottom. Each item also has the VoiceOver actions Move up and Move down, which call your method as a drag would. The rows of a [`native:list`](lists) do not sort yet, so sort a `native:column` instead.

### Animating changes

A sorted list animates its items when they change, much like the [auto-animate](https://auto-animate.formkit.com) package does on the web. When your component renders the list in a new order, or adds or removes an item, the items slide to their new places, a new item fades in and a removed one fades out. There is nothing to add: every list with `native:sort` does it. A card that moves to another list fades out of the one and into the other.

Give each item a `native:key`, as the examples on this page do. The key is how the list knows that an item in a new place is the same item, so it can slide it there.

Nothing animates when a window first shows a component, after a hot reload or after `Window::reload()`. When the user drops an item, the list already shows the new order, so the frame your method draws does not move it again. When the user has turned on Reduce Motion in macOS, the items change without animating.

### Moving items between lists

Items move between lists with the same `native:sort:group`, and `native:sort:group-id` tells your method which list an item landed in. Sorts may nest, so a board may sort its columns as well as the cards in each column:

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

A card dropped in another column calls `moveCard()` once, with the id of the column it landed in. Only the list an item lands in is called, not the one it left. A group also reaches across your app's windows.

To let the user drag cards out of the board, such as into an archive, make the archive one more list in the group. Its method gets the card, its position and the archive's group id:

@verbatim
```blade
<native:column
    native:sort="archive"
    native:sort:group="cards"
    native:sort:group-id="archive"
    class="w-64 p-2.5 gap-2.5 rounded-2xl border-2 border-black/10 drag-over:border-rose-500 drag-over:bg-rose-500/10"
>
    <native:text class="font-bold">Archive</native:text>

    @foreach ($archived as $card)
        <native:column native:key="{{ $card->id }}" native:sort:item="{{ $card->id }}" class="p-3 rounded-xl bg-white dark:bg-white/10">
            <native:text>{{ $card->title }}</native:text>
        </native:column>
    @endforeach
</native:column>
```
@endverbatim

```php
public function archive(int $id, int $position, string $list): void
{
    Card::findOrFail($id)->archive();
}
```

### Handles and ignored elements

An item may be dragged by any part of it. When it holds a `native:sort:handle`, as each column of the board does, a drag starts only on the handle. `native:sort:ignore` keeps a part of the item out of the drag, so a button in a card still takes its click:

@verbatim
```blade
<native:row native:sort:item="{{ $card->id }}" class="p-3 gap-2 items-center rounded-xl bg-white">
    <native:text class="flex-1">{{ $card->title }}</native:text>
    <native:button native:sort:ignore @press="edit({{ $card->id }})">Edit</native:button>
</native:row>
```
@endverbatim

## Dropping from other apps

`@drop` makes an element take files dragged from Finder or another app, and names the method that gets them. The method gets their absolute paths. A dropped folder comes as a path too, so the method below keeps only the files:

@verbatim
```blade
<native:column class="w-full h-full p-6 gap-4">
    <native:column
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

public array $files = [];

public function process(array $paths): void
{
    foreach (array_filter($paths, 'is_file') as $path) {
        $this->files[] = [
            'name' => basename($path),
            'size' => round(filesize($path) / 1024, 1).' KB',
            'lines' => File::lines($path)->count(),
        ];
    }
}
```

<x-docs.gallery-window name="drag-drop-files" alt="A file drop zone above a list of dropped files, each with its name, its size and its number of lines" />

The method runs in your app's PHP, and no window draws while it runs. For large files, hand the paths to an [async task](../background-work/async-tasks).

### Text and links

To take something other than files, add `native:accept` beside `@drop`. It says what the element takes, and `@drop` still names the method:

@verbatim
```blade
<native:row native:accept="urls" @drop="addLinks" class="p-3 rounded-xl drag-over:bg-sky-500/10">
    <native:text>Drop a link to save it</native:text>
</native:row>
```
@endverbatim

`native:accept="urls"` takes links, such as one dragged from a browser's address bar, and hands your method an array of URLs. `native:accept="text"` takes text and hands your method a string. `native:accept="files"` is what `@drop` takes without it. A `text` or `urls` target does not take files, and any other value throws an `InvalidArgumentException`.

A drop target reacts only to drags from other apps, so you may wrap a whole window in a `@drop` target: sorting cards inside it neither styles it nor calls its method, and a file opens no gap in a sorted list. When targets nest, a drop lands on the innermost one that takes it.

## Styling a drag

While the user drags, the item waits in the list where it will land. `dragging:` classes style it there:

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

Without `dragging:` classes, the waiting item is faded to 40 percent. Any `dragging:` class turns that off, so add `dragging:opacity-50` to keep a fade.

`drag-over:` classes style a list or a drop target while a drag it takes is over it. On an element around one, such as each column of the board, they apply while the drag would land inside it.

Both prefixes take a background color, a border color, a border width such as `border-2`, a radius such as `rounded-lg`, and `opacity-*`. The colors also take `dark:`, as in `dark:drag-over:bg-sky-950`.

## On iOS and Android

Drag and drop is drawn on the Mac only for now. On iOS and Android, a sorted list shows as a plain list, drop targets take nothing, and the log says so once.
