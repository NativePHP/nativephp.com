{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     dashed arrows are what is carried back to the app's PHP. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 276" width="100%" style="min-width: 560px; display: block" role="img" aria-label="A job is dispatched from anywhere in your app. It waits in your app's database, even across a quit, until a worker takes it. A worker runs in a PHP of its own and is turned on in your config. Marked events and Window calls from the job go to the app's PHP, where every window hears the events." data-diagram="jobs" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="704" height="56" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="8" width="704" height="56" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="28" y="42" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="170" y="42" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Marked events reach every window, and Window calls run here</text>
<rect x="8" y="130" width="200" height="96" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="130" width="200" height="96" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="160" font-size="14" font-weight="600" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">dispatch()</text>
<text x="24" y="184" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">from anywhere</text>
<text x="24" y="206" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">in your app</text>
<path d="M208 178L251.0 178.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(260.0 178.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="260" y="130" width="200" height="96" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="260" y="130" width="200" height="96" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="276" y="160" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Your app's database</text>
<text x="276" y="184" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">The job waits here,</text>
<text x="276" y="206" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">even across a quit</text>
<path d="M460 178L503.0 178.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(512.0 178.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="512" y="130" width="200" height="96" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="512" y="130" width="200" height="96" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="528" y="160" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A worker</text>
<text x="528" y="184" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">A PHP of its own,</text>
<text x="528" y="206" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">turned on in config</text>
<path d="M612 130L612.0 73.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(612.0 64.0) rotate(-90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="600" y="94" font-size="13.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">marked events,</text>
<text x="600" y="114" font-size="13.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">Window calls</text>
<text x="8" y="262" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">A failed job is retried as Laravel retries it. A slow job never holds a window up.</text>
</svg>
</div>
