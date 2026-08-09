<?php

use App\Models\Student;
use App\Models\Trade;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.students.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.students.index'))
        ->assertForbidden();
});

test('admin can list students', function () {
    Student::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.students.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Students/Index'));
});

test('admin can view the student create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.students.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Students/Create'));
});

test('admin can store a student', function () {
    $trade = Trade::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.students.store'), [
            'name' => 'Shakil Ahmed',
            'name_bn' => 'শাকিল আহমেদ',
            'mobile' => '01700000001',
            'trade_id' => $trade->id,
            'joining_date' => '2025-01-15',
            'is_active' => 1,
            'detail' => ['father_name' => 'Jamil Ahmed'],
        ])
        ->assertRedirect(route('app.students.index'))
        ->assertSessionHas('success');

    $student = Student::latest('id')->first();

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Shakil Ahmed',
        'mobile' => '01700000001',
        'trade_id' => $trade->id,
        'is_active' => true,
    ]);

    $this->assertDatabaseHas('student_details', [
        'student_id' => $student->id,
        'father_name' => 'Jamil Ahmed',
    ]);
});

test('student name is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.students.store'), [])
        ->assertSessionHasErrors('name');
});

test('admin can view a student', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.students.show', $student))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Students/Show'));
});

test('admin can view the student edit form', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.students.edit', $student))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Students/Edit'));
});

test('admin can update a student', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.students.update', $student), [
            'name' => 'Updated Student',
            'mobile' => $student->mobile,
            'trade_id' => $student->trade_id,
            'is_active' => 0,
        ])
        ->assertRedirect(route('app.students.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Student',
        'is_active' => false,
    ]);
});

test('admin can delete a student', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.students.destroy', $student))
        ->assertRedirect(route('app.students.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});
