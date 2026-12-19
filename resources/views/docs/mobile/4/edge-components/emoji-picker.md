---
title: Emoji Picker
order: 221
package: mobile-ui
---

## Overview

The platform's own emoji chooser, shown while `visible` is true. It draws nothing where it is placed.

iOS has no public emoji picker view, so it raises the system emoji keyboard, with its search, categories, recents and
skin tones, with a Done bar above it. Android shows Jetpack's `EmojiPickerView` in a bottom sheet, with categories,
recents, and skin-tone and gender variants on a long press.

@verbatim
```blade
@php $picking = false; @endphp

<native:button label="Add reaction" @press="$picking = true" />

<native:emoji-picker
    :visible="$picking"
    @change="react"
    @dismiss="$picking = false"
/>
```
@endverbatim

```php
public bool $picking = false;

public array $reactions = [];

public function react(string $emoji): void
{
    $this->reactions[] = $emoji;

    $this->picking = false;
}
```

The picker stays up until you set `visible` to `false`, so close it in the `@change` handler for a single pick, or
leave it up to pick several.

## Props

- `visible` - Whether the picker is shown (required, boolean). `"false"`, `"0"` and `"off"` read as false
- `done-label` - Text of the button on the bar above the iOS emoji keyboard that closes it (optional, string,
  default: `Done`) [iOS]. Android's sheet closes with a swipe or the back button. `doneLabel` is also accepted
- `a11y-label` - Accessibility label (optional)

## Events

- `@change` - Component method called with each picked emoji as a string
- `@dismiss` - Component method called when the person closes the picker themselves: Done, a tap outside, a swipe
  down, or the back button. Setting `visible` to `false` from PHP doesn't call it

<aside>

The emoji arrives exactly as the platform hands it over. It can carry a skin-tone modifier or a variation selector,
or be a ZWJ sequence newer than what your server or database accepts. Check it before you store or send it.

</aside>

## Element

```php
use Native\Mobile\UI\Elements\EmojiPicker;

EmojiPicker::make()
    ->visible($picking)
    ->doneLabel(__('Done'))
    ->onChange('react')
    ->onDismiss('closePicker');
```

- `make()` - Create an emoji picker
- `visible(bool $value = true)` - Show or hide the picker
- `doneLabel(string $label)` - Text of the iOS Done button
- `onChange(string $method)` - Component method called with each picked emoji
- `onDismiss(string $method)` - Component method called when the person closes the picker
