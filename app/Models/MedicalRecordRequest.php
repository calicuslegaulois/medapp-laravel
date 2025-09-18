<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalRecordRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'assigned_doctor_id',
        'status', // pending, approved, rejected, completed
        'request_date',
        'appointment_date',
        'appointment_time',
        'notes',
        'rejection_reason',
        'completed_at',
        'medical_record_id',
        'appointment_id',
    ];

    protected $casts = [
        'request_date' => 'datetime',
        'appointment_date' => 'date',
        'appointment_time' => 'datetime',
        'completed_at' => 'datetime',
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Appointment::class, 'appointment_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeForDoctor($query, $doctorId)
    {
        return $query->where('assigned_doctor_id', $doctorId);
    }

    // Accesseurs
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'approved' => 'Approuvée',
            'rejected' => 'Rejetée',
            'completed' => 'Terminée',
            default => 'Inconnu'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'info',
            'rejected' => 'danger',
            'completed' => 'success',
            default => 'secondary'
        };
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function hasAppointment(): bool
    {
        return !is_null($this->appointment_date) && !is_null($this->appointment_time);
    }

    public function getAppointmentDateTimeAttribute(): string
    {
        if (!$this->hasAppointment()) {
            return 'Non programmé';
        }
        
        return $this->appointment_date->format('d/m/Y') . ' à ' . $this->appointment_time->format('H:i');
    }
} 