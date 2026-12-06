{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     dashed arrows are what is carried back to the app's PHP. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 344" width="100%" style="min-width: 560px; display: block" role="img" aria-label="An event marked BroadcastsGlobally may be fired in a component, a job, a scheduled task, an async task or a PHP child process. Fired outside the app's PHP, it is sent there, and the code that fired it goes on at once. The app's PHP runs your listeners, then hands the event to the component of every open window, hidden ones included, which hears it with an On handler. An event without the marker stays in the PHP that fired it." data-diagram="broadcasting" xmlns="http://www.w3.org/2000/svg">
<text x="8" y="30" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">FIRED IN</text>
<rect x="8" y="44" width="188" height="38" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="44" width="188" height="38" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="68" font-size="13.5" fill="currentColor" class="text-gray-800 dark:text-gray-200">A component</text>
<path d="M196 63L242.6 94.9" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(250.0 100.0) rotate(34.4)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="8" y="92" width="188" height="38" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="92" width="188" height="38" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="116" font-size="13.5" fill="currentColor" class="text-gray-800 dark:text-gray-200">A job</text>
<path d="M196 111L241.2 120.6" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(250.0 122.5) rotate(12.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="8" y="140" width="188" height="38" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="140" width="188" height="38" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="164" font-size="13.5" fill="currentColor" class="text-gray-800 dark:text-gray-200">A scheduled task</text>
<path d="M196 159L241.3 147.3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(250.0 145.0) rotate(-14.5)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="8" y="188" width="188" height="38" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="188" width="188" height="38" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="212" font-size="13.5" fill="currentColor" class="text-gray-800 dark:text-gray-200">An async task</text>
<path d="M196 207L242.7 172.8" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(250.0 167.5) rotate(-36.2)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="8" y="236" width="188" height="38" rx="10" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="236" width="188" height="38" rx="10" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="24" y="260" font-size="13.5" fill="currentColor" class="text-gray-800 dark:text-gray-200">A PHP child process</text>
<path d="M196 255L244.2 196.9" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(250.0 190.0) rotate(-50.3)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="250" y="70" width="220" height="150" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="250" y="70" width="220" height="150" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="270" y="104" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="270" y="130" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Runs your listeners,</text>
<text x="270" y="152" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">then hands the event</text>
<text x="270" y="174" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">to every window</text>
<text x="522" y="30" font-size="12" font-weight="600" fill="currentColor" class="text-gray-500 dark:text-gray-400">EVERY OPEN WINDOW</text>
<rect x="522" y="56" width="190" height="60" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="522" y="56" width="190" height="60" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="538" y="81" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Main window</text>
<text x="538" y="101" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">#[On] handler</text>
<path d="M470 115L514.1 90.4" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(522.0 86.0) rotate(-29.1)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="522" y="128" width="190" height="60" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="522" y="128" width="190" height="60" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="538" y="153" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Settings window</text>
<text x="538" y="173" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">#[On] handler</text>
<path d="M470 145L513.3 155.8" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(522.0 158.0) rotate(14.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<rect x="522" y="200" width="190" height="60" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="522" y="200" width="190" height="60" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="538" y="225" font-size="14" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">A hidden window</text>
<text x="538" y="245" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">#[On] handler</text>
<path d="M470 175L515.8 223.5" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(522.0 230.0) rotate(46.6)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path d="M8 280H712" fill="none" stroke="currentColor" stroke-opacity=".25" class="text-gray-400 dark:text-gray-500"/>
<path d="M30 304L57.0 304.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(66.0 304.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="76" y="308" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Sent to the app's PHP. The code that fired it goes on at once.</text>
<text x="30" y="332" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">An event without the BroadcastsGlobally marker stays in the PHP that fired it.</text>
</svg>
</div>
