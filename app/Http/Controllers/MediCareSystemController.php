<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\MedicalRecord;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Barryvdh\DomPDF\Facade\Pdf;

class MediCareSystemController extends Controller
{
    /**
     * Afficher la liste de tous les patients avec dossiers médicaux approuvés
     */
    public function index(): View
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer tous les patients avec dossiers médicaux approuvés
        $patients = User::where('role', 'patient')
            ->whereHas('medicalRecord', function ($query) {
                $query->where('status', 'approved');
            })
            ->with(['medicalRecord' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('medicare-system.index', compact('patients'));
    }

    /**
     * Afficher le dossier médical d'un patient
     */
    public function show($patientId): View
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer le patient avec son dossier médical approuvé
        $patient = User::where('id', $patientId)
            ->where('role', 'patient')
            ->whereHas('medicalRecord', function ($query) {
                $query->where('status', 'approved');
            })
            ->with(['medicalRecord' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->firstOrFail();

        return view('medicare-system.show', compact('patient'));
    }

    /**
     * Afficher le formulaire d'édition du dossier médical
     */
    public function edit($patientId): View
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer le patient avec son dossier médical approuvé
        $patient = User::where('id', $patientId)
            ->where('role', 'patient')
            ->whereHas('medicalRecord', function ($query) {
                $query->where('status', 'approved');
            })
            ->with(['medicalRecord' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->firstOrFail();

        return view('medicare-system.edit', compact('patient'));
    }

    /**
     * Mettre à jour le dossier médical
     */
    public function update(Request $request, $patientId): RedirectResponse
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer le patient avec son dossier médical approuvé
        $patient = User::where('id', $patientId)
            ->where('role', 'patient')
            ->whereHas('medicalRecord', function ($query) {
                $query->where('status', 'approved');
            })
            ->with(['medicalRecord' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->firstOrFail();

        $medicalRecord = $patient->medicalRecord;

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
            'doctor_notes' => 'nullable|string',
        ]);

        // Mettre à jour le dossier médical
        $medicalRecord->update($validated);
        $medicalRecord->calculateBMI();
        $medicalRecord->save();

        return redirect()->route('medicare-system.show', $patient->id)
            ->with('success', '✅ Dossier médical de ' . $patient->first_name . ' ' . $patient->last_name . ' mis à jour avec succès !');
    }

    /**
     * Télécharger le dossier médical en PDF
     */
    public function downloadPdf($patientId)
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer le patient avec son dossier médical approuvé
        $patient = User::where('id', $patientId)
            ->where('role', 'patient')
            ->whereHas('medicalRecord', function ($query) {
                $query->where('status', 'approved');
            })
            ->with(['medicalRecord' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->firstOrFail();

        // Générer le PDF
        $pdf = Pdf::loadView('medicare-system.pdf', compact('patient'));
        
        // Configuration du PDF
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        // Nom du fichier
        $filename = 'Dossier_Medical_' . $patient->last_name . '_' . $patient->first_name . '_' . now()->format('d-m-Y') . '.pdf';

        // Retourner le PDF pour téléchargement
        return $pdf->download($filename);
    }

    /**
     * Imprimer le dossier médical
     */
    public function print($patientId): View
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer le patient avec son dossier médical approuvé
        $patient = User::where('id', $patientId)
            ->where('role', 'patient')
            ->whereHas('medicalRecord', function ($query) {
                $query->where('status', 'approved');
            })
            ->with(['medicalRecord' => function ($query) {
                $query->where('status', 'approved');
            }])
            ->firstOrFail();

        return view('medicare-system.print', compact('patient'));
    }
} 