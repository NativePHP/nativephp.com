---
title: Calendar
order: 50
---

The [calendar plugin](https://github.com/NativePHP/plugin-calendar) adds a `<native:calendar>` element that shows a day, a week, a month or a year, and your component puts the items in it. The user may move an item, drag its edges and draw a new one, and your methods decide what is saved:

@verbatim
```blade
<native:calendar view="week" :value="$date" @move="reschedule" @resize="reschedule" class="flex-1">
    @foreach ($meetings as $meeting)
        <native:calendar-item native:key="{{ $meeting->id }}" value="{{ $meeting->id }}"
            :start="$meeting->starts_at" :end="$meeting->ends_at"
            class="p-1 rounded-md bg-sky-100">
            <native:text class="text-xs font-semibold">{{ $meeting->title }}</native:text>
        </native:calendar-item>
    @endforeach
</native:calendar>
```
@endverbatim

<x-docs.gallery-window name="calendar-week" alt="A calendar app with four calendars in its sidebar and a week of meetings, each in the color of its calendar, with two that overlap side by side and a conference above the hours" />

Items that are on at the same time sit side by side, also while the user drags one over another.

## Installing

Require the package and register it. Your app's next build includes it:

```shell
composer require nativephp/plugin-calendar
php artisan native:plugin:register nativephp/plugin-calendar
```

## The calendar

| Attribute | What it does |
|---|---|
| `view` | `day`, `week` (the default), `month` or `year`. |
| `value` | A day in what the calendar shows. It is today without one. |
| `snap` | How many minutes a drag goes by at a time. 15 by default. |
| `week-starts` | The day a week begins with, by its name in English. `monday` by default. |
| `timezone` | The time zone the times are shown in. The time zone of your app by default. |
| `scroll-to` | The time at the top of a day or a week when it is first shown, such as `07:30`. `08:00` by default. |
| `all-day-label` | The text beside the items that last all day. |
| `more-label` | What a day of a month says when it has more items than fit, such as `:count more`. |

The names of days and months, and the way hours are written, follow the settings of the user's Mac.

This is the same app with `view="month"`. A day with more items than fit says how many there are:

<x-docs.gallery-window name="calendar-month" alt="The same calendar app showing the month of December, with the meetings of each day as short bars and a conference that runs over three days" />

## A whole app or a part of a page

The calendar fills the space you give it, so you may build a whole app around it or put a small one on a page.

For an app, give it the room beside your other elements with `flex-1`. The app in the pictures has a sidebar that decides which items are shown, and buttons that change the view and the date. Those are elements of your own, and the calendar reads the properties they change:

@verbatim
```blade
<native:column class="w-full h-full">
    <native:row class="w-full p-3 gap-2 items-center">
        <native:text class="flex-1 text-xl font-bold">{{ $date->format('F Y') }}</native:text>
        <native:button @press="previous">Previous</native:button>
        <native:button @press="next">Next</native:button>
    </native:row>

    <native:calendar view="{{ $view }}" :value="$date" @move="reschedule" class="w-full flex-1">
        {{-- Your items --}}
    </native:calendar>
</native:column>
```
@endverbatim

On a page, give it a height. This page has a month in a card, which shows when the trip is and lets the user pick a day to see its plans:

<x-docs.gallery-window name="trip-page" alt="A page about a trip to Lisbon with a small month beside its costs in a small sheet, above a list of bookings" />

@verbatim
```blade
<native:calendar view="month" :value="$day" @dayPress="choose" class="w-full h-72">
    <native:calendar-heading class="text-[10]" />
    <native:calendar-day :date="$day" class="bg-sky-50" />
    <native:calendar-item start="2027-04-10" end="2027-04-15" all-day class="px-1 py-0.5 rounded bg-sky-500">
        <native:text class="text-[10] text-white">Lisbon</native:text>
    </native:calendar-item>
</native:calendar>
```
@endverbatim

```php
public function choose(CarbonImmutable $day): void
{
    $this->day = $day;
}
```

Without an event such as `@move` or `@create`, the user can't change anything in it. In days this narrow, a short `more-label` such as `+:count` fits better.

## Items

An item needs a `start`. Its `end` is the moment it is over, and an hour after the start when you leave it out. Both take a date object or a string, and a day alone, such as `2026-12-28`, is that day in every time zone.

| Attribute | What it does |
|---|---|
| `value` | What your methods receive for this item, such as the key of its model. An item without one stays in its place. |
| `start`, `end` | When the item is on. |
| `all-day` | Puts the item above the hours, over each day it is on. |
| `fixed` | Keeps the user from moving and resizing this item. |
| `:context-menu` | The menu a right click on the item opens. |

What is inside an item is up to you. This one has a title at the top and its time at the bottom:

@verbatim
```blade
<native:calendar-item value="{{ $meeting->id }}" :start="$meeting->starts_at" :end="$meeting->ends_at" class="p-1 rounded-md bg-sky-100 border-l-4 border-sky-500">
    <native:text class="text-xs font-semibold">{{ $meeting->title }}</native:text>
    <native:spacer />
    <native:calendar-time format="g:i A" class="text-[10]" />
</native:calendar-item>
```
@endverbatim

`calendar-time` is the time the item begins. It changes while the user drags the item, where a time you write yourself changes after the drop.

Texts, spacers and icons, alone or in a `<native:row>` beside a text, are the cheapest to draw, so prefer those in a month with a hundred items. Any other element works as well. A year shows how many items a day has and not what is in them, so you may leave the content out there. A border on one side, such as `border-l-4`, is a straight bar in an item, also when the item has rounded corners.

A click on an item calls its `@press`. The plugin does nothing else with it, so whether you open a pane, a popover or a sheet is up to you:

@verbatim
```blade
<native:calendar-item value="{{ $meeting->id }}" :start="$meeting->starts_at" @press="open({{ $meeting->id }})">
```
@endverbatim

## Saving a change

Moving, resizing, drawing and removing are all off until you listen for them:

| Event | When it is called | What your method receives |
|---|---|---|
| `@move` | The user dropped an item somewhere else. | The value, the start, the end, and whether it lasts all day. |
| `@resize` | The user dragged the start or the end of an item. | The same as `@move`. |
| `@create` | The user drew an item, or double clicked an empty place. | The start, the end, and whether it lasts all day. |
| `@remove` | The user pressed Delete on an item. | The value. |
| `@dayPress` | The user clicked a heading, a number, or the text that says there is more. | The day. |

Type hint a model to receive the model itself:

```php
public function reschedule(Meeting $meeting, CarbonImmutable $start, CarbonImmutable $end, bool $allDay): void
{
    if ($meeting->locked) {
        return;
    }

    $meeting->update(['starts_at' => $start, 'ends_at' => $end, 'all_day' => $allDay]);
}
```

The item stays where the user dropped it until your method is done. After that, it is drawn where your component has it. So when you do not save a change, as with a locked meeting above, the item slides back to its place.

## Loading items

The calendar does not wait for its items. You may show it empty and load them in an [async task](../../background-work/async-tasks), and they appear in the grid that is already there. `Calendar::range()` returns the first moment a view shows and the first moment after it:

```php
use NativePHP\Calendar\Element\Calendar;

public function mount(): void
{
    [$start, $end] = Calendar::range('week', $this->date);

    $this->async(static fn () => Meeting::query()
        ->where('starts_at', '<', $end)
        ->where('ends_at', '>', $start)
        ->toBase()->get()->map(fn ($row) => (array) $row)->all()
    )->finished(fn (array $rows) => $this->meetings = Meeting::hydrate($rows));
}
```

Pass the same `$weekStarts` and `$timezone` to `range()` that you give the calendar, if you use them.

## Styling

Without classes, the calendar looks like the one of the Mac. A tag for each part changes that:

@verbatim
```blade
<native:calendar view="week">
    <native:calendar-heading class="text-xs text-zinc-500 today:text-rose-600" />
    <native:calendar-day class="border-zinc-200 weekend:bg-zinc-50 drag-over:bg-sky-50" />
    <native:calendar-hour class="text-[10] text-zinc-400 h-16" />
    <native:calendar-now class="border-rose-500" />
</native:calendar>
```
@endverbatim

| Tag | What it is |
|---|---|
| `calendar-heading` | The name of a day above a week and a month, and of a month in a year. Its body is for a day and a week. |
| `calendar-day` | A day: its background, its lines, and its number in a month. |
| `calendar-hour` | The times beside a day and a week. Its height is the height of an hour. |
| `calendar-now` | The line at the time it is now. It moves every minute, without calling your component. |

`today:`, `weekend:` and `outside:` style a day that is today, in the weekend, or in the month before or after the one that shows. Where several apply, `today:` wins. `drag-over:` styles the day an item is dragged over, and `dragging:` the item itself.

A tag with a `date` is for that day alone:

@verbatim
```blade
<native:calendar-day date="2026-12-31" class="bg-amber-50" />
```
@endverbatim

### Your own elements

A tag without a body gives its classes to what the calendar draws. A tag with a body replaces it with your own elements. Inside, a few tags stand for what only the calendar knows:

| Tag | What it shows |
|---|---|
| `calendar-date` | The date of the day, in a heading or a day. Its `format` is one of PHP's, such as `D j`. |
| `calendar-time` | The time of the hour, or the time it is now, and in an item the time it begins. Its `format` is `H:i` by default. |
| `calendar-items` | The items of a day, in a `calendar-day` of a month. |

@verbatim
```blade
<native:calendar-heading>
    <native:column class="items-center">
        <native:calendar-date format="l" class="text-xs text-zinc-500" />
        <native:calendar-date format="j" class="text-2xl today:text-rose-600" />
    </native:column>
</native:calendar-heading>

<native:calendar-now>
    <native:row class="w-full items-center gap-1">
        <native:calendar-time class="text-[10] text-rose-500" />
        <native:column class="flex-1 h-px bg-rose-500" />
    </native:row>
</native:calendar-now>
```
@endverbatim

A body on `calendar-day` is drawn for each of the 42 days of a month, so keep it small. A tag with only classes costs next to nothing.

## The keyboard

| Key | What it does |
|---|---|
| Tab, or the up and down arrows | Goes to the next or the previous item |
| Return or Space | Presses the item |
| Delete | Removes it |
| Control, Option and an arrow | Moves it by the snap, or by a day |
| Control, Option, Shift and the up or down arrow | Makes it shorter or longer |
| Escape | Ends a drag, and the item goes back |

VoiceOver reads each item with its day and times, and has the same moves as actions.

## See also

- [Drag and Drop](../../edge-components/drag-and-drop): `dragging:`, `drag-over:` and moving other elements.
- [Sheets and Popovers](../../edge-components/sheets-and-popovers): showing an item's details when it is pressed.
- [Async Tasks](../../background-work/async-tasks): loading items while the calendar is already on the screen.
