<?php

namespace App\Extensions;

use Torchlight\Commonmark\V2\TorchlightExtension;

/**
 * Highlights the code blocks in Markdown we didn't write.
 */
class UntrustedTorchlightExtension extends TorchlightExtension
{
    /**
     * Torchlight replaces a block that reads `<<<path` with the contents of that
     * file on our server, so the block is always taken as written here.
     */
    protected function getContent($node): string
    {
        return $this->getLiteralContent($node);
    }

    /**
     * Torchlight prints a block's own `theme:` into the page without escaping it.
     */
    protected function getTheme($node): ?string
    {
        return null;
    }
}
