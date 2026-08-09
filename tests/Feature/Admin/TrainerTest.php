<?php

use App\Models\Trade;
use App\Models\Trainer;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.trainers.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.trainers.index'))
        ->assertForbidden();
});

test('admin can list trainers', function () {
    Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trainers.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trainers/Index'));
});

test('admin can view the trainer create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.trainers.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trainers/Create'));
});

test('admin can store a trainer', function () {
    $trade = Trade::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.trainers.store'), [
            'name' => 'Rahim Uddin',
            'phone' => '01700000001',
            'trade_id' => $trade->id,
            'qualification' => 'Diploma in Computer Science',
            'joining_date' => '2025-01-01',
            'is_active' => 1,
            'detail' => ['father_name' => 'Karim Uddin'],
            'bank' => ['account_holder' => 'Rahim Uddin', 'bank_name' => 'DBBL', 'account_number' => '123456'],
        ])
        ->assertRedirect(route('app.trainers.show', Trainer::latest('id')->first()))
        ->assertSessionHas('success');

    $trainer = Trainer::latest('id')->first();

    $this->assertDatabaseHas('trainers', [
        'id' => $trainer->id,
        'trade_id' => $trade->id,
        'is_active' => true,
    ]);

    $this->assertDatabaseHas('users', [
        'id' => $trainer->user_id,
        'name' => 'Rahim Uddin',
        'phone' => '01700000001',
        'user_type' => 'trainer',
    ]);

    $this->assertDatabaseHas('trainer_details', [
        'trainer_id' => $trainer->id,
        'father_name' => 'Karim Uddin',
    ]);

    $this->assertDatabaseHas('trainer_bank_information', [
        'trainer_id' => $trainer->id,
        'bank_name' => 'DBBL',
    ]);
});

test('trainer name, phone and trade are required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.trainers.store'), [])
        ->assertSessionHasErrors(['name', 'phone', 'trade_id']);
});

test('admin can view a trainer', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trainers.show', $trainer))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trainers/Show'));
});

test('admin can view the trainer edit form', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trainers.edit', $trainer))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trainers/Edit'));
});

test('admin can update a trainer', function () {
    $trainer = Trainer::factory()->create();
    $trade = Trade::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.trainers.update', $trainer), [
            'name' => 'Updated Trainer',
            'phone' => $trainer->user->phone,
            'trade_id' => $trainer->trade_id,
            'is_active' => 0,
        ])
        ->assertRedirect(route('app.trainers.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('users', [
        'id' => $trainer->user_id,
        'name' => 'Updated Trainer',
    ]);

    $this->assertDatabaseHas('trainers', [
        'id' => $trainer->id,
        'is_active' => false,
    ]);
});

test('admin can delete a trainer', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.trainers.destroy', $trainer))
        ->assertRedirect(route('app.trainers.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('trainers', ['id' => $trainer->id]);
});
