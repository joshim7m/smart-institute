<?php

use App\Models\GalleryCategory;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.web.gallery-categories.index'))->assertRedirect(route('app.login'));
});

test('admin can list gallery categories', function () {
    GalleryCategory::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.gallery-categories.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/GalleryCategories/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.web.gallery-categories.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/GalleryCategories/Create'));
});

test('admin can store a gallery category', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.gallery-categories.store'), [
            'name' => 'Workshops',
        ])
        ->assertRedirect(route('app.web.gallery-categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('gallery_categories', [
        'name' => 'Workshops',
        'slug' => 'workshops',
    ]);
});

test('category name is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.gallery-categories.store'), [])
        ->assertSessionHasErrors('name');
});

test('admin can view the edit form', function () {
    $category = GalleryCategory::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.gallery-categories.edit', $category))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/GalleryCategories/Edit'));
});

test('admin can update a gallery category', function () {
    $category = GalleryCategory::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.web.gallery-categories.update', $category), [
            'name' => 'Events',
        ])
        ->assertRedirect(route('app.web.gallery-categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('gallery_categories', [
        'id' => $category->id,
        'name' => 'Events',
        'slug' => 'events',
    ]);
});

test('admin can delete a gallery category', function () {
    $category = GalleryCategory::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.web.gallery-categories.destroy', $category))
        ->assertRedirect(route('app.web.gallery-categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('gallery_categories', ['id' => $category->id]);
});
