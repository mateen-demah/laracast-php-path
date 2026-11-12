<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Step extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $attributes = [
        'completed' => false,
    ];

    protected function casts(): array{
        return [
            'completed' => 'boolean',
        ];
    }

    public function idea(){
        return $this->belongsTo(Idea::class);
    }
}
