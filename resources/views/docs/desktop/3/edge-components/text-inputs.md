---
title: Text Inputs
order: 50
---

## Introduction

An input is the text field of macOS, and a textarea is one with more lines. Bind either to a property of your screen with `native:model`, and the property holds what the user types:

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:input native:model="name" label="Name" placeholder="Ada Lovelace" />
    <native:input native:model="email" type="email" label="Email" description="We never share it" />
    <native:textarea native:model="notes" label="Notes" />

    <native:button @press="save">Save</native:button>
</native:column>
```
@endverbatim

```php
use SuperNative\Core\Edge\NativeComponent;

class EditContact extends NativeComponent
{
    public string $name = '';

    public string $email = '';

    public string $notes = '';

    public function save(): void
    {
        // ...
    }
}
```

An input takes the width there is. The `label` is above it and the `description` below it.

## Types

The `type` of an input is `text` (the default), `email`, `password`, `number`, `tel` or `url`. Any other type throws an `InvalidArgumentException`. A `password` input hides its text, and `viewable` adds a button that shows it:

@verbatim
```blade
<native:input native:model="password" type="password" label="Password" viewable />
```
@endverbatim

`autocomplete` tells macOS what the input holds, so it may offer to fill it in: `username`, `email`, `password`, `new-password` or `one-time-code`. Give it to both inputs of a login form:

@verbatim
```blade
<native:input native:model="email" type="email" autocomplete="username" label="Email" />
<native:input native:model="password" type="password" autocomplete="password" label="Password" />
```
@endverbatim

## Icons, prefixes and limits

An input may have an `icon` and an `icon-trailing`, a `prefix` and a `suffix` inside its box, and a spinner while `loading` is true:

@verbatim
```blade
<native:input native:model="query" icon="search" placeholder="Search" :loading="$searching" />
<native:input native:model="amount" prefix="$" suffix="USD" />
```
@endverbatim

A `disabled` input is paler and takes no input. The text of a `readonly` input may be selected and copied. `maxlength` limits how many characters may be typed.

## Return and the focus

Return calls the method `@submit` names, with the text, and moves the focus to the input whose `ref` `next-focus` names. `next-focus` finds a `ref` in the same window, modal or popover:

@verbatim
```blade
<native:input native:model="email" type="email" autofocus next-focus="password" />
<native:input native:model="password" type="password" ref="password" @submit="signIn" />
```
@endverbatim

`autofocus` gives an input the focus as it appears. If your screen shows one part or another in the same place, give each part a `native:key`. Without one, the inputs of the new part take the place of the ones that were there, so none of them appears and none takes the focus.

## Textareas

A textarea takes the attributes and the classes of an input, and `rows`:

@verbatim
```blade
<native:textarea native:model="notes" label="Notes" />
<native:textarea native:model="notes" rows="8" />
<native:textarea native:model="notes" rows="auto" max-lines="12" />
```
@endverbatim

Without `rows` it has 4 lines. With a number it has that many, and with `auto` it grows for as long as there is text. `min-lines` and `max-lines` win over `rows`, so `max-lines="12"` lets a textarea grow from 4 lines to 12. With the `h-full` class it fills the height of its column. `<native:input multiline>` is the same element.

Return adds a line in a textarea, so give its form a button.

## When your property is updated

By default your property is updated with each keystroke. A modifier of `native:model` changes when:

| Modifier | Your property is updated |
|---|---|
| `native:model` or `native:model.live` | On each keystroke |
| `native:model.blur` or `native:model.lazy` | When the input loses the focus |
| `native:model.debounce.300ms` | When the user pauses for that long |

An update that is still waiting is sent ahead of whatever the user does next in the window, such as a click on a button or a choice in a menu. So a click on Save finds the text that was typed last. See [Data Binding](../screens/data-binding) for how binding works.

## Showing errors

A screen that uses the `ValidatesInput` trait shows the first error of a field with the input bound to it. The error replaces the `description`, in red:

```php
use SuperNative\Core\Edge\Concerns\ValidatesInput;
use SuperNative\Core\Edge\NativeComponent;

class Signup extends NativeComponent
{
    use ValidatesInput;

    public string $email = '';

    public function signUp(): void
    {
        $this->validate(['email' => 'required|email']);

        // ...
    }
}
```

If the field has another name than the property, name it with `error-for`. You may also set the state yourself with `invalid`, which gives the input a red border where it has a border. See [Validation](../screens/validation).

## The box of an input

By default an input is the text field of the system. `variant="filled"` gives it a fill. As soon as an input has a class that draws a box, it starts from a default box, and each class changes the part it names. The default box has the background of the system's text field, which follows the appearance, a thin border, corners of 6 points and a padding of 4 by 8:

@verbatim
```blade
<native:input native:model="query" class="rounded-full" />
<native:input native:model="query" class="px-4 bg-slate-100 dark:bg-slate-800" />
<native:input native:model="query" class="border-2 border-indigo-500 text-indigo-700" />
<native:input native:model="query" class="border-0 border-b rounded-none" />
```
@endverbatim

The classes for the background, the padding, the corners and the border draw a box, and an input draws each side and each corner as they say. `bg-transparent` takes the background away. A class for the size, the margin or the color of the text draws no box, and works on every input. The size of the text is the input's `size` (`sm`, `md` or `lg`) and its font is the `font` attribute, so a class for those does nothing.

If you would like to start from nothing, use `variant="bare"`: the input has what your classes draw, and no border without them. `variant="outline"` is the field of the system whatever the classes say. Any other variant throws an `InvalidArgumentException`.

The label and the description are outside the box, and the icons, the prefix and the suffix are inside it.

An input keeps its text and the focus when a class changes its look, unless the class changes its width, its height or its margin.

## Selection and the caret

`@selectionChange` calls your method with the text and where the selection starts and ends, as `method(string $text, int $start, int $end)`. A textarea also takes `@caretChange`, which hands your method a `SuperNative\Core\UI\Caret` with the place the caret is drawn at.

To place the caret when your code changes the text, bind `:selection` to an offset, or to a start and an end:

@verbatim
```blade
<native:textarea native:model="body" :selection="[$start, $end]" @selectionChange="selected" />
```
@endverbatim

A password input reports neither.

## Inputs written for mobile

The tags `outlined-text-input`, `filled-text-input` and `bare-text-input` work as they do on a phone, and an input accepts their names for the attributes too: `supporting`, `leading-icon`, `trailing-icon`, `secure`, `revealable`, `error`, `read-only` and `max-length`.

## What desktop ignores

These raise no error, so a view that a phone shares keeps working:

| Attribute | Why |
|---|---|
| `keyboard`, `autocapitalize`, `submit-label` | They are about the keyboard of a phone |
| `keep-focus-on-submit` | An input on desktop keeps the focus |
| The `leading-*` classes | macOS sets the height of a line in a field |
| `shadow-*`, `glass`, gradients, `border-dashed`, `border-dotted` | They still start the input from the default box |
| On a `bare-text-input`: `label`, `supporting`, `prefix`, `suffix`, the icons, `revealable`, `loading` | It draws its text alone |
