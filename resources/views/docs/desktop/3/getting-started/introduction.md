---
title: Introduction
order: 1
---

## Build desktop apps with PHP

SuperNative Desktop lets you build a desktop app with Laravel. Your app's PHP runs inside the app itself, and its components are drawn with the operating system's own controls, so your app looks and behaves like every other app on the machine. There is no web server, no browser and no JavaScript to write.

<div class="not-prose my-10 grid grid-cols-3 items-center gap-4 *:my-0">
<x-docs.gallery-window sizes="(min-width: 1024px) 210px, 33vw" name="reader" alt="A reader in three columns: a list of feeds, a list of articles and the open article" href="../edge-components/gallery#reader" />
<x-docs.gallery-window sizes="(min-width: 1024px) 210px, 33vw" name="board" alt="A project board in a style of its own, with columns of cards that carry labels, progress and avatars" href="../edge-components/gallery#project-board" />
<x-docs.gallery-window sizes="(min-width: 1024px) 210px, 33vw" name="stats" alt="A stats view in a style of its own, with tiles of figures, a bar chart of daily users and a list of top screens" href="../edge-components/gallery#stats" />
</div>

Each of these windows is drawn by the Mac from a Blade view. The [Gallery](../edge-components/gallery) shows them and more, with the elements each one is built from.

A component is a PHP class with a Blade view, much like a Livewire component. Public properties hold its state, methods handle what the user does, and the view is rendered again whenever the state changes:

```php
namespace App\NativeComponents;

use Illuminate\View\View;
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Desktop\Facades\Notification;

class Inbox extends NativeComponent
{
    public int $unread = 3;

    public function markAllRead(): void
    {
        $this->unread = 0;

        Notification::title('Inbox')->message('You are all caught up.');
    }

    public function render(): View
    {
        return view('native.inbox');
    }
}
```

@verbatim
```blade
<native:column class="p-6 gap-4">
    <native:text class="text-2xl font-semibold">{{ $unread }} unread</native:text>

    <native:button @press="markAllRead">Mark all as read</native:button>
</native:column>
```
@endverbatim

You give the component a path and a window in `routes/desktop.php`:

```php
use App\NativeComponents\Inbox;
use Illuminate\Support\Facades\Route;

Route::window('main', function () {
    Route::native('/', Inbox::class);
});
```

The rest of your app is the Laravel you know: models, migrations, jobs, the scheduler and the cache all work inside the app.

## Mac only, and under active development

SuperNative Desktop runs on macOS, on Macs with Apple silicon. Windows and Linux are coming. It is under active development, so names and behavior may still change before the stable release. [Beta Status](../getting-started/beta-status) lists what works and what is coming.

<aside>

#### Help us get there

SuperNative Desktop is built by a small team. If you would like it to reach a stable release, and Windows and Linux, sooner, please [sponsor the project](/sponsor).

</aside>

## Where to start

SuperNative Desktop is not released yet. These docs are a preview, and the [installation](../getting-started/installation) steps won't work until we release the package.

If you are new, [install the package](../getting-started/installation) and then build [your first app](../getting-started/your-first-app): a window, a component, a menu bar item, a notification, an async task and a setting, in a few short steps.

If you are coming from NativePHP for Desktop v2: an [upgrade guide](../getting-started/upgrade-guide) will follow once the API settles.

## I want to…

| Goal | Read |
|---|---|
| Build a component and handle a click | [Components](../components/components), [Actions](../components/actions) |
| Lay out a component and style it | [Layout](../edge-components/layout), [Styling](../components/styling) |
| Add buttons, fields, toggles and lists | [Buttons](../edge-components/buttons), [Text Inputs](../edge-components/text-inputs), [Choices](../edge-components/choices), [Lists](../edge-components/lists) |
| Give a window a sidebar, or panes the user resizes | [Split Views and Sidebars](../edge-components/split-views-and-sidebars) |
| Move between components | [Routing](../components/routing), [Navigation](../components/navigation) |
| Open more than one window | [Opening Windows](../windows/opening-windows), [Declaring Windows](../windows/declaring-windows) |
| Give my app a menu | [Menus](../desktop-features/menus) |
| Live in the menu bar | [Menu Bar Apps](../desktop-features/menu-bar-apps) |
| Ask the user something or let them pick a file | [Dialogs and Alerts](../desktop-features/dialogs-and-alerts) |
| Show a notification | [Notifications](../desktop-features/notifications) |
| React to a click, a reply or an event | [Responding to Events](../the-basics/responding-to-events) |
| Run slow work without freezing a window | [Async Tasks](../background-work/async-tasks), [Which one do I need](../background-work/overview) |
| Run jobs, a schedule or another program | [Jobs](../background-work/jobs), [Scheduling](../background-work/scheduling), [Child Processes](../background-work/child-processes) |
| Store data and preferences | [Databases](../data/databases), [Settings](../data/settings), [Files](../data/files) |
| Test my app | [Testing](../testing/introduction) |
| Build my app for my users | [Publishing](../publishing/publishing) |
