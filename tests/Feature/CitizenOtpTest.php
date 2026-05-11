<?php

use App\Models\OtpVerification;
use App\Models\User;

test('citizen login page loads', function () {
    $this->get(route('login'))->assertOk();
});

test('send otp creates verification record', function () {
    $this->post(route('otp.send'), ['phone' => '9876543210'])
        ->assertRedirect();

    expect(OtpVerification::where('phone', '9876543210')->exists())->toBeTrue();
});

test('send otp rejects invalid phone number', function () {
    $this->post(route('otp.send'), ['phone' => '1234567890'])
        ->assertSessionHasErrors('phone');
});

test('send otp invalidates previous record for same phone', function () {
    OtpVerification::create([
        'phone'      => '9876543210',
        'otp'        => '1234',
        'expires_at' => now()->addMinutes(10),
    ]);

    $this->post(route('otp.send'), ['phone' => '9876543210']);

    expect(OtpVerification::where('phone', '9876543210')->count())->toBe(1);
});

test('verify otp logs in existing citizen', function () {
    $user = User::factory()->citizen()->create(['phone' => '9876543210']);

    OtpVerification::create([
        'phone'      => '9876543210',
        'otp'        => '8888',
        'expires_at' => now()->addMinutes(10),
    ]);

    $this->post(route('otp.verify'), ['phone' => '9876543210', 'otp' => '8888'])
        ->assertRedirect('/');

    $this->assertAuthenticatedAs($user);
});

test('verify otp creates new citizen user if not found', function () {
    OtpVerification::create([
        'phone'      => '9123456789',
        'otp'        => '8888',
        'expires_at' => now()->addMinutes(10),
    ]);

    $this->post(route('otp.verify'), [
        'phone' => '9123456789',
        'otp'   => '8888',
        'name'  => 'Rajan',
    ])->assertRedirect('/');

    $user = User::where('phone', '9123456789')->first();
    expect($user)->not->toBeNull()
        ->and($user->name)->toBe('Rajan')
        ->and($user->role)->toBe('citizen');
});

test('verify otp fails with wrong otp', function () {
    OtpVerification::create([
        'phone'      => '9876543210',
        'otp'        => '8888',
        'expires_at' => now()->addMinutes(10),
    ]);

    $this->post(route('otp.verify'), ['phone' => '9876543210', 'otp' => '0000'])
        ->assertSessionHasErrors('otp');

    $this->assertGuest();
});

test('verify otp fails with expired otp', function () {
    OtpVerification::create([
        'phone'      => '9876543210',
        'otp'        => '8888',
        'expires_at' => now()->subMinute(),
    ]);

    $this->post(route('otp.verify'), ['phone' => '9876543210', 'otp' => '8888'])
        ->assertSessionHasErrors('otp');
});

test('authenticated user is redirected away from login', function () {
    $user = User::factory()->citizen()->create(['phone' => '9876543210']);

    $this->actingAs($user)
        ->get(route('login'))
        ->assertRedirect('/');
});
