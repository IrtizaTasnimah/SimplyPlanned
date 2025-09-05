<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\Project;
use App\Models\User;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first user and project for demo
        $user = User::first();
        $project = Project::first();
        
        if (!$user || !$project) {
            $this->command->warn('No users or projects found. Please create users and projects first.');
            return;
        }

        // Create some root comments
        $comment1 = Comment::create([
            'content' => 'This is a great project! Looking forward to seeing the progress.',
            'user_id' => $user->id,
            'commentable_type' => 'App\Models\Project',
            'commentable_id' => $project->id,
            'parent_id' => null,
            'depth' => 0,
        ]);

        $comment2 = Comment::create([
            'content' => 'I have some suggestions for the design phase. Should we schedule a meeting?',
            'user_id' => $user->id,
            'commentable_type' => 'App\Models\Project',
            'commentable_id' => $project->id,
            'parent_id' => null,
            'depth' => 0,
        ]);

        // Create some replies
        Comment::create([
            'content' => 'Thanks for the feedback! Yes, let\'s schedule a meeting for next week.',
            'user_id' => $user->id,
            'commentable_type' => 'App\Models\Project',
            'commentable_id' => $project->id,
            'parent_id' => $comment2->id,
            'depth' => 1,
        ]);

        Comment::create([
            'content' => 'I agree! This project has a lot of potential.',
            'user_id' => $user->id,
            'commentable_type' => 'App\Models\Project',
            'commentable_id' => $project->id,
            'parent_id' => $comment1->id,
            'depth' => 1,
        ]);

        $this->command->info('Sample comments created successfully!');
    }
}
