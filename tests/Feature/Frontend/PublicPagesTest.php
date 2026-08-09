<?php

use App\Models\About;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\Institute;
use App\Models\Notice;
use App\Models\WebCourse;

test('courses index renders for guests', function () {
    $this->get(route('courses'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Courses'));
});

test('a guest can view an active course', function () {
    $course = WebCourse::factory()->active()->create();

    $this->get(route('courses.show', $course))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Courses/Show'));
});

test('an inactive course returns 404', function () {
    $course = WebCourse::factory()->inactive()->create();

    $this->get(route('courses.show', $course))->assertNotFound();
});

test('about page renders for guests', function () {
    About::factory()->create();
    Institute::factory()->create();

    $this->get(route('about'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('About'));
});

test('gallery page renders for guests', function () {
    $category = GalleryCategory::factory()->create();
    Gallery::factory()->create(['category_id' => $category->id]);

    $this->get(route('gallery'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Gallery'));

    $this->get(route('gallery', ['category' => $category->id]))
        ->assertOk();
});

test('notice page renders for guests', function () {
    Notice::factory()->active()->create();

    $this->get(route('notice'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Notice'));
});

test('events page renders for guests', function () {
    Event::factory()->active()->create(['date' => now()->addDay()]);

    $this->get(route('events'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Events'));
});

test('contact page renders for guests', function () {
    $this->get(route('contact'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Contact'));
});
