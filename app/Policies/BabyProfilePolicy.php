<?php

namespace App\Policies;

use App\Models\BabyProfile;
use App\Models\User;

class BabyProfilePolicy
{
    public function view(User $user, BabyProfile $babyProfile)
    {
        return $user->id === $babyProfile->user_id || $user->isAdmin();
    }

    public function update(User $user, BabyProfile $babyProfile)
    {
        return $user->id === $babyProfile->user_id || $user->isAdmin();
    }

    public function delete(User $user, BabyProfile $babyProfile)
    {
        return $user->id === $babyProfile->user_id || $user->isAdmin();
    }
}