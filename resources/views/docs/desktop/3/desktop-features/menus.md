---
title: Menus
order: 100
---

Menus fill the menu bar at the top of the screen, a window's menu, the Dock icon, a menu bar item and the elements of your components. You build a menu once, as a class, and hand it to each place that shows it.

```php
namespace App\Menus;

use App\Callbacks\CreateProject;
use SuperNative\Desktop\Menu\Enums\MenuRole;
use SuperNative\Desktop\Menu\MenuBuilder;

class AppMenu extends MenuBuilder
{
    public function __construct()
    {
        $this->role(MenuRole::AppMenu);

        $this->submenu('File', function (MenuBuilder $file) {
            $file->item('New project')
                ->hotkey('CmdOrCtrl+N')
                ->clicked(CreateProject::class);

            $file->separator();
            $file->role(MenuRole::Close);
        });

        $this->role(MenuRole::EditMenu);
        $this->role(MenuRole::WindowMenu);
    }
}
```

Set it as the app's menu in the `boot()` method of `app/Providers/NativeAppServiceProvider.php`, which [runs once as your app starts](../the-basics/app-lifecycle#the-provider):

```php
namespace App\Providers;

use App\Menus\AppMenu;
use SuperNative\Desktop\Facades\AppShell;
use SuperNative\Desktop\Facades\Window;

class NativeAppServiceProvider
{
    public function boot(): void
    {
        AppShell::menu(AppMenu::class); // [tl! focus]

        Window::open();
    }
}
```

`CreateProject` is a callback class, which runs when the user clicks the item. You may generate one with Artisan:

```shell
php artisan native:make-callback CreateProject --for=MenuItemClicked
```

## Building a menu

A menu is a `MenuBuilder`. Each call adds an item and returns it, so you chain the item's options onto it:

```php
use SuperNative\Desktop\Menu\MenuBuilder;

$menu = MenuBuilder::new();

$menu->item('Save')
    ->id('save')
    ->hotkey('CmdOrCtrl+S')
    ->clicked(SaveDocument::class);
$menu->checkbox('Autosave', checked: true)->id('autosave');
$menu->separator();
$menu->submenu('Export', function (MenuBuilder $export) {
    $export->item('PDF')->clicked(ExportPdf::class);
    $export->item('PNG')->clicked(ExportPng::class);
});
$menu->separator();
$menu->heading('Help');
$menu->link('Documentation', 'https://nativephp.com/docs')->openInBrowser();
```

A `checkbox()` flips its check mark. The `radio()` items next to each other, up to a separator, form a group, and a click turns one on and the others off. The click carries the new state as `$checked`. The [reference](#reference) lists every item and option.

### Shortcuts while a text field has focus

While a text field or a text area has focus, the keys it edits with reach it before a menu item with the same shortcut: Backspace and the arrow keys with Command or Option, and Forward Delete with Option, each with or without Shift. Every other shortcut runs its menu item. So you may give a Delete item `CmdOrCtrl+Backspace`. In a search field it deletes to the start of the line, and with a list focused it runs your item:

```php
$menu->item('Delete')->accelerator('CmdOrCtrl+Backspace');
```

### Links

A link opens a path of your app in the window that owns it, or in the key window. A web address needs `openInBrowser()`, which opens it in the default browser:

```php
$menu->link('Settings…', '/settings');
$menu->route('Atlas', 'projects.show', ['project' => 7]);
$menu->link('Documentation', 'https://nativephp.com/docs')->openInBrowser();
```

`route()` takes the name a component was given with `Route::native(...)->name()`, or the name of a Laravel route.

### Roles

A role is an item the platform builds and runs itself, such as Copy, or a whole standard menu, such as Edit. Its click never reaches your app, so it works while PHP is busy. A label replaces the platform's label:

```php
$menu->role(MenuRole::Copy);
$menu->role(MenuRole::Quit, 'Quit Atlas');
```

The whole menus are `AppMenu`, `FileMenu`, `EditMenu`, `ViewMenu`, `WindowMenu` and `Help`. The single items are `About`, `Hide`, `HideOthers`, `Unhide`, `Quit`, `Undo`, `Redo`, `Cut`, `Copy`, `Paste`, `PasteAndMatchStyle`, `SelectAll`, `Minimize`, `Zoom`, `Close`, `ToggleFullScreen` and `ToggleSidebar`. `ToggleSidebar` is the item of the View menu that shows and hides the [sidebar](../layout/split-views-and-sidebars#a-windows-sidebar) of the key window, with Control-Command-S.

### Menu classes and closures

Pass a menu class by its name and the container builds it, so its constructor may ask for services. If the menu needs other values, build it yourself: `new ProjectMenu($project)`. A menu class also nests in another menu: `$menu->submenu('Atlas', new ProjectMenu($atlas))`. Every place also takes a closure that returns a menu, and a window's closure is handed the window:

```php
use SuperNative\Desktop\Window\Window;

AppShell::menu(fn () => new PinnedMenu(Project::where('pinned', true)->get()));

Route::window('editor', function () {
    Route::native('/documents/{document}', Editor::class);
})->menu(fn (Window $window) => new DocumentMenu($window));
```

If you prefer to build in one expression, the `Menu` facade has a helper for each item and role: `Menu::make(Menu::app(), Menu::make(Menu::item('Sync'), Menu::quit())->label('File'), Menu::edit())`. `Menu::default()` returns the standard bar of app, File, Edit, View and Window menus.

## Where a menu goes

### The app's menu

`AppShell::menu()` sets the menu the bar shows while the key window has no menu, or no window is open. Call it once, in `boot()`. `AppShell::menu(null)` takes it away.

### A window's menu

Declare a window's menu on its group in `routes/desktop.php`, and the bar shows it while that window is key:

```php
Route::window('editor', function () {
    Route::native('/documents/{document}', Editor::class);
})->menu(EditorMenu::class);
```

While the app runs, you may set it on an open window, or by the window's key:

```php
Window::get('editor')->menu(EditorMenu::class);

Window::menu(EditorMenu::class, 'editor');
```

### The Dock menu

<x-docs.badge label="macOS" /> `Dock::menu()` sets the menu the Dock icon shows on a right click, above the items macOS adds itself:

```php
Dock::menu(DockMenu::class);
```

### A menu bar item

A menu bar item has a `menu()` for a left click and a `contextMenu()` for a right click. See [Menu Bar Apps](menu-bar-apps).

### An element

A `<native:pressable>` takes a `:menu` that opens on a left click and a `:context-menu` that opens on a right click. Each takes an array of items or one `MenuBuilder`:

@verbatim
```blade
@use('App\Menus\ProjectMenu')
@use('SuperNative\Desktop\Facades\Menu')

@foreach ($projects as $project)
    <native:pressable
        :menu="[
            Menu::item('Open')->clicked(fn () => $this->open($project->id)),
            Menu::item('Rename')->clicked(fn () => $this->rename($project->id)),
        ]"
        :context-menu="new ProjectMenu($project)"
    >
        <native:text>{{ $project->name }}</native:text>
    </native:pressable>
@endforeach
```
@endverbatim

The callback runs as a handler of the component that drew the element, so `$this` is that component. A `<native:button>` takes a `:menu` in the same way, see [Buttons](../edge-components/buttons). The rows of a list take a `:context-menu` too, and a `list-item` also a `:trailing-menu`, see [Row menus](../edge-components/lists#row-menus).

A menu left open across a render keeps working: its items run the callbacks they had when it opened.

## Changing a menu

To change a menu, build it again. `refreshMenu()` builds a class name or a closure again:

```php
AppShell::refreshMenu();
Dock::refreshMenu();
Window::refreshMenu('editor');
MenuBar::refreshMenu('tasks');
```

A `MenuBuilder` object is sent again as it was, so give a menu that changes as a class name or a closure. The app's menu is also built again when it takes over the bar, and a window's menu each time its window gets focus.

## Responding to clicks

`clicked()` gives an item the code a click runs. It takes every form a callback can have:

```php
use SuperNative\Desktop\Menu\Events\MenuItemClicked;

// A closure...
$menu->item('Sync')->clicked(fn (MenuItemClicked $click) => Projects::sync());

// A static method...
$menu->item('Sync')->clicked([Projects::class, 'sync']);

// A callback class...
$menu->item('Sync')->clicked(SyncProjects::class);

// An event class...
$menu->item('Sync')->clicked(ProjectsSynced::class);
```

A callback class has a `handle()` method that receives the `MenuItemClicked` event. An event class is built from the values its constructor names and dispatched. Generate either one:

```shell
php artisan native:make-callback SyncProjects --for=MenuItemClicked
php artisan native:make-event ProjectsSynced --for=MenuItemClicked
```

After the callback, `MenuItemClicked` fires for Laravel's listeners and for the component of the key window. The event carries the item's `id`, `label`, `checked` and `data`, so a component picks its item with `when`:

```php
use SuperNative\Core\Attributes\On;
use SuperNative\Desktop\Menu\Events\MenuItemClicked;

#[On(MenuItemClicked::class, when: ['id' => 'autosave'])]
public function autosave(bool $checked): void
{
    $this->autosaves = $checked;
}
```

`data()` gives an item small values its click carries, such as a model's id:

```php
foreach ($projects as $project) {
    $menu->item($project->name)
        ->id('open-project')
        ->data(['project' => $project->id]);
}

#[On(MenuItemClicked::class, when: ['id' => 'open-project'])]
public function openProject(array $data): void
{
    $this->navigate("/projects/{$data['project']}");
}
```

While a callback of the bar, the Dock or a menu bar item runs, the key window is the current window, so `Window::resize(640, 480)` acts on it. `event()` on an item replaces `MenuItemClicked` with your event class. [Responding to Events](../the-basics/responding-to-events) explains each form in full.

### From a job, a task or a child process

`AppShell::menu()`, `Dock::menu()`, `Window::menu()` and each `refreshMenu()` work from a job, an async task and a child process too. They run in the app's PHP, so a click runs the callbacks there. A closure crosses as a copy, so prefer a class name.

## Menus that outlive a component

A closure written in a component has that component as `$this`. Inline closures are the simple way for an element's menu, which fires only while its component is there and goes away with it.

A window keeps its menu when it opens again under the same key. So if a component sets its window's menu in an action, the closures stay pointed at that component, and a new component in that window never sees what they change. Set the menu in `mount()` instead, so each new component sets it again and the closures reach the newest one, or give the menu a class.

The app's menu, the Dock menu and a menu bar item's menus outlive the component that sets them. A closure there that uses `$this`, or `[$this, 'method']`, keeps running on that component after the user navigates away or closes its window. It changes state nobody sees, and a component the user comes back to is a new one that never hears of it. After a hot reload, it runs nothing until the component sets the menu again.

Give such a menu a [class of its own](#menu-classes-and-closures). Its closures have the menu as `$this`, never a component, and everything the menu does stays in one place. To update your components from a click, fire an event that implements [`BroadcastsGlobally`](../digging-deeper/broadcasting) and listen for it with `#[On]`. Every open component hears that event, while `MenuItemClicked` reaches only the component of the key window:

```php
namespace App\Menus;

use App\Events\ProjectPinned;
use SuperNative\Desktop\Menu\MenuBuilder;

class ProjectMenu extends MenuBuilder
{
    public function __construct(public int $projectId)
    {
        $this->item('Pin project')
            ->clicked(fn () => ProjectPinned::dispatch($this->projectId));
    }
}
```

Pass the menu plain values, such as an id, rather than the component itself:

```php
use App\Events\ProjectPinned;
use App\Menus\ProjectMenu;
use SuperNative\Core\Attributes\On;
use SuperNative\Desktop\Facades\Dock;

public function open(int $projectId): void
{
    Dock::menu(fn () => new ProjectMenu($projectId));
}

#[On(ProjectPinned::class)]
public function pinned(int $projectId): void
{
    $this->pinnedId = $projectId;
}
```

## Recipe: recent projects

This app menu lists the five projects opened last. The app sets it by class name, so it can be built again:

```php
class AppMenu extends MenuBuilder
{
    public function __construct()
    {
        $this->role(MenuRole::AppMenu);

        $this->submenu('File', function (MenuBuilder $file) {
            $file->heading('Recent projects');

            foreach (Project::latest('opened_at')->take(5)->get() as $project) {
                $file->link($project->name, "/projects/{$project->id}");
            }
        });

        $this->role(MenuRole::WindowMenu);
    }
}
```

When a project opens, a listener in your `AppServiceProvider` builds the menu again:

```php
namespace App\Providers;

use App\Events\ProjectOpened;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use SuperNative\Desktop\Facades\AppShell;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Event::listen(ProjectOpened::class, fn () => AppShell::refreshMenu()); // [tl! focus]
    }
}
```

## Testing

`Window::fake()` records the menus set on windows, and sends nothing:

```php
use SuperNative\Desktop\Facades\Window;

Window::fake();

$component->openEditor();

Window::assertMenuDeclared('editor');
Window::assertMenuRefreshed('editor');
```

To test a menu's items, build the class and read them:

```php
$file = collect((new AppMenu)->toArray())->firstWhere('label', 'File');

expect(array_column($file['items'], 'label'))->toContain('Atlas');
```

No fake clicks an item. Test a callback class directly, and call a component's `#[On]` method yourself. See [Fakes](../testing/fakes).

## Reference

| Item | Adds |
|---|---|
| `item($label)` | A plain item to click |
| `checkbox($label, $checked = false)` | An item with a check mark |
| `radio($label, $checked = false)` | One choice of a group |
| `link($label, $url)` | A path of the app, or a web address with `openInBrowser()` |
| `route($label, $route, $parameters = [])` | A link to a named component or route |
| `separator()` | A line between groups |
| `heading($label)` | A title nobody can click |
| `submenu($label, $items)` | A menu inside this one, from a closure or a `MenuBuilder` |
| `role($role, $label = null)` | An item or menu the platform builds |

| Option | What it does |
|---|---|
| `id($id)` | An id the click carries |
| `label($label)`, `sublabel($sublabel)`, `tooltip($tooltip)` | The text |
| `icon($icon)` | An SF Symbol name, a full path, or an image in `public/` |
| `hotkey($hotkey)`, `accelerator($accelerator)` | The shortcut, such as `CmdOrCtrl+Shift+S` |
| `enabled($enabled = true)`, `disabled($disabled = true)` | Turns the item on or off |
| `visible($visible = true)` | Shows or hides the item |
| `checked($checked = true)` | The check mark |
| `clicked($callback)` | What a click runs |
| `event($class)` | The class a click fires in place of `MenuItemClicked` |
| `data($data)` | Small values the click carries |
| `openInBrowser()` | On a link: opens it in the default browser |
