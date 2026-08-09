<?php

use App\Models\Student;
use App\Models\StudentBankInformation;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $student = Student::factory()->create();

    $this->get(route('app.students.bank.index', $student))
        ->assertRedirect(route('app.login'));
});

test('admin can view the bank index', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.students.bank.index', $student))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Students/Bank/Index'));
});

test('admin can view the bank create form', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.students.bank.create', $student))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Students/Bank/Create'));
});

test('admin can store bank information', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.students.bank.store', $student), [
            'account_holder' => 'Shakil Ahmed',
            'bank_name' => 'IBBL',
            'account_number' => '9876543210',
            'branch_name' => 'Uttara',
        ])
        ->assertRedirect(route('app.students.bank.index', $student))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('student_bank_information', [
        'student_id' => $student->id,
        'bank_name' => 'IBBL',
    ]);
});

test('admin can update bank information', function () {
    $student = Student::factory()->create();
    $bank = StudentBankInformation::create([
        'student_id' => $student->id,
        'account_holder' => 'Old Holder',
        'bank_name' => 'BDBL',
        'account_number' => '111',
    ]);

    $this->actingAs($this->admin)
        ->put(route('app.students.bank.update', [$student, $bank]), [
            'account_holder' => 'New Holder',
            'bank_name' => 'IBBL',
            'account_number' => '222',
        ])
        ->assertRedirect(route('app.students.bank.index', $student))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('student_bank_information', [
        'id' => $bank->id,
        'bank_name' => 'IBBL',
    ]);
});
