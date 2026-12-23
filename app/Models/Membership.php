<?php

namespace App\Models;

use App\Enums\TeamRole;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * The team_user row between a user and a team. It has its own class so that
 * $user->pivot->role is a TeamRole instead of a plain string.
 */
class Membership extends Pivot
{
    protected $table = 'team_user';

    public $incrementing = true;

    protected function casts(): array
    {
        return [
            'role' => TeamRole::class,
        ];
    }
}
