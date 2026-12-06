{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. Violet
     fill is the app's PHP, dashes are outside it, violet text a thread. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 304" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Your app is one process. In your component, on the main thread, generate() dispatches the task and returns at once, and meanwhile your windows draw and take clicks. On a task worker thread, the static closure runs with the values it was given. What it returns goes back to the main thread, where finished() runs in your component and sets its state." data-diagram="async-task" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="704" height="288" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<rect x="28" y="52" width="160" height="76" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="52" width="160" height="76" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="44" y="74" font-size="14" font-weight="600" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">generate()</text>
<text x="44" y="94" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread</text>
<text x="44" y="114" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">returns at once</text>
<text x="354" y="95" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">Meanwhile, windows draw and take clicks</text>
<rect x="520" y="52" width="172" height="76" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="520" y="52" width="172" height="76" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="536" y="74" font-size="14" font-weight="600" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">finished()</text>
<text x="536" y="94" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread</text>
<text x="536" y="114" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">sets <tspan font-family="ui-monospace, SFMono-Regular, Menlo, monospace">$this-&gt;report</tspan></text>
<rect x="204" y="184" width="312" height="80" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="204" y="184" width="312" height="80" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="224" y="206" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Runs the static closure</text>
<text x="224" y="228" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a task worker thread</text>
<text x="224" y="250" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">Report::forMonth($month)</text>
<path d="M108 128L108 224L195.0 224.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(204.0 224.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="116" y="246" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">the closure</text>
<path d="M516 224L606 224L606.0 137.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(606.0 128.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="526" y="246" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">what it returned</text>
</svg>
</div>
