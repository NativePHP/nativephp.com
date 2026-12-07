---
title: Choices
order: 60
---

Toggles, checkboxes, chips, radio buttons, selects, button groups and tab rows let the user choose. Each is a control of macOS, and `native:model` binds it to a property of your component:

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:toggle native:model="syncEnabled" label="Sync in the background" />
    <native:checkbox native:model="agreed" label="I agree to the terms" />

    <native:select
        native:model="plan"
        label="Plan"
        placeholder="Pick a plan"
        :options="['Starter', 'Team', 'Enterprise']"
    />
</native:column>
```
@endverbatim

```php
use SuperNative\Core\Edge\NativeComponent;

class Preferences extends NativeComponent
{
    public bool $syncEnabled = true;

    public bool $agreed = false;

    public string $plan = '';
}
```

A choice is sent to your component as the user makes it. The control shows it at once, and once your component has handled it, the control shows the value of your property, so a choice your code refuses goes back.

## Toggles and checkboxes

<x-docs.element-shot name="toggles" alt="Two toggles and two checkboxes in a Notifications pane, as macOS draws them" />

A toggle is a switch after its label, and a checkbox a box before it. Both are bound to a boolean. A toggle with a width of its own, such as `w-full`, puts its switch at the far end, as System Settings does:

@verbatim
```blade
<native:toggle native:model="notifications" label="Notifications" class="w-full" />
<native:checkbox
    native:model="newsletter"
    label="Send me the newsletter"
    supporting="One mail a month"
/>
```
@endverbatim

## Chips

A chip is a small button that stays down while it is selected. Bound to a property, it selects itself on a click. If you would like to decide that yourself, as with a row of filters of which one is on, give it a `@press` and `:selected` in place of `native:model`:

@verbatim
```blade
<native:row class="gap-2">
    <native:chip
        label="All"
        :selected="$filter === 'all'"
        @press="filterBy('all')"
    />

    <native:chip
        label="Unread"
        icon="mail"
        :selected="$filter === 'unread'"
        @press="filterBy('unread')"
    />
</native:row>
```
@endverbatim

## Radio buttons

A radio group holds the value, and each radio in it is one option. The property is the `value` of the radio that is chosen:

@verbatim
```blade
<native:radio-group native:model="billing" label="Billing">
    <native:radio value="monthly" label="Monthly" />
    <native:radio value="yearly" label="Yearly" />
    <native:radio value="lifetime" label="Lifetime" disabled />
</native:radio-group>
```
@endverbatim

A single radio may be disabled, and the rest of its group works.

## Selects

<x-docs.element-shot name="select" alt="Two selects, Plan set to Team and Billing set to Yearly, as macOS draws them" />

A select is a pop-up button with its `:options`. An option is its own value, so the property holds the text of the option that is chosen, and the keys of the array are not used. Until something is chosen, the select shows its `placeholder`:

@verbatim
```blade
<native:select
    native:model="country"
    label="Country"
    placeholder="Choose a country"
    :options="$countries->pluck('name')"
/>
```
@endverbatim

An attribute that takes an array, such as `:options`, takes a Laravel collection as well.

## Button groups and tab rows

<x-docs.element-shot name="choices" alt="A tab row, a button group, radio buttons and chips in a calendar settings pane, as macOS draws them" />

A button group and a tab row are segmented controls. Both are bound to the index of the segment that is chosen, as an integer:

@verbatim
```blade
<native:button-group native:model="range" :options="['Day', 'Week', 'Month']" />

<native:tab-row native:model="section">
    <native:tab label="General" icon="settings" />
    <native:tab label="Account" icon="person" />
</native:tab-row>
```
@endverbatim

## Responding to a choice

`@change` calls a method of your component with the new value. Values you write in the call come first, and with `native:model` the property is written before the method is called:

@verbatim
```blade
<native:select
    native:model="theme"
    :options="['Light', 'Dark', 'System']"
    @change="themeChanged"
/>

<native:toggle :value="$task->done" @change="complete({{ $task->id }})" />
```
@endverbatim

```php
public function themeChanged(string $theme): void
{
    // $this->theme is already $theme here.
}

public function complete(int $id, bool $done): void
{
    Task::findOrFail($id)->update(['done' => $done]);
}
```

A toggle, a checkbox, a radio group, a select, a button group and a tab row take the click themselves, so a `@press` on them is not called. See [Data Binding](../components/data-binding) and [Actions](../components/actions).

## Errors and disabled controls

A component that uses the `ValidatesInput` trait shows the first error of a field with the checkbox, radio group or select bound to it, in red, in place of its `supporting` text. See [Showing errors](text-inputs#showing-errors).

Every control on this page but the tab row takes `disabled`. A disabled control is drawn as macOS draws one, is skipped by the keyboard, and calls nothing.

## Reference

| Element | Attributes |
|---|---|
| `toggle` | `label`, `value`, `disabled` |
| `checkbox` | `label`, `value`, `supporting`, `error`, `disabled` |
| `chip` | `label`, `icon`, `selected`, `disabled` |
| `radio-group` | `label`, `value`, `supporting`, `error`, `disabled` |
| `radio` | `value`, `label`, `disabled` |
| `select` | `label`, `value`, `options`, `placeholder`, `supporting`, `error`, `disabled` |
| `button-group` | `options`, `value`, `disabled` |
| `tab-row` | `value` |
| `tab` | `label`, `icon` |

A control on this page draws its own box, so classes for its background, border and padding do nothing. Margin, width and `flex-1` work. `sync-mode` and `debounce-ms` do nothing on desktop, as each choice is sent as it is made.
