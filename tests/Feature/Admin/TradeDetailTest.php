<?php

use App\Models\Trade;
use App\Models\TradeDetail;
use App\Models\Trainer;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.trades.detail.index', Trade::factory()->create()))
        ->assertRedirect(route('app.login'));
});

test('admin can view trade details', function () {
    $trade = Trade::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trades.detail.index', $trade))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trades/Detail/Index'));
});

test('admin can assign a trainer to a trade', function () {
    $trade = Trade::factory()->create();
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.trades.detail.store', $trade), [
            'trainer_id' => $trainer->id,
        ])
        ->assertRedirect(route('app.trades.detail.index', $trade))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trade_details', [
        'trade_id' => $trade->id,
        'trainer_id' => $trainer->id,
    ]);
});

test('admin can update the assigned trainer', function () {
    $trade = Trade::factory()->create();
    $oldTrainer = Trainer::factory()->create();
    $newTrainer = Trainer::factory()->create();

    $detail = TradeDetail::create(['trade_id' => $trade->id, 'trainer_id' => $oldTrainer->id]);

    $this->actingAs($this->admin)
        ->put(route('app.trades.detail.update', [$trade, $detail]), [
            'trainer_id' => $newTrainer->id,
        ])
        ->assertRedirect(route('app.trades.detail.index', $trade))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trade_details', [
        'id' => $detail->id,
        'trainer_id' => $newTrainer->id,
    ]);
});
