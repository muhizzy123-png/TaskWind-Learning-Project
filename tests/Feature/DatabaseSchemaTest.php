<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TeamRole;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

// Models arrive in BE-3, so these tests talk to the tables directly.
beforeEach(function () {
    $this->user = User::factory()->create();
    $this->teamId = DB::table('teams')->insertGetId(['name' => 'Wind']);
    DB::table('team_user')->insert(['team_id' => $this->teamId, 'user_id' => $this->user->id]);
    $this->projectId = DB::table('projects')->insertGetId(['team_id' => $this->teamId, 'name' => 'Launch']);
    $this->taskId = DB::table('tasks')->insertGetId([
        'project_id' => $this->projectId,
        'creator_id' => $this->user->id,
        'assignee_id' => $this->user->id,
        'title' => 'Write the docs',
    ]);
    DB::table('comments')->insert([
        'task_id' => $this->taskId,
        'user_id' => $this->user->id,
        'body' => 'On it',
    ]);
});

test('column defaults match the enums', function () {
    $task = DB::table('tasks')->find($this->taskId);

    expect($task->status)->toBe(TaskStatus::Todo->value)
        ->and($task->priority)->toBe(TaskPriority::Medium->value)
        ->and(DB::table('team_user')->value('role'))->toBe(TeamRole::Member->value);
});

test('a user cannot join the same team twice', function () {
    DB::table('team_user')->insert(['team_id' => $this->teamId, 'user_id' => $this->user->id]);
})->throws(UniqueConstraintViolationException::class);

test('deleting a team removes everything inside it but keeps its users', function () {
    DB::table('teams')->delete($this->teamId);

    foreach (['team_user', 'projects', 'tasks', 'comments'] as $table) {
        $this->assertDatabaseEmpty($table);
    }
    $this->assertModelExists($this->user);
});

test('deleting a user keeps their tasks and comments', function () {
    $this->user->delete();

    $this->assertDatabaseEmpty('team_user');
    $this->assertDatabaseHas('tasks', ['id' => $this->taskId, 'creator_id' => null, 'assignee_id' => null]);
    $this->assertDatabaseHas('comments', ['task_id' => $this->taskId, 'user_id' => null]);
});
