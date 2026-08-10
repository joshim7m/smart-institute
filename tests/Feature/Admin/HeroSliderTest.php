<?php

use App\Models\HeroSlider;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.web.hero.index'))->assertRedirect(route('app.login'));
});

test('admin can list hero sliders', function () {
    HeroSlider::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.hero.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Hero/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.web.hero.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Hero/Create'));
});

test('admin can store a hero slider', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.hero.store'), [
            'title' => 'Welcome',
            'subtitle' => 'Join us today',
            'image' => UploadedFile::fake()->image('welcome.jpg'),
            'button_text' => 'Admission',
            'button_url' => '/admission',
            'sort_order' => 1,
            'is_active' => 1,
        ])
        ->assertRedirect(route('app.web.hero.index'))
        ->assertSessionHas('success');

    $slider = HeroSlider::where('title', 'Welcome')->first();

    $this->assertDatabaseHas('hero_sliders', [
        'title' => 'Welcome',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $this->assertMatchesRegularExpression('#^/uploads/hero/hero-[a-zA-Z0-9]+-[A-Za-z0-9]{10}\.jpg$#', $slider->image);
    $this->assertFileExists(public_path(ltrim($slider->image, '/')));
});

test('hero image is required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.hero.store'), [])
        ->assertSessionHasErrors('image');
});

test('admin can view the edit form', function () {
    $slider = HeroSlider::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.hero.edit', $slider))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/Hero/Edit'));
});

test('admin can update a hero slider', function () {
    $slider = HeroSlider::factory()->create();

    $this->actingAs($this->admin)
        ->put(route('app.web.hero.update', $slider), [
            'title' => 'Updated Hero',
            'is_active' => 0,
        ])
        ->assertRedirect(route('app.web.hero.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('hero_sliders', [
        'id' => $slider->id,
        'title' => 'Updated Hero',
        'is_active' => false,
    ]);
});

test('admin can delete a hero slider', function () {
    $slider = HeroSlider::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.web.hero.destroy', $slider))
        ->assertRedirect(route('app.web.hero.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('hero_sliders', ['id' => $slider->id]);
});
