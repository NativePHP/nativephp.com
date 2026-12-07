---
title: Sheets and Popovers
order: 90
---

A modal and a bottom sheet show content in a sheet of the window, and a popover shows it in a bubble that points at an element. Each shows for as long as its `visible` attribute is true:

@verbatim
```blade
<native:column class="p-6">
    <native:button @press="rename">Rename</native:button>

    <native:modal :visible="$editing" @dismiss="cancel">
        <native:column class="p-5 gap-3 w-80">
            <native:input native:model="name" label="Name" />
            <native:button @press="save">Save</native:button>
        </native:column>
    </native:modal>
</native:column>
```
@endverbatim

```php
public bool $editing = false;

public string $name = '';

public function rename(): void
{
    $this->name = $this->project->name;
    $this->editing = true;
}

public function save(): void
{
    $this->project->update(['name' => $this->name]);
    $this->editing = false;
}

public function cancel(): void
{
    $this->editing = false;
}
```

A modal, a bottom sheet, a popover and an emoji picker take no room where you declare them. Do not make one a direct child of a pager or a virtual list, where it would be a page or a row.

## Modals and bottom sheets

<x-docs.element-shot name="modal" alt="A modal sheet to rename a project, over its dimmed window, as macOS draws it" />

On desktop, a modal and a bottom sheet are both a sheet of their window. A sheet is as large as its content, up to the height of the window less 40 points, and scrolls the rest. A list, a pager, a web view or an `h-full` text input in it gets all of that height. `w-*` and `h-*` classes give a sheet a size.

Escape closes a sheet, and so does its close button. A modal has one over the top right corner of its content, so leave it some room there. A bottom sheet has one when it has a `title`:

@verbatim
```blade
<native:bottom-sheet :visible="$filtering" title="Filters" @dismiss="closeFilters">
    ...
</native:bottom-sheet>
```
@endverbatim

If the user may not close it, give a modal `:dismissible="false"`, and a bottom sheet `permanent`. Your component then closes it by setting `visible` to false.

A [dialog](../desktop-features/dialogs-and-alerts) that you open while a modal shows hangs from the modal. A modal that you hide while a dialog is open waits until the user has answered it.

## Closing

`@dismiss` is called when the user closes a sheet or a popover. A bottom sheet and a popover close at once. A modal stays until your handler sets `visible` to false, so you may first ask the user something, such as whether to drop their changes, with an [alert](../desktop-features/dialogs-and-alerts).

A close from your own code does not call `@dismiss`. Everything that is open closes when its component navigates away, also without `@dismiss`. The user may quit your app while a sheet is open, and a quit does not call it either.

## Popovers

<x-docs.element-shot name="popover" alt="A popover with label colors and a toggle, pointing at a Label button, as macOS draws it" />

A popover points at the [stack](layout#stack) it is in. `placement` puts it above the stack with `top`, or below it with `bottom`:

@verbatim
```blade
<native:stack>
    <native:button @press="choose">Color</native:button>

    <native:popover :visible="$choosing" placement="bottom" @dismiss="stopChoosing">
        <native:column class="p-4 gap-2">
            @foreach ($colors as $color)
                <native:button variant="ghost" @press="pick('{{ $color }}')">
                    {{ $color }}
                </native:button>
            @endforeach
        </native:column>
    </native:popover>
</native:stack>
```
@endverbatim

A popover is as large as its content, and scrolls what does not fit on the screen. A list in a popover is 250 points tall, unless it has a height of its own, such as `h-96`. Any other `placement` throws an `InvalidArgumentException`.

## Sheet panes

<x-docs.element-shot name="sheet-pane" alt="A sheet pane listing what is visible tonight, over a photo of the night sky, as macOS draws it" />

A sheet pane is always there. It lies over the bottom of its stack, and the user drags it between the heights in `detents`, in points or `fit` for the height of its content. `@change` is given the height it came to rest at, which you send back as its `detent`:

@verbatim
```blade
<native:stack class="w-full h-full">
    <native:image src="img/map.png" class="w-full h-full" fit="cover" />

    <native:sheet-pane detents="88,320,fit" :detent="$detent" @change="setDetent">
        <native:text class="p-4 font-semibold">Nearby</native:text>
    </native:sheet-pane>
</native:stack>
```
@endverbatim

```php
public string $detent = '88';

public function setDetent(string $detent): void
{
    $this->detent = $detent;
}
```

## Emoji pickers

An emoji picker opens the emoji palette of macOS while it is `visible`, and calls `@change` with each emoji the user picks:

@verbatim
```blade
<native:stack>
    <native:button
        icon="face.smiling"
        a11y-label="Add a reaction"
        @press="startReacting"
    />

    <native:emoji-picker :visible="$reacting" @change="react" @dismiss="stopReacting" />
</native:stack>
```
@endverbatim

```php
public function react(string $emoji): void
{
    $this->message->reactions()->create(['emoji' => $emoji]);
}
```

## What desktop ignores

These raise no error:

| Element | Attribute | Why |
|---|---|---|
| `modal` | `transition`, `morph-from`, `morph-to` | A sheet has one transition |
| `modal`, `bottom-sheet` | Every class but `w-*` and `h-*` | A sheet has the look of the system |
| `bottom-sheet` | `detents`, `background-interaction` | A sheet has the size of its content or of its classes, and holds back its window |
| `emoji-picker` | `done-label` | The palette has no such button |
