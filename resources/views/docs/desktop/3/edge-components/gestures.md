---
title: Gestures
order: 130
---

Any element may answer the mouse. An event attribute names a public method of your component:

@verbatim
```blade
<native:column
    class="p-4 rounded-lg bg-white"
    @press="open({{ $note->id }})"
    @doubleTap="edit({{ $note->id }})"
>
    <native:text class="font-medium">{{ $note->title }}</native:text>
</native:column>
```
@endverbatim

Values you write in the call are handed to the method, and an event that carries a value, such as the `$speed` of `@hold`, adds it after them. See [Actions](../components/actions).

## The events

| Event | Called when |
|---|---|
| `@press` | The element is clicked |
| `@longPress` | The mouse button is held on the element for half a second |
| `@doubleTap` | The element is double clicked |
| `@pressDown` | The mouse button goes down on the element |
| `@pressUp` | The mouse button goes up, or the press ends another way |
| `@hold` | Over and over, for as long as the element is held |
| `@release` | A hold ends |

A [pressable](buttons#pressable) is the element to use for a custom control: with one of these events, it takes the keyboard focus and VoiceOver reads it as a button. A column, a row, a text or an icon with a `@press` only answers the click.

## Elements that take the click themselves

A button and a chip take `@press` and no other event on this page. A toggle, a checkbox, a radio group, a select, a button group, a text input, a slider, a date picker and a web view use the click for what they do, so they call none of these events: use their `@change`. A list item calls `@press` for a click on the row, beside its controls. In a list the user selects rows in, a click selects the row, and a double click or Return calls `@press`. See [Selecting rows](lists#selecting-rows).

## Holding

`@hold` repeats for as long as the user holds the element, starting the moment it is pressed, so a quick click is one step. The events come 2 a second at first, 4 a second after five seconds, 8 after seven and 16 after nine, and each carries a `$speed` of 1/8, 1/4, 1/2 or 1 to match, so your method may take bigger steps as the hold goes on:

@verbatim
```blade
<native:pressable
    class="w-10 h-10 items-center justify-center rounded-full bg-zinc-200 dark:bg-zinc-700"
    a11y-label="Increase"
    @hold="increase"
    @release="saveQuantity"
>
    <native:icon name="add" />
</native:pressable>
```
@endverbatim

```php
public int $quantity = 1;

public function increase(float $speed): void
{
    $this->quantity += (int) round($speed * 8);
}

public function saveQuantity(): void
{
    $this->item->update(['quantity' => $this->quantity]);
}
```

A hold ends when the user lets go, drags the pointer off the element, or the element goes away. `@release` is called once for every hold that started, and `@pressUp` once after every `@pressDown`. From the keyboard, Space or Return on a focused pressable sends what one click sends.

## Gesture area

A gesture area answers `@press` and `@longPress` on desktop:

@verbatim
```blade
<native:gesture-area class="w-full h-64" @press="togglePlayback" @longPress="showInfo">
    <native:image src="{{ $video->poster }}" class="w-full h-full" fit="cover" />
</native:gesture-area>
```
@endverbatim

Its touch gestures raise no error on desktop:

| Attribute | On desktop |
|---|---|
| `pan-y` | A drag moves the content up and down, and your component is not told where it went |
| `pan-x`, `zoom`, `pinch`, `snap-x`, `snap-y`, `trigger-x`, `trigger-y`, `bounded`, `content-ratio`, `swipe-fingers`, `@swipe`, `@dragEnd`, `@zoomEnd`, `@pinchEnd`, `@trigger`, `@doubleTap` | Nothing |

A pinch or a swipe writes one line to the log.
