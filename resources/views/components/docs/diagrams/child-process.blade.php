{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style> and <title>; colours are the site's classes. The
     dashed arrows are what is carried back to the app's PHP. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 316" width="100%" style="min-width: 560px; display: block" role="img" aria-label="The app's PHP starts the child process, any program under an alias, such as tail -f on the log. Each line of its output comes back to the app's PHP as an event, MessageReceived or ErrorReceived, for your listeners and each window's On handler. message() writes to its standard input. Output middleware may pick the lines first, and your app stops the process when it quits." data-diagram="child-process" xmlns="http://www.w3.org/2000/svg">
<rect x="8" y="30" width="250" height="240" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="8" y="30" width="250" height="240" rx="12" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="28" y="62" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The app's PHP</text>
<text x="28" y="88" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Your listeners, and</text>
<text x="28" y="110" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">each window's #[On]</text>
<rect x="462" y="30" width="250" height="240" rx="12" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="462" y="30" width="250" height="240" rx="12" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" stroke-dasharray="4 3" class="text-gray-500 dark:text-gray-400"/>
<text x="482" y="62" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">The child process</text>
<text x="482" y="88" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Any program, under</text>
<text x="482" y="110" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">an alias, such as</text>
<text x="482" y="134" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">tail -f laravel.log</text>
<text x="360" y="72" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">start([...], 'log')</text>
<path d="M258 80L453.0 80.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(462.0 80.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="360" y="132" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">each line of output</text>
<path d="M462 140L267.0 140.0" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 3" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(258.0 140.0) rotate(180.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="360" y="162" font-size="13.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">becomes an event:</text>
<text x="360" y="182" font-size="12.5" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" text-anchor="middle" fill="currentColor" class="text-gray-800 dark:text-gray-200">MessageReceived</text>
<text x="360" y="200" font-size="12.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">or ErrorReceived</text>
<text x="360" y="240" font-size="12.5" text-anchor="middle" fill="currentColor" class="text-gray-500 dark:text-gray-400">message() to its stdin</text>
<path d="M258 248L453.0 248.0" fill="none" stroke="currentColor" stroke-width="1.5" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(462.0 248.0) rotate(0.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="8" y="302" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">Output middleware may pick the lines first. Your app stops the process when it quits.</text>
</svg>
</div>
