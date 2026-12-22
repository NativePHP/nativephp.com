@props(['name', 'label', 'rows' => false])
{{-- A preview drawn with the site's own classes, so it follows the theme.
     It is one HTML block, with no blank lines, so Markdown keeps it as
     is, and each tile in its slot has to keep to that as well. --}}
<figure class="not-prose my-8 overflow-x-auto rounded-2xl bg-zinc-100 px-6 py-8 ring-1 ring-black/5 sm:px-8 dark:bg-white/5 dark:ring-white/10" data-preview="{{ $name }}" role="img" aria-label="{{ $label }}">
<div @class(['mx-auto flex w-fit flex-col gap-3' => $rows, 'flex flex-wrap items-end justify-center gap-x-8 gap-y-6' => ! $rows])>{{ $slot }}</div>
</figure>
