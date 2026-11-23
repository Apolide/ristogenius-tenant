<?php

namespace Tests\Feature;

use App\Mail\PublicContactReceived;
use App\Models\PublicContactSubmission;
use App\Services\TurnstileService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_is_available_in_every_public_language(): void
    {
        foreach (['it', 'en', 'de', 'gr'] as $locale) {
            $this->get("/{$locale}/contact")
                ->assertOk()
                ->assertSee('info@ristora.app');
        }
    }

    public function test_turnstile_widget_is_wired_to_contact_and_login_actions(): void
    {
        $this->enableTurnstile();

        $this->get('/en/contact')
            ->assertOk()
            ->assertSee('data-sitekey="test-site-key"', false)
            ->assertSee('data-action="contact"', false);
        $this->get('/login')
            ->assertOk()
            ->assertSee('const routeAction', false);
        $this->assertSame('login', app(TurnstileService::class)->actionForRoute('login'));
    }

    public function test_contact_is_stored_and_emailed_after_turnstile_verification(): void
    {
        $this->enableTurnstile();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => true,
                'hostname' => 'ristora.app',
                'action' => 'contact',
            ]),
        ]);
        Mail::fake();

        $response = $this->post('/en/contact', $this->validPayload());

        $response->assertRedirect('/en/contact');
        $this->assertDatabaseHas('public_contact_submissions', [
            'locale' => 'en',
            'email' => 'guest@example.com',
            'subject' => 'Product information',
        ]);
        Mail::assertSent(PublicContactReceived::class, function (PublicContactReceived $mail): bool {
            return $mail->hasTo('info@ristora.app')
                && $mail->submission->email === 'guest@example.com';
        });
        $this->assertNotNull(PublicContactSubmission::firstOrFail()->emailed_at);
        Http::assertSent(fn ($request): bool => $request['secret'] === 'test-secret'
            && $request['response'] === 'valid-token');
    }

    public function test_invalid_turnstile_response_prevents_contact_submission(): void
    {
        $this->enableTurnstile();
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ]),
        ]);
        Mail::fake();

        $this->from('/en/contact')->post('/en/contact', $this->validPayload())
            ->assertRedirect('/en/contact')
            ->assertSessionHasErrors('turnstile');

        $this->assertDatabaseCount('public_contact_submissions', 0);
        Mail::assertNothingSent();
    }

    private function enableTurnstile(): void
    {
        config([
            'services.turnstile.enabled' => true,
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret',
            'services.turnstile.hostnames' => ['ristora.app'],
            'public_contact.recipient' => 'info@ristora.app',
        ]);
    }

    private function validPayload(): array
    {
        return [
            'name' => 'Example Guest',
            'email' => 'guest@example.com',
            'phone' => '+39 333 1234567',
            'company' => 'Example Restaurant',
            'subject' => 'Product information',
            'message' => 'I would like more information about Ristora.',
            'privacy' => '1',
            'website' => '',
            'cf-turnstile-response' => 'valid-token',
        ];
    }
}
