<?php

use App\Models\Institute;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.settings.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.settings.index'))
        ->assertForbidden();
});

test('admin can view settings', function () {
    Institute::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.settings.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Settings/Index'));
});

test('admin cannot update settings without an institute', function () {
    $this->actingAs($this->admin)
        ->post(route('app.settings.update'), ['name' => 'Smart Institute'])
        ->assertNotFound();
});

test('admin can update settings', function () {
    $institute = Institute::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.settings.update'), [
            'name' => 'Updated Institute Name',
            'phone' => '01700000000',
            'email' => 'updated@smart-institute.test',
            'description' => 'Updated description',
            'registration_number' => 'REG-123',
        ])
        ->assertRedirect(route('app.settings.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('institutes', [
        'id' => $institute->id,
        'name' => 'Updated Institute Name',
    ]);

    $this->assertDatabaseHas('institute_details', [
        'institute_id' => $institute->id,
        'description' => 'Updated description',
        'registration_number' => 'REG-123',
    ]);
});
