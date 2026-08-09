<?php

use App\Models\User;
use App\Services\Otp\OtpProvider;
use Illuminate\Support\Facades\Hash;
use Tests\Support\FakeOtpProvider;

test('reset password screen can be rendered', function () {
    $response = $this->get(route('app.password.request'));

    $response->assertOk();
});

test('reset password code can be requested', function () {
    $fake = new FakeOtpProvider;
    $this->app->instance(OtpProvider::class, $fake);

    $user = User::factory()->create();

    $response = $this->post(route('app.password.email'), ['phone' => $user->phone]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('app.password.reset', ['phone' => $user->phone]));

    expect($fake->lastPhone)->toBe($user->phone);
    expect($fake->lastPurpose)->toBe('reset');
});

test('reset password screen can be rendered after requesting a code', function () {
    $user = User::factory()->create();

    $this->post(route('app.password.email'), ['phone' => $user->phone]);

    $response = $this->get(route('app.password.reset', ['phone' => $user->phone]));

    $response->assertOk();
});

test('password can be reset with valid code', function () {
    $fake = new FakeOtpProvider;
    $this->app->instance(OtpProvider::class, $fake);

    $user = User::factory()->create();

    $this->post(route('app.password.email'), ['phone' => $user->phone]);

    $response = $this->post(route('app.password.store'), [
        'phone' => $user->phone,
        'code' => $fake->lastCode,
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('app.login'));

    expect(Hash::check('new-password', $user->refresh()->password))->toBeTrue();
});

test('password is not reset with invalid code', function () {
    $fake = new FakeOtpProvider;
    $this->app->instance(OtpProvider::class, $fake);

    $user = User::factory()->create();

    $this->post(route('app.password.email'), ['phone' => $user->phone]);

    $response = $this->post(route('app.password.store'), [
        'phone' => $user->phone,
        'code' => '000000',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertSessionHasErrors('code');

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});
