<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Prescription;
use App\Models\MedicalRecord;
use App\Models\Appointment;
use App\Models\MedicalRecordRequest;

class NotificationService
{
    /**
     * Créer une notification pour une nouvelle prescription
     */
    public static function createPrescriptionNotification(Prescription $prescription): void
    {
        Notification::create([
            'user_id' => $prescription->patient_id,
            'type' => 'prescription',
            'title' => 'Nouvelle ordonnance disponible',
            'message' => "Dr. {$prescription->doctor->first_name} {$prescription->doctor->last_name} vous a prescrit une nouvelle ordonnance.",
            'action_url' => route('prescriptions.patient-show', $prescription),
            'data' => [
                'prescription_id' => $prescription->id,
                'doctor_name' => $prescription->doctor->full_name,
            ]
        ]);
    }

    /**
     * Créer une notification pour un dossier médical modifié
     */
    public static function createMedicalRecordNotification(MedicalRecord $medicalRecord, string $action): void
    {
        $messages = [
            'updated' => 'Votre dossier médical a été mis à jour par le médecin.',
            'approved' => 'Votre dossier médical a été approuvé par le médecin.',
            'rejected' => 'Votre dossier médical a été rejeté. Veuillez le modifier et le resoumettre.',
        ];

        Notification::create([
            'user_id' => $medicalRecord->patient_id,
            'type' => 'medical_record',
            'title' => 'Dossier médical ' . ($action === 'approved' ? 'approuvé' : ($action === 'rejected' ? 'rejeté' : 'modifié')),
            'message' => $messages[$action] ?? 'Votre dossier médical a été modifié.',
            'action_url' => route('medical-records.index'),
            'data' => [
                'medical_record_id' => $medicalRecord->id,
                'action' => $action,
            ]
        ]);
    }

    /**
     * Créer une notification pour un rendez-vous
     */
    public static function createAppointmentNotification(Appointment $appointment, string $action): void
    {
        $messages = [
            'approved' => "Votre rendez-vous du {$appointment->appointment_date->format('d/m/Y')} à {$appointment->appointment_time} a été approuvé.",
            'rejected' => "Votre rendez-vous du {$appointment->appointment_date->format('d/m/Y')} a été rejeté.",
            'cancelled' => "Votre rendez-vous du {$appointment->appointment_date->format('d/m/Y')} a été annulé.",
        ];

        Notification::create([
            'user_id' => $appointment->patient_id,
            'type' => 'appointment',
            'title' => 'Rendez-vous ' . ($action === 'approved' ? 'approuvé' : ($action === 'rejected' ? 'rejeté' : 'annulé')),
            'message' => $messages[$action] ?? 'Votre rendez-vous a été modifié.',
            'action_url' => route('appointments.my-appointments'),
            'data' => [
                'appointment_id' => $appointment->id,
                'action' => $action,
                'date' => $appointment->appointment_date->format('d/m/Y'),
                'time' => $appointment->appointment_time,
            ]
        ]);
    }

    /**
     * Créer une notification pour une demande de création de dossier médical
     */
    public static function createMedicalRecordRequestNotification(MedicalRecordRequest $request, string $action): void
    {
        $messages = [
            'new_request' => "Nouvelle demande de création de dossier médical reçue de {$request->patient->first_name} {$request->patient->last_name}.",
            'appointment_scheduled' => "Rendez-vous programmé pour la création de votre dossier médical le " . ($request->appointment_date ? $request->appointment_date->format('d/m/Y') : 'date non définie') . " à " . ($request->appointment_time ? $request->appointment_time->format('H:i') : 'heure non définie') . ".",
            'appointment_scheduled_secretary' => "Nouveau rendez-vous programmé pour la création de dossier médical : {$request->patient->first_name} {$request->patient->last_name} le " . ($request->appointment_date ? $request->appointment_date->format('d/m/Y') : 'date non définie') . " à " . ($request->appointment_time ? $request->appointment_time->format('H:i') : 'heure non définie') . ".",
            'completed' => "Votre demande de création de dossier médical a été traitée. Le dossier a été créé avec succès.",
            'completed_secretary' => "Dossier médical créé avec succès pour {$request->patient->first_name} {$request->patient->last_name}.",
            'rejected' => "Votre demande de création de dossier médical a été rejetée. Motif : " . ($request->rejection_reason ?? 'Aucun motif spécifié'),
            'rejected_secretary' => "Demande de création de dossier médical rejetée pour {$request->patient->first_name} {$request->patient->last_name}.",
            'secretary_notification' => "Nouvelle demande de création de dossier médical reçue de {$request->patient->first_name} {$request->patient->last_name}.",
        ];

        $titles = [
            'new_request' => 'Nouvelle demande de dossier médical',
            'appointment_scheduled' => 'Rendez-vous programmé',
            'appointment_scheduled_secretary' => 'Nouveau rendez-vous dossier médical',
            'completed' => 'Demande traitée',
            'completed_secretary' => 'Dossier médical créé',
            'rejected' => 'Demande rejetée',
            'rejected_secretary' => 'Demande rejetée',
            'secretary_notification' => 'Nouvelle demande dossier médical',
        ];

        $actionUrls = [
            'new_request' => route('medical-record-requests.assigned'),
            'appointment_scheduled' => route('medical-record-requests.index'),
            'appointment_scheduled_secretary' => route('secretaire.appointments.index'),
            'completed' => route('medical-records.index'),
            'completed_secretary' => route('secretaire.appointments.index'),
            'rejected' => route('medical-record-requests.index'),
            'rejected_secretary' => route('secretaire.appointments.index'),
            'secretary_notification' => route('secretaire.appointments.index'),
        ];

        // Notifier le médecin assigné
        if (in_array($action, ['new_request', 'appointment_scheduled', 'completed', 'rejected'])) {
            Notification::create([
                'user_id' => $request->assigned_doctor_id,
                'type' => 'medical_record_request',
                'title' => $titles[$action] ?? 'Demande de dossier médical',
                'message' => $messages[$action] ?? 'Nouvelle demande de dossier médical.',
                'action_url' => $actionUrls[$action] ?? route('medical-record-requests.assigned'),
                'data' => [
                    'request_id' => $request->id,
                    'patient_name' => $request->patient->full_name,
                    'action' => $action,
                ]
            ]);
        }

        // Notifier le patient
        if (in_array($action, ['appointment_scheduled', 'completed', 'rejected'])) {
            Notification::create([
                'user_id' => $request->patient_id,
                'type' => 'medical_record_request',
                'title' => $titles[$action] ?? 'Demande de dossier médical',
                'message' => $messages[$action] ?? 'Votre demande de dossier médical a été traitée.',
                'action_url' => $actionUrls[$action] ?? route('medical-record-requests.index'),
                'data' => [
                    'request_id' => $request->id,
                    'action' => $action,
                ]
            ]);
        }

        // Notifier la secrétaire
        if (in_array($action, ['secretary_notification', 'appointment_scheduled_secretary', 'completed_secretary', 'rejected_secretary'])) {
            // Trouver toutes les secrétaires
            $secretaries = \App\Models\User::where('role', 'secretaire')->get();
            
            foreach ($secretaries as $secretary) {
                Notification::create([
                    'user_id' => $secretary->id,
                    'type' => 'medical_record_request',
                    'title' => $titles[$action] ?? 'Demande de dossier médical',
                    'message' => $messages[$action] ?? 'Nouvelle demande de dossier médical.',
                    'action_url' => $actionUrls[$action] ?? route('secretaire.appointments.index'),
                    'data' => [
                        'request_id' => $request->id,
                        'patient_name' => $request->patient->full_name,
                        'action' => $action,
                    ]
                ]);
            }
        }
    }
} 