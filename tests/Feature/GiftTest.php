<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Goal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GiftTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.pix.key' => 'noivos@example.com',
            'services.pix.name' => 'Lucas Morales',
            'services.pix.city' => 'Mogi das Cruzes',
        ]);
    }

    public function test_storing_a_pix_gift_creates_a_pending_donation_and_redirects_to_the_pix_page(): void
    {
        $goal = Goal::factory()->create();

        $response = $this->post("/presentes/{$goal->id}/pix", [
            'donor_name' => 'Tia Cida',
            'message' => 'Felicidades!',
            'amount_cents' => 15000,
        ]);

        $donation = Donation::sole();
        $this->assertNull($donation->paid_at);
        $this->assertSame(15000, $donation->amount_cents);
        $response->assertRedirect(URL::signedRoute('donations.pix', $donation));
    }

    public function test_pix_gift_requires_a_name_and_at_least_one_real(): void
    {
        $goal = Goal::factory()->create();

        $this->post("/presentes/{$goal->id}/pix", ['donor_name' => '', 'amount_cents' => 50])
            ->assertSessionHasErrors(['donor_name', 'amount_cents']);

        $this->assertSame(0, Donation::count());
    }

    public function test_pix_page_shows_the_br_code_only_with_a_valid_signature(): void
    {
        $donation = Donation::factory()->create(['amount_cents' => 15000, 'paid_at' => null]);

        $this->get("/contribuicoes/{$donation->id}/pix")->assertForbidden();

        $this->get(URL::signedRoute('donations.pix', $donation))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Pix')
                ->where('amountCents', 15000)
                ->where('payload', $donation->pixPayload())
            );
    }

    public function test_pix_payload_follows_the_br_code_format(): void
    {
        $donation = Donation::factory()->create(['id' => 42, 'amount_cents' => 15050]);

        $this->assertSame(
            '00020126400014br.gov.bcb.pix0118noivos@example.com52040000530398654061'
            .'50.505802BR5913LUCAS MORALES6015MOGI DAS CRUZES6214'
            .'0510PRESENTE426304'.substr($donation->pixPayload(), -4),
            $donation->pixPayload(),
        );
    }

    public function test_donor_can_allow_the_message_on_the_wall(): void
    {
        $goal = Goal::factory()->create();

        $this->post("/presentes/{$goal->id}/pix", [
            'donor_name' => 'Tia Cida',
            'message' => 'Felicidades!',
            'show_on_wall' => true,
            'amount_cents' => 5000,
        ]);

        $this->assertTrue(Donation::sole()->show_on_wall);
    }
}
