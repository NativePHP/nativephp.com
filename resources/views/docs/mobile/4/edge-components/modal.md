---
title: Modal
order: 280
---

## Overview

A full-screen modal overlay. Visibility is driven by the `visible` prop. Use a [bottom sheet](bottom-sheet) for
contextual actions; reach for `<native:modal>` when you want the entire screen covered (e.g. an onboarding flow,
image preview, or detail view).

Per Material 3, backdrop and surface colors come from `theme.background`. The close icon uses `theme.onSurfaceVariant`.

@verbatim
```blade
@php
    $showDetails = false;
    $description = 'Everything about the selected item goes here.';
@endphp

<native:column class="w-full gap-3 items-start">
    <native:button label="View details" @press="$showDetails = true" />

    <native:modal :visible="$showDetails" @dismiss="$showDetails = false">
        <native:column class="w-full h-full p-4 gap-4 safe-area">
            <native:text class="text-2xl font-bold text-theme-on-surface">Details</native:text>
            <native:text class="text-base text-theme-on-surface-variant">{{ $description }}</native:text>
        </native:column>
    </native:modal>
</native:column>
```
@endverbatim

<aside>

Inline handlers like `@press="$showDetails = true"` work in Jump previews. In your own app, call a method instead:

```php
public bool $showDetails = false;

public function openDetails(): void { $this->showDetails = true; }
public function closeDetails(): void { $this->showDetails = false; }
```

@verbatim
```blade
<native:button label="View details" @press="openDetails" />
<native:modal :visible="$showDetails" @dismiss="closeDetails">
```
@endverbatim

</aside>

## Props

- `visible` - Whether the modal is shown (required, boolean). Bind it (`:visible="$open"`): a static
  `visible="false"` is a non-empty string and counts as `true`
- `dismissible` - Render a close button (a circled X at the top trailing corner on iOS, a `Close` button at the top
  leading corner on Android), and on Android let the back button close the modal (optional, boolean,
  default: `true`). `dismissable` is also accepted. Bind `:dismissible="false"` to turn it off
- `transition` - How the modal comes and goes (optional, string, default: `slide`):
    - `slide` — slides up from the bottom
    - `fade` — fades in over the screen and out again. A fading modal keeps drawing what it last showed while it
      fades out, so you can empty it as you close it
- `morph-from` - The `ref` of an image on the screen that grows into the modal as it opens and shrinks back as it
  closes (optional, string). See [Morphing an image](#morphing-an-image)
- `morph-to` - The `ref` of the image inside the modal that `morph-from` grows into (optional, string)
- `a11y-label` - Accessibility label (optional)

## Events

- `@dismiss` - Component method called when the user dismisses the modal: a tap on the close button, or on Android
  the back button. A full-screen modal has no swipe-to-dismiss. Always handle this to keep your `visible` state in
  sync

## Children

Accepts any EDGE elements as children. The children are rendered inside the modal's content area below the
auto-supplied close button (when `dismissible`).

<aside>

The `@dismiss` callback only fires from explicit user actions (the close button, or Android's back button).
Programmatically setting `visible` to `false` from PHP does not fire the callback.

</aside>

## Examples

### Image preview

@verbatim
```blade
@php
    $showImage = false;
    $previewUrl = 'https://picsum.photos/800/1200';
@endphp

<native:column class="w-full gap-3 items-start">
    <native:button label="Preview image" @press="$showImage = true" />

    <native:modal :visible="$showImage" @dismiss="$showImage = false">
        <native:column class="w-full h-full" center>
            <native:image src="{{ $previewUrl }}" class="w-full" fit="contain" />
        </native:column>
    </native:modal>
</native:column>
```
@endverbatim

### Non-dismissible loading modal

@verbatim
```blade
@php $processing = false; @endphp

<native:column class="w-full gap-3 items-start">
    <native:button label="Start processing" @press="$processing = true" />

    <native:modal :visible="$processing" :dismissible="false">
        <native:column fill center :gap="16">
            <native:activity-indicator size="lg" />
            <native:text class="text-base text-theme-on-surface">Processing...</native:text>
            {{-- A real app closes this from PHP when the work finishes;
                 the button stands in for that here since the modal can't
                 be dismissed by the user. --}}
            <native:button label="Done" variant="secondary" @press="$processing = false" />
        </native:column>
    </native:modal>
</native:column>
```
@endverbatim

### Morphing an image

Name an image on the screen with `morph-from` and an image inside the modal with `morph-to`, both by their `ref`. As
the modal fades in, the picture flies from where the first is drawn to where the second is, and as it fades out it
flies back. This is the photo viewer's opening. A morph always fades the modal, whatever its `transition`.

@verbatim
```blade static
@foreach ($photos as $photo)
    <native:pressable @press="view({{ $photo->id }})">
        <native:image ref="thumb-{{ $photo->id }}" :src="$photo->url" fit="cover" class="w-[100] h-[100]" />
    </native:pressable>
@endforeach

<native:modal :visible="$viewing !== null" :morph-from="'thumb-'.$viewing?->id" morph-to="viewed-photo" @dismiss="close">
    <native:image ref="viewed-photo" :src="$viewing?->url" fit="contain" class="w-full h-full" />
</native:modal>
```
@endverbatim

To page the modal to another image, move both names to the new pair. When the image on the screen is off screen, or
either image hasn't loaded, the modal just fades.

## Element

```php
use Native\Mobile\UI\Elements\Modal;

Modal::make()
    ->visible($showDetails)
    ->dismissible(true)
    ->onDismiss('closeDetails');
```

- `make()` - Create a modal
- `visible(bool $value = true)` - Toggle visibility
- `dismissible(bool $value = true)` - Allow user dismissal
- `transition(string $transition)` - `fade`; any other value restores the default slide
- `morphFrom(string $ref)`, `morphTo(string $ref)` - Image refs for the morph; an empty string clears one
- `a11yLabel(string $value)` - Accessibility label
- `onDismiss(string $method)` - Component method invoked on dismissal
