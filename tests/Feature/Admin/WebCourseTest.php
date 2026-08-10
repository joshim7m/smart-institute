<?php

use App\Models\WebCourse;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.web.courses.index'))->assertRedirect(route('app.login'));
});

test('admin can list courses', function () {
    WebCourse::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.courses.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Courses/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.web.courses.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Courses/Create'));
});

test('admin can store a course', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.courses.store'), [
            'title' => 'Computer Basics',
            'description' => 'Introduction to computers',
            'duration' => '3 months',
            'image' => UploadedFile::fake()->image('computer.jpg'),
            'is_active' => 1,
        ])
        ->assertRedirect(route('app.web.courses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('courses', [
        'title' => 'Computer Basics',
        'slug' => 'computer-basics',
        'is_active' => true,
    ]);

    $course = WebCourse::where('title', 'Computer Basics')->first();

    $this->assertMatchesRegularExpression('#^/uploads/hero/course-[a-zA-Z0-9]+-[A-Za-z0-9]{10}\.jpg$#', $course->image);
    $this->assertFileExists(public_path(ltrim($course->image, '/')));
});

test('course title is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.courses.store'), [])
        ->assertSessionHasErrors('title');
});

test('admin can view the edit form', function () {
    $course = WebCourse::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.courses.edit', $course))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Courses/Edit'));
});

test('admin can update a course', function () {
    $course = WebCourse::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.web.courses.update', $course), [
            'title' => 'Updated Course',
            'is_active' => 0,
        ])
        ->assertRedirect(route('app.web.courses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'title' => 'Updated Course',
        'is_active' => false,
    ]);
});

test('admin can delete a course', function () {
    $course = WebCourse::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.web.courses.destroy', $course))
        ->assertRedirect(route('app.web.courses.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});
