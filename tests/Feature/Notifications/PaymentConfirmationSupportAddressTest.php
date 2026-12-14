<?php

namespace Tests\Feature\Notifications;

use App\Models\User;
use App\Notifications\PurchaseReceipt;
use App\Notifications\UltraSubscriptionStarted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PaymentConfirmationSupportAddressTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{class-string}>
     */
    public static function notificationProvider(): array
    {
        return [
            'purchase receipt' => [PurchaseReceipt::class],
            'ultra subscription started' => [UltraSubscriptionStarted::class],
        ];
    }

    #[Test]
    #[DataProvider('notificationProvider')]
    public function it_replies_to_the_support_address(string $notificationClass): void
    {
        config(['mail.support_address' => 'help@example.com']);

        $mail = $this->mailFor($notificationClass);

        $this->assertSame([['help@example.com', 'NativePHP Support']], $mail->replyTo);
    }

    #[Test]
    #[DataProvider('notificationProvider')]
    public function it_tells_customers_to_email_the_support_address(string $notificationClass): void
    {
        config(['mail.support_address' => 'help@example.com']);

        $lines = implode(' ', $this->mailFor($notificationClass)->outroLines);

        $this->assertStringContainsString('email us at help@example.com', $lines);
        $this->assertStringNotContainsString('reply to this email', $lines);
    }

    /**
     * @param  class-string  $notificationClass
     */
    private function mailFor(string $notificationClass): MailMessage
    {
        return (new $notificationClass)->toMail(User::factory()->create());
    }
}
