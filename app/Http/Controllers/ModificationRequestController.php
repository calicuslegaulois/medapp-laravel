<?php

namespace App\Http\Controllers;

use App\Models\ModificationRequest;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ModificationRequestController extends Controller
{
    /**
     * Afficher la liste des demandes de modification du patient
     */
    public function patientIndex(): View
    {
        $requests = ModificationRequest::where('patient_id', Auth::id())
            ->with(['medicalRecord', 'assignedDoctor'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('modification-requests.patient-index', compact('requests'));
    }

    /**
     * Afficher le formulaire de création de demande
     */
    public function create(MedicalRecord $medicalRecord): View
    {
        // Vérifier que le patient peut faire une demande pour ce dossier
        if ($medicalRecord->patient_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        if (!$medicalRecord->isApproved()) {
            abort(403, 'Seuls les dossiers approuvés peuvent faire l\'objet d\'une demande de modification.');
        }

        return view('modification-requests.create', compact('medicalRecord'));
    }

    /**
     * Enregistrer une nouvelle demande de modification
     */
    public function store(Request $request, MedicalRecord $medicalRecord): RedirectResponse
    {
        // Vérifier que le patient peut faire une demande pour ce dossier
        if ($medicalRecord->patient_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        if (!$medicalRecord->isApproved()) {
            abort(403, 'Seuls les dossiers approuvés peuvent faire l\'objet d\'une demande de modification.');
        }

        $validated = $request->validate([
            'request_details' => 'required|string|max:1000',
            'requested_changes' => 'required|array',
            'requested_changes.*' => 'required|string|max:500',
        ]);

        // Créer la demande de modification
        $modificationRequest = ModificationRequest::create([
            'medical_record_id' => $medicalRecord->id,
            'patient_id' => Auth::id(),
            'assigned_doctor_id' => $medicalRecord->assigned_doctor_id,
            'status' => 'pending',
            'request_details' => $validated['request_details'],
            'requested_changes' => $validated['requested_changes'],
        ]);

        return redirect()->route('modification-requests.patient-index')
            ->with('success', 'Demande de modification envoyée avec succès. Le médecin sera notifié.');
    }

    /**
     * Afficher une demande de modification (patient)
     */
    public function patientShow(ModificationRequest $modificationRequest): View
    {
        if ($modificationRequest->patient_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $modificationRequest->load(['medicalRecord', 'assignedDoctor']);

        return view('modification-requests.patient-show', compact('modificationRequest'));
    }

    /**
     * Afficher la liste des demandes de modification pour le médecin
     */
    public function doctorIndex(): View
    {
        try {
            // Vérifier que l'utilisateur est connecté
            if (!Auth::check()) {
                abort(401, 'Non connecté');
            }

            // Vérifier que l'utilisateur est un médecin
            if (!Auth::user()->isDoctor()) {
                abort(403, 'Accès réservé aux médecins');
            }

            // Récupérer les demandes de manière sécurisée
            $requests = ModificationRequest::where('assigned_doctor_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get();

            return view('modification-requests.doctor-index', compact('requests'));
        } catch (\Exception $e) {
            // En cas d'erreur, retourner une vue simple
            return view('modification-requests.doctor-index', ['requests' => collect([])]);
        }
    }

    /**
     * Afficher une demande de modification (médecin)
     */
    public function doctorShow(ModificationRequest $modificationRequest): View
    {
        if ($modificationRequest->assigned_doctor_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $modificationRequest->load(['medicalRecord', 'patient']);

        return view('modification-requests.doctor-show', compact('modificationRequest'));
    }

    /**
     * Approuver une demande de modification
     */
    public function approve(Request $request, ModificationRequest $modificationRequest): RedirectResponse
    {
        if ($modificationRequest->assigned_doctor_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        if (!$modificationRequest->isPending()) {
            return redirect()->route('modification-requests.doctor-show', $modificationRequest)
                ->with('error', 'Cette demande ne peut plus être traitée.');
        }

        $validated = $request->validate([
            'doctor_notes' => 'nullable|string|max:1000',
        ]);

        // Mettre à jour la demande
        $modificationRequest->update([
            'status' => 'approved',
            'doctor_notes' => $validated['doctor_notes'],
            'processed_at' => Carbon::now(),
        ]);

        return redirect()->route('modification-requests.doctor-show', $modificationRequest)
            ->with('success', 'Demande approuvée. Vous pouvez maintenant modifier le dossier médical.');
    }

    /**
     * Rejeter une demande de modification
     */
    public function reject(Request $request, ModificationRequest $modificationRequest): RedirectResponse
    {
        if ($modificationRequest->assigned_doctor_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        if (!$modificationRequest->isPending()) {
            return redirect()->route('modification-requests.doctor-show', $modificationRequest)
                ->with('error', 'Cette demande ne peut plus être traitée.');
        }

        $validated = $request->validate([
            'doctor_notes' => 'required|string|max:1000',
        ]);

        // Mettre à jour la demande
        $modificationRequest->update([
            'status' => 'rejected',
            'doctor_notes' => $validated['doctor_notes'],
            'processed_at' => Carbon::now(),
        ]);

        return redirect()->route('modification-requests.doctor-show', $modificationRequest)
            ->with('success', 'Demande rejetée. Le patient sera notifié.');
    }

    /**
     * Afficher le formulaire de modification du dossier après approbation
     */
    public function editMedicalRecord(ModificationRequest $modificationRequest): View
    {
        if ($modificationRequest->assigned_doctor_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        if (!$modificationRequest->isApproved()) {
            abort(403, 'Seules les demandes approuvées permettent la modification du dossier.');
        }

        $medicalRecord = $modificationRequest->medicalRecord;
        $requestedChanges = $modificationRequest->requested_changes;

        return view('modification-requests.edit-medical-record', compact('modificationRequest', 'medicalRecord', 'requestedChanges'));
    }

    /**
     * Mettre à jour le dossier médical après approbation de la demande
     */
    public function updateMedicalRecord(Request $request, ModificationRequest $modificationRequest): RedirectResponse
    {
        if ($modificationRequest->assigned_doctor_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        if (!$modificationRequest->isApproved()) {
            abort(403, 'Seules les demandes approuvées permettent la modification du dossier.');
        }

        $medicalRecord = $modificationRequest->medicalRecord;

        // Validation des champs modifiables
        $validated = $request->validate([
            'nationality' => 'required|string|max:100',
            'national_id' => 'nullable|string|max:50',
            'profession' => 'nullable|string|max:100',
            'marital_status' => 'nullable|in:célibataire,marié,divorcé,veuf',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_relation' => 'nullable|string|max:50',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'allergies' => 'nullable|string',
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
            'reference_health_facility' => 'nullable|string|max:200',
        ]);

        // Mettre à jour le dossier médical
        $medicalRecord->fill($validated);
        $medicalRecord->calculateBMI();
        $medicalRecord->save();

        return redirect()->route('modification-requests.doctor-show', $modificationRequest)
            ->with('success', 'Dossier médical mis à jour avec succès. Le patient sera notifié.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $modificationRequests = ModificationRequest::with(['medicalRecord.patient', 'assignedDoctor'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('modification-requests.index', compact('modificationRequests'));
    }

    /**
     * Display the specified resource.
     */
    public function show(ModificationRequest $modificationRequest): View
    {
        $modificationRequest->load(['medicalRecord.patient', 'assignedDoctor']);
        return view('modification-requests.show', compact('modificationRequest'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ModificationRequest $modificationRequest): View
    {
        return view('modification-requests.edit', compact('modificationRequest'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ModificationRequest $modificationRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'doctor_notes' => 'nullable|string|max:1000',
        ]);

        $modificationRequest->update($validated);

        return redirect()->route('modification-requests.show', $modificationRequest)
            ->with('success', 'Demande de modification mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ModificationRequest $modificationRequest): RedirectResponse
    {
        $modificationRequest->delete();

        return redirect()->route('modification-requests.index')
            ->with('success', 'Demande de modification supprimée avec succès.');
    }
}
