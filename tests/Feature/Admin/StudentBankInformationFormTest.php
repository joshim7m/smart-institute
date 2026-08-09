<?php

use App\Models\Student;
use App\Models\StudentBankInformationForm;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.forms.bank.index'))->assertRedirect(route('app.login'));
});

test('admin can list bank information forms', function () {
    StudentBankInformationForm::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.forms.bank.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Forms/Bank/Index'));
});

test('admin can view a bank information form', function () {
    $form = StudentBankInformationForm::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.forms.bank.show', $form))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Forms/Bank/Show'));
});

test('admin can approve a bank form for a matching student', function () {
    $form = StudentBankInformationForm::factory()->create();
    $student = Student::factory()->create(['mobile' => $form->phone]);

    $this->actingAs($this->admin)
        ->post(route('app.forms.bank.approve', $form))
        ->assertRedirect(route('app.forms.bank.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('student_bank_information', [
        'student_id' => $student->id,
        'bank_name' => $form->bank_name,
        'account_number' => $form->account_number,
    ]);
});

test('admin cannot approve a bank form without a matching student', function () {
    $form = StudentBankInformationForm::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.forms.bank.approve', $form))
        ->assertSessionHas('error');

    $this->assertDatabaseMissing('student_bank_information', [
        'bank_name' => $form->bank_name,
    ]);
});
