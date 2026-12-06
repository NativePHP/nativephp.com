{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     violet line under a name says which thread or process it is. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 360" width="100%" style="min-width: 560px; display: block" role="img" aria-label="The child process is any program, such as tail -f on the log, and runs as a process of its own. Your app, one process, starts it from the app's PHP on the main thread, and message() writes to its standard input. Each line of its output comes back as an event for your listeners and each window's On handler. Output middleware, if you give it any, picks the lines first, on a thread of its own inside the app. Your app stops the process when it quits." data-diagram="child-process" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="292" height="290" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<rect x="28" y="44" width="252" height="120" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="44" width="252" height="120" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="48" y="74" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="48" y="96" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread</text>
<text x="48" y="120" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Your listeners, and</text>
<text x="48" y="142" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">each window's #[On]</text>
<rect x="28" y="214" width="252" height="64" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="214" width="252" height="64" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="48" y="240" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Output middleware</text>
<text x="48" y="262" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">if any, on a thread of its own</text>
<path d="M154 214L154.0 173.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(154.0 164.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="166" y="194" font-size="12.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">becomes an event</text>
<text x="470" y="30" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">A PROCESS OF ITS OWN</text>
<rect x="470" y="44" width="242" height="234" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="470" y="44" width="242" height="234" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="490" y="74" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The child process</text>
<text x="490" y="100" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Any program, under</text>
<text x="490" y="122" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">an alias, such as</text>
<text x="490" y="146" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">tail -f laravel.log</text>
<text x="385" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">start([...], 'log')</text>
<path d="M280 80L461.0 80.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(470.0 80.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="385" y="132" font-size="12.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">message() to stdin</text>
<path d="M280 140L461.0 140.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(470.0 140.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="385" y="238" font-size="12.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">each line of output</text>
<path d="M470 246L289.0 246.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(280.0 246.0) rotate(180.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="8" y="326" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Without middleware, each line goes straight to the app's PHP as an event.</text>
<text x="8" y="348" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Your app stops the process when it quits.</text>
</svg>
</div>
