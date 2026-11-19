<?php

namespace App\Actions;

use App\Models\Idea;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class UpdateIdea
{
    public function handle(Idea $idea, array $attributes){
        $links = [];
        foreach($attributes['links'] ?? [] as $link){
            if(trim((string) $link) !== ''){
                $links[] = trim($link);
            }
        }

        $data = [
            'title' => $attributes['title'],
            'description' => $attributes['description'] ?? null,
            'status' => $attributes['status'],
            'links' => $links,
        ];

        if(!empty($attributes['remove_image']) && $idea->image_path){
            Storage::disk('public')->delete($idea->image_path);
            $data['image_path'] = null;
        }

        if (!empty($attributes['image']) && $attributes['image'] instanceof UploadedFile) {
            if($idea->image_path){
                Storage::disk('public')->delete($idea->image_path);
            }

            $data['image_path'] = $attributes['image']->store('ideas', 'public');
        }

        $idea->update($data);

        return $idea;
    }
}
