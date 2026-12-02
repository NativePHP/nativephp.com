---
title: Styling
order: 3
---

You style a screen with Tailwind classes in the `class` attribute of its elements. SuperNative Desktop reads the classes as it renders and draws them as native layout, spacing, colour and type. Nothing is compiled: there is no stylesheet and no build step.

@verbatim
```blade
<native:column class="w-full h-full p-6 gap-4 bg-white dark:bg-zinc-900">
    <native:text class="text-xl font-semibold">Inbox</native:text>
    <native:text class="text-sm text-black/55 dark:text-white/55">3 unread messages</native:text>
</native:column>
```
@endverbatim

The classes that apply to layout, such as `flex-row`, `gap-4` and `items-center`, are on [Layout Classes](../edge-components/layout-classes), which lists every class the Mac draws.

## Sizes and arbitrary values

Sizes follow Tailwind's scale, and a unit is a point on the screen. Where the scale has no step you need, write the value in brackets:

@verbatim
```blade
<native:column class="w-[380] h-full pt-1 pb-10 pl-11 pr-10">
    <native:text class="text-[15] font-semibold">Let's get started</native:text>
</native:column>
```
@endverbatim

## Colours

Colours take the names of Tailwind's palette, such as `bg-slate-100` or `text-indigo-700`, or a hex value in brackets. A slash and a number set the opacity:

@verbatim
```blade
<native:row class="h-5 px-2 items-center rounded-full bg-[#00AAA6]/15">
    <native:text class="text-[11] font-medium text-[#006B68]">Coming soon</native:text>
</native:row>
```
@endverbatim

A control that draws its own box, such as a button, a toggle or a select, keeps the look of macOS and ignores a background, a border and padding in its classes. Margin, width and height work on every element. For a button with a look of your own, use a `<native:pressable>`, see [Buttons](../edge-components/buttons).

## Changing classes with state

A class attribute may echo PHP, so the classes follow your screen's state:

@verbatim
```blade
<native:text class="text-sm {{ $invoice->overdue ? 'text-red-600' : 'text-gray-500' }}">
    {{ $invoice->number }}
</native:text>
```
@endverbatim

When the state changes, the screen renders again and the element takes its new classes.

## Dark mode

A class with the `dark:` prefix applies in the dark appearance. Each element carries its light and its dark value, so when the user switches macOS between light and dark, the window changes at once, without running your PHP:

@verbatim
```blade
<native:column class="p-6 bg-white dark:bg-zinc-900">
    <native:text class="text-black dark:text-white">Settings</native:text>
</native:column>
```
@endverbatim

By default your app follows the system appearance. To keep it light or dark whatever macOS uses, call `AppShell::theme()`, usually in the `boot()` method of your `NativeAppServiceProvider`:

```php
use SuperNative\Desktop\AppShell\Enums\Theme;
use SuperNative\Desktop\Facades\AppShell;

AppShell::theme(Theme::Dark);
```

The `dark:` classes then follow your app's theme. See [The Application](../desktop-features/the-application) for the theme and for the `AppearanceChanged` event.

## Showing and hiding

The `hidden` class hides an element. Paired with `dark:`, it shows one element in each appearance, which is how you swap an image that has a light and a dark version:

@verbatim
```blade
<native:image class="dark:hidden" :src="resource_path('images/logo-black.svg')" />
<native:image class="hidden dark:flex" :src="resource_path('images/logo-white.svg')" />
```
@endverbatim

To leave an element out based on your screen's state, use Blade's `@@if` around it.

## A view shared with a phone

If your app also runs on a phone, a class may name the platform it applies to. `macos:` applies on the Mac, and `ios:` and `android:` apply on a phone. A class for another platform is ignored, so one view serves all of them:

@verbatim
```blade
<native:column class="p-4 macos:p-6 gap-3">
    ...
</native:column>
```
@endverbatim

Platform prefixes combine with `dark:`, as in `macos:dark:bg-zinc-900`. See [Sharing an App with Mobile](../digging-deeper/sharing-with-mobile).

## Under a hidden title bar

A window with a hidden title bar runs its screen up to the top edge, under the window's buttons. Add the `safe-area-top` class to the element that holds your content to keep it clear of them. [Appearance](../windows/appearance#under-a-hidden-title-bar) explains how.
