---
title: Buttons
order: 40
---

## Introduction

A button is the push button of macOS. When the user clicks it, presses it with the keyboard or activates it with VoiceOver, it calls the method of your screen that `@press` names:

@verbatim
```blade
<native:button @press="save">Save</native:button>
```
@endverbatim

```php
use SuperNative\Core\Edge\NativeComponent;

class EditInvoice extends NativeComponent
{
    public function save(): void
    {
        // ...
    }
}
```

If you need a button with a look of your own, use a [pressable](#pressable).

## Variants and sizes

The `variant` says what a button is for, and macOS draws it in the matching style:

@verbatim
```blade
<native:row class="gap-2">
    <native:button @press="save">Save</native:button>
    <native:button variant="secondary" @press="preview">Preview</native:button>
    <native:button variant="destructive" @press="delete">Delete</native:button>
    <native:button variant="ghost" @press="cancel">Cancel</native:button>
</native:row>
```
@endverbatim

| Variant | Look |
|---|---|
| `primary` | Filled with the accent color. The default |
| `secondary` | A bordered button |
| `accent` | A bordered button with its label in the accent color |
| `destructive` | Filled red |
| `success` | Filled green |
| `ghost` | A label with no border |

The `size` is `sm`, `md` (the default) or `lg`. A button is as wide as its label, and `w-full`, `flex-1` or a width such as `w-48` makes it wider.

## Icons

`icon` puts an icon before the label and `icon-trailing` one after it. They take the names an [icon](text-and-images#icons) takes. A button with an icon alone should have an `a11y-label`, so VoiceOver has something to read:

@verbatim
```blade
<native:button icon="add" @press="create">New invoice</native:button>
<native:button icon-trailing="forward" @press="next">Continue</native:button>
<native:button variant="ghost" icon="refresh" a11y-label="Refresh" @press="refresh" />
```
@endverbatim

## Busy and disabled

With `:loading="$saving"`, a button shows a spinner in place of its icon, and takes no clicks for as long as the value is true. VoiceOver reads it as loading. A `disabled` button is grey and calls nothing:

@verbatim
```blade
<native:button :loading="$syncing" @press="sync">Sync</native:button>
<native:button :disabled="! $canSubmit" @press="submit">Submit</native:button>
```
@endverbatim

## Menus

A button with a `:menu` is a pull-down button: a click opens the menu, and `@press` is not called. The items are the same as in any other menu of your app:

@verbatim
```blade
@use('SuperNative\Desktop\Facades\Menu')

<native:button variant="secondary" :menu="[
    Menu::item('Export as PDF')->clicked(fn () => $this->export('pdf')),
    Menu::item('Export as CSV')->clicked(fn () => $this->export('csv')),
]">
    Export
</native:button>
```
@endverbatim

See [Menus](../desktop-features/menus) for the items, their callbacks and the events a click fires.

## Pressable

A pressable is a column that answers a click. It draws only what you put in it and what its classes say, so it is how you build a button, a card or a row that looks like your app:

@verbatim
```blade
<native:pressable
    class="flex-row items-center gap-3 p-3 rounded-lg bg-zinc-100 dark:bg-zinc-800"
    @press="open({{ $invoice->id }})"
>
    <native:icon name="receipt" />

    <native:column class="flex-1">
        <native:text class="font-medium">{{ $invoice->number }}</native:text>
        <native:text class="text-sm text-zinc-500">{{ $invoice->customer }}</native:text>
    </native:column>

    <native:text>{{ $invoice->total }}</native:text>
</native:pressable>
```
@endverbatim

`flex-row` lays its children out in a row. The whole box answers the click, its padding included, and it grows a little under the pointer and gives way as it is clicked.

A pressable with a `@press` takes the keyboard focus as a button does, and Space or Return presses it. VoiceOver reads the text inside it as the name of the button, and an `a11y-label` takes the place of that text.

A pressable takes a `:menu` that opens on a click, and a `:context-menu` that opens on a right click or a Control-click. It may have both. See [Menus](../desktop-features/menus).

To go to another screen when a pressable is clicked, see [Navigation](../screens/navigation).

## Responding to a press

`@press` names a public method of your screen. Values you write in the call are handed to the method:

@verbatim
```blade
<native:button @press="archive({{ $project->id }})">Archive</native:button>
```
@endverbatim

```php
public function archive(int $id): void
{
    Project::findOrFail($id)->archive();
}
```

The method runs on the screen of the window that was clicked. See [Actions](../screens/actions) for what a method may do, and [Gestures](gestures) for the other events a pressable takes, such as `@longPress` and `@hold`.

## Testing

A test runs on no platform, and the controls, such as a button, an input or a list, are there on a desktop alone. So a view with a control throws an exception that names it in a test, until your `phpunit.xml` says the tests are for macOS:

```xml
<php>
    <env name="NATIVEPHP_PLATFORM" value="macos"/>
</php>
```

See [Testing](../testing/introduction) for testing a screen.

## Reference

| Attribute | |
|---|---|
| `label` | The text of the button. The text between the tags does the same |
| `variant` | `primary`, `secondary`, `accent`, `destructive`, `success` or `ghost` |
| `size` | `sm`, `md` or `lg` |
| `icon`, `icon-trailing` | An icon before or after the label |
| `ios-icon`, `ios-icon-trailing` | The icon for Apple's platforms, used in place of `icon` |
| `loading` | Shows a spinner and takes no clicks |
| `disabled` | Calls nothing |
| `font` | A font of your app, see [Fonts of your own](text-and-images#fonts-of-your-own) |
| `:menu` | Makes it a pull-down button |
| `a11y-label`, `a11y-hint` | What VoiceOver reads, and what the button does |

A button draws its own box, so classes for its background, border and padding do nothing. Margin, width and `flex-1` work.
