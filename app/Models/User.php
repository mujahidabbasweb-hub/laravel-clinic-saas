<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_DOCTOR = 'doctor';
    public const ROLE_PATIENT = 'patient';

    // SECURITY: `role` and `is_active` are intentionally NOT fillable (no mass-assignment privilege escalation).
    protected $fillable = ['name', 'email', 'phone', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    public function isAdmin(): bool { return $this->role === self::ROLE_ADMIN; }
    public function isDoctor(): bool { return $this->role === self::ROLE_DOCTOR; }
    public function isPatient(): bool { return $this->role === self::ROLE_PATIENT; }

    public function doctorProfile(): HasOne { return $this->hasOne(DoctorProfile::class); }
    public function patientProfile(): HasOne { return $this->hasOne(PatientProfile::class); }
    public function doctorAppointments(): HasMany { return $this->hasMany(Appointment::class, 'doctor_id'); }
    public function patientAppointments(): HasMany { return $this->hasMany(Appointment::class, 'patient_id'); }
}
