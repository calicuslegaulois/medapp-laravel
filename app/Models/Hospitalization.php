<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hospitalization extends Model
{
    use HasFactory;

    protected $fillable = [
        'medical_record_id',
        'doctor_id',
        'service_name',
        'admission_date',
        'discharge_date',
        'admission_reason',
        'diagnosis',
        'treatment_plan',
        'discharge_summary',
        'status',
        'notes',
    ];

    protected $casts = [
        'admission_date' => 'date',
        'discharge_date' => 'date',
    ];

    // Relations
    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Méthodes utilitaires
    public function isAdmitted(): bool
    {
        return $this->status === 'admitted';
    }

    public function isDischarged(): bool
    {
        return $this->status === 'discharged';
    }

    public function isTransferred(): bool
    {
        return $this->status === 'transferred';
    }

    public function isDeceased(): bool
    {
        return $this->status === 'deceased';
    }

    // Calcul de la durée d'hospitalisation
    public function getDurationAttribute(): ?int
    {
        if ($this->admission_date && $this->discharge_date) {
            return $this->admission_date->diffInDays($this->discharge_date);
        }
        return null;
    }

    // Statut en français
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'admitted' => 'Hospitalisé',
            'discharged' => 'Sorti',
            'transferred' => 'Transféré',
            'deceased' => 'Décédé',
            default => 'Inconnu'
        };
    }

    // Couleur du statut pour l'interface
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'admitted' => 'warning',
            'discharged' => 'success',
            'transferred' => 'info',
            'deceased' => 'danger',
            default => 'secondary'
        };
    }
} 