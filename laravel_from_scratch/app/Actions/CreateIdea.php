<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use App\Notifications\IdeaCreated;

class CreateIdea
{
    public function handle(User $user, array $attributes){
        $links = [];
        foreach ($attributes['links'] ?? [] as $link) {
            if (trim((string) $link) !== '') {
                $links[] = trim($link);
            }
        }

        $data = [
            'title' => $attributes['title'],
            'description' => $attributes['description'] ?? null,
            'status' => $attributes['status'],
            'links' => $links,
        ];

        if(!empty($attributes['image']) && $attributes['image'] instanceof UploadedFile){
            $data['image_path'] = $attributes['image']->store('ideas', 'public');
        }

        $idea = $user->ideas()->create($data);

        foreach($attributes['steps'] ?? [] as $step){
            $text = trim((string) $step);
            if ($text !== '') {
                $idea->steps()->create([
                    'description' => $text,
                ]);
            }
        }

        $user->notify(new IdeaCreated($idea));

        return $idea;
    }
}
