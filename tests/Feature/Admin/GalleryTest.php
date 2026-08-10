<?php

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.web.gallery.index'))->assertRedirect(route('app.login'));
});

test('admin can list gallery images', function () {
    Gallery::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.gallery.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Gallery/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.web.gallery.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Gallery/Create'));
});

test('admin can store a gallery image', function () {
    $category = GalleryCategory::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('app.web.gallery.store'), [
            'title' => 'Lab Session',
            'image' => UploadedFile::fake()->image('lab.jpg'),
            'category_id' => $category->id,
        ])
        ->assertRedirect(route('app.web.gallery.index'))
        ->assertSessionHas('success');

    $gallery = Gallery::where('title', 'Lab Session')->first();

    $this->assertDatabaseHas('galleries', [
        'title' => 'Lab Session',
        'category_id' => $category->id,
    ]);

    $this->assertMatchesRegularExpression('#^/uploads/hero/gallery-[a-zA-Z0-9]+-[A-Za-z0-9]{10}\.jpg$#', $gallery->image);
    $this->assertFileExists(public_path(ltrim($gallery->image, '/')));
});

test('gallery image is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.gallery.store'), [])
        ->assertSessionHasErrors('image');
});

test('admin can delete a gallery image', function () {
    $gallery = Gallery::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.web.gallery.destroy', $gallery))
        ->assertRedirect(route('app.web.gallery.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
});
