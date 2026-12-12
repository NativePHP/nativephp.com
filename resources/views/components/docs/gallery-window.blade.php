@props(['name', 'alt', 'href' => null, 'sizes' => '(min-width: 1024px) 640px, 100vw'])
{{-- A gallery window, with the shadow the Mac drew in the still itself,
     so no-format keeps the docs' shadow and corners off both stills.
     A block with no blank lines, so Markdown keeps it as is. --}}
@php
    $still = fn (string $appearance, string $size = '') => "/img/docs/desktop/gallery/{$name}-{$appearance}{$size}.webp";
    $srcset = fn (string $appearance) => "{$still($appearance, '-640')} 640w, {$still($appearance)} 1280w";
    $size = @getimagesize(public_path(ltrim($still('light'), '/')));
    $width = $size ? intdiv($size[0], 2) : null;
    $height = $size ? intdiv($size[1], 2) : null;
@endphp
<figure class="not-prose my-6">
@if ($href)
<a href="{{ $href }}" class="block">
@endif
<img src="{{ $still('light') }}" srcset="{{ $srcset('light') }}" sizes="{{ $sizes }}" alt="{{ $alt }}" @if ($width) width="{{ $width }}" height="{{ $height }}" @endif loading="lazy" decoding="async" class="no-format mx-auto block h-auto max-w-full dark:hidden">
<img src="{{ $still('dark') }}" srcset="{{ $srcset('dark') }}" sizes="{{ $sizes }}" alt="{{ $alt }}" @if ($width) width="{{ $width }}" height="{{ $height }}" @endif loading="lazy" decoding="async" class="no-format mx-auto hidden h-auto max-w-full dark:block">
@if ($href)
</a>
@endif
</figure>
