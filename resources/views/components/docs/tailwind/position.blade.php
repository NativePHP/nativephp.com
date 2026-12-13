<x-docs.tailwind.preview name="position" label="Three boxes, each with a child pinned by absolute: top-2 right-2 puts a dot in the top right corner, inset-x-2 bottom-2 a bar along the bottom, and inset-3 a block 12 points in from every edge.">
<div class="flex flex-col items-center gap-3">
<div class="relative size-24 rounded-lg bg-white ring-1 ring-zinc-900/10 dark:bg-zinc-900 dark:ring-white/10"><div class="absolute top-2 right-2 size-5 rounded-full bg-violet-500 dark:bg-violet-400"></div></div>
<span class="font-mono text-[11px] leading-4 text-zinc-500 dark:text-zinc-400">top-2 right-2</span>
</div>
<div class="flex flex-col items-center gap-3">
<div class="relative size-24 rounded-lg bg-white ring-1 ring-zinc-900/10 dark:bg-zinc-900 dark:ring-white/10"><div class="absolute inset-x-2 bottom-2 h-5 rounded bg-violet-500 dark:bg-violet-400"></div></div>
<span class="font-mono text-[11px] leading-4 text-zinc-500 dark:text-zinc-400">inset-x-2 bottom-2</span>
</div>
<div class="flex flex-col items-center gap-3">
<div class="relative size-24 rounded-lg bg-white ring-1 ring-zinc-900/10 dark:bg-zinc-900 dark:ring-white/10"><div class="absolute inset-3 rounded bg-violet-500 dark:bg-violet-400"></div></div>
<span class="font-mono text-[11px] leading-4 text-zinc-500 dark:text-zinc-400">inset-3</span>
</div>
</x-docs.tailwind.preview>
