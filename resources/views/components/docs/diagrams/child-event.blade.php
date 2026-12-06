{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     violet line under a name says which thread or process it is. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 372" width="100%" style="min-width: 560px; display: block" role="img" aria-label="A PHP child process is a process of its own. An event it fires that is marked BroadcastsGlobally, such as ImportFinished, is sent to your app, one process, and the child goes on at once. In the app's PHP, on the main thread that draws the windows, your listeners run first, then the On handlers in every window, and each window renders once. The child's own listeners for a marked event don't run. An unmarked event stays in the child, where the child's own listeners run. Events from one child reach the app in the order the child fired them." data-diagram="child-event" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="8" width="284" height="300" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" stroke-dasharray="5 4" class="text-gray-500 dark:text-gray-400"/>
<text x="28" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">A PHP CHILD PROCESS</text>
<rect x="28" y="44" width="244" height="66" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="44" width="244" height="66" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="70" font-size="13" font-weight="600" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">ImportFinished::dispatch()</text>
<text x="44" y="92" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">marked BroadcastsGlobally</text>
<rect x="28" y="192" width="244" height="76" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="28" y="192" width="244" height="76" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="44" y="218" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">An unmarked event</text>
<text x="44" y="240" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">stays here: the child's</text>
<text x="44" y="260" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">own listeners run</text>
<rect x="336" y="8" width="376" height="300" rx="18" fill="none" stroke="currentColor" stroke-opacity=".32" stroke-width="1.5" class="text-gray-500 dark:text-gray-400"/>
<text x="356" y="34" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">YOUR APP, ONE PROCESS</text>
<rect x="356" y="44" width="336" height="244" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="356" y="44" width="336" height="244" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="376" y="74" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="376" y="96" font-size="12.5" fill="currentColor" class="text-violet-600 dark:text-violet-300">on the main thread, which draws the windows</text>
<rect x="376" y="116" width="296" height="40" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="376" y="116" width="296" height="40" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="392" y="141" font-size="13.5" fill="currentColor" class="text-gray-800 dark:text-gray-200">1. Your listeners run</text>
<rect x="376" y="174" width="296" height="40" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="376" y="174" width="296" height="40" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="392" y="199" font-size="13.5" fill="currentColor" class="text-gray-800 dark:text-gray-200">2. #[On] handlers in every window</text>
<path d="M524 156L524.0 165.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(524.0 174.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="376" y="232" width="296" height="40" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="376" y="232" width="296" height="40" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="392" y="257" font-size="13.5" fill="currentColor" class="text-gray-800 dark:text-gray-200">3. Each window renders once</text>
<path d="M524 214L524.0 223.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(524.0 232.0) rotate(90.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M272 77L347.0 77.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(356.0 77.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="314" y="68" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">sent</text>
<text x="8" y="338" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">The child goes on at once, and its own listeners for a marked event don't run.</text>
<text x="8" y="360" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Events from one child reach the app in the order the child fired them.</text>
</svg>
</div>
