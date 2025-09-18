<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrescriptionMedication extends Model
{
    protected $fillable = [
        'prescription_id',
        'medication_name',
        'dosage',
        'frequency',
        'duration',
        'instructions',
        'quantity',
        'unit',
    ];

    // Relations
    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    // Méthodes utilitaires
    public function getFullDosageAttribute(): string
    {
        return "{$this->dosage} {$this->unit}";
    }

    public function getFullInstructionsAttribute(): string
    {
        $instructions = "{$this->frequency} pendant {$this->duration}";
        if ($this->instructions) {
            $instructions .= " - {$this->instructions}";
        }
        return $instructions;
    }
}
