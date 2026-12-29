<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function terms_of_service_covers_bifrost(): void
    {
        $this->get('/terms-of-service')
            ->assertOk()
            ->assertSee('bifrost.nativephp.com')
            ->assertSee('id="bifrost"', false)
            ->assertSee('Acting on Your Behalf')
            ->assertSee('Plans, Build Credits and Limits')
            ->assertSee('Bifrost Subscriptions and Build Credits');
    }

    #[Test]
    public function privacy_policy_covers_bifrost(): void
    {
        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('bifrost.nativephp.com')
            ->assertSee('id="bifrost"', false)
            ->assertSee('Signing credentials and store access')
            ->assertSee('Anthropic')
            ->assertSee('How Long We Keep It');
    }

    #[Test]
    public function terms_link_to_the_bifrost_section_of_the_privacy_policy(): void
    {
        $this->get('/terms-of-service')
            ->assertOk()
            ->assertSee('href="'.route('privacy-policy').'#bifrost"', false);
    }

    #[Test]
    public function legal_pages_have_their_own_page_titles(): void
    {
        $this->get('/terms-of-service')
            ->assertOk()
            ->assertSee('<title>Terms of Service - NativePHP</title>', false);

        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('<title>Privacy Policy - NativePHP</title>', false);
    }
}
