<?php

use App\Models\User;
use App\Services\Otp\OtpService;

test('phone verification screen can be rendered', function () {
    $response = $this->get(route('app.verify-phone'));

    $response->assertOk();
});

test('phone can be verified with valid code', function () {
    $user = User::factory()->unverified()->create();

    $code = app(OtpService::class)->send($user->phone, 'register');

    $response = $this->post(route('app.verify-phone.store'), [
        'phone' => $user->phone,
        'code' => $code,
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('app.login'));

    expect($user->fresh()->phone_verified_at)->not->toBeNull();
});

test('phone is not verified with invalid code', function () {
    $user = User::factory()->unverified()->create();

    app(OtpService::class)->send($user->phone, 'register');

    $response = $this->post(route('app.verify-phone.store'), [
        'phone' => $user->phone,
        'code' => '000000',
    ]);

    $response->assertSessionHasErrors('code');

    expect($user->fresh()->phone_verified_at)->toBeNull();
});

test('phone cannot be verified for an unknown account', function () {
    $response = $this->post(route('app.verify-phone.store'), [
        'phone' => '01700000000',
        'code' => '123456',
    ]);

    $response->assertSessionHasErrors('phone');
});
