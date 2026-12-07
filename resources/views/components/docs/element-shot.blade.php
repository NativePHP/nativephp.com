@props(['name', 'alt'])
{{-- A shot of an element as the Mac draws it, taken by the showcase script.
     A block with no blank lines, so Markdown leaves it alone. The panel,
     darker than the window's grey, lets the shot stand out as a card. --}}
@php
    $src = "/img/docs/desktop/elements/{$name}.webp";
    $size = @getimagesize(public_path(ltrim($src, '/')));
    $width = $size ? intdiv($size[0], 2) : null;
    $height = $size ? intdiv($size[1], 2) : null;
@endphp
<figure class="not-prose my-10 flex justify-center rounded-2xl bg-zinc-300 p-4 ring-1 ring-black/5 sm:p-6 dark:bg-white/5 dark:ring-white/10">
<img src="{{ $src }}" alt="{{ $alt }}" @if ($width) width="{{ $width }}" height="{{ $height }}" @endif loading="lazy" decoding="async" class="h-auto max-w-full ring-1 ring-black/10">
</figure>
