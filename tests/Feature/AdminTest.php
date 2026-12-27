<?php

namespace Tests\Feature;

use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.admin.password' => 'segredo']);
    }

    public function test_admin_pages_require_login(): void
    {
        $donation = Donation::factory()->create(['payment_method' => 'pix', 'paid_at' => null]);

        $this->get('/admin')->assertRedirect('/admin/entrar');
        $this->post("/admin/contribuicoes/{$donation->id}/confirmar")->assertRedirect('/admin/entrar');

        $this->assertNull($donation->refresh()->paid_at);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->post('/admin/entrar', ['password' => 'errada'])->assertSessionHasErrors('password');

        $this->get('/admin')->assertRedirect('/admin/entrar');
    }

    public function test_login_is_refused_when_no_password_is_configured(): void
    {
        config(['services.admin.password' => null]);

        $this->post('/admin/entrar', ['password' => ''])->assertSessionHasErrors('password');
    }

    public function test_admin_lists_pending_donations_first(): void
    {
        $paid = Donation::factory()->create(['paid_at' => now()]);
        $pending = Donation::factory()->create(['paid_at' => null]);

        $this->post('/admin/entrar', ['password' => 'segredo'])->assertRedirect('/admin');

        $this->get('/admin')->assertInertia(fn (Assert $page) => $page
            ->component('admin/Donations')
            ->where('donations.0.id', $pending->id)
            ->where('donations.1.id', $paid->id)
            ->where('donations.0.reference', "PRESENTE{$pending->id}")
        );
    }

    public function test_admin_can_confirm_and_undo_a_pix_donation(): void
    {
        $donation = Donation::factory()->create(['payment_method' => 'pix', 'paid_at' => null]);
        $this->withSession(['is_admin' => true]);

        $this->post("/admin/contribuicoes/{$donation->id}/confirmar");
        $this->assertNotNull($donation->refresh()->paid_at);

        $this->post("/admin/contribuicoes/{$donation->id}/confirmar");
        $this->assertNull($donation->refresh()->paid_at);
    }

    public function test_admin_cannot_confirm_card_donations_by_hand(): void
    {
        $donation = Donation::factory()->create(['payment_method' => 'card', 'paid_at' => null]);

        $this->withSession(['is_admin' => true])
            ->post("/admin/contribuicoes/{$donation->id}/confirmar")
            ->assertForbidden();
    }
}
