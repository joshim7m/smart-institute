<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('app.profile.edit'));

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('app.profile.update'), [
            'name' => 'Test User',
            'phone' => '01700000000',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('app.profile.edit'));

    $user->refresh();

    expect($user->name)->toBe('Test User');
    expect($user->phone)->toBe('01700000000');
});

test('password can be updated from the profile', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('app.profile.update'), [
            'name' => $user->name,
            'phone' => $user->phone,
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response->assertSessionHasNoErrors();

    expect(Hash::check('new-password', $user->refresh()->password))->toBeTrue();
});

test('password is not updated with an incorrect current password', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('app.profile.update'), [
            'name' => $user->name,
            'phone' => $user->phone,
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response->assertForbidden();

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});
