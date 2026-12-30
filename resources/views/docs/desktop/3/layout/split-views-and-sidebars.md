---
title: Split Views and Sidebars
order: 40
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

    <native:pane>
        {{-- the notes --}}
    </native:pane>
</native:split-view>
```
@endverbatim

<x-docs.gallery-window name="split-sidebar" alt="A notes window with All notes, Starred and Recently deleted in its sidebar, and All notes selected" />

## Panes

A pane lays out its children as a column does, and takes the same classes, such as `p-*`, `gap-*` and `bg-*`. `width` is the width a pane starts at, in points, and `min-width` and `max-width` hold it between two sizes while the user drags:

@verbatim
```blade
<native:split-view>
    <native:pane width="280" min-width="220" max-width="400">
        {{-- the list --}}
    </native:pane>

    <native:pane min-width="360">
        {{-- the details --}}
    </native:pane>
</native:split-view>
```
@endverbatim

Panes without a `width` share the room the other panes leave, and grow and shrink with the window. `:resizable="false"` keeps a pane at its size.

A split view fills the window when it is the outermost element of your view, and a pane when it is the only element in one. Beside other elements in a column, give it `flex-1`.

## Stacking and nesting

`flex-col` stacks the panes from top to bottom, and a stacked pane takes `height`, `min-height` and `max-height`. A pane may hold another split view, so a window may show a sidebar beside an editor with a console under it:

@verbatim
```blade
<native:split-view>
    <native:pane sidebar width="220">
        {{-- the files --}}
    </native:pane>

    <native:pane>
        <native:split-view class="flex-col">
            <native:pane min-height="200">
                {{-- the editor --}}
            </native:pane>

            <native:pane height="160" min-height="80" collapsible>
                {{-- the console --}}
            </native:pane>
        </native:split-view>
    </native:pane>
</native:split-view>
```
@endverbatim

## Collapsing a pane

With `collapsible`, the user may collapse a pane by dragging its divider past the pane's smallest size. Your component may collapse and show it too, see [Responding to a resize or a collapse](#responding-to-a-resize-or-a-collapse).

## A window's sidebar

When a split view is the outermost element of a window's view, you may mark its first pane `sidebar`, and the window draws it as a native sidebar. A sidebar can always be collapsed, so it needs no `collapsible`. The user shows and hides it from the View menu, with Control-Command-S or with the sidebar button in the title bar, and it collapses when the window gets too narrow. A pane marked `sidebar` anywhere else fails to render.

A window shows its component and nothing around it, so the sidebar always comes from the split view in your view. The `side-nav` of mobile, with its items and groups, is a phone's navigation drawer, which the Mac does not draw. On the Mac, you may use sidebar items and groups in a sidebar pane in its place.

A sidebar pane holds any elements, such as a search field, rows in a [scroll view](scroll-views) and a footer. [A sidebar with search and a footer](#recipe-a-sidebar-with-search-and-a-footer) builds one.

The sidebar pane scrolls when its rows are taller than the window. A sidebar pane that holds a [scroll view](scroll-views), a [list](../edge-components/lists) or another element that scrolls by itself leaves the scrolling to that element, so you may keep a search field above the part that scrolls and a button below it.

### A layout for several components

When the rows lead to several components, each of them draws the split view. You may put the split view in a Blade component, with each component's content in its last pane:

@verbatim
```blade
{{-- resources/views/components/layouts/app.blade.php --}}
<native:split-view id="sidebar">
    <native:pane sidebar width="220" min-width="180" max-width="320">
        <native:sidebar-item url="/notes" icon="doc.text">All notes</native:sidebar-item>
        <native:sidebar-item url="/notes/starred" icon="star">Starred</native:sidebar-item>
        <native:sidebar-item url="/notes/deleted" icon="trash">Recently deleted</native:sidebar-item>
    </native:pane>

    <native:pane>
        {{ $slot }}
    </native:pane>
</native:split-view>
```
@endverbatim

Each component's view then wraps its content in the layout:

@verbatim
```blade
<x-layouts.app>
    <native:list>
        {{-- this component's notes --}}
    </native:list>
</x-layouts.app>
```
@endverbatim

As the user moves between components that share a layout, the sidebar stays in place at the width the user gave it, and only the panes beside it change. If your app has several layouts, give the split view of each an `id` of its own. [Remembering the dividers](#remembering-the-dividers) keeps the width after a relaunch too.

### Making room when the sidebar collapses

Under a [hidden title bar](../windows/appearance#under-a-hidden-title-bar), the window's buttons are above the sidebar. When the user collapses the sidebar, the pane beside it takes that place, and its header ends up under the buttons. A class with the `sidebar-collapsed:` prefix applies only while the sidebar is collapsed, so you may use it to make room:

@verbatim
```blade
<native:pane>
    <native:row class="h-[52] items-center pl-3 sidebar-collapsed:pl-32"> {{-- [tl! highlight] --}}
        <native:text class="font-semibold">Inbox</native:text>
    </native:row>

    {{-- the messages --}}
</native:pane>
```
@endverbatim

The header slides along with the sidebar, and a component the user opens while the sidebar is collapsed has the room from the start. Your PHP does not run for it.

With `titleBarHiddenInset()`, the sidebar button stays beside the window's buttons, and `pl-32` clears them all. With `titleBarHidden()` there is no sidebar button, so `pl-20` is enough. You may also move the whole pane down, with `sidebar-collapsed:safe-area-top`.

To show an element only while the sidebar is collapsed, hide it first:

@verbatim
```blade
<native:pressable class="hidden sidebar-collapsed:flex p-2" @press="compose">
    <native:icon name="square.and.pencil" />
</native:pressable>
```
@endverbatim

[Tailwind](tailwind#a-collapsed-sidebar) lists what the prefix combines with. If your component has to know that the sidebar is collapsed, use [`@change` on the pane](#responding-to-a-resize-or-a-collapse).

## Sidebar items

A `<native:sidebar-item>` is a row of a Mac sidebar, with the text between its tags as its label, an `icon` and a `badge`. A click navigates the window to its `url`, as a [link](../components/navigation#navigating-from-the-view) does:

@verbatim
```blade
<native:sidebar-item url="/inbox" icon="tray" :badge="$unread">Inbox</native:sidebar-item>
```
@endverbatim

A `badge` of 0 is hidden. The item whose `url` is closest to the path your window shows is active. On `/settings/billing` that is the item for `/settings/billing`, or the one for `/settings` when your sidebar has no such item. An item for `/` is active on `/` alone. `:active` overrides that:

@verbatim
```blade
{{-- In the view of one message, at /messages/{message}: --}}
<native:sidebar-item url="/" icon="tray" :active="$message->mailbox === 'inbox'">Inbox</native:sidebar-item>
```
@endverbatim

Elements you put inside an item take the place of the label, the icon and the badge, in a row, and the item keeps the look and behavior of a sidebar row:

@verbatim
```blade
<native:sidebar-item url="/people/{{ $person->id }}">
    <native:image :src="$person->avatar" class="w-5 h-5" />
    <native:text>{{ $person->name }}</native:text>
    <native:spacer />
    <native:circle class="w-2 h-2 {{ $person->online ? 'bg-green-500' : 'bg-zinc-400' }}" />
</native:sidebar-item>
```
@endverbatim

<x-docs.gallery-window name="split-items" alt="A chat window whose sidebar has Inbox and Flagged with their counts, and people with an avatar and a status dot, with Maya selected" />

Elements in the default colors follow the row's highlight, and colors you set stay as they are.

Sidebar rows, their text and their icons follow the sidebar icon size the user picks in System Settings, small, medium or large, as the sidebars of other Mac apps do.

## Sidebar groups

A `<native:sidebar-group>` gathers items under a `heading`. At the top of the sidebar, a group is a section heading, in the small gray text of a Mac sidebar, after its `icon` if it has one, and its items are not indented under it. A group inside another group is a row like its items, with a chevron before it, and its items are indented under it. The user clicks the heading or the row to fold the group and open it again, and `:expanded="false"` starts it closed. Groups may nest:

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

### Remembering open groups

A group remembers whether the user left it open or closed:

- The first time it is drawn, with nothing remembered, `expanded` decides.
- After that, it starts as the user left it, whatever `expanded` says. That holds when your component is drawn again, such as when the user moves to another component with the same layout, and after a relaunch in a window declared with `rememberState()`.
- When your component changes `expanded` while the app runs, the group follows it, and remembers that.
- `:remember="false"` turns this off, and the group starts as `expanded` says each time.

To have a window remember its sidebar after a relaunch, declare `rememberState()` on its route. Called on a window from `Window::open()`, it reaches the window after its first frame, too late for the sidebar to start as the user left it.

A group is known by its heading and the headings of the groups it is in, so it keeps its state when other groups come and go. A group whose `expanded` follows your data, such as one that opens when there are errors, should have `:remember="false"`:

@verbatim
```blade
<native:sidebar-group heading="Errors" :expanded="$failures->isNotEmpty()" :remember="false">
    {{-- ... --}}
</native:sidebar-group>
```
@endverbatim

## An inspector

In a split view that is the outermost element of a window's view, you may mark the last pane `inspector`, and the window draws it as a native inspector:

@verbatim
```blade
<native:split-view>
    <native:pane>
        {{-- the document --}}
    </native:pane>

    <native:pane inspector width="260" min-width="220" collapsible>
        {{-- its details --}}
    </native:pane>
</native:split-view>
```
@endverbatim

A split view may have a sidebar and an inspector at once. A pane marked `inspector` anywhere else fails to render.

## Dividers

The `divide-*` classes on a split view restyle all of its dividers: `divide-x-2` sets the thickness, a color such as `divide-zinc-200` sets the color, and `divide-x-0` hides the line. A stacked split view takes `divide-y`:

@verbatim
```blade
<native:split-view class="divide-x-2 divide-zinc-200">
    {{-- the panes --}}
</native:split-view>
```
@endverbatim

What a class leaves out keeps the system's look. A thickness with no color has the system's separator color, and a color with no thickness has the system's thickness. [Tailwind](tailwind#lines-between-children) lists every `divide-*` class.

A `border-*` class on a pane draws a border inside that pane, not on the line between two panes.

## Split handles

A `<native:split-handle>` between two panes gives their divider a custom look, drawn from its classes and the elements inside it. The user may grab the divider anywhere on the handle:

@verbatim
```blade
<native:split-view>
    <native:pane width="320">
        {{-- the list --}}
    </native:pane>

    <native:split-handle class="w-1.5 h-10 rounded-full bg-zinc-300" />

    <native:pane>
        {{-- the details --}}
    </native:pane>
</native:split-view>
```
@endverbatim

<x-docs.gallery-window name="split-handle" alt="A book with its chapters on the left and a chapter on the right, and a small round handle on the divider between them" />

The line stays under the handle unless `divide-x-0` or `divide-y-0` hides it. A handle may also sit inside a pane, such as in the header of a console, where it drags the divider at that pane's edge.

## Remembering the dividers

A window declared with `rememberState()` remembers where the user left the dividers of its split views, and which panes they collapsed, also after a relaunch. Each split view needs an `id`, unique in its window:

```php
Route::window('main', function () {
    Route::native('/', Mailbox::class);
})->rememberState();
```

@verbatim
```blade
<native:split-view id="mail">
    {{-- the panes --}}
</native:split-view>
```
@endverbatim

In any window, a split view with an `id` keeps its dividers while the app runs. With `APP_DEBUG` on, your log names a split view without an `id` in a window with `rememberState()`. A pane with `:collapsed` or `native:model` collapses as your property says, and is not remembered.

Declare `rememberState()` on the window's route, as above. Called on a window from `Window::open()`, it reaches the window after its first frame, too late for the dividers to start where the user left them.

## Responding to a resize or a collapse

`@resize` on a pane calls your method when the user stops dragging a divider beside it, with the pane's new width, or its height in a stacked split view:

@verbatim
```blade
<native:pane width="300" min-width="220" @resize="listResized">
    {{-- the list --}}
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

On a pane that can be collapsed, `:collapsed` collapses the pane or shows it, and `@change` calls your method with `true` when the user collapses it and `false` when they show it:

@verbatim
```blade
<native:pane height="160" collapsible :collapsed="$consoleHidden" @change="consoleToggled">
    {{-- the console --}}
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

`native:model` does both, so you write no method. The property is `true` while the pane is collapsed:

@verbatim
```blade
<native:pane height="160" collapsible native:model="consoleHidden">
    {{-- the console --}}
</native:pane>
```
@endverbatim

## Recipe: a mail window with three columns

<x-docs.gallery-window name="split-mail" alt="A mail window with the mailboxes in its sidebar, the messages of the inbox, and the selected message on the right" />

Mailboxes in the sidebar, the messages of one mailbox, and the message the user picks. The window remembers how wide the user made each column:

```php
use App\NativeComponents\Mailbox;
use Illuminate\Support\Facades\Route;

Route::window('main', function () {
    Route::native('/', Mailbox::class);
    Route::native('/mailboxes/{mailbox}', Mailbox::class);
})->rememberState();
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
                    headline="{{ $message->subject }}"
                    @press="open({{ $message->id }})"
                />
            @endforeach
        </native:list>
    </native:pane>

    <native:pane min-width="360">
        @if ($this->message)
            {{-- the message --}}
        @else
            <native:text>No message selected</native:text>
        @endif
    </native:pane>
</native:split-view>
```
@endverbatim

## Recipe: a sidebar with search and a footer

<x-docs.gallery-window name="split-search" alt="A notes window whose sidebar has a search field, the folders with their counts, and a New folder button at the bottom" />

A sidebar with a field that filters the folders, the folders in a scroll view, and a footer button. Only the folders scroll:

```php
use App\Models\Folder;
use Illuminate\Database\Eloquent\Collection;
use SuperNative\Core\Attributes\Computed;
use SuperNative\Core\Edge\NativeComponent;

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
}
```

@verbatim
```blade
<native:split-view id="notes">
    <native:pane sidebar width="240" min-width="200" max-width="320">
        <native:input native:model.debounce.300ms="search" placeholder="Search folders" />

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

        <native:button icon="add" @press="createFolder">New folder</native:button>
    </native:pane>

    <native:pane>
        {{-- the notes of the folder --}}
    </native:pane>
</native:split-view>
```
@endverbatim

## Recipe: an editor with a console that collapses

<x-docs.gallery-window name="split-console" alt="A query editor with a Run button, a query, and a console of results under it" />

Each run writes a line to the console and shows it. `native:model` keeps `$consoleHidden` in step, whether the user hides the console with the button or by dragging its divider:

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
    <native:row>
        <native:button @press="run">Run</native:button>
        <native:button @press="toggleConsole">
            {{ $consoleHidden ? 'Show console' : 'Hide console' }}
        </native:button>
    </native:row>

    <native:split-view id="query" class="flex-col flex-1">
        <native:pane min-height="160">
            <native:textarea native:model="sql" class="h-full" />
        </native:pane>

        <native:pane height="180" min-height="80" collapsible native:model="consoleHidden">
            <native:scroll-view class="flex-1">
                @foreach ($lines as $line)
                    <native:text>{{ $line }}</native:text>
                @endforeach
            </native:scroll-view>
        </native:pane>
    </native:split-view>
</native:column>
```
@endverbatim

## Recipe: an inspector you can hide

<x-docs.gallery-window name="split-inspector" alt="A list of the day's tasks, with the details of the selected task in an inspector on the right" />

A button above the list shows and hides the inspector, and selecting a task shows it again:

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
        <native:button @press="toggleInspector">Details</native:button>

        <native:list class="flex-1">
            @foreach ($this->tasks as $task)
                <native:list-item
                    native:key="{{ $task->id }}"
                    headline="{{ $task->title }}"
                    @press="select({{ $task->id }})"
                />
            @endforeach
        </native:list>
    </native:pane>

    <native:pane
        inspector
        width="280"
        min-width="240"
        collapsible
        :collapsed="$inspectorHidden"
        @change="inspectorToggled"
    >
        @if ($this->task)
            {{-- the task's details --}}
        @else
            <native:text>No task selected</native:text>
        @endif
    </native:pane>
</native:split-view>
```
@endverbatim

## Recipe: a divider with a handle of its own

<x-docs.gallery-window name="split-places" alt="A map above a list of nearby places, with a small grabber on the edge between them" />

A map above a list of places, with a grabber in place of the line. The handle spans the width of the window, so the user may grab it anywhere along the edge of the list:

@verbatim
```blade
<native:split-view class="flex-col divide-y-0">
    <native:pane min-height="120">
        <native:image src="img/map.png" class="w-full h-full" fit="cover" />
    </native:pane>

    <native:split-handle class="w-full h-4 items-center justify-center">
        <native:rect class="w-9 h-1 rounded-full bg-zinc-300" />
    </native:split-handle>

    <native:pane height="280" min-height="120">
        {{-- the list of places --}}
    </native:pane>
</native:split-view>
```
@endverbatim

## Recipe: a before and after reveal

<x-docs.gallery-window name="split-reveal" alt="The Ring Nebula in black and white on the left and in color on the right, with a round handle on the line between them" />
<p class="not-prose -mt-6 mb-6 text-center text-xs text-gray-500 dark:text-gray-400">Image: ESA/Webb, NASA, CSA, M. Barlow, N. Cox, R. Wesson. Cropped, with a black and white copy.</p>

Dragging the round handle reveals more of one photo and less of the other. A split view need not fill a window, so this one has a fixed size:

@verbatim
```blade
<native:column>
    <native:text>The Ring Nebula, in color</native:text>

    <native:split-view class="w-[640] h-[400] divide-x-2 divide-white">
        <native:pane width="320" min-width="0" class="items-start">
            <native:image src="photos/ring-nebula-bw.jpg" class="w-[640] h-[400]" fit="cover" />
        </native:pane>

        <native:split-handle class="w-8 h-8 rounded-full bg-white items-center justify-center">
            <native:icon name="arrow.left.and.right" />
        </native:split-handle>

        <native:pane min-width="0" class="items-end">
            <native:image src="photos/ring-nebula.jpg" class="w-[640] h-[400]" fit="cover" />
        </native:pane>
    </native:split-view>
</native:column>
```
@endverbatim

Each pane holds the photo at the full size of the split view, so the photo stays put while the pane narrows and cuts it off. `items-start` and `items-end` pin each photo to its outer edge, and `min-width="0"` lets the user drag either pane away completely.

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
| `url` | The path a click navigates to. The item closest to the window's path is active |
| `icon` | An icon before the label |
| `badge` | A count after the label, hidden when it is 0 |
| `active` | Marks the item active, or not, whatever path the window shows |

### Sidebar group

| Attribute | |
|---|---|
| `heading` | The text above its items |
| `icon` | An icon before the heading |
| `expanded` | `false` starts the group closed the first time. After that, the group starts as the user left it, unless your component changes `expanded` while the app runs |
| `remember` | `false` starts the group as `expanded` says each time |
