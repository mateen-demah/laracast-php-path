<?php

use App\Models\User;

# RefreshDatabase is enabled in tests/Pest.php so each test gets a clean sqlite db
test('guest can register an account', function () {
    $res = $this->post('/register', [
        'name' => 'Mateen',
        'email' => 'mateen@example.com',
        'password' => 'password123',
    ]);

    $res->assertRedirect('/ideas');
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'mateen@example.com',
    ]);
});

test('cant register with an email that is already taken', function (){
    User::factory()->create(['email' => 'mateen@example.com']);

    $res = $this->post('/register', [
        'name' => 'Another User',
        'email' => 'mateen@example.com',
        'password' => 'password123',
    ]);

    $res->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('user can log in and log out', function () {
    $user = User::factory()->create(['password' => 'password123']);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ])->assertRedirect('/ideas');

    $this->assertAuthenticatedAs($user);

    $this->post('/logout')->assertRedirect('/login');
    $this->assertGuest();
});
