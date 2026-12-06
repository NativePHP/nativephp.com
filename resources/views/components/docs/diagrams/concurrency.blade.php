{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     violet line under a name says which thread or process it is. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 308" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Concurrency::run() is given three closures. Each runs as an async task on a task worker thread inside your app, side by side, whichever PHP called run(). run() waits for all three and gives back what each returned, in the order given. From a component every window waits with run(), so prefer AsyncTask::all() with finished() there. From a job or a child process, only that job or child waits." data-diagram="concurrency" xmlns="http://www.w3.org/2000/svg">
<text x="8" y="30" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">THE PHP THAT CALLS RUN()</text>
<rect x="8" y="44" width="200" height="168" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="44" width="200" height="168" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="74" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">Concurrency::run([</text>
<text x="40" y="100" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">fn () => …,</text>
<text x="40" y="124" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">fn () => …,</text>
<text x="40" y="148" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">fn () => …,</text>
<text x="24" y="172" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">]);</text>
<text x="24" y="196" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">waits for all three</text>
<rect x="246" y="8" width="228" height="232" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="266" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">THREADS IN THE APP</text>
<rect x="262" y="50" width="196" height="48" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="262" y="50" width="196" height="48" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="278" y="71" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Closure 1</text>
<text x="278" y="89" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a task worker thread</text>
<path d="M208 92L253.5 76.8" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(262.0 74.0) rotate(-18.4)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M458 74L503.8 94.3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(512.0 98.0) rotate(24.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="262" y="110" width="196" height="48" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="262" y="110" width="196" height="48" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="278" y="131" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Closure 2</text>
<text x="278" y="149" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a task worker thread</text>
<path d="M208 122L253.2 132.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(262.0 134.0) rotate(12.5)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M458 134L503.1 129.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(512.0 128.0) rotate(-6.3)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="262" y="170" width="196" height="48" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="262" y="170" width="196" height="48" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="278" y="191" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Closure 3</text>
<text x="278" y="209" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a task worker thread</text>
<path d="M208 152L254.9 188.5" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(262.0 194.0) rotate(37.9)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M458 194L504.5 163.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(512.0 158.0) rotate(-33.7)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="512" y="30" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">WHAT RUN() GIVES BACK</text>
<rect x="512" y="44" width="200" height="168" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="512" y="44" width="200" height="168" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="528" y="112" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">[$users, $orders,</text>
<text x="528" y="134" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200"> $total]</text>
<text x="528" y="162" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">in the order given</text>
<text x="8" y="274" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">From a component, every window waits with run(). There, prefer AsyncTask::all() with finished().</text>
<text x="8" y="296" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">From a job or a child process, only that job or child waits.</text>
</svg>
</div>
