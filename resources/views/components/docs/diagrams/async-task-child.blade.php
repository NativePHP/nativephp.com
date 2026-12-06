{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     violet line under a name says which thread or process it is. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 378" width="100%" style="min-width: 560px; display: block" role="img" aria-label="A PHP child process is a process of its own. When it dispatches an async task, dispatch() returns at once and the child's loop goes on. The static closure runs inside your app, on a task worker thread, never in the child. The result goes back to the child, where finished() runs when the child calls wait() or exits. The task's marked events go to the app's PHP on the main thread." data-diagram="async-task-child" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="704" height="128" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" stroke-dasharray="5 4" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">A PHP CHILD PROCESS, A PROCESS OF ITS OWN</text>
<rect x="28" y="46" width="170" height="70" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="46" width="170" height="70" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="72" font-size="14" font-weight="600" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">dispatch()</text>
<text x="44" y="96" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">returns at once</text>
<rect x="214" y="46" width="240" height="70" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="214" y="46" width="240" height="70" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="334" y="86" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">Your loop goes on</text>
<rect x="482" y="46" width="210" height="70" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="482" y="46" width="210" height="70" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="498" y="72" font-size="14" font-weight="600" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">wait() or exit</text>
<text x="498" y="96" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">finished() runs here</text>
<rect x="8" y="186" width="704" height="150" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="212" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<rect x="214" y="222" width="240" height="64" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="214" y="222" width="240" height="64" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="230" y="248" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Runs the static closure</text>
<text x="230" y="270" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a task worker thread</text>
<rect x="482" y="222" width="210" height="92" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="482" y="222" width="210" height="92" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="498" y="248" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="498" y="270" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread</text>
<text x="498" y="294" font-size="13" fill="currentColor" class="text-gray-500 dark:text-gray-400">hears its marked events</text>
<path d="M180 116L180 254L205.0 254.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(214.0 254.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="190" y="166" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">the closure</text>
<path d="M400 222L400 160L587 160L587.0 125.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(587.0 116.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="410" y="180" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">the result</text>
<path d="M454 254L473.0 254.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(482.0 254.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="8" y="366" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">The work runs on a thread in the app, never in the child. Its callbacks run in the child.</text>
</svg>
</div>
