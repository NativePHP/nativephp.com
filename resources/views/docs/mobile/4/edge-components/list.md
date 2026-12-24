---
title: List
order: 270
---

## Overview

A virtualized list container. On iOS, renders as a SwiftUI `List`; on Android, as a `LazyColumn` / `LazyRow`
inside a Material pull-to-refresh box. Both platforms support pull-to-refresh, swipe actions and end-reached
loading.

Pair with [`<native:list-item>`](#list-item) for Material3 list rows, or use any EDGE element as a child.

@verbatim
```blade
<native:list separator on-refresh="refresh" on-end-reached="loadMore">
    @foreach($contacts as $contact)
        <native:list-item
            headline="{{ $contact->name }}"
            supporting="{{ $contact->email }}"
            leadingMonogram="{{ $contact->initials }}"
            trailingIcon="forward"
            @press="openContact({{ $contact->id }})"
        />
    @endforeach
</native:list>
```
@endverbatim

## Props

- `horizontal` - Lay out children horizontally instead of vertically (optional, boolean, default: `false`). A
  horizontal list has no separators or swipe actions. Android keeps pull-to-refresh and end-reached loading; iOS
  draws a plain horizontal scroll with neither
- `shows-indicators` - Show scroll indicators (optional, boolean, default: `true`) [iOS]. Bind it to turn them off
  (`:shows-indicators="false"`): a static `shows-indicators="false"` is a non-empty string and counts as `true`.
  `showsIndicators` is also accepted
- `separator` - Render dividers between rows (optional, boolean, default: `false`). Android always draws inset
  dividers between the rows of an inset-grouped (sectioned) list, whatever this is set to
- `plain` - Force a flat, ungrouped list. By default a list containing `<native:list-section>` children adopts the
  inset-grouped style (rounded cards — iOS `.insetGrouped`, grouped cards on Android); `plain` keeps flat rows with
  plain section headers instead (optional, boolean, default: `false`)
- `transparent` - Let the screen behind the list show through instead of the system list background (optional,
  boolean, default: `false`) [iOS]. A `bg-*` color on the list already replaces that background; use `transparent`
  when the list should sit on the screen's own gradient, image or background layer. Android's list draws no
  background of its own
- `row-color` - Fill every row with one color, such as the white cards of an inset-grouped settings list (optional,
  string). Takes any [color value](../digging-deeper/theming#color-values). Rows are otherwise clear. `rowColor` is
  also accepted
- `on-refresh` - Component method called on pull-to-refresh (optional, string)
- `on-end-reached` - Component method called when the user nears the end of the list (optional, string)
- `end-reached-buffer` <x-docs.version-badge package="mobile-ui" since="0.7" /> - Number of items from the end at which `on-end-reached` is triggered (optional, integer, default: `3`, minimum: `1`)
- `on-visible-range` - Component method called with `(int $first, int $last)`, the positions of the first and last
  rows on screen, each time either end has moved by `visible-range-step` rows (optional, string). It isn't called
  before the list has moved a step from the top. See [Placeholder rows](#placeholder-rows)
- `visible-range-step` - How many rows either end of the visible range moves before `on-visible-range` is called
  again (optional, integer, default: `10`, minimum: `1`)
- `on-scroll-end` - Component method called with `(int $first, int $last)` once a scroll comes to rest (optional,
  string). A drag, a fling and a scroll to the top each end in one call; a tap that doesn't move the list isn't a
  scroll. A list that also reports its visible range sends the range at rest here instead
- `auto-scroll-to` <x-docs.version-badge package="mobile-ui" since="0.9" /> - [Open the list at a row](#opening-at-a-row)
  (optional, integer). The list scrolls when it is created
  and again when the index changes, never while it stays the same, so re-renders don't pull it away from where the
  reader scrolled. A negative index turns it off; an index past the last row waits until that row exists
- `scroll-y` / `scroll-x` <x-docs.version-badge since="4.10.2" /> <x-docs.version-badge package="mobile-ui" since="0.12.2" /> - A
  [`SharedValue`](../digging-deeper/native-motion#scrolling) that follows the scroll position, in points from the start
  of the content (optional)

The callback attributes also accept camelCase: `onRefresh`, `onEndReached`, `endReachedBuffer`, `onVisibleRange`,
`visibleRangeStep`, `onScrollEnd`, `autoScrollTo`. Row positions count the rows of a `<native:list-section>`
in the section's place.


## Children

Accepts any EDGE elements as children. `<native:list-item>` is the canonical child for Material3-style rows.

## List Item

A pre-styled Material3 row with a headline, optional supporting + overline text, and configurable leading + trailing
content slots.

<aside>

#### Attribute spelling

`<native:list-item>` takes its content, slot, color and elevation attributes in camelCase (`leadingIcon`,
`trailingText`, `leadingCheckbox`, `headlineColor`). The kebab-case spellings (`leading-icon`, `leading-checkbox`) are
silently ignored. Callback and array attributes are the exception and use kebab-case: `on-leading-change`,
`on-trailing-change`, `on-trailing-press`, `on-swipe-delete`, `leading-actions`, `trailing-actions`,
`trailing-badges`, `trailing-menu` and `trailing-a11y-label`. The callbacks, `trailing-menu` and `trailing-a11y-label`
also accept camelCase (`onLeadingChange`, `trailingMenu`); `leading-actions`, `trailing-actions` and `trailing-badges`
are kebab-case only. Everything below is listed with the spelling that works.

Bind boolean slots with `:` so a false value stays false: `:leadingCheckbox="$task->done"`. A literal
`leadingCheckbox="false"` is a non-empty string and renders a checked box.

</aside>

@verbatim
```blade
<native:list-item
    headline="Inbox"
    supporting="42 unread"
    leadingIcon="email"
    trailingIcon="forward"
    @press="openInbox"
/>
```
@endverbatim

### Text props

- `headline` - Primary text (required, string)
- `supporting` - Secondary text rendered below the headline (optional, string)
- `overline` - Small caption rendered above the headline (optional, string)

### Leading slot (mutually exclusive)

- `leadingIcon` - Icon name rendered as a leading icon. Pair with `leadingIconIos` / `leadingIconAndroid` to
  override the [icon](icon) per platform
- `leadingAvatar` - URL of a circular avatar image
- `leadingMonogram` - Monogram text, cut to its first 2 characters (combine with `leadingMonogramColor`)
- `leadingMonogramColor` - Hex color for monogram background
- `leadingImage` - URL of a square image with a small radius
- `leadingImageFit` - How `leadingImage` fits its square: `cover` fills and crops (default); `contain` shows the
  whole image while preserving its aspect ratio. For logos or wide images, set `leadingImageFit="contain"`.
  Works on iOS and Android; `leading-image-fit` is also accepted
- `leadingCheckbox` - Boolean value for a leading checkbox (bind it: `:leadingCheckbox="$done"`). Interactive when `on-leading-change` is set —
  tapping the box fires your handler with the new value (the row's own `@press` still handles taps elsewhere
  on the row); without a handler it renders as a static state glyph on iOS, while Android still toggles it on screen
- `leadingRadio` - Boolean value for a leading radio button. Interactive when `on-leading-change` is set;
  otherwise a static glyph on iOS, while Android still toggles it on screen

### Trailing slot (mutually exclusive)

- `trailingIcon` - Icon name rendered as a trailing icon. Pair with `trailingIconIos` / `trailingIconAndroid` to
  override the [icon](icon) per platform
- `trailingText` - Trailing text label
- `trailingCheckbox` - Boolean value for a trailing checkbox. Interactive when `on-trailing-change` is set;
  otherwise a static glyph on iOS, while Android still toggles it on screen
- `trailingSwitch` - Boolean value for a trailing switch. Interactive when `on-trailing-change` is set
- `trailingIconButton` - Icon name for a tappable trailing button. Handle taps with `on-trailing-press` (see
  [Events](#events))
- `trailing-a11y-label` - Accessibility label for the trailing icon button (recommended whenever
  `trailingIconButton` is set). See [Accessibility](../digging-deeper/accessibility)
- `trailing-menu` - Attach a tap-to-open dropdown to the row's trailing edge (`trailingMenu` also works). When set without an explicit trailing
  slot, an `ellipsis` icon button is auto-created as the anchor. See [Menus](menus)

In place of the trailing slot, a row can show a stack of small status icons:

- `trailing-badges` - An array of small status badges drawn right-aligned, so several can show at once (e.g. a
  flag and a pin). Each badge is `['icon' => ..., 'ios' => ..., 'android' => ..., 'color' => 'red-500']`, where
  `icon` is a shared [icon](icon) name, `ios` / `android` override it per platform, and `color` takes any
  [color value](../digging-deeper/theming#color-values), including alpha hex and `/N` opacity.
  When a row has badges they replace the trailing slot, so don't combine them with a trailing icon, text or
  control

### Trailing appearance

- `trailingTextStyle` <x-docs.version-badge package="mobile-ui" since="0.9" /> - Size of `trailingText`: `headline` matches the headline size; `label` uses a small caption
- `trailingAlign` <x-docs.version-badge package="mobile-ui" since="0.9" /> - Vertical alignment of both the leading and trailing slots: `center` or `top`. On Android,
  `center` also uses two-line row spacing, and `top` has no effect

Both props are optional. When omitted, each platform keeps its defaults: iOS uses headline-sized trailing text
and centered slots; Android uses a small trailing label and top-aligns slots in rows with both overline and
supporting text. Set `trailingTextStyle="headline" trailingAlign="center"` for headline-sized, centered trailing
text on both platforms.

### Color overrides

All color props accept the full [color grammar](../digging-deeper/theming#color-values) — hex (including
`#RRGGBBAA` alpha), Tailwind palette names, and `/N` opacity modifiers (`red-300/20`).

- `headlineColor`, `supportingColor`, `overlineColor` - Colors for the text styles
- `containerColor` - Row background color
- `leadingIconColor`, `trailingIconColor`, `trailingTextColor` - Colors for the slot content
- `leadingIconBgColor` - Background color of the leading icon's circle

### State and accessibility

- `disabled` - Disable the row (optional, boolean, default: `false`)
- `a11y-label` / `a11y-hint` - Accepted, but neither platform's list-item renderer reads them yet: screen readers
  read the row's own text. Label an icon-only trailing button with `trailing-a11y-label`. See
  [Accessibility](../digging-deeper/accessibility)
- `tonalElevation` - Tonal elevation in dp [Android]
- `shadowElevation` - Shadow elevation in dp [Android]

### Events

- `@press` / `@longPress` - Standard press handlers on the row
- `on-swipe-delete` - Shortcut for a single destructive trailing swipe. For anything richer, use
  `trailing-actions` below.

- `on-leading-change` / `on-trailing-change` - Component method called when the leading/trailing checkbox,
  radio or switch is toggled, receiving the new value. Without a handler a checkbox or radio is a static glyph on
  iOS, while Android still toggles it on screen.

- `on-trailing-press` - Component method called when the trailing icon button is tapped, on both platforms. This
  attribute needs the `nativephp/mobile-ui` release that includes
  [NativePHP/mobile-ui#108](https://github.com/NativePHP/mobile-ui/pull/108). In 0.6.0 it is silently ignored and
  only the fluent `->onTrailingPress()` on a `ListItem` element works. `@trailing-press` never works: unknown `@name`
  attributes are treated as child-component events and dropped from plain elements

Handlers receive their arguments in this order: the arguments you wrote in the expression, then the value the control
sends. So `on-leading-change="toggleTask(@{{ $task->id }})"` calls `toggleTask($id, $checked)`:

```php
public function toggleTask(int $id, bool $checked): void
{
    Task::whereKey($id)->update(['done' => $checked]);
}
```

`on-swipe-delete` and `@press` send no value, so `on-swipe-delete="deleteTask(@{{ $task->id }})"` calls
`deleteTask($id)`. To drive these from a test, see [Testing a list](#testing-a-list).

### Swipe actions

Configure swipe actions on either edge with `leading-actions` and `trailing-actions` — each an array of action
definitions the user reveals by swiping the row. Each action is an array:

- `method` - Component method to call when the action is tapped (required)
- `label` - The action's text
- `ios` / `android` - The action [icon](icon), resolved per platform (or `icon` for a shared name)
- `tint` - Background color: any [color value](../digging-deeper/theming#color-values), including alpha hex and
  `/N` opacity. It applies to a destructive action too
- `role` - Set to `destructive` to render in the platform's delete style, on either edge

Swipe actions only work on rows that are direct children of `<native:list>` (or a `<native:list-section>`) —
they are attached by the list renderer, so a standalone `<native:list-item>` silently ignores them.

@verbatim
```blade
<native:list>
    @foreach ($emails as $email)
        <native:list-item
            :headline="$email->subject"
            :leading-actions="[
                ['method' => 'toggleRead('.$email->id.')', 'label' => 'Read', 'ios' => 'envelope.open', 'android' => 'mark_email_read', 'tint' => '#3B82F6'],
            ]"
            :trailing-actions="[
                ['method' => 'flag('.$email->id.')',   'label' => 'Flag',   'ios' => 'flag',  'android' => 'flag',   'tint' => '#F97316'],
                ['method' => 'delete('.$email->id.')', 'label' => 'Delete', 'ios' => 'trash', 'android' => 'delete', 'role' => 'destructive'],
            ]"
        />
    @endforeach
</native:list>
```
@endverbatim

## List Section

Group rows under a header (and optional footer) with `<native:list-section>` — a SwiftUI `Section` on iOS, a
header item and its rows on Android. On Android the header pins to the top while its rows scroll only in a `plain`
list; in the inset-grouped style it scrolls with its section. Place `<native:list-item>` children inside; a section on its own renders nothing.

A list that contains sections automatically adopts the inset-grouped style (rounded cards); pass `plain` to the
list to keep flat rows with plain section headers instead.

@verbatim
```blade
<native:list>
    <native:list-section header="Fruits" footer="2 items">
        <native:list-item headline="Apple" />
        <native:list-item headline="Banana" />
    </native:list-section>
    <native:list-section header="Vegetables">
        <native:list-item headline="Carrot" />
    </native:list-section>
</native:list>
```
@endverbatim

- `header` - Section header text
- `footer` - Optional footer text below the section

```php
use Native\Mobile\UI\Elements\ListSection;

ListSection::make('Fruits', ListItem::make('Apple'))->footer('1 item');
```

### `ListSection` methods

- `make(string $header = '', Element ...$children)` - Create a section with a header and rows
- `header(string $text)` - Set the section header text
- `footer(string $text)` - Set the optional footer text

## Sticky Header

A `<native:sticky-header>` is a row that pins to the top of the list once it reaches it, while the rows after it
scroll underneath, like CSS `position: sticky`. The next sticky header pushes it off. It lays its children out like a
[column](column), so give it a background or the rows will show through it.

@verbatim
```blade static
<native:list>
    <native:list-item headline="Compose a post" leadingIcon="edit" @press="compose" />

    <native:sticky-header class="w-full bg-theme-surface px-4 py-2">
        <native:button label="3 new posts" @press="showNewPosts" />
    </native:sticky-header>

    @foreach ($posts as $post)
        <native:list-item :native:key="'post-'.$post->id" :headline="$post->title" />
    @endforeach
</native:list>
```
@endverbatim

It only pins as a direct child of a list with no `<native:list-section>` children; on iOS it is a pinned `Section`
header of a plain `List`, on Android a `stickyHeader` item. A `hidden` sticky header takes no space. It takes the
shared layout and style attributes and has no props of its own.

```php
use Native\Mobile\UI\Elements\StickyHeader;

StickyHeader::make(Button::make('3 new posts')->onPress('showNewPosts'))->bg('#FFFFFF');
```

## Placeholder Rows

A long list doesn't have to send every row. Put a `<native:list-placeholder>` in place of each row far from the
screen: it is an empty row drawn at the height the list last measured for the row it stands in for, so nothing on
screen moves when the real row comes back. Give the placeholder the same `native:key` as the row, so it takes the
row's place in the list instead of replacing it.

Rows are only measured while the list reports its visible range, so pair placeholders with `on-visible-range`:

```php
public int $first = 0;

public int $last = 40;

public function showRange(int $first, int $last): void
{
    $this->first = $first;
    $this->last = $last;
}
```

@verbatim
```blade static
<native:list on-visible-range="showRange" :visible-range-step="10">
    @foreach ($commits as $i => $commit)
        @if ($i >= $first - 30 && $i <= $last + 30)
            <native:list-item :native:key="'commit-'.$commit->id" :headline="$commit->message" />
        @else
            <native:list-placeholder :native:key="'commit-'.$commit->id" :estimated-height="72" />
        @endif
    @endforeach
</native:list>
```
@endverbatim

- `estimated-height` - Height in points for a row the list hasn't measured yet (optional, float, default: the list's
  typical row height). `estimatedHeight` is also accepted

```php
use Native\Mobile\UI\Elements\ListPlaceholder;

$row = $nearScreen ? ListItem::make($commit->message) : ListPlaceholder::make()->estimatedHeight(72);
$row->key('commit-'.$commit->id);
```

For a collection too large to loop over at all, use [`<native:virtual-list>`](virtual-list), which only builds the
rows in its window.

## Examples

### Settings menu

@verbatim
```blade
<native:list separator>
    <native:list-item headline="Profile"       leadingIcon="person"        trailingIcon="forward" @press="openProfile" />
    <native:list-item headline="Notifications" leadingIcon="notifications" trailingIcon="forward" @press="openNotifications" />
    <native:list-item headline="Privacy"       leadingIcon="lock"          trailingIcon="forward" @press="openPrivacy" />
    <native:list-item headline="Help"          leadingIcon="help"          trailingIcon="forward" @press="openHelp" />
</native:list>
```
@endverbatim

### Swipe-to-delete with pull-to-refresh

The checkbox, swipe, and row press are three independent targets on one row: tapping the box fires
`on-leading-change`, swiping left fires `on-swipe-delete`, tapping anywhere else fires `@press`.

@verbatim
```blade
<native:list separator on-refresh="refreshTasks">
    @foreach($tasks as $task)
        <native:list-item
            headline="{{ $task->title }}"
            supporting="{{ $task->due }}"
            :leadingCheckbox="$task->done"
            on-leading-change="toggleTask({{ $task->id }})"
            trailingIcon="forward"
            on-swipe-delete="deleteTask({{ $task->id }})"
            @press="openTask({{ $task->id }})"
        />
    @endforeach
</native:list>
```
@endverbatim

> [!NOTE]
> Pull-to-refresh needs to own the pull gesture, so it only fires when the list is the screen's scrolling
> container — inside another scroll view (like this docs page) the outer container wins the pull. Swipe and
> checkbox work inline; run the refresh on a dedicated screen.

### Infinite scroll

`loadMore()` is a method on your component that fetches the next page and appends it to the collection the loop
renders — in a real app the loop is `@@foreach ($posts as $post)` over your paginated results. The fixed `range()`
here just gives the demo enough rows to scroll before the end-reached trigger fires.

@verbatim
```blade
<native:list
    on-end-reached="loadMore"
    :end-reached-buffer="5"
>
    @foreach (range(1, 15) as $i)
        <native:list-item headline="Post {{ $i }}" supporting="Keep scrolling — loadMore() fires near the end" />
    @endforeach
</native:list>
```

A buffer of `5` triggers `loadMore()` when the list is within five items of the end. When omitted, the buffer defaults to `3`.
@endverbatim

### Opening at a row

Set `$openAt` to `2` to open the list at the third post. Use the post's position in the displayed order, not its
database ID. In a vertical list, count from `0` across [sections](#list-section), skipping headers and footers.

@verbatim
```blade static
<native:list :auto-scroll-to="$openAt">
    @foreach ($posts as $post)
        <native:list-item :native:key="'post-'.$post->id" :headline="$post->title" />
    @endforeach
</native:list>
```
@endverbatim

To return to the same row after the reader scrolls away, render once with `$openAt` set to `-1`, then set it back
to the row index in a later render. For a [virtual list](virtual-list#jumping-to-a-row), move the window too.

## Testing a list

In a [component test](../testing/introduction), target a row's callbacks by the expression you wrote in the template.
For the swipe-to-delete example above:

```php
use App\NativeComponents\Tasks;
use Native\Mobile\Testing\Native;

it('completes and deletes a task', function () {
    Native::test(Tasks::class)
        ->check('toggleTask(1)')       // tap the leading checkbox: calls toggleTask(1, true)
        ->press('deleteTask(1)')       // swipe-to-delete fires a press at its callback
        ->press('openTask(2)');        // tap the row
});
```

## Element

```php
use Native\Mobile\UI\Elements\NativeList;
use Native\Mobile\UI\Elements\ListItem;

NativeList::make(
    ListItem::make('Profile')->leadingIcon('person')->trailingIcon('forward'),
    ListItem::make('Settings')->leadingIcon('settings')->trailingIcon('forward'),
)
    ->separator()
    ->onRefresh('refresh')
    ->onEndReached('loadMore')
    ->endReachedBuffer(5);
```

### `NativeList` methods

- `make(Element ...$children)` - Create a list with children
- `horizontal(bool $value = true)` - Horizontal layout
- `showsIndicators(bool $value = true)` - Show scroll indicators
- `separator(bool $value = true)` - Render dividers between rows
- `onRefresh(string $method)` - Pull-to-refresh handler
- `onEndReached(string $method)` - End-reached handler
- `endReachedBuffer(int $items)` - Number of items from the end at which the end-reached handler is triggered (default: `3`)
- `plain(bool $value = true)` - Flat rows and plain section headers instead of the inset-grouped style
- `transparent(bool $value = true)` - Let the screen behind show through [iOS]
- `rowColor(string $color)` - Fill every row with one color
- `onVisibleRange(string $method)` - Visible-range handler, called with `(int $first, int $last)`
- `visibleRangeStep(int $rows)` - Rows the range moves between calls (default: `10`)
- `onScrollEnd(string $method)` - Called with `(int $first, int $last)` when a scroll comes to rest
- `autoScrollTo(int $index)` - Open the list with this row at the top

### `ListItem` methods

Text:

- `make(string $headline = '')`, `supporting(string $text)`, `overline(string $text)`

Leading slot:

- `leadingIcon(?string $name = null, IosSymbol|string|null $ios = null, AndroidSymbol|string|null $android = null)`
- `leadingAvatar(string $url)`
- `leadingMonogram(string $initials, ?string $color = null)`
- `leadingImage(string $url, ?string $fit = null)` - `cover` (default) or `contain`, e.g. `->leadingImage($url, 'contain')`
- `leadingCheckbox(bool $checked = false)`
- `leadingRadio(bool $selected = false)`

Trailing slot:

- `trailingIcon(?string $name = null, IosSymbol|string|null $ios = null, AndroidSymbol|string|null $android = null)`
- `trailingText(string $text)`
- `trailingTextStyle(string $style)` <x-docs.version-badge package="mobile-ui" since="0.9" /> - `headline` or `label`
- `trailingAlign(string $align)` <x-docs.version-badge package="mobile-ui" since="0.9" /> - `center` or `top`
- `trailingCheckbox(bool $checked = false)`
- `trailingSwitch(bool $checked = false)`
- `trailingIconButton(?string $name = null, IosSymbol|string|null $ios = null, AndroidSymbol|string|null $android = null)`
- `trailingA11yLabel(string $label)` - Accessibility label for the trailing icon button

Swipe actions & badges:

- `leadingActions(array $actions)`, `trailingActions(array $actions)` - Arrays of swipe-action definitions
  (`method`, `label`, `ios`/`android`, `tint`, `role`)
- `trailingBadges(array $badges)` - Stacked right-aligned status icons, in place of the trailing slot; each badge is
  `['icon' => ..., 'ios' => ..., 'android' => ..., 'color' => '#hex']`

Styling:

- `headlineColor`, `supportingColor`, `overlineColor`, `containerColor`,
  `leadingIconColor`, `leadingIconBackgroundColor`, `trailingIconColor`, `trailingTextColor` (all `(string $color)`)
- `tonalElevation(float $dp)`, `shadowElevation(float $dp)`

Callbacks:

- `onLeadingChange(string $method)`, `onTrailingChange(string $method)`,
  `onTrailingPress(string $method)`, `onSwipeDelete(string $method)`
- `disabled(bool $disabled = true)`
