<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGiftRequest;
use App\Models\Donation;
use App\Models\Goal;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class MercadoPagoController extends Controller
{
    public function checkout(StoreGiftRequest $request, Goal $goal): SymfonyResponse
    {
        $donation = $goal->donations()->create([...$request->validated(), 'payment_method' => 'card']);

        $isPublic = Str::startsWith(config('app.url'), 'https://');

        $preference = $this->api()->post('checkout/preferences', array_filter([
            'items' => [[
                'id' => (string) $goal->id,
                'title' => "Presente: {$goal->title}",
                'quantity' => 1,
                'currency_id' => 'BRL',
                'unit_price' => $donation->amount_cents / 100,
            ]],
            'payer' => ['name' => $donation->donor_name],
            'external_reference' => (string) $donation->id,
            'statement_descriptor' => 'CASAMENTO',
            'back_urls' => [
                'success' => route('mercadopago.return'),
                'pending' => route('mercadopago.return'),
                'failure' => route('mercadopago.return'),
            ],
            'auto_return' => $isPublic ? 'approved' : null,
            'notification_url' => $isPublic ? route('mercadopago.webhook') : null,
        ]));

        if ($preference->failed()) {
            report($preference->toException());

            return back()->withErrors(['payment' => 'Não conseguimos falar com o Mercado Pago agora. Tente de novo ou use o Pix.']);
        }

        return Inertia::location($preference->json('init_point'));
    }

    public function return(Request $request): Response
    {
        $donation = $request->filled('payment_id') ? $this->syncPayment($request->string('payment_id')->value()) : null;
        $status = $request->string('status', 'failure')->value();

        return Inertia::render('CardReturn', [
            'status' => match (true) {
                (bool) $donation?->paid_at => 'approved',
                $status === 'approved' => 'pending',
                default => $status,
            },
            'donorName' => $donation?->donor_name,
            'goalId' => $donation?->goal_id,
        ]);
    }

    public function webhook(Request $request): SymfonyResponse
    {
        if ($request->input('type') === 'payment' && $request->filled('data.id')) {
            $this->syncPayment((string) $request->input('data.id'));
        }

        return response()->noContent();
    }

    private function syncPayment(string $paymentId): ?Donation
    {
        $payment = $this->api()->get("v1/payments/{$paymentId}");

        if ($payment->failed()) {
            return null;
        }

        $donation = Donation::query()
            ->where('payment_method', 'card')
            ->find($payment->json('external_reference'));

        if ($donation && $payment->json('status') === 'approved' && ! $donation->paid_at) {
            $donation->update(['external_id' => $paymentId, 'paid_at' => now()]);
        }

        return $donation;
    }

    private function api(): PendingRequest
    {
        return Http::baseUrl('https://api.mercadopago.com')
            ->withToken((string) config('services.mercadopago.access_token'))
            ->acceptJson()
            ->timeout(15);
    }
}
