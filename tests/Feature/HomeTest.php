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

        $this->get('/presentes')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->where('tab', 'gifts')
                ->has('goals', 1)
                ->where('goals.0.raised_cents', 25000)
                ->where('goals.0.target_cents', 100000)
            );
    }

    public function test_wedding_and_dress_code_tabs_render_without_goals(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('tab', 'wedding')
            ->missing('goals')
        );

        $this->get('/dress-code')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('tab', 'dress-code')
            ->missing('goals')
        );
    }

    public function test_pages_carry_a_link_preview_for_whatsapp(): void
    {
        config(['wedding.couple' => 'Alana & Lucas', 'wedding.date' => '2027-03-26 12:30', 'wedding.city' => 'Mogi das Cruzes, SP']);

        $this->get('/presentes')
            ->assertOk()
            ->assertSee('<meta property="og:title" content="Alana &amp; Lucas · 26 de março de 2027">', false)
            ->assertSee('<meta property="og:image" content="'.asset('og.jpg').'">', false)
            ->assertSee('<meta property="og:url" content="'.url('/presentes').'">', false);
    }

    public function test_wedding_tab_links_to_google_calendar_in_utc(): void
    {
        config(['wedding.couple' => 'Alana & Lucas', 'wedding.date' => '2027-03-26 12:30', 'wedding.ends_at' => '2027-03-26 17:30']);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('calendar.ics', route('calendar'))
            ->where('calendar.google', fn (string $url) => str_contains($url, 'dates=20270326T153000Z%2F20270326T203000Z')
                && str_contains($url, 'text=Casamento%20Alana%20%26%20Lucas'))
        );
    }

    public function test_calendar_file_has_the_event_in_utc_with_escaped_location(): void
    {
        config([
            'wedding.couple' => 'Alana & Lucas',
            'wedding.date' => '2027-03-26 12:30',
            'wedding.ends_at' => '2027-03-26 17:30',
            'wedding.venue' => ['place' => 'Canto dos Pássaros', 'address' => 'Estr. do Kiri, 2A; Mogi'],
        ]);

        $response = $this->get('/casamento.ics')->assertOk();

        $this->assertStringStartsWith('text/calendar', $response->headers->get('Content-Type'));
        $ics = $response->getContent();
        $this->assertStringContainsString("DTSTART:20270326T153000Z\r\nDTEND:20270326T203000Z\r\n", $ics);
        $this->assertStringContainsString('LOCATION:Canto dos Pássaros\\, Estr. do Kiri\\, 2A\\; Mogi', $ics);
        $this->assertStringContainsString('SUMMARY:Casamento Alana & Lucas', $ics);
    }

    public function test_wall_shows_only_paid_messages_the_donor_allowed(): void
    {
        $goal = Goal::factory()->create(['title' => 'Kit ressaca']);
        $shown = Donation::factory()->for($goal)->create(['donor_name' => 'Tia Cida', 'message' => 'Felicidades!', 'show_on_wall' => true]);
        Donation::factory()->for($goal)->create(['message' => 'Segredo', 'show_on_wall' => false]);
        Donation::factory()->for($goal)->create(['message' => 'Ainda não pagou', 'show_on_wall' => true, 'paid_at' => null]);
        Donation::factory()->for($goal)->create(['message' => null, 'show_on_wall' => true]);

        $this->get('/presentes')->assertInertia(fn (Assert $page) => $page
            ->has('wall', 1)
            ->where('wall.0', [
                'id' => $shown->id,
                'donor_name' => 'Tia Cida',
                'message' => 'Felicidades!',
                'goal_title' => 'Kit ressaca',
            ])
        );
    }
}
