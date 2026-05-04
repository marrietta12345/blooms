<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'baby_profile_id', 'baby_name', 'baby_age_months',
        'appointment_date', 'appointment_time', 'doctor_name',
        'appointment_type', 'notes', 'status'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime:H:i',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function babyProfile()
    {
        return $this->belongsTo(BabyProfile::class);
    }
}