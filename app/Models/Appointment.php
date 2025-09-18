<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'specialist_id',
        'appointment_type',
        'specialty',
        'appointment_date',
        'appointment_time',
        'status',
        'reason',
        'notes',
        'rejection_reason'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime:H:i',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relation avec le patient
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Relation avec le médecin
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Relation avec la consultation
     */
    public function consultation()
    {
        return $this->hasOne(Consultation::class);
    }

    /**
     * Relation avec la demande de création de dossier médical
     */
    public function medicalRecordRequest()
    {
        return $this->hasOne(\App\Models\MedicalRecordRequest::class, 'appointment_id');
    }

    /**
     * Vérifier si le rendez-vous est en attente
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Vérifier si le rendez-vous est approuvé
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Vérifier si le rendez-vous est rejeté
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Vérifier si le rendez-vous est terminé
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Vérifier si le rendez-vous est annulé
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Obtenir le label du statut en français
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé',
            default => 'Inconnu'
        };
    }

    /**
     * Obtenir la couleur du statut pour l'affichage
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'info',
            'rejected' => 'danger',
            'completed' => 'success',
            'cancelled' => 'secondary',
            default => 'secondary'
        };
    }

    /**
     * Obtenir le label du type de rendez-vous en français
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->appointment_type) {
            'general' => 'Consultation Générale',
            'specialist' => 'Consultation Spécialisée',
            'emergency' => 'Consultation d\'Urgence',
            'medical_record_creation' => 'Création Dossier Médical',
            default => 'Inconnu'
        };
    }

    /**
     * Obtenir la date et heure complète du rendez-vous
     */
    public function getAppointmentDateTimeAttribute(): Carbon
    {
        // Si appointment_time est déjà une date complète, l'utiliser directement
        if (str_contains($this->appointment_time, '-')) {
            return Carbon::parse($this->appointment_time);
        }
        
        // Sinon, concaténer la date et l'heure
        return Carbon::parse($this->appointment_date . ' ' . $this->appointment_time);
    }

    /**
     * Vérifier si le créneau horaire est valide (8h-17h30, pas de pause 12h30-14h)
     */
    public function isValidTimeSlot(): bool
    {
        $time = Carbon::parse($this->appointment_time);
        $hour = $time->hour;
        $minute = $time->minute;
        
        // Vérifier si c'est entre 8h et 17h30
        if ($hour < 8 || ($hour == 17 && $minute > 30) || $hour > 17) {
            return false;
        }
        
        // Vérifier si c'est pendant la pause (12h30-14h)
        if (($hour == 12 && $minute >= 30) || $hour == 13) {
            return false;
        }
        
        return true;
    }

    /**
     * Obtenir les créneaux horaires disponibles
     */
    public static function getAvailableTimeSlots(): array
    {
        $slots = [];
        $start = Carbon::parse('08:00');
        $end = Carbon::parse('17:30');
        $pauseStart = Carbon::parse('12:30');
        $pauseEnd = Carbon::parse('14:00');
        
        while ($start <= $end) {
            // Exclure la pause
            if ($start < $pauseStart || $start >= $pauseEnd) {
                $slots[] = $start->format('H:i');
            }
            $start->addMinutes(30); // Créneaux de 30 minutes
        }
        
        return $slots;
    }

    /**
     * Obtenir les créneaux horaires d'urgence (plus fréquents)
     */
    public static function getEmergencyTimeSlots(): array
    {
        $slots = [];
        $start = Carbon::parse('08:00');
        $end = Carbon::parse('17:30');
        $pauseStart = Carbon::parse('12:30');
        $pauseEnd = Carbon::parse('14:00');
        
        while ($start <= $end) {
            // Exclure la pause
            if ($start < $pauseStart || $start >= $pauseEnd) {
                $slots[] = $start->format('H:i');
            }
            $start->addMinutes(15); // Créneaux de 15 minutes pour les urgences
        }
        
        return $slots;
    }

    /**
     * Vérifier si un créneau est disponible pour un médecin
     */
    public static function isTimeSlotAvailable(int $doctorId, string $date, string $time): bool
    {
        return !self::where('doctor_id', $doctorId)
            ->where('appointment_date', $date)
            ->where('appointment_time', $time)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
    }
}
