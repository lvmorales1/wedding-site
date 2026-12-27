<?php

namespace Tests\Feature;

use App\Models\Goal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientIpTest extends TestCase
{
    use RefreshDatabase;

    public function test_gift_throttle_is_counted_per_visitor_behind_the_tunnel(): void
    {
        config(['services.pix.key' => 'noivos@example.com', 'services.pix.name' => 'Lucas', 'services.pix.city' => 'Mogi']);
        $goal = Goal::factory()->create();
        $gift = ['donor_name' => 'Tia Cida', 'amount_cents' => 1000];
        $fromVisitor = fn (string $ip) => $this->withServerVariables(['REMOTE_ADDR' => '172.18.0.5'])
            ->withHeader('CF-Connecting-IP', $ip)
            ->post("/presentes/{$goal->id}/pix", $gift);

        foreach (range(1, 10) as $attempt) {
            $fromVisitor('203.0.113.7')->assertRedirect();
        }

        $fromVisitor('203.0.113.7')->assertTooManyRequests();
        $fromVisitor('198.51.100.9')->assertRedirect();
    }

    public function test_cloudflare_header_is_ignored_from_a_public_address(): void
    {
        $goal = Goal::factory()->create();

        foreach (range(1, 10) as $attempt) {
            $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
                ->withHeader('CF-Connecting-IP', "198.51.100.{$attempt}")
                ->post("/presentes/{$goal->id}/pix", ['donor_name' => '']);
        }

        $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->withHeader('CF-Connecting-IP', '198.51.100.99')
            ->post("/presentes/{$goal->id}/pix", ['donor_name' => ''])
            ->assertTooManyRequests();
    }
}
