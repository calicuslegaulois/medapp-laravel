<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Examination;
use App\Models\MedicalRecord;
use App\Models\Prescription;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        switch ($user->role) {
            case 'admin':
                return $this->adminDashboard();
            case 'doctor':
                return $this->doctorDashboard();
            case 'specialist':
                return $this->specialistDashboard();
            case 'patient':
                return $this->patientDashboard();
            case 'secretaire':
                return $this->secretaireDashboard();
            case 'laborantin':
                return $this->laborantinDashboard();
            default:
                return redirect('/');
        }
    }

    private function adminDashboard()
    {
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_doctors' => \App\Models\User::whereIn('role', ['doctor', 'specialist'])->count(),
            'total_patients' => \App\Models\User::where('role', 'patient')->count(),
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'total_consultations' => Consultation::count(),
            'total_examinations' => Examination::count(),
            'total_medical_records' => MedicalRecord::count(),
        ];

        return view('dashboards.admin', compact('stats'));
    }

    private function doctorDashboard()
    {
        $user = Auth::user();
        
        // Récupérer les rendez-vous d'aujourd'hui (exclure ceux avec consultations terminées)
        $todayAppointments = Appointment::where('doctor_id', $user->id)
            ->where('status', 'approved')
            ->whereDate('appointment_date', today())
            ->whereDoesntHave('consultation', function ($query) {
                $query->where('status', 'completed');
            })
            ->with(['patient'])
            ->orderBy('appointment_time')
            ->get();
        
        $stats = [
            'pending_appointments' => Appointment::where('doctor_id', $user->id)
                ->where('status', 'pending')->count(),
            'approved_appointments' => Appointment::where('doctor_id', $user->id)
                ->where('status', 'approved')->count(),
            'total_consultations' => Consultation::where('doctor_id', $user->id)->count(),
            'in_progress_consultations' => Consultation::where('doctor_id', $user->id)
                ->where('status', 'in_progress')->count(),
            'pending_examinations' => Examination::where('doctor_id', $user->id)
                ->where('status', 'pending')->count(),
            'completed_examinations' => Examination::where('doctor_id', $user->id)
                ->where('status', 'completed')->count(),
            'assigned_medical_records' => MedicalRecord::where('assigned_doctor_id', $user->id)
                ->where('status', 'pending')->count(),
            'total_patients' => Consultation::where('doctor_id', $user->id)
                ->distinct('patient_id')->count('patient_id'),
            'today_appointments' => $todayAppointments->count(),
        ];

        return view('dashboards.doctor', compact('stats', 'todayAppointments'));
    }

    private function specialistDashboard()
    {
        $user = Auth::user();
        
        // Récupérer les rendez-vous d'aujourd'hui (exclure ceux avec consultations terminées)
        $todayAppointments = Appointment::where('doctor_id', $user->id)
            ->where('status', 'approved')
            ->whereDate('appointment_date', today())
            ->whereDoesntHave('consultation', function ($query) {
                $query->where('status', 'completed');
            })
            ->with(['patient'])
            ->orderBy('appointment_time')
            ->get();
        
        $stats = [
            'pending_appointments' => Appointment::where('doctor_id', $user->id)
                ->where('status', 'pending')->count(),
            'approved_appointments' => Appointment::where('doctor_id', $user->id)
                ->where('status', 'approved')->count(),
            'total_consultations' => Consultation::where('doctor_id', $user->id)->count(),
            'in_progress_consultations' => Consultation::where('doctor_id', $user->id)
                ->where('status', 'in_progress')->count(),
            'total_patients' => Consultation::where('doctor_id', $user->id)
                ->distinct('patient_id')->count('patient_id'),
            'today_appointments' => $todayAppointments->count(),
        ];

        return view('dashboards.specialist', compact('stats', 'todayAppointments'));
    }

    private function patientDashboard()
    {
        $user = Auth::user();
        
        // Récupérer les notifications du patient (non lues en premier)
        $notifications = \App\Models\Notification::where('user_id', $user->id)
            ->orderBy('is_read', 'asc') // Non lues en premier
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Récupérer le nombre de notifications non lues
        $unreadNotificationsCount = \App\Models\Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        // Récupérer le prochain rendez-vous
        $nextAppointment = Appointment::where('patient_id', $user->id)
            ->where('status', 'approved')
            ->where('appointment_date', '>=', now()->toDateString())
            ->with(['doctor'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->first();
        
        $stats = [
            'total_appointments' => Appointment::where('patient_id', $user->id)->count(),
            'total_consultations' => Consultation::where('patient_id', $user->id)->count(),
            'total_examinations' => Examination::where('patient_id', $user->id)->count(),
            'total_prescriptions' => Prescription::where('patient_id', $user->id)->count(),
            'pending_appointments' => Appointment::where('patient_id', $user->id)
                ->where('status', 'approved')
                ->where('appointment_date', '>=', now()->toDateString())
                ->count(),
            'has_medical_record' => MedicalRecord::where('patient_id', $user->id)->exists() ? 1 : 0,
        ];

        return view('dashboards.patient', compact('stats', 'notifications', 'nextAppointment', 'unreadNotificationsCount'));
    }

    private function secretaireDashboard()
    {
        // Récupérer les rendez-vous d'aujourd'hui (exclure ceux avec consultations terminées)
        $todayAppointments = Appointment::whereDate('appointment_date', today())
            ->whereDoesntHave('consultation', function ($query) {
                $query->where('status', 'completed');
            })
            ->with(['patient', 'doctor'])
            ->orderBy('appointment_time')
            ->get();

        // Récupérer les rendez-vous en attente d'aujourd'hui
        $pendingTodayAppointments = $todayAppointments->where('status', 'pending');

        $stats = [
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'approved_appointments' => Appointment::where('status', 'approved')->count(),
            'rejected_appointments' => Appointment::where('status', 'rejected')->count(),
            'total_patients' => \App\Models\User::where('role', 'patient')->count(),
            'total_doctors' => \App\Models\User::whereIn('role', ['doctor', 'specialist'])->count(),
            'today_appointments' => $todayAppointments->count(),
            'today_pending' => $pendingTodayAppointments->count(),
            'week_appointments' => Appointment::whereBetween('appointment_date', [
                now()->startOfWeek(), 
                now()->endOfWeek()
            ])->count(),
        ];

        return view('dashboards.secretaire', compact('stats', 'todayAppointments', 'pendingTodayAppointments'));
    }

    private function laborantinDashboard()
    {
        $user = Auth::user();
        
        $stats = [
            'pending_examinations' => Examination::where('status', 'pending')->count(),
            'assigned_to_me' => Examination::where('laborantin_id', $user->id)
                ->where('status', 'in_progress')->count(),
            'completed_examinations' => Examination::where('laborantin_id', $user->id)
                ->where('status', 'completed')->count(),
            'total_examinations' => Examination::where('laborantin_id', $user->id)->count(),
            'today_examinations' => Examination::where('laborantin_id', $user->id)
                ->whereDate('created_at', today())->count(),
            'week_examinations' => Examination::where('laborantin_id', $user->id)
                ->whereBetween('created_at', [
                    now()->startOfWeek(), 
                    now()->endOfWeek()
                ])->count(),
        ];

        return view('dashboards.laborantin', compact('stats'));
    }
}
