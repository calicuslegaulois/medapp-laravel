<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecordRequest;
use App\Models\User;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Services\DoctorNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

class MedicalRecordRequestController extends Controller
{
    /**
     * Afficher le formulaire de demande de création de dossier médical
     */
    public function create()
    {
        $user = auth()->user();
        
        // Vérifier si le patient a déjà un dossier
        if ($user->medicalRecord) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Vous avez déjà un dossier médical.');
        }
        
        // Vérifier si le patient a déjà une demande en cours
        if ($user->medicalRecordRequests()->whereIn('status', ['pending', 'approved'])->exists()) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Vous avez déjà une demande de création de dossier médical en cours.');
        }

        return view('medical-record-requests.create');
    }

    /**
     * Enregistrer la demande de création de dossier médical
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        // Vérifier si le patient a déjà un dossier
        if ($user->medicalRecord) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Vous avez déjà un dossier médical.');
        }
        
        // Vérifier si le patient a déjà une demande en cours
        if ($user->medicalRecordRequests()->whereIn('status', ['pending', 'approved'])->exists()) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Vous avez déjà une demande de création de dossier médical en cours.');
        }

        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        // Attribuer automatiquement à un médecin généraliste disponible
        $availableDoctor = $this->assignToAvailableDoctor();
        
        if (!$availableDoctor) {
            return redirect()->back()
                ->with('error', 'Aucun médecin généraliste disponible pour le moment. Veuillez réessayer plus tard.');
        }

        // Créer la demande
        $medicalRecordRequest = new MedicalRecordRequest([
            'patient_id' => $user->id,
            'assigned_doctor_id' => $availableDoctor->id,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);
        
        $medicalRecordRequest->save();

        // Notifier le médecin
        NotificationService::createMedicalRecordRequestNotification($medicalRecordRequest, 'new_request');
        
        // Notifier la secrétaire
        NotificationService::createMedicalRecordRequestNotification($medicalRecordRequest, 'secretary_notification');

        return redirect()->route('medical-record-requests.index')
            ->with('success', 'Votre demande de création de dossier médical a été envoyée avec succès. Le Dr. ' . $availableDoctor->first_name . ' ' . $availableDoctor->last_name . ' vous contactera pour programmer un rendez-vous.');
    }

    /**
     * Afficher la liste des demandes du patient
     */
    public function index(): View
    {
        $user = auth()->user();
        $requests = $user->medicalRecordRequests()->with('assignedDoctor')->latest()->get();

        return view('medical-record-requests.index', compact('requests'));
    }

    /**
     * Afficher les demandes assignées au médecin
     */
    public function assignedRequests(): View
    {
        $user = auth()->user();
        
        if (!in_array($user->role, ['doctor', 'specialist'])) {
            abort(403, 'Accès non autorisé.');
        }

        $requests = MedicalRecordRequest::with(['patient'])
            ->where('assigned_doctor_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->latest()
            ->get();

        return view('medical-record-requests.assigned', compact('requests'));
    }

    /**
     * Afficher le formulaire de programmation de rendez-vous
     */
    public function scheduleAppointment($requestId)
    {
        $user = auth()->user();
        
        // Récupérer manuellement la demande médicale
        $medicalRecordRequest = MedicalRecordRequest::findOrFail($requestId);
        
        // Débogage pour comprendre le problème
        \Log::info('Tentative d\'accès à scheduleAppointment', [
            'user_id' => $user->id,
            'user_role' => $user->role,
            'request_id' => $medicalRecordRequest->id,
            'assigned_doctor_id' => $medicalRecordRequest->assigned_doctor_id,
            'patient_id' => $medicalRecordRequest->patient_id
        ]);
        
        if ($user->id !== $medicalRecordRequest->assigned_doctor_id) {
            \Log::warning('Accès refusé à scheduleAppointment', [
                'user_id' => $user->id,
                'assigned_doctor_id' => $medicalRecordRequest->assigned_doctor_id
            ]);
            abort(403, 'Vous n\'êtes pas autorisé à programmer ce rendez-vous. ID utilisateur: ' . $user->id . ', ID médecin assigné: ' . $medicalRecordRequest->assigned_doctor_id);
        }

        return view('medical-record-requests.schedule-appointment', compact('medicalRecordRequest'));
    }

    /**
     * Afficher le formulaire de rendez-vous (alias pour la compatibilité)
     */
    public function showAppointmentForm($requestId)
    {
        return $this->scheduleAppointment($requestId);
    }

    /**
     * Sauvegarder le rendez-vous programmé
     */
    public function storeAppointment(Request $request, $requestId): RedirectResponse
    {
        // Logs de débogage détaillés
        \Log::info('=== DÉBUT storeAppointment ===');
        \Log::info('Headers reçus', $request->headers->all());
        \Log::info('Session ID', ['session_id' => session()->getId()]);
        \Log::info('Session data', session()->all());
        
        $user = auth()->user();
        
        if (!$user) {
            \Log::error('Aucun utilisateur connecté dans storeAppointment');
            abort(403, 'Aucun utilisateur connecté.');
        }
        
        \Log::info('Utilisateur connecté', [
            'user_id' => $user->id,
            'user_name' => $user->first_name . ' ' . $user->last_name,
            'user_role' => $user->role
        ]);
        
        // Récupérer manuellement la demande médicale
        $medicalRecordRequest = MedicalRecordRequest::findOrFail($requestId);
        
        \Log::info('Demande médicale', [
            'request_id' => $medicalRecordRequest->id,
            'assigned_doctor_id' => $medicalRecordRequest->assigned_doctor_id,
            'patient_id' => $medicalRecordRequest->patient_id,
            'current_status' => $medicalRecordRequest->status
        ]);
        
        \Log::info('Données reçues', $request->all());
        
        if ($user->id !== $medicalRecordRequest->assigned_doctor_id) {
            \Log::warning('Accès refusé dans storeAppointment', [
                'user_id' => $user->id,
                'assigned_doctor_id' => $medicalRecordRequest->assigned_doctor_id
            ]);
            abort(403, 'Vous n\'êtes pas autorisé à programmer ce rendez-vous.');
        }
        
        \Log::info('Autorisation OK, début de la validation');
        
        try {
            $validated = $request->validate([
                'appointment_date' => 'required|date|after:today',
                'appointment_time' => 'required|date_format:H:i',
                'notes' => 'nullable|string|max:1000',
            ]);
            
            \Log::info('Validation OK', $validated);
            
            // Créer un vrai rendez-vous dans la table appointments
            $appointment = new \App\Models\Appointment([
                'patient_id' => $medicalRecordRequest->patient_id,
                'doctor_id' => $medicalRecordRequest->assigned_doctor_id,
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'appointment_type' => 'medical_record_creation',
                'status' => 'approved',
                'notes' => $validated['notes'] ?? 'Rendez-vous pour création de dossier médical',
                'created_by' => $user->id,
            ]);
            
            $appointment->save();
            
            // Mettre à jour la demande médicale
            $medicalRecordRequest->update([
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'status' => 'approved',
                'notes' => $validated['notes'] ?? $medicalRecordRequest->notes,
                'appointment_id' => $appointment->id, // Lier le rendez-vous
            ]);
            
            \Log::info('Mise à jour OK', [
                'new_status' => $medicalRecordRequest->status,
                'new_appointment_date' => $medicalRecordRequest->appointment_date,
                'new_appointment_time' => $medicalRecordRequest->appointment_time,
                'appointment_id' => $appointment->id
            ]);
            
            // Notifier le patient
            NotificationService::createMedicalRecordRequestNotification($medicalRecordRequest, 'appointment_scheduled');
            
            // Notifier la secrétaire
            NotificationService::createMedicalRecordRequestNotification($medicalRecordRequest, 'appointment_scheduled_secretary');
            
            \Log::info('Notifications envoyées');
            
            return redirect()->route('medical-record-requests.assigned')
                ->with('success', 'Rendez-vous programmé avec succès pour le ' . $validated['appointment_date'] . ' à ' . $validated['appointment_time'] . '. Le patient et la secrétaire ont été notifiés.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Erreur de validation', [
                'errors' => $e->errors(),
                'message' => $e->getMessage()
            ]);
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Erreur générale dans storeAppointment', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Marquer la demande comme terminée et créer le dossier médical
     */
    public function markAsCompleted(MedicalRecordRequest $request): RedirectResponse
    {
        $user = auth()->user();
        
        if ($user->id !== $request->assigned_doctor_id) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cette demande.');
        }

        // Vérifier que le rendez-vous a eu lieu
        if (!$request->appointment_date || !$request->appointment_time) {
            return redirect()->back()
                ->with('error', 'Impossible de créer le dossier médical : aucun rendez-vous programmé.');
        }

        // Vérifier que le rendez-vous est dans le passé
        $appointmentDateTime = \Carbon\Carbon::parse($request->appointment_date . ' ' . $request->appointment_time);
        if ($appointmentDateTime->isFuture()) {
            return redirect()->back()
                ->with('error', 'Impossible de créer le dossier médical : le rendez-vous n\'a pas encore eu lieu.');
        }

        try {
            // Créer le dossier médical
            $medicalRecord = new \App\Models\MedicalRecord([
                'patient_id' => $request->patient_id,
                'assigned_doctor_id' => $request->assigned_doctor_id,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $medicalRecord->save();

            // Marquer la demande comme terminée
            $request->update([
                'status' => 'completed',
                'completed_at' => now(),
                'medical_record_id' => $medicalRecord->id,
            ]);

            // Notifier le patient
            NotificationService::createMedicalRecordRequestNotification($request, 'completed');
            
            // Notifier la secrétaire
            NotificationService::createMedicalRecordRequestNotification($request, 'completed_secretary');

            return redirect()->route('medical-record-requests.assigned')
                ->with('success', 'Dossier médical créé avec succès ! Le patient peut maintenant consulter son dossier.');

        } catch (\Exception $e) {
            \Log::error('Erreur lors de la création du dossier médical', [
                'request_id' => $request->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de la création du dossier médical. Veuillez réessayer.');
        }
    }

    /**
     * Rejeter la demande
     */
    public function reject(Request $request, MedicalRecordRequest $medicalRecordRequest): RedirectResponse
    {
        $user = auth()->user();
        
        if ($user->id !== $medicalRecordRequest->assigned_doctor_id) {
            abort(403, 'Vous n\'êtes pas autorisé à rejeter cette demande.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500',
        ]);

        $medicalRecordRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        // Notifier le patient
        NotificationService::createMedicalRecordRequestNotification($medicalRecordRequest, 'rejected');
        
        // Notifier la secrétaire
        NotificationService::createMedicalRecordRequestNotification($medicalRecordRequest, 'rejected_secretary');

        return redirect()->route('medical-record-requests.assigned')
            ->with('success', 'Demande rejetée avec succès.');
    }

    /**
     * Attribuer automatiquement à un médecin généraliste disponible
     */
    private function assignToAvailableDoctor(): ?User
    {
        // Trouver tous les médecins généralistes actifs
        $availableDoctors = User::where('role', 'doctor')
            ->where('is_active', true)
            ->get();
        
        if ($availableDoctors->isEmpty()) {
            return null;
        }
        
        // Si c'est la première demande, commencer par le premier médecin
        $totalRequests = MedicalRecordRequest::count();
        if ($totalRequests === 0) {
            return $availableDoctors->first();
        }
        
        // Sinon, faire une répartition équitable (round-robin)
        $doctorIndex = $totalRequests % $availableDoctors->count();
        return $availableDoctors[$doctorIndex];
    }
} 