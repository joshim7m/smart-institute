<?php

use App\Models\Setting;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->admin = $this->adminUser();
});

test('guests are redirected to login', function () {
    $this->get(route('app.settings.index'))->assertRedirect(route('app.login'));
});

test('non-admin users are forbidden', function () {
    $this->actingAs($this->trainerUser())
        ->get(route('app.settings.index'))
        ->assertForbidden();
});

test('admin can view settings', function () {
    Setting::create(['name' => 'site_name', 'value' => 'Smart Institute']);

    $this->actingAs($this->admin)
        ->get(route('app.settings.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('App/Settings/Index')
            ->where('settings.0.name', 'site_name')
            ->where('settings.0.value', 'Smart Institute'));
});

test('admin can create and update settings', function () {
    $setting = Setting::create(['name' => 'site_name', 'value' => 'Old Name']);

    $this->actingAs($this->admin)
        ->post(route('app.settings.update'), [
            'settings' => [
                ['id' => $setting->id, 'name' => 'site_name', 'value' => 'New Name'],
                ['id' => null, 'name' => 'site_phone', 'value' => '01700000000'],
            ],
        ])
        ->assertRedirect(route('app.settings.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('settings', ['name' => 'site_name', 'value' => 'New Name']);
    $this->assertDatabaseHas('settings', ['name' => 'site_phone', 'value' => '01700000000']);
});

test('admin can delete a setting', function () {
    $setting = Setting::create(['name' => 'site_name', 'value' => 'Smart Institute']);

    $this->actingAs($this->admin)
        ->post(route('app.settings.update'), [
            'settings' => [
                ['id' => $setting->id, 'name' => 'site_name', 'value' => 'Smart Institute', 'removed' => true],
            ],
        ])
        ->assertRedirect(route('app.settings.index'));

    $this->assertDatabaseMissing('settings', ['id' => $setting->id]);
});

test('settings names must be unique', function () {
    Setting::create(['name' => 'site_name', 'value' => 'Smart Institute']);

    $this->actingAs($this->admin)
        ->post(route('app.settings.update'), [
            'settings' => [
                ['id' => null, 'name' => 'site_name', 'value' => 'A'],
                ['id' => null, 'name' => 'site_name', 'value' => 'B'],
            ],
        ])
        ->assertSessionHasErrors('settings');
});

test('admin can upload a logo and favicon', function () {
    $this->actingAs($this->admin)
        ->post(route('app.settings.update'), [
            'settings' => [],
            'logo' => UploadedFile::fake()->image('logo.png', 100, 100),
            'favicon' => UploadedFile::fake()->image('favicon.png', 32, 32),
        ])
        ->assertRedirect(route('app.settings.index'))
        ->assertSessionHas('success');

    $logo = Setting::where('name', 'site_logo')->first();
    $favicon = Setting::where('name', 'site_favicon')->first();

    $this->assertMatchesRegularExpression('#^/uploads/settings/logo-[A-Za-z0-9]{10}\.png$#', $logo->value);
    $this->assertMatchesRegularExpression('#^/uploads/settings/favicon-[A-Za-z0-9]{10}\.png$#', $favicon->value);
    $this->assertFileExists(public_path(ltrim($logo->value, '/')));
    $this->assertFileExists(public_path(ltrim($favicon->value, '/')));
});
