<?php

use App\Models\TrainerForm;
use App\Models\User;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.forms.trainers.index'))->assertRedirect(route('app.login'));
});

test('admin can list trainer forms', function () {
    TrainerForm::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.forms.trainers.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Forms/Trainers/Index'));
});

test('admin can view a trainer form', function () {
    $form = TrainerForm::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.forms.trainers.show', $form))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Forms/Trainers/Show'));
});

test('admin can approve a trainer form', function () {
    $form = TrainerForm::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.forms.trainers.approve', $form))
        ->assertRedirect(route('app.forms.trainers.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trainer_forms', [
        'id' => $form->id,
        'status' => 'approved',
    ]);

    $this->assertDatabaseHas('users', [
        'name' => $form->name,
        'phone' => $form->phone,
        'user_type' => 'trainer',
    ]);

    $user = User::where('phone', $form->phone)->firstOrFail();

    $this->assertDatabaseHas('trainers', [
        'user_id' => $user->id,
        'trade_id' => $form->trade_id,
    ]);
});

test('admin cannot approve a form when the phone is already registered', function () {
    $existing = User::factory()->create();
    $form = TrainerForm::factory()->create(['phone' => $existing->phone]);

    $this->actingAs($this->admin)
        ->post(route('app.forms.trainers.approve', $form))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('trainer_forms', [
        'id' => $form->id,
        'status' => 'pending',
    ]);
});

test('admin cannot approve an already processed form', function () {
    $form = TrainerForm::factory()->approved()->create();

    $this->actingAs($this->admin)
        ->post(route('app.forms.trainers.approve', $form))
        ->assertStatus(422);
});

test('admin can reject a trainer form', function () {
    $form = TrainerForm::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.forms.trainers.reject', $form))
        ->assertRedirect(route('app.forms.trainers.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('trainer_forms', [
        'id' => $form->id,
        'status' => 'rejected',
    ]);
});
