<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\Visitor\AttributeSanitizer\AttributeSanitizerInterface;

/**
 * Reduces a style attribute to the declarations Torchlight colours code with.
 */
class InlineStyleSanitizer implements AttributeSanitizerInterface
{
    protected const HEX_COLOR = '/^#[0-9a-f]{3,8}$/i';

    /**
     * @var array<string, string>
     */
    protected const ALLOWED_DECLARATIONS = [
        'color' => self::HEX_COLOR,
        'background-color' => self::HEX_COLOR,
        '--theme-selection-background' => self::HEX_COLOR,
        'font-style' => '/^italic$/',
        'font-weight' => '/^bold$/',
        'text-decoration' => '/^underline$/',
    ];

    public function getSupportedElements(): ?array
    {
        return null;
    }

    public function getSupportedAttributes(): ?array
    {
        return ['style'];
    }

    public function sanitizeAttribute(string $element, string $attribute, string $value, HtmlSanitizerConfig $config): ?string
    {
        $declarations = [];

        foreach (explode(';', $value) as $declaration) {
            [$property, $setting] = array_map('trim', explode(':', $declaration, 2)) + [1 => ''];

            $pattern = self::ALLOWED_DECLARATIONS[$property] ?? null;

            if ($pattern !== null && preg_match($pattern, $setting)) {
                $declarations[] = "{$property}: {$setting};";
            }
        }

        return $declarations === [] ? null : implode(' ', $declarations);
    }
}
