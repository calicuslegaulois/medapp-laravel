<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'doctor_id',
        'patient_id',
        'consultation_date',
        'consultation_time',
        'symptoms',
        'diagnosis',
        'treatment_plan',
        'notes',
        'status', // 'in_progress', 'completed', 'cancelled'
        'completed_at'
    ];

    protected $casts = [
        'consultation_date' => 'date',
        'consultation_time' => 'string',
        'completed_at' => 'datetime',
    ];

    // Relations
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function examinations()
    {
        return $this->hasMany(Examination::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    // Accesseurs
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'in_progress' => 'En cours',
            'completed' => 'Terminée',
            'cancelled' => 'Annulée',
            default => 'Inconnu'
        };
    }

    public function getConsultationDateTimeAttribute()
    {
        return $this->consultation_date->format('d/m/Y') . ' à ' . $this->consultation_time;
    }

    // Méthodes utilitaires
    public function isInProgress()
    {
        return $this->status === 'in_progress';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function hasExaminations()
    {
        return $this->examinations()->count() > 0;
    }

    public function hasPendingExaminations()
    {
        return $this->examinations()->where('status', 'pending')->count() > 0;
    }

    public function hasCompletedExaminations()
    {
        return $this->examinations()->where('status', 'completed')->count() > 0;
    }

    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
    }
}
