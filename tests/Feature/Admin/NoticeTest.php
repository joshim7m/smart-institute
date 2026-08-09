<?php

use App\Models\Notice;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.web.notice.index'))->assertRedirect(route('app.login'));
});

test('admin can list notices', function () {
    Notice::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.notice.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Notice/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.web.notice.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Notice/Create'));
});

test('admin can store a notice', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.notice.store'), [
            'title' => 'Admission Open',
            'description' => 'Admissions for 2026 are now open.',
            'published_date' => '2026-01-01',
            'is_active' => 1,
        ])
        ->assertRedirect(route('app.web.notice.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('notices', [
        'title' => 'Admission Open',
        'slug' => 'admission-open',
        'is_active' => true,
    ]);
});

test('notice title is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.notice.store'), [])
        ->assertSessionHasErrors('title');
});

test('admin can view the edit form', function () {
    $notice = Notice::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.notice.edit', $notice))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Notice/Edit'));
});

test('admin can update a notice', function () {
    $notice = Notice::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.web.notice.update', $notice), [
            'title' => 'Updated Notice',
            'is_active' => 0,
        ])
        ->assertRedirect(route('app.web.notice.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('notices', [
        'id' => $notice->id,
        'title' => 'Updated Notice',
        'is_active' => false,
    ]);
});

test('admin can delete a notice', function () {
    $notice = Notice::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.web.notice.destroy', $notice))
        ->assertRedirect(route('app.web.notice.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('notices', ['id' => $notice->id]);
});
