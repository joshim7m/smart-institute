<?php

use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.roles.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.roles.index'))
        ->assertForbidden();
});

test('admin can list roles', function () {
    $this->actingAs($this->admin)
        ->get(route('app.roles.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Roles/Index'));
});

test('admin can view the role edit form', function () {
    $role = Role::where('name', 'Manager')->firstOrFail();

    $this->actingAs($this->admin)
        ->get(route('app.roles.edit', $role))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Roles/Edit'));
});

test('admin can update role permissions', function () {
    $role = Role::where('name', 'Manager')->firstOrFail();

    $this->actingAs($this->admin)
        ->put(route('app.roles.update', $role), [
            'permissions' => ['trades.view', 'students.view'],
        ])
        ->assertRedirect(route('app.roles.index'))
        ->assertSessionHas('success');

    $this->assertTrue($role->refresh()->hasPermissionTo('trades.view'));
    $this->assertTrue($role->refresh()->hasPermissionTo('students.view'));
});
