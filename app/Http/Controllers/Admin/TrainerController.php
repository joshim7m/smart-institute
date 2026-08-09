<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trade;
use App\Models\Trainer;
use App\Models\TrainerBankInformation;
use App\Models\TrainerDetail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class TrainerController extends Controller
{
    public function index(Request $request): Response
    {
        $trainers = Trainer::with(['user', 'trade'])
            ->when($request->search, fn ($q) => $q->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$request->search}%")->orWhere('phone', 'like', "%{$request->search}%")))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('App/Trainers/Index', [
            'trainers' => $trainers,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Trainers/Create', [
            'trades' => Trade::where('is_active', true)
                ->whereDoesntHave('trainer')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/', 'unique:users,phone'],
            'password' => ['nullable', 'string', 'min:8'],
            'trade_id' => ['required', 'exists:trades,id', 'unique:trainers,trade_id'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'joining_date' => ['nullable', 'date'],
            'is_active' => ['boolean'],
            'detail' => ['nullable', 'array'],
            'bank' => ['nullable', 'array'],
        ]);

        $trainer = DB::transaction(function () use ($request, $validated) {
            $user = User::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'password' => $validated['password'] ?? 'password',
                'user_type' => 'trainer',
                'is_active' => true,
                'phone_verified_at' => now(),
            ]);

            $trainer = Trainer::create([
                'user_id' => $user->id,
                'trade_id' => $validated['trade_id'],
                'qualification' => $validated['qualification'] ?? null,
                'joining_date' => $validated['joining_date'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if ($request->filled('detail')) {
                TrainerDetail::create(['trainer_id' => $trainer->id, ...$request->input('detail')]);
            }

            if ($request->filled('bank')) {
                TrainerBankInformation::create(['trainer_id' => $trainer->id, ...$request->input('bank')]);
            }

            return $trainer;
        });

        return redirect()->route('app.trainers.show', $trainer)->with('success', 'Trainer created successfully.');
    }

    public function show(Trainer $trainer): Response
    {
        $trainer->load(['user', 'trade', 'detail', 'bankInformation', 'certificates']);

        return Inertia::render('App/Trainers/Show', [
            'trainer' => $trainer,
        ]);
    }

    public function edit(Trainer $trainer): Response
    {
        $trainer->load(['user', 'detail', 'bankInformation']);

        return Inertia::render('App/Trainers/Edit', [
            'trainer' => $trainer,
            'trades' => Trade::where('is_active', true)
                ->where(fn ($q) => $q->whereDoesntHave('trainer')->orWhereHas('trainer', fn ($q) => $q->where('id', $trainer->id)))
                ->get(),
        ]);
    }

    public function update(Request $request, Trainer $trainer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/', 'unique:users,phone,'.$trainer->user_id],
            'trade_id' => ['required', 'exists:trades,id', 'unique:trainers,trade_id,'.$trainer->id],
            'qualification' => ['nullable', 'string', 'max:255'],
            'joining_date' => ['nullable', 'date'],
            'is_active' => ['boolean'],
            'detail' => ['nullable', 'array'],
            'bank' => ['nullable', 'array'],
        ]);

        DB::transaction(function () use ($request, $trainer, $validated) {
            $trainer->user->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
            ]);

            $trainer->update([
                'trade_id' => $validated['trade_id'],
                'qualification' => $validated['qualification'] ?? null,
                'joining_date' => $validated['joining_date'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if ($request->filled('detail')) {
                $trainer->detail()->updateOrCreate(['trainer_id' => $trainer->id], $request->input('detail'));
            }

            if ($request->filled('bank')) {
                $trainer->bankInformation()->updateOrCreate(['trainer_id' => $trainer->id], $request->input('bank'));
            }
        });

        return redirect()->route('app.trainers.index')->with('success', 'Trainer updated successfully.');
    }

    public function destroy(Trainer $trainer): RedirectResponse
    {
        $trainer->delete();

        return redirect()->route('app.trainers.index')->with('success', 'Trainer deleted successfully.');
    }
}
