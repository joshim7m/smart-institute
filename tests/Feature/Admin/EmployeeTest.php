<?php

use App\Models\Employee;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.employees.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.employees.index'))
        ->assertForbidden();
});

test('admin can list employees', function () {
    Employee::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.employees.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Employees/Index'));
});

test('admin can view the employee create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.employees.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Employees/Create'));
});

test('admin can store an employee', function () {
    $this->actingAs($this->admin)
        ->post(route('app.employees.store'), [
            'name' => 'Karim Mia',
            'employee_code' => 'EMP-001',
            'designation' => 'Accountant',
            'department' => 'Accounts',
            'joining_date' => '2024-06-01',
            'is_active' => 1,
            'detail' => ['father_name' => 'Mokbul Mia'],
        ])
        ->assertRedirect(route('app.employees.index'))
        ->assertSessionHas('success');

    $employee = Employee::latest('id')->first();

    $this->assertDatabaseHas('employees', [
        'id' => $employee->id,
        'employee_code' => 'EMP-001',
        'is_active' => true,
    ]);

    $this->assertDatabaseHas('employee_details', [
        'employee_id' => $employee->id,
        'father_name' => 'Mokbul Mia',
    ]);
});

test('employee name and code are required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.employees.store'), [])
        ->assertSessionHasErrors(['name', 'employee_code']);
});

test('admin can view an employee', function () {
    $employee = Employee::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.employees.show', $employee))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Employees/Show'));
});

test('admin can view the employee edit form', function () {
    $employee = Employee::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.employees.edit', $employee))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Employees/Edit'));
});

test('admin can update an employee', function () {
    $employee = Employee::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.employees.update', $employee), [
            'name' => 'Updated Employee',
            'employee_code' => $employee->employee_code,
            'is_active' => 0,
        ])
        ->assertRedirect(route('app.employees.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('employees', [
        'id' => $employee->id,
        'name' => 'Updated Employee',
        'is_active' => false,
    ]);
});

test('admin can delete an employee', function () {
    $employee = Employee::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.employees.destroy', $employee))
        ->assertRedirect(route('app.employees.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
});
