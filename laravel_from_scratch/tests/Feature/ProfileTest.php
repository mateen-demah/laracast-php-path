<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('user can update their profile', function (){
    $user = User::factory()->create([
        'name' => 'Old Name',
        'email' => 'old@example.com',
        'password' => 'oldpassword123'
    ]);

    $this->actingAs($user)->get('/profile')->assertStatus(200);

    $this->actingAs($user)->patch('/profile', [
        'name' => 'Mateen',
        'email' => 'mateen@example.com',
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123'
    ])->assertRedirect('/profile');

    $user->refresh();
    expect($user->name)->toBe('Mateen');
    expect($user->email)->toBe('mateen@example.com');
    expect(Hash::check('newpassword123', $user->password))->toBeTrue();
});
