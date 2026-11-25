<?php

use App\Models\Idea;
use App\IdeaStatus;

test('new idea defaults to pending status', function (){
    $idea = new Idea;

    expect($idea->status)->toBe(IdeaStatus::Pending);
    expect($idea->status->label())->toBe('Pending');
});

test('idea can have steps', function (){
    $idea = Idea::factory()->create();

    $idea->steps()->create([
        'description' => 'First step',
    ]);

    expect($idea->fresh()->steps)->toHaveCount(1);
    expect($idea->fresh()->steps->first()->completed)->toBeFalse();
});

test('markdown description strips script tags', function (){
    $idea = new Idea([
        'description' => 'hello **world** <script>alert("hi")</script>',
    ]);

    $html = (string) $idea->formatted_description;
    expect($html)->toContain('<strong>world</strong>');
    expect($html)->not->toContain('<script>');
});
