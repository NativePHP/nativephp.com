{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     dashed arrows are calls carried across to the app's PHP. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 800 390" width="100%" style="min-width: 620px; display: block" role="img" aria-label="Inside your app, the app's PHP runs your components and every window, one thing at a time. Beside it, job workers, the scheduler, task workers and web views, which run the pages of your app, each run a PHP of their own. Child processes run outside the app, as processes of their own. Calls to Window, menus and dialogs, and global events, go to the app's PHP. All of them share what is on disk: your database, the storage folder and your settings." data-diagram="where-code-runs" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="628" height="282" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="30" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP</text>
<rect x="28" y="48" width="588" height="78" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="48" width="588" height="78" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="48" y="79" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="48" y="103" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Your components and every window, one thing at a time</text>
<path d="M97 174V136" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(97.0 127.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M247 174V136" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(247.0 127.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M397 174V136" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(397.0 127.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M547 174V136" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(547.0 127.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M722 174V87H626" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(617.0 87.0) rotate(180.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="28" y="176" width="138" height="74" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="176" width="138" height="74" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="42" y="206" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Job workers</text>
<text x="42" y="228" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">your jobs</text>
<rect x="178" y="176" width="138" height="74" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="178" y="176" width="138" height="74" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="192" y="206" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The scheduler</text>
<text x="192" y="228" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">your schedule</text>
<rect x="328" y="176" width="138" height="74" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="328" y="176" width="138" height="74" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="342" y="206" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Task workers</text>
<text x="342" y="228" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">your async tasks</text>
<rect x="478" y="176" width="138" height="74" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="478" y="176" width="138" height="74" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="492" y="206" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Web views</text>
<text x="492" y="228" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">your app's pages</text>
<text x="322" y="273" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">each with a PHP of its own</text>
<rect x="652" y="176" width="140" height="74" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="652" y="176" width="140" height="74" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="668" y="206" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Child processes</text>
<text x="668" y="228" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">a process each</text>
<path d="M322 290V306M722 250V306" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<rect x="8" y="306" width="784" height="40" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="306" width="784" height="40" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="400" y="331" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400"><tspan font-weight="600" class="text-gray-800 dark:text-gray-200">On disk, shared by all:</tspan> your database, the storage folder and your settings</text>
<path d="M30 372H57" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(66.0 372.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="76" y="376" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Window, menu and dialog calls, and global events, run in the app's PHP</text>
</svg>
</div>
