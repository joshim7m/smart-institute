<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get(route('app.login'));

    $response->assertOk();
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->admin()->create();

    $response = $this->post(route('app.login'), [
        'phone' => $user->phone,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('app.dashboard', absolute: false));
});

test('trainers are redirected to their own dashboard after login', function () {
    $trainer = User::factory()->trainer()->create();

    $response = $this->post(route('app.login'), [
        'phone' => $trainer->phone,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('app.trainer.dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post(route('app.login'), [
        'phone' => $user->phone,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can not authenticate when their account is disabled', function () {
    $user = User::factory()->create(['is_active' => false]);

    $this->post(route('app.login'), [
        'phone' => $user->phone,
        'password' => 'password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('app.logout'));

    $this->assertGuest();
    $response->assertRedirect('/');
});
