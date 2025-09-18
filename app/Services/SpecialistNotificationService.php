<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Examination;
use App\Models\Prescription;

class SpecialistNotificationService
{
    /**
     * Créer une notification générique pour le spécialiste
     */
    public static function createNotification($specialistId, $title, $message, $icon, $actionUrl = null)
    {
        return Notification::create([
            'user_id' => $specialistId,
            'type' => 'specialist_notification',
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'action_url' => $actionUrl,
            'is_read' => false,
        ]);
    }

    /**
     * Notifier d'un nouveau rendez-vous de consultation spécialisée
     */
    public static function notifyNewSpecialistAppointment(Appointment $appointment)
    {
        $specialist = User::find($appointment->doctor_id);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($appointment->patient_id);
        
        self::createNotification(
            $specialist->id,
            'Nouveau Rendez-vous de Consultation Spécialisée',
            "Le patient {$patient->first_name} {$patient->last_name} a pris un rendez-vous de consultation spécialisée pour le " . $appointment->appointment_date->format('d/m/Y') . " à " . $appointment->appointment_time,
            '🩺',
            route('appointments.review', $appointment->id)
        );
    }

    /**
     * Notifier de la réception des résultats d'examens
     */
    public static function notifyExaminationResults(Examination $examination)
    {
        $consultation = $examination->consultation;
        if (!$consultation) return;

        $specialist = User::find($consultation->doctor_id);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($consultation->patient_id);
        
        self::createNotification(
            $specialist->id,
            'Résultats d\'Examen Disponibles',
            "Les résultats de l'examen '{$examination->examination_type}' du patient {$patient->first_name} {$patient->last_name} sont maintenant disponibles.",
            '🔬',
            route('consultations.specialist-show', $consultation->id)
        );
    }

    /**
     * Notifier d'une consultation en attente de validation
     */
    public static function notifyConsultationPendingValidation(Consultation $consultation)
    {
        $specialist = User::find($consultation->doctor_id);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($consultation->patient_id);
        
        self::createNotification(
            $specialist->id,
            'Consultation en Attente de Validation',
            "La consultation du patient {$patient->first_name} {$patient->last_name} est terminée et attend votre validation finale.",
            '✅',
            route('consultations.specialist-show', $consultation->id)
        );
    }

    /**
     * Notifier d'un rendez-vous confirmé par le patient
     */
    public static function notifyAppointmentConfirmed(Appointment $appointment)
    {
        $specialist = User::find($appointment->doctor_id);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($appointment->patient_id);
        
        self::createNotification(
            $specialist->id,
            'Rendez-vous Confirmé',
            "Le patient {$patient->first_name} {$patient->last_name} a confirmé le rendez-vous du " . $appointment->appointment_date->format('d/m/Y') . " à " . $appointment->appointment_time,
            '✅',
            route('appointments.review', $appointment->id)
        );
    }

    /**
     * Notifier d'un rendez-vous annulé par le patient
     */
    public static function notifyAppointmentCancelled(Appointment $appointment)
    {
        $specialist = User::find($appointment->doctor_id);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($appointment->patient_id);
        
        self::createNotification(
            $specialist->id,
            'Rendez-vous Annulé',
            "Le patient {$patient->first_name} {$patient->last_name} a annulé le rendez-vous du " . $appointment->appointment_date->format('d/m/Y') . " à " . $appointment->appointment_time,
            '❌',
            route('appointments.assigned')
        );
    }

    /**
     * Notifier d'une nouvelle prescription créée
     */
    public static function notifyNewPrescription(Prescription $prescription)
    {
        $specialist = User::find($prescription->doctor_id);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($prescription->patient_id);
        
        self::createNotification(
            $specialist->id,
            'Nouvelle Prescription Créée',
            "Vous avez créé une nouvelle prescription pour le patient {$patient->first_name} {$patient->last_name}.",
            '💊',
            route('prescriptions.show', $prescription->id)
        );
    }

    /**
     * Notifier d'une prescription envoyée au patient
     */
    public static function notifyPrescriptionSent(Prescription $prescription)
    {
        $specialist = User::find($prescription->doctor_id);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($prescription->patient_id);
        
        self::createNotification(
            $specialist->id,
            'Prescription Envoyée au Patient',
            "La prescription pour {$patient->first_name} {$patient->last_name} a été envoyée avec succès.",
            '📤',
            route('prescriptions.show', $prescription->id)
        );
    }

    /**
     * Notifier d'une prescription annulée
     */
    public static function notifyPrescriptionCancelled(Prescription $prescription)
    {
        $specialist = User::find($prescription->doctor_id);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($prescription->patient_id);
        
        self::createNotification(
            $specialist->id,
            'Prescription Annulée',
            "La prescription pour {$patient->first_name} {$patient->last_name} a été annulée.",
            '🚫',
            route('prescriptions.index')
        );
    }

    /**
     * Notifier d'un nouveau patient assigné
     */
    public static function notifyNewPatientAssigned(User $patient, User $specialist)
    {
        if ($specialist->role !== 'specialist') return;
        
        self::createNotification(
            $specialist->id,
            'Nouveau Patient Assigné',
            "Le patient {$patient->first_name} {$patient->last_name} vous a été assigné pour une consultation spécialisée.",
            '👤',
            route('consultations.specialist-index')
        );
    }

    /**
     * Notifier d'un rappel de rendez-vous (24h avant)
     */
    public static function notifyAppointmentReminder(Appointment $appointment)
    {
        $specialist = User::find($appointment->doctor_id);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($appointment->patient_id);
        
        self::createNotification(
            $specialist->id,
            'Rappel de Rendez-vous Spécialisé',
            "Rappel : Vous avez un rendez-vous de consultation spécialisée demain avec {$patient->first_name} {$patient->last_name} à " . $appointment->appointment_time,
            '⏰',
            route('appointments.review', $appointment->id)
        );
    }

    /**
     * Notifier d'une demande de modification de dossier médical
     */
    public static function notifyMedicalRecordModificationRequest($patientId, $specialistId)
    {
        $specialist = User::find($specialistId);
        if (!$specialist || $specialist->role !== 'specialist') return;

        $patient = User::find($patientId);
        
        self::createNotification(
            $specialist->id,
            'Demande de Modification de Dossier',
            "Le patient {$patient->first_name} {$patient->last_name} a demandé une modification de son dossier médical suite à votre consultation spécialisée.",
            '✏️',
            route('modification-requests.specialist-index')
        );
    }
} 