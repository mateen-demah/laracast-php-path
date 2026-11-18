<?php

namespace App\Actions;

use App\Models\User;

class CreateIdea
{
    public function handle(User $user, array $attributes){
        $links = [];
        foreach ($attributes['links'] ?? [] as $link) {
            if (trim((string) $link) !== '') {
                $links[] = trim($link);
            }
        }

        $idea = $user->ideas()->create([
            'title' => $attributes['title'],
            'description' => $attributes['description'] ?? null,
            'status' => $attributes['status'],
            'links' => $links,
        ]);

        foreach($attributes['steps'] ?? [] as $step){
            $text = trim((string) $step);
            if ($text !== '') {
                $idea->steps()->create([
                    'description' => $text,
                ]);
            }
        }

        return $idea;
    }
}
