<?php

use App\Models\User;

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertStatus(200);
});

test('new users can register with phone number', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'phone' => '0512345678',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
    
    $this->assertDatabaseHas('users', [
        'name' => 'Test User',
        'phone' => '0512345678',
    ]);
});

test('phone number must be 10 digits starting with 05', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'phone' => '1234567890',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('phone');
    $this->assertGuest();
});

test('phone number must be exactly 10 digits', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'phone' => '051234567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('phone');
    $this->assertGuest();
});

test('phone number must start with 05', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'phone' => '0612345678',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('phone');
    $this->assertGuest();
});

test('phone number must be unique', function () {
    User::factory()->create([
        'phone' => '0512345678',
    ]);

    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'phone' => '0512345678',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('phone');
    $this->assertGuest();
});

test('password confirmation must match', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Test User',
        'phone' => '0512345678',
        'password' => 'password',
        'password_confirmation' => 'different-password',
    ]);

    $response->assertSessionHasErrors('password');
    $this->assertGuest();
});