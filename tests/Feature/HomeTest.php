<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Goal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_lists_goals_with_only_paid_donations_counted(): void
    {
        $goal = Goal::factory()->create(['target_cents' => 100000]);
        Donation::factory()->for($goal)->create(['amount_cents' => 20000]);
        Donation::factory()->for($goal)->create(['amount_cents' => 5000]);
        Donation::factory()->for($goal)->create(['amount_cents' => 30000, 'paid_at' => null]);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->has('goals', 1)
                ->where('goals.0.raised_cents', 25000)
                ->where('goals.0.target_cents', 100000)
            );
    }
}
