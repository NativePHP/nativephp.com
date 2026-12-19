---
title: Text Input
order: 430
---

## Overview

Native text input fields come in three variants:

- `<native:outlined-text-input>` — bordered field. Default, lower emphasis.
- `<native:filled-text-input>` — surface-fill background + bottom indicator line. Higher emphasis.
- `<native:bare-text-input>` — chromeless field with no Material chrome, for chat pills, search bars, and inline
  editors where the surrounding container supplies the visuals. See [Bare variant](#bare-variant).

All three share the same prop set and event API. Choose the outlined / filled pair based on emphasis, not behavior;
reach for bare when you want to style the input yourself.

On iOS the outlined and filled variants render as SwiftUI `TextField` / `SecureField` (`TextEditor` when `multiline`)
with Material3-style chrome; on Android they map to `OutlinedTextField` / `TextField` (filled). Per Material 3 these two have no per-instance color or
border overrides — all chrome resolves from the theme. For fully custom input visuals reach for the bare variant, or
drop to [`<native:pressable>`](pressable) wrapping your own drawing.

@verbatim
```blade
@php $email = ''; @endphp

<native:outlined-text-input
    label="Email"
    placeholder="you@example.com"
    native:model="email"
    keyboard="email"
    leading-icon="email"
/>
```
@endverbatim

`email` is a public string property on your component — the `@php` line stands in for
`public string $email = '';` and seeds the inline preview.

## Props

All three variants accept the same shared prop set, though the bare variant doesn't draw the label, supporting text or
decorations. It adds a `color` attribute on top — see [Bare variant](#bare-variant).

### Content

- `value` - Current text value (optional, string)
- `placeholder` - Placeholder shown when empty (optional, string)
- `label` - Label rendered above the field on iOS. Android uses the Material3 floating label inside the field, so a
  `placeholder` only shows once the field is focused (optional, string)
- `supporting` - Helper text rendered below the field (optional, string). Replaced by the validation message when the
  field has one — see [Validation errors](#validation-errors)
- `selection` - Where the caret goes when PHP changes the field's text: an offset (`:selection="$caret"`) or a
  `[start, end]` range to select (optional). See [Placing the caret](#placing-the-caret)

### State

- `disabled` - Disable the input (optional, boolean, default: `false`)
- `read-only` - Make the input read-only (optional, boolean, default: `false`). `readOnly` is also accepted
- `is-error` - Show error styling: the border / indicator and supporting text turn the theme's `destructive` color
  (optional, boolean, default: `false`). `error` and `isError` are also accepted. Without it, the field turns on
  error styling by itself when validation fails — see [Validation errors](#validation-errors)
- `error-for` - The property whose validation message this field shows (optional, string, default: the `native:model`
  property). See [Validation errors](#validation-errors)
- `loading` - Show a spinner in the trailing position (optional, boolean, default: `false`). Android also disables the
  field while it's on

The boolean attributes on this page (`disabled`, `read-only`, `is-error`, `loading`, `secure`, `revealable`,
`multiline`, `keep-focus-on-submit`, `autofocus`) are on whenever the value is non-empty, so `disabled="false"` still
disables the field. Bind them instead: `:disabled="$locked"`.

### Behavior

- `keyboard` - Keyboard hint string: `text` (default), `number`, `email`, `phone`, `url`, `decimal`, `password`,
  `numberPassword`. On iOS `password` uses the standard keyboard; `secure` is the masking mechanism. The keyboard
  type also decides capitalization and autocorrect — see [Capitalization](#capitalization)
- `autocapitalize` <x-docs.version-badge package="mobile-ui" since="0.5" /> - Override that capitalization: `none`, `sentences`, `words`, or `characters` (HTML's
  vocabulary). `off` and `never` mean `none`, and `on` means `sentences`. Leave it unset to let `keyboard` decide
  (optional, string). `autocapitalization`, `auto-capitalize` and `autoCapitalize` are also accepted
- `content-type` - What the field holds, for the platform's AutoFill: `username`, `email`, `password`,
  `new-password` or `one-time-code` (optional, string). `autocomplete` and `contentType` are also accepted. See
  [AutoFill](#autofill)
- `secure` - Mask input for passwords (optional, boolean, default: `false`). Also turns capitalization and
  autocorrect off, whatever `autocapitalize` says
- `revealable` - Draw a show / hide ("eye") toggle inside a `secure` field (optional, boolean, default: `false`). The
  toggle is handled natively and never reported to PHP. Does nothing without `secure`, and the bare variant ignores it
- `multiline` - Allow multiple lines (optional, boolean, default: `false`). The return key always inserts a line
  break, so `@submit` can't be reached from the keyboard; pair the field with a send button. See
  [Filling the height](#filling-the-height)
- `max-length` - Maximum character count (optional, int)
- `max-lines` - Maximum visible lines when `multiline`; the text scrolls past it (optional, int, default: `5` when
  `multiline`)
- `min-lines` - Minimum visible lines when `multiline` (optional, int)
- `keep-focus-on-submit` - Keep the keyboard up after `@submit` instead of unfocusing the field on return — the chat
  "send and keep typing" pattern (optional, boolean, default: `false`). `keep-focus` is also accepted
- `submit-label` - The action the keyboard's submit key shows: `next`, `done`, `go`, `search`, `send` or `return`
  (optional, string). Any other value throws an `InvalidArgumentException`. Leave it unset for the platform default.
  It only changes the key's face: pressing it still runs `@submit`. Ignored on a `multiline` field. `return` is iOS
  vocabulary; Android shows Done for it
- `next-focus` - The `ref` of the text input to move the keyboard to when this one is submitted (optional, string).
  The key shows `next` unless `submit-label` says otherwise. An empty value is ignored. See
  [Moving between fields](#moving-between-fields)
- `autofocus` - Focus the field and raise the keyboard as soon as it appears (optional, boolean, default: `false`).
  Set it on one field per screen at most: two would race for focus. `auto-focus` is also accepted
- `sync-mode` - How change events dispatch back to your component: `live` (default), `blur`, or `debounce`. Usually
  set via the `native:model` modifiers below, but accepted directly too
- `debounce-ms` - Milliseconds of inactivity before a `debounce` sync fires (optional, int, default: `300`)
- `selection-debounce-ms` <x-docs.version-badge package="mobile-ui" since="0.4" /> - Coalescing window for `@selectionChange` events (optional, int, default: `150`). `0` or
  less means the default; positive values are floored at one frame (16ms). See
  [Caret and selection reporting](#caret-and-selection-reporting)

### Decorations

- `prefix` - Text rendered before the input (optional, string)
- `suffix` - Text rendered after the input (optional, string)
- `leading-icon` - Icon name rendered at the start (optional, string)
- `trailing-icon` - Icon name rendered at the end (optional, string)
- `ios-leading-icon` / `android-leading-icon` <x-docs.version-badge package="mobile-ui" since="0.4" /> - Per-platform overrides for `leading-icon` (optional). See
  [Per-platform icons](#per-platform-icons)
- `ios-trailing-icon` / `android-trailing-icon` <x-docs.version-badge package="mobile-ui" since="0.4" /> - Per-platform overrides for `trailing-icon` (optional)

### Typography

- `font` - Custom font: a `resources/fonts/` file token or a config alias like `accent` (optional, string) — see [Text › Custom fonts](text#custom-fonts)
- `leading-*` classes set line height for the typed text (multi-line only). Applies on Android. On iOS, single-line fields ignore it; whether a `multiline` field shows it hasn't been confirmed (it works on [`<native:text>`](text#line-height))
- `line-height` / `line-height-px` attributes are an alternative to the `leading-*` classes: `line-height` is a multiplier of the font size, `line-height-px` an absolute override

### Sizing & accessibility

- `size` - `sm | md (default) | lg`
- `a11y-label` - Accessibility label (optional)
- `a11y-hint` - Accessibility hint (optional)

## Capitalization

<x-docs.version-badge package="mobile-ui" since="0.5" />

Declaring a `keyboard` type carries its typing behaviour with it, not just the key layout. Fields whose content is
case-sensitive or non-alphabetic never capitalize, and on iOS never autocorrect. Android doesn't set autocorrect, so
the keyboard decides:

| `keyboard` | Capitalization | Autocorrect (iOS) |
|------------|----------------|-------------|
| `text` (default) | sentences on iOS, none on Android | on |
| `email`, `url` | none | off |
| `number`, `decimal`, `phone`, `password`, `numberPassword` | none | off |

@verbatim
```blade static
{{-- Email keyboard AND no capitalized first letter — no extra attribute needed --}}
<native:outlined-text-input native:model="email" label="Email" keyboard="email" />
```
@endverbatim

Use `autocapitalize` for the cases a keyboard type can't imply:

@verbatim
```blade static
<native:outlined-text-input native:model="name" label="Full name" autocapitalize="words" />
<native:outlined-text-input native:model="code" label="Booking reference" autocapitalize="characters" />
```
@endverbatim

`autocapitalize` wins over the derived value, except on a `secure` field, which never capitalizes. An unrecognised
value falls back to the derived behaviour rather than erroring.

<aside>

A plain text field with neither attribute set capitalizes sentences on iOS and nothing on Android — each platform's
own default, left as-is. Set `autocapitalize` explicitly when you need the two to match.

</aside>

## Events

- `@change` - Component method called when the text changes. Receives the new value
- `@submit` - Component method called when the user submits (e.g. presses return). Receives the current value
- `@selectionChange` <x-docs.version-badge package="mobile-ui" since="0.4" /> - Component method called when the caret moves or the selection changes. Receives the full
  current text plus the selection start and end offsets — see
  [Caret and selection reporting](#caret-and-selection-reporting)
- `@caretChange` - Component method called with where a multiline field draws its caret, for placing something next
  to it — see [Caret position](#caret-position)

<aside>

All three variants are self-closing. They do not accept children.

</aside>

<aside>

To keep an input visible while the keyboard is up — a chat composer, a search bar — place it in a
[`<native:bottom-bar>`](../the-basics/layouts#keyboard-aware-bottom-content), which pins above the keyboard
automatically. Avoid manually padding or shifting the screen yourself.

</aside>

## Two-way Binding

Use the `native:model` directive for automatic two-way binding with a component property. The directive expands to
`:value`, `@change="__syncProperty(...)"`, and a `sync-mode` prop driven by the modifier chain.

@verbatim
```blade
@php $name = 'Ada'; $email = ''; $search = ''; @endphp

<native:outlined-text-input label="Name" native:model="name" />
<native:outlined-text-input label="Email" native:model.blur="email" />
<native:outlined-text-input label="Search" native:model.debounce.500ms="search" />

<native:text class="text-sm text-theme-on-surface-variant">Hello, {{ $name }}!</native:text>
```
@endverbatim

`name`, `email`, and `search` are public string properties on your component — typing syncs them back
automatically, so the `@{{ $name }}` echo updates as you type.

`sync-mode` semantics:

- `live` (default) — every keystroke fires `@change`
- `blur` — nothing is sent while the user types. The pending text is sent when the field loses focus, when the user
  submits, and just before a tap on another control (such as a Save button) is handled, so that handler sees the
  latest text
- `debounce` — fires after `debounce-ms` of inactivity (300ms when unset), or immediately in the same three cases as
  `blur`

### Choosing a sync mode

Plain `native:model` is `live`: every keystroke is a round trip to PHP and a re-render. That's fine for short fields
and for screens that react to each character, but it has a cost when someone types quickly. With several keystrokes
in flight, the value PHP sends back for an earlier keystroke can land after the user has typed more, and in
`nativephp/mobile-ui` 0.6.0 that older value overwrites the field. The visible symptom is characters vanishing (and
sometimes coming back) while typing.

For free-typed text, debounce the binding so only one sync goes out once the user pauses:

@verbatim
```blade static
<native:outlined-text-input native:model.debounce.150ms="title" @submit="add" />
```
@endverbatim

A short window like 150ms still feels live to the user. Reach for:

- `native:model.debounce.150ms` for text the user types freely: titles, notes, chat messages, new-item fields
- `native:model.debounce.300ms` (or longer) for search and filter boxes that trigger a query
- `native:model.blur` for form fields you only read when the form is submitted
- plain `native:model` only when you need every character, such as a character counter, and the field is short

Debounced and blurred fields flush any pending change on submit, on focus loss, and before a tap elsewhere is
handled. On submit the flush comes before `@submit` fires. The
`@submit` handler also receives the field's text as its last argument, so `@submit="add"` calls `add($text)`.

## Caret and selection reporting

<x-docs.version-badge package="mobile-ui" since="0.4" />

`@selectionChange` reports caret position and text selection back to your component — for the cases where `@change`
alone can't tell you *where* the user is typing. The handler receives the full current text plus the selection range:

```php
public function onCaretMove(string $text, int $selectionStart, int $selectionEnd)
{
    // $selectionStart === $selectionEnd when the caret is a plain cursor;
    // they differ when a range of text is selected.
}
```

Offsets are Unicode code points into the text — not UTF-16 units or bytes — so emoji count as one character and the
values are safe to feed straight into `mb_substr()`.

Events are coalesced on the native side: at most one every 150ms while the caret moves, and the trailing position
always fires. Tune the window per input with `selection-debounce-ms` (fluent: `->selectionDebounceMs()`) — `0` or
less means the default, positive values are floored at one frame (16ms).

The classic use is a mention / typeahead trigger:

@verbatim
```blade
@php $message = ''; @endphp

<native:outlined-text-input
    label="Message"
    native:model="message"
    @selectionChange="onCaretMove"
/>
```
@endverbatim

```php
public array $suggestions = [];

public function onCaretMove(string $text, int $start, int $end): void
{
    // Look backwards from the caret for an "@mention" trigger.
    $before = mb_substr($text, 0, $start, 'UTF-8');

    if (preg_match('/@(\w*)$/u', $before, $m)) {
        $this->suggestions = $this->matchingHandles($m[1]);
    } else {
        $this->suggestions = [];
    }
}
```

The handler slices the text at the caret, so typing `@ja` in the middle of a sentence surfaces suggestions for the
fragment under the cursor — something `@change` can't do, since it only carries the value.

<aside>

Every `@selectionChange` event carries the full current text and costs a full component re-render. That is
independent of the `native:model` sync mode — pairing it with `native:model.blur` or `.debounce` still ships the
field contents to PHP on the selection cadence, not the model cadence. If you only need the text, stick with
`@change`; reach for `@selectionChange` only when the caret position matters.

</aside>

A few contract details:

- `@selectionChange` is never emitted for `secure` inputs. The callback isn't even serialized when `secure` is set,
  and both renderers additionally refuse to emit — so caret telemetry can't leak password-field context.
- When PHP pushes a new `value` onto the input, the caret drops at the end, or where [`selection`](#placing-the-caret)
  puts it. Both platforms report that immediately as a single event, bypassing the debounce — a handler that rewrites
  the bound model will see one follow-up event.
- Discontiguous selections (multi-range, iOS) are reported as a single span from the lowest start to the highest
  end, so the range can cover text the user did not select.
- `read-only` inputs don't report on iOS, where read-only implies disabled and the field never focuses; they do on
  Android, which keeps them focusable for copy.

<aside>

Caret and selection reporting requires `nativephp/mobile` 4.0+, which ships the `text_selection` callback kind.

</aside>

## Placing the caret

`selection` is the other direction from `@selectionChange`: where the caret goes when PHP changes the field's text.
Pass an offset for a caret, or `[start, end]` to select a range. Offsets are Unicode code points into the new text, as
`@selectionChange` reports them, and are clamped to it. Inserting a template with the caret where the name goes, for
example:

@verbatim
```blade static
<native:outlined-text-input native:model="message" :selection="$caret" multiline />
<native:button label="Use template" @press="useTemplate" />
```
@endverbatim

```php
public string $message = '';

public ?int $caret = null;

public function useTemplate(): void
{
    $this->message = 'Hi , thanks for getting in touch.';
    $this->caret = 3; // after "Hi "
}
```

- The field only reads `selection` at the moment it takes a new value from PHP, so it never moves the caret while the
  user types. A value PHP sets with no `selection` leaves the caret at the end.
- A field that mounts with a value isn't PHP changing its text, so the caret starts at the end there too.
- Keep the attribute on the field and pass `null` when there's nothing to place. On iOS a field that gains or loses
  the attribute between renders is rebuilt, which drops the keyboard.
- Never applied to a `secure` field.

## Caret position

`@caretChange` reports where a multiline field draws its caret, in points (dp on Android), so you can place something
next to it, such as a mention list in an `absolute` column. Type the handler's parameter as `Native\Mobile\UI\Caret`
and the payload is decoded for you:

```php
use Native\Mobile\UI\Caret;

public function caretMoved(Caret $caret): void
{
    // $caret->x, $caret->y, $caret->width, $caret->height
    // $caret->line, $caret->fieldWidth, $caret->fieldHeight
}
```

- `x`, `y`, `width` and `height` are measured from the top-left of the field's visible area, with its scrolling taken
  off. `y` goes negative, or past `fieldHeight`, when the caret's line has scrolled out of view. Add the field's own
  position in its parent to place something by the caret.
- `line` is the visual line the caret is on, wrapped lines included, counting from `0` at the top of the text.
- It runs after the caret moves, after the text is laid out again, and after the field scrolls, coalesced with the same
  `selection-debounce-ms` window as `@selectionChange`, and only when something changed.
- Only multiline fields send it, only while focused, and never a `secure` field.
- Literal arguments come first, as usual: `@caretChange="caretMoved('body')"` calls `caretMoved('body', $caret)`.

## Filling the height

A multiline field with `h-full` (or `fill`) takes the height its parent gives it and scrolls its own text, instead of
growing with its lines. `min-lines` still sets the least it shows, and `max-lines` no longer caps it. `flex-1` alone
doesn't do this, because in a row it means width. Put `h-full` on the field inside a `flex-1` column:

@verbatim
```blade static
<native:column class="flex-1 w-full p-4">
    <native:outlined-text-input native:model.debounce.150ms="body" multiline class="h-full" />
</native:column>
```
@endverbatim

## AutoFill

`content-type` tells the platform's AutoFill what a field holds. It's what lets a login form fill as a pair: iOS
needs a `username` field beside a `password` one to offer saved credentials. Set `new-password` on sign-up and
change-password fields to get a strong-password suggestion, and `one-time-code` to show an SMS code above the keyboard:

@verbatim
```blade static
<native:outlined-text-input label="Email" native:model="email" keyboard="email" content-type="username" />
<native:outlined-text-input label="Password" native:model="password" secure revealable content-type="password" />
```
@endverbatim

The value is spelled like HTML's `autocomplete` tokens. `current-password` is accepted for `password`, and camelCase or
snake_case (`newPassword`, `new_password`) is normalized. Unknown values are ignored. Nothing is inferred when it's
unset.

## Moving between fields

Give each field a `ref` and point `next-focus` at the next one. Submitting a field then moves the keyboard to the next
field, and the submit key shows Next:

@verbatim
```blade static
<native:outlined-text-input label="Name" native:model.blur="name" ref="name" next-focus="email" autofocus />
<native:outlined-text-input label="Email" native:model.blur="email" ref="email" next-focus="phone" keyboard="email" />
<native:outlined-text-input label="Phone" native:model.blur="phone" ref="phone" keyboard="phone" submit-label="done" @submit="save" />
```
@endverbatim

`@submit` still runs before the hop, and the field being left sends its text as it loses focus, so `.blur` bindings
see the value. If the target isn't on screen when the user submits, nothing moves.

## Validation errors

On a screen that uses [`ValidatesInput`](../digging-deeper/validation), a text input shows its own validation message.
When the field it's bound to with `native:model` has an error, it turns on error styling and shows the first message in
place of its `supporting` text:

@verbatim
```blade static
<native:outlined-text-input label="Email" native:model.blur="email" supporting="We'll never share it" />
```
@endverbatim

- `error-for` names the property to read the message from, for a field bound with `@change` instead of `native:model`,
  or one that should show another property's error.
- A truthy `is-error` turns this off for that field: it shows error styling with your own `supporting` text.
  `:is-error="false"` doesn't turn it off.

## Per-platform icons

<x-docs.version-badge package="mobile-ui" since="0.4" />

The shared `leading-icon` / `trailing-icon` names render the same icon on both platforms. When each platform should
show its own symbol, prefix the attribute with the platform — the same convention as
[`<native:button>`](button)'s `ios-icon`:

@verbatim
```blade
<native:outlined-text-input
    label="Email"
    leading-icon="email"
    ios-leading-icon="envelope.badge"
/>
```
@endverbatim

iOS renders the `envelope.badge` SF Symbol; Android falls back to the shared `email` name. The shared attribute is
the fallback for whichever platform has no override — set only a platform-prefixed attribute and the other platform
renders no icon at all.

Bound with `:`, the icon attributes also accept the typed icon enums (`App\Icons\Ios`, `App\Icons\Android`,
`App\Icons\AndroidOutlined`) instead of strings — see [Icon › Typed icon enums](icon#typed-icon-enums):

@verbatim
```blade
@use('App\Icons\Ios')
@use('App\Icons\AndroidOutlined')

<native:outlined-text-input
    label="Search"
    :ios-leading-icon="Ios::Magnifyingglass"
    :android-leading-icon="AndroidOutlined::Search"
/>
```
@endverbatim

## Bare variant

`<native:bare-text-input>` is a chromeless input — no outline, no fill, no label, no Material chrome, just the typing
affordance. It's built for chat input pills, search bars, and inline editors where the surrounding container provides
the visuals. On iOS it renders as a plain SwiftUI `TextField` (`TextEditor` when `multiline`); on Android as a Compose
`BasicTextField`.

It inherits the full shared prop set — `native:model`, `secure`, `multiline`, `keyboard`, `@submit`,
`keep-focus-on-submit`, `disabled`, `read-only`, and the rest — with these exceptions:

- It draws no `label`, `supporting` text, `prefix` / `suffix`, icons or `loading` spinner.
- It draws no `revealable` toggle. Supply your own show / hide control.
- On Android it sends every edit to PHP as it's typed, whatever the `sync-mode` or `native:model` modifier says.
- On Android it doesn't apply `max-length`.

Two things set it apart:

- **Class-based styling passes through.** Unlike the filled / outlined variants (which resolve all chrome from the
  theme), the bare variant lets element-level styling flow to the input directly: `bg`, `rounded-*`, borders, `glass`,
  opacity, elevation, and padding. So you can style the pill on the input itself, no wrapping row needed.
- **A `color` attribute** sets the text color — a hex value or a Tailwind token, with `dark:text-*` support for a
  light/dark pair. Useful when your wrapper overrides the background and the theme's default text color would vanish.

@verbatim
```blade static
@php $draft = ''; @endphp

<native:bare-text-input
    class="flex-1 glass rounded-full px-4 py-2 dark:text-slate-700"
    placeholder="Message"
    native:model="draft"
    @submit="send"
    keep-focus-on-submit
/>
```
@endverbatim

The `color` attribute can be set explicitly or picked up from a `text-*` class on the input:

@verbatim
```blade static
@php $query = ''; @endphp

<native:bare-text-input placeholder="Search" native:model="query" color="slate-700" />
<native:bare-text-input placeholder="Search" native:model="query" class="text-slate-700 dark:text-slate-300" />
```
@endverbatim

<aside>

`<native:bare-text-input>` is self-closing. It does not accept children.

</aside>

## Examples

### Login form

@verbatim
```blade
@php $email = ''; $password = ''; @endphp

<native:column class="w-full gap-4 p-4">
    <native:outlined-text-input
        label="Email"
        placeholder="you@example.com"
        native:model="email"
        keyboard="email"
        leading-icon="email"
    />
    <native:outlined-text-input
        label="Password"
        placeholder="Enter password"
        native:model="password"
        secure
        leading-icon="lock"
    />
    <native:button label="Sign In" @press="login" />
</native:column>
```
@endverbatim

### Filled variant with validation error

@verbatim
```blade
@php $email = 'not-an-email'; @endphp

<native:filled-text-input
    label="Email"
    native:model="email"
    is-error
    supporting="Please enter a valid email address"
/>
```
@endverbatim

### Multiline textarea

@verbatim
```blade
@php $message = ''; @endphp

<native:outlined-text-input
    label="Message"
    placeholder="Type your message..."
    native:model="message"
    multiline
    :min-lines="3"
    :max-lines="8"
/>
```
@endverbatim

### Search with submit

@verbatim
```blade
@php $query = ''; @endphp

<native:filled-text-input
    placeholder="Search..."
    native:model.debounce.300ms="query"
    @submit="submitSearch"
    leading-icon="search"
/>
```
@endverbatim

### Prefix and suffix

@verbatim
```blade
@php $price = '49'; @endphp

<native:outlined-text-input
    label="Price"
    native:model="price"
    prefix="$"
    suffix=".00"
    keyboard="decimal"
/>
```
@endverbatim

## Element

```php
use Native\Mobile\UI\Elements\OutlinedTextInput;
use Native\Mobile\UI\Elements\FilledTextInput;
use Native\Mobile\UI\Elements\BareTextInput;

OutlinedTextInput::make()
    ->label('Email')
    ->placeholder('you@example.com')
    ->value($email)
    ->keyboard('email')
    ->leadingIcon('email')
    ->onChange('updateEmail');
```

All three elements share the same fluent API (defined on `BaseTextInput`):

- `value(string $text)`, `placeholder(string $text)`, `label(string $text)`, `supporting(string $text)`
- `disabled(bool $value = true)`, `readOnly(bool $value = true)`, `error(bool $value = true)`, `loading(bool $value = true)`
- `selection(?int $start, ?int $end = null)` - Where the caret goes when PHP sets the value; `null` places nothing
- `keyboard(string|int $type)`, `secure(bool $value = true)`, `maxLength(int $length)`
- `revealable(bool $value = true)` - Show / hide toggle inside a `secure` field
- `autocapitalize(string $mode)` - `none | sentences | words | characters`. `autocapitalization()` is an alias
- `contentType(string $type)` - AutoFill content type
- `multiline(bool $value = true)`, `maxLines(int $lines)`, `minLines(int $lines)`
- `keepFocusOnSubmit(bool $value = true)` - Keep the keyboard up after `@submit`
- `submitLabel(string $label)` - `next | done | go | search | send | return`; throws on anything else
- `nextFocus(string $ref)` - The `ref` of the field to focus on submit. Set this field's own ref with `ref()`
- `autofocus(bool $value = true)` - Focus the field when it appears
- `prefix(string $text)`, `suffix(string $text)`
- `leadingIcon(?string $name = null, IosSymbol|string|null $ios = null, AndroidSymbol|string|null $android = null)` -
  pass a shared `$name`, or per-platform `$ios` / `$android` symbols for a different icon on each platform
- `trailingIcon(?string $name = null, IosSymbol|string|null $ios = null, AndroidSymbol|string|null $android = null)` -
  same per-platform form as `leadingIcon()`
- `size(string $value)` - `sm | md | lg`
- `font(string $name)` - Custom font (file token or config alias)
- `a11yLabel(string $value)`, `a11yHint(string $value)`
- `syncMode(string $mode)`, `debounceMs(int $ms)`
- `selectionDebounceMs(int $ms)` <x-docs.version-badge package="mobile-ui" since="0.4" /> - Coalescing window for `@selectionChange` events (150ms when unset; `0` or less
  means the default, positive values floored at 16ms)
- `onChange(string $method)`, `onSubmit(string $method)`, `onSelectionChange(string $method)` <x-docs.version-badge package="mobile-ui" since="0.4" />
- `onCaretChange(string $method)` - Caret position handler for multiline fields

`BareTextInput` adds one method on top of the shared API:

- `color(string $color)` - Text color as a hex value or Tailwind token (with `dark:text-*` support)
