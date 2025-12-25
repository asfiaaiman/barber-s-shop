<?php

use App\Models\User;

test('phone number is required for registration', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('phone');
    $this->assertGuest();
});

test('phone number must be exactly 10 characters', function () {
    $testCases = [
        '051234567',   // 9 digits
        '05123456789', // 11 digits
        '0512345',     // 7 digits
    ];

    foreach ($testCases as $phone) {
        $response = $this->post(route('register.store'), [
            'name' => 'Test User',
            'phone' => $phone,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertGuest();
    }
});

test('phone number must start with 05', function () {
    $invalidPhones = [
        '0612345678', // starts with 06
        '0412345678', // starts with 04
        '0712345678', // starts with 07
        '1234567890', // doesn't start with 0
    ];

    foreach ($invalidPhones as $phone) {
        $response = $this->post(route('register.store'), [
            'name' => 'Test User',
            'phone' => $phone,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertGuest();
    }
});

test('phone number must contain only digits', function () {
    $invalidPhones = [
        '05abc5678',
        '05123-5678',
        '05123 5678',
        '05-12345678',
    ];

    foreach ($invalidPhones as $phone) {
        $response = $this->post(route('register.store'), [
            'name' => 'Test User',
            'phone' => $phone,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertGuest();
    }
});

test('valid phone numbers can be registered', function () {
    $validPhones = [
        '0512345678',
        '0599999999',
        '0500000000',
        '0555555555',
    ];

    foreach ($validPhones as $phone) {
        $response = $this->post(route('register.store'), [
            'name' => 'Test User ' . $phone,
            'phone' => $phone,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'phone' => $phone,
        ]);

        // Logout for next iteration
        $this->post(route('logout'));
    }
});

test('users can login with valid phone number and password', function () {
    $user = User::factory()->withoutTwoFactor()->create([
        'phone' => '0512345678',
    ]);

    $response = $this->post(route('login.store'), [
        'phone' => '0512345678',
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users cannot login with non-existent phone number', function () {
    $response = $this->post(route('login.store'), [
        'phone' => '0599999999',
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('phone');
    $this->assertGuest();
});

test('users cannot login with correct phone but wrong password', function () {
    $user = User::factory()->create([
        'phone' => '0512345678',
    ]);

    $response = $this->post(route('login.store'), [
        'phone' => '0512345678',
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('phone');
    $this->assertGuest();
});

test('phone field is required for login', function () {
    $response = $this->post(route('login.store'), [
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('phone');
    $this->assertGuest();
});

test('password field is required for login', function () {
    $user = User::factory()->create([
        'phone' => '0512345678',
    ]);

    $response = $this->post(route('login.store'), [
        'phone' => '0512345678',
    ]);

    $response->assertSessionHasErrors('password');
    $this->assertGuest();
});

test('remember me functionality works with phone authentication', function () {
    $user = User::factory()->withoutTwoFactor()->create([
        'phone' => '0512345678',
    ]);

    $response = $this->post(route('login.store'), [
        'phone' => '0512345678',
        'password' => 'password',
        'remember' => true,
    ]);

    $this->assertAuthenticatedAs($user);
    $this->assertNotNull($user->fresh()->remember_token);
});

