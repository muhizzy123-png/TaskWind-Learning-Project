<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\User;

test('the status badge shows a readable label', function (TaskStatus $status, string $label) {
    $this->blade('<x-status-badge :status="$status" />', ['status' => $status])
        ->assertSee($label)
        ->assertSee('data-status="'.$status->value.'"', false);
})->with([
    [TaskStatus::Todo, 'To do'],
    [TaskStatus::InProgress, 'In progress'],
    [TaskStatus::Done, 'Done'],
]);

test('the status select offers every status and selects the current one', function () {
    $html = (string) $this->blade('<x-status-select :selected="$status" />', ['status' => TaskStatus::InProgress]);

    expect(substr_count($html, '<option'))->toBe(3)
        ->and($html)->toMatch('/value="in_progress"\s+selected/')
        ->and(substr_count($html, ' selected'))->toBe(1);
});

test('each priority has its own label, sign and colour', function (TaskPriority $priority, string $label, string $sign) {
    $this->blade('<x-priority :priority="$priority" />', ['priority' => $priority])
        ->assertSee($label)
        ->assertSee($sign, false)
        ->assertSee('text-priority-'.$priority->value, false);
})->with([
    'info circle' => [TaskPriority::Low, 'Low', 'M12 16v-4M12 8h.01'],
    'alert circle' => [TaskPriority::Medium, 'Medium', 'M12 8v4M12 16h.01'],
    'warning triangle' => [TaskPriority::High, 'High', 'M12 9v4M12 17h.01'],
]);

test('fields are marked invalid only when asked', function (string $component) {
    $this->blade("<x-{$component} invalid />")->assertSee('aria-invalid="true"', false);
    $this->blade("<x-{$component} />")->assertDontSee('aria-invalid', false);
})->with(['text-input', 'select-input', 'textarea-input']);

test('the textarea escapes its value', function () {
    $this->blade('<x-textarea-input :value="$value" />', ['value' => '</textarea><b>hi</b>'])
        ->assertDontSee('<b>hi</b>', false);
});

test('a failed login marks the email field', function () {
    $this->from('/login')->followingRedirects()
        ->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong'])
        ->assertSee('aria-invalid="true"', false);
});

test('the component overview is not available outside local', function () {
    $this->actingAs(User::factory()->create())->get('/ui')->assertNotFound();
});
