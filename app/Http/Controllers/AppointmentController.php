<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use App\Models\Consultation;
use App\Services\NotificationService;
use App\Services\SecretaryNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * Afficher la page de sélection du type de rendez-vous
     */
    public function index(): View
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }

        // Vérifier si le patient a un dossier médical approuvé
        if (!$user->medicalRecord || !$user->medicalRecord->isApproved()) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Vous devez avoir un dossier médical approuvé pour prendre rendez-vous.');
        }

        return view('appointments.index');
    }

    /**
     * Afficher la page de sélection du type de consultation
     */
    public function selectAppointmentType(): View
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }

        // Vérifier si le patient a un dossier médical approuvé
        if (!$user->medicalRecord || !$user->medicalRecord->isApproved()) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Vous devez avoir un dossier médical approuvé pour prendre rendez-vous.');
        }

        return view('appointments.select-appointment-type');
    }

    /**
     * Afficher le formulaire de prise de rendez-vous général
     */
    public function createGeneral(): View
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }

        $timeSlots = Appointment::getAvailableTimeSlots();
        $minDate = Carbon::now()->addDay()->format('Y-m-d'); // Pas de rendez-vous le jour même

        return view('appointments.create-general', compact('timeSlots', 'minDate'));
    }

    /**
     * Afficher la page de sélection de spécialité
     */
    public function selectSpecialty(): View
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }

        // Obtenir toutes les spécialités disponibles
        $specialties = User::where('role', 'specialist')
            ->where('is_active', true)
            ->distinct()
            ->pluck('specialty')
            ->filter()
            ->values();

        return view('appointments.select-specialty', compact('specialties'));
    }

    /**
     * Afficher le formulaire de prise de rendez-vous spécialisé
     */
    public function createSpecialist(Request $request): View
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }

        $specialty = $request->query('specialty');
        
        if (!$specialty) {
            return redirect()->route('appointments.select-specialty')
                ->with('error', 'Veuillez sélectionner une spécialité.');
        }

        // Vérifier que la spécialité existe
        $specialists = User::where('role', 'specialist')
            ->where('specialty', $specialty)
            ->where('is_active', true)
            ->get();

        if ($specialists->isEmpty()) {
            return redirect()->route('appointments.select-specialty')
                ->with('error', 'Aucun spécialiste disponible pour cette spécialité.');
        }

        $timeSlots = Appointment::getAvailableTimeSlots();
        $minDate = Carbon::now()->addDay()->format('Y-m-d');

        return view('appointments.create-specialist', compact('specialty', 'specialists', 'timeSlots', 'minDate'));
    }

    /**
     * Afficher le formulaire de prise de rendez-vous d'urgence
     */
    public function createEmergency(): View
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }

        // Vérifier si le patient a un dossier médical approuvé
        if (!$user->medicalRecord || !$user->medicalRecord->isApproved()) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Vous devez avoir un dossier médical approuvé pour prendre rendez-vous.');
        }

        $timeSlots = Appointment::getEmergencyTimeSlots();
        $minDate = Carbon::now()->format('Y-m-d'); // Urgences possibles le jour même

        return view('appointments.create-emergency', compact('timeSlots', 'minDate'));
    }

    /**
     * Enregistrer un nouveau rendez-vous
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }

        $validated = $request->validate([
            'appointment_type' => 'required|in:general,specialist,emergency',
            'specialty' => 'nullable|string',
            'doctor_id' => 'nullable|exists:users,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'reason' => 'required|string|min:10|max:500',
        ]);

        // Vérifier la date selon le type de rendez-vous
        if ($validated['appointment_type'] === 'emergency') {
            // Pour les urgences, permettre le jour même
            if (Carbon::parse($validated['appointment_date'])->isBefore(Carbon::today())) {
                return back()->withErrors(['appointment_date' => 'La date d\'urgence ne peut pas être dans le passé.']);
            }
        } else {
            // Pour les autres types, pas de rendez-vous le jour même
            if (Carbon::parse($validated['appointment_date'])->isBefore(Carbon::tomorrow())) {
                return back()->withErrors(['appointment_date' => 'Les rendez-vous doivent être pris au moins un jour à l\'avance.']);
            }
        }

        // Vérifier que l'heure est valide
        $appointment = new Appointment();
        $appointment->appointment_time = $validated['appointment_time'];
        if (!$appointment->isValidTimeSlot()) {
            return back()->withErrors(['appointment_time' => 'L\'heure sélectionnée n\'est pas valide. Les consultations sont de 8h à 17h30, pause de 12h30 à 14h.']);
        }

        // Assigner le médecin selon le type de rendez-vous
        if ($validated['appointment_type'] === 'general') {
            // Assigner un médecin généraliste au hasard
            $doctors = User::where('role', 'doctor')
                ->where('is_active', true)
                ->get();

            if ($doctors->isEmpty()) {
                return back()->withErrors(['general' => 'Aucun médecin généraliste disponible.']);
            }

            $assignedDoctor = $doctors->random();
            $appointment->doctor_id = $assignedDoctor->id;
            $appointment->appointment_type = 'general';
        } elseif ($validated['appointment_type'] === 'emergency') {
            // Assigner un médecin disponible pour l'urgence (généraliste ou spécialiste)
            $doctors = User::whereIn('role', ['doctor', 'specialist'])
                ->where('is_active', true)
                ->get();

            if ($doctors->isEmpty()) {
                return back()->withErrors(['emergency' => 'Aucun médecin disponible pour les urgences.']);
            }

            $assignedDoctor = $doctors->random();
            $appointment->doctor_id = $assignedDoctor->id;
            $appointment->appointment_type = 'emergency';
            if ($assignedDoctor->role === 'specialist') {
                $appointment->specialty = $assignedDoctor->specialty;
            }
        } else {
            // Rendez-vous spécialisé
            if (empty($validated['doctor_id'])) {
                return back()->withErrors(['doctor_id' => 'Veuillez sélectionner un spécialiste.']);
            }

            $doctor = User::find($validated['doctor_id']);
            if (!$doctor || $doctor->role !== 'specialist' || $doctor->specialty !== $validated['specialty']) {
                return back()->withErrors(['doctor_id' => 'Spécialiste invalide.']);
            }

            $appointment->doctor_id = $doctor->id;
            $appointment->appointment_type = 'specialist';
            $appointment->specialty = $validated['specialty'];
        }

        // Vérifier la disponibilité du créneau
        if (!Appointment::isTimeSlotAvailable($appointment->doctor_id, $validated['appointment_date'], $validated['appointment_time'])) {
            return back()->withErrors(['appointment_time' => 'Ce créneau n\'est plus disponible. Veuillez en choisir un autre.']);
        }

        $appointment->patient_id = $user->id;
        $appointment->appointment_date = $validated['appointment_date'];
        $appointment->appointment_time = $validated['appointment_time'];
        $appointment->reason = $validated['reason'];
        $appointment->status = 'pending';
        $appointment->save();

        // Notifier la secrétaire du nouveau rendez-vous
        SecretaryNotificationService::notifyNewAppointment($appointment);

        return redirect()->route('appointments.index')
            ->with('success', 'Rendez-vous créé avec succès !');
    }

    /**
     * Afficher les rendez-vous du patient
     */
    public function myAppointments(): View
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }

        $appointments = $user->patientAppointments()
            ->with('doctor')
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get();

        return view('appointments.my-appointments', compact('appointments'));
    }

    /**
     * Afficher les rendez-vous assignés au médecin
     */
    public function assignedAppointments(): View
    {
        $user = auth()->user();
        
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé.');
        }

        $appointments = $user->doctorAppointments()
            ->with('patient')
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        return view('appointments.assigned', compact('appointments'));
    }

    /**
     * Afficher tous les rendez-vous du médecin (pour le dashboard)
     */
    public function doctorAppointments(): View
    {
        $user = auth()->user();
        
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé.');
        }

        $appointments = $user->doctorAppointments()
            ->with('patient')
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get();

        return view('appointments.doctor-appointments', compact('appointments'));
    }

    /**
     * Afficher un rendez-vous pour validation
     */
    public function review(Appointment $appointment): View
    {
        $user = auth()->user();
        
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé.');
        }

        if ($appointment->doctor_id !== $user->id) {
            abort(403, 'Ce rendez-vous ne vous est pas assigné.');
        }

        return view('appointments.review', compact('appointment'));
    }

    /**
     * Approuver un rendez-vous et créer automatiquement une consultation
     */
    public function approve(Request $request, Appointment $appointment): RedirectResponse
    {
        $user = auth()->user();
        
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé.');
        }

        if ($appointment->doctor_id !== $user->id) {
            abort(403, 'Ce rendez-vous ne vous est pas assigné.');
        }

        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $appointment->status = 'approved';
        $appointment->notes = $validated['notes'] ?? null;
        $appointment->save();

        // Créer une notification pour le patient
        \App\Services\NotificationService::createAppointmentNotification($appointment, 'approved');

        // Créer automatiquement une consultation
        $consultation = \App\Models\Consultation::create([
            'appointment_id' => $appointment->id,
            'doctor_id' => $user->id,
            'patient_id' => $appointment->patient_id,
            'consultation_date' => $appointment->appointment_date,
            'consultation_time' => $appointment->appointment_time,
            'symptoms' => 'À compléter lors de la consultation',
            'diagnosis' => null,
            'treatment_plan' => null,
            'notes' => null,
            'status' => 'in_progress',
        ]);

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Rendez-vous approuvé et consultation créée automatiquement ! Vous pouvez maintenant compléter les informations de la consultation.');
    }

    /**
     * Rejeter un rendez-vous
     */
    public function reject(Request $request, Appointment $appointment): RedirectResponse
    {
        $user = auth()->user();
        
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé.');
        }

        if ($appointment->doctor_id !== $user->id) {
            abort(403, 'Ce rendez-vous ne vous est pas assigné.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500',
        ]);

        $appointment->status = 'rejected';
        $appointment->rejection_reason = $validated['rejection_reason'];
        $appointment->save();

        // Créer une notification pour le patient
        \App\Services\NotificationService::createAppointmentNotification($appointment, 'rejected');

        return redirect()->route('appointments.assigned')
            ->with('success', 'Rendez-vous rejeté. Le patient sera notifié.');
    }

    /**
     * Afficher les détails d'un rendez-vous
     */
    public function show(Appointment $appointment): View
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur est le patient du rendez-vous
        if ($appointment->patient_id !== $user->id) {
            abort(403, 'Vous ne pouvez pas voir ce rendez-vous.');
        }
        
        // Charger les relations nécessaires
        $appointment->load(['doctor', 'patient', 'consultation.examinations', 'consultation.prescriptions']);
        
        return view('appointments.show', compact('appointment'));
    }

    /**
     * Annuler un rendez-vous (patient)
     */
    public function cancel(Appointment $appointment): RedirectResponse
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }

        if ($appointment->patient_id !== $user->id) {
            abort(403, 'Ce rendez-vous ne vous appartient pas.');
        }

        if (!$appointment->isPending()) {
            return back()->with('error', 'Seuls les rendez-vous en attente peuvent être annulés.');
        }

        $appointment->status = 'cancelled';
        $appointment->save();

        return redirect()->route('appointments.my-appointments')
            ->with('success', 'Rendez-vous annulé avec succès.');
    }
}
