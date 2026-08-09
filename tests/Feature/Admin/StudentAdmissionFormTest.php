<?php

use App\Models\Student;
use App\Models\StudentAdmissionForm;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.forms.admissions.index'))->assertRedirect(route('app.login'));
});

test('admin can list admission forms', function () {
    StudentAdmissionForm::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.forms.admissions.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Forms/Admissions/Index'));
});

test('admin can view an admission form', function () {
    $form = StudentAdmissionForm::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.forms.admissions.show', $form))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Forms/Admissions/Show'));
});

test('admin can approve an admission form', function () {
    $form = StudentAdmissionForm::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.forms.admissions.approve', $form))
        ->assertRedirect(route('app.forms.admissions.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('student_admission_forms', [
        'id' => $form->id,
        'status' => 'approved',
    ]);

    $this->assertDatabaseHas('students', [
        'name' => $form->name,
        'trade_id' => $form->trade_id,
    ]);

    $student = Student::where('name', $form->name)->firstOrFail();

    $this->assertDatabaseHas('student_details', [
        'student_id' => $student->id,
        'father_name' => $form->father_name,
    ]);
});

test('admin cannot approve an already processed form', function () {
    $form = StudentAdmissionForm::factory()->approved()->create();

    $this->actingAs($this->admin)
        ->post(route('app.forms.admissions.approve', $form))
        ->assertStatus(422);
});

test('admin can reject an admission form', function () {
    $form = StudentAdmissionForm::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.forms.admissions.reject', $form))
        ->assertRedirect(route('app.forms.admissions.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('student_admission_forms', [
        'id' => $form->id,
        'status' => 'rejected',
    ]);
});

test('admin cannot reject an already processed form', function () {
    $form = StudentAdmissionForm::factory()->rejected()->create();

    $this->actingAs($this->admin)
        ->post(route('app.forms.admissions.reject', $form))
        ->assertStatus(422);
});
