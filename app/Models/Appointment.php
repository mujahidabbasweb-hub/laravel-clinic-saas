<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Appointment extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'checked_in', 'completed', 'cancelled', 'no_show'];

    public const TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['checked_in', 'completed', 'no_show', 'cancelled'],
        'checked_in' => ['completed', 'no_show', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
        'no_show' => [],
    ];

    // Only ever filled by server-side code with validated values, never from raw request input.
    protected $fillable = [
        'code', 'patient_id', 'doctor_id', 'appointment_date', 'start_time', 'end_time',
        'status', 'slot_lock', 'queue_number', 'symptoms', 'patient_notes',
    ];

    protected $casts = ['appointment_date' => 'date'];

    public function patient(): BelongsTo { return $this->belongsTo(User::class, 'patient_id'); }
    public function doctor(): BelongsTo { return $this->belongsTo(User::class, 'doctor_id'); }
    public function prescription(): HasOne { return $this->hasOne(Prescription::class); }
    public function invoice(): HasOne { return $this->hasOne(Invoice::class); }
    public function histories(): HasMany { return $this->hasMany(AppointmentStatusHistory::class)->orderBy('id'); }

    /** Central data-isolation scope: a user only ever sees their own rows (admin sees all). */
    public function scopeVisibleTo(Builder $q, User $user): Builder
    {
        return match ($user->role) {
            User::ROLE_ADMIN => $q,
            User::ROLE_DOCTOR => $q->where('doctor_id', $user->id),
            default => $q->where('patient_id', $user->id),
        };
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, self::TRANSITIONS[$this->status] ?? [], true);
    }

    public function transitionTo(string $status, ?int $byUserId = null, ?string $note = null): void
    {
        if (! $this->canTransitionTo($status)) {
            throw ValidationException::withMessages(['status' => "An appointment that is {$this->status} cannot be changed to {$status}."]);
        }

        DB::transaction(function () use ($status, $byUserId, $note) {
            $this->status = $status;
            // Cancelled / no-show frees the slot; every other state keeps it locked.
            $this->slot_lock = in_array($status, ['cancelled', 'no_show'], true) ? null : 1;

            if ($status === 'checked_in') {
                $this->queue_number = 1 + (int) static::where('doctor_id', $this->doctor_id)
                    ->whereDate('appointment_date', $this->appointment_date)
                    ->max('queue_number');
            }

            $this->save();
            $this->histories()->create(['status' => $status, 'changed_by' => $byUserId, 'note' => $note]);
        });
    }
}
