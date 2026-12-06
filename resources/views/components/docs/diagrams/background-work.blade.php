{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     dashed arrows are what is carried back to the app's PHP. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 292" width="100%" style="min-width: 560px; display: block" role="img" aria-label="The app's PHP draws every window, so slow work goes elsewhere. Async tasks run slow work now and are gone after a quit. Jobs are kept until done and survive a quit. The scheduler runs work at set times while the app is open. Child processes run other programs and hand their output over as events. Your app starts each of them, and results and events come back to your components." data-diagram="background-work" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="704" height="72" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="8" width="704" height="72" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="28" y="40" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="28" y="62" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Draws every window. Slow work here freezes them all, so it goes to one of these.</text>
<path d="M72 80L72.0 141.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(72.0 150.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M108 150L108.0 89.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(108.0 80.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="8" y="150" width="164" height="90" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="150" width="164" height="90" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="178" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Async tasks</text>
<text x="24" y="202" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Slow work, now</text>
<text x="24" y="224" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Gone after a quit</text>
<path d="M252 80L252.0 141.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(252.0 150.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M288 150L288.0 89.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(288.0 80.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="188" y="150" width="164" height="90" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="188" y="150" width="164" height="90" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="204" y="178" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Jobs</text>
<text x="204" y="202" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Kept until done</text>
<text x="204" y="224" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Survive a quit</text>
<path d="M432 80L432.0 141.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(432.0 150.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M468 150L468.0 89.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(468.0 80.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="368" y="150" width="164" height="90" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="368" y="150" width="164" height="90" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="384" y="178" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The scheduler</text>
<text x="384" y="202" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">At set times</text>
<text x="384" y="224" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">While it is open</text>
<path d="M612 80L612.0 141.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(612.0 150.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M648 150L648.0 89.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(648.0 80.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="548" y="150" width="164" height="90" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="548" y="150" width="164" height="90" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="564" y="178" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Child processes</text>
<text x="564" y="202" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Other programs</text>
<text x="564" y="224" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Output as events</text>
<path d="M30 274L57.0 274.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(66.0 274.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="76" y="278" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Your app starts it</text>
<path d="M260 274L287.0 274.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(296.0 274.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="306" y="278" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Results and events come back to your components</text>
</svg>
</div>
