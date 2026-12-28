<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'registration_date',
        'complaint',
        'status',
        'attachment_path',
        'attachment_name',
    ];

    protected $casts = [
        'registration_date' => 'date',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function queue(): HasOne
    {
        return $this->hasOne(Queue::class);
    }
}