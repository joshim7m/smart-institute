<?php

use App\Models\SocialLinkSetting;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.web.social-links.index'))->assertRedirect(route('app.login'));
});

test('admin can list social links', function () {
    SocialLinkSetting::factory()->create();

    $this->actingAs($this->admin)
        ->get(route('app.web.social-links.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/SocialLinks/Index'));
});

test('admin can view the create form', function () {
    $this->actingAs($this->admin)
        ->get(route('app.web.social-links.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('App/Web/SocialLinks/Create'));
});

test('admin can store a social link', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.social-links.store'), [
            'platform' => 'Facebook',
            'url' => 'https://facebook.com/smart-institute',
        ])
        ->assertRedirect(route('app.web.social-links.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('social_link_settings', [
        'platform' => 'Facebook',
        'url' => 'https://facebook.com/smart-institute',
    ]);
});

test('platform and url are required for storage', function () {
    $this->actingAs($this->admin)
        ->post(route('app.web.social-links.store'), [])
        ->assertSessionHasErrors(['platform', 'url']);
});

test('admin can delete a social link', function () {
    $link = SocialLinkSetting::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('app.web.social-links.destroy', $link))
        ->assertRedirect(route('app.web.social-links.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('social_link_settings', ['id' => $link->id]);
});
