<?php

namespace Database\Seeders;

use App\IdeaStatus;
use App\Models\Idea;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void{
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => 'password123',
        ]);

        $portfolio = Idea::factory()->create([
            'user_id' => $user->id,
            'title' => 'Update Flutter portfolio site',
            'description' => 'Move old projects off the homepage and add a **screenshots** section for newer apps.',
            'status' => IdeaStatus::InProgress,
            'links' => ['https://flutter.dev'],
        ]);

        $portfolio->steps()->createMany([
            ['description' => 'Take fresh screenshots of recent builds', 'completed' => true],
            ['description' => 'Clean up the projects json file', 'completed' => false],
            ['description' => 'Fix mobile nav spacing', 'completed' => false],
        ]);

        $workout = Idea::factory()->create([
            'user_id' => $user->id,
            'title' => 'Simple gym workout log',
            'description' => 'Just log sets and reps on my phone without signing up for another fitness app.',
            'status' => IdeaStatus::Pending,
            'links' => [],
        ]);

        $workout->steps()->create([
            'description' => 'Sketch out exercises + sets tables',
            'completed' => false,
        ]);

        Idea::factory()->create([
            'user_id' => $user->id,
            'title' => 'Invoice PDF script for freelance jobs',
            'description' => 'Quick script to fill client name, line items and totals into a printable html template.',
            'status' => IdeaStatus::Completed,
            'links' => [],
        ]);
    }
}
