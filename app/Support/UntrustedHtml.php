<?php

namespace App\Support;

use App\Extensions\TorchlightWithCopyExtension;
use App\Support\CommonMark\AlertBlockQuoteRenderer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Makes HTML that came from someone else, such as a plugin's README or a
 * customer's support message, safe to print on our pages.
 */
class UntrustedHtml
{
    /**
     * Copy buttons and alert icons are ours, but need attributes and elements that
     * can't be allowed in someone else's HTML. So they're left out of what gets
     * through the filter, and fresh ones are added afterwards.
     */
    public static function sanitize(string $html): string
    {
        $html = (new HtmlSanitizer(static::config()))->sanitize(static::withoutCopyButtons($html));

        return AlertBlockQuoteRenderer::withIcons(static::withCopyButtons($html));
    }

    protected static function withoutCopyButtons(string $html): string
    {
        return preg_replace(
            '#[ ]*<div x-data="codeBlock" class="torchlight-with-copy[^"]*">.*?(<pre>.*?</pre>)\s*</div>#s',
            '$1',
            $html
        ) ?? $html;
    }

    protected static function withCopyButtons(string $html): string
    {
        return preg_replace_callback(
            '#<pre><code class="torchlight[ "].*?</pre>#s',
            fn (array $matches): string => TorchlightWithCopyExtension::withCopyButton($matches[0]),
            $html
        ) ?? $html;
    }

    protected static function config(): HtmlSanitizerConfig
    {
        $config = (new HtmlSanitizerConfig)
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->allowLinkSchemes(['https', 'http', 'mailto'])
            ->allowMediaSchemes(['https', 'http'])
            ->withAttributeSanitizer(new InlineStyleSanitizer)
            ->withMaxInputLength(500000);

        foreach (['p', 'br', 'hr', 'strong', 'b', 'em', 'i', 'del', 's', 'blockquote', 'ul', 'li', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'pre', 'kbd', 'details', 'summary', 'dl', 'dt', 'dd', 'sup', 'sub'] as $element) {
            $config = $config->allowElement($element, ['class']);
        }

        foreach (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $element) {
            $config = $config->allowElement($element, ['id']);
        }

        return $config
            ->allowElement('a', ['href', 'title', 'class'])
            ->allowElement('img', ['src', 'alt', 'title', 'width', 'height'])
            ->allowElement('code', ['class', 'style'])
            ->allowElement('div', ['class', 'style', 'hidden'])
            ->allowElement('span', ['class', 'style'])
            ->allowElement('ol', ['start'])
            ->allowElement('input', ['checked'])
            ->forceAttribute('input', 'type', 'checkbox')
            ->forceAttribute('input', 'disabled', '')
            ->allowElement('th', ['align', 'colspan', 'rowspan'])
            ->allowElement('td', ['align', 'colspan', 'rowspan']);
    }
}
