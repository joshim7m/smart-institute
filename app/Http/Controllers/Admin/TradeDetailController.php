<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trade;
use App\Models\TradeDetail;
use App\Models\Trainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TradeDetailController extends Controller
{
    public function index(Trade $trade): Response
    {
        $trade->load('tradeDetail.trainer.user');

        return Inertia::render('App/Trades/Detail/Index', [
            'trade' => $trade,
            'trainers' => Trainer::with('user')->where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request, Trade $trade): RedirectResponse
    {
        $validated = $request->validate([
            'trainer_id' => ['required', 'exists:trainers,id'],
        ]);

        TradeDetail::updateOrCreate(
            ['trade_id' => $trade->id],
            ['trainer_id' => $validated['trainer_id']]
        );

        return redirect()->route('app.trades.detail.index', $trade)->with('success', 'Trainer assigned to trade successfully.');
    }

    public function update(Request $request, Trade $trade, TradeDetail $detail): RedirectResponse
    {
        $validated = $request->validate([
            'trainer_id' => ['required', 'exists:trainers,id'],
        ]);

        $detail->update($validated);

        return redirect()->route('app.trades.detail.index', $trade)->with('success', 'Trade trainer updated successfully.');
    }
}
