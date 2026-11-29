<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientProfile extends Model
{
    protected $fillable = ['gender', 'date_of_birth', 'address', 'city', 'area'];

    protected $casts = ['date_of_birth' => 'date'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
