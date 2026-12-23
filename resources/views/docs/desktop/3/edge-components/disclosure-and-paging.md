---
title: Disclosure and Paging
order: 100
---

An accordion shows or hides a part of your component, and a pager shows one page at a time:

@verbatim
```blade
<native:accordion :expanded="$showsDetails" @change="toggleDetails">
    <native:accordion-header>
        <native:text class="font-semibold">Details</native:text>
    </native:accordion-header>

    <native:accordion-content>
        <native:text>Version {{ $version }}</native:text>
    </native:accordion-content>
</native:accordion>
```
@endverbatim

## Accordions

<x-docs.element-shot name="disclosure" alt="A strip of three photos above three accordions, the first one open, as macOS draws them" />

An accordion has a header, which the user clicks, and content, which shows while `expanded` is true. `@change` hands your method the new state:

```php
public bool $showsDetails = false;

public function toggleDetails(bool $expanded): void
{
    $this->showsDetails = $expanded;
}
```

An accordion has a state and no value, so `native:model` does not bind it.

## Carousels

The `carousel` is an element of mobile, and the Mac does not draw it. For items side by side in a strip that scrolls sideways and stops at the start of an item, you may use a horizontal [scroll view](../layout/scroll-views#snapping) with a row in it, and the snap classes:

@verbatim
```blade
<native:scroll-view horizontal class="w-full snap-x snap-mandatory">
    <native:row class="gap-3 px-4">
        @foreach ($albums as $album)
            <native:pressable
                native:key="{{ $album->id }}"
                class="w-60 gap-2 snap-start"
                @press="open({{ $album->id }})"
            >
                <native:image
                    src="{{ $album->cover }}"
                    class="w-full h-40 rounded-lg"
                    fit="cover"
                />

                <native:text class="font-medium">{{ $album->title }}</native:text>
            </native:pressable>
        @endforeach
    </native:row>
</native:scroll-view>
```
@endverbatim

## Pagers

A pager shows its children one page at a time, each as large as the pager. With `horizontal` the pages move sideways, and without it they move up and down. `:tabs` adds a segmented control above the pages, and `on-page-change` hands your method the index of the page the pager came to rest on:

@verbatim
```blade
<native:pager
    horizontal
    class="flex-1"
    :tabs="['All', 'Unread', 'Flagged']"
    :page="$page"
    on-page-change="showPage"
>
    <native:column native:key="all">...</native:column>
    <native:column native:key="unread">...</native:column>
    <native:column native:key="flagged">...</native:column>
</native:pager>
```
@endverbatim

```php
public int $page = 0;

public function showPage(int $index): void
{
    $this->page = $index;
}
```

Give every page a `native:key`. Setting `:page` from your code moves the pager to that page. `on-tab-reselect` is called with the index when the user clicks the tab of the page that is already shown, and that page scrolls back to its top.

A `pager-header` is drawn above the tabs and the pages, and a `pager-overlay` on top of the pages:

@verbatim
```blade
<native:pager
    horizontal
    class="flex-1"
    :tabs="['Photos', 'Albums']"
    :page="$page"
    on-page-change="showPage"
>
    <native:pager-header>
        <native:text class="p-4 text-xl font-semibold">Library</native:text>
    </native:pager-header>

    <native:column native:key="photos">...</native:column>
    <native:column native:key="albums">...</native:column>
</native:pager>
```
@endverbatim

### A pager with no end

A feed that has no end sends the pages near the one in view, two on either side, and fetches more as the user moves on. The `HasPagerWindow` trait keeps track of the page in view and of what has been fetched. Your handler hands it each page the pager settles on, and asks it whether to fetch more:

```php
use SuperNative\Core\Edge\NativeComponent;
use SuperNative\Core\UI\Concerns\HasPagerWindow;

class Stories extends NativeComponent
{
    use HasPagerWindow;

    public array $ids = [];

    public function mount(): void
    {
        $this->fetchStories();
    }

    public function onPagerPage(int $index): void
    {
        $this->setPagerPage($index);

        if ($this->pagerNeedsMore()) {
            $this->fetchStories();
        }
    }

    protected function fetchStories(): void
    {
        $batch = Story::latest()
            ->skip($this->pagerLoaded)
            ->take(20)
            ->pluck('id')
            ->all();

        $this->ids = [...$this->ids, ...$batch];
        $this->extendPager(count($batch), hasMore: count($batch) === 20);
    }
}
```

@verbatim
```blade
<native:pager
    class="flex-1"
    :count="$pagerLoaded"
    :page="$pagerPage"
    :from="$this->pagerWindowFrom()"
    :to="$this->pagerWindowTo()"
    :has-more="$pagerHasMore"
    on-page-change="onPagerPage"
>
    @for ($index = $this->pagerWindowFrom(); $index <= $this->pagerWindowTo(); $index++)
        <native:column native:key="story-{{ $ids[$index] }}">...</native:column>
    @endfor
</native:pager>
```
@endverbatim

While `has-more` is true, a loading page follows the last one.

## What desktop ignores

These raise no error:

| Element | Attribute | Why |
|---|---|---|
| `pager` | `header-beside`, `tabs-scrollable` and the `tab-*` styling | The tabs are a segmented control, below the header |
