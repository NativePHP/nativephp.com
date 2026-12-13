---
title: Components
order: 1
---

A component is what a window shows. It is a PHP class with a Blade view: the class holds the component's state in public properties, and its public methods run when the user clicks, types or chooses. SuperNative Desktop draws the view with native controls and draws it again whenever the state changes. If you have written a Livewire component, this will feel familiar.

## Your first component

A component extends `SuperNative\Core\Edge\NativeComponent`, and by convention its class lives in `app/NativeComponents`. You may make the class and its view with Artisan:

```shell
php artisan native:make Counter
```

`--force` overwrites files that exist, and a name such as `Settings/Profile` makes a subfolder. The class holds the component's state and its actions:

```php
namespace App\NativeComponents;

use SuperNative\Core\Edge\NativeComponent;

class Counter extends NativeComponent
{
    public int $count = 0;

    public function increment(): void
    {
        $this->count++;
    }
}
```

Its view lives in `resources/views/native`, named after the class in kebab case, so `Counter` renders `resources/views/native/counter.blade.php`:

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:text class="text-xl font-semibold">{{ $count }}</native:text>

    <native:button @press="increment">Add one</native:button>
</native:column>
```
@endverbatim

Finally, give the component a path in `routes/desktop.php`:

```php
use App\NativeComponents\Counter;
use Illuminate\Support\Facades\Route;

Route::native('/', Counter::class);
```

The main window shows `/` when it opens, so this component is the first thing your app shows. Each click calls `increment()`, and the window shows the new count.

## How a component works

When a window shows a component's path, SuperNative Desktop makes an instance of the class, calls its `mount()` method if it has one, and renders the view. From then on, every interaction follows the same steps:

1. The user clicks a button, types in a field or picks an option.
2. The method the view names runs, or the bound property is set.
3. The view renders again, and the window updates what changed.

The instance stays in memory for as long as its window shows it, so its properties keep their values between clicks. See [State](state).

Each window shows one component at a time, with its own instance. The components of every window run in your app's PHP, one interaction at a time, so a slow method holds up every window. Move slow work to an [async task](../background-work/async-tasks).

## Where things go

| What | Where |
|---|---|
| Component classes, including the ones you nest | `app/NativeComponents` |
| Their views | `resources/views/native` |
| Components and windows of the desktop app | `routes/desktop.php` |

[Routing](routing) has the details of each route file.

## Next steps

- [Templates](templates): the view of a component, its tags and Blade.
- [Styling](styling): Tailwind classes, colors and dark mode.
- [Actions](actions) and [State](state): the methods and properties of a component.
- [Data Binding](data-binding): inputs that write to a property as the user types.
- [Nested Components](nested-components): reusable parts with state of their own.
- [Routing](routing) and [Navigation](navigation): paths, parameters and moving between components.
- [Events](events): reacting to what happens elsewhere in your app.
- [Validation](validation) and [Lifecycle Hooks](lifecycle-hooks).

To show a component in a window of its own, see [Opening Windows](../windows/opening-windows). For every element you can put in a view, see [Layout](../layout/stacks) and [Elements](../edge-components/text-and-images).
