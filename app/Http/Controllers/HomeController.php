<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function wedding(): Response
    {
        return Inertia::render('Home', ['tab' => 'wedding']);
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
        ]);
    }

    public function dressCode(): Response
    {
        return Inertia::render('Home', ['tab' => 'dress-code']);
    }
}
