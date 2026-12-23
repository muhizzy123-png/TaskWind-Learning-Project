<?php

use App\Models\User;

test('the sidebar marks the current page and names the user', function () {
    $user = User::factory()->create(['name' => 'Sari Dewi']);

    $this->actingAs($user)->get('/dashboard')
        ->assertOk()
        ->assertSee('<title>My tasks | '.config('app.name').'</title>', false)
        ->assertSeeInOrder(['aria-current="page"', 'My tasks', 'Sari Dewi', 'Log out'], false);
});

test('only one sidebar link is current at a time', function (string $url) {
    $html = $this->actingAs(User::factory()->create())->get($url)->assertOk()->getContent();

    expect(substr_count($html, 'aria-current="page"'))->toBe(1);
})->with(['/dashboard', '/profile']);

test('a user name is escaped in the sidebar', function () {
    $user = User::factory()->create(['name' => '<b>Sari</b>']);

    $this->actingAs($user)->get('/dashboard')
        ->assertDontSee('<b>Sari</b>', false);
});

test('guest pages show the brand but no sidebar', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee(config('app.name'))
        ->assertDontSee('id="sidebar"', false);
});
