<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class TradeController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Trades/Index', [
            'trades' => Trade::with('trainer.user')
                ->when($request->search, fn ($q) => $q->where(fn ($q) => $q
                    ->where('name', 'like', "%{$request->search}%")
                    ->orWhere('code', 'like', "%{$request->search}%")
                    ->orWhere('slug', 'like', "%{$request->search}%")))
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Trades/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:trades,slug'],
            'code' => ['nullable', 'string', 'max:50'],
            'duration' => ['nullable', 'string', 'max:100'],
            'cycle' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        Trade::create($validated);

        return redirect()->route('app.trades.index')->with('success', 'Trade created successfully.');
    }

    public function show(Trade $trade): Response
    {
        $trade->load(['trainer.user', 'students', 'admissionForms']);

        return Inertia::render('App/Trades/Show', [
            'trade' => $trade,
        ]);
    }

    public function edit(Trade $trade): Response
    {
        return Inertia::render('App/Trades/Edit', [
            'trade' => $trade,
        ]);
    }

    public function update(Request $request, Trade $trade): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:trades,slug,'.$trade->id],
            'code' => ['nullable', 'string', 'max:50'],
            'duration' => ['nullable', 'string', 'max:100'],
            'cycle' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $trade->update($validated);

        return redirect()->route('app.trades.index')->with('success', 'Trade updated successfully.');
    }

    public function destroy(Trade $trade): RedirectResponse
    {
        $trade->delete();

        return redirect()->route('app.trades.index')->with('success', 'Trade deleted successfully.');
    }
}
