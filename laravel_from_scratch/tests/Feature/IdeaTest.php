<?php

use App\Models\User;
use App\Models\Idea;
use App\Models\Step;
use App\IdeaStatus;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use App\Notifications\IdeaCreated;

test('guests get redirected to login', function (){
    $this->get('/ideas')->assertRedirect('/login');
});

test('logged in user can create an idea', function () {
    # fake notifications so tests dont try to send mail
    Notification::fake();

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
    Notification::assertSentTo($user, IdeaCreated::class);
});

test('uploading a featured image saves it', function (){
    // Fake public disk so tests don't leave images in storage/app/public
    Storage::fake('public');
    Notification::fake();

    $user = User::factory()->create();
    $img = UploadedFile::fake()->image('thumb.jpg');

    $this->actingAs($user)->post('/ideas', [
        'title' => 'App mockup',
        'status' => 'pending',
        'image' => $img,
    ])->assertRedirect('/ideas');

    $idea = $user->ideas()->first();
    expect($idea->image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($idea->image_path);
});

test('filtering by status and searching works', function () {
    $user = User::factory()->create();

    Idea::factory()->create([
        'user_id' => $user->id,
        'title' => 'Gym workout log',
        'status' => IdeaStatus::Pending,
    ]);

    Idea::factory()->create([
        'user_id' => $user->id,
        'title' => 'Invoice script',
        'status' => IdeaStatus::Completed,
    ]);

    $this->actingAs($user)
        ->get('/ideas?status=completed')
        ->assertStatus(200)
        ->assertSee('Invoice script')
        ->assertDontSee('Gym workout log');

    $this->actingAs($user)
        ->get('/ideas?q=Gym')
        ->assertStatus(200)
        ->assertSee('Gym workout log')
        ->assertDontSee('Invoice script');
});

test('user can update and delete their own idea', function (){
    $user = User::factory()->create();
    $idea = Idea::factory()->create([
        'user_id' => $user->id,
        'title' => 'First draft',
        'status' => IdeaStatus::Pending,
    ]);

    $this->actingAs($user)->patch("/ideas/{$idea->id}", [
        'title' => 'Renamed idea',
        'description' => 'Some extra notes',
        'status' => 'completed',
        'links' => ['https://dart.dev'],
    ])->assertRedirect("/ideas/{$idea->id}");

    $idea->refresh();
    expect($idea->title)->toBe('Renamed idea');
    expect($idea->status)->toBe(IdeaStatus::Completed);

    $this->actingAs($user)->delete("/ideas/{$idea->id}")->assertRedirect('/ideas');
    $this->assertDatabaseMissing('ideas', ['id' => $idea->id]);
});

test('cant view or edit someone elses idea', function (){
    # make sure another user gets 403
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $idea = Idea::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($other)->get("/ideas/{$idea->id}")->assertStatus(403);
    $this->actingAs($other)->patch("/ideas/{$idea->id}", [
        'title' => 'Changed',
        'status' => 'pending',
    ])->assertStatus(403);
    $this->actingAs($other)->delete("/ideas/{$idea->id}")->assertStatus(403);
});

test('adding, toggling and deleting steps works', function () {
    $user = User::factory()->create();
    $idea = Idea::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post("/ideas/{$idea->id}/steps", ['description' => 'First task'])
        ->assertRedirect();

    $step = $idea->steps()->first();
    expect($step->completed)->toBeFalse();

    $this->actingAs($user)->patch("/steps/{$step->id}")->assertRedirect();
    expect($step->fresh()->completed)->toBeTrue();

    $this->actingAs($user)->delete("/steps/{$step->id}")->assertRedirect();
    expect(Step::find($step->id))->toBeNull();
});
