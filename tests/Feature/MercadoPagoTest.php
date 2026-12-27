<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Goal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MercadoPagoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.mercadopago.access_token' => 'TEST-token']);
    }

    public function test_checkout_creates_a_pending_card_donation_and_redirects_to_mercado_pago(): void
    {
        Http::fake([
            'api.mercadopago.com/checkout/preferences' => Http::response(['init_point' => 'https://www.mercadopago.com.br/checkout/v1/redirect?pref_id=abc']),
        ]);
        $goal = Goal::factory()->create(['title' => 'Pizza de domingo']);

        $this->post("/presentes/{$goal->id}/cartao", ['donor_name' => 'Tio João', 'amount_cents' => 12050], ['X-Inertia' => 'true'])
            ->assertStatus(409)
            ->assertHeader('X-Inertia-Location', 'https://www.mercadopago.com.br/checkout/v1/redirect?pref_id=abc');

        $donation = Donation::sole();
        $this->assertSame('card', $donation->payment_method);
        $this->assertNull($donation->paid_at);
        Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer TEST-token')
            && $request['items'][0]['title'] === 'Presente: Pizza de domingo'
            && $request['items'][0]['unit_price'] === 120.5
            && $request['external_reference'] === (string) $donation->id
            && ! isset($request['auto_return'], $request['notification_url']));
    }

    public function test_checkout_asks_for_auto_return_and_notifications_on_a_public_https_url(): void
    {
        config(['app.url' => 'https://alanaelucas.com.br']);
        Http::fake(['api.mercadopago.com/*' => Http::response(['init_point' => 'https://www.mercadopago.com.br/checkout'])]);
        $goal = Goal::factory()->create();

        $this->post("/presentes/{$goal->id}/cartao", ['donor_name' => 'Tio João', 'amount_cents' => 5000], ['X-Inertia' => 'true']);

        Http::assertSent(fn (Request $request) => $request['auto_return'] === 'approved'
            && str_ends_with($request['notification_url'], '/webhooks/mercado-pago'));
    }

    public function test_checkout_goes_back_with_an_error_when_mercado_pago_fails(): void
    {
        Http::fake(['api.mercadopago.com/*' => Http::response([], 500)]);
        $goal = Goal::factory()->create();

        $this->from("/presentes/{$goal->id}")
            ->post("/presentes/{$goal->id}/cartao", ['donor_name' => 'Tio João', 'amount_cents' => 5000])
            ->assertRedirect("/presentes/{$goal->id}")
            ->assertSessionHasErrors('payment');
    }

    public function test_webhook_marks_the_donation_paid_when_the_payment_is_approved(): void
    {
        $donation = Donation::factory()->create(['payment_method' => 'card', 'paid_at' => null]);
        Http::fake([
            'api.mercadopago.com/v1/payments/987' => Http::response(['status' => 'approved', 'external_reference' => (string) $donation->id]),
        ]);

        $this->postJson('/webhooks/mercado-pago', ['type' => 'payment', 'data' => ['id' => '987']])->assertNoContent();

        $donation->refresh();
        $this->assertNotNull($donation->paid_at);
        $this->assertSame('987', $donation->external_id);
    }

    public function test_webhook_ignores_payments_that_are_not_approved(): void
    {
        $donation = Donation::factory()->create(['payment_method' => 'card', 'paid_at' => null]);
        Http::fake([
            'api.mercadopago.com/v1/payments/987' => Http::response(['status' => 'rejected', 'external_reference' => (string) $donation->id]),
        ]);

        $this->postJson('/webhooks/mercado-pago', ['type' => 'payment', 'data' => ['id' => '987']])->assertNoContent();

        $this->assertNull($donation->refresh()->paid_at);
    }

    public function test_webhook_never_marks_pix_donations_paid(): void
    {
        $donation = Donation::factory()->create(['payment_method' => 'pix', 'paid_at' => null]);
        Http::fake([
            'api.mercadopago.com/v1/payments/987' => Http::response(['status' => 'approved', 'external_reference' => (string) $donation->id]),
        ]);

        $this->postJson('/webhooks/mercado-pago', ['type' => 'payment', 'data' => ['id' => '987']]);

        $this->assertNull($donation->refresh()->paid_at);
    }

    public function test_return_page_confirms_an_approved_payment(): void
    {
        $donation = Donation::factory()->create(['payment_method' => 'card', 'donor_name' => 'Tio João', 'paid_at' => null]);
        Http::fake([
            'api.mercadopago.com/v1/payments/555' => Http::response(['status' => 'approved', 'external_reference' => (string) $donation->id]),
        ]);

        $this->get('/presentes/cartao/retorno?payment_id=555&status=approved')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('CardReturn')
                ->where('status', 'approved')
                ->where('donorName', 'Tio João')
            );

        $this->assertNotNull($donation->refresh()->paid_at);
    }

    public function test_return_page_does_not_trust_the_status_in_the_url(): void
    {
        Http::fake(['api.mercadopago.com/*' => Http::response([], 404)]);

        $this->get('/presentes/cartao/retorno?payment_id=1&status=approved')
            ->assertInertia(fn (Assert $page) => $page->where('status', 'pending'));
    }
}
