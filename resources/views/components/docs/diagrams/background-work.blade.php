{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     violet line under a name says which thread or process it is. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 322" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Your app is one process. The app's PHP runs on its main thread and draws every window, so slow work goes elsewhere. Async tasks and jobs run on worker threads inside the app, and the scheduler runs each run on a thread of its own. Child processes run other programs, each as a process of its own. Your app starts each of them, and results and events come back to your components." data-diagram="background-work" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="526" height="270" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<rect x="28" y="44" width="486" height="66" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="44" width="486" height="66" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="48" y="72" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="48" y="94" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread, which draws every window</text>
<path d="M87 110L87.0 161.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(87.0 170.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M119 170L119.0 119.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(119.0 110.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="28" y="170" width="150" height="88" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="170" width="150" height="88" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="198" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Async tasks</text>
<text x="44" y="220" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">worker threads</text>
<text x="44" y="242" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Slow work, now</text>
<path d="M255 110L255.0 161.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(255.0 170.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M287 170L287.0 119.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(287.0 110.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="196" y="170" width="150" height="88" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="196" y="170" width="150" height="88" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="212" y="198" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Jobs</text>
<text x="212" y="220" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">worker threads</text>
<text x="212" y="242" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Kept until done</text>
<path d="M423 110L423.0 161.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(423.0 170.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M455 170L455.0 119.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(455.0 110.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="364" y="170" width="150" height="88" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="364" y="170" width="150" height="88" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="380" y="198" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The scheduler</text>
<text x="380" y="220" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">a thread per run</text>
<text x="380" y="242" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">At set times</text>
<rect x="554" y="170" width="158" height="88" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="554" y="170" width="158" height="88" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="570" y="198" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Child processes</text>
<text x="570" y="220" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">a process each</text>
<text x="570" y="242" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Other programs</text>
<path d="M514 66L600 66L600.0 161.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(600.0 170.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M660 170L660 90L523.0 90.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(514.0 90.0) rotate(180.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M30 304L57.0 304.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(66.0 304.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="76" y="308" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Your app starts it</text>
<path d="M260 304L287.0 304.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(296.0 304.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="306" y="308" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Results and events come back to your components</text>
</svg>
</div>
