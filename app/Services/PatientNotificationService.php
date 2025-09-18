<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\MedicalRecord;
use App\Models\Consultation;
use App\Models\Examination;

class PatientNotificationService
{
    /**
     * Créer une notification pour un patient
     */
    public static function createNotification(
        User $patient,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null,
        array $data = []
    ): Notification {
        return Notification::create([
            'user_id' => $patient->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'data' => $data,
            'is_read' => false,
        ]);
    }

    /**
     * Notifier un nouveau rendez-vous
     */
    public static function notifyNewAppointment(Appointment $appointment): void
    {
        $patient = $appointment->patient;
        $doctor = $appointment->doctor;
        
        self::createNotification(
            $patient,
            'appointment',
            'Nouveau rendez-vous confirmé',
            "Votre rendez-vous avec Dr. {$doctor->first_name} {$doctor->last_name} a été confirmé pour le " . \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') . " à {$appointment->appointment_time}.",
            route('appointments.show', $appointment),
            [
                'appointment_id' => $appointment->id,
                'doctor_name' => $doctor->full_name,
                'date' => \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y'),
                'time' => $appointment->appointment_time
            ]
        );
    }

    /**
     * Notifier un rendez-vous annulé
     */
    public static function notifyCancelledAppointment(Appointment $appointment): void
    {
        $patient = $appointment->patient;
        $doctor = $appointment->doctor;
        
        self::createNotification(
            $patient,
            'appointment',
            'Rendez-vous annulé',
            "Votre rendez-vous avec Dr. {$doctor->first_name} {$doctor->last_name} prévu pour le " . \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') . " a été annulé.",
            route('appointments.index'),
            [
                'appointment_id' => $appointment->id,
                'doctor_name' => $doctor->full_name,
                'date' => \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y')
            ]
        );
    }

    /**
     * Notifier une nouvelle prescription
     */
    public static function notifyNewPrescription(Prescription $prescription): void
    {
        $patient = $prescription->patient;
        $doctor = $prescription->doctor;
        
        self::createNotification(
            $patient,
            'prescription',
            'Nouvelle ordonnance disponible',
            "Dr. {$doctor->first_name} {$doctor->last_name} vous a prescrit une nouvelle ordonnance. Consultez-la dans votre espace patient.",
            route('prescriptions.patient-show', $prescription),
            [
                'prescription_id' => $prescription->id,
                'doctor_name' => $doctor->full_name,
                'date' => \Carbon\Carbon::parse($prescription->prescription_date)->format('d/m/Y')
            ]
        );
    }

    /**
     * Notifier une ordonnance envoyée
     */
    public static function notifyPrescriptionSent(Prescription $prescription): void
    {
        $patient = $prescription->patient;
        
        self::createNotification(
            $patient,
            'prescription',
            'Ordonnance envoyée',
            "Votre ordonnance a été envoyée avec succès. Vous pouvez la consulter et la télécharger.",
            route('prescriptions.patient-show', $prescription),
            [
                'prescription_id' => $prescription->id,
                'date' => \Carbon\Carbon::parse($prescription->prescription_date)->format('d/m/Y')
            ]
        );
    }

    /**
     * Notifier une ordonnance annulée
     */
    public static function notifyCancelledPrescription(Prescription $prescription): void
    {
        $patient = $prescription->patient;
        
        self::createNotification(
            $patient,
            'prescription',
            'Ordonnance annulée',
            "Votre ordonnance du " . \Carbon\Carbon::parse($prescription->prescription_date)->format('d/m/Y') . " a été annulée par votre médecin.",
            route('prescriptions.patient-index'),
            [
                'prescription_id' => $prescription->id,
                'date' => \Carbon\Carbon::parse($prescription->prescription_date)->format('d/m/Y')
            ]
        );
    }

    /**
     * Notifier une nouvelle consultation
     */
    public static function notifyNewConsultation(Consultation $consultation): void
    {
        $patient = $consultation->patient;
        $doctor = $consultation->doctor;
        
        self::createNotification(
            $patient,
            'consultation',
            'Nouvelle consultation programmée',
            "Une consultation avec Dr. {$doctor->first_name} {$doctor->last_name} a été programmée pour le " . \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y') . ".",
            route('consultations.patient-show', $consultation),
            [
                'consultation_id' => $consultation->id,
                'doctor_name' => $doctor->full_name,
                'date' => \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y')
            ]
        );
    }

    /**
     * Notifier une consultation terminée
     */
    public static function notifyCompletedConsultation(Consultation $consultation): void
    {
        $patient = $consultation->patient;
        
        self::createNotification(
            $patient,
            'consultation',
            'Consultation terminée',
            "Votre consultation du " . \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y') . " a été terminée. Consultez les résultats et prescriptions.",
            route('consultations.patient-show', $consultation),
            [
                'consultation_id' => $consultation->id,
                'date' => \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y')
            ]
        );
    }

    /**
     * Notifier un nouvel examen
     */
    public static function notifyNewExamination(Examination $examination): void
    {
        $patient = $examination->consultation->patient;
        $doctor = $examination->doctor;
        
        self::createNotification(
            $patient,
            'examination',
            'Nouvel examen prescrit',
            "Dr. {$doctor->first_name} {$doctor->last_name} vous a prescrit un examen : {$examination->examination_name}.",
            route('examinations.patient-show', $examination),
            [
                'examination_id' => $examination->id,
                'doctor_name' => $doctor->full_name,
                'examination_name' => $examination->examination_name
            ]
        );
    }

    /**
     * Notifier un examen terminé
     */
    public static function notifyCompletedExamination(Examination $examination): void
    {
        $patient = $examination->consultation->patient;
        
        self::createNotification(
            $patient,
            'examination',
            'Examen terminé',
            "Votre examen {$examination->examination_name} a été terminé. Consultez les résultats.",
            route('examinations.patient-show', $examination),
            [
                'examination_id' => $examination->id,
                'examination_name' => $examination->examination_name
            ]
        );
    }

    /**
     * Notifier la création d'un dossier médical
     */
    public static function notifyMedicalRecordCreated(MedicalRecord $medicalRecord): void
    {
        $patient = $medicalRecord->patient;
        $doctor = $medicalRecord->assignedDoctor;
        
        self::createNotification(
            $patient,
            'medical_record',
            'Dossier médical créé',
            "Votre dossier médical a été créé avec succès par Dr. {$doctor->first_name} {$doctor->last_name}. Vous pouvez maintenant le consulter.",
            route('medical-records.show', $medicalRecord),
            [
                'medical_record_id' => $medicalRecord->id,
                'doctor_name' => $doctor->full_name,
                'date' => $medicalRecord->created_at->format('d/m/Y')
            ]
        );
    }

    /**
     * Notifier la validation d'un dossier médical
     */
    public static function notifyMedicalRecordValidated(MedicalRecord $medicalRecord): void
    {
        $patient = $medicalRecord->patient;
        
        self::createNotification(
            $patient,
            'medical_record',
            'Dossier médical validé',
            "Votre dossier médical a été validé et est maintenant accessible. Consultez-le pour voir toutes vos informations médicales.",
            route('medical-records.show', $medicalRecord),
            [
                'medical_record_id' => $medicalRecord->id,
                'date' => $medicalRecord->reviewed_at->format('d/m/Y')
            ]
        );
    }
} 