<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorProfile extends Model
{
    protected $fillable = [
        'specialization', 'qualification', 'experience_years', 'consultation_fee',
        'clinic_name', 'clinic_address', 'city', 'area', 'bio',
    ];

    protected $casts = ['is_complete' => 'boolean', 'consultation_fee' => 'decimal:2'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function diseases(): HasMany { return $this->hasMany(DoctorDisease::class); }
    public function schedules(): HasMany { return $this->hasMany(DoctorSchedule::class); }

    public function refreshCompleteness(): bool
    {
        $this->loadMissing('user');

        $complete = filled($this->specialization)
            && $this->consultation_fee !== null
            && filled($this->clinic_address)
            && filled($this->city)
            && filled($this->user?->phone)
            && $this->diseases()->exists()
            && $this->schedules()->where('is_active', true)->exists();

        $this->forceFill(['is_complete' => $complete])->save();

        return $complete;
    }
}
