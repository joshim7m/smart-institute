<?php

use App\Models\Institute;
use App\Models\InstituteBankInformation;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $institute = Institute::factory()->create();

    $this->get(route('app.institute.bank.index', $institute))
        ->assertRedirect(route('app.login'));
});

test('admin can view the bank index', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.institute.bank.index', $institute))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Institute/Bank/Index'));
});

test('admin can view the bank create form', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.institute.bank.create', $institute))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Institute/Bank/Create'));
});

test('admin can store bank information', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.institute.bank.store', $institute), [
            'account_holder' => 'Smart Institute',
            'bank_name' => 'DBBL',
            'account_number' => '100200300',
            'branch_name' => 'Dhanmondi',
        ])
        ->assertRedirect(route('app.institute.bank.index', $institute))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('institute_bank_information', [
        'institute_id' => $institute->id,
        'bank_name' => 'DBBL',
    ]);
});

test('bank fields are required for storage', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.institute.bank.store', $institute), [])
        ->assertSessionHasErrors(['account_holder', 'bank_name', 'account_number']);
});

test('admin can update bank information', function () {
    $institute = Institute::factory()->create();
    $bank = InstituteBankInformation::create([
        'institute_id' => $institute->id,
        'account_holder' => 'Old Holder',
        'bank_name' => 'BDBL',
        'account_number' => '111',
    ]);

    $this->actingAs($this->admin)
        ->put(route('app.institute.bank.update', [$institute, $bank]), [
            'account_holder' => 'New Holder',
            'bank_name' => 'DBBL',
            'account_number' => '222',
        ])
        ->assertRedirect(route('app.institute.bank.index', $institute))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('institute_bank_information', [
        'id' => $bank->id,
        'bank_name' => 'DBBL',
    ]);
});
