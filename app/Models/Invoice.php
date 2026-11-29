<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number', 'appointment_id', 'doctor_id', 'patient_id', 'amount', 'discount', 'total',
        'status', 'payment_method', 'payment_reference', 'paid_at', 'notes',
    ];

    protected $casts = ['paid_at' => 'datetime', 'amount' => 'decimal:2', 'discount' => 'decimal:2', 'total' => 'decimal:2'];

    public function appointment(): BelongsTo { return $this->belongsTo(Appointment::class); }
    public function doctor(): BelongsTo { return $this->belongsTo(User::class, 'doctor_id'); }
    public function patient(): BelongsTo { return $this->belongsTo(User::class, 'patient_id'); }

    public function scopeVisibleTo(Builder $q, User $user): Builder
    {
        return match ($user->role) {
            User::ROLE_ADMIN => $q,
            User::ROLE_DOCTOR => $q->where('doctor_id', $user->id),
            default => $q->where('patient_id', $user->id),
        };
    }

    public function methodLabel(): string
    {
        return config('clinic.payment_methods')[$this->payment_method] ?? '—';
    }
}
