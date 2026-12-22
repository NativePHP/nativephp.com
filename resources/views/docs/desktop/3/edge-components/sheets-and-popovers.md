---
title: Sheets and Popovers
order: 90
---

A modal shows content in a sheet of the window, and a popover shows it in a bubble that points at an element. Each shows for as long as its `visible` attribute is true:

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

A modal, a popover and an emoji picker take no room where you declare them. Do not make one a direct child of a pager or a virtual list, where it would be a page or a row.

## Modals

<x-docs.element-shot name="modal" alt="A modal sheet to rename a project, over its dimmed window, as macOS draws it" />

A modal is a sheet of its window. It is as large as its content, up to the height of the window less 40 points, and scrolls the rest. A list, a pager, a web view or an `h-full` text input in it gets all of that height. `w-*` and `h-*` classes give it a size.

Escape closes a modal, and so does its close button over the top right corner of its content, so leave it some room there. If the user may not close it, give it `:dismissible="false"`. Your component then closes it by setting `visible` to false.

A [dialog](../desktop-features/dialogs-and-alerts) that you open while a modal shows hangs from the modal. A modal that you hide while a dialog is open waits until the user has answered it.

### A modal for the rows of a list

When the rows of a list or a [lazy stack](lists#lazy-stacks) open a modal, declare one modal after the list, and let the row say what it is for:

@verbatim
```blade
<native:column class="flex-1">
    <native:lazy-stack class="w-full flex-1 gap-2">
        @foreach ($projects as $project)
            <native:button native:key="{{ $project->id }}" @press="edit({{ $project->id }})">{{ $project->name }}</native:button>
        @endforeach
    </native:lazy-stack>

    <native:modal :visible="$editing" @dismiss="cancel">
        <native:input native:model="name" label="Name" />
    </native:modal>
</native:column>
```
@endverbatim

A modal in every row is rendered and sent for every row, though only one ever shows. A lazy stack also builds only the rows in view, so a modal inside a row that is scrolled away does not open.

## Closing

`@dismiss` is called when the user closes a modal or a popover. A popover closes at once. A modal stays until your handler sets `visible` to false, so you may first ask the user something, such as whether to drop their changes, with an [alert](../desktop-features/dialogs-and-alerts).

A close from your code does not call `@dismiss`. Everything that is open closes when its component navigates away, also without `@dismiss`. The user may quit your app while a modal is open, and a quit does not call it either.

## Popovers

<x-docs.element-shot name="popover" alt="A popover with label colors and a toggle, pointing at a Label button, as macOS draws it" />

A popover points at the [stack](../layout/stacks#stack) it is in. `placement` puts it above the stack with `top`, or below it with `bottom`:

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

A popover is as large as its content, and scrolls what does not fit on the screen. A list in a popover is 250 points tall, unless you give it a height, such as `h-96`. Any other `placement` throws an `InvalidArgumentException`.

## Tooltips

You may give any element a `tooltip`. The Mac shows it in a help tag once the pointer has rested on the element for about a third of a second, and VoiceOver reads it as the element's help. `tooltip:kbd` adds the keys of a shortcut to the end of the text:

@verbatim
```blade
<native:button icon="save" a11y-label="Save" tooltip="Save the file" tooltip:kbd="⌘S" @press="save" />
```
@endverbatim

That tag reads "Save the file  ⌘S". The Mac places a tooltip itself, so `tooltip:position`, `tooltip:align`, `tooltip:gap` and `tooltip:offset` do nothing. To show something at a set side of an element, use a [popover](#popovers).

If you build an element in PHP, the `tooltip` method gives it a tooltip, and its `kbd` argument the keys of a shortcut:

```php
use SuperNative\Core\UI\Elements\Button;

Button::make()->icon('save')->tooltip('Save the file', kbd: '⌘S');
```

## Panes that slide in and out

For a panel that slides in from the edge of a window and back, such as details beside a list or a console under an editor, use a pane of a [split view](../layout/split-views-and-sidebars) that can be collapsed. [An inspector you can hide](../layout/split-views-and-sidebars#recipe-an-inspector-you-can-hide) and [an editor with a console that collapses](../layout/split-views-and-sidebars#recipe-an-editor-with-a-console-that-collapses) build both.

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
| `modal` | Every class but `w-*` and `h-*` | A sheet has the look of the system |
| `emoji-picker` | `done-label` | The palette has no such button |
