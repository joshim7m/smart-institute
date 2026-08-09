<?php

use App\Models\Employee;
use App\Models\EmployeeBankInformation;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $employee = Employee::factory()->create();

    $this->get(route('app.employees.bank.index', $employee))
        ->assertRedirect(route('app.login'));
});

test('admin can view the bank index', function () {
    $employee = Employee::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.employees.bank.index', $employee))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Employees/Bank/Index'));
});

test('admin can view the bank create form', function () {
    $employee = Employee::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.employees.bank.create', $employee))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Employees/Bank/Create'));
});

test('admin can store bank information', function () {
    $employee = Employee::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.employees.bank.store', $employee), [
            'account_holder' => 'Karim Mia',
            'bank_name' => 'DBBL',
            'account_number' => '555444333',
        ])
        ->assertRedirect(route('app.employees.bank.index', $employee))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('employee_bank_information', [
        'employee_id' => $employee->id,
        'bank_name' => 'DBBL',
    ]);
});

test('admin can update bank information', function () {
    $employee = Employee::factory()->create();
    $bank = EmployeeBankInformation::create([
        'employee_id' => $employee->id,
        'account_holder' => 'Old Holder',
        'bank_name' => 'BDBL',
        'account_number' => '111',
    ]);

    $this->actingAs($this->admin)
        ->put(route('app.employees.bank.update', [$employee, $bank]), [
            'account_holder' => 'New Holder',
            'bank_name' => 'DBBL',
            'account_number' => '222',
        ])
        ->assertRedirect(route('app.employees.bank.index', $employee))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('employee_bank_information', [
        'id' => $bank->id,
        'bank_name' => 'DBBL',
    ]);
});
