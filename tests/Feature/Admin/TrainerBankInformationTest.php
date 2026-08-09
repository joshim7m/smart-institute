<?php

use App\Models\Trainer;
use App\Models\TrainerBankInformation;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $trainer = Trainer::factory()->create();

    $this->get(route('app.trainers.bank.index', $trainer))
        ->assertRedirect(route('app.login'));
});

test('admin can view the bank index', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trainers.bank.index', $trainer))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trainers/Bank/Index'));
});

test('admin can view the bank create form', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.trainers.bank.create', $trainer))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Trainers/Bank/Create'));
});

test('admin can store bank information', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.trainers.bank.store', $trainer), [
            'account_holder' => 'Rahim Uddin',
            'bank_name' => 'DBBL',
            'account_number' => '1234567890',
            'routing_number' => '09025',
            'branch_name' => 'Gulshan',
        ])
        ->assertRedirect(route('app.trainers.bank.index', $trainer))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trainer_bank_information', [
        'trainer_id' => $trainer->id,
        'account_holder' => 'Rahim Uddin',
        'bank_name' => 'DBBL',
    ]);
});

test('bank fields are required for storage', function () {
    $trainer = Trainer::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.trainers.bank.store', $trainer), [])
        ->assertSessionHasErrors(['account_holder', 'bank_name', 'account_number']);
});

test('admin can update bank information', function () {
    $trainer = Trainer::factory()->create();
    $bank = TrainerBankInformation::create([
        'trainer_id' => $trainer->id,
        'account_holder' => 'Old Holder',
        'bank_name' => 'BDBL',
        'account_number' => '111',
    ]);

    $this->actingAs($this->admin)
        ->put(route('app.trainers.bank.update', [$trainer, $bank]), [
            'account_holder' => 'New Holder',
            'bank_name' => 'DBBL',
            'account_number' => '222',
        ])
        ->assertRedirect(route('app.trainers.bank.index', $trainer))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trainer_bank_information', [
        'id' => $bank->id,
        'account_holder' => 'New Holder',
        'account_number' => '222',
    ]);
});
