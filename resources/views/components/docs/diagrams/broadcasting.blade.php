{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     violet line under a name says which thread or process it is. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 474" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Your app is one process. A job, a scheduled task and an async task each run on a thread of their own inside it, and a PHP child process is a process of its own. A marked event fired in any of them is sent to the app's PHP, on the main thread that draws the windows, and the code that fired it goes on at once. There your listeners run first, then the component of every open window hears it with an On handler, hidden windows included. An event fired in a component starts on the main thread already. An event without the BroadcastsGlobally marker stays where it was fired." data-diagram="broadcasting" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="704" height="318" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<rect x="28" y="56" width="196" height="58" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="56" width="196" height="58" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="80" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A job</text>
<text x="44" y="100" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a job worker thread</text>
<path d="M224 85L261.0 85.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(270.0 85.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="28" y="132" width="196" height="58" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="132" width="196" height="58" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="156" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A scheduled task</text>
<text x="44" y="176" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a scheduler thread</text>
<path d="M224 161L261.0 161.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(270.0 161.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="28" y="208" width="196" height="58" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="208" width="196" height="58" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="232" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">An async task</text>
<text x="44" y="252" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on a task worker thread</text>
<path d="M224 237L261.0 237.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(270.0 237.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="270" y="44" width="422" height="262" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="270" y="44" width="422" height="262" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="290" y="76" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="290" y="98" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread, which draws the windows</text>
<rect x="290" y="166" width="160" height="64" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="290" y="166" width="160" height="64" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="306" y="192" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Your listeners</text>
<text x="306" y="214" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">run first</text>
<rect x="500" y="118" width="172" height="50" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="500" y="118" width="172" height="50" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="516" y="140" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Main window</text>
<text x="516" y="158" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">#[On] handler</text>
<path d="M450 186L493.2 148.9" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(500.0 143.0) rotate(-40.7)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="500" y="180" width="172" height="50" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="500" y="180" width="172" height="50" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="516" y="202" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Settings window</text>
<text x="516" y="220" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">#[On] handler</text>
<path d="M450 198L491.1 203.8" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(500.0 205.0) rotate(8.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="500" y="242" width="172" height="50" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="500" y="242" width="172" height="50" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="516" y="264" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A hidden window</text>
<text x="516" y="282" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">#[On] handler</text>
<path d="M450 210L494.1 260.2" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(500.0 267.0) rotate(48.7)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="28" y="346" width="196" height="58" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="346" width="196" height="58" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="370" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A PHP child process</text>
<text x="44" y="390" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">a process of its own</text>
<path d="M224 375L370 375L370.0 315.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(370.0 306.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M420 366L447.0 366.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(456.0 366.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="466" y="370" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Sent to the app's PHP</text>
<text x="420" y="394" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">The code that fired it goes on at once.</text>
<text x="8" y="440" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Fired in a component, the event starts on the main thread already.</text>
<text x="8" y="462" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">An event without the BroadcastsGlobally marker stays where it was fired.</text>
</svg>
</div>
