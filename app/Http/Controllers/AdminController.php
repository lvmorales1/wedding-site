<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveGoalRequest;
use App\Models\Donation;
use App\Models\Goal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    public function login(): Response
    {
        return Inertia::render('admin/Login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string']]);
        $password = (string) config('services.admin.password');

        if ($password === '' || ! hash_equals($password, $request->string('password')->value())) {
            return back()->withErrors(['password' => 'Senha incorreta.']);
        }

        $request->session()->regenerate();
        $request->session()->put('is_admin', true);

        return redirect()->route('admin.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function index(): Response
    {
        $donations = Donation::query()
            ->with('goal:id,title')
            ->orderByRaw('paid_at is not null')
            ->latest()
            ->get();

        return Inertia::render('admin/Donations', [
            'donations' => $donations->map(fn (Donation $donation) => [
                'id' => $donation->id,
                'reference' => 'PRESENTE'.$donation->id,
                'donor_name' => $donation->donor_name,
                'message' => $donation->message,
                'show_on_wall' => $donation->show_on_wall,
                'amount_cents' => $donation->amount_cents,
                'payment_method' => $donation->payment_method,
                'goal_title' => $donation->goal->title,
                'created_at' => $donation->created_at->toIso8601String(),
                'paid_at' => $donation->paid_at?->toIso8601String(),
            ]),
        ]);
    }

    public function confirm(Donation $donation): RedirectResponse
    {
        abort_unless($donation->payment_method === 'pix', 403);

        $donation->update(['paid_at' => $donation->paid_at ? null : now()]);

        return back();
    }

    public function toggleWall(Donation $donation): RedirectResponse
    {
        $donation->update(['show_on_wall' => ! $donation->show_on_wall]);

        return back();
    }

    public function destroyDonation(Donation $donation): RedirectResponse
    {
        $donation->delete();

        return back();
    }

    public function goals(): Response
    {
        $goals = Goal::query()
            ->withSum(['donations as raised_cents' => fn ($query) => $query->paid()], 'amount_cents')
            ->withCount('donations')
            ->orderBy('position')
            ->get();

        return Inertia::render('admin/Goals', [
            'goals' => $goals->map(fn (Goal $goal) => [
                'id' => $goal->id,
                'title' => $goal->title,
                'description' => $goal->description,
                'target_cents' => $goal->target_cents,
                'position' => $goal->position,
                'raised_cents' => (int) $goal->raised_cents,
                'donations_count' => $goal->donations_count,
            ]),
        ]);
    }

    public function storeGoal(SaveGoalRequest $request): RedirectResponse
    {
        Goal::create($request->validated());

        return back();
    }

    public function updateGoal(SaveGoalRequest $request, Goal $goal): RedirectResponse
    {
        $goal->update($request->validated());

        return back();
    }

    public function destroyGoal(Goal $goal): RedirectResponse
    {
        if ($goal->donations()->exists()) {
            return back()->withErrors(['goal' => 'Esse presente já tem contribuições e não pode ser apagado.']);
        }

        $goal->delete();

        return back();
    }
}
