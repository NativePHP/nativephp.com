---
title: Split Views and Sidebars
order: 25
---

A `<native:split-view>` places its `<native:pane>` elements side by side, and the user drags the divider between two panes to resize them. Its first pane may be your window's sidebar:

@verbatim
```blade
<native:split-view>
    <native:pane sidebar width="220" min-width="180" max-width="320">
        <native:sidebar-item url="/notes" icon="doc.text">All notes</native:sidebar-item>
        <native:sidebar-item url="/notes/starred" icon="star">Starred</native:sidebar-item>
        <native:sidebar-item url="/notes/deleted" icon="trash">Recently deleted</native:sidebar-item>
    </native:pane>

    <native:pane class="p-6">
        <native:text class="text-xl font-semibold">All notes</native:text>
    </native:pane>
</native:split-view>
```
@endverbatim

## Panes

A pane lays out its children as a column does, and takes the same classes, such as `p-*`, `gap-*` and `bg-*`. `width` is the width a pane starts at, in points, and `min-width` and `max-width` hold it between two sizes while the user drags:

@verbatim
```blade
<native:split-view>
    <native:pane width="280" min-width="220" max-width="400">
        ...
    </native:pane>

    <native:pane min-width="360" class="p-6">
        ...
    </native:pane>
</native:split-view>
```
@endverbatim

A pane without a `width` takes the room the other panes leave, and shares it with any other pane without one. As the window is resized, those panes grow and shrink, and the panes with a `width` keep theirs.

The user may resize any pane. `:resizable="false"` keeps a pane at its size, so the divider at its edge stays where it is.

A split view fills the room it is given: the whole window when it is the outermost element of your view, and the whole pane when it is the only element in one. Beside other elements in a column, give it `flex-1`.

## Stacking and nesting

`flex-col` stacks the panes from top to bottom, and a stacked pane takes `height`, `min-height` and `max-height`. A pane may hold another split view, so a window may show a sidebar beside an editor with a console under it:

@verbatim
```blade
<native:split-view>
    <native:pane sidebar width="220">
        ...
    </native:pane>

    <native:pane>
        <native:split-view class="flex-col">
            <native:pane min-height="200">
                ...
            </native:pane>

            <native:pane height="160" min-height="80" collapsible>
                ...
            </native:pane>
        </native:split-view>
    </native:pane>
</native:split-view>
```
@endverbatim

## Collapsing a pane

With `collapsible`, the user may collapse a pane by dragging its divider past the pane's smallest size, and show it again by dragging the divider back out. Your component may collapse and show it too, see [Responding to a resize or a collapse](#responding-to-a-resize-or-a-collapse).

## A window's sidebar

When a split view is the outermost element of the view a window shows, you may mark its first pane `sidebar`. The window draws that pane as the sidebar of a Mac app, with the translucent sidebar material. A sidebar can always be collapsed, so it needs no `collapsible`. The user shows and hides it with Show Sidebar in the View menu, with Control-Command-S, or with the sidebar button in the title bar. It collapses by itself when the window gets too narrow for its panes, and comes back as the window widens.

Under a hidden title bar, the sidebar's material runs up to the top edge of the window, and its content starts below the window's buttons.

This works in any window, whichever component it shows. A pane marked `sidebar` anywhere else, such as in a nested split view or on a pane that is not the first, fails to render with an error that says where it belongs.

A sidebar pane holds any elements: a search field above the rows, the rows in a [scroll view](layout#scroll-view) so that they scroll on their own, and buttons in a footer. [A sidebar with search and a footer](#recipe-a-sidebar-with-search-and-a-footer) builds one.

When the rows lead to several components, each of them draws the split view. Keep the sidebar pane in a [partial](../components/templates#partials) and include it in each of their views:

@verbatim
```blade
<native:split-view>
    @include('native.partials.sidebar')

    <native:pane class="p-6">
        ...
    </native:pane>
</native:split-view>
```
@endverbatim

## Sidebar items

A `<native:sidebar-item>` is a row of a Mac sidebar. The text between its tags is the label, `icon` and `badge` fill the rest of the row, and a click navigates the window to its `url`, as a [link](../components/navigation#navigating-from-the-view) does:

@verbatim
```blade
<native:sidebar-item url="/inbox" icon="tray" :badge="$unread">Inbox</native:sidebar-item>
```
@endverbatim

A `badge` of 0 is hidden, so a row with nothing unread shows no count.

An item is active when the window shows its `url` or a path below it, so an item for `/invoices` is also active on `/invoices/12`. An item for `/` is active on `/` alone. `:active` overrides that, such as for an Inbox row that stays active while the window shows one of its messages:

@verbatim
```blade
{{-- In the view of one message, at /messages/{message}: --}}
<native:sidebar-item url="/" icon="tray" :active="$message->mailbox === 'inbox'">Inbox</native:sidebar-item>
```
@endverbatim

An item keeps the look and behavior of a Mac sidebar row, whatever it holds: its height and insets, the highlight in the system's accent color that turns gray while the window is in the background, hover, keyboard focus and VoiceOver. Elements you put inside it take the place of the label, the icon and the badge, in a row:

@verbatim
```blade
<native:sidebar-item url="/people/{{ $person->id }}">
    <native:image :src="$person->avatar" class="w-5 h-5 rounded-full" />
    <native:text>{{ $person->name }}</native:text>
    <native:spacer />
    <native:circle class="w-2 h-2 {{ $person->online ? 'bg-green-500' : 'bg-zinc-400' }}" />
</native:sidebar-item>
```
@endverbatim

Elements in the default colors follow the row's highlight, so the name turns white on the active row. Colors you set stay as they are, as the status dot does.

Every element that draws its own row or box works this way: its attributes are shortcuts for its usual contents, and the elements you put inside it replace them.

## Sidebar groups

A `<native:sidebar-group>` gathers items under a `heading`, with an `icon` if you like. A group starts open, and the user clicks the heading to fold it closed and open again. `:expanded="false"` starts it closed. Groups may nest:

@verbatim
```blade
<native:sidebar-group heading="Favorites">
    <native:sidebar-item url="/inbox" icon="tray">Inbox</native:sidebar-item>
    <native:sidebar-item url="/flagged" icon="flag">Flagged</native:sidebar-item>
</native:sidebar-group>

<native:sidebar-group heading="Projects" icon="folder">
    <native:sidebar-group heading="Atlas" icon="folder" :expanded="false">
        <native:sidebar-item url="/projects/atlas/tasks" icon="checklist">Tasks</native:sidebar-item>
        <native:sidebar-item url="/projects/atlas/files" icon="doc">Files</native:sidebar-item>
    </native:sidebar-group>
</native:sidebar-group>
```
@endverbatim

## An inspector

In a split view that is the outermost element of a window's view, you may mark the last pane `inspector`. The window draws it as the inspector of a Mac app, on its trailing edge:

@verbatim
```blade
<native:split-view>
    <native:pane class="p-6">
        ...
    </native:pane>

    <native:pane inspector width="260" min-width="220" collapsible>
        ...
    </native:pane>
</native:split-view>
```
@endverbatim

A split view may have a sidebar and an inspector at once. A pane marked `inspector` anywhere else fails to render, as a misplaced sidebar does.

## Dividers

Without a class, each divider is the thin divider of macOS. The `divide-*` classes on a split view restyle all of its dividers, as Tailwind's `divide-x` and `divide-y` do: `divide-x-2` sets the thickness, a color such as `divide-zinc-200` sets the color, and `divide-x-0` hides the line. A stacked split view takes the same classes with `divide-y`:

@verbatim
```blade
<native:split-view class="divide-x-2 divide-zinc-200 dark:divide-zinc-700">
    ...
</native:split-view>
```
@endverbatim

What a class leaves out keeps the system's look. A thickness with no color has the system's separator color, and a color with no thickness has the system's thickness. [Layout Classes](layout-classes#lines-between-children) lists every `divide-*` class.

A `border-*` class on a pane draws a border inside that pane, as on any element. To change the line between two panes, use `divide-*`.

## Split handles

A `<native:split-handle>` between two panes gives their divider a look of your own. It lies over the divider, centered on its line, and its classes and the elements inside it are what the user sees. The user may grab the divider anywhere on the handle, so a handle wider than the line also widens the area to grab:

@verbatim
```blade
<native:split-view>
    <native:pane width="320">
        ...
    </native:pane>

    <native:split-handle class="w-1.5 h-10 rounded-full bg-zinc-300 dark:bg-zinc-600" />

    <native:pane>
        ...
    </native:pane>
</native:split-view>
```
@endverbatim

The line stays under the handle. `divide-x-0`, or `divide-y-0` in a stacked split view, hides it, so the handle alone shows where to drag.

A handle may also sit inside a pane, such as in the header of a console. There it drags the divider at that pane's edge.

## Remembering the dividers

A window declared with `rememberState()` remembers where the user left the dividers of its split views, and which panes they collapsed, also after a relaunch. A split view needs an `id`, unique in its window, to be remembered:

```php
Route::window('main', function () {
    Route::native('/', Mailbox::class);
})->rememberState();
```

@verbatim
```blade
<native:split-view id="mail">
    ...
</native:split-view>
```
@endverbatim

In such a window, a split view without an `id` starts from the sizes of its panes each time. With `APP_DEBUG` on, your log names it, so you can give it one.

Whether a pane is collapsed is remembered only while its `collapsed` is unbound. A pane with `:collapsed` or `native:model` collapses as your property says.

## Responding to a resize or a collapse

`@resize` on a pane calls your method when the user stops dragging a divider beside it, with the pane's new width, or its height in a stacked split view:

@verbatim
```blade
<native:pane width="300" min-width="220" @resize="listResized">
    ...
</native:pane>
```
@endverbatim

```php
public bool $compact = false;

public function listResized(float $width): void
{
    $this->compact = $width < 280;
}
```

On a pane that can be collapsed, `:collapsed` collapses the pane or shows it. `@change` calls your method with `true` when the user collapses the pane, and with `false` when they show it. Keep the two in step, as with an [accordion](disclosure-and-paging#accordions):

@verbatim
```blade
<native:pane height="160" collapsible :collapsed="$consoleHidden" @change="consoleToggled">
    ...
</native:pane>
```
@endverbatim

```php
public bool $consoleHidden = false;

public function consoleToggled(bool $collapsed): void
{
    $this->consoleHidden = $collapsed;
}
```

`native:model` does both in one attribute, so you write no method. The property is `true` while the pane is collapsed:

@verbatim
```blade
<native:pane height="160" collapsible native:model="consoleHidden">
    ...
</native:pane>
```
@endverbatim

[Data Binding](../components/data-binding) covers `native:model`, and [Actions](../components/actions) shows how to pass a method values of your own.

## Recipe: a mail window with three columns

Mailboxes in the sidebar, the messages of one mailbox beside them, and the message the user picks on the right. The window remembers how wide the user made each column:

```php
use App\NativeComponents\Mailbox;
use Illuminate\Support\Facades\Route;

Route::window('main', function () {
    Route::native('/', Mailbox::class);
    Route::native('/mailboxes/{mailbox}', Mailbox::class);
})->width(1100)->height(700)->rememberState();
```

```php
use App\Models\Message;
use Illuminate\Database\Eloquent\Collection;
use SuperNative\Core\Attributes\Computed;
use SuperNative\Core\Edge\NativeComponent;

class Mailbox extends NativeComponent
{
    public string $mailbox = 'inbox';

    public ?int $selected = null;

    public function open(int $id): void
    {
        $this->selected = $id;
    }

    #[Computed]
    public function messages(): Collection
    {
        return Message::where('mailbox', $this->mailbox)->latest()->get();
    }

    #[Computed]
    public function message(): ?Message
    {
        return $this->messages->find($this->selected);
    }

    #[Computed]
    public function unread(): int
    {
        return Message::where('mailbox', 'inbox')->where('read', false)->count();
    }
}
```

@verbatim
```blade
<native:split-view id="mail">
    <native:pane sidebar width="200" min-width="160" max-width="280">
        <native:sidebar-group heading="Mailboxes">
            <native:sidebar-item url="/" icon="tray" :badge="$this->unread">Inbox</native:sidebar-item>
            <native:sidebar-item url="/mailboxes/drafts" icon="doc">Drafts</native:sidebar-item>
            <native:sidebar-item url="/mailboxes/sent" icon="paperplane">Sent</native:sidebar-item>
            <native:sidebar-item url="/mailboxes/archive" icon="archivebox">Archive</native:sidebar-item>
        </native:sidebar-group>
    </native:pane>

    <native:pane width="320" min-width="260">
        <native:list class="flex-1">
            @foreach ($this->messages as $message)
                <native:list-item
                    native:key="{{ $message->id }}"
                    headline="{{ $message->sender }}"
                    supporting="{{ $message->subject }}"
                    trailingText="{{ $message->created_at->format('H:i') }}"
                    @press="open({{ $message->id }})"
                />
            @endforeach
        </native:list>
    </native:pane>

    <native:pane min-width="360" class="p-6 gap-2">
        @if ($this->message)
            <native:text class="text-xl font-semibold">{{ $this->message->subject }}</native:text>
            <native:text class="text-sm text-zinc-500">{{ $this->message->sender }}</native:text>

            <native:scroll-view class="flex-1 mt-4">
                <native:text>{{ $this->message->body }}</native:text>
            </native:scroll-view>
        @else
            <native:column class="flex-1 items-center justify-center">
                <native:text class="text-zinc-500">No message selected</native:text>
            </native:column>
        @endif
    </native:pane>
</native:split-view>
```
@endverbatim

## Recipe: a sidebar with search and a footer

A notes app whose sidebar has a field that filters the folders, the folders in a scroll view, and a footer with a button for a new folder:

```php
use App\Models\Folder;
use Illuminate\Database\Eloquent\Collection;
use SuperNative\Core\Attributes\Computed;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Desktop\Facades\Window;

class Notes extends NativeComponent
{
    public string $search = '';

    #[Computed]
    public function folders(): Collection
    {
        return Folder::query()
            ->where('name', 'like', "%{$this->search}%")
            ->withCount('notes')
            ->orderBy('name')
            ->get();
    }

    public function createFolder(): void
    {
        $folder = Folder::create(['name' => 'New folder']);

        $this->navigate("/folders/{$folder->slug}");
    }

    public function openSettings(): void
    {
        Window::open('settings');
    }
}
```

@verbatim
```blade
<native:split-view id="notes">
    <native:pane sidebar width="240" min-width="200" max-width="320">
        <native:input
            native:model.debounce.300ms="search"
            icon="search"
            placeholder="Search folders"
            class="mx-3 mb-2"
        />

        <native:scroll-view class="flex-1">
            <native:sidebar-group heading="Library">
                <native:sidebar-item url="/folders/all" icon="doc.text">All notes</native:sidebar-item>
                <native:sidebar-item url="/folders/starred" icon="star">Starred</native:sidebar-item>
            </native:sidebar-group>

            <native:sidebar-group heading="Folders">
                @foreach ($this->folders as $folder)
                    <native:sidebar-item
                        native:key="{{ $folder->id }}"
                        url="/folders/{{ $folder->slug }}"
                        icon="folder"
                        :badge="$folder->notes_count"
                    >
                        {{ $folder->name }}
                    </native:sidebar-item>
                @endforeach
            </native:sidebar-group>
        </native:scroll-view>

        <native:row class="items-center px-3 py-2">
            <native:button variant="ghost" size="sm" icon="add" @press="createFolder">New folder</native:button>
            <native:spacer />
            <native:button
                variant="ghost"
                size="sm"
                icon="settings"
                a11y-label="Settings"
                @press="openSettings"
            />
        </native:row>
    </native:pane>

    <native:pane class="p-6">
        ...
    </native:pane>
</native:split-view>
```
@endverbatim

The search field and the footer stay in place while the folders scroll between them.

## Recipe: an editor with a console that collapses

A query editor with the console under it. Each run writes a line to the console and shows it, and the user hides it again with a button or by dragging its divider down:

```php
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use SuperNative\Core\Edge\NativeComponent;

class QueryEditor extends NativeComponent
{
    public string $sql = '';

    public array $lines = [];

    public bool $consoleHidden = true;

    public function run(): void
    {
        try {
            $count = count(DB::select($this->sql));

            $this->lines[] = "{$count} rows";
        } catch (QueryException $e) {
            $this->lines[] = $e->getMessage();
        }

        $this->consoleHidden = false;
    }

    public function toggleConsole(): void
    {
        $this->consoleHidden = ! $this->consoleHidden;
    }
}
```

@verbatim
```blade
<native:column class="h-full">
    <native:row class="items-center gap-2 px-4 py-2">
        <native:button size="sm" icon="play.fill" @press="run">Run</native:button>
        <native:spacer />
        <native:button variant="ghost" size="sm" icon="terminal" @press="toggleConsole">
            {{ $consoleHidden ? 'Show console' : 'Hide console' }}
        </native:button>
    </native:row>

    <native:split-view id="query" class="flex-col flex-1">
        <native:pane min-height="160">
            <native:textarea native:model="sql" variant="bare" class="h-full p-4" />
        </native:pane>

        <native:pane
            height="180"
            min-height="80"
            collapsible
            native:model="consoleHidden"
            class="p-3 bg-zinc-50 dark:bg-zinc-900"
        >
            <native:scroll-view class="flex-1 gap-1">
                @foreach ($lines as $line)
                    <native:text class="text-xs font-mono">{{ $line }}</native:text>
                @endforeach
            </native:scroll-view>
        </native:pane>
    </native:split-view>
</native:column>
```
@endverbatim

`native:model` keeps `$consoleHidden` in step with the console, whether the user hides it with the button or by dragging its divider.

## Recipe: an inspector you can hide

A task list with the details of the selected task in an inspector. A button above the list shows and hides it, and selecting a task shows it again:

```php
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use SuperNative\Core\Attributes\Computed;
use SuperNative\Core\Edge\NativeComponent;

class Tasks extends NativeComponent
{
    public ?int $selected = null;

    public bool $inspectorHidden = false;

    public function select(int $id): void
    {
        $this->selected = $id;
        $this->inspectorHidden = false;
    }

    public function toggleInspector(): void
    {
        $this->inspectorHidden = ! $this->inspectorHidden;
    }

    public function inspectorToggled(bool $collapsed): void
    {
        $this->inspectorHidden = $collapsed;
    }

    #[Computed]
    public function tasks(): Collection
    {
        return Task::whereDate('due_at', today())->orderBy('due_at')->get();
    }

    #[Computed]
    public function task(): ?Task
    {
        return $this->tasks->find($this->selected);
    }
}
```

@verbatim
```blade
<native:split-view id="tasks">
    <native:pane min-width="320">
        <native:row class="items-center px-4 py-2">
            <native:text class="text-lg font-semibold">Today</native:text>
            <native:spacer />
            <native:button
                variant="ghost"
                icon="info"
                a11y-label="Show or hide the details"
                @press="toggleInspector"
            />
        </native:row>

        <native:list class="flex-1">
            @foreach ($this->tasks as $task)
                <native:list-item
                    native:key="{{ $task->id }}"
                    headline="{{ $task->title }}"
                    supporting="{{ $task->project }}"
                    trailingText="{{ $task->due_at->format('H:i') }}"
                    @press="select({{ $task->id }})"
                />
            @endforeach
        </native:list>
    </native:pane>

    <native:pane
        inspector
        width="280"
        min-width="240"
        max-width="400"
        collapsible
        :collapsed="$inspectorHidden"
        @change="inspectorToggled"
        class="p-4 gap-3"
    >
        @if ($this->task)
            <native:text class="text-lg font-semibold">{{ $this->task->title }}</native:text>
            <native:text class="text-sm text-zinc-500">Due at {{ $this->task->due_at->format('H:i') }}</native:text>
            <native:text>{{ $this->task->notes }}</native:text>
        @else
            <native:text class="text-zinc-500">No task selected</native:text>
        @endif
    </native:pane>
</native:split-view>
```
@endverbatim

## Recipe: a divider with a handle of its own

A map above a list of places, with a grabber in place of the line. The handle spans the width of the window and is as tall as the grabber's strip, so the user may grab it anywhere along the edge of the list:

@verbatim
```blade
<native:split-view class="flex-col divide-y-0">
    <native:pane min-height="120">
        <native:image src="img/map.png" class="w-full h-full" fit="cover" />
    </native:pane>

    <native:split-handle class="w-full h-4 items-center justify-center bg-white dark:bg-zinc-900">
        <native:rect class="w-9 h-1 rounded-full bg-zinc-300 dark:bg-zinc-600" />
    </native:split-handle>

    <native:pane height="280" min-height="120" class="bg-white dark:bg-zinc-900">
        <native:list class="flex-1" transparent>
            @foreach ($places as $place)
                <native:list-item
                    native:key="{{ $place->id }}"
                    headline="{{ $place->name }}"
                    supporting="{{ $place->address }}"
                    trailingText="{{ $place->distance }}"
                />
            @endforeach
        </native:list>
    </native:pane>
</native:split-view>
```
@endverbatim

## Recipe: a before and after reveal

A photo in black and white on the left and in color on the right, in a rounded box under a heading. Dragging the round handle reveals more of one and less of the other. A split view need not fill a window, so this is the same element as the [mail window's](#recipe-a-mail-window-with-three-columns), with a size of its own:

@verbatim
```blade
<native:column class="p-8 gap-4">
    <native:text class="text-xl font-semibold">The harbor, restored</native:text>

    <native:split-view class="w-[640] h-[400] rounded-xl divide-x-2 divide-white">
        <native:pane width="320" min-width="0" class="items-start">
            <native:image src="photos/harbor-bw.jpg" class="w-[640] h-[400]" fit="cover" />
        </native:pane>

        <native:split-handle class="w-8 h-8 rounded-full bg-white items-center justify-center">
            <native:icon name="arrow.left.and.right" :size="16" class="text-zinc-700" />
        </native:split-handle>

        <native:pane min-width="0" class="items-end">
            <native:image src="photos/harbor.jpg" class="w-[640] h-[400]" fit="cover" />
        </native:pane>
    </native:split-view>
</native:column>
```
@endverbatim

Each pane holds the photo at the full size of the split view, so the photo stays where it is while the pane narrows and cuts it off. `items-start` keeps the left photo against the left edge, `items-end` keeps the right one against the right edge, and `min-width="0"` lets the user drag either pane away completely. The black and white photo is a second file beside the color one.

## Reference

### Split view

| Attribute | |
|---|---|
| `id` | A name, unique in its window, under which a window with `rememberState()` remembers the dividers |
| `class` | `flex-col` stacks the panes, and `divide-*` styles the dividers |

### Pane

| Attribute | |
|---|---|
| `width`, `height` | The size it starts at, in points. `height` is for a stacked pane |
| `min-width`, `max-width`, `min-height`, `max-height` | The sizes the user may drag it between |
| `resizable` | `false` keeps it at its size |
| `collapsible` | Lets the user collapse it. A sidebar can be collapsed without it |
| `collapsed` | Collapses the pane, or shows it. `native:model` may bind it |
| `sidebar` | Draws the first pane as the window's sidebar |
| `inspector` | Draws the last pane as the window's inspector |
| `@resize` | Calls your method with its new width or height when a drag ends |
| `@change` | Calls your method with `true` when the user collapses it, and `false` when they show it |

### Split handle

A split handle takes classes and elements, which are its look.

### Sidebar item

| Attribute | |
|---|---|
| The text between the tags | The label |
| `url` | The path a click navigates to. The item is active on it and on the paths below it |
| `icon` | An icon before the label |
| `badge` | A count after the label, hidden when it is 0 |
| `active` | Marks the item active, or not, whatever path the window shows |

### Sidebar group

| Attribute | |
|---|---|
| `heading` | The text above its items |
| `icon` | An icon before the heading |
| `expanded` | `false` starts the group closed |
