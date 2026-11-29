<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppointmentStatusHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['status', 'changed_by', 'note'];

    public function author(): BelongsTo { return $this->belongsTo(User::class, 'changed_by'); }
}
