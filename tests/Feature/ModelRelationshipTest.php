<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TeamRole;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->owner = User::factory()->create();
    $this->member = User::factory()->create();

    $this->team = Team::create(['name' => 'Wind']);
    $this->team->members()->attach($this->owner, ['role' => TeamRole::Owner]);
    $this->team->members()->attach($this->member);

    $this->project = $this->team->projects()->create(['name' => 'Launch']);

    $this->task = $this->project->tasks()->make(['title' => 'Write the docs', 'due_date' => '2027-01-15']);
    $this->task->creator()->associate($this->owner);
    $this->task->assignee()->associate($this->member);
    $this->task->save();

    $this->comment = $this->task->comments()->make(['body' => 'On it']);
    $this->comment->user()->associate($this->member);
    $this->comment->save();
});

test('a team reaches its members, owners, projects and tasks', function () {
    expect($this->team->members)->toHaveCount(2)
        ->and($this->team->owners->modelKeys())->toBe([$this->owner->id])
        ->and($this->team->projects->modelKeys())->toBe([$this->project->id])
        ->and($this->team->tasks->modelKeys())->toBe([$this->task->id]);
});

test('a membership role is an enum', function () {
    expect($this->owner->teams->first()->pivot->role)->toBe(TeamRole::Owner)
        ->and($this->member->teams->first()->pivot->role)->toBe(TeamRole::Member);
});

test('a task reaches its project, people and comments', function () {
    $task = $this->task->fresh();

    expect($task->project->team->is($this->team))->toBeTrue()
        ->and($task->creator->is($this->owner))->toBeTrue()
        ->and($task->assignee->is($this->member))->toBeTrue()
        ->and($task->comments->first()->user->is($this->member))->toBeTrue();
});

test('a user reaches their tasks and comments', function () {
    expect($this->owner->createdTasks->modelKeys())->toBe([$this->task->id])
        ->and($this->owner->assignedTasks)->toBeEmpty()
        ->and($this->member->assignedTasks->modelKeys())->toBe([$this->task->id])
        ->and($this->member->comments->first()->task->is($this->task))->toBeTrue();
});

test('a task casts its status, priority and due date', function () {
    expect($this->task->status)->toBe(TaskStatus::Todo)
        ->and($this->task->priority)->toBe(TaskPriority::Medium)
        ->and($this->task->fresh()->due_date)->toBeInstanceOf(Carbon::class);
});

test('an unknown status is rejected', function () {
    $this->task->status = 'flying';
})->throws(ValueError::class);

test('the creator cannot be mass assigned', function () {
    $this->task->fill(['creator_id' => $this->member->id]);

    expect($this->task->creator_id)->toBe($this->owner->id);
});
