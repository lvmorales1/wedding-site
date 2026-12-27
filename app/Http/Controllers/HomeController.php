<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Goal;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function wedding(): Response
    {
        [$startsAt, $endsAt] = $this->eventTimes();
        $wedding = config('wedding');

        return Inertia::render('Home', [
            'tab' => 'wedding',
            'calendar' => [
                'ics' => route('calendar'),
                'google' => 'https://calendar.google.com/calendar/render?'.http_build_query([
                    'action' => 'TEMPLATE',
                    'text' => "Casamento {$wedding['couple']}",
                    'dates' => $startsAt->format('Ymd\THis\Z').'/'.$endsAt->format('Ymd\THis\Z'),
                    'location' => "{$wedding['venue']['place']}, {$wedding['venue']['address']}",
                    'details' => route('home'),
                ], '', '&', PHP_QUERY_RFC3986),
            ],
        ]);
    }

    public function calendar(): HttpResponse
    {
        [$startsAt, $endsAt] = $this->eventTimes();
        $wedding = config('wedding');
        $escape = fn (string $text): string => addcslashes($text, '\\,;');

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//wedding-site//PT-BR',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:casamento@'.parse_url(config('app.url'), PHP_URL_HOST),
            'DTSTAMP:'.now('UTC')->format('Ymd\THis\Z'),
            'DTSTART:'.$startsAt->format('Ymd\THis\Z'),
            'DTEND:'.$endsAt->format('Ymd\THis\Z'),
            'SUMMARY:'.$escape("Casamento {$wedding['couple']}"),
            'LOCATION:'.$escape("{$wedding['venue']['place']}, {$wedding['venue']['address']}"),
            'DESCRIPTION:'.$escape('Programação, cardápio e presentes: '.route('home')),
            'URL:'.route('home'),
            'BEGIN:VALARM',
            'ACTION:DISPLAY',
            'DESCRIPTION:'.$escape("Amanhã é o casamento de {$wedding['couple']}!"),
            'TRIGGER:-P1D',
            'END:VALARM',
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return response(implode("\r\n", $lines)."\r\n", 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="casamento.ics"',
        ]);
    }

    public function gifts(): Response
    {
        $goals = Goal::query()
            ->withSum(['donations as raised_cents' => fn ($query) => $query->paid()], 'amount_cents')
            ->orderBy('position')
            ->get(['id', 'title', 'description', 'target_cents']);

        return Inertia::render('Home', [
            'tab' => 'gifts',
            'goals' => $goals->map(fn (Goal $goal) => [
                'id' => $goal->id,
                'title' => $goal->title,
                'description' => $goal->description,
                'target_cents' => $goal->target_cents,
                'raised_cents' => (int) $goal->raised_cents,
            ]),
            'wall' => Donation::query()
                ->paid()
                ->where('show_on_wall', true)
                ->whereNotNull('message')
                ->with('goal:id,title')
                ->latest('paid_at')
                ->limit(40)
                ->get()
                ->map(fn (Donation $donation) => [
                    'id' => $donation->id,
                    'donor_name' => $donation->donor_name,
                    'message' => $donation->message,
                    'goal_title' => $donation->goal->title,
                ]),
        ]);
    }

    public function dressCode(): Response
    {
        return Inertia::render('Home', ['tab' => 'dress-code']);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function eventTimes(): array
    {
        $timezone = config('wedding.timezone');

        return [
            Carbon::parse(config('wedding.date'), $timezone)->utc(),
            Carbon::parse(config('wedding.ends_at'), $timezone)->utc(),
        ];
    }
}
