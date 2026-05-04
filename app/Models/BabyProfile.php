<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BabyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'baby_name', 
        'birth_date', 
        'gender', 
        'birth_weight',
        'birth_height', 
        'allergies', 
        'medical_conditions', 
        'blood_type'
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    // ========== RELATIONSHIPS ==========
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // ========== ACCESSORS & MUTATORS ==========
    
    /**
     * Get the baby's age in months
     */
    public function getAgeInMonthsAttribute()
    {
        return Carbon::parse($this->birth_date)->diffInMonths(Carbon::now());
    }

    /**
     * Get the baby's age in days
     */
    public function getAgeInDaysAttribute()
    {
        return Carbon::parse($this->birth_date)->diffInDays(Carbon::now());
    }

    /**
     * Get the baby's age in years
     */
    public function getAgeInYearsAttribute()
    {
        return Carbon::parse($this->birth_date)->diffInYears(Carbon::now());
    }

    /**
     * Get formatted age string
     */
    public function getFormattedAgeAttribute()
    {
        $months = $this->age_in_months;
        
        if ($months < 1) {
            return $this->age_in_days . ' days';
        } elseif ($months < 12) {
            return $months . ' months';
        } else {
            $years = floor($months / 12);
            $remainingMonths = $months % 12;
            if ($remainingMonths > 0) {
                return $years . ' years ' . $remainingMonths . ' months';
            }
            return $years . ' years';
        }
    }

    /**
     * Get baby's gender icon
     */
    public function getGenderIconAttribute()
    {
        return match($this->gender) {
            'male' => '👦',
            'female' => '👧',
            default => '👶',
        };
    }

    /**
     * Get baby's initials
     */
    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->baby_name, 0, 1));
    }

    // ========== HELPER METHODS ==========
    
    /**
     * Check if birth weight is recorded
     */
    public function hasBirthWeight()
    {
        return !is_null($this->birth_weight);
    }

    /**
     * Check if birth height is recorded
     */
    public function hasBirthHeight()
    {
        return !is_null($this->birth_height);
    }

    /**
     * Check if blood type is recorded
     */
    public function hasBloodType()
    {
        return !is_null($this->blood_type);
    }

    /**
     * Check if allergies are recorded
     */
    public function hasAllergies()
    {
        return !is_null($this->allergies) && $this->allergies !== '';
    }

    /**
     * Check if medical conditions are recorded
     */
    public function hasMedicalConditions()
    {
        return !is_null($this->medical_conditions) && $this->medical_conditions !== '';
    }

    /**
     * Get upcoming appointments for this baby
     */
    public function upcomingAppointments()
    {
        return $this->appointments()
            ->where('appointment_date', '>=', Carbon::today())
            ->where('status', 'scheduled')
            ->orderBy('appointment_date', 'asc')
            ->get();
    }

    /**
     * Get past appointments for this baby
     */
    public function pastAppointments()
    {
        return $this->appointments()
            ->where('appointment_date', '<', Carbon::today())
            ->orderBy('appointment_date', 'desc')
            ->get();
    }

    /**
     * Get total appointments count
     */
    public function getTotalAppointmentsAttribute()
    {
        return $this->appointments()->count();
    }

    /**
     * Get completed appointments count
     */
    public function getCompletedAppointmentsAttribute()
    {
        return $this->appointments()->where('status', 'completed')->count();
    }

    /**
     * Check if baby has any appointments
     */
    public function hasAppointments()
    {
        return $this->appointments()->count() > 0;
    }

    // ========== SCOPES ==========
    
    /**
     * Scope a query to only include male babies
     */
    public function scopeMale($query)
    {
        return $query->where('gender', 'male');
    }

    /**
     * Scope a query to only include female babies
     */
    public function scopeFemale($query)
    {
        return $query->where('gender', 'female');
    }

    /**
     * Scope a query to only include babies under specific age
     */
    public function scopeUnderAge($query, $months)
    {
        return $query->where('birth_date', '>=', Carbon::now()->subMonths($months));
    }

    /**
     * Scope a query to only include babies with specific blood type
     */
    public function scopeBloodType($query, $type)
    {
        return $query->where('blood_type', $type);
    }
}