<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Examination;
use App\Models\Prescription;

class MyPatientsController extends Controller
{
    /**
     * Afficher la liste des patients du médecin/spécialiste
     */
    public function index()
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer tous les patients qui ont eu des rendez-vous avec ce médecin
        $patients = User::where('role', 'patient')
            ->whereHas('patientAppointments', function ($query) use ($user) {
                $query->where('doctor_id', $user->id);
            })
            ->withCount(['patientAppointments' => function ($query) use ($user) {
                $query->where('doctor_id', $user->id);
            }])
            ->withCount(['patientConsultations' => function ($query) use ($user) {
                $query->where('doctor_id', $user->id);
            }])
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('my-patients.index', compact('patients'));
    }

    /**
     * Afficher les détails complets d'un patient
     */
    public function show($patientId)
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer le patient avec toutes ses informations
        $patient = User::where('id', $patientId)
            ->where('role', 'patient')
            ->whereHas('patientAppointments', function ($query) use ($user) {
                $query->where('doctor_id', $user->id);
            })
            ->firstOrFail();

        // Récupérer tous les rendez-vous du patient avec ce médecin
        $appointments = Appointment::where('patient_id', $patientId)
            ->where('doctor_id', $user->id)
            ->with(['consultation.examinations', 'consultation.prescriptions'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->get();

        // Statistiques du patient
        $stats = [
            'total_appointments' => $appointments->count(),
            'completed_appointments' => $appointments->where('status', 'completed')->count(),
            'total_consultations' => $appointments->whereNotNull('consultation')->count(),
            'total_examinations' => $appointments->sum(function ($appointment) {
                return $appointment->consultation ? $appointment->consultation->examinations->count() : 0;
            }),
            'total_prescriptions' => $appointments->sum(function ($appointment) {
                return $appointment->consultation ? $appointment->consultation->prescriptions->count() : 0;
            }),
            'first_appointment' => $appointments->min('appointment_date'),
            'last_appointment' => $appointments->max('appointment_date'),
        ];

        return view('my-patients.show', compact('patient', 'appointments', 'stats'));
    }

    /**
     * Afficher les détails d'un rendez-vous spécifique
     */
    public function appointmentDetails($patientId, $appointmentId)
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est un médecin ou spécialiste
        if (!$user->isMedicalProfessional()) {
            abort(403, 'Accès non autorisé');
        }

        // Récupérer le rendez-vous avec toutes ses relations
        $appointment = Appointment::where('id', $appointmentId)
            ->where('patient_id', $patientId)
            ->where('doctor_id', $user->id)
            ->with([
                'patient',
                'consultation.examinations',
                'consultation.prescriptions.medications'
            ])
            ->firstOrFail();

        return view('my-patients.appointment-details', compact('appointment'));
    }
}
