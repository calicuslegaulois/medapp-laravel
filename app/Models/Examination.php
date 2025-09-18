<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Examination extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'doctor_id',
        'laborantin_id',
        'examination_type',
        'examination_name',
        'description',
        'status', // 'pending', 'in_progress', 'completed', 'cancelled'
        'result',
        'result_notes',
        'completed_at',
        'requested_at'
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'requested_at' => 'datetime',
    ];

    // Relations
    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function laborantin()
    {
        return $this->belongsTo(User::class, 'laborantin_id');
    }

    // Accesseurs
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'En attente',
            'in_progress' => 'En cours',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé',
            default => 'Inconnu'
        };
    }



    public function getResultLabelAttribute()
    {
        return match($this->result) {
            'positive' => 'Positif',
            'negative' => 'Négatif',
            'normal' => 'Normal',
            'abnormal' => 'Anormal',
            default => 'Non défini'
        };
    }

    public function getTypeLabelAttribute()
    {
        return match($this->examination_type) {
            'blood' => 'Analyse sanguine',
            'urine' => 'Analyse d\'urine',
            'imaging' => 'Imagerie médicale',
            'cardiology' => 'Examen cardiologique',
            'neurology' => 'Examen neurologique',
            'other' => 'Autre',
            default => 'Non défini'
        };
    }

    // Méthodes utilitaires
    public function isPending()
    {
        return $this->status === 'pending';
    }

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

    public function hasResult()
    {
        return !empty($this->result);
    }

    public function isPositive()
    {
        return $this->result === 'positive';
    }

    public function isNegative()
    {
        return $this->result === 'negative';
    }

    public function isNormal()
    {
        return $this->result === 'normal';
    }

    public function isAbnormal()
    {
        return $this->result === 'abnormal';
    }

    public function start()
    {
        $this->update([
            'status' => 'in_progress'
        ]);
    }

    public function complete($result, $resultNotes = null)
    {
        $this->update([
            'status' => 'completed',
            'result' => $result,
            'result_notes' => $resultNotes,
            'completed_at' => now()
        ]);
    }

    public function cancel()
    {
        $this->update([
            'status' => 'cancelled'
        ]);
    }

    // Scopes pour les requêtes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeForLaborantin($query, $laborantinId)
    {
        return $query->where('laborantin_id', $laborantinId);
    }

    public function scopeForDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }
}
