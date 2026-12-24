---
title: Bottom Sheet
order: 130
---

## Overview

A modal panel that slides up from the bottom of the screen. Use it for contextual actions, forms, and detail views
that overlay the main content. Renders as SwiftUI's `.sheet` with `presentationDetents` on iOS and a Material3
`ModalBottomSheet` on Android.

Per Material 3, the container color resolves from the theme's `surface` token. For a custom surface wrap content in a
`<native:column class="bg-...">`.

@verbatim
```blade
@php $showSheet = false; @endphp

<native:column class="w-full gap-3 items-start">
    <native:button label="Open bottom sheet" @press="$showSheet = true" />

    <native:bottom-sheet :visible="$showSheet" @dismiss="$showSheet = false">
        <native:column class="w-full p-4 gap-3">
            <native:text class="text-xl font-bold text-theme-primary">Sheet Title</native:text>
            <native:text class="text-base text-theme-on-surface-variant">Sheet content goes here.</native:text>
            <native:button label="Close" @press="$showSheet = false" />
        </native:column>
    </native:bottom-sheet>
</native:column>
```
@endverbatim

<aside>

Inline handlers like `@press="$showSheet = true"` work in Jump previews. In your own app, call a method instead:

```php
public bool $showSheet = false;

public function openSheet(): void { $this->showSheet = true; }
public function closeSheet(): void { $this->showSheet = false; }
```

@verbatim
```blade
<native:button label="Open" @press="openSheet" />
<native:bottom-sheet :visible="$showSheet" @dismiss="closeSheet">
```
@endverbatim

</aside>

## Props

- `visible` - Whether the sheet is shown (required, boolean). Bind it (`:visible="$open"`): a static
  `visible="false"` is a non-empty string and counts as `true`
- `detents` - Allowed sheet heights (optional, default: `"medium,large"`). Comma-separated combination of the values
  below. iOS honors each height. Android's sheet has only two stops, a partial one at about half the screen and full
  height: `small`, `medium` or a fraction below `1` turns on the partial stop, and the exact sizes are ignored
    - `small` (25% of screen)
    - `medium`
    - `large`
    - `full` (100% of screen)
    - `fit` - Exactly as tall as the content, measured on the device and capped at `large`. On iOS it combines with
      the others: `"fit,large"` opens at the content's height and drags up to `large`. On Android a `fit` sheet
      opens at its content's height and ignores any other detents listed beside it
    - A numeric fraction `0.0`–`1.0` for a custom height (e.g. `"0.4"` for 40%)
- `title` - The sheet's title (optional, string). See [Titled sheets](#titled-sheets)
- `close-label` - What VoiceOver reads for the close button of a titled sheet on iOS (optional, string, default: the
  system's own label). Pass your app's translation of "Close" if the system language may differ from your app's.
  `closeLabel` is also accepted
- `permanent` - The sheet can't be swiped away: dragging only moves between detents, and Android's back press doesn't
  dismiss it either (optional, boolean, default: `false`). Close it by setting `visible` to `false`
- `background-interaction` - Keep the screen behind the sheet usable: no dimming, and touches pass through (optional,
  boolean, default: `false`). iOS only: Android's sheet is a modal window that always blocks the screen behind it.
  For an always-on panel over a live screen on both platforms, use `<native:sheet-pane>`. `backgroundInteraction` is
  also accepted
- `a11y-label` - Accessibility label (optional)
- `a11y-hint` - Accepted, but currently has no effect: only `a11y-label` is read

## Events

- `@dismiss` - Component method called when the user dismisses the sheet: a swipe down, a tap outside, Android's back
  press, or the close button of a [titled sheet](#titled-sheets) on iOS

## Children

Accepts any EDGE elements as children. The children are rendered inside the sheet's content area.

## Examples

### Action sheet

@verbatim
```blade
@php $showActions = false; @endphp

<native:column class="w-full gap-3 items-start">
    <native:button label="Show actions" @press="$showActions = true" />

    <native:bottom-sheet :visible="$showActions" @dismiss="$showActions = false" detents="small">
        <native:column class="w-full gap-0 pb-8">
            <native:pressable @press="$showActions = false" class="w-full px-4 py-3">
                <native:row class="gap-3 items-center">
                    <native:icon class="text-theme-on-surface-variant" name="edit" :size="24" />
                    <native:text class="text-base text-theme-on-surface-variant">Edit</native:text>
                </native:row>
            </native:pressable>
            <native:divider />
            <native:pressable @press="$showActions = false" class="w-full px-4 py-3">
                <native:row class="gap-3 items-center">
                    <native:icon class="text-theme-on-surface-variant" name="share" :size="24" />
                    <native:text class="text-base text-theme-on-surface-variant">Share</native:text>
                </native:row>
            </native:pressable>
            <native:divider />
            <native:pressable @press="$showActions = false" class="w-full px-4 py-3">
                <native:row class="gap-3 items-center">
                    <native:icon name="delete" :size="24" color="#EF4444" />
                    <native:text class="text-base" color="#EF4444">Delete</native:text>
                </native:row>
            </native:pressable>
        </native:column>
    </native:bottom-sheet>
</native:column>
```
@endverbatim

### Form in a sheet

@verbatim
```blade
@php
    $showForm = false;
    $itemName = '';
    $itemDescription = '';
@endphp

<native:column class="w-full gap-3 items-start">
    <native:button label="Add item" @press="$showForm = true" />

    <native:bottom-sheet :visible="$showForm" @dismiss="$showForm = false" detents="medium,large">
        <native:column class="w-full p-4 gap-4">
            <native:text class="text-xl font-bold text-theme-on-surface-variant">Add Item</native:text>
            <native:outlined-text-input label="Name" native:model="itemName" />
            <native:outlined-text-input label="Description" native:model="itemDescription" multiline :min-lines="3" />
            <native:row class="gap-2 justify-end">
                <native:button label="Cancel" variant="secondary" @press="$showForm = false" />
                <native:button label="Save" @press="$showForm = false" />
            </native:row>
        </native:column>
    </native:bottom-sheet>
</native:column>
```
@endverbatim

### Custom height

@verbatim
```blade
@php
    $showPreview = false;
    $previewUrl = 'https://picsum.photos/600/400';
@endphp

<native:column class="w-full gap-3 items-start">
    <native:button label="Preview" @press="$showPreview = true" />

    <native:bottom-sheet :visible="$showPreview" @dismiss="$showPreview = false" detents="0.4">
        <native:image src="{{ $previewUrl }}" class="w-full h-full" fit="cover" />
    </native:bottom-sheet>
</native:column>
```
@endverbatim

### Titled sheets

A `title` draws the sheet the way each platform designs its own:

- **iOS** puts the content in a navigation stack whose inline bar shows the title and the system's close button. The
  close button runs `@dismiss`, like a swipe down. A `permanent` sheet has no close button.
- **Android** shows the title as Material heading text under the drag handle, with no close button. The sheet closes
  on a swipe down, a tap outside, or back.

@verbatim
```blade
<native:bottom-sheet :visible="$showFilters" title="Filters" @dismiss="$showFilters = false" detents="fit">
    <native:column class="w-full p-4 gap-3">
        <native:toggle label="In stock only" native:model="inStockOnly" />
    </native:column>
</native:bottom-sheet>
```
@endverbatim

### Permanent sheet

A permanent sheet over a screen that stays usable, like the panel in a maps app. `background-interaction` is iOS only:

@verbatim
```blade
<native:bottom-sheet :visible="true" permanent background-interaction detents="small,medium,large">
    <native:column class="w-full p-4 gap-3">
        <native:text class="text-lg font-semibold">Nearby</native:text>
    </native:column>
</native:bottom-sheet>
```
@endverbatim

<aside>

Always handle the `@dismiss` event to update your component state. If you don't, the `visible` property will be out
of sync with the actual sheet state after the user dismisses it by gesture.

</aside>

## Element

```php
use Native\Mobile\UI\Elements\BottomSheet;

BottomSheet::make()
    ->visible($showSheet)
    ->detents('medium,large')
    ->title('Filters')
    ->onDismiss('hideSheet');
```

- `make()` - Create a bottom sheet
- `visible(bool $value = true)` - Toggle visibility
- `detents(string $detents)` - Allowed heights
- `title(string $title)` - Sheet title. An empty string leaves the sheet untitled
- `closeLabel(string $label)` - VoiceOver label for the iOS close button
- `permanent(bool $value = true)` - Stop the sheet being swiped away
- `backgroundInteraction(bool $value = true)` - Keep the screen behind usable (iOS only)
- `a11yLabel(string $value)` - Accessibility label
- `a11yHint(string $value)` - Accepted, but currently has no effect
- `onDismiss(string $method)` - Component method invoked on dismissal
