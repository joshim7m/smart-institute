<?php

use App\Models\Trade;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.trades.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.trades.index'))
        ->assertForbidden();
});

test('users without the trades permission are forbidden', function () {
    $this->actingAs($this->managerUser())
        ->get(route('app.trades.index'))
        ->assertForbidden();
});

test('admin can list trades', function () {
    Trade::factory()->create(['name' => 'Computer Basic']);

    $this->actingAs($this->admin)
        ->get(route('app.trades.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trades/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.trades.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trades/Create'));
});

test('admin can store a trade', function () {
    $this->actingAs($this->admin)
        ->post(route('app.trades.store'), [
            'name' => 'Computer Basic',
            'code' => 'T-101',
            'duration' => '3 months',
            'is_active' => 1,
        ])
        ->assertRedirect(route('app.trades.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trades', [
        'name' => 'Computer Basic',
        'code' => 'T-101',
        'slug' => 'computer-basic',
        'is_active' => true,
    ]);
});

test('trade name is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.trades.store'), [])
        ->assertSessionHasErrors('name');
});

test('admin can view a trade', function () {
    $trade = Trade::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trades.show', $trade))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trades/Show'));
});

test('admin can view the edit form', function () {
    $trade = Trade::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trades.edit', $trade))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trades/Edit'));
});

test('admin can update a trade', function () {
    $trade = Trade::factory()->create(['name' => 'Old Trade']);

    $this->actingAs($this->admin)
        ->put(route('app.trades.update', $trade), [
            'name' => 'Updated Trade',
            'is_active' => 0,
        ])
        ->assertRedirect(route('app.trades.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trades', [
        'id' => $trade->id,
        'name' => 'Updated Trade',
        'slug' => 'updated-trade',
        'is_active' => false,
    ]);
});

test('admin can delete a trade', function () {
    $trade = Trade::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.trades.destroy', $trade))
        ->assertRedirect(route('app.trades.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('trades', ['id' => $trade->id]);
});
