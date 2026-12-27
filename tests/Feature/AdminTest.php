<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Goal;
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

    public function test_goal_pages_require_login(): void
    {
        $goal = Goal::factory()->create();

        $this->get('/admin/presentes')->assertRedirect('/admin/entrar');
        $this->post('/admin/presentes', ['title' => 'X', 'target_cents' => 1000, 'position' => 0])->assertRedirect('/admin/entrar');
        $this->put("/admin/presentes/{$goal->id}", ['title' => 'X', 'target_cents' => 1000, 'position' => 0])->assertRedirect('/admin/entrar');
        $this->delete("/admin/presentes/{$goal->id}")->assertRedirect('/admin/entrar');

        $this->assertSame(1, Goal::count());
    }

    public function test_admin_can_create_update_and_list_goals(): void
    {
        $this->withSession(['is_admin' => true]);

        $this->post('/admin/presentes', ['title' => 'Pizza', 'description' => 'De domingo', 'target_cents' => 9000, 'position' => 2])
            ->assertSessionHasNoErrors();
        $goal = Goal::sole();

        $this->put("/admin/presentes/{$goal->id}", ['title' => 'Pizza grande', 'description' => null, 'target_cents' => 12000, 'position' => 1])
            ->assertSessionHasNoErrors();

        $goal->refresh();
        $this->assertSame('Pizza grande', $goal->title);
        $this->assertSame(12000, $goal->target_cents);

        $this->get('/admin/presentes')->assertInertia(fn (Assert $page) => $page
            ->component('admin/Goals')
            ->where('goals.0.title', 'Pizza grande')
            ->where('goals.0.donations_count', 0)
        );
    }

    public function test_goal_validation(): void
    {
        $this->withSession(['is_admin' => true])
            ->post('/admin/presentes', ['title' => '', 'target_cents' => 50, 'position' => -1])
            ->assertSessionHasErrors(['title', 'target_cents', 'position']);
    }

    public function test_goal_with_donations_cannot_be_deleted(): void
    {
        $goal = Goal::factory()->create();
        Donation::factory()->for($goal)->create(['paid_at' => null]);
        $empty = Goal::factory()->create();
        $this->withSession(['is_admin' => true]);

        $this->delete("/admin/presentes/{$goal->id}")->assertSessionHasErrors('goal');
        $this->delete("/admin/presentes/{$empty->id}")->assertSessionHasNoErrors();

        $this->assertTrue($goal->exists());
        $this->assertSame([$goal->id], Goal::pluck('id')->all());
    }

    public function test_admin_can_hide_and_show_a_message_on_the_wall(): void
    {
        $donation = Donation::factory()->create(['message' => 'Oi', 'show_on_wall' => true]);

        $this->post("/admin/contribuicoes/{$donation->id}/mural")->assertRedirect('/admin/entrar');
        $this->assertTrue($donation->refresh()->show_on_wall);

        $this->withSession(['is_admin' => true])->post("/admin/contribuicoes/{$donation->id}/mural");
        $this->assertFalse($donation->refresh()->show_on_wall);
    }

    public function test_admin_can_delete_a_donation_and_it_stops_counting(): void
    {
        $goal = Goal::factory()->create();
        $donation = Donation::factory()->for($goal)->create(['payment_method' => 'card', 'amount_cents' => 10000]);

        $this->delete("/admin/contribuicoes/{$donation->id}")->assertRedirect('/admin/entrar');
        $this->assertModelExists($donation);

        $this->withSession(['is_admin' => true])->delete("/admin/contribuicoes/{$donation->id}")->assertRedirect();

        $this->assertModelMissing($donation);
        $this->get('/presentes')->assertInertia(fn (Assert $page) => $page->where('goals.0.raised_cents', 0));
    }
}
