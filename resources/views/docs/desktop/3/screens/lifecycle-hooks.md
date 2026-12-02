---
title: Lifecycle Hooks
order: 12
---

A screen has a few methods that SuperNative Desktop calls at set moments: when a window starts to show it, when the view changes one of its properties, and when it leaves its window. Define the ones you need.

| Hook | Runs |
|---|---|
| `mount()` | Once, when a window starts to show the screen |
| `updating{Property}()`, `updated{Property}()` | Before and after the view changes a property |
| `unmount()` | Once, when the screen leaves its window |

## mount()

`mount()` runs once, before the first render. Load the screen's data here, and read its [route parameters](routing#route-parameters) and the [data it was opened with](navigation#passing-data):

```php
use App\Models\Invoice;

public Invoice $invoice;

public string $from = '';

public function mount(Invoice $invoice): void
{
    $this->invoice = $invoice;
    $this->from = $this->data('from', 'invoices');
}
```

`mount()` is called through Laravel's container, so a parameter may also be a service to inject. A parameter named after a route parameter gets its value, with a model or an enum resolved from it.

An exception in `mount()` shows the error screen in the window.

## Going back

Each time a window shows a screen, it makes a new instance and calls `mount()`. That includes going [back](navigation#going-back) to a screen: it is mounted again with the same route parameters and data, and the rest of its state starts over. If a screen has to look as the user left it, keep what matters in the database or in [Settings](../data/settings), and read it back in `mount()`.

## Updating and updated

When the view changes a property, through [`native:model`](data-binding) or an assignment such as `@press="$tab = 'paid'"`, the screen calls the hooks named after the property. `updating` runs before the change, and `updated` runs after it. Each gets the new value:

```php
public string $search = '';

public function updatingSearch(string $value): void
{
    $this->previousSearch = $this->search;
}

public function updatedSearch(string $value): void
{
    $this->results = Contact::search($value)->take(20)->get()->all();
}
```

The name is `updated` and the property in studly case, so `$sortOrder` calls `updatedSortOrder()`. To hear every property, define `updating()` or `updated()`, which get the property's name and its new value.

For a binding into an array, such as `native:model="address.city"`, the property's hooks get the key as a second argument, and a hook with the full name runs too: `updatedAddress($value, 'city')` and `updatedAddressCity($value, 'city')`.

The hooks run for changes the view makes. A property your own code assigns calls no hook.

## unmount()

`unmount()` runs when the screen leaves its window: when the window navigates to another screen, goes back or replaces it, when the window closes, and when the app quits. Release what the screen holds here. Call the parent method, which unmounts the screen's nested components:

```php
public function unmount(): void
{
    $this->watcher?->stop();

    parent::unmount();
}
```

A screen does not hear its own window's `WindowClosed` event, as it is unmounted before the window closes. Clean up in `unmount()`.

During development, a reload after you save a file unmounts every open screen and mounts it again.

## Loading slowly

When `mount()` takes a while, mark the class `#[Lazy]`. The window then shows a placeholder at once, and the screen replaces it when `mount()` returns. The default placeholder is a spinner in the middle of the window. Return your own from `placeholder()`:

```php
use Illuminate\View\View;
use SuperNative\Core\Attributes\Lazy;
use SuperNative\Core\Edge\Element;

#[Lazy]
class Dashboard extends NativeComponent
{
    public array $stats = [];

    public function mount(): void
    {
        $this->stats = Stats::crunch();
    }

    protected function placeholder(): Element|View
    {
        return view('native.dashboard-skeleton');
    }
}
```

<aside>

`#[Lazy]` still runs `mount()` in your app's PHP, so the screen does not respond until it returns, and other windows wait too. To keep the app responsive, render the screen straight away and load the slow part in an [async task](../background-work/async-tasks):

```php
public ?array $stats = null;

public function mount(): void
{
    $this->async(static fn () => Stats::crunch())
        ->finished(fn (array $stats) => $this->stats = $stats);
}
```

The view shows a loading state while `$stats` is `null`, and the screen renders again when the result arrives.

</aside>

## Nested components

A [nested component](nested-components) has the same hooks. Its `mount()` runs when it first appears in its parent's view, after its props are set, and its `unmount()` runs when it disappears from that view or its screen leaves the window.
