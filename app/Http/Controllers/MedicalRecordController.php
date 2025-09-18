<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\User;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    /**
     * Afficher le dossier médical du patient
     */
    public function index()
    {
        $user = auth()->user();
        $medicalRecord = $user->medicalRecord;

        return view('medical-records.index', compact('medicalRecord'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $user = auth()->user();
        
        // Vérifier si le patient a déjà un dossier
        if ($user->medicalRecord) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Vous avez déjà un dossier médical.');
        }

        return view('medical-records.create');
    }

    /**
     * Enregistrer le nouveau dossier médical
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        // Vérifier si le patient a déjà un dossier
        if ($user->medicalRecord) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Vous avez déjà un dossier médical.');
        }

        $validated = $request->validate([
            'nationality' => 'required|string|max:100',
            'national_id' => 'nullable|string|max:50',
            'profession' => 'nullable|string|max:100',
            'marital_status' => 'nullable|in:célibataire,marié,divorcé,veuf',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_relation' => 'nullable|string|max:50',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_address' => 'nullable|string',
            'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'allergies' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'surgical_history' => 'nullable|string',
            'family_history' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'vaccinations' => 'nullable|string',
            'lifestyle' => 'nullable|string',
            'height' => 'nullable|numeric|min:50|max:250',
            'weight' => 'nullable|numeric|min:10|max:300',
            'blood_pressure' => 'nullable|string|max:20',
            'heart_rate' => 'nullable|integer|min:40|max:200',
            'temperature' => 'nullable|numeric|min:30|max:45',
            'respiratory_rate' => 'nullable|integer|min:8|max:50',
            'oxygen_saturation' => 'nullable|integer|min:70|max:100',
            'languages_spoken' => 'nullable|string',
            'religion' => 'nullable|string|max:100',
            'cultural_preferences' => 'nullable|string',
            'economic_status' => 'nullable|in:faible,moyen,élevé',
            'social_security_number' => 'nullable|string|max:50',
            'insurance_provider' => 'nullable|string|max:100',
            'insurance_type' => 'nullable|in:CNAM,IPM,mutuelle_privee,sans_couverture,autre',
            'insurance_number' => 'nullable|string|max:100',
            'insurance_expiry_date' => 'nullable|date',
            'reference_health_facility' => 'nullable|string|max:200',
        ]);

        $medicalRecord = new MedicalRecord($validated);
        $medicalRecord->patient_id = $user->id;
        $medicalRecord->status = 'draft';
        $medicalRecord->calculateBMI();
        $medicalRecord->save();

        return redirect()->route('medical-records.index')
            ->with('success', 'Dossier médical créé avec succès. Vous pouvez maintenant le soumettre pour validation.');
    }

    /**
     * Afficher le dossier médical du patient
     */
    public function show(MedicalRecord $medicalRecord): View
    {
        // Vérifier que l'utilisateur connecté est bien le propriétaire du dossier
        if (auth()->id() !== $medicalRecord->patient_id) {
            abort(403, 'Accès non autorisé à ce dossier médical.');
        }

        return view('medical-records.show', compact('medicalRecord'));
    }

    /**
     * Afficher le formulaire d'édition
     * DÉSACTIVÉ - Le patient ne peut plus modifier directement son dossier
     */
    public function edit(MedicalRecord $medicalRecord)
    {
        return redirect()->route('medical-records.index')
            ->with('error', 'La modification directe du dossier médical n\'est plus autorisée. Veuillez faire une demande de modification.');
    }

    /**
     * Mettre à jour le dossier médical
     * DÉSACTIVÉ - Le patient ne peut plus modifier directement son dossier
     */
    public function update(Request $request, MedicalRecord $medicalRecord): RedirectResponse
    {
        return redirect()->route('medical-records.index')
            ->with('error', 'La modification directe du dossier médical n\'est plus autorisée. Veuillez faire une demande de modification.');
    }

    /**
     * Soumettre le dossier pour validation
     */
    public function submit(MedicalRecord $medicalRecord): RedirectResponse
    {
        $user = auth()->user();
        
        // Vérifier que le patient peut soumettre son dossier
        if ($medicalRecord->patient_id !== $user->id) {
            abort(403, 'Accès non autorisé.');
        }

        if (!$medicalRecord->canBeSubmitted()) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Ce dossier ne peut pas être soumis.');
        }

        // Assigner un médecin généraliste au hasard
        $doctors = User::where('role', 'doctor')->where('is_active', true)->get();
        
        if ($doctors->isEmpty()) {
            return redirect()->route('medical-records.index')
                ->with('error', 'Aucun médecin généraliste disponible pour la validation.');
        }

        $assignedDoctor = $doctors->random();

        $medicalRecord->assigned_doctor_id = $assignedDoctor->id;
        $medicalRecord->status = 'submitted';
        $medicalRecord->submitted_at = now();
        $medicalRecord->save();

        return redirect()->route('medical-records.index')
            ->with('success', 'Dossier soumis pour validation. Il sera examiné par Dr. ' . $assignedDoctor->first_name . ' ' . $assignedDoctor->last_name);
    }

    /**
     * Afficher les dossiers assignés au médecin
     */
    public function assignedRecords()
    {
        $user = auth()->user();
        
        if (!in_array($user->role, ['doctor', 'specialist'])) {
            abort(403, 'Accès réservé aux médecins et spécialistes.');
        }

        $medicalRecords = MedicalRecord::where('assigned_doctor_id', $user->id)
            ->with(['patient', 'assignedDoctor'])
            ->latest()
            ->get();

        return view('medical-records.assigned', compact('medicalRecords'));
    }

    /**
     * Afficher un dossier pour validation
     */
    public function review(MedicalRecord $medicalRecord)
    {
        $user = auth()->user();
        
        if (!in_array($user->role, ['doctor', 'specialist'])) {
            abort(403, 'Accès réservé aux médecins et spécialistes.');
        }

        if ($medicalRecord->assigned_doctor_id !== $user->id) {
            abort(403, 'Vous n\'êtes pas autorisé à réviser ce dossier médical.');
        }

        return view('medical-records.review', compact('medicalRecord'));
    }

    /**
     * Approuver un dossier médical
     */
    public function approve(Request $request, MedicalRecord $medicalRecord): RedirectResponse
    {
        $user = auth()->user();
        
        if ($user->role !== 'doctor') {
            abort(403, 'Accès non autorisé.');
        }

        if ($medicalRecord->assigned_doctor_id !== $user->id) {
            abort(403, 'Ce dossier ne vous est pas assigné.');
        }

        $validated = $request->validate([
            'doctor_notes' => 'nullable|string',
        ]);

        $medicalRecord->status = 'approved';
        $medicalRecord->doctor_notes = $validated['doctor_notes'] ?? null;
        $medicalRecord->reviewed_at = now();
        $medicalRecord->save();

        // Créer une notification pour le patient
        \App\Services\NotificationService::createMedicalRecordNotification($medicalRecord, 'approved');

        return redirect()->route('medical-records.assigned')
            ->with('success', 'Dossier médical approuvé avec succès.');
    }

    /**
     * Rejeter un dossier médical
     */
    public function reject(Request $request, MedicalRecord $medicalRecord): RedirectResponse
    {
        $user = auth()->user();
        
        if ($user->role !== 'doctor') {
            abort(403, 'Accès non autorisé.');
        }

        if ($medicalRecord->assigned_doctor_id !== $user->id) {
            abort(403, 'Ce dossier ne vous est pas assigné.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);

        $medicalRecord->status = 'rejected';
        $medicalRecord->rejection_reason = $validated['rejection_reason'];
        $medicalRecord->reviewed_at = now();
        $medicalRecord->save();

        // Créer une notification pour le patient
        \App\Services\NotificationService::createMedicalRecordNotification($medicalRecord, 'rejected');

        return redirect()->route('medical-records.assigned')
            ->with('success', 'Dossier médical rejeté. Le patient pourra le modifier et le resoumettre.');
    }

    /**
     * Afficher le formulaire d'édition pour le médecin ou spécialiste
     */
    public function doctorEdit(MedicalRecord $medicalRecord)
    {
        $user = auth()->user();
        
        if (!in_array($user->role, ['doctor', 'specialist'])) {
            abort(403, 'Accès réservé aux médecins et spécialistes.');
        }

        // Autorisations:
        // - Médecin généraliste: doit être le médecin assigné au dossier
        // - Spécialiste: autorisé s'il a (au moins) une consultation avec ce patient
        $isAssignedDoctor = ($user->role === 'doctor' && $medicalRecord->assigned_doctor_id === $user->id);
        $isSpecialistWithConsultation = ($user->role === 'specialist' && Consultation::where('doctor_id', $user->id)
            ->where('patient_id', $medicalRecord->patient_id)
            ->exists());

        if (!($isAssignedDoctor || $isSpecialistWithConsultation)) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier ce dossier médical.');
        }

        return view('medical-records.doctor-edit', compact('medicalRecord'));
    }

    /**
     * Mettre à jour le dossier médical par le médecin ou spécialiste
     */
    public function doctorUpdate(Request $request, MedicalRecord $medicalRecord): RedirectResponse
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!in_array($user->role, ['doctor', 'specialist'])) {
            return redirect()->back()->with('error', 'Accès réservé aux médecins et spécialistes.');
        }
        
        // Autorisations similaires à doctorEdit
        $isAssignedDoctor = ($user->role === 'doctor' && $medicalRecord->assigned_doctor_id === $user->id);
        $isSpecialistWithConsultation = ($user->role === 'specialist' && Consultation::where('doctor_id', $user->id)
            ->where('patient_id', $medicalRecord->patient_id)
            ->exists());
        if (!($isAssignedDoctor || $isSpecialistWithConsultation)) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à modifier ce dossier médical.');
        }

        $validated = $request->validate([
            'nationality' => 'required|string|max:100',
            'cni_number' => 'nullable|string|max:50',
            'profession' => 'nullable|string|max:100',
            'family_situation' => 'nullable|string|max:100',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_relation' => 'nullable|string|max:50',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'blood_group' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'surgical_history' => 'nullable|string',
            'family_history' => 'nullable|string',
            'height' => 'nullable|numeric|min:50|max:250',
            'weight' => 'nullable|numeric|min:10|max:300',
            'blood_pressure' => 'nullable|string|max:20',
            'heart_rate' => 'nullable|integer|min:40|max:200',
            'languages' => 'nullable|string',
            'religion' => 'nullable|string|max:100',
            'cultural_preferences' => 'nullable|string',
            'economic_situation' => 'nullable|string|max:100',
        ]);

        $medicalRecord->update($validated);
        $medicalRecord->calculateBMI();
        $medicalRecord->save();

        // Rediriger vers la page précédente ou le dashboard
        $redirectUrl = request()->header('referer') ?: route('dashboard');
        return redirect($redirectUrl)
            ->with('success', 'Dossier médical mis à jour avec succès.');
    }

    /**
     * Afficher le dossier médical complet pour le médecin
     */
    public function doctorView(MedicalRecord $medicalRecord)
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur est connecté
        if (!$user) {
            abort(403, 'Vous devez être connecté.');
        }
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!in_array($user->role, ['doctor', 'specialist'])) {
            abort(403, 'Accès réservé aux médecins et spécialistes.');
        }

        // Charger les relations nécessaires
        $medicalRecord->load(['patient', 'assignedDoctor']);

        return view('medical-records.doctor-view', compact('medicalRecord'));
    }

    /**
     * Afficher le formulaire de création de dossier médical pour un patient
     */
    public function createForPatient($patientId)
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé.');
        }

        // Récupérer le patient par son ID
        $patient = User::findOrFail($patientId);

        // Vérifier que le patient n'a pas déjà un dossier médical
        if ($patient->medicalRecord) {
            return redirect()->back()->with('error', 'Ce patient a déjà un dossier médical.');
        }

        return view('medical-records.create-for-patient', compact('patient'));
    }

    /**
     * Enregistrer le nouveau dossier médical pour un patient
     */
    public function storeForPatient(Request $request): RedirectResponse
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé.');
        }

        // Récupérer l'ID du patient depuis la requête
        $patientId = $request->input('patient_id');
        if (!$patientId) {
            abort(400, 'ID du patient manquant.');
        }

        $patient = User::findOrFail($patientId);

        // Vérifier que le patient n'a pas déjà un dossier médical
        if ($patient->medicalRecord) {
            return redirect()->back()->with('error', 'Ce patient a déjà un dossier médical.');
        }

        $validated = $request->validate([
            'nationality' => 'required|string|max:100',
            'national_id' => 'nullable|string|max:50',
            'profession' => 'nullable|string|max:100',
            'marital_status' => 'nullable|string|max:100',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_relation' => 'nullable|string|max:50',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_address' => 'nullable|string',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'surgical_history' => 'nullable|string',
            'family_history' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'vaccinations' => 'nullable|string',
            'lifestyle' => 'nullable|string',
            'height' => 'nullable|numeric|min:50|max:250',
            'weight' => 'nullable|numeric|min:10|max:300',
            'blood_pressure' => 'nullable|string|max:20',
            'heart_rate' => 'nullable|integer|min:40|max:200',
            'temperature' => 'nullable|numeric|min:30|max:45',
            'respiratory_rate' => 'nullable|integer|min:8|max:50',
            'oxygen_saturation' => 'nullable|numeric|min:70|max:100',
            'languages_spoken' => 'nullable|string',
            'religion' => 'nullable|string|max:100',
            'cultural_preferences' => 'nullable|string',
            'economic_status' => 'nullable|string|max:100',
            'social_security_number' => 'nullable|string|max:50',
            'insurance_provider' => 'nullable|string|max:100',
            'insurance_type' => 'nullable|in:CNAM,IPM,mutuelle_privee,sans_couverture,autre',
            'insurance_number' => 'nullable|string|max:100',
            'insurance_expiry_date' => 'nullable|date',
            'reference_health_facility' => 'nullable|string|max:200',
        ]);

        $medicalRecord = new MedicalRecord($validated);
        $medicalRecord->patient_id = $patient->id;
        $medicalRecord->assigned_doctor_id = $user->id;
        $medicalRecord->status = 'approved'; // Directement approuvé car créé par un médecin
        $medicalRecord->reviewed_at = now();
        $medicalRecord->calculateBMI();
        $medicalRecord->save();

        return redirect()->back()->with('success', 'Dossier médical créé avec succès pour ' . $patient->first_name . ' ' . $patient->last_name);
    }
}
