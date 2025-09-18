<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Prescription extends Model
{
    protected $fillable = [
        'consultation_id',
        'patient_id',
        'doctor_id',
        'prescription_date',
        'status',
        'notes',
        'diagnosis',
        'treatment_plan',
    ];

    protected $casts = [
        'prescription_date' => 'date',
    ];

    // Relations
    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function medications(): HasMany
    {
        return $this->hasMany(PrescriptionMedication::class);
    }

    // Méthodes utilitaires
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->prescription_date->format('d/m/Y');
    }

    public function getTotalMedicationsAttribute(): int
    {
        return $this->medications()->count();
    }
}
