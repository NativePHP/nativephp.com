{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     dashed arrows are what is carried back to the app's PHP. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 264" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Concurrency::run() is given three closures. Each runs as an async task, side by side, and run() waits for all three. It gives back what each returned, in the order given. In a component every window waits with run(), so prefer AsyncTask::all() with finished() there." data-diagram="concurrency" xmlns="http://www.w3.org/2000/svg">
<text x="8" y="30" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR CODE</text>
<rect x="8" y="44" width="200" height="168" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="44" width="200" height="168" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="74" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">Concurrency::run([</text>
<text x="40" y="100" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">fn () => …,</text>
<text x="40" y="124" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">fn () => …,</text>
<text x="40" y="148" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">fn () => …,</text>
<text x="24" y="172" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">]);</text>
<text x="24" y="196" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">waits for all three</text>
<text x="262" y="30" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">SIDE BY SIDE</text>
<rect x="262" y="44" width="196" height="46" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="262" y="44" width="196" height="46" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="278" y="64" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Closure 1</text>
<text x="278" y="82" font-size="12.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">as an async task</text>
<path d="M208 92L253.8 70.8" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(262.0 67.0) rotate(-24.8)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M458 67L504.2 93.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(512.0 98.0) rotate(29.9)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="262" y="105" width="196" height="46" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="262" y="105" width="196" height="46" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="278" y="125" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Closure 2</text>
<text x="278" y="143" font-size="12.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">as an async task</text>
<path d="M208 122L253.1 127.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(262.0 128.0) rotate(6.3)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M458 128L503.0 128.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(512.0 128.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="262" y="166" width="196" height="46" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="262" y="166" width="196" height="46" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="278" y="186" font-size="13.5" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Closure 3</text>
<text x="278" y="204" font-size="12.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">as an async task</text>
<path d="M208 152L254.6 183.9" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(262.0 189.0) rotate(34.4)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M458 189L504.2 162.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(512.0 158.0) rotate(-29.9)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="512" y="30" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">WHAT RUN() GIVES BACK</text>
<rect x="512" y="44" width="200" height="168" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="512" y="44" width="200" height="168" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="528" y="112" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">[$users, $orders,</text>
<text x="528" y="134" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200"> $total]</text>
<text x="528" y="162" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">in the order given</text>
<text x="8" y="250" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">In a component, every window waits with run(). There, prefer AsyncTask::all() with finished().</text>
</svg>
</div>
