<?php

namespace App\Policies;

use App\Models\Step;
use App\Models\User;

class StepPolicy
{
    public function workWith(User $user, Step $step): bool{
        return $step->idea->user()->is($user);
    }
}
