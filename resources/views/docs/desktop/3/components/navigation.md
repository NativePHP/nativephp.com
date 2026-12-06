---
title: Navigation
order: 9
---

A window moves from component to component the way Finder or Mail does: forward to a new component, and back to the one before. Each window keeps its own history, so going back in one window leaves the others where they are. From a component, call `navigate()`:

```php
public function open(int $id): void
{
    $this->navigate("/invoices/{$id}");
}
```

To build the path of a [named component](routing#named-components), use `$this->route('invoices.show', $invoice)`.

## Passing data

The second argument of `navigate()` is data for the next component, which reads it with `$this->data()`. Like `param()`, it takes a default:

```php
$this->navigate('/invoices/42', ['from' => 'dashboard']);
```

```php
public function mount(): void
{
    $this->backLabel = $this->data('from', 'invoices') === 'dashboard'
        ? 'Dashboard'
        : 'Invoices';
}
```

The data is kept in the window's history with the path, so a component you go back to gets the same data again.

## Going back

`back()` returns to the previous component of the window. On the first component of a window it does nothing.

```php
public function cancel(): void
{
    $this->back();
}
```

The component you return to is mounted again, with its path and its data. Its other state starts over, see [Lifecycle Hooks](lifecycle-hooks#going-back).

## Replacing the component

`replace()` shows another component in place of the current one, so going back skips the component you left. Use it after signing in, or to swap between components of equal rank:

```php
$this->replace('/login');
```

## Navigating from the view

`@navigate` navigates without a method, from a `pressable` or from a layout element such as a row. A path in single quotes is the short form:

@verbatim
```blade
<native:pressable @navigate='/invoices'>
    <native:text>All invoices</native:text>
</native:pressable>
```
@endverbatim

In double quotes the value is PHP, so build a path from your data there, and add an array to pass data:

@verbatim
```blade
<native:pressable @navigate="'/invoices/' . $invoice->id">
    <native:text>{{ $invoice->number }}</native:text>
</native:pressable>

<native:pressable @navigate="'/invoices/42', ['from' => 'dashboard']">
    <native:text>Open</native:text>
</native:pressable>
```
@endverbatim

As the value is PHP, `@navigate="/invoices"` does not compile. Use `@navigate='/invoices'` or `@navigate="'/invoices'"`.

Modifiers choose the other actions:

@verbatim
```blade
<native:pressable @navigate.back>
    <native:text>Back</native:text>
</native:pressable>

<native:pressable @navigate.replace='/login'>
    <native:text>Sign out</native:text>
</native:pressable>
```
@endverbatim

## Transitions

When a window changes component, the new component fades in. To use another transition everywhere, set `transition` in `config/native/desktop.php`. To use one for a single navigation, chain `transition()` or add a modifier to `@navigate`:

```php
use SuperNative\Core\Edge\Transition;

$this->navigate('/invoices/42')->transition(Transition::SlideFromRight);
```

@verbatim
```blade
<native:pressable @navigate.slideFromRight='/invoices/42'>
    <native:text>Open</native:text>
</native:pressable>
```
@endverbatim

| Modifier | `Transition` case | Config value |
|---|---|---|
| `fade` | `Fade` | `fade` |
| `slideFromRight` | `SlideFromRight` | `slide_from_right` |
| `slideFromLeft` | `SlideFromLeft` | `slide_from_left` |
| `slideFromBottom` | `SlideFromBottom` | `slide_from_bottom` |
| `fadeFromBottom` | `FadeFromBottom` | `fade_from_bottom` |
| `scaleFromCenter` | `ScaleFromCenter` | `scale_from_center` |
| `parallaxPush` | `ParallaxPush` | `parallax_push`, drawn as a slide from the right |
| `none` | `None` | `none` |

Going back plays the transition in reverse: the component on top leaves the way it came in. Modifiers combine, as in `@navigate.replace.none='/login'`.

A render of the same component, such as after a click or a poll, never animates. When the user has turned on Reduce Motion in macOS, every transition becomes a cross-fade.

## Navigating to another window

A path that belongs to another window's [`Route::window()` group](../windows/declaring-windows) opens in that window. A link to `/settings` from the main window opens the settings window, or brings it forward and shows that component, and the main window stays as it is.

To show such a path in the current window anyway, pin the navigation with `here`:

```php
$this->navigate('/settings/privacy')->here();
```

@verbatim
```blade
<native:pressable @navigate.here='/settings/privacy'>
    <native:text>Privacy</native:text>
</native:pressable>
```
@endverbatim

## Navigating from outside a component

A listener, a menu item or a notification has no component to call `navigate()` on. Use `Window::navigate()`, which shows the path in the window that owns it:

```php
use SuperNative\Desktop\Facades\Window;

Window::navigate('/invoices/42');

// Show it without bringing the window forward.
Window::navigate('/invoices/42', focus: false);
```

`Window::route()` does the same with the name of a [named component](routing#named-components), and takes its parameters as `$this->route()` does:

```php
Window::route('invoices.show', $invoice);
```

A path no window owns goes to the window whose component is handling the current event, or to the main window. [Opening Windows](../windows/opening-windows#navigating-from-anywhere) has more.

## Web addresses

`navigate()` takes the path of a component. To open a web page in the user's browser, call `Browser::open()`:

```php
use SuperNative\Desktop\Facades\Browser;

Browser::open('https://nativephp.com/docs');
```

See [Files and Links](../desktop-features/files-and-links).
