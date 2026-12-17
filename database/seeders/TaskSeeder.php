<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // Create or retrieve the demo user.
        $user = User::query()->updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('DemoPassword123!'),
            ]
        );

        // Demo tasks.
        $tasks = [
            [
                'title' => 'Learn Laravel fundamentals',
                'description' => 'Study routing, controllers, models, and Blade templates.',
                'is_completed' => true,
            ],
            [
                'title' => 'Build a Todo application',
                'description' => 'Create a task management application using Laravel.',
                'is_completed' => true,
            ],
            [
                'title' => 'Implement user authentication',
                'description' => 'Add registration, login, logout, and protected routes.',
                'is_completed' => true,
            ],
            [
                'title' => 'Improve application UI',
                'description' => 'Make the application responsive for desktop, tablet, and mobile.',
                'is_completed' => false,
            ],
            [
                'title' => 'Write project documentation',
                'description' => 'Prepare README with installation and usage instructions.',
                'is_completed' => false,
            ],
            [
                'title' => 'Learn automated testing',
                'description' => 'Write feature tests for authentication and task management.',
                'is_completed' => false,
            ],
            [
                'title' => 'Deploy the application',
                'description' => 'Configure production environment and publish the application.',
                'is_completed' => false,
            ],
            [
                'title' => 'Review database relationships',
                'description' => 'Practice Eloquent one-to-many relationships.',
                'is_completed' => true,
            ],
            [
                'title' => 'Explore Laravel validation',
                'description' => 'Practice validating incoming HTTP requests.',
                'is_completed' => false,
            ],
            [
                'title' => 'Prepare portfolio projects',
                'description' => 'Document and publish completed development projects.',
                'is_completed' => false,
            ],
        ];

        foreach ($tasks as $task) {
            $user->tasks()->updateOrCreate(
                ['title' => $task['title']],
                [
                    'description' => $task['description'],
                    'is_completed' => $task['is_completed'],
                ]
            );
        }
    }
}
