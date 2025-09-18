<?php

namespace App\Http\Controllers;

use App\Models\Hospitalization;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class HospitalizationController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $hospitalizations = Hospitalization::with(['medicalRecord.patient', 'doctor'])
                ->orderBy('admission_date', 'desc')
                ->paginate(20);
        } elseif ($user->isMedicalProfessional()) {
            $hospitalizations = $user->managedHospitalizations()
                ->with(['medicalRecord.patient'])
                ->orderBy('admission_date', 'desc')
                ->paginate(20);
        } else {
            abort(403, 'Accès non autorisé.');
        }

        return view('hospitalizations.index', compact('hospitalizations'));
    }

    public function create(MedicalRecord $medicalRecord): View
    {
        if (!Auth::user()->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé.');
        }

        return view('hospitalizations.create', compact('medicalRecord'));
    }

    public function store(Request $request, MedicalRecord $medicalRecord): RedirectResponse
    {
        if (!Auth::user()->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé.');
        }

        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'admission_date' => 'required|date',
            'discharge_date' => 'nullable|date|after:admission_date',
            'admission_reason' => 'required|string',
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'discharge_summary' => 'nullable|string',
            'status' => 'required|in:admitted,discharged,transferred,deceased',
            'notes' => 'nullable|string',
        ]);

        $validated['medical_record_id'] = $medicalRecord->id;
        $validated['doctor_id'] = Auth::id();

        Hospitalization::create($validated);

        return redirect()->route('medical-records.show', $medicalRecord)
            ->with('success', 'Hospitalisation enregistrée avec succès.');
    }

    public function show(Hospitalization $hospitalization): View
    {
        $user = Auth::user();
        
        if (!$user->isMedicalProfessional() && $user->id !== $hospitalization->medicalRecord->patient_id) {
            abort(403, 'Accès non autorisé.');
        }

        return view('hospitalizations.show', compact('hospitalization'));
    }

    public function edit(Hospitalization $hospitalization): View
    {
        if (!Auth::user()->isMedicalProfessional() || Auth::id() !== $hospitalization->doctor_id) {
            abort(403, 'Accès non autorisé.');
        }

        return view('hospitalizations.edit', compact('hospitalization'));
    }

    public function update(Request $request, Hospitalization $hospitalization): RedirectResponse
    {
        if (!Auth::user()->isMedicalProfessional() || Auth::id() !== $hospitalization->doctor_id) {
            abort(403, 'Accès non autorisé.');
        }

        $validated = $request->validate([
            'service_name' => 'required|string|max:255',
            'admission_date' => 'required|date',
            'discharge_date' => 'nullable|date|after:admission_date',
            'admission_reason' => 'required|string',
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'discharge_summary' => 'nullable|string',
            'status' => 'required|in:admitted,discharged,transferred,deceased',
            'notes' => 'nullable|string',
        ]);

        $hospitalization->update($validated);

        return redirect()->route('hospitalizations.show', $hospitalization)
            ->with('success', 'Hospitalisation mise à jour avec succès.');
    }

    public function destroy(Hospitalization $hospitalization): RedirectResponse
    {
        if (!Auth::user()->isMedicalProfessional() || Auth::id() !== $hospitalization->doctor_id) {
            abort(403, 'Accès non autorisé.');
        }

        $medicalRecord = $hospitalization->medicalRecord;
        $hospitalization->delete();

        return redirect()->route('medical-records.show', $medicalRecord)
            ->with('success', 'Hospitalisation supprimée avec succès.');
    }

    // Méthode pour marquer comme sorti
    public function discharge(Hospitalization $hospitalization): RedirectResponse
    {
        if (!Auth::user()->isMedicalProfessional() || Auth::id() !== $hospitalization->doctor_id) {
            abort(403, 'Accès non autorisé.');
        }

        $hospitalization->update([
            'status' => 'discharged',
            'discharge_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Patient marqué comme sorti.');
    }

    // Méthode pour transférer
    public function transfer(Request $request, Hospitalization $hospitalization): RedirectResponse
    {
        if (!Auth::user()->isMedicalProfessional() || Auth::id() !== $hospitalization->doctor_id) {
            abort(403, 'Accès non autorisé.');
        }

        $validated = $request->validate([
            'new_service' => 'required|string|max:255',
            'transfer_reason' => 'required|string',
        ]);

        $hospitalization->update([
            'status' => 'transferred',
            'discharge_date' => now(),
            'notes' => $hospitalization->notes . "\n\nTransféré vers: " . $validated['new_service'] . "\nRaison: " . $validated['transfer_reason'],
        ]);

        return redirect()->back()->with('success', 'Patient transféré avec succès.');
    }
} 