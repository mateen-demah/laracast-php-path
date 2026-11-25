<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\IdeaStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Idea extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $attributes = [
        'status' => IdeaStatus::Pending->value,
        'links' => '[]',
    ];

    protected function casts(): array{
        return [
            'links' => 'array',
            'status' => IdeaStatus::class,
        ];
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function steps(){
        return $this->hasMany(Step::class);
    }

    // Accessor so Blade can read $idea->formatted_description
    protected function formattedDescription(): Attribute{
        return Attribute::get(function ($value, $attributes){
            $desc = $attributes['description'] ?? '';

            return str($desc)->markdown([
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]);
        });
    }

    public static function statusCounts(User $user){
        $counts = [];
        $total = 0;

        foreach (IdeaStatus::cases() as $status) {
            $count = $user->ideas()->where('status', $status->value)->count();
            $counts[$status->value] = $count;
            $total += $count;
        }

        $counts['all'] = $total;

        return collect($counts);
    }
}
