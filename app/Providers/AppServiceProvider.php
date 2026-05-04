<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\BabyProfile;
use App\Policies\AppointmentPolicy;
use App\Policies\BabyProfilePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Appointment::class => AppointmentPolicy::class,
        BabyProfile::class => BabyProfilePolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}