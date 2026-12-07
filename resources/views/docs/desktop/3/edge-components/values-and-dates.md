---
title: Values and Dates
order: 70
---

A slider picks a number and a date picker a date or a time. A progress bar and an activity indicator show that work is going on:

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:slider native:model="volume" :min="0" :max="100" :step="5" />
    <native:date-picker native:model="dueOn" label="Due" />

    <native:progress-bar :value="$uploaded / $total" />
</native:column>
```
@endverbatim

## Sliders

<x-docs.element-shot name="values" alt="A slider, a progress bar and an activity indicator in an export pane, as macOS draws them" />

A slider is bound to a float. Without `min` and `max` it runs from 0 to 1, and with a `step` it moves in steps of that size:

@verbatim
```blade
<native:slider native:model="opacity" :min="0" :max="1" :step="0.1" />
```
@endverbatim

The value crosses to your app as a 32-bit float, so 0.7 arrives as 0.699999988, and you may want to round it.

Your property is updated on each move of the thumb. With `native:model.blur` it is updated when the user lets go, and with `native:model.debounce.300ms` once the thumb rests for that long:

@verbatim
```blade
<native:slider native:model.blur="brightness" :min="0" :max="100" />
```
@endverbatim

## Date pickers

<x-docs.element-shot name="dates" alt="An inline calendar, an analog clock, and date and time fields, as macOS draws them" />

A date picker is bound to a string, written as a calendar or a clock on the wall shows it. The `mode` decides what it picks:

@verbatim
```blade
<native:date-picker native:model="day" label="Day" />
<native:date-picker native:model="opensAt" mode="time" />
<native:date-picker native:model="startsAt" mode="datetime" min="2026-01-01" />
```
@endverbatim

| Mode | The value looks like |
|---|---|
| `date` (the default) | `2026-07-25` |
| `time` | `14:30` |
| `datetime` | `2026-07-25T14:30` |

The value has no time zone, so no conversion moves it to another day. It is what `Carbon::parse()` and a date column of your database accept, and an empty string is no date. `min` and `max` limit what may be picked, in the same format.

By default a date picker is a field the user types or clicks into. `picker-style="inline"` shows a calendar, or a clock for a time. A compact picker with no date shows its `placeholder` as a button, and with `clearable` it has a button that takes the date away:

@verbatim
```blade
<native:date-picker
    native:model="remindAt"
    mode="datetime"
    placeholder="Add a reminder"
    clearable
/>

<native:date-picker native:model="day" picker-style="inline" />
```
@endverbatim

`locale` and `hour-format` (`auto`, `12` or `24`) change how the value is shown, and `timezone` decides which day the picker takes as the current one. None of them changes the value your component gets:

@verbatim
```blade
<native:date-picker native:model="startsAt" mode="time" locale="nl-NL" hour-format="24" />
```
@endverbatim

A date picker sends its value as soon as a date is picked, so `native:model.blur` and `native:model.debounce` throw an `InvalidArgumentException` on one.

## Progress bars

The `value` of a progress bar runs from 0 to 1. Without a value, the bar shows that work is going on, without saying how far along it is:

@verbatim
```blade
<native:progress-bar :value="$done / $total" />
<native:progress-bar />
```
@endverbatim

A `color` attribute colors the bar.

## Activity indicators

An activity indicator is the spinning wheel of macOS. Its `size` is `sm`, `md` (the default) or `lg`, and a `color` colors it:

@verbatim
```blade
<native:row class="items-center gap-2">
    <native:activity-indicator size="sm" />
    <native:text class="text-sm text-zinc-500">Importing contacts</native:text>
</native:row>
```
@endverbatim

To show a spinner in a button, give the button `loading`. See [Buttons](buttons#busy-and-disabled).

## Responding to a change

`@change` calls a method of your component with the new value, after `native:model` has written the property:

@verbatim
```blade
<native:date-picker native:model="dueOn" @change="reschedule" />
```
@endverbatim

```php
use Illuminate\Support\Carbon;

public function reschedule(string $date): void
{
    $this->task->update(['due_on' => Carbon::parse($date)]);
}
```

A date picker shows the first validation error of the field it is bound to in place of its `supporting` text, as a [text input](text-inputs#showing-errors) does. A slider and a date picker take `disabled`.

## What desktop ignores

These raise no error:

| Element | Attribute | Why |
|---|---|---|
| `slider` | `size` | A slider on desktop has one size |
| `date-picker` | `title`, `confirm-label`, `cancel-label` | They are about the dialog of Android |
| `date-picker` | `picker-style="wheel"` | It shows a field with a stepper in place of the wheels |
| `progress-bar` | `track-color` | The system draws the rest of the bar |
