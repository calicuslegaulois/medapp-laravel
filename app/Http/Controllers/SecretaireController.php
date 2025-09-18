<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SecretaireController extends Controller
{
    /**
     * Afficher les rendez-vous d'aujourd'hui
     */
    public function todayAppointments(): View
    {
        // Récupérer les rendez-vous d'aujourd'hui (exclure ceux avec consultations terminées)
        $appointments = Appointment::whereDate('appointment_date', today())
            ->whereDoesntHave('consultation', function ($query) {
                $query->where('status', 'completed');
            })
            ->with(['patient', 'doctor'])
            ->orderBy('appointment_time')
            ->get();

        $stats = [
            'total' => $appointments->count(),
            'pending' => $appointments->where('status', 'pending')->count(),
            'approved' => $appointments->where('status', 'approved')->count(),
            'rejected' => $appointments->where('status', 'rejected')->count(),
        ];

        return view('secretaire.today-appointments.index', compact('appointments', 'stats'));
    }

    /**
     * Afficher la liste de tous les rendez-vous
     */
    public function appointments(): View
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(20);

        $stats = [
            'total' => Appointment::count(),
            'pending' => Appointment::where('status', 'pending')->count(),
            'approved' => Appointment::where('status', 'approved')->count(),
            'rejected' => Appointment::where('status', 'rejected')->count(),
            'today' => Appointment::whereDate('appointment_date', today())->count(),
        ];

        return view('secretaire.appointments.index', compact('appointments', 'stats'));
    }

    /**
     * Afficher les détails d'un rendez-vous
     */
    public function showAppointment($id): View
    {
        $appointment = Appointment::with(['patient', 'doctor'])
            ->findOrFail($id);

        return view('secretaire.appointments.show', compact('appointment'));
    }

    /**
     * Approuver un rendez-vous
     */
    public function approveAppointment($id): RedirectResponse
    {
        $appointment = Appointment::findOrFail($id);
        
        if ($appointment->status === 'pending') {
            $appointment->update(['status' => 'approved']);
            
            return redirect()->back()
                ->with('success', '✅ Rendez-vous approuvé avec succès pour ' . $appointment->patient->first_name . ' ' . $appointment->patient->last_name . ' !');
        }
        
        return redirect()->back()
            ->with('error', '❌ Ce rendez-vous ne peut pas être approuvé.');
    }

    /**
     * Rejeter un rendez-vous
     */
    public function rejectAppointment($id): RedirectResponse
    {
        $appointment = Appointment::findOrFail($id);
        
        if ($appointment->status === 'pending') {
            $appointment->update(['status' => 'rejected']);
            
            return redirect()->back()
                ->with('success', '❌ Rendez-vous rejeté pour ' . $appointment->patient->first_name . ' ' . $appointment->patient->last_name . ' !');
        }
        
        return redirect()->back()
            ->with('error', '❌ Ce rendez-vous ne peut pas être rejeté.');
    }

    /**
     * Afficher la liste des patients
     */
    public function patients(Request $request): View
    {
        $query = User::where('role', 'patient')->with('medicalRecord');

        // Filtre de recherche
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        }

        $patients = $query->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => User::where('role', 'patient')->count(),
            'with_records' => User::where('role', 'patient')
                ->whereHas('medicalRecord')
                ->count(),
            'without_records' => User::where('role', 'patient')
                ->whereDoesntHave('medicalRecord')
                ->count(),
        ];

        return view('secretaire.patients.index', compact('patients', 'stats'));
    }

    /**
     * Afficher les détails d'un patient
     */
    public function showPatient($id): View
    {
        $patient = User::where('role', 'patient')
            ->with(['medicalRecord', 'patientAppointments.doctor'])
            ->findOrFail($id);

        return view('secretaire.patients.show', compact('patient'));
    }

    /**
     * Afficher la liste des médecins
     */
    public function doctors(Request $request): View
    {
        $query = User::whereIn('role', ['doctor', 'specialist']);

        // Filtre de recherche
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        }

        $doctors = $query->orderBy('role')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => User::whereIn('role', ['doctor', 'specialist'])->count(),
            'generalists' => User::where('role', 'doctor')->count(),
            'specialists' => User::where('role', 'specialist')->count(),
        ];

        return view('secretaire.doctors.index', compact('doctors', 'stats'));
    }

    /**
     * Afficher les détails d'un médecin
     */
    public function showDoctor($id): View
    {
        $doctor = User::whereIn('role', ['doctor', 'specialist'])
            ->with(['doctorAppointments.patient'])
            ->findOrFail($id);

        return view('secretaire.doctors.show', compact('doctor'));
    }

    /**
     * Afficher les statistiques détaillées
     */
    public function statistics(): View
    {
        $stats = [
            'appointments' => [
                'total' => Appointment::count(),
                'pending' => Appointment::where('status', 'pending')->count(),
                'approved' => Appointment::where('status', 'approved')->count(),
                'rejected' => Appointment::where('status', 'rejected')->count(),
                'today' => Appointment::whereDate('appointment_date', today())->count(),
                'this_week' => Appointment::whereBetween('appointment_date', [
                    now()->startOfWeek(), 
                    now()->endOfWeek()
                ])->count(),
                'this_month' => Appointment::whereMonth('appointment_date', now()->month)->count(),
            ],
            'patients' => [
                'total' => User::where('role', 'patient')->count(),
                'with_medical_record' => User::where('role', 'patient')
                    ->whereHas('medicalRecord')
                    ->count(),
                'without_medical_record' => User::where('role', 'patient')
                    ->whereDoesntHave('medicalRecord')
                    ->count(),
            ],
            'doctors' => [
                'total' => User::whereIn('role', ['doctor', 'specialist'])->count(),
                'generalists' => User::where('role', 'doctor')->count(),
                'specialists' => User::where('role', 'specialist')->count(),
            ],
        ];

        return view('secretaire.statistics.index', compact('stats'));
    }
}
