<?php

namespace Database\Seeders;

use App\Enums\TeamRole;
use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed 10 users, 3 teams, 6 projects and 50 tasks.
     *
     * Log in as test@example.com / password. That user owns the first team.
     */
    public function run(): void
    {
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $users = User::factory(9)->create()->prepend($testUser);

        $projects = collect();

        foreach (Team::factory(3)->create() as $i => $team) {
            // A different owner per team, plus four other users as members.
            $owner = $users[$i];
            $team->members()->attach($owner, ['role' => TeamRole::Owner]);
            $team->members()->attach($users->except($owner->id)->random(4), ['role' => TeamRole::Member]);

            $projects = $projects->concat(Project::factory(2)->for($team)->create());
        }

        $nextPosition = [];

        foreach (range(0, 49) as $i) {
            $project = $projects[$i % $projects->count()];
            $members = $project->team->members;

            // Only team members create, receive and discuss a task.
            $task = Task::factory()->for($project)->make([
                'creator_id' => $members->random()->id,
                'assignee_id' => fake()->boolean(80) ? $members->random()->id : null,
            ]);

            // Number the cards 0, 1, 2... inside each Kanban column.
            $column = $project->id.'-'.$task->status->value;
            $task->position = $nextPosition[$column] ??= 0;
            $nextPosition[$column]++;
            $task->save();

            Comment::factory(fake()->numberBetween(0, 3))
                ->for($task)
                ->state(fn () => ['user_id' => $members->random()->id])
                ->create();
        }
    }
}
