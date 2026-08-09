<?php

use App\Models\Asset;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('the asset show route is not registered', function () {
    $this->assertFalse(Route::has('app.assets.show'));
});

test('guests are redirected to login', function () {
    $this->get(route('app.assets.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.assets.index'))
        ->assertForbidden();
});

test('admin can list assets', function () {
    Asset::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.assets.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Assets/Index'));
});

test('admin can view the asset create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.assets.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Assets/Create'));
});

test('admin can store an asset', function () {
    $this->actingAs($this->admin)
        ->post(route('app.assets.store'), [
            'name' => 'Laptop',
            'type' => 'Electronics',
            'purchase_date' => '2025-01-01',
            'purchase_price' => 50000,
            'current_value' => 45000,
            'quantity' => 2,
            'description' => 'For training room',
        ])
        ->assertRedirect(route('app.assets.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('assets', [
        'name' => 'Laptop',
        'quantity' => 2,
        'purchase_price' => 50000,
    ]);
});

test('asset name and quantity are required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.assets.store'), [])
        ->assertSessionHasErrors(['name', 'quantity']);
});

test('admin can view the asset edit form', function () {
    $asset = Asset::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.assets.edit', $asset))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Assets/Edit'));
});

test('admin can update an asset', function () {
    $asset = Asset::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.assets.update', $asset), [
            'name' => 'Updated Laptop',
            'quantity' => 3,
        ])
        ->assertRedirect(route('app.assets.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('assets', [
        'id' => $asset->id,
        'name' => 'Updated Laptop',
        'quantity' => 3,
    ]);
});

test('admin can delete an asset', function () {
    $asset = Asset::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.assets.destroy', $asset))
        ->assertRedirect(route('app.assets.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('assets', ['id' => $asset->id]);
});
