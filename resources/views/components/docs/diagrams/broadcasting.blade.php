{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. Violet
     fill is the app's PHP, dashes are outside it, violet text a thread. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 416" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Your app is one process. A job, a scheduled task and an async task each run on a thread of their own inside it, and a PHP child process is a process of its own. A marked event fired in any of them is sent to the app's PHP, on the main thread that draws every window, and the code that fired it goes on at once. There your listeners run first, then the On handler of every open window, hidden ones included, and then each window renders once." data-diagram="broadcasting" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="704" height="318" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<rect x="28" y="70" width="196" height="58" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="70" width="196" height="58" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="94" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A job</text>
<text x="44" y="114" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a job worker thread</text>
<rect x="28" y="146" width="196" height="58" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="146" width="196" height="58" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="170" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A scheduled task</text>
<text x="44" y="190" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a scheduler thread</text>
<rect x="28" y="222" width="196" height="58" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="222" width="196" height="58" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="246" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">An async task</text>
<text x="44" y="266" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a task worker thread</text>
<rect x="270" y="44" width="422" height="262" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="270" y="44" width="422" height="262" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="290" y="76" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="290" y="98" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread, which draws every window</text>
<rect x="290" y="161" width="160" height="60" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="290" y="161" width="160" height="60" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="306" y="187" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Your listeners</text>
<text x="306" y="208" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">run first</text>
<path d="M224 99L284.1 169.2" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(290.0 176.0) rotate(49.4)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M224 175L281.3 188.9" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(290.0 191.0) rotate(13.6)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M224 251L282.6 211.1" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(290.0 206.0) rotate(-34.3)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="500" y="112" width="172" height="46" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="500" y="112" width="172" height="46" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="516" y="132" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Main window</text>
<text x="516" y="149" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">#[On] handler</text>
<path d="M450 181L493.4 141.1" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(500.0 135.0) rotate(-42.6)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="500" y="168" width="172" height="46" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="500" y="168" width="172" height="46" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="516" y="188" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Settings window</text>
<text x="516" y="205" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">#[On] handler</text>
<path d="M450 191L491.0 191.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(500.0 191.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="500" y="224" width="172" height="46" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="500" y="224" width="172" height="46" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="516" y="244" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Hidden window</text>
<text x="516" y="261" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">#[On] handler</text>
<path d="M450 201L493.4 240.9" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(500.0 247.0) rotate(42.6)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="500" y="292" font-size="12.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Each window renders once</text>
<rect x="28" y="346" width="196" height="58" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="346" width="196" height="58" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="370" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A PHP child process</text>
<text x="44" y="390" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">a process of its own</text>
<path d="M224 375L370 375L370.0 230.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(370.0 221.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M396 366L423.0 366.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(432.0 366.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="442" y="370" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Sent to the app's PHP</text>
<text x="442" y="394" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">The code that fired it goes on at once.</text>
</svg>
</div>
