<?php

use App\Models\About;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.web.about.index'))->assertRedirect(route('app.login'));
});

test('admin can list about content', function () {
    About::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.about.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/About/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.web.about.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/About/Create'));
});

test('admin can store about content', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.about.store'), [
            'title' => 'About Us',
            'description' => 'We train the next generation of technicians.',
            'image' => UploadedFile::fake()->image('about.jpg'),
        ])
        ->assertRedirect(route('app.web.about.index'))
        ->assertSessionHas('success');

    $about = About::where('title', 'About Us')->first();

    $this->assertDatabaseHas('about', [
        'title' => 'About Us',
    ]);

    $this->assertMatchesRegularExpression('#^/uploads/hero/about-[a-zA-Z0-9]+-[A-Za-z0-9]{10}\.jpg$#', $about->image);
    $this->assertFileExists(public_path(ltrim($about->image, '/')));
});

test('about title and description are required', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.about.store'), [])
        ->assertSessionHasErrors(['title', 'description']);
});

test('admin can view the edit form', function () {
    $about = About::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.about.edit', $about))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/About/Edit'));
});

test('admin can update about content', function () {
    $about = About::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.web.about.update', $about), [
            'title' => 'Updated About',
            'description' => 'Updated description.',
        ])
        ->assertRedirect(route('app.web.about.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('about', [
        'id' => $about->id,
        'title' => 'Updated About',
    ]);
});

test('admin can delete about content', function () {
    $about = About::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.web.about.destroy', $about))
        ->assertRedirect(route('app.web.about.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('about', ['id' => $about->id]);
});
