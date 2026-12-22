{{-- One HTML block with no blank lines, so Markdown leaves it alone. It
     escapes <style>, so the dot rides the site's spin keyframes, via
     motion-safe:animate-bounce-x's variable, still if asked. --}}
<div class="not-prose my-10 overflow-x-auto">
<svg viewBox="0 0 720 400" width="100%" style="min-width: 560px; display: block" role="img" aria-label="A component's cycle. The Blade view renders to a tree of elements. The Mac draws only what changed, as native views on screen. A click runs your component's method, which changes its state, and the component renders again." data-diagram="component-cycle" xmlns="http://www.w3.org/2000/svg">
<circle cx="360" cy="200" r="140" fill="none" stroke="currentColor" stroke-width="1.5" class="text-gray-400 dark:text-gray-500"/>
<g class="motion-safe:animate-bounce-x" style="--animate-bounce-x: spin 9s linear infinite; transform-origin: 360px 200px"><circle cx="360" cy="60" r="5" fill="currentColor" class="text-violet-600 dark:text-violet-300"/></g>
<rect x="225" y="18" width="270" height="84" rx="14" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="225" y="18" width="270" height="84" rx="14" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="245" y="44" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Blade view</text>
<text x="245" y="68" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">&lt;native:column&gt;</text>
<text x="257" y="87" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">&lt;native:button <tspan class="text-violet-600 dark:text-violet-300">&#64;press="save"</tspan>&gt;</text>
<rect x="405" y="150" width="190" height="100" rx="14" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="405" y="150" width="190" height="100" rx="14" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="421" y="174" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Element tree</text>
<path d="M433 199V235.5M433 212.5H445M433 235.5H445" fill="none" stroke="currentColor" stroke-width="1.2" class="text-gray-400 dark:text-gray-500"/>
<rect x="421" y="181" width="62" height="17" rx="6" fill="currentColor" fill-opacity=".06" stroke="currentColor" stroke-opacity=".3" class="text-gray-500 dark:text-gray-400"/>
<text x="429" y="193.5" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">column</text>
<rect x="445" y="204" width="46" height="17" rx="6" fill="currentColor" fill-opacity=".06" stroke="currentColor" stroke-opacity=".3" class="text-gray-500 dark:text-gray-400"/>
<text x="453" y="216.5" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">text</text>
<rect x="445" y="227" width="62" height="17" rx="6" fill="currentColor" fill-opacity=".06" stroke="currentColor" stroke-opacity=".3" class="text-gray-500 dark:text-gray-400"/>
<text x="453" y="239.5" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-800 dark:text-gray-200">button</text>
<rect x="225" y="290" width="270" height="100" rx="14" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="225" y="290" width="270" height="100" rx="14" fill="currentColor" fill-opacity=".07" stroke="currentColor" stroke-opacity=".5" class="text-violet-500 dark:text-violet-400"/>
<text x="245" y="316" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">On screen</text>
<text x="332" y="316" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">native views</text>
<rect x="245" y="326" width="230" height="54" rx="7" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="245" y="326" width="230" height="54" rx="7" fill="currentColor" fill-opacity=".06" stroke="currentColor" stroke-opacity=".3" class="text-gray-500 dark:text-gray-400"/>
<g class="text-gray-400 dark:text-gray-500" fill="currentColor"><circle cx="255" cy="335" r="2.4"/><circle cx="262.5" cy="335" r="2.4"/><circle cx="270" cy="335" r="2.4"/></g>
<g class="motion-safe:animate-bounce-x" style="--animate-bounce-x: pulse 2.4s ease-in-out infinite"><rect x="256" y="346" width="110" height="8" rx="4" fill="currentColor" class="text-violet-600 dark:text-violet-300"/></g>
<rect x="256" y="362" width="54" height="11" rx="5.5" fill="currentColor" fill-opacity=".22" class="text-gray-500 dark:text-gray-400"/>
<rect x="125" y="150" width="190" height="100" rx="14" fill="currentColor" class="text-white dark:text-slate-900"/>
<rect x="125" y="150" width="190" height="100" rx="14" fill="currentColor" fill-opacity=".045" stroke="currentColor" stroke-opacity=".32" class="text-gray-500 dark:text-gray-400"/>
<text x="141" y="174" font-size="16" font-weight="600" fill="currentColor" class="text-gray-800 dark:text-gray-200">Your method runs</text>
<text x="141" y="202" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">function save()</text>
<text x="141" y="220" font-size="12" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" fill="currentColor" class="text-gray-500 dark:text-gray-400">{ $this-&gt;saved++; }</text>
<path transform="translate(490.8 150.0) rotate(69.1)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(467.2 290.0) rotate(130.0)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(229.2 250.0) rotate(-110.9)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<path transform="translate(260.0 102.0) rotate(-45.6)" d="M0 0l-9-5v10z" fill="currentColor" class="text-violet-600 dark:text-violet-300"/>
<text x="512" y="118" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">renders</text>
<text x="512" y="282" font-size="13.5" fill="currentColor" class="text-gray-500 dark:text-gray-400">only what changed is drawn</text>
<text x="208" y="282" font-size="13.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">a click</text>
<text x="208" y="118" font-size="13.5" text-anchor="end" fill="currentColor" class="text-gray-500 dark:text-gray-400">renders again</text>
</svg>
</div>
