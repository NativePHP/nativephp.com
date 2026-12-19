---
title: Date Picker
order: 215
package: mobile-ui
---

## Overview

Native date, time, or date-and-time selection. iOS uses SwiftUI's `DatePicker`; Android uses the Material 3 date and
time pickers behind a trigger field.

Values cross the bridge as wall-clock ISO 8601 strings with no timezone offset, shaped by `mode`:

| `mode`     | Value              |
|------------|--------------------|
| `date`     | `2026-07-25`       |
| `time`     | `14:30` (24-hour)  |
| `datetime` | `2026-07-25T14:30` |

No UTC conversion happens on the way, so a picked date never shifts by a day. A `Y-m-d` value is what a `date`
column holds and goes straight into `Carbon::parse()`.

@verbatim
```blade
@php $dueDate = ''; @endphp

<native:date-picker
    label="Due date"
    placeholder="Pick a date"
    native:model="dueDate"
    min="2026-01-01"
/>
```
@endverbatim

## Props

- `mode` - What is picked: `date`, `time` or `datetime` (optional, string, default: `date`). It also decides the
  shape of `value`, `min` and `max`
- `value` - The selected value (optional, string). Any ISO 8601 string, or a `DateTimeInterface` such as a Carbon
  instance when bound with `:value`. A fuller value than the mode needs is cut down, so
  `2026-07-25T14:30:00Z` in `date` mode is `2026-07-25`. An empty string clears the selection and shows the
  placeholder
- `min` / `max` - Earliest and latest selectable value, read the same way as `value` (optional). Not allowed with
  `mode="time"`: neither platform can limit a time of day, so it throws. Check the time in your component instead
- `label` - Text above the picker (optional, string)
- `placeholder` - Trigger text while nothing is selected (optional, string)
- `picker-style` - How the picker is shown (optional, string, default: `compact`):
    - `compact` — a trigger that opens the picker: a popover on iOS, a dialog on Android
    - `inline` — the calendar or clock drawn in place
    - `wheel` — iOS's spinning wheels. Android has none and draws `inline`
- `clearable` - Show an X in the compact trigger while a value is picked (optional, boolean, default: `false`).
  Tapping it sends `''` to `@change`. Inline and wheel pickers always show a date, so they draw no X
- `clear-label` - What a screen reader says for the X (optional, string, default: `Clear`)
- `title` - Heading of the picker dialog (optional, string) [Android]
- `confirm-label` / `cancel-label` - Dialog button text (optional, string, default: `OK` / `Cancel`) [Android]. iOS
  commits on selection and has no buttons
- `timezone` - IANA timezone the calendar runs in, such as `Europe/London` (optional, string, default: the device's).
  It doesn't change the value, which is always wall-clock time: it decides what "today" is. Throws on an unknown
  timezone
- `locale` - BCP 47 locale for display, such as `en-GB` or `de-DE`: month and weekday names, the first day of the
  week, and the 12- or 24-hour clock (optional, string, default: the device's). It never changes the value
- `hour-format` - `auto` (the locale's), `12` or `24` (optional, string, default: `auto`). Display only
- `disabled` - Disable the picker (optional, boolean, default: `false`)
- `supporting` - Helper text below the picker (optional, string). Drawn in `theme.destructive` while the picker is in
  its error state
- `is-error` - Show the error state (optional, boolean, default: `false`). `error` and `isError` are also accepted
- `error-for` - Validation field whose first error message the picker shows (optional, string, default: the
  `native:model` property). `errorFor` is also accepted
- `a11y-label` - Accessibility label (optional)
- `a11y-hint` - Accessibility hint (optional)

`picker-style`, `clear-label`, `confirm-label`, `cancel-label` and `hour-format` also accept camelCase
(`pickerStyle`). `mode`, `picker-style` and `hour-format` throw on any other value.

Margin classes position the picker; its colors come from the theme. Padding and style classes (`p-*`, `bg-*`,
`border-*`, `rounded-*`) are ignored.

## Events

- `@change` - Component method called with the new value as a string, in the shape `mode` sets, once a selection is
  made. It is never called mid-scroll. A cleared picker sends `''`

## Two-way binding

`native:model` binds the value to a component property:

@verbatim
```blade static
<native:date-picker mode="time" label="Reminder" native:model="remindAt" />
```
@endverbatim

A picker commits each selection as it is made, so there is nothing to defer: `native:model.blur`,
`native:model.lazy` and `native:model.debounce` throw. Use plain `native:model`, and defer in your component if you
need to.

## Validation errors

On a screen that uses the [`ValidatesInput`](../digging-deeper/validation) trait, the picker shows its field's first
error message on its own: it turns on the error state and replaces `supporting` with the message. The field is the
`native:model` property, or `error-for` when you bind `:value` yourself. A truthy `is-error` skips the lookup and
keeps your own `supporting` text.

## Element

```php
use Native\Mobile\UI\Elements\DatePicker;

DatePicker::make()
    ->mode('datetime')
    ->label(__('Starts'))
    ->value($event->starts_at)
    ->min(now())
    ->locale('en-GB')
    ->onChange('setStartsAt');
```

- `make()` - Create a date picker
- `mode(string $mode)` - `date`, `time` or `datetime`
- `value(string|DateTimeInterface|null $value)` - Selected value
- `min(string|DateTimeInterface|null $value)`, `max(string|DateTimeInterface|null $value)` - Selectable range
- `label(string $text)`, `placeholder(string $text)` - Label and empty-trigger text
- `pickerStyle(string $style)` - `compact`, `inline` or `wheel`
- `clearable(bool $value = true)`, `clearLabel(string $text)` - Clear button
- `title(string $text)`, `confirmLabel(string $text)`, `cancelLabel(string $text)` - Dialog text [Android]
- `timezone(string $identifier)`, `locale(string $tag)`, `hourFormat(string $format)` - Calendar and display
- `disabled(bool $value = true)` - Disable the picker
- `supporting(string $text)`, `error(bool $on = true)` - Helper text and error state
- `onChange(string $method)` - Component method called with the new value
