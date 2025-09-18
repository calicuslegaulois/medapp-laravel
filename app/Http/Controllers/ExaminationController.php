<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Examination;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExaminationController extends Controller
{
    /**
     * Display a listing of examinations for the authenticated patient.
     */
    public function patientIndex()
    {
        $examinations = Examination::whereHas('consultation', function($query) {
            $query->where('patient_id', Auth::id());
        })
        ->with(['consultation.patient', 'consultation.doctor'])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('examinations.patient-index', compact('examinations'));
    }

    /**
     * Display a listing of examinations for the authenticated laborantin.
     */
    public function laborantinIndex()
    {
        $examinations = Examination::where('laborantin_id', Auth::id())
            ->with(['consultation.patient', 'consultation.doctor'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('examinations.laborantin-index', compact('examinations'));
    }

    /**
     * Display a listing of pending examinations for laborantins.
     */
    public function pendingExaminations()
    {
        $examinations = Examination::where('status', 'pending')
            ->with(['consultation.patient', 'consultation.doctor'])
            ->orderBy('requested_at', 'asc')
            ->get();

        return view('examinations.pending', compact('examinations'));
    }

    /**
     * Show the form for taking an examination.
     */
    public function takeExamination(Examination $examination)
    {
        // Vérifier que l'examen est assigné au laborantin connecté et en cours
        if ($examination->laborantin_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Cet examen ne vous est pas assigné.');
        }

        if (!$examination->isInProgress()) {
            return redirect()->back()->with('error', 'Cet examen ne peut pas être traité.');
        }

        $examination->load(['consultation.patient', 'consultation.doctor']);

        return view('examinations.take', compact('examination'));
    }

    /**
     * Assign an examination to the authenticated laborantin.
     */
    public function assignToMe(Examination $examination)
    {
        // Vérifier que l'examen est en attente
        if (!$examination->isPending()) {
            return redirect()->back()->with('error', 'Cet examen n\'est plus disponible.');
        }

        // Vérifier que l'utilisateur est un laborantin
        if (!Auth::user()->isLabTechnician()) {
            return redirect()->back()->with('error', 'Seuls les laborantins peuvent prendre des examens.');
        }

        $examination->update([
            'laborantin_id' => Auth::id(),
            'status' => 'in_progress'
        ]);

        return redirect()->route('examinations.take', $examination)
            ->with('success', 'Examen assigné avec succès. Vous pouvez maintenant le traiter.');
    }

    /**
     * Complete an examination with results.
     */
    public function complete(Request $request, Examination $examination)
    {
        // Vérifier que l'utilisateur est le laborantin assigné
        if ($examination->laborantin_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à compléter cet examen.');
        }

        // Vérifier que l'examen est en cours
        if (!$examination->isInProgress()) {
            return redirect()->back()->with('error', 'Cet examen ne peut pas être complété.');
        }

        $request->validate([
            'result' => 'required|in:positive,negative,normal,abnormal',
            'result_notes' => 'nullable|string|max:1000',
        ]);

        $examination->complete($request->result, $request->result_notes);

        return redirect()->route('examinations.laborantin-index')
            ->with('success', 'Examen complété avec succès. Les résultats ont été envoyés au médecin.');
    }

    /**
     * Display a listing of completed examinations for the authenticated laborantin.
     */
    public function laborantinCompletedExaminations()
    {
        $examinations = Examination::where('laborantin_id', Auth::id())
            ->where('status', 'completed')
            ->with(['consultation.patient', 'consultation.doctor'])
            ->orderBy('completed_at', 'desc')
            ->get();

        return view('examinations.laborantin-completed', compact('examinations'));
    }

    /**
     * Display a listing of examinations for the authenticated doctor.
     */
    public function doctorIndex()
    {
        $examinations = Examination::where('doctor_id', Auth::id())
            ->with(['consultation.patient', 'laborantin'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('examinations.doctor-index', compact('examinations'));
    }

    /**
     * Display a listing of completed examinations for the authenticated doctor.
     */
    public function completedExaminations()
    {
        $examinations = Examination::where('doctor_id', Auth::id())
            ->where('status', 'completed')
            ->with(['consultation.patient', 'laborantin'])
            ->orderBy('completed_at', 'desc')
            ->get();

        return view('examinations.completed', compact('examinations'));
    }

    /**
     * Display the specified examination for a doctor.
     */
    public function doctorShow(Examination $examination)
    {
        // Vérifier que l'utilisateur est le médecin qui a demandé l'examen
        if ($examination->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à voir cet examen.');
        }

        $examination->load(['consultation.patient', 'laborantin']);

        return view('examinations.doctor-show', compact('examination'));
    }

    /**
     * Display the specified examination for a laborantin.
     */
    public function laborantinShow(Examination $examination)
    {
        // Vérifier que l'utilisateur est le laborantin assigné
        if ($examination->laborantin_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à voir cet examen.');
        }

        $examination->load(['consultation.patient', 'consultation.doctor']);

        return view('examinations.laborantin-show', compact('examination'));
    }

    /**
     * Display a listing of examinations for a specific consultation.
     */
    public function consultationExaminations(Consultation $consultation)
    {
        // Vérifier que l'utilisateur est le médecin de la consultation
        if ($consultation->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à voir les examens de cette consultation.');
        }

        $examinations = $consultation->examinations()
            ->with(['laborantin'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('examinations.consultation-examinations', compact('consultation', 'examinations'));
    }

    /**
     * Cancel an examination.
     */
    public function cancel(Examination $examination)
    {
        // Vérifier que l'utilisateur est le médecin qui a demandé l'examen
        if ($examination->doctor_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à annuler cet examen.');
        }

        // Vérifier que l'examen n'est pas déjà complété
        if ($examination->isCompleted()) {
            return redirect()->back()->with('error', 'Impossible d\'annuler un examen déjà complété.');
        }

        $examination->cancel();

        return redirect()->back()->with('success', 'Examen annulé avec succès.');
    }

    /**
     * Display a listing of examinations for a patient.
     */
    public function patientExaminations()
    {
        $examinations = Examination::whereHas('consultation', function ($query) {
            $query->where('patient_id', Auth::id());
        })
        ->with(['consultation.doctor', 'laborantin'])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('examinations.patient-index', compact('examinations'));
    }

    /**
     * Display the specified examination for a patient.
     */
    public function patientShow(Examination $examination)
    {
        // Vérifier que l'utilisateur est le patient de la consultation
        if ($examination->consultation->patient_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à voir cet examen.');
        }

        $examination->load(['consultation.doctor', 'laborantin']);

        return view('examinations.patient-show', compact('examination'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $examinations = Examination::with(['consultation.patient', 'consultation.doctor', 'laborantin'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('examinations.index', compact('examinations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('examinations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        $examination = Examination::create($validated);

        return redirect()->route('examinations.show', $examination)->with('success', 'Examen créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Examination $examination)
    {
        $examination->load(['consultation.patient', 'consultation.doctor', 'laborantin']);
        return view('examinations.show', compact('examination'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Examination $examination)
    {
        return view('examinations.edit', compact('examination'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Examination $examination)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $examination->update($validated);

        return redirect()->route('examinations.show', $examination)->with('success', 'Examen mis à jour avec succès.');
    }
}
