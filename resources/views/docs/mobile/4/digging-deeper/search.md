---
title: Search
order: 80
---

## Overview

A screen can present a native search field in its navigation chrome and handle it from PHP. There are two kinds of
field, and they work differently:

- A **search tab** — `Tab::search()` in a tab layout, or a `<native:bottom-nav-item search>`. It opens the platform's
  search UI with its own results list, which you feed from PHP with `searchItems()` (a **static** list the device
  filters) or `onSearchQuery()` (a **dynamic** handler).
- A **nav bar search field** — `NavBar::searchBar()`, `NavBarOptions::searchBar()`, or `search-placeholder` on an
  inline `<native:top-bar>`. It shows no results of its own: it sends the text to a method on your screen, and your
  screen renders whatever it likes in its own content.

See [Layouts](../the-basics/layouts) for where these builders live and how a layout wraps a screen.

## Search tab

Add the tab to a tab layout:

```php
Tab::search('Search', icon: 'magnifyingglass', placeholder: 'Find anything');
```

`Tab::search()` takes the same `icon:`, `ios:` and `android:` arguments as `Tab::link()`, plus `placeholder:` (the field's
placeholder; `Search` when unset) and `debounceMs:` (default `250`; `0` sends every keystroke). Tapping the tab
doesn't navigate: the screen that was showing stays active, and its methods supply the results.

### Static search

Override `searchItems()` to return a fixed list the device filters as the user types — no round-trip per keystroke.
Rows whose text contains the query, ignoring case, are kept: a string's value, or an array's `title` and `subtitle`.
Element and view rows are never filtered out.

```php
public function searchItems(): ?array
{
    return Contact::pluck('name')->all();
}
```

Return `null` (the default) or an empty array and the search tab is hidden while this screen is active, unless the
user is already on it. That's how one layout can offer search only on the screens where it makes sense.

Best for small, in-memory corpuses (a contact list, a settings index) where the whole set is cheap to hand over
once.

### Dynamic search

For results that come from a query — anything too large to preload, or that hits the database or network —
override `onSearchQuery()`. It receives the current text after the debounce and returns the rows to show; the device
doesn't filter them further. While it's overridden, the search tab is always shown.

```php
public function onSearchQuery(string $query): array
{
    return Product::where('name', 'like', "%{$query}%")
        ->limit(20)
        ->get()
        ->map(fn ($product) => [
            'title' => $product->name,
            'subtitle' => $product->sku,
            'url' => "/products/{$product->id}",
        ])
        ->all();
}
```

Until the first keystroke the list shows `searchItems()`, if the screen defines it, or a "Type to search" message.

### Result rows

Each entry in the array you return can be:

- A **string** — a plain text row. Tapping it does nothing.
- An **array** with these keys, all optional:
  - `title`, `subtitle` — the row's text
  - `leading`, `trailing` — [icon](../edge-components/icon) names drawn before the text and at the end of the row
  - `method` — a screen method to call when the row is tapped, with `args` (an array) as its arguments
  - `url` — a route to navigate to when the row is tapped, used only when there's no `method`
- An **element** — any element tree, built in PHP. Its own `@press` handlers handle taps.
- A **view** — a Blade view such as `view('native.search-row', ['item' => $item])`, rendered against the screen.

```php
return [
    'Plain text',
    ['title' => 'Ada Lovelace', 'subtitle' => 'Engineering', 'leading' => 'person', 'method' => 'openPerson', 'args' => [42]],
    ['title' => 'Settings', 'trailing' => 'chevron.right', 'url' => '/settings'],
    view('native.search-row', ['product' => $product]),
];
```

### Submitting

Override `onSearchSubmit()` to act when the user presses the keyboard's Search key — for example to open a full
results screen. It receives the field's text and works alongside `searchItems()` / `onSearchQuery()`.

```php
public function onSearchSubmit(string $query): void
{
    $this->navigate('/search?q='.urlencode($query));
}
```

When a result row navigates, the tab bar switches back to the tab that owns the new screen.

## Nav bar search field

Attach a field to the top bar and name the screen method that receives the text:

```php
use Native\Mobile\Edge\Layouts\Builders\NavBarOptions;

class Contacts extends NativeComponent
{
    public string $query = '';

    public function navigationOptions(): ?NavBarOptions
    {
        return NavBarOptions::make()
            ->searchBar(placeholder: 'Search contacts', onQuery: 'filter', debounceMs: 300);
    }

    public function filter(string $text): void
    {
        $this->query = $text;   // the screen re-renders with the filtered list
    }
}
```

The same arguments work on a layout's `NavBar::make()->searchBar(...)`, and inline as
`<native:top-bar search-placeholder="Search contacts" search-on-query="filter" />`.

- The field only appears when the placeholder is non-empty.
- Without `onQuery`, typing does nothing.
- `debounceMs` defaults to `300`; `0` sends every keystroke.
- `searchItems()`, `onSearchQuery()` and `onSearchSubmit()` aren't used by this field — render the results in your
  screen's content.
- In a tab layout that has a search tab, the nav bar field isn't shown; search lives in the search tab.

<aside>

Drive a search tab in a test with `->search('query')` and read what `onSearchQuery()` returned with
`->searchResults()`; `->submitSearch('query')` runs `onSearchSubmit()`. No device required. See
[Interactions](../testing/interactions).

</aside>
