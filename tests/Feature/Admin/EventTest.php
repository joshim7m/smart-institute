<?php

use App\Models\Event;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.web.events.index'))->assertRedirect(route('app.login'));
});

test('admin can list events', function () {
    Event::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.events.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Events/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.web.events.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Events/Create'));
});

test('admin can store an event', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.events.store'), [
            'title' => 'Annual Sports Day',
            'description' => 'Annual sports competition',
            'date' => '2025-12-10',
            'location' => 'Main Campus',
            'is_active' => 1,
        ])
        ->assertRedirect(route('app.web.events.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('events', [
        'title' => 'Annual Sports Day',
        'slug' => 'annual-sports-day',
        'is_active' => true,
    ]);
});

test('event title is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.events.store'), [])
        ->assertSessionHasErrors('title');
});

test('admin can view the edit form', function () {
    $event = Event::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.events.edit', $event))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Events/Edit'));
});

test('admin can update an event', function () {
    $event = Event::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.web.events.update', $event), [
            'title' => 'Updated Event',
            'is_active' => 0,
        ])
        ->assertRedirect(route('app.web.events.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'title' => 'Updated Event',
        'is_active' => false,
    ]);
});

test('admin can delete an event', function () {
    $event = Event::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.web.events.destroy', $event))
        ->assertRedirect(route('app.web.events.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('events', ['id' => $event->id]);
});
