<?php

namespace App\Http\Controllers;

use App\Models\Hospitalization;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminHospitalizationController extends Controller
{
    public function index(): View
    {
        $hospitalizations = Hospitalization::with(['medicalRecord.patient', 'doctor'])
            ->orderBy('admission_date', 'desc')
            ->paginate(20);

        $stats = [
            'total' => Hospitalization::count(),
            'admitted' => Hospitalization::where('status', 'admitted')->count(),
            'discharged' => Hospitalization::where('status', 'discharged')->count(),
            'transferred' => Hospitalization::where('status', 'transferred')->count(),
            'deceased' => Hospitalization::where('status', 'deceased')->count(),
        ];

        return view('admin.hospitalizations.index', compact('hospitalizations', 'stats'));
    }

    public function create(): View
    {
        $patients = User::where('role', 'patient')
            ->whereHas('medicalRecord')
            ->with('medicalRecord')
            ->get();

        $doctors = User::whereIn('role', ['doctor', 'specialist'])
            ->where('is_active', true)
            ->get();

        return view('admin.hospitalizations.create', compact('patients', 'doctors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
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

        // Récupérer le dossier médical du patient
        $medicalRecord = MedicalRecord::where('patient_id', $validated['patient_id'])->first();
        
        if (!$medicalRecord) {
            return back()->with('error', 'Le patient sélectionné n\'a pas de dossier médical.');
        }

        $validated['medical_record_id'] = $medicalRecord->id;

        Hospitalization::create($validated);

        return redirect()->route('admin.hospitalizations.index')
            ->with('success', 'Hospitalisation créée avec succès.');
    }

    public function show(Hospitalization $hospitalization): View
    {
        return view('admin.hospitalizations.show', compact('hospitalization'));
    }

    public function edit(Hospitalization $hospitalization): View
    {
        $patients = User::where('role', 'patient')
            ->whereHas('medicalRecord')
            ->with('medicalRecord')
            ->get();

        $doctors = User::whereIn('role', ['doctor', 'specialist'])
            ->where('is_active', true)
            ->get();

        return view('admin.hospitalizations.edit', compact('hospitalization', 'patients', 'doctors'));
    }

    public function update(Request $request, Hospitalization $hospitalization): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:users,id',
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

        // Récupérer le nouveau dossier médical du patient
        $medicalRecord = MedicalRecord::where('patient_id', $validated['patient_id'])->first();
        
        if (!$medicalRecord) {
            return back()->with('error', 'Le patient sélectionné n\'a pas de dossier médical.');
        }

        $validated['medical_record_id'] = $medicalRecord->id;

        $hospitalization->update($validated);

        return redirect()->route('admin.hospitalizations.index')
            ->with('success', 'Hospitalisation mise à jour avec succès.');
    }

    public function destroy(Hospitalization $hospitalization): RedirectResponse
    {
        $hospitalization->delete();

        return redirect()->route('admin.hospitalizations.index')
            ->with('success', 'Hospitalisation supprimée avec succès.');
    }

    // Méthode pour marquer comme sorti
    public function discharge(Hospitalization $hospitalization): RedirectResponse
    {
        $hospitalization->update([
            'status' => 'discharged',
            'discharge_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Patient marqué comme sorti.');
    }

    // Méthode pour transférer
    public function transfer(Request $request, Hospitalization $hospitalization): RedirectResponse
    {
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

    // Statistiques des hospitalisations
    public function statistics(): View
    {
        $monthlyStats = Hospitalization::selectRaw('
                MONTH(admission_date) as month,
                YEAR(admission_date) as year,
                COUNT(*) as total,
                SUM(CASE WHEN status = "admitted" THEN 1 ELSE 0 END) as admitted,
                SUM(CASE WHEN status = "discharged" THEN 1 ELSE 0 END) as discharged,
                SUM(CASE WHEN status = "transferred" THEN 1 ELSE 0 END) as transferred,
                SUM(CASE WHEN status = "deceased" THEN 1 ELSE 0 END) as deceased
            ')
            ->whereYear('admission_date', now()->year)
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        $serviceStats = Hospitalization::selectRaw('
                service_name,
                COUNT(*) as total,
                AVG(CASE WHEN discharge_date IS NOT NULL THEN DATEDIFF(discharge_date, admission_date) END) as avg_duration
            ')
            ->groupBy('service_name')
            ->orderBy('total', 'desc')
            ->get();

        $doctorStats = Hospitalization::selectRaw('
                users.first_name,
                users.last_name,
                COUNT(hospitalizations.id) as total_hospitalizations,
                AVG(CASE WHEN hospitalizations.discharge_date IS NOT NULL THEN DATEDIFF(hospitalizations.discharge_date, hospitalizations.admission_date) END) as avg_duration
            ')
            ->join('users', 'hospitalizations.doctor_id', '=', 'users.id')
            ->groupBy('users.id', 'users.first_name', 'users.last_name')
            ->orderBy('total_hospitalizations', 'desc')
            ->get();

        return view('admin.hospitalizations.statistics', compact('monthlyStats', 'serviceStats', 'doctorStats'));
    }
} 