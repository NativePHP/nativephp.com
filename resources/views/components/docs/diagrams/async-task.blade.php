{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     violet line under a name says which thread or process it is. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 280" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Your app is one process. In your component, on the main thread, generate() dispatches the task and returns at once, and your windows go on drawing and taking clicks. A task worker, on a thread of its own with a PHP of its own, runs the static closure with the values it was given. What the closure returns goes back to the main thread, where finished() runs in your component and sets its state." data-diagram="async-task" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="704" height="262" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<text x="28" y="46" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">THE APP'S PHP, ON THE MAIN THREAD</text>
<rect x="28" y="58" width="160" height="56" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="58" width="160" height="56" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="82" font-size="14" font-weight="600" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">generate()</text>
<text x="44" y="102" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">returns at once</text>
<rect x="204" y="58" width="312" height="56" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="204" y="58" width="312" height="56" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="360" y="91" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">Your windows draw and take clicks</text>
<rect x="532" y="58" width="160" height="56" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="532" y="58" width="160" height="56" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="548" y="82" font-size="14" font-weight="600" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">finished()</text>
<text x="548" y="102" font-size="13" fill="currentColor" class="text-gray-500 dark:text-gray-400">sets $this->report</text>
<text x="204" y="158" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">A TASK WORKER, ON A THREAD OF ITS OWN</text>
<rect x="204" y="170" width="312" height="60" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="204" y="170" width="312" height="60" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="224" y="196" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Runs the static closure</text>
<text x="224" y="217" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">Report::forMonth($month)</text>
<path d="M108 114L108 200L195.0 200.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(204.0 200.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="116" y="222" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">the closure,</text>
<text x="116" y="242" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">and its values</text>
<path d="M516 200L612 200L612.0 123.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(612.0 114.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="526" y="222" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">what it returned</text>
</svg>
</div>
