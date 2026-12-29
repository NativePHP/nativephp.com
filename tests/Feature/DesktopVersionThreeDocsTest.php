<?php

namespace Tests\Feature;

use App\Http\Controllers\ShowDocumentationController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DesktopVersionThreeDocsTest extends TestCase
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

    public function test_every_getting_started_and_basics_page_renders(): void
    {
        foreach (glob(resource_path('views/docs/desktop/3/{getting-started,the-basics}/*.md'), GLOB_BRACE) as $file) {
            if (basename($file) === '_index.md') {
                continue;
            }

            $page = basename(dirname($file)).'/'.basename($file, '.md');

            $this->get("/docs/desktop/3/{$page}")->assertOk();
        }
    }

    public function test_a_v3_page_is_labelled_beta_and_points_at_the_stable_version(): void
    {
        $this->get('/docs/desktop/3/getting-started/introduction')
            ->assertOk()
            ->assertSee('pre-release documentation')
            ->assertSee('Version 3.x (beta)')
            ->assertSee('/docs/desktop/2/getting-started/introduction');
    }

    public function test_a_v3_page_names_itself_as_canonical(): void
    {
        $this->get('/docs/desktop/3/getting-started/beta-status')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/docs/desktop/3/getting-started/beta-status').'"', false);
    }

    public function test_the_beta_notice_maps_a_renamed_page_to_its_v2_page(): void
    {
        $this->get('/docs/desktop/3/getting-started/beta-status')
            ->assertOk()
            ->assertSee('/docs/desktop/2/getting-started/status');
    }

    public function test_a_v2_slug_on_v3_redirects_to_its_v3_page(): void
    {
        $this->get('/docs/desktop/3/getting-started/status')
            ->assertRedirect('/docs/desktop/3/getting-started/beta-status');
    }

    public function test_the_tailwind_page_renders_each_preview_as_one_block_of_html(): void
    {
        $content = $this->get('/docs/desktop/3/layout/tailwind')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<h1[^>]*>\s*Tailwind\s*<\/h1>/', $content);

        preg_match_all('/<figure[^>]*data-preview="([a-z-]+)".*?<\/figure>/s', $content, $previews);

        $this->assertSame([
            'position', 'object-fit', 'justify', 'wrap', 'padding', 'tracking',
            'gradients', 'borders', 'shadows', 'breakpoints',
        ], $previews[1]);

        // A blank line in a preview would end Markdown's HTML block,
        // and the rest of the preview would turn into paragraphs,
        // so every preview has to render as one block of HTML.
        foreach ($previews[0] as $preview) {
            $this->assertStringNotContainsString('<p>', $preview);
        }
    }

    public function test_the_old_plugins_slug_redirects_to_the_plugins_section(): void
    {
        $this->get('/docs/desktop/3/digging-deeper/plugins')
            ->assertRedirect('/docs/desktop/3/plugins/introduction');
    }

    public function test_the_core_plugins_subsection_starts_open(): void
    {
        $controller = app(ShowDocumentationController::class);
        $navigation = (fn () => $this->getNavigation('desktop', '3'))->call($controller);

        $plugins = collect($navigation)->firstWhere('title', 'Plugins');
        $core = collect($plugins['children'])->firstWhere('title', 'Core Plugins');

        $this->assertTrue($core['open']);
    }

    public function test_the_plugins_section_pages_render(): void
    {
        foreach (['plugins/introduction', 'plugins/building-plugins', 'plugins/core/calendar', 'plugins/core/spreadsheet', 'plugins/core/node-runtime', 'plugins/core/network', 'plugins/core/camera', 'plugins/core/microphone', 'data/bundled-files'] as $page) {
            $this->get("/docs/desktop/3/{$page}")->assertOk();
        }
    }

    public function test_the_old_layout_classes_slug_redirects_to_the_tailwind_page(): void
    {
        $this->get('/docs/desktop/3/layout/layout-classes')
            ->assertRedirect('/docs/desktop/3/layout/tailwind');
    }

    public function test_unversioned_desktop_docs_still_go_to_v2(): void
    {
        $this->get('/docs/desktop')
            ->assertRedirect('/docs/desktop/2/getting-started/introduction');
    }
}
