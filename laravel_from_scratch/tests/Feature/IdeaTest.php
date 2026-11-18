<?php

use App\Models\User;

test('guests get redirected to login', function (){
    $this->get('/ideas')->assertRedirect('/login');
});

test('logged in user can create an idea', function () {
    $user = User::factory()->create();

    $res = $this->actingAs($user)->post('/ideas', [
        'title' => 'Flutter portfolio refresh',
        'description' => 'Clean up old links and add screenshots.',
        'status' => 'in_progress',
        'links' => ['https://flutter.dev'],
        'steps' => ['Update json', 'Take screenshots'],
    ]);

    $res->assertRedirect('/ideas');

    $this->assertDatabaseHas('ideas', [
        'user_id' => $user->id,
        'title' => 'Flutter portfolio refresh',
        'status' => 'in_progress',
    ]);

    $idea = $user->ideas()->first();
    expect($idea->steps)->toHaveCount(2);
    expect($idea->links)->toBe(['https://flutter.dev']);
});
