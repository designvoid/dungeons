<?php

namespace App\Policies;

use App\Models\Dungeon;
use App\Models\User;

class DungeonPolicy
{
    public function view(User $user, Dungeon $dungeon): bool
    {
        return $user->id === $dungeon->user_id;
    }

    public function update(User $user, Dungeon $dungeon): bool
    {
        return $user->id === $dungeon->user_id;
    }

    public function delete(User $user, Dungeon $dungeon): bool
    {
        return $user->id === $dungeon->user_id;
    }
}
