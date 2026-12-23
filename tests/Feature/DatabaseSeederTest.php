<?php

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;

test('each factory creates a valid record on its own', function (string $model) {
    $this->assertModelExists($model::factory()->create());
})->with([Team::class, Project::class, Task::class, Comment::class]);

test('the seeder builds a consistent demo workspace', function () {
    $this->seed();

    expect(User::count())->toBe(10)
        ->and(Team::count())->toBe(3)
        ->and(Project::count())->toBe(6)
        ->and(Task::count())->toBe(50)
        ->and(User::firstWhere('email', 'test@example.com')->teams)->not->toBeEmpty();

    foreach (Team::with('members', 'owners', 'tasks.comments')->get() as $team) {
        expect($team->owners)->toHaveCount(1)
            ->and($team->members)->toHaveCount(5);

        $people = $team->tasks->pluck('creator_id')
            ->concat($team->tasks->pluck('assignee_id')->filter())
            ->concat($team->tasks->flatMap->comments->pluck('user_id'));

        expect($people->diff($team->members->modelKeys()))->toBeEmpty();
    }

    foreach (Task::all()->groupBy(fn (Task $task) => $task->project_id.$task->status->value) as $column) {
        expect($column->pluck('position')->sort()->values()->all())->toBe(range(0, $column->count() - 1));
    }
});
