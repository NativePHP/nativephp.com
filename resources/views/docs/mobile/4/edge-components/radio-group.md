---
title: Radio Group
order: 310
---

## Overview

A single-choice container holding `<native:radio>` children. The group owns the selection; each child declares its
own `value` and label.

Per Material 3, all colors come from theme tokens.

@verbatim
```blade
@php $plan = 'pro'; @endphp

<native:radio-group native:model="plan" label="Choose a plan">
    <native:radio value="free"  label="Free" />
    <native:radio value="pro"   label="Pro" />
    <native:radio value="team"  label="Team" />
</native:radio-group>
```
@endverbatim

Here `plan` is a public string property on your component — the `@php` line stands in for
`public string $plan = 'pro';`.

## Props (Group)

- `value` - Currently selected `value` string (optional). Use `native:model` for two-way binding
- `label` - Label text rendered above the group (optional, string)
- `disabled` - Disable the entire group (optional, boolean, default: `false`)
- `supporting` - Helper text below the group (optional, string). Drawn in `theme.destructive` while the group is in
  its error state
- `is-error` - Show the error state (optional, boolean, default: `false`). `error` and `isError` are also accepted
- `error-for` - Validation field whose first error message the group shows (optional, string, default: the
  `native:model` property). `errorFor` is also accepted. See [Validation errors](#validation-errors)
- `sync-mode` - Set by `native:model` modifiers. Accepted, but every selection is sent at once, so it has no effect
- `a11y-label` - Accessibility label (optional)
- `a11y-hint` - Accessibility hint (optional)

Style classes (`bg-*`, `border-*`, `rounded-*`) are ignored on the group and its radios; colors come from the theme.

## Events

- `@change` - Component method called when the selection changes. Receives the new value as a parameter

## Two-way Binding

`native:model` binds the group's selected value to a public string property on your component:

@verbatim
```blade
@php $billing = 'monthly'; @endphp

<native:radio-group native:model="billing" label="Billing cadence">
    <native:radio value="monthly" label="Monthly" />
    <native:radio value="yearly"  label="Yearly" />
</native:radio-group>

<native:text class="text-sm text-theme-on-surface-variant">Billed: {{ $billing }}</native:text>
```
@endverbatim

`billing` is a public string property on your component (the `@php` line stands in for
`public string $billing = 'monthly';`). Picking an option syncs the new value back automatically,
so the `@{{ $billing }}` echo updates as soon as you tap a different option.

## Children

`<native:radio>` declares a single option:

- `value` - The option's value (required, string). Must be unique within the group. `radioValue` is also accepted
- `label` - Inline label (optional, string)
- `disabled` - Disable just this option (optional, boolean, default: `false`)

A radio's own `a11y-label` and `a11y-hint` are accepted but not read by either platform.

Put only `<native:radio>` elements directly in the group: iOS leaves out any other child, while Android draws it.

## Validation errors

On a screen that uses the [`ValidatesInput`](../digging-deeper/validation) trait, the group shows its field's first
error message on its own: it turns on the error state and replaces `supporting` with the message. The field is the
`native:model` property, or `error-for` when you bind `:value` yourself. A truthy `is-error` skips the lookup and
keeps your own `supporting` text.

## Examples

### Plan picker

@verbatim
```blade
@php $selectedPlan = 'free'; @endphp

<native:radio-group native:model="selectedPlan" label="Choose a plan">
    <native:radio value="free"     label="Free — $0/mo" />
    <native:radio value="pro"      label="Pro — $9/mo" />
    <native:radio value="team"     label="Team — $29/mo" />
    <native:radio value="custom"   label="Enterprise (contact sales)" disabled />
</native:radio-group>

<native:text class="text-sm text-theme-on-surface-variant">Current plan: {{ $selectedPlan }}</native:text>
```
@endverbatim

### Manual handler

When you need side effects beyond a simple property write, bind `:value` yourself and handle
`@change` — `$shippingMethod` is a public string property and `setShipping()` a public method on
your component, receiving the new value as its parameter:

@verbatim
```blade
<native:radio-group :value="$shippingMethod" @change="setShipping" label="Shipping">
    <native:radio value="standard" label="Standard (5-7 days)" />
    <native:radio value="express"  label="Express (1-2 days)" />
    <native:radio value="pickup"   label="Store pickup" />
</native:radio-group>
```
@endverbatim

## Element

```php
use Native\Mobile\UI\Elements\RadioGroup;
use Native\Mobile\UI\Elements\Radio;

RadioGroup::make(
    Radio::make('free')->label('Free'),
    Radio::make('pro')->label('Pro'),
    Radio::make('team')->label('Team'),
)
    ->value($plan)
    ->label('Choose a plan')
    ->onChange('setPlan');
```

### `RadioGroup` methods

- `make(Element ...$children)` - Create a group with radio children
- `value(string $selectedValue)` - Currently selected value
- `label(string $text)` - Group label
- `disabled(bool $value = true)` - Disable the group
- `a11yLabel(string $value)`, `a11yHint(string $value)` - Accessibility
- `supporting(string $text)` - Helper text below the group
- `error(bool $on = true)` - Show the error state
- `syncMode(string $mode)` - Set by `native:model` modifiers; no effect on the renderers
- `onChange(string $method)` - Component method invoked on selection change

### `Radio` methods

- `make(string $value = '')` - Create a radio with a value
- `label(string $label)` - Inline label
- `disabled(bool $value = true)` - Disable the option
