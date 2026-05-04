<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone_number',
        'address',
        'date_of_birth',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
        ];
    }

    // ========== ROLE CHECK METHODS ==========
    
    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is doctor
     */
    public function isDoctor()
    {
        return $this->role === 'doctor';
    }

    /**
     * Check if user is parent
     */
    public function isParent()
    {
        return $this->role === 'parent';
    }

    // ========== RELATIONSHIPS ==========
    
    /**
     * Get all baby profiles for this user
     */
    public function babyProfiles()
    {
        return $this->hasMany(BabyProfile::class);
    }

    /**
     * Get all appointments for this user
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // ========== HELPER METHODS ==========
    
    /**
     * Get user role with nice formatting
     */
    public function getRoleLabelAttribute()
    {
        return ucfirst($this->role);
    }

    /**
     * Get user initials for avatar
     */
    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    /**
     * Check if user has any baby profiles
     */
    public function hasBabyProfiles()
    {
        return $this->babyProfiles()->count() > 0;
    }
}