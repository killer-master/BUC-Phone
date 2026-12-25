<?php

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    Event::fake([Registered::class]);

    $response = $this->post('/register', [
        'name' => 'Test User',
        'phone_number' => '+234 80 1234 5678',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('home.page'));
    $response->assertSessionHas('success', 'Registered Successful Test User!');
    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'phone_number' => '+234 80 1234 5678',
        'role' => 'user',
    ]);
    Event::assertDispatched(Registered::class);
});
