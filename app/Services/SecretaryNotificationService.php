<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\MedicalRecordRequest;

class SecretaryNotificationService
{
    /**
     * Créer une notification générique pour la secrétaire
     */
    public static function createNotification($secretaryId, $title, $message, $icon, $actionUrl = null)
    {
        return Notification::create([
            'user_id' => $secretaryId,
            'type' => 'secretary_notification',
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'action_url' => $actionUrl,
            'is_read' => false,
        ]);
    }

    /**
     * Notifier d'un nouveau rendez-vous créé
     */
    public static function notifyNewAppointment(Appointment $appointment)
    {
        // Trouver toutes les secrétaires
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            $patient = User::find($appointment->patient_id);
            $doctor = User::find($appointment->doctor_id);
            
            $doctorName = $doctor ? "Dr. {$doctor->first_name} {$doctor->last_name}" : "Médecin";
            
            self::createNotification(
                $secretary->id,
                'Nouveau Rendez-vous Créé',
                "Un nouveau rendez-vous a été créé pour {$patient->first_name} {$patient->last_name} avec {$doctorName} le " . $appointment->appointment_date->format('d/m/Y') . " à " . $appointment->appointment_time,
                '📅',
                route('secretaire.appointments.show', $appointment->id)
            );
        }
    }

    /**
     * Notifier d'un rendez-vous approuvé
     */
    public static function notifyAppointmentApproved(Appointment $appointment)
    {
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            $patient = User::find($appointment->patient_id);
            $doctor = User::find($appointment->doctor_id);
            
            $doctorName = $doctor ? "Dr. {$doctor->first_name} {$doctor->last_name}" : "Médecin";
            
            self::createNotification(
                $secretary->id,
                'Rendez-vous Approuvé',
                "Le rendez-vous de {$patient->first_name} {$patient->last_name} avec {$doctorName} du " . $appointment->appointment_date->format('d/m/Y') . " a été approuvé.",
                '✅',
                route('secretaire.appointments.show', $appointment->id)
            );
        }
    }

    /**
     * Notifier d'un rendez-vous rejeté
     */
    public static function notifyAppointmentRejected(Appointment $appointment)
    {
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            $patient = User::find($appointment->patient_id);
            $doctor = User::find($appointment->doctor_id);
            
            $doctorName = $doctor ? "Dr. {$doctor->first_name} {$doctor->last_name}" : "Médecin";
            
            self::createNotification(
                $secretary->id,
                'Rendez-vous Rejeté',
                "Le rendez-vous de {$patient->first_name} {$patient->last_name} avec {$doctorName} du " . $appointment->appointment_date->format('d/m/Y') . " a été rejeté.",
                '❌',
                route('secretaire.appointments.index')
            );
        }
    }

    /**
     * Notifier d'une demande de création de dossier médical
     */
    public static function notifyMedicalRecordRequest(MedicalRecordRequest $request)
    {
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            $patient = User::find($request->patient_id);
            $doctor = User::find($request->assigned_doctor_id);
            
            $doctorName = $doctor ? "Dr. {$doctor->first_name} {$doctor->last_name}" : "Médecin";
            
            self::createNotification(
                $secretary->id,
                'Demande de Création de Dossier Médical',
                "Le patient {$patient->first_name} {$patient->last_name} a demandé la création de son dossier médical. Assigné à {$doctorName}.",
                '📋',
                route('secretaire.appointments.index')
            );
        }
    }

    /**
     * Notifier d'un nouveau patient inscrit
     */
    public static function notifyNewPatient(User $patient)
    {
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            self::createNotification(
                $secretary->id,
                'Nouveau Patient Inscrit',
                "Un nouveau patient s'est inscrit : {$patient->first_name} {$patient->last_name}.",
                '👤',
                route('secretaire.patients.show', $patient->id)
            );
        }
    }

    /**
     * Notifier d'un nouveau médecin/spécialiste inscrit
     */
    public static function notifyNewMedicalProfessional(User $medicalProfessional)
    {
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            $role = $medicalProfessional->role === 'specialist' ? 'Spécialiste' : 'Médecin';
            $specialty = $medicalProfessional->specialty ? " ({$medicalProfessional->specialty})" : "";
            
            self::createNotification(
                $secretary->id,
                "Nouveau {$role} Inscrit",
                "Un nouveau {$role}{$specialty} s'est inscrit : Dr. {$medicalProfessional->first_name} {$medicalProfessional->last_name}.",
                '🩺',
                route('secretaire.doctors.show', $medicalProfessional->id)
            );
        }
    }

    /**
     * Notifier d'un rendez-vous annulé
     */
    public static function notifyAppointmentCancelled(Appointment $appointment)
    {
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            $patient = User::find($appointment->patient_id);
            $doctor = User::find($appointment->doctor_id);
            
            $doctorName = $doctor ? "Dr. {$doctor->first_name} {$doctor->last_name}" : "Médecin";
            
            self::createNotification(
                $secretary->id,
                'Rendez-vous Annulé',
                "Le rendez-vous de {$patient->first_name} {$patient->last_name} avec {$doctorName} du " . $appointment->appointment_date->format('d/m/Y') . " a été annulé.",
                '🚫',
                route('secretaire.appointments.index')
            );
        }
    }

    /**
     * Notifier d'un rendez-vous modifié
     */
    public static function notifyAppointmentModified(Appointment $appointment)
    {
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            $patient = User::find($appointment->patient_id);
            $doctor = User::find($appointment->doctor_id);
            
            $doctorName = $doctor ? "Dr. {$doctor->first_name} {$doctor->last_name}" : "Médecin";
            
            self::createNotification(
                $secretary->id,
                'Rendez-vous Modifié',
                "Le rendez-vous de {$patient->first_name} {$patient->last_name} avec {$doctorName} a été modifié pour le " . $appointment->appointment_date->format('d/m/Y') . " à " . $appointment->appointment_time,
                '✏️',
                route('secretaire.appointments.show', $appointment->id)
            );
        }
    }

    /**
     * Notifier d'une consultation terminée
     */
    public static function notifyConsultationCompleted(Consultation $consultation)
    {
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            $patient = User::find($consultation->patient_id);
            $doctor = User::find($consultation->doctor_id);
            
            $doctorName = $doctor ? "Dr. {$doctor->first_name} {$doctor->last_name}" : "Médecin";
            
            self::createNotification(
                $secretary->id,
                'Consultation Terminée',
                "La consultation de {$patient->first_name} {$patient->last_name} avec {$doctorName} a été terminée.",
                '✅',
                route('secretaire.appointments.index')
            );
        }
    }

    /**
     * Notifier d'un rappel de rendez-vous (24h avant)
     */
    public static function notifyAppointmentReminder(Appointment $appointment)
    {
        $secretaries = User::where('role', 'secretaire')->get();
        
        foreach ($secretaries as $secretary) {
            $patient = User::find($appointment->patient_id);
            $doctor = User::find($appointment->doctor_id);
            
            $doctorName = $doctor ? "Dr. {$doctor->first_name} {$doctor->last_name}" : "Médecin";
            
            self::createNotification(
                $secretary->id,
                'Rappel de Rendez-vous',
                "Rappel : Rendez-vous demain avec {$patient->first_name} {$patient->last_name} et {$doctorName} à " . $appointment->appointment_time,
                '⏰',
                route('secretaire.appointments.show', $appointment->id)
            );
        }
    }
} 