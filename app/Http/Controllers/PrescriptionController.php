<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\PrescriptionMedication;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\PatientNotificationService;
use App\Services\SpecialistNotificationService;

class PrescriptionController extends Controller
{
    /**
     * Afficher la liste des prescriptions du patient
     */
    public function patientIndex(): View
    {
        $prescriptions = Prescription::where('patient_id', Auth::id())
            ->with(['doctor', 'consultation', 'medications'])
            ->orderBy('prescription_date', 'desc')
            ->get();

        return view('prescriptions.patient-index', compact('prescriptions'));
    }

    /**
     * Afficher la liste des prescriptions du médecin
     */
    public function index(): View
    {
        $prescriptions = Prescription::where('doctor_id', Auth::id())
            ->with(['patient', 'consultation', 'medications'])
            ->orderBy('prescription_date', 'desc')
            ->get();

        return view('prescriptions.index', compact('prescriptions'));
    }

    /**
     * Afficher le formulaire de création de prescription
     */
    public function create(Request $request): View
    {
        $consultationId = $request->query('consultation_id');
        $consultation = null;
        
        if ($consultationId) {
            $consultation = Consultation::where('id', $consultationId)
                ->where('doctor_id', Auth::id())
                ->with(['patient', 'examinations'])
                ->firstOrFail();
        }

        // Si c'est un spécialiste, utiliser la vue spécialisée
        if (Auth::user()->isSpecialist()) {
            return view('prescriptions.specialist-create', compact('consultation'));
        }

        return view('prescriptions.create', compact('consultation'));
    }

    /**
     * Enregistrer une nouvelle prescription
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'diagnosis' => 'required|string|max:1000',
            'treatment_plan' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'medications' => 'required|array|min:1',
            'medications.*.medication_name' => 'required|string|max:255',
            'medications.*.dosage' => 'required|string|max:100',
            'medications.*.frequency' => 'required|string|max:100',
            'medications.*.duration' => 'required|string|max:100',
            'medications.*.instructions' => 'nullable|string|max:500',
            'medications.*.quantity' => 'required|integer|min:1',
            'medications.*.unit' => 'required|string|max:50',
        ]);

        // Vérifier que la consultation appartient au médecin
        $consultation = Consultation::where('id', $request->consultation_id)
            ->where('doctor_id', Auth::id())
            ->firstOrFail();

        // Créer la prescription
        $prescription = Prescription::create([
            'consultation_id' => $consultation->id,
            'patient_id' => $consultation->patient_id,
            'doctor_id' => Auth::id(),
            'prescription_date' => now(),
            'status' => 'active',
            'diagnosis' => $request->diagnosis,
            'treatment_plan' => $request->treatment_plan,
            'notes' => $request->notes,
        ]);

        // Créer les médicaments
        foreach ($request->medications as $medicationData) {
            PrescriptionMedication::create([
                'prescription_id' => $prescription->id,
                'medication_name' => $medicationData['medication_name'],
                'dosage' => $medicationData['dosage'],
                'frequency' => $medicationData['frequency'],
                'duration' => $medicationData['duration'],
                'instructions' => $medicationData['instructions'] ?? null,
                'quantity' => $medicationData['quantity'],
                'unit' => $medicationData['unit'],
            ]);
        }

        // Envoyer la prescription au patient
        $this->sendPrescriptionToPatient($prescription);

        // Créer une notification pour le patient
        \App\Services\NotificationService::createPrescriptionNotification($prescription);

        // Notifier le patient de la nouvelle prescription
        PatientNotificationService::notifyNewPrescription($prescription);

        // Notifier le spécialiste de la création de la prescription
        if (Auth::user()->role === 'specialist') {
            SpecialistNotificationService::notifyNewPrescription($prescription);
        }

        return redirect()->route('prescriptions.index')
            ->with('success', 'Prescription créée avec succès !');
    }

    /**
     * Afficher une prescription
     */
    public function show(Prescription $prescription): View
    {
        // Vérifier que l'utilisateur a accès à cette prescription
        if ($prescription->doctor_id !== Auth::id() && $prescription->patient_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $prescription->load(['patient', 'doctor', 'consultation', 'medications']);

        return view('prescriptions.show', compact('prescription'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Prescription $prescription): View
    {
        if ($prescription->doctor_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $prescription->load(['patient', 'consultation', 'medications']);

        return view('prescriptions.edit', compact('prescription'));
    }

    /**
     * Mettre à jour une prescription
     */
    public function update(Request $request, Prescription $prescription): RedirectResponse
    {
        if ($prescription->doctor_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'diagnosis' => 'required|string|max:1000',
            'treatment_plan' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'medications' => 'required|array|min:1',
            'medications.*.medication_name' => 'required|string|max:255',
            'medications.*.dosage' => 'required|string|max:100',
            'medications.*.frequency' => 'required|string|max:100',
            'medications.*.duration' => 'required|string|max:100',
            'medications.*.instructions' => 'nullable|string|max:500',
            'medications.*.quantity' => 'required|integer|min:1',
            'medications.*.unit' => 'required|string|max:50',
        ]);

        // Mettre à jour la prescription
        $prescription->update([
            'diagnosis' => $request->diagnosis,
            'treatment_plan' => $request->treatment_plan,
            'notes' => $request->notes,
        ]);

        // Supprimer les anciens médicaments
        $prescription->medications()->delete();

        // Créer les nouveaux médicaments
        foreach ($request->medications as $medicationData) {
            PrescriptionMedication::create([
                'prescription_id' => $prescription->id,
                'medication_name' => $medicationData['medication_name'],
                'dosage' => $medicationData['dosage'],
                'frequency' => $medicationData['frequency'],
                'duration' => $medicationData['duration'],
                'instructions' => $medicationData['instructions'] ?? null,
                'quantity' => $medicationData['quantity'],
                'unit' => $medicationData['unit'],
            ]);
        }

        return redirect()->route('prescriptions.show', $prescription)
            ->with('success', 'Prescription mise à jour avec succès.');
    }

    /**
     * Annuler une prescription
     */
    public function cancel(Prescription $prescription): RedirectResponse
    {
        if ($prescription->doctor_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $prescription->update(['status' => 'cancelled']);

        return redirect()->route('prescriptions.index')
            ->with('success', 'Prescription annulée avec succès.');
    }

    /**
     * Afficher les prescriptions d'un patient
     */
    public function patientPrescriptions(): View
    {
        $prescriptions = Prescription::where('patient_id', Auth::id())
            ->with(['doctor', 'consultation', 'medications'])
            ->orderBy('prescription_date', 'desc')
            ->get();

        return view('prescriptions.patient-index', compact('prescriptions'));
    }

    /**
     * Afficher une prescription pour un patient
     */
    public function patientShow(Prescription $prescription): View
    {
        if ($prescription->patient_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $prescription->load(['patient', 'doctor', 'consultation', 'medications']);

        return view('prescriptions.patient-show', compact('prescription'));
    }

    /**
     * Envoyer une prescription au patient
     */
    public function sendToPatient(Prescription $prescription): RedirectResponse
    {
        if ($prescription->doctor_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $this->sendPrescriptionToPatient($prescription);

        return redirect()->route('prescriptions.show', $prescription)
            ->with('success', '✅ Ordonnance renvoyée avec succès au patient ' . $prescription->patient->first_name . ' ' . $prescription->patient->last_name . ' !');
    }

    /**
     * Méthode privée pour envoyer la prescription au patient
     */
    private function sendPrescriptionToPatient(Prescription $prescription): void
    {
        // Marquer la prescription comme envoyée
        $prescription->update(['status' => 'active']);

        // Ici, vous pourriez ajouter :
        // - Envoi d'email au patient
        // - Notification push
        // - SMS
        // - etc.
        
        // Pour l'instant, on utilise les sessions flash pour simuler l'envoi
        session()->flash('prescription_sent', [
            'patient_name' => $prescription->patient->full_name,
            'patient_email' => $prescription->patient->email,
            'prescription_date' => $prescription->prescription_date->format('d/m/Y'),
            'medications_count' => $prescription->medications->count()
        ]);
    }

    /**
     * Télécharger la prescription en PDF
     */
    public function downloadPdf(Prescription $prescription)
    {
        // Vérifier que l'utilisateur a accès à cette prescription
        if ($prescription->doctor_id !== Auth::id() && $prescription->patient_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $prescription->load(['patient', 'doctor', 'consultation', 'medications']);

        // Générer le PDF
        $pdf = Pdf::loadView('prescriptions.pdf', compact('prescription'));
        
        // Configuration du PDF
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        // Nom du fichier
        $filename = 'Prescription_' . $prescription->patient->last_name . '_' . $prescription->prescription_date->format('d-m-Y') . '.pdf';

        // Retourner le PDF pour téléchargement
        return $pdf->download($filename);
    }
}
