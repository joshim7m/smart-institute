<?php

use App\Models\Institute;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.institute.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.institute.index'))
        ->assertForbidden();
});

test('admin can list institutes', function () {
    Institute::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.institute.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Institute/Index'));
});

test('admin can view the institute create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.institute.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Institute/Create'));
});

test('admin can store an institute', function () {
    $this->actingAs($this->admin)
        ->post(route('app.institute.store'), [
            'name' => 'Smart Institute',
            'phone' => '01700000000',
            'email' => 'info@smart-institute.test',
            'address' => 'Dhaka',
            'detail' => ['description' => 'A leading technical training institute'],
            'bank' => ['account_holder' => 'Smart Institute', 'bank_name' => 'DBBL', 'account_number' => '12345'],
        ])
        ->assertRedirect(route('app.institute.index'))
        ->assertSessionHas('success');

    $institute = Institute::latest('id')->first();

    $this->assertDatabaseHas('institutes', [
        'id' => $institute->id,
        'name' => 'Smart Institute',
        'slug' => 'smart-institute',
    ]);

    $this->assertDatabaseHas('institute_details', [
        'institute_id' => $institute->id,
        'description' => 'A leading technical training institute',
    ]);

    $this->assertDatabaseHas('institute_bank_information', [
        'institute_id' => $institute->id,
        'bank_name' => 'DBBL',
    ]);
});

test('institute name is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.institute.store'), [])
        ->assertSessionHasErrors('name');
});

test('admin can view an institute', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.institute.show', $institute))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Institute/Detail/Index'));
});

test('admin can view the institute edit form', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.institute.edit', $institute))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Institute/Edit'));
});

test('admin can update an institute', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.institute.update', $institute), [
            'name' => 'Updated Institute',
        ])
        ->assertRedirect(route('app.institute.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('institutes', [
        'id' => $institute->id,
        'name' => 'Updated Institute',
    ]);
});

test('admin can delete an institute', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.institute.destroy', $institute))
        ->assertRedirect(route('app.institute.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('institutes', ['id' => $institute->id]);
});
