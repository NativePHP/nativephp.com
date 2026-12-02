---
title: Gestures
order: 130
---

## Introduction

Any element may answer the mouse. An event attribute names a public method of your screen, which runs when the user clicks, double clicks or holds the element:

@verbatim
```blade
<native:column class="p-4 rounded-lg bg-white" @press="open({{ $note->id }})" @doubleTap="edit({{ $note->id }})">
    <native:text class="font-medium">{{ $note->title }}</native:text>
</native:column>
```
@endverbatim

The method runs on the screen of the window the user clicked in. Values you write in the call are handed to it, and an event that carries a value, such as the `$speed` of `@hold`, adds it after them. See [Actions](../screens/actions).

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

A [pressable](buttons#pressable) is the element to use for a control of your own: with one of these events, it grows a little under the pointer, takes the keyboard focus, and VoiceOver reads it as a button. A column, a row, a text or an icon with a `@press` answers the click without any of that.

## Elements that take the click themselves

A button and a chip call `@press` themselves, from the mouse, the keyboard and VoiceOver, and take no other event on this page. A toggle, a checkbox, a radio group, a select, a button group, a tab row, a text input, a slider, a date picker and a web view use the click for what they do, so they call none of these events. Use their `@change` in its place. A list item calls `@press` for a click on the row, beside its own controls.

## Holding

`@hold` repeats for as long as the user holds the element, so it suits a button that steps a value. The first event comes the moment the element is pressed, so a quick click is one step. The events come 2 a second at first, 4 a second after five seconds, 8 after seven and 16 after nine. Each carries a `$speed` of 1/8, 1/4, 1/2 or 1 to match, so your method may take bigger steps as the hold goes on:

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

A hold ends when the user lets go, drags the pointer off the element, or the element goes away, and `@release` is called once for every hold that started. `@pressUp` is likewise called once after every `@pressDown`.

From the keyboard, Space or Return on a focused pressable sends what one click sends: its `@press`, or a down, a hold at the first speed, an up and a release.

## Context menus

A pressable takes a `:context-menu` that opens on a right click or a Control-click, beside a `:menu` that opens on a click. See [Menus](../desktop-features/menus).

## Gesture area

A gesture area is a column that tracks touch gestures on a phone. On desktop it answers `@press` and `@longPress`:

@verbatim
```blade
<native:gesture-area class="w-full h-64" @press="togglePlayback" @longPress="showInfo">
    <native:image src="{{ $video->poster }}" class="w-full h-full" fit="cover" />
</native:gesture-area>
```
@endverbatim

The touch gestures of a gesture area raise no error on desktop, so a view that a phone shares keeps working:

| Attribute | On desktop |
|---|---|
| `pan-y` | A drag moves the content up and down, and your screen is not told where it went |
| `pan-x`, `zoom`, `pinch`, `snap-x`, `snap-y`, `trigger-x`, `trigger-y`, `bounded`, `content-ratio`, `swipe-fingers`, `@swipe`, `@dragEnd`, `@zoomEnd`, `@pinchEnd`, `@trigger`, `@doubleTap` | Nothing |

A pinch or a swipe writes one line to the log.
