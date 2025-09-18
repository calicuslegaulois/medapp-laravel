<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicalRecord extends Model
{
    protected $fillable = [
        'patient_id',
        'assigned_doctor_id',
        'status',
        'nationality',
        'national_id',
        'profession',
        'marital_status',
        'emergency_contact_name',
        'emergency_contact_relation',
        'emergency_contact_phone',
        'emergency_contact_address',
        'blood_type',
        'allergies',
        'chronic_diseases',
        'medical_history',
        'surgical_history',
        'family_history',
        'current_medications',
        'vaccinations',
        'lifestyle',
        'height',
        'weight',
        'bmi',
        'blood_pressure',
        'heart_rate',
        'temperature',
        'respiratory_rate',
        'oxygen_saturation',
        'languages_spoken',
        'religion',
        'cultural_preferences',
        'economic_status',
        'social_security_number',
        'insurance_provider',
        'insurance_type',
        'insurance_number',
        'insurance_expiry_date',
        'reference_health_facility',
        'doctor_notes',
        'rejection_reason',
        'submitted_at',
        'reviewed_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'height' => 'decimal:2',
        'weight' => 'decimal:2',
        'bmi' => 'decimal:2',
        'temperature' => 'decimal:1',
        'insurance_expiry_date' => 'date',
    ];

    // Relations
    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function assignedDoctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_doctor_id');
    }

    public function modificationRequests(): HasMany
    {
        return $this->hasMany(ModificationRequest::class);
    }

    public function hospitalizations(): HasMany
    {
        return $this->hasMany(Hospitalization::class);
    }

    // Méthodes utilitaires
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }

    public function isUnderReview(): bool
    {
        return $this->status === 'under_review';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function canBeViewed(): bool
    {
        return $this->isApproved();
    }

    public function canBeEdited(): bool
    {
        return $this->isDraft() || $this->isRejected();
    }

    public function canBeSubmitted(): bool
    {
        return $this->isDraft() || $this->isRejected();
    }

    // Calcul automatique du BMI
    public function calculateBMI(): void
    {
        if ($this->height && $this->weight) {
            $heightInMeters = $this->height / 100;
            $this->bmi = round($this->weight / ($heightInMeters * $heightInMeters), 2);
        }
    }

    // Statut en français
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Brouillon',
            'submitted' => 'Soumis',
            'under_review' => 'En cours de validation',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            default => 'Inconnu'
        };
    }
}
