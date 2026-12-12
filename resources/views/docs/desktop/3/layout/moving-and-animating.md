---
title: Moving and Animating
order: 50
---

A column, a row, a stack, a scroll view, a pressable and a canvas take transforms: `:scale`, `:rotate` (in degrees), `:translate-x` and `:translate-y` (in points). With `animate-duration`, in milliseconds, a change of a transform or of the opacity animates:

@verbatim
```blade
<native:column
    class="p-4 rounded-xl bg-white"
    :translate-y="$expanded ? 0 : 12"
    animate-duration="250"
    animate-easing="ease-out"
>
    ...
</native:column>
```
@endverbatim

`animate-easing` is `linear`, `ease-in`, `ease-out`, `ease-in-out` (the default) or `spring`, and `animate-delay` waits that many milliseconds first. With `animate-loop`, the element moves back and forth between its normal state and its transforms for as long as it is shown:

@verbatim
```blade
<native:column
    class="w-3 h-3 rounded-full bg-green-500"
    :scale="1.4"
    animate-loop
    animate-duration="800"
/>
```
@endverbatim
