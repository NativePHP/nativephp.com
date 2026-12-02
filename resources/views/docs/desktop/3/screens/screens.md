---
title: Screens
order: 1
---

A screen is what a window shows. It is a PHP class with a Blade view: the class holds the screen's state in public properties, and its public methods run when the user clicks, types or chooses. SuperNative Desktop draws the view with native controls and draws it again whenever the state changes. If you have written a Livewire component, a screen will feel familiar.

## Your first screen

A screen extends `SuperNative\Core\Edge\NativeComponent`, and by convention its class lives in `app/NativeComponents`. You may make the class and its view with Artisan:

```shell
php artisan native:make Counter
```

`--force` overwrites files that exist, and a name such as `Settings/Profile` makes a subfolder. The class holds the screen's state and its actions:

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

Finally, give the screen a path in `routes/desktop.php`:

```php
use App\NativeComponents\Counter;
use Illuminate\Support\Facades\Route;

Route::native('/', Counter::class);
```

The main window shows `/` when it opens, so this screen is the first thing your app shows. Each click calls `increment()`, and the window shows the new count.

## How a screen works

When a window shows a screen's path, SuperNative Desktop makes an instance of the class, calls its `mount()` method if it has one, and renders the view. From then on, every interaction follows the same steps:

1. The user clicks a button, types in a field or picks an option.
2. The method the view names runs, or the bound property is set.
3. The view renders again, and the window updates what changed.

The instance stays in memory for as long as its window shows it. Its properties keep their values between clicks without being stored anywhere, so a property may hold any PHP value: a string, an array, an Eloquent model or a collection.

Each window shows one screen at a time, and each window has its own instance. The screens of every window run in your app's PHP, one interaction at a time. A method that takes a long time holds up every window until it returns, so move slow work to an [async task](../background-work/async-tasks).

## Where things go

| What | Where |
|---|---|
| Screen classes, and the components you nest in them | `app/NativeComponents` |
| Their views | `resources/views/native` |
| Screens and windows of the desktop app | `routes/desktop.php` |
| Screens your app shares with a phone | `routes/native.php` or `routes/web.php` |

[Routing](routing) has the details of each route file.

## Next steps

- [Templates](templates): the view of a screen, its tags and Blade.
- [Styling](styling): Tailwind classes, colors and dark mode.
- [Actions](actions) and [State](state): the methods and properties of a screen.
- [Data Binding](data-binding): inputs that write to a property as the user types.
- [Nested Components](nested-components): reusable parts with state of their own.
- [Routing](routing) and [Navigation](navigation): paths, parameters and moving between screens.
- [Events](events): reacting to what happens elsewhere in your app.
- [Validation](validation) and [Lifecycle Hooks](lifecycle-hooks).

To show a screen in a window of its own, see [Opening Windows](../windows/opening-windows). For every element you can put in a view, see [Edge Components](../edge-components/layout).
