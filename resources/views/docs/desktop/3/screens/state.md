---
title: State
order: 5
---

A screen's state is its public properties. The view reads them as variables, actions change them, and the screen renders again after every change. The instance lives as long as its window shows it, so a property may hold any PHP value, including models and collections.

```php
namespace App\NativeComponents;

use App\Models\Invoice;
use Illuminate\Support\Collection;
use SuperNative\Core\Edge\NativeComponent;

class Invoices extends NativeComponent
{
    public string $filter = 'open';

    public Collection $invoices;

    public function mount(): void
    {
        $this->invoices = Invoice::where('status', $this->filter)->get();
    }
}
```

Give a property a default, or set it in [`mount()`](lifecycle-hooks#mount). A typed public property whose name matches a route parameter is filled from the path, see [Routing](routing#route-parameters).

Only public properties reach the view, and only public properties can be bound to an input or set from the view. Keep anything else `protected`.

## Locked properties

A view may set a public property: an input bound with [`native:model`](data-binding) writes to it, and so does `@press="$invoiceId = 5"`. For a property that must only change in your own code, such as an id, add `#[Locked]`:

```php
use SuperNative\Core\Attributes\Locked;

#[Locked]
public int $invoiceId;
```

A change from the view then throws a `LockedPropertyException`. Your methods may still assign the property.

## Computed properties

A computed property is a method whose result you read as a property. Mark it `#[Computed]` and read it as `$this->total`, without parentheses, in PHP and in the view:

```php
use SuperNative\Core\Attributes\Computed;

#[Computed]
public function total(): float
{
    return $this->invoices->sum('total');
}
```

@verbatim
```blade
<native:text>Total: {{ $this->total }}</native:text>
```
@endverbatim

The method runs at most once per render, however often the view reads it. Before each render the value is worked out again, so the view always shows the current state.

Inside an action, a computed property still holds the value of the last render. If the action changes the state it depends on and then reads it, `unset()` it first:

```php
public function addLine(array $line): void
{
    $this->lines[] = $line;

    unset($this->total);

    $this->warnIfOver($this->total);
}
```

### Keeping a value between renders

For a value that is expensive to work out and rarely changes, pass `persist: true`. The value is then kept across renders until the view changes a property, through `native:model` or an assignment, or until you `unset()` it:

```php
#[Computed(persist: true)]
public function yearlyReport(): array
{
    return Report::forYear(now()->year)->toArray();
}
```

## Polling

`#[Poll]` runs a method on an interval and renders the screen after it. Give the interval in milliseconds. The default is 2000:

```php
use SuperNative\Core\Attributes\Poll;

#[Poll(10000)]
public function refresh(): void
{
    $this->invoices = Invoice::where('status', $this->filter)->get();
}
```

On the class, `#[Poll]` renders the screen on the interval without running a method. That suits a view that shows the time:

```php
#[Poll(1000)]
class Clock extends NativeComponent
{
    // ...
}
```

The attribute repeats, so a class may poll several methods, each on its own interval.

A view may ask for a render on an interval with `native:poll` on any element. It takes `500ms` or `2s` as a value, or a modifier such as `native:poll.5s`. With no value it renders every two seconds:

@verbatim
```blade
<native:text native:poll="1s">{{ now()->format('H:i:s') }}</native:text>
```
@endverbatim

Each window polls on its own intervals, and a window renders only when one of its own timers is due. A screen stops polling while it shows the error screen. On a [nested component](nested-components), use `native:poll` in its view, as only a screen runs `#[Poll]`.

A poll that only starts work in the background changes nothing the view shows. Mark it [`#[Renderless]`](actions#skipping-the-render) to save the render.

## When state is lost

State lives in the instance, so it ends with it. Going back to a screen mounts it again with its route parameters and the data it was opened with, and the rest of its state starts over. Keep anything that must outlive the screen in the [database](../data/databases) or in [Settings](../data/settings).
