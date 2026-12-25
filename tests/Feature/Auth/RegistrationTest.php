<?php

// L'inscription publique est désactivée : seuls les admins créent les comptes clients.

test('registration screen is not available', function () {
    $this->get('/register')->assertNotFound();
});

test('visitors cannot register', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
});
