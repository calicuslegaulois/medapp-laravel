<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application welcome page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Si l'utilisateur est connecté, le rediriger vers son dashboard
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }
        
        // Sinon, afficher la page d'accueil publique
        return view('welcome');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboard()
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        switch ($user->role) {
            case 'admin':
                return $this->adminDashboard($user);
            case 'doctor':
                return $this->doctorDashboard($user);
            case 'specialist':
                return $this->specialistDashboard($user);
            case 'secretaire':
                return $this->secretaireDashboard($user);
            case 'laborantin':
                return $this->laborantinDashboard($user);
            case 'patient':
                return $this->patientDashboard($user);
            default:
        return view('home');
        }
    }

    /**
     * Show admin dashboard with statistics.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Contracts\Support\Renderable
     */
    private function adminDashboard($user)
    {
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_doctors' => \App\Models\User::whereIn('role', ['doctor', 'specialist'])->count(),
            'total_patients' => \App\Models\User::where('role', 'patient')->count(),
            'total_appointments' => \App\Models\Appointment::count(),
            'pending_appointments' => \App\Models\Appointment::where('status', 'pending')->count(),
            'total_consultations' => \App\Models\Consultation::count(),
            'total_examinations' => \App\Models\Examination::count(),
            'total_medical_records' => \App\Models\MedicalRecord::count(),
        ];

        return view('dashboards.admin', compact('stats'));
    }

    /**
     * Show doctor dashboard with statistics.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Contracts\Support\Renderable
     */
    private function doctorDashboard($user)
    {
        $stats = [
            'today_appointments' => $user->doctorAppointments()->whereDate('appointment_date', now()->toDateString())->count(),
            'total_appointments' => $user->doctorAppointments()->count(),
            'total_consultations' => $user->doctorConsultations()->count(),
            'total_patients' => $user->doctorAppointments()->distinct('patient_id')->count(),
            'pending_appointments' => $user->doctorAppointments()->where('status', 'pending')->count(),
            'completed_consultations' => $user->doctorConsultations()->where('status', 'completed')->count(),
            'approved_appointments' => $user->doctorAppointments()->where('status', 'approved')->count(),
            'in_progress_consultations' => $user->doctorConsultations()->where('status', 'in_progress')->count(),
            'pending_examinations' => \App\Models\Examination::whereHas('consultation', function($query) use ($user) {
                $query->where('doctor_id', $user->id);
            })->where('status', 'pending')->count(),
            'completed_examinations' => \App\Models\Examination::whereHas('consultation', function($query) use ($user) {
                $query->where('doctor_id', $user->id);
            })->where('status', 'completed')->count(),
            'total_prescriptions' => $user->doctorPrescriptions()->count(),
            'assigned_medical_records' => \App\Models\MedicalRecordRequest::where('assigned_doctor_id', $user->id)->where('status', 'assigned')->count(),
        ];

        // Récupérer les rendez-vous d'aujourd'hui pour l'affichage
        $todayAppointments = $user->doctorAppointments()
            ->whereDate('appointment_date', now()->toDateString())
            ->with(['patient'])
            ->orderBy('appointment_time')
            ->get();

        // Récupérer les notifications du médecin
        $unreadNotificationsCount = \App\Models\Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $recentNotifications = \App\Models\Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.doctor', compact('stats', 'todayAppointments', 'unreadNotificationsCount', 'recentNotifications'));
    }

    /**
     * Show specialist dashboard with statistics.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Contracts\Support\Renderable
     */
    private function specialistDashboard($user)
    {
        $stats = [
            'today_appointments' => $user->doctorAppointments()->whereDate('appointment_date', now()->toDateString())->count(),
            'total_appointments' => $user->doctorAppointments()->count(),
            'total_consultations' => $user->doctorConsultations()->count(),
            'total_patients' => $user->doctorAppointments()->distinct('patient_id')->count(),
            'pending_appointments' => $user->doctorAppointments()->where('status', 'pending')->count(),
            'completed_consultations' => $user->doctorConsultations()->where('status', 'completed')->count(),
            'approved_appointments' => $user->doctorAppointments()->where('status', 'approved')->count(),
            'in_progress_consultations' => $user->doctorConsultations()->where('status', 'in_progress')->count(),
            'pending_examinations' => \App\Models\Examination::whereHas('consultation', function($query) use ($user) {
                $query->where('doctor_id', $user->id);
            })->where('status', 'pending')->count(),
            'completed_examinations' => \App\Models\Examination::whereHas('consultation', function($query) use ($user) {
                $query->where('doctor_id', $user->id);
            })->where('status', 'completed')->count(),
            'total_prescriptions' => $user->doctorPrescriptions()->count(),
        ];

        // Récupérer les rendez-vous d'aujourd'hui pour l'affichage
        $todayAppointments = $user->doctorAppointments()
            ->whereDate('appointment_date', now()->toDateString())
            ->with(['patient'])
            ->orderBy('appointment_time')
            ->get();

        // Récupérer les notifications du spécialiste
        $unreadNotificationsCount = \App\Models\Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $recentNotifications = \App\Models\Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.specialist', compact('stats', 'todayAppointments', 'unreadNotificationsCount', 'recentNotifications'));
    }

    /**
     * Show secretary dashboard with statistics.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Contracts\Support\Renderable
     */
    private function secretaireDashboard($user)
    {
        $stats = [
            'today_appointments' => \App\Models\Appointment::whereDate('appointment_date', now()->toDateString())->count(),
            'total_appointments' => \App\Models\Appointment::count(),
            'total_doctors' => \App\Models\User::whereIn('role', ['doctor', 'specialist'])->count(),
            'total_patients' => \App\Models\User::where('role', 'patient')->count(),
            'pending_appointments' => \App\Models\Appointment::where('status', 'pending')->count(),
            'total_consultations' => \App\Models\Consultation::count(),
            'approved_appointments' => \App\Models\Appointment::where('status', 'approved')->count(),
            'rejected_appointments' => \App\Models\Appointment::where('status', 'rejected')->count(),
            'week_appointments' => \App\Models\Appointment::whereBetween('appointment_date', [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString()
            ])->count(),
        ];

        // Récupérer les notifications de la secrétaire
        $unreadNotificationsCount = \App\Models\Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $recentNotifications = \App\Models\Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.secretaire', compact('stats', 'unreadNotificationsCount', 'recentNotifications'));
    }

    /**
     * Show lab technician dashboard with statistics.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Contracts\Support\Renderable
     */
    private function laborantinDashboard($user)
    {
        $stats = [
            'pending_examinations' => $user->performedExaminations()->where('status', 'pending')->count(),
            'total_examinations' => $user->performedExaminations()->count(),
            'completed_examinations' => $user->performedExaminations()->where('status', 'completed')->count(),
            'in_progress_examinations' => $user->performedExaminations()->where('status', 'in_progress')->count(),
            'assigned_to_me' => $user->performedExaminations()->where('status', 'in_progress')->count(),
            'today_examinations' => $user->performedExaminations()->whereDate('created_at', now()->toDateString())->count(),
            'week_examinations' => $user->performedExaminations()->whereBetween('created_at', [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString()
            ])->count(),
        ];

        return view('dashboards.laborantin', compact('stats'));
    }

    /**
     * Show patient dashboard with statistics.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Contracts\Support\Renderable
     */
    private function patientDashboard($user)
    {
        $stats = [
            'total_appointments' => $user->patientAppointments()->count(),
            'total_consultations' => $user->patientConsultations()->count(),
            'total_examinations' => $user->requestedExaminations()->count(),
            'total_prescriptions' => $user->patientPrescriptions()->count(),
            'pending_appointments' => $user->patientAppointments()->where('status', 'pending')->count(),
            'has_medical_record' => $user->medicalRecord ? 1 : 0,
        ];

        // Récupérer le prochain rendez-vous
        $nextAppointment = $user->patientAppointments()
            ->where('appointment_date', '>=', now()->toDateString())
            ->where('status', 'pending')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->with(['doctor'])
            ->first();

        // Récupérer les notifications du patient
        $unreadNotificationsCount = \App\Models\Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $recentNotifications = \App\Models\Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.patient', compact('stats', 'nextAppointment', 'unreadNotificationsCount', 'recentNotifications'));
    }
}
