<?php

namespace Tests\Feature;

use App\Features\ShowPlugins;
use App\Models\Plugin;
use App\Support\CommonMark\CommonMark;
use App\Support\UntrustedHtml;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Laravel\Pennant\Feature;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UntrustedHtmlTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A code block as Torchlight and our copy button left it in the READMEs
     * that were stored before repository HTML was filtered.
     */
    private const STORED_CODE_BLOCK = <<<'HTML'
        <div x-data="codeBlock" class="torchlight-with-copy relative md:rounded-md">
            <div class="flex space-x items-center absolute top-0 right-0">
                <div x-show="showMessage" x-transition class="py-1">Copied!</div>
                <button type="button" title="Copy to clipboard" @click.prevent="copyToClipboard"><svg></svg></button>
            </div>
            <pre><code data-theme="material-theme-palenight" data-lang="php" class='torchlight' style='background-color: #292D3E; --theme-selection-background: #00000080;'><!-- Syntax highlighted by torchlight.dev --><div class='line'><span style="color: #82AAFF;">getPhoto</span></div><div aria-hidden='true' hidden tabindex='-1' style='display: none;' class='torchlight-copy-target'>getPhoto</div></code></pre>
        </div>
        HTML;

    protected function setUp(): void
    {
        parent::setUp();

        config(['torchlight.token' => 'test-token']);

        Http::fake(['api.torchlight.dev/*' => fn (Request $request) => Http::response([
            'blocks' => array_map(fn (array $block): array => [
                'id' => $block['id'],
                'classes' => 'torchlight',
                'styles' => 'background-color: #292D3E;',
                'attrs' => ['data-theme' => $block['theme'], 'data-lang' => $block['language']],
                'highlighted' => '<div class="line"><span style="color: #82AAFF;">'.e($block['code']).'</span></div>'
                    ."<div aria-hidden='true' hidden tabindex='-1' style='display: none;' class='torchlight-copy-target'>".e($block['code']).'</div>',
                'wrapped' => 'wrapped',
            ], $request['blocks']),
        ])]);
    }

    private function assertHasOneFormattedCodeBlock(string $html): void
    {
        $this->assertMatchesRegularExpression('/<code class="torchlight" style="background-color: #292D3E;[^"]*">/', $html);
        $this->assertStringContainsString('<span style="color: #82AAFF;">getPhoto</span>', $html);
        $this->assertStringContainsString('<div hidden class="torchlight-copy-target">getPhoto</div>', $html);
        $this->assertSame(1, substr_count($html, 'x-data="codeBlock"'));
        $this->assertSame(1, substr_count($html, 'Copied!'));
        $this->assertSame(1, substr_count($html, '@click.prevent="copyToClipboard"'));
    }

    public function test_stored_code_blocks_keep_their_colours_and_copy_button(): void
    {
        $this->assertHasOneFormattedCodeBlock(UntrustedHtml::sanitize(self::STORED_CODE_BLOCK));
    }

    public function test_code_in_untrusted_markdown_is_highlighted(): void
    {
        $html = CommonMark::convertUntrustedToHtml("```php\ngetPhoto\n```");

        $this->assertHasOneFormattedCodeBlock($html);
        $this->assertSame($html, UntrustedHtml::sanitize($html));
    }

    public function test_the_plugin_page_shows_formatted_code(): void
    {
        Feature::define(ShowPlugins::class, true);

        $plugin = Plugin::factory()->approved()->create(['readme_html' => self::STORED_CODE_BLOCK]);

        $page = $this->get(route('plugins.show', $plugin->routeParams()))->assertOk()->getContent();

        $this->assertStringContainsString('<span style="color: #82AAFF;">getPhoto</span>', $page);
        $this->assertStringContainsString('<div hidden class="torchlight-copy-target">getPhoto</div>', $page);
    }

    public function test_alerts_keep_their_icon(): void
    {
        $html = CommonMark::convertUntrustedToHtml("> [!WARNING]\n> Careful.");

        $this->assertMatchesRegularExpression('/<p class="markdown-alert-title"><svg.*<\/svg> Warning<\/p>/', $html);
        $this->assertSame($html, UntrustedHtml::sanitize($html));
    }

    public function test_task_lists_keep_their_checkboxes(): void
    {
        $html = CommonMark::convertUntrustedToHtml("- [x] iOS\n- [ ] Android");

        $this->assertStringContainsString('<input checked type="checkbox" disabled /> iOS', $html);
        $this->assertStringContainsString('<input type="checkbox" disabled /> Android', $html);
    }

    public function test_an_input_can_only_ever_be_a_disabled_checkbox(): void
    {
        $this->assertSame(
            '<input type="checkbox" disabled />',
            UntrustedHtml::sanitize('<input type="password" name="password" placeholder="Password">')
        );
    }

    public function test_untrusted_markdown_cannot_load_files_from_the_server(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'untrusted');
        file_put_contents($file, 'contents-of-a-private-file');

        try {
            $html = CommonMark::convertUntrustedToHtml("```\n<<<{$file}\n```\n\n    <<<{$file}");
        } finally {
            unlink($file);
        }

        $this->assertStringContainsString("<<<{$file}", html_entity_decode($html));
        $this->assertStringNotContainsString('contents-of-a-private-file', $html);
        Http::assertNotSent(fn (Request $request): bool => str_contains($request->body(), 'contents-of-a-private-file'));
    }

    public function test_untrusted_markdown_cannot_inject_markup_through_the_theme(): void
    {
        $html = CommonMark::convertUntrustedToHtml("```php theme:x\"><b>injected\ngetPhoto\n```");

        $this->assertStringNotContainsString('injected', $html);
        Http::assertSent(fn (Request $request): bool => $request['blocks'][0]['theme'] === config('torchlight.theme'));
    }

    public function test_untrusted_markdown_never_runs_blade(): void
    {
        $html = CommonMark::convertUntrustedToHtml('Total {{ 6 * 7 }} {!! 6 * 7 !!} @php echo 6 * 7; @endphp');

        $this->assertStringContainsString('Total {{ 6 * 7 }} {!! 6 * 7 !!} @php echo 6 * 7; @endphp', html_entity_decode($html));
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function unsafeHtmlProvider(): array
    {
        return [
            'alpine component' => ['<div x-data="{ a: 1 }">Text</div>', 'x-data'],
            'alpine initialiser' => ['<div x-init="alert(1)">Text</div>', 'x-init'],
            'event handler' => ['<img src="https://example.com/a.png" onerror="alert(1)">Text', 'onerror'],
            'fake copy button' => ['<div x-data="codeBlock" class="torchlight-with-copy"><pre><code onclick="alert(1)">Text</code></pre></div>', 'onclick'],
            'button' => ['<button @click="alert(1)">Click</button>Text', 'button'],
            'positioned element' => ['<div style="position: fixed; inset: 0;">Text</div>', 'style'],
            'remote background' => ['<span style="background-color: url(https://example.com/a.png)">Text</span>', 'style'],
            'escaped property' => ['<span style="color: #fff}body{display:none">Text</span>', 'style'],
        ];
    }

    #[DataProvider('unsafeHtmlProvider')]
    public function test_unsafe_html_is_dropped(string $html, string $dropped): void
    {
        $sanitized = UntrustedHtml::sanitize($html);

        $this->assertStringContainsString('Text', $sanitized);
        $this->assertStringNotContainsString($dropped, $sanitized);
    }

    public function test_only_colour_and_text_styles_are_kept(): void
    {
        $this->assertSame(
            '<span style="color: #fff; font-style: italic;">Text</span>',
            UntrustedHtml::sanitize('<span style="color:#fff; position: fixed; font-style: italic; font-weight">Text</span>')
        );
    }
}
