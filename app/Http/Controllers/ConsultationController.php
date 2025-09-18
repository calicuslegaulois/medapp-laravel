<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consultation;
use App\Models\Examination;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ConsultationController extends Controller
{
    /**
     * Display a listing of consultations for the authenticated doctor.
     */
    public function index()
    {
        $consultations = Consultation::where('doctor_id', Auth::id())
            ->with(['patient', 'appointment', 'examinations'])
            ->orderBy('consultation_date', 'desc')
            ->orderBy('consultation_time', 'desc')
            ->get();

        return view('consultations.index', compact('consultations'));
    }

    /**
     * Show the form for creating a new consultation from an approved appointment.
     */
    public function createFromAppointment(Appointment $appointment)
    {
        // Vérifier que l'utilisateur est le médecin assigné
        if ($appointment->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à créer une consultation pour ce rendez-vous.');
        }

        // Vérifier que le rendez-vous est approuvé
        if (!$appointment->isApproved()) {
            return redirect()->back()->with('error', 'Le rendez-vous doit être approuvé avant de créer une consultation.');
        }

        // Vérifier qu'une consultation n'existe pas déjà
        if ($appointment->consultation) {
            return redirect()->route('consultations.show', $appointment->consultation)
                ->with('info', 'Une consultation existe déjà pour ce rendez-vous.');
        }

        return view('consultations.create', compact('appointment'));
    }

    /**
     * Store a newly created consultation in storage.
     */
    public function store(Request $request, Appointment $appointment)
    {
        // Vérifier que l'utilisateur est le médecin assigné
        if ($appointment->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à créer une consultation pour ce rendez-vous.');
        }

        // Vérifier que le rendez-vous est approuvé
        if (!$appointment->isApproved()) {
            return redirect()->back()->with('error', 'Le rendez-vous doit être approuvé avant de créer une consultation.');
        }

        $request->validate([
            'symptoms' => 'required|string|max:1000',
            'diagnosis' => 'nullable|string|max:1000',
            'treatment_plan' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $consultation = Consultation::create([
            'appointment_id' => $appointment->id,
            'doctor_id' => Auth::id(),
            'patient_id' => $appointment->patient_id,
            'consultation_date' => $appointment->appointment_date,
            'consultation_time' => $appointment->appointment_time,
            'symptoms' => $request->symptoms,
            'diagnosis' => $request->diagnosis,
            'treatment_plan' => $request->treatment_plan,
            'notes' => $request->notes,
            'status' => 'in_progress',
        ]);

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Consultation créée avec succès. Vous pouvez maintenant ajouter des examens.');
    }

    /**
     * Display the specified consultation.
     */
    public function show(Consultation $consultation)
    {
        // Vérifier que l'utilisateur est le médecin de la consultation
        if ($consultation->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à voir cette consultation.');
        }

        $consultation->load(['patient', 'appointment', 'examinations.laborantin']);

        return view('consultations.show', compact('consultation'));
    }

    /**
     * Afficher la liste des consultations pour les spécialistes
     */
    public function specialistIndex()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }
        
        if (!$user->isSpecialist()) {
            abort(403, 'Accès réservé aux spécialistes.');
        }

        // Récupérer les consultations du spécialiste (le médecin assigné est en colonne doctor_id)
        $baseQuery = Consultation::where('doctor_id', $user->id)
            ->with(['patient', 'appointment', 'examinations'])
            ->orderBy('consultation_date', 'desc')
            ->orderBy('consultation_time', 'desc');

        $consultations = $baseQuery->get();

        // Compteurs pour la barre de stats
        $stats = [
            'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'total' => (clone $baseQuery)->count(),
            'this_week' => (clone $baseQuery)->where('created_at', '>=', now()->subDays(7))->count(),
        ];

        return view('consultations.specialist-index', compact('consultations', 'stats'));
    }

    /**
     * Afficher une consultation spécialisée
     */
    public function specialistShow(Consultation $consultation)
    {
        $user = Auth::user();
        
        if (!$user->isSpecialist()) {
            abort(403, 'Accès réservé aux spécialistes.');
        }

        // Vérifier que le spécialiste est bien le médecin de la consultation
        if ($consultation->doctor_id !== $user->id) {
            abort(403, 'Vous n\'êtes pas autorisé à voir cette consultation.');
        }

        $consultation->load(['patient.medicalRecord', 'appointment', 'examinations']);

        return view('consultations.specialist-show', compact('consultation'));
    }

    /**
     * Mettre à jour une consultation spécialisée
     */
    public function specialistUpdate(Request $request, Consultation $consultation)
    {
        $user = Auth::user();
        
        if (!$user->isSpecialist()) {
            abort(403, 'Accès réservé aux spécialistes.');
        }

        if ($consultation->doctor_id !== $user->id) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cette consultation.');
        }

        $request->validate([
            'symptoms' => 'required|string|max:1000',
            'diagnosis' => 'nullable|string|max:1000',
            'treatment_plan' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'examinations' => 'nullable|array',
            'examinations.*.type' => 'required_with:examinations|string|max:255',
            'examinations.*.results' => 'required_with:examinations|string|max:1000',
            'examinations.*.interpretation' => 'required_with:examinations|string|max:1000',
        ]);

        // Mettre à jour la consultation
        $consultation->update([
            'symptoms' => $request->symptoms,
            'diagnosis' => $request->diagnosis,
            'treatment_plan' => $request->treatment_plan,
            'notes' => $request->notes,
            'status' => 'completed',
        ]);

        // Gérer les examens
        if ($request->has('examinations')) {
            // Supprimer les anciens examens
            $consultation->examinations()->delete();
            
            // Créer les nouveaux examens
            foreach ($request->examinations as $examData) {
                if (!empty($examData['type']) && !empty($examData['results'])) {
                    // Mapper les types d'examens vers les valeurs autorisées
                    $examinationType = match($examData['type']) {
                        'electro-cardiogramme' => 'cardiology',
                        'electrocardiogramme' => 'cardiology',
                        'ecg' => 'cardiology',
                        'analyse sanguine' => 'blood',
                        'sang' => 'blood',
                        'urine' => 'urine',
                        'imagerie' => 'imaging',
                        'radiographie' => 'imaging',
                        'scanner' => 'imaging',
                        'irm' => 'imaging',
                        'neurologie' => 'neurology',
                        default => 'other'
                    };
                    
                    // Mapper les résultats vers les valeurs autorisées
                    $result = match(strtolower($examData['results'])) {
                        'positif', 'positive' => 'positive',
                        'négatif', 'negative' => 'negative',
                        'normal' => 'normal',
                        'anormal', 'abnormal' => 'abnormal',
                        default => 'normal'
                    };
                    
                    Examination::create([
                        'consultation_id' => $consultation->id,
                        'doctor_id' => $user->id,
                        'laborantin_id' => $user->id,
                        'examination_type' => $examinationType,
                        'examination_name' => $examData['type'],
                        'description' => $examData['interpretation'] ?? null,
                        'result' => $result,
                        'result_notes' => $examData['interpretation'] ?? null,
                        'status' => 'completed',
                        'completed_at' => now(),
                        'requested_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->route('consultations.specialist-show', $consultation)
            ->with('success', 'Consultation mise à jour avec succès. Vous pouvez maintenant créer une prescription.');
    }

    /**
     * Auto-sauvegarde pour les consultations spécialisées
     */
    public function specialistAutoSave(Request $request, Consultation $consultation)
    {
        $user = Auth::user();
        
        if (!$user->isSpecialist() || $consultation->doctor_id !== $user->id) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $consultation->update([
            'symptoms' => $request->symptoms ?? $consultation->symptoms,
            'diagnosis' => $request->diagnosis ?? $consultation->diagnosis,
            'treatment_plan' => $request->treatment_plan ?? $consultation->treatment_plan,
            'notes' => $request->notes ?? $consultation->notes,
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Show the form for editing the specified consultation.
     */
    public function edit(Consultation $consultation)
    {
        // Vérifier que l'utilisateur est le médecin de la consultation
        if ($consultation->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à modifier cette consultation.');
        }

        return view('consultations.edit', compact('consultation'));
    }

    /**
     * Update the specified consultation in storage.
     */
    public function update(Request $request, Consultation $consultation)
    {
        // Vérifier que l'utilisateur est le médecin de la consultation
        if ($consultation->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à modifier cette consultation.');
        }

        $request->validate([
            'symptoms' => 'required|string|max:1000',
            'diagnosis' => 'nullable|string|max:1000',
            'treatment_plan' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $consultation->update($request->only(['symptoms', 'diagnosis', 'treatment_plan', 'notes']));

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Consultation mise à jour avec succès.');
    }

    /**
     * Complete the consultation.
     */
    public function complete(Consultation $consultation)
    {
        // Vérifier que l'utilisateur est le médecin de la consultation
        if ($consultation->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à terminer cette consultation.');
        }

        // Mettre à jour le statut de la consultation
        $consultation->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Consultation terminée avec succès.');
    }

    /**
     * Show the form for adding examinations to the consultation.
     */
    public function addExaminations(Consultation $consultation)
    {
        // Vérifier que l'utilisateur est le médecin de la consultation
        if ($consultation->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à ajouter des examens à cette consultation.');
        }

        return view('consultations.add-examinations', compact('consultation'));
    }

    /**
     * Store examinations for the consultation.
     */
    public function storeExaminations(Request $request, Consultation $consultation)
    {
        // Vérifier que l'utilisateur est le médecin de la consultation
        if ($consultation->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à ajouter des examens à cette consultation.');
        }

        $request->validate([
            'examinations' => 'required|array|min:1',
            'examinations.*.examination_type' => 'required|in:blood,urine,imaging,cardiology,neurology,other',
            'examinations.*.examination_name' => 'required|string|max:255',
            'examinations.*.description' => 'nullable|string|max:500',
        ]);

        foreach ($request->examinations as $examData) {
            Examination::create([
                'consultation_id' => $consultation->id,
                'doctor_id' => Auth::id(),
                'examination_type' => $examData['examination_type'],
                'examination_name' => $examData['examination_name'],
                'description' => $examData['description'] ?? null,
                'status' => 'pending',
                'requested_at' => now(),
            ]);
        }

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Examens ajoutés avec succès et envoyés au laboratoire.');
    }

    /**
     * Display consultations for patients.
     */
    public function patientConsultations()
    {
        $consultations = Consultation::where('patient_id', Auth::id())
            ->with(['doctor', 'appointment', 'examinations'])
            ->orderBy('consultation_date', 'desc')
            ->orderBy('consultation_time', 'desc')
            ->get();

        return view('consultations.patient-index', compact('consultations'));
    }

    /**
     * Display completed consultations for doctors and specialists.
     */
    public function completedConsultations()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        // Pour les spécialistes, filtrer directement sur doctor_id
        if ($user->isSpecialist()) {
            $consultations = Consultation::where('doctor_id', $user->id)
                ->where('status', 'completed')
                ->with(['patient', 'appointment', 'examinations'])
                ->orderBy('consultation_date', 'desc')
                ->orderBy('consultation_time', 'desc')
                ->get();
        } else {
            // Pour les médecins généralistes
            $consultations = Consultation::where('doctor_id', $user->id)
                ->where('status', 'completed')
                ->with(['patient', 'appointment', 'examinations'])
                ->orderBy('consultation_date', 'desc')
                ->orderBy('consultation_time', 'desc')
                ->get();
        }

        return view('consultations.completed', compact('consultations'));
    }

    /**
     * Display in-progress consultations for doctors.
     */
    public function inProgressConsultations()
    {
        $consultations = Consultation::where('doctor_id', Auth::id())
            ->where('status', 'in_progress')
            ->with(['patient', 'appointment', 'examinations'])
            ->orderBy('consultation_date', 'desc')
            ->orderBy('consultation_time', 'desc')
            ->get();

        return view('consultations.in-progress', compact('consultations'));
    }

    /**
     * Display a consultation for a patient.
     */
    public function patientShow(Consultation $consultation)
    {
        // Vérifier que l'utilisateur est le patient de la consultation
        if ($consultation->patient_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à voir cette consultation.');
        }

        $consultation->load(['doctor', 'appointment', 'examinations.laborantin']);

        return view('consultations.patient-show', compact('consultation'));
    }
}
