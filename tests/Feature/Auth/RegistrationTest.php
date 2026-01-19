<?php

use App\Models\User;

test('registration screen is disabled', function () {
    $this->get('/register')->assertStatus(404);
});

test('new users can not register (disabled)', function () {
    $this->post('/register', [
        'name' => 'Test',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertStatus(404);

    $this->assertGuest();
});
