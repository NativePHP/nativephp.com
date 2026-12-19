<?php

namespace App\Support\GitHub;

/**
 * @property string $url
 * @property string $assets_url
 * @property string $upload_url
 * @property string $html_url
 * @property int $id
 * @property array $author
 * @property string $node_id
 * @property string $tag_name
 * @property string $target_commitish
 * @property string $name
 * @property bool $draft
 * @property bool $prerelease
 * @property string $created_at
 * @property string $published_at
 * @property array $assets
 * @property string $tarball_url
 * @property string $zipball_url
 * @property string $body
 * @property int $mentions_count
 */
class Release
{
    private bool $withUserLinks = true;

    private bool $convertLinks = true;

    public function __construct(
        private array $data
    ) {
        //
    }

    public function __get(string $name)
    {
        return $this->data[$name] ?? null;
    }

    public function __isset(string $name): bool
    {
        return isset($this->data[$name]);
    }

    public function getBodyForMarkdown(): string
    {
        $body = $this->body;

        // Convert bare URLs to Markdown links. Release bodies can already
        // contain Markdown links, so URLs preceded by "(" or "<" are left
        // alone — wrapping those again nests link syntax and the page ends
        // up rendering both the text and the URL. Closing ")" and "]" are
        // excluded from the URL so a link's own delimiters are never
        // swallowed into it.
        if ($this->convertLinks) {
            $body = preg_replace(
                '/(?<![(<])https?:\/\/[^\s)\]]+\/pull\/(\d+)/',
                '[#$1]($0)',
                $body
            );

            $body = preg_replace(
                '/(?<![(<])(https?:\/\/(?![^\s]+\/pull\/\d+)[^\s)\]]+)/',
                '[$1]($1)',
                $body
            );
        }

        // Change any @ tags to markdown links to GitHub, unless they are
        // already the text of a Markdown link or part of an email address.
        if ($this->withUserLinks) {
            $body = preg_replace(
                '/(?<![\w\[])@([a-zA-Z0-9](?:[a-zA-Z0-9-]*[a-zA-Z0-9])?)/',
                '[@$1](https://github.com/$1)',
                $body
            );
        }

        return preg_replace('/^#/m', '###', $body);
    }

    /**
     * The body for a docs page. Docs markdown is rendered through Blade, and
     * BladeMarkdownPreprocessor then runs the rendered text through Blade a
     * second time — so release notes that mention `@if` or `{{ $x }}` outside
     * code would be compiled as Blade. Escape them so Blade prints them as
     * written. Code spans and fences are left alone: the preprocessor keeps
     * those away from Blade, so an escape there would show.
     */
    public function getBodyForDocs(): string
    {
        $code = [];

        // The same fence and code-span patterns the preprocessor extracts.
        $body = preg_replace_callback(
            ['/^(`{3,}|~{3,})([^\n]*)\n(.*?)\n\1/ms', '/`[^`]+`/'],
            function (array $matches) use (&$code): string {
                $code[] = $matches[0];

                return "\0".(count($code) - 1)."\0";
            },
            $this->getBodyForMarkdown(),
        );

        $body = preg_replace(
            ['/(?<![\w@])@(?=\w)/', '/(?<!@)(\{\{|\{!!)/'],
            ['@@', '@$1'],
            $body,
        );

        return preg_replace_callback('/\0(\d+)\0/', fn (array $matches): string => $code[$matches[1]], $body);
    }

    public function withoutUserLinks(bool $withoutUserLinks = true): static
    {
        $this->withUserLinks = ! $withoutUserLinks;

        return $this;
    }

    public function withoutLinkConversion(bool $convertLinks = true): static
    {
        $this->convertLinks = ! $convertLinks;

        return $this;
    }
}
