{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. Violet
     fill is the app's PHP, dashes are outside it, violet text a thread. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 244" width="100%" style="min-width: 560px; display: block" role="img" aria-label="Concurrency::run() runs its closures side by side, each as an async task on a task worker thread inside your app, and gives back what each returned, in the order given. Called from a component, on the main thread, every window waits for it. Called from a job or a child process, only that job or child waits." data-diagram="concurrency" xmlns="http://www.w3.org/2000/svg">
<text x="8" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">THE CALLER</text>
<rect x="8" y="48" width="224" height="76" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="48" width="224" height="76" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="24" y="70" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">From a component</text>
<text x="24" y="90" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread</text>
<text x="24" y="110" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">every window waits</text>
<rect x="8" y="148" width="224" height="76" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="148" width="224" height="76" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="179" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">From a job or a child</text>
<text x="24" y="201" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">only it waits</text>
<rect x="264" y="8" width="252" height="228" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="284" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">TASK WORKER THREADS</text>
<rect x="284" y="78" width="212" height="46" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="284" y="78" width="212" height="46" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="300" y="106" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">fn () =&gt; User::count()</text>
<rect x="284" y="148" width="212" height="46" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="284" y="148" width="212" height="46" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="300" y="176" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">fn () =&gt; Order::count()</text>
<path d="M232 86L258.4 119.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(264.0 126.0) rotate(51.3)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M232 186L258.4 153.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(264.0 146.0) rotate(-51.3)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M496 101L539.8 120.4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(548.0 124.0) rotate(23.9)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M496 171L539.8 151.6" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(548.0 148.0) rotate(-23.9)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="548" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">WHAT IT GIVES BACK</text>
<rect x="548" y="48" width="164" height="176" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="548" y="48" width="164" height="176" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="564" y="120" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">[$users,</text>
<text x="572" y="140" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">$orders]</text>
<text x="564" y="168" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">in the order given</text>
</svg>
</div>
