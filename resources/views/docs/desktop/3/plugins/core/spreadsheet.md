---
title: Spreadsheet
order: 600
---

The [spreadsheet plugin](https://github.com/NativePHP/plugin-spreadsheet) adds a `<native:spreadsheet>` element to your app. You give it a plain array, style its cells with classes, and your methods decide what a change does:

@verbatim
```blade
<native:spreadsheet :cells="$cells" native:model="selection" @edit="edit" resizable class="flex-1">
    <native:spreadsheet-heading range="A" class="w-48" />
    <native:spreadsheet-row class="h-7">
        <native:spreadsheet-cell class="px-2 selected:bg-green-50 selected:border-green-600" />
    </native:spreadsheet-row>
    <native:spreadsheet-row range="1" class="bg-zinc-100 font-semibold" />
</native:spreadsheet>
```
@endverbatim

```php
use NativePHP\Spreadsheet\Cells;

public array $cells = [
    ['Category', 'Budget', 'Actual'],
    ['Rent', 2400, 2400],
    ['Groceries', 650, 583.42],
];

public string $selection = 'B2';

public function edit(array $changes): void
{
    $this->cells = Cells::write($this->cells, $changes);
}
```

The user may select, type, copy, cut and paste as they do in any spreadsheet. The plugin doesn't calculate: a formula is a text to it, and what it means is up to your app.

<x-docs.gallery-window name="ledger-sheet" alt="A spreadsheet app with its documents in a sidebar and a monthly budget beside it, in which a column of amounts is selected with one green outline and its sum is shown at the bottom" />

## Installing

Require the package and register it. Your app's next build includes it:

```shell
composer require nativephp/plugin-spreadsheet
php artisan native:plugin:register nativephp/plugin-spreadsheet
```

## The sheet

| Attribute | What it does |
|---|---|
| `:cells` | The values: an array of rows, each with the values of its columns. |
| `:formulas` | What a cell shows while the user edits it, in the same shape. Only for the cells where that is something else. |
| `rows`, `columns` | How large the sheet is at least. Without them it ends where your array does. |
| `value` | The selected cells, such as `B2:D9`. Use `native:model` to keep them in a property. |
| `resizable` | Lets the user drag the edges of the headings. |
| `id` | Remembers the sizes the user gave the columns and rows. |
| `autofocus` | Gives the sheet the keys when it comes into view, and each time this turns from false to true. |

The keys of the array count from 0, and you may leave out the rows and cells that are empty. A number is on the right of its cell, and anything else on the left. Format a value yourself when it has to look different, with `number_format()` for example, and give it `text-right`.

A large sheet opens as fast as a small one, as only the cells in view are drawn. An edit sends the rows around it to the window, and not the rest of your array.

## A whole app or a part of a page

The sheet fills the space you give it and scrolls when its cells need more, so you may build a whole app around it or put a small one on a page.

For an app, give it the room beside your other elements with `flex-1`, and `rows` and `columns` for empty cells to type in. The list of documents, the toolbar and the formula bar in the picture are elements of the app itself, and work with the property that has the selection:

@verbatim
```blade
<native:column class="w-full h-full">
    <native:row class="w-full p-2">
        <native:button @press="bold">Bold</native:button>
    </native:row>

    <native:spreadsheet :cells="$cells" :rows="200" :columns="26" native:model="selection" @edit="edit" class="w-full flex-1">
        <native:spreadsheet-cell :range="$bold" class="font-bold" />
    </native:spreadsheet>
</native:column>
```
@endverbatim

```php
public string $selection = 'A1';

public array $bold = [];

public function bold(): void
{
    $this->bold[] = $this->selection;
}
```

On a page, leave out `rows` and `columns`, so that the sheet ends where your array does, and give it the height of its rows. `h-0` and `w-0` on the headings take away the letters and the numbers, and `w-full` lets a column fill the room that the others leave. This page has the costs of a trip in a card:

<x-docs.gallery-window name="trip-page" alt="A page about a trip to Lisbon with a small month beside its costs in a small sheet, above a list of bookings" />

@verbatim
```blade
<native:spreadsheet :cells="$cells" :formulas="$costs" @edit="edit" class="w-full h-[{{ count($cells) * 28 }}]">
    <native:spreadsheet-heading class="h-0 w-[110]" />
    <native:spreadsheet-heading range="A" class="w-full" />
    <native:spreadsheet-row class="h-7">
        <native:spreadsheet-heading class="w-0" />
        <native:spreadsheet-cell class="px-2" />
    </native:spreadsheet-row>
    <native:spreadsheet-cell range="D" readonly />
    <native:spreadsheet-row range="1" readonly class="font-semibold" />
</native:spreadsheet>
```
@endverbatim

## Ranges

A range is written as in any spreadsheet, both in your markup and in what your methods receive:

| Range | What it is |
|---|---|
| `B2` | One cell |
| `B2:D9` | The cells from one to another |
| `B` or `B:D` | Whole columns |
| `3` or `3:5` | Whole rows |

`Range::of()` reads one, with rows and columns that count from 0 as your array does:

```php
use NativePHP\Spreadsheet\Range;

$range = Range::of('B3');

$this->cells[$range->row][$range->column]; // $this->cells[2][1]
```

With more cells selected, `cell()` gives the one the user types in: `B2` of `B2:D9`.

## Styling

Without classes, the sheet follows the system settings of the user. A tag for each part changes that:

| Tag | What it is |
|---|---|
| `spreadsheet-heading` | The letters above the columns. Its width is that of the column, and `w-full` is the room that the other columns leave. |
| `spreadsheet-row` | The rows. Its height is that of the row, and its other classes are for all of its cells. |
| `spreadsheet-heading`, in a row | The numbers beside the rows. |
| `spreadsheet-cell` | The cells. |

A tag is for everything of its kind, or for its `range`. Every tag that is for a cell counts, and a later one wins over the ones before it, class by class:

@verbatim
```blade
<native:spreadsheet-cell class="px-2 text-sm" />
<native:spreadsheet-cell range="D" class="text-right font-mono" />
<native:spreadsheet-cell range="B2:B9,E4" class="bg-amber-100" />
```
@endverbatim

You may also give `:range` an array, such as the names of the cells your component has found:

@verbatim
```blade
<native:spreadsheet-cell :range="$overdue" class="text-red-600" />
```
@endverbatim

While that array is empty, the tag is for no cell.

Every cell has a line around it. A color such as `border-zinc-200` changes that, `border-b-2` makes one side thicker, and `border-0` takes it away.

### The width of columns

`w-full` gives a column the room that the others leave. When several columns have it, they share that room. Each stays at least 100 points wide, and the sheet scrolls when they do not fit:

```blade
<native:spreadsheet-heading range="A" class="w-full" />
<native:spreadsheet-heading range="B:D" class="w-24" />
```

With `resizable`, a column keeps the width the user drags it to, also one with `w-full`. A double click on the edge of its heading makes that one fill the room again, and makes any other column as wide as its longest text.

### The selection

`selected:` styles the cells and headings that are selected. The border goes around all of the selected cells together, and the background is drawn over the one a cell has itself. `current:` is for the one cell of them that typing goes to, which has no other background without it:

@verbatim
```blade
<native:spreadsheet-cell class="selected:bg-green-500/10 selected:border-2 selected:border-green-600 current:font-semibold" />
<native:spreadsheet-heading class="selected:bg-green-100 selected:text-green-800" />
```
@endverbatim

### Your own elements

A tag with a body draws your own elements in its cells or headings. `spreadsheet-value` shows the value, or the letters or the number of a heading:

@verbatim
```blade
<native:spreadsheet-cell range="E2:E10">
    <native:row class="w-full items-center gap-1">
        <native:icon name="arrow.up.right" :size="10" class="text-green-600" />
        <native:spreadsheet-value class="font-mono" />
    </native:row>
</native:spreadsheet-cell>
```
@endverbatim

A click on such a cell selects it, so a button in it can't be pressed. A tag with only classes costs next to nothing, where a body is drawn for each cell in view. So keep those small, and for the cells that need them.

### Menus

Cells and headings take a `:context-menu`. A right click outside the selection selects that cell, column or row first, so your method works with the selection in every case:

@verbatim
```blade
<native:spreadsheet-cell :context-menu="[
    Menu::item('Highlight')->clicked(fn () => $this->highlight($this->selection)),
]" />
```
@endverbatim

## Saving a change

The user can only look, select and copy until you listen for more:

| Event | When it is called | What your method receives |
|---|---|---|
| `@edit` | The user typed, pasted or emptied cells. | The changed cells, in the shape of your array: `[2 => [1 => 1200]]`. An empty one is null. |
| `@fill` | The user dragged the corner of the selection, or pasted cells they copied in this sheet. | Two ranges: the cells to repeat, and the cells they go in. |
| `@move` | The user dragged selected columns or rows somewhere else. | Two ranges: where they were, and where they are now. |
| `@resize` | The user gave columns or rows another size. | The range and the size. The size is null when they are to have the one of your class again. |
| `@change` | The user selected something else. | The range. |
| `@input` | The user typed a key in a cell. | The text so far, and null once they are done. |

`Cells` does the first three to a plain array:

```php
public function edit(array $changes): void
{
    $this->cells = Cells::write($this->cells, $changes);
}

public function fill(string $from, string $to): void
{
    $this->cells = Cells::fill($this->cells, $from, $to);
}

public function move(string $from, string $to): void
{
    $this->cells = Cells::move($this->cells, $from, $to);
}
```

A change shows at once, and stays until your method is done. After that, the sheet is drawn as your component has it. So a cell you don't save goes back to what it was. Add `readonly` to cells or to a row to keep the user from changing them at all:

@verbatim
```blade
<native:spreadsheet-row range="1" readonly />
<native:spreadsheet-cell range="E" readonly />
```
@endverbatim

A fill or a paste that would reach a `readonly` cell changes nothing. A column or a row that the user moves takes its `readonly` cells along, and you may refuse that in your method.

`@fill` leaves the values to you, as only your app knows what a formula in them means. `over()` gives each new cell with the one it repeats:

```php
foreach (Range::of($from)->over(Range::of($to)) as [$row, $column, $fromRow, $fromColumn]) {
    // ...
}
```

In your `@move` method, `moved()` gives the new place of any column or row, so your formulas can follow the cells they read:

```php
$column = Range::of($from)->moved($column, Range::of($to));
```

### Formulas

With `:formulas`, the user edits the formula and sees the value. While they type one, a click on another cell or a drag over a few puts their address in it. That works in the cell, and in a text field of yours in the same window, such as a formula bar.

This is the same app while the user types a sum in its formula bar and drags over the cells to add up:

<x-docs.gallery-window name="ledger-formula" alt="The same budget with a formula that is not finished in the bar above it, which has the address of the cells that were just dragged over" />

## Remembering sizes

Give the sheet an `id`, and declare `rememberState()` on the route of its window. The columns and rows then have the sizes the user gave them the next time your app opens:

```php
Route::window('budget', function () {
    Route::native('/budget', Budget::class);
})->rememberState();
```

The sheets are remembered with the tables of the window, so `rememberState(tables: false)` leaves out both. The size the user gave a column wins over your class from then on. To keep the sizes yourself, leave out the `id`, listen for `@resize`, and set the class:

@verbatim
```blade
<native:spreadsheet-heading range="B" class="w-[{{ $widths['B'] }}]" />
```
@endverbatim

## The keyboard

| Key | What it does |
|---|---|
| Arrows | Goes to the next cell. With Command to the edge of the filled cells, and with Shift the selection grows |
| Tab and Shift Tab | Goes to the right and to the left |
| Return | Edits the cell, and enters what was typed |
| F2, or a double click | Edits the cell |
| Any letter or number | Types over the cell |
| Delete | Empties the selected cells |
| Escape | Leaves the cell as it was |
| Page Up and Page Down | Goes up and down by what is in view |
| Home and End | Goes to the first cell, and to the last filled one |

Command with A, C, X and V work as they do everywhere. Copied cells also paste into Numbers, Excel and Google Sheets, and the other way around.

VoiceOver reads each cell with its address.

## See also

- [Menus](../../desktop-features/menus): what goes in a `:context-menu`.
- [Window Appearance](../../windows/appearance): what a window with `rememberState()` keeps.
- [Lists](../../edge-components/lists): showing many rows of your own elements.
