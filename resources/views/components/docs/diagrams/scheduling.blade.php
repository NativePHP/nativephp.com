{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. Violet
     fill is the app's PHP, dashes are outside it, violet text a thread. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 226" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Each minute in which an entry is due, the app starts a new thread with a fresh PHP that runs schedule:run once, as at 09:00 and 09:02. A minute with nothing due starts nothing. While the app is closed or the computer sleeps, there are no runs and no catch-up. After a wake, runs go on from the next minute." data-diagram="scheduling" xmlns="http://www.w3.org/2000/svg">
<text x="8" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">A NEW THREAD FOR EACH DUE MINUTE</text>
<rect x="330" y="50" width="250" height="112" rx="12" fill="currentColor" fill-opacity=".05" class="text-gray-500 dark:text-gray-400"/>
<text x="455" y="130" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">Closed or asleep:</text>
<text x="455" y="150" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">no runs, no catch-up</text>
<path d="M20 88H330" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<path d="M330 88H580" fill="none" stroke="currentColor" stroke-width="1.5" stroke-opacity=".35" class="text-gray-400 dark:text-gray-500"/>
<path d="M580 88H700" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<path d="M75 82V94" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="75" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:00</text>
<path d="M75 94L75.0 107.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(75.0 116.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="20" y="116" width="110" height="56" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="20" y="116" width="110" height="56" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="75" y="140" font-size="13.5" font-weight="600" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">A new thread</text>
<text x="75" y="160" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">schedule:run</text>
<path d="M170 82V94" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="170" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:01</text>
<text x="170" y="114" font-size="12" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">nothing due</text>
<path d="M265 82V94" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="265" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:02</text>
<path d="M265 94L265.0 107.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(265.0 116.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="210" y="116" width="110" height="56" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="210" y="116" width="110" height="56" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="265" y="140" font-size="13.5" font-weight="600" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">A new thread</text>
<text x="265" y="160" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">schedule:run</text>
<path d="M360 82V94" fill="none" stroke="currentColor" stroke-width="1.5" stroke-opacity=".35" class="text-gray-400 dark:text-gray-500"/>
<text x="360" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:03</text>
<path d="M455 82V94" fill="none" stroke="currentColor" stroke-width="1.5" stroke-opacity=".35" class="text-gray-400 dark:text-gray-500"/>
<text x="455" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:04</text>
<path d="M550 82V94" fill="none" stroke="currentColor" stroke-width="1.5" stroke-opacity=".35" class="text-gray-400 dark:text-gray-500"/>
<text x="550" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:05</text>
<path d="M645 82V94" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<text x="645" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">09:06</text>
<path d="M645 94L645.0 107.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(645.0 116.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="590" y="116" width="110" height="56" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="590" y="116" width="110" height="56" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="645" y="140" font-size="13.5" font-weight="600" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">A new thread</text>
<text x="645" y="160" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">schedule:run</text>
<text x="700" y="196" font-size="12.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">after a wake, runs go on</text>
<text x="700" y="214" font-size="12.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">from the next minute</text>
</svg>
</div>
