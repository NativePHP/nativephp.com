<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DesktopBetaDocsLinksTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['torchlight.token' => 'test-token']);
        Http::fake([
            '*' => Http::response(['blocks' => []], 200),
        ]);
    }

    public function test_the_desktop_dropdown_and_the_footer_link_to_the_beta_docs(): void
    {
        $content = $this->get('/docs/desktop/2/getting-started/introduction')
            ->assertOk()
            ->assertSee('Documentation (v3 beta)')
            ->getContent();

        // The dropdown, the footer and the sneak preview banner on this page.
        $this->assertSame(3, substr_count($content, 'href="/docs/desktop/3/getting-started/introduction"'));
    }

    public function test_the_v2_introduction_shows_the_v3_sneak_preview(): void
    {
        $this->get('/docs/desktop/2/getting-started/introduction')
            ->assertOk()
            ->assertSee('Sneak preview: SuperNative Desktop v3');
    }

    public function test_the_beta_links_go_once_the_version_is_no_longer_a_prerelease(): void
    {
        config(['docs.prerelease_versions.desktop' => []]);

        $this->get('/docs/desktop/2/getting-started/introduction')
            ->assertOk()
            ->assertDontSee('Documentation (v3 beta)')
            ->assertDontSee('/docs/desktop/3/getting-started/introduction');
    }
}
