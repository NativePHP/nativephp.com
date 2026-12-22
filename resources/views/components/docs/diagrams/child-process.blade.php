{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. Violet
     fill is the app's PHP, dashes are outside it, violet text a thread. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 338" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Your app is one process, and a child process is a process of its own: any program under an alias, such as tail -f on the log. The app's PHP, on the main thread, starts it, and message() writes to its standard input. Each line of its output comes back as an event for your listeners and each window's On handler. Output middleware, only if you add it, picks the lines first, on a thread of its own inside the app." data-diagram="child-process" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="272" height="290" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<rect x="28" y="44" width="232" height="120" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="44" width="232" height="120" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="48" y="74" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="48" y="96" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread</text>
<text x="48" y="120" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">your listeners and</text>
<text x="48" y="142" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">each window's <tspan font-family="ui-monospace, SFMono-Regular, Menlo, monospace">#[On]</tspan></text>
<rect x="28" y="196" width="232" height="84" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="196" width="232" height="84" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="48" y="222" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Output middleware</text>
<text x="48" y="244" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a thread of its own</text>
<text x="48" y="266" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">only if you add it</text>
<path d="M112 196L112.0 173.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(112.0 164.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="122" y="186" font-size="12.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">becomes an event</text>
<rect x="440" y="8" width="272" height="290" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" stroke-dasharray="5 4" class="text-gray-500 dark:text-gray-400"/>
<text x="460" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">A CHILD PROCESS</text>
<rect x="460" y="44" width="232" height="110" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="460" y="44" width="232" height="110" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="476" y="74" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Any program</text>
<text x="476" y="98" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">under an alias, such as</text>
<text x="476" y="122" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">tail -f laravel.log</text>
<text x="360" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">start([...], 'log')</text>
<path d="M260 80L451.0 80.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(460.0 80.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="360" y="132" font-size="12.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400"><tspan font-family="ui-monospace, SFMono-Regular, Menlo, monospace">message()</tspan> to stdin</text>
<path d="M260 140L451.0 140.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(460.0 140.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="360" y="232" font-size="12.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">each line of output</text>
<path d="M576 154L576 240L269.0 240.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(260.0 240.0) rotate(180.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="8" y="326" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Without middleware, each line goes straight to the app's PHP as an event.</text>
</svg>
</div>
