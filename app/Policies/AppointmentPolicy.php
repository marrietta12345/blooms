<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment)
    {
        return $user->id === $appointment->user_id || $user->isAdmin();
    }

    public function update(User $user, Appointment $appointment)
    {
        return $user->id === $appointment->user_id || $user->isAdmin();
    }

    public function delete(User $user, Appointment $appointment)
    {
        return $user->id === $appointment->user_id || $user->isAdmin();
    }
}