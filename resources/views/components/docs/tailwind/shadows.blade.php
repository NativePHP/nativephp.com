{{-- In dark mode the cards stand on a lighter stage, as a black shadow
     cannot darken the near-black frame enough to be seen. The steps
     are wide apart, so every card shows a depth of its own. --}}
<x-docs.tailwind.preview name="shadows" label="Three cards on a plain surface: shadow-sm casts a thin shadow at the card's edge, shadow-lg a soft shadow below it, and shadow-2xl a deep, wide shadow that spreads well beyond it.">
<div class="flex flex-wrap items-end justify-center gap-x-10 gap-y-8 rounded-xl px-8 pt-6 pb-8 dark:bg-zinc-700">
<div class="flex flex-col items-center gap-6">
<div class="size-24 rounded-xl bg-white shadow-sm dark:bg-zinc-600 dark:shadow-black/70"></div>
<span class="font-mono text-[11px] leading-4 text-zinc-500 dark:text-zinc-300">shadow-sm</span>
</div>
<div class="flex flex-col items-center gap-6">
<div class="size-24 rounded-xl bg-white shadow-lg dark:bg-zinc-600 dark:shadow-black/70"></div>
<span class="font-mono text-[11px] leading-4 text-zinc-500 dark:text-zinc-300">shadow-lg</span>
</div>
<div class="flex flex-col items-center gap-6">
<div class="size-24 rounded-xl bg-white shadow-2xl dark:bg-zinc-600 dark:shadow-black/70"></div>
<span class="font-mono text-[11px] leading-4 text-zinc-500 dark:text-zinc-300">shadow-2xl</span>
</div>
</div>
</x-docs.tailwind.preview>
