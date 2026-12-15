<x-docs.tailwind.preview name="breakpoints" label="The same view in two windows. In a narrow window its two panels sit one above the other. In a window 768 points wide or wider, md:flex-row puts them side by side.">
<div class="flex flex-col items-center gap-3">
<div class="w-36 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-zinc-900/10 dark:bg-zinc-900 dark:ring-white/10"><div class="flex gap-1 border-b border-zinc-900/5 px-2 py-1.5 dark:border-white/5"><div class="size-1.5 rounded-full bg-red-400"></div><div class="size-1.5 rounded-full bg-amber-400"></div><div class="size-1.5 rounded-full bg-green-400"></div></div><div class="flex flex-col gap-1.5 p-2"><div class="h-9 rounded bg-violet-500 dark:bg-violet-400"></div><div class="h-9 rounded bg-violet-500/30 dark:bg-violet-400/30"></div></div></div>
<span class="font-mono text-[11px] leading-4 text-zinc-500 dark:text-zinc-400">below 768</span>
</div>
<div class="flex flex-col items-center gap-3">
<div class="w-64 overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-zinc-900/10 dark:bg-zinc-900 dark:ring-white/10"><div class="flex gap-1 border-b border-zinc-900/5 px-2 py-1.5 dark:border-white/5"><div class="size-1.5 rounded-full bg-red-400"></div><div class="size-1.5 rounded-full bg-amber-400"></div><div class="size-1.5 rounded-full bg-green-400"></div></div><div class="flex gap-1.5 p-2"><div class="h-[78px] flex-1 rounded bg-violet-500 dark:bg-violet-400"></div><div class="h-[78px] flex-1 rounded bg-violet-500/30 dark:bg-violet-400/30"></div></div></div>
<span class="font-mono text-[11px] leading-4 text-zinc-500 dark:text-zinc-400">md:flex-row, from 768</span>
</div>
</x-docs.tailwind.preview>
