<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Console\WebhookCommand;
use PHPUnit\Framework\Attributes\Test;
use Stripe\Service\WebhookEndpointService;
use Stripe\StripeClient;
use Stripe\WebhookEndpoint;
use Tests\TestCase;

class StripeWebhookRouteTest extends TestCase
{
    #[Test]
    public function stripe_webhook_route_is_registered()
    {
        $response = $this->post('/stripe/webhook');

        $this->assertNotEquals(404, $response->getStatusCode());
    }

    #[Test]
    public function stripe_webhook_route_is_excluded_from_csrf_verification()
    {
        $reflection = new \ReflectionClass(VerifyCsrfToken::class);
        $property = $reflection->getProperty('except');
        $exceptPaths = $property->getValue(resolve(VerifyCsrfToken::class));

        $this->assertContains('stripe/webhook', $exceptPaths);
    }

    #[Test]
    public function the_webhook_command_subscribes_to_the_invoice_paid_event(): void
    {
        $webhookEndpoints = $this->createMock(WebhookEndpointService::class);
        $webhookEndpoints->expects($this->once())
            ->method('create')
            ->with($this->callback(function (array $params): bool {
                $this->assertEqualsCanonicalizing(
                    [...WebhookCommand::DEFAULT_EVENTS, 'invoice.paid'],
                    $params['enabled_events'],
                );
                $this->assertSame(Cashier::STRIPE_VERSION, $params['api_version']);

                return true;
            }))
            ->willReturn(WebhookEndpoint::constructFrom(['id' => 'we_test']));

        $stripe = $this->createStub(StripeClient::class);
        $stripe->webhookEndpoints = $webhookEndpoints;

        $this->app->bind(StripeClient::class, fn () => $stripe);

        $this->artisan('cashier:webhook')->assertSuccessful();
    }
}
