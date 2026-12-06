{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     violet line under a name says which thread or process it is. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 318" width="100%" style="min-width: 560px; display: block" role="img" aria-label="A job is dispatched from anywhere in your app. It waits in your app's database, a file on disk, even across a quit, until a worker takes it. A worker is a thread inside your app with a PHP of its own. Marked events and Window calls from the job go to the app's PHP on the main thread, where every window hears the events." data-diagram="jobs" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="704" height="270" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<rect x="28" y="44" width="664" height="56" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="44" width="664" height="56" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="48" y="78" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="190" y="78" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread</text>
<text x="312" y="78" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Marked events and Window calls land here</text>
<rect x="28" y="160" width="196" height="96" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="160" width="196" height="96" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="188" font-size="14" font-weight="600" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">dispatch()</text>
<text x="44" y="212" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">from anywhere</text>
<text x="44" y="234" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">in your app</text>
<path d="M224 208L253.0 208.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(262.0 208.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="262" y="160" width="196" height="96" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="262" y="160" width="196" height="96" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="278" y="188" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Your app's database</text>
<text x="278" y="210" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">a file on disk</text>
<text x="278" y="234" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">kept across a quit</text>
<path d="M458 208L487.0 208.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(496.0 208.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="496" y="160" width="196" height="96" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="496" y="160" width="196" height="96" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="512" y="188" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A worker</text>
<text x="512" y="210" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">a thread in the app</text>
<text x="512" y="234" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">with its own PHP</text>
<path d="M594 160L594.0 109.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(594.0 100.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="584" y="126" font-size="13.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">marked events,</text>
<text x="584" y="146" font-size="13.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">Window calls</text>
<text x="8" y="306" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">A failed job is retried as Laravel retries it. A slow job never holds a window up.</text>
</svg>
</div>
