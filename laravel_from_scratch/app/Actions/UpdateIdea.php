<?php

namespace App\Actions;

use App\Models\Idea;

class UpdateIdea
{
    public function handle(Idea $idea, array $attributes){
        $links = [];
        foreach($attributes['links'] ?? [] as $link){
            if(trim((string) $link) !== ''){
                $links[] = trim($link);
            }
        }

        $idea->update([
            'title' => $attributes['title'],
            'description' => $attributes['description'] ?? null,
            'status' => $attributes['status'],
            'links' => $links,
        ]);

        return $idea;
    }
}
