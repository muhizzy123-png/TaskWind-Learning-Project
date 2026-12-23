<?php

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        $verb = fake()->randomElement(['Design', 'Build', 'Review', 'Test', 'Fix', 'Document']);
        $subject = fake()->randomElement(['login page', 'dashboard', 'email template', 'search filter', 'report export', 'signup form', 'navigation menu']);

        return [
            'project_id' => Project::factory(),
            'creator_id' => User::factory(),
            'assignee_id' => null,
            'title' => "$verb the $subject",
            'description' => fake()->optional()->paragraph(),
            'status' => fake()->randomElement(TaskStatus::cases()),
            'priority' => fake()->randomElement(TaskPriority::cases()),
            'due_date' => fake()->optional(0.8)->dateTimeBetween('-1 week', '+1 month'),
        ];
    }
}
