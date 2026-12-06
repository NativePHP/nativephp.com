{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     violet line under a name says which thread or process it is. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 280" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Each minute in which an entry is due, the app starts a new thread inside itself, with a fresh PHP that boots your Laravel and runs schedule:run once, as at 09:00 and 09:02. A minute with nothing due starts nothing. While the app is closed or the computer sleeps, there are no runs and no catch-up. After a wake, the next run works out what is due from there. Nothing carries over from one run to the next." data-diagram="scheduling" xmlns="http://www.w3.org/2000/svg">
<text x="8" y="26" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">EACH MINUTE AN ENTRY IS DUE, A NEW THREAD IN THE APP RUNS IT</text>
<rect x="310" y="44" width="290" height="112" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="310" y="44" width="290" height="112" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="455" y="126" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">Closed or asleep:</text>
<text x="455" y="146" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">no runs, no catch-up</text>
<path d="M20 84H700" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<path d="M75 78V90" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="75" y="68" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:00</text>
<path d="M75 90L75.0 103.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(75.0 112.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="20" y="112" width="110" height="56" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="20" y="112" width="110" height="56" rx="10" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="75" y="136" font-size="13.5" font-weight="600" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">A new thread</text>
<text x="75" y="156" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">schedule:run</text>
<path d="M170 78V90" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="170" y="68" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:01</text>
<text x="170" y="116" font-size="12.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">nothing due</text>
<path d="M265 78V90" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="265" y="68" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:02</text>
<path d="M265 90L265.0 103.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(265.0 112.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="210" y="112" width="110" height="56" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="210" y="112" width="110" height="56" rx="10" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="265" y="136" font-size="13.5" font-weight="600" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">A new thread</text>
<text x="265" y="156" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">schedule:run</text>
<path d="M360 78V90" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="360" y="68" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:03</text>
<path d="M455 78V90" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="455" y="68" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:04</text>
<path d="M550 78V90" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="550" y="68" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:05</text>
<path d="M645 78V90" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="645" y="68" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:06</text>
<path d="M645 90L645.0 103.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(645.0 112.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="590" y="112" width="110" height="56" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="590" y="112" width="110" height="56" rx="10" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="645" y="136" font-size="13.5" font-weight="600" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">A new thread</text>
<text x="645" y="156" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">schedule:run</text>
<text x="700" y="190" font-size="12.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">after a wake, it works</text>
<text x="700" y="208" font-size="12.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">out what is due from there</text>
<text x="8" y="246" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Each run is a thread inside your app, with a fresh PHP of its own.</text>
<text x="8" y="268" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">It boots your Laravel, runs schedule:run once and ends. Nothing carries over.</text>
</svg>
</div>
