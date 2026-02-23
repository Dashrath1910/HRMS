<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'firstname',
        'lastname',
        'profile_photo',
        'username',
        'email',
        'password',
        'mobile_number',
        'adhar_card',
        'monthly_salary',
        'joining_date',
        'department',
        'designation',
        'state',
        'city',
        'address',
        'probation_end_date',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'joining_date'        => 'date',
        'probation_end_date'  => 'date',
        'status'              => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    // 🔥 Full Name (Optional but useful)
    public function getFullNameAttribute()
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    // 🔥 Dynamic probation status
    public function getProbationStatusAttribute()
    {
        if (!$this->probation_end_date) {
            return 'Completed';
        }

        return now()->greaterThan($this->probation_end_date)
            ? 'Completed'
            : 'On Probation';
    }

    // 🔥 Auto-calculate probation end if needed
    public function getCalculatedProbationEndAttribute()
    {
        if (!$this->joining_date) {
            return null;
        }

        return $this->joining_date->copy()->addMonths(3);
    }
}
