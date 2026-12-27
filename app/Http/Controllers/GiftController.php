<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGiftRequest;
use App\Models\Donation;
use App\Models\Goal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;

class GiftController extends Controller
{
    public function show(Goal $goal): Response
    {
        $goal->loadSum(['donations as raised_cents' => fn ($query) => $query->paid()], 'amount_cents');

        return Inertia::render('Gift', [
            'goal' => [
                'id' => $goal->id,
                'title' => $goal->title,
                'description' => $goal->description,
                'target_cents' => $goal->target_cents,
                'raised_cents' => (int) $goal->raised_cents,
            ],
        ]);
    }

    public function storePix(StoreGiftRequest $request, Goal $goal): RedirectResponse
    {
        $donation = $goal->donations()->create($request->validated());

        return redirect()->to(URL::signedRoute('donations.pix', $donation));
    }

    public function pix(Donation $donation): Response
    {
        return Inertia::render('Pix', [
            'goalTitle' => $donation->goal->title,
            'donorName' => $donation->donor_name,
            'amountCents' => $donation->amount_cents,
            'payload' => $donation->pixPayload(),
        ]);
    }
}
