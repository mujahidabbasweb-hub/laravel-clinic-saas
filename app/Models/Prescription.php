<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prescription extends Model
{
    protected $fillable = ['appointment_id', 'doctor_id', 'patient_id', 'diagnosis', 'advice', 'follow_up_date'];

    protected $casts = ['follow_up_date' => 'date'];

    public function appointment(): BelongsTo { return $this->belongsTo(Appointment::class); }
    public function doctor(): BelongsTo { return $this->belongsTo(User::class, 'doctor_id'); }
    public function patient(): BelongsTo { return $this->belongsTo(User::class, 'patient_id'); }
    public function items(): HasMany { return $this->hasMany(PrescriptionItem::class); }

    /** Clinical notes are private to the treating doctor and the patient; admins get no access. */
    public function scopeVisibleTo(Builder $q, User $user): Builder
    {
        return match ($user->role) {
            User::ROLE_DOCTOR => $q->where('doctor_id', $user->id),
            User::ROLE_PATIENT => $q->where('patient_id', $user->id),
            default => $q->whereRaw('1 = 0'),
        };
    }
}
