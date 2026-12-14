---
title: Nested Components
order: 7
---

A component may mount other components inside its view. A nested component is a component like any other, with a view, properties and actions. It takes props from the tag that mounts it, keeps its state between renders, and tells its parent what happened with events. Use one for a part that repeats and has behavior, such as a row, a card or a chip.

```php
namespace App\NativeComponents;

use SuperNative\Core\Edge\NativeComponent;

class TaskRow extends NativeComponent
{
    // A prop, set from the tag that mounts this component.
    public string $title = '';

    // Its own state, kept between renders.
    public bool $done = false;

    public function toggle(): void
    {
        $this->done = ! $this->done;

        $this->emit('task-toggled', $this->title, $this->done);
    }
}
```

@verbatim
```blade
{{-- resources/views/native/task-row.blade.php --}}
<native:row class="gap-3 items-center">
    <native:text class="flex-1">{{ $title }}</native:text>

    <native:button variant="ghost" @press="toggle">
        {{ $done ? 'Undo' : 'Done' }}
    </native:button>
</native:row>
```
@endverbatim

Mount it from the view of any other component:

@verbatim
```blade
@foreach ($tasks as $task)
    <native:task-row
        :title="$task->title"
        key="task-{{ $task->id }}"
        @task-toggled="taskToggled"
    />
@endforeach
```
@endverbatim

## Registering components

Every class in `app/NativeComponents` can be mounted as a tag named after the class in kebab case: `TaskRow` is `<native:task-row>`. Write the tag with its `native:` prefix. A class that lives elsewhere, such as in a package, is registered in a service provider's `boot()` method:

```php
namespace App\Providers;

use App\Support\Cards\ContactCard;
use Illuminate\Support\ServiceProvider;
use SuperNative\Core\Edge\ComponentRegistry;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        ComponentRegistry::components([ // [tl! focus:start]
            'contact-card' => ContactCard::class,
        ]); // [tl! focus:end]
    }
}
```

An element always wins over a component of the same name, so a component named `Column` is never mounted.

## Props

The attributes of the tag set the component's public properties of the same name:

- A kebab-case attribute sets the camel-case property, so `:task-id="$task->id"` sets `$taskId`.
- A colon passes a PHP expression. A plain attribute passes a string, cast to the property's type, so `level="3"` sets `public int $level` to `3`.
- An attribute with no matching public property is ignored.

Props are set again on every render of the parent, so the component always shows the parent's current data. Its other public properties hold its state.

## Keys and state

A component keeps its state for as long as its parent mounts it in the same place. A `key` attribute names that place:

- With a `key`, the component's state follows the key. The row for task 7 keeps its state when the list is sorted or a row above it is removed.
- Without a `key`, a component is known by its tag and its position. When a list is sorted, its state stays with the position and moves to another task.

Key a list by a stable id, such as `$task->id`. The loop index is the position, so a key made of `$loop->index` behaves as no key at all.

## Talking to the parent

A component calls `$this->emit()` to tell its parents something happened. The event goes up, to every ancestor:

- An `@` attribute of the same name on the mounting tag calls a method of the direct parent. The arguments written in the attribute come first, then the ones the component emitted.
- A string `#[On]` method on any ancestor hears it, however deep the component is.

@verbatim
```blade
<native:task-row :title="$task->title" @task-toggled="taskToggled('inbox')" />
```
@endverbatim

```php
use SuperNative\Core\Attributes\On;

// Called by the tag: 'inbox', then the emitted title and done.
public function taskToggled(string $list, string $title, bool $done): void
{
    // ...
}

// Heard on any ancestor.
#[On('task-toggled')]
public function anyTaskToggled(string $title, bool $done): void
{
    // ...
}
```

`$this->dispatch()` sends an event that the component itself hears too, and that you may send to one class of component. [Events](events#component-events) covers both.

## Inside a component

A component's view calls that component. `@press="toggle"` runs the component's `toggle()`, and `native:model="note"` binds the component's `$note` and runs its `updatedNote()` hook.

A nested component may call `$this->navigate()`, `back()` and `replace()`. They act on the window it is in, so it needs no knowledge of where that is.

Events from elsewhere in your app, such as a window event or one of your events that implements `BroadcastsGlobally`, reach the window's component and not the ones nested in it. Listen there and pass what a nested component needs down as a prop.

## Lifecycle

A component's `mount()` runs when its key first appears in the parent's view, after its props are set. Its `unmount()` runs when the key is gone from the parent's view, and when the window's component leaves the window.

A nested component renders as part of the window's component, so it has no timers: `#[Poll]` on a nested component does nothing. Use [`native:poll`](state#polling) in its view instead.

## Skipping unchanged components

A parent renders every component in its view each time it renders. In a long list, mark the component `#[Memo]` to skip the ones whose props and state have not changed:

```php
use SuperNative\Core\Attributes\Memo;

#[Memo]
class TaskRow extends NativeComponent
{
    // ...
}
```

A memoized component renders again when one of its public properties changes, one of its `@` bindings changes, or a component nested in it changes. Only use it when the view reads nothing else: a component whose view shows the time, reads config or queries the database would keep showing what it showed last.

## Slots

What you write between a component's tags is its slot. The component's view places it where it echoes `@{{ $slot }}`:

@verbatim
```blade
<native:task-row :title="$task->title">
    <native:button @press="archive({{ $task->id }})">Archive</native:button>
</native:task-row>
```

```blade
{{-- resources/views/native/task-row.blade.php --}}
<native:row class="gap-3 items-center">
    <native:text class="flex-1">{{ $title }}</native:text>
    {{ $slot }}
</native:row>
```
@endverbatim

The slot belongs to the view that wrote it, so the button above calls the parent's `archive()`, not a method of the row. A `#[Memo]` component with a slot renders each time its parent does. In a `<native:text>`, a component's slot can only hold text, so an element there throws a `ComponentSlotNotSupportedException`.

## Components and partials

Use a nested component for a part with state or actions. For shared markup with neither, a Blade `@@include` is enough and costs less, see [Templates](templates#partials).
