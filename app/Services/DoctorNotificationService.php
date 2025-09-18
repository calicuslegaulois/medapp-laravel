<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Examination;
use App\Models\MedicalRecord;
use App\Models\MedicalRecordRequest;

class DoctorNotificationService
{
    /**
     * Créer une notification générique pour le médecin
     */
    public static function createNotification($doctorId, $title, $message, $icon, $actionUrl = null)
    {
        return Notification::create([
            'user_id' => $doctorId,
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'action_url' => $actionUrl,
            'is_read' => false,
        ]);
    }

    /**
     * Notifier d'un nouveau rendez-vous de consultation
     */
    public static function notifyNewConsultationAppointment(Appointment $appointment)
    {
        $doctor = User::find($appointment->doctor_id);
        if (!$doctor || $doctor->role !== 'doctor') return;

        $patient = User::find($appointment->patient_id);
        
        self::createNotification(
            $doctor->id,
            'Nouveau Rendez-vous de Consultation',
            "Le patient {$patient->first_name} {$patient->last_name} a pris un rendez-vous de consultation pour le " . $appointment->appointment_date->format('d/m/Y') . " à " . $appointment->appointment_time,
            '🩺',
            route('consultations.create', ['appointment' => $appointment->id])
        );
    }

    /**
     * Notifier d'une demande de création de dossier médical
     */
    public static function notifyMedicalRecordRequest(MedicalRecordRequest $request)
    {
        $doctor = User::find($request->assigned_doctor_id);
        if (!$doctor || $doctor->role !== 'doctor') return;

        $patient = User::find($request->patient_id);
        
        self::createNotification(
            $doctor->id,
            'Demande de Création de Dossier Médical',
            "Le patient {$patient->first_name} {$patient->last_name} demande la création de son dossier médical. Veuillez organiser un rendez-vous.",
            '📋',
            route('medical-record-requests.assigned')
        );
    }

    /**
     * Notifier de la réception des résultats d'examens
     */
    public static function notifyExaminationResults(Examination $examination)
    {
        $consultation = $examination->consultation;
        if (!$consultation) return;

        $doctor = User::find($consultation->doctor_id);
        if (!$doctor || $doctor->role !== 'doctor') return;

        $patient = User::find($consultation->patient_id);
        
        self::createNotification(
            $doctor->id,
            'Résultats d\'Examen Disponibles',
            "Les résultats de l'examen '{$examination->examination_type}' du patient {$patient->first_name} {$patient->last_name} sont maintenant disponibles.",
            '🔬',
            route('examinations.doctor-show', $examination->id)
        );
    }

    /**
     * Notifier d'un nouveau patient assigné
     */
    public static function notifyNewPatientAssigned(User $patient, User $doctor)
    {
        if ($doctor->role !== 'doctor') return;
        
        self::createNotification(
            $doctor->id,
            'Nouveau Patient Assigné',
            "Le patient {$patient->first_name} {$patient->last_name} vous a été assigné. Vous pouvez maintenant consulter son dossier médical.",
            '👤',
            route('my-patients.show', $patient->id)
        );
    }

    /**
     * Notifier d'une consultation en attente de validation
     */
    public static function notifyConsultationPendingValidation(Consultation $consultation)
    {
        $doctor = User::find($consultation->doctor_id);
        if (!$doctor || $doctor->role !== 'doctor') return;

        $patient = User::find($consultation->patient_id);
        
        self::createNotification(
            $doctor->id,
            'Consultation en Attente de Validation',
            "La consultation du patient {$patient->first_name} {$patient->last_name} est terminée et attend votre validation finale.",
            '✅',
            route('consultations.show', $consultation->id)
        );
    }

    /**
     * Notifier d'un rendez-vous confirmé par le patient
     */
    public static function notifyAppointmentConfirmed(Appointment $appointment)
    {
        $doctor = User::find($appointment->doctor_id);
        if (!$doctor || $doctor->role !== 'doctor') return;

        $patient = User::find($appointment->patient_id);
        
        self::createNotification(
            $doctor->id,
            'Rendez-vous Confirmé',
            "Le patient {$patient->first_name} {$patient->last_name} a confirmé le rendez-vous du " . $appointment->appointment_date->format('d/m/Y') . " à " . $appointment->appointment_time,
            '✅',
            route('appointments.show', $appointment->id)
        );
    }

    /**
     * Notifier d'un rendez-vous annulé par le patient
     */
    public static function notifyAppointmentCancelled(Appointment $appointment)
    {
        $doctor = User::find($appointment->doctor_id);
        if (!$doctor || $doctor->role !== 'doctor') return;

        $patient = User::find($appointment->patient_id);
        
        self::createNotification(
            $doctor->id,
            'Rendez-vous Annulé',
            "Le patient {$patient->first_name} {$patient->last_name} a annulé le rendez-vous du " . $appointment->appointment_date->format('d/m/Y') . " à " . $appointment->appointment_time,
            '❌',
            route('appointments.doctor-appointments')
        );
    }

    /**
     * Notifier d'une demande de modification de dossier médical
     */
    public static function notifyMedicalRecordModificationRequest($patientId, $doctorId)
    {
        $doctor = User::find($doctorId);
        if (!$doctor || $doctor->role !== 'doctor') return;

        $patient = User::find($patientId);
        
        self::createNotification(
            $doctor->id,
            'Demande de Modification de Dossier',
            "Le patient {$patient->first_name} {$patient->last_name} a demandé une modification de son dossier médical. Veuillez examiner sa demande.",
            '✏️',
            route('modification-requests.doctor-index')
        );
    }

    /**
     * Notifier d'un rappel de rendez-vous (24h avant)
     */
    public static function notifyAppointmentReminder(Appointment $appointment)
    {
        $doctor = User::find($appointment->doctor_id);
        if (!$doctor || $doctor->role !== 'doctor') return;

        $patient = User::find($appointment->patient_id);
        
        self::createNotification(
            $doctor->id,
            'Rappel de Rendez-vous',
            "Rappel : Vous avez un rendez-vous demain avec {$patient->first_name} {$patient->last_name} à " . $appointment->appointment_time,
            '⏰',
            route('appointments.show', $appointment->id)
        );
    }
} 