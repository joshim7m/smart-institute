<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.users.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.users.index'))
        ->assertForbidden();
});

test('admin can list users', function () {
    User::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.users.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Users/Index'));
});

test('admin can view the user create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.users.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Users/Create'));
});

test('admin can store a user', function () {
    $role = Role::where('name', 'Manager')->firstOrFail();

    $this->actingAs($this->admin)
        ->post(route('app.users.store'), [
            'name' => 'New Manager',
            'phone' => '01700000001',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => $role->id,
            'user_type' => 'manager',
            'is_active' => 1,
        ])
        ->assertRedirect(route('app.users.index'))
        ->assertSessionHas('success');

    $user = User::where('phone', '01700000001')->firstOrFail();

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'New Manager',
        'user_type' => 'manager',
        'is_active' => true,
    ]);

    $this->assertTrue($user->hasRole('Manager'));
});

test('name, phone, password and role are required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.users.store'), [])
        ->assertSessionHasErrors(['name', 'phone', 'password', 'role', 'user_type']);
});

test('admin can view the user edit form', function () {
    $user = User::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.users.edit', $user))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Users/Edit'));
});

test('admin can update a user', function () {
    $user = User::factory()->create();
    $role = Role::where('name', 'Accountant')->firstOrFail();

    $this->actingAs($this->admin)
        ->put(route('app.users.update', $user), [
            'name' => 'Updated User',
            'phone' => $user->phone,
            'role' => $role->id,
            'user_type' => 'manager',
            'is_active' => 0,
        ])
        ->assertRedirect(route('app.users.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated User',
        'user_type' => 'manager',
        'is_active' => false,
    ]);

    $this->assertTrue($user->refresh()->hasRole('Accountant'));
});

test('admin cannot delete their own account', function () {
    $this->actingAs($this->admin)
        ->delete(route('app.users.destroy', $this->admin))
        ->assertForbidden();
});

test('admin can delete another user', function () {
    $user = User::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.users.destroy', $user))
        ->assertRedirect(route('app.users.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});
