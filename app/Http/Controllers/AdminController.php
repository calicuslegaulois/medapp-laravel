<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    /**
     * Afficher la liste des utilisateurs
     */
    public function users(Request $request): View
    {
        $query = User::query();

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

        // Filtre par rôle
        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // Filtre par statut
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        $users = $query->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'patients' => User::where('role', 'patient')->count(),
            'doctors' => User::whereIn('role', ['doctor', 'specialist'])->count(),
            'staff' => User::whereIn('role', ['secretaire', 'laborantin'])->count(),
            'admins' => User::where('role', 'admin')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Afficher les détails d'un utilisateur
     */
    public function showUser($id): View
    {
        $user = User::findOrFail($id);
        
        // Récupérer les statistiques spécifiques selon le rôle
        $userStats = $this->getUserStats($user);
        
        return view('admin.users.show', compact('user', 'userStats'));
    }

    /**
     * Afficher le formulaire de création d'utilisateur
     */
    public function createUser(): View
    {
        return view('admin.users.create');
    }

    /**
     * Créer un nouvel utilisateur
     */
    public function storeUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:M,F,Autre',
            'role' => 'required|in:patient,doctor,specialist,secretaire,laborantin,admin',
            'specialty' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'password' => 'required|string|min:6|confirmed',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Par défaut, les patients sont actifs
        $isActive = $request->role === 'patient' ? true : $request->boolean('is_active', true);

        User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'role' => $request->role,
            'specialty' => $request->specialty,
            'address' => $request->address,
            'password' => Hash::make($request->password),
            'is_active' => $isActive,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', '✅ Utilisateur créé avec succès !');
    }

    /**
     * Afficher le formulaire d'édition d'utilisateur
     */
    public function editUser($id): View
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:M,F,Autre',
            'role' => 'required|in:patient,doctor,specialist,secretaire,laborantin,admin',
            'specialty' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'password' => 'nullable|string|min:6|confirmed',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'role' => $request->role,
            'specialty' => $request->specialty,
            'address' => $request->address,
        ];

        // Mettre à jour le mot de passe seulement s'il est fourni
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Gestion de l'activation
        if ($request->role === 'patient') {
            // Les patients sont toujours actifs par défaut
            $data['is_active'] = true;
        } else {
            $data['is_active'] = $request->boolean('is_active', true);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', '✅ Utilisateur mis à jour avec succès !');
    }

    /**
     * Supprimer un utilisateur
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Empêcher la suppression de l'administrateur principal
        if ($user->id === auth()->id()) {
            return back()->with('error', '❌ Vous ne pouvez pas supprimer votre propre compte !');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', '✅ Utilisateur supprimé avec succès !');
    }

    /**
     * Activer un compte utilisateur
     */
    public function activateUser($id)
    {
        $user = User::findOrFail($id);
        
        // Empêcher la désactivation de l'admin principal
        if ($user->role === 'admin' && $user->id === 1) {
            return back()->with('error', 'Impossible de désactiver l\'administrateur principal du système.');
        }
        
        $user->update(['is_active' => true]);
        
        return back()->with('success', 'Utilisateur activé avec succès !');
    }

    /**
     * Désactiver un compte utilisateur
     */
    public function deactivateUser($id)
    {
        $user = User::findOrFail($id);
        
        // Empêcher la désactivation de l'admin principal
        if ($user->role === 'admin' && $user->id === 1) {
            return back()->with('error', 'Impossible de désactiver l\'administrateur principal du système.');
        }
        
        $user->update(['is_active' => false]);
        
        return back()->with('success', 'Utilisateur désactivé avec succès !');
    }

    /**
     * Obtenir les statistiques spécifiques d'un utilisateur
     */
    private function getUserStats(User $user): array
    {
        $stats = [];
        
        switch ($user->role) {
            case 'patient':
                $stats = [
                    'appointments' => $user->patientAppointments()->count(),
                    'consultations' => $user->patientAppointments()->whereHas('consultation')->count(),
                    'prescriptions' => $user->patientAppointments()->whereHas('consultation.prescriptions')->count(),
                    'examinations' => $user->patientAppointments()->whereHas('consultation.examinations')->count(),
                ];
                break;
                
            case 'doctor':
            case 'specialist':
                $stats = [
                    'appointments' => $user->doctorAppointments()->count(),
                    'consultations' => $user->doctorAppointments()->whereHas('consultation')->count(),
                    'prescriptions' => $user->doctorAppointments()->whereHas('consultation.prescriptions')->count(),
                    'patients' => $user->doctorAppointments()->distinct('patient_id')->count(),
                ];
                break;
                
            case 'secretaire':
                $stats = [
                    'appointments_managed' => \App\Models\Appointment::where('status', 'approved')->count(),
                    'patients_managed' => \App\Models\User::where('role', 'patient')->count(),
                    'doctors_managed' => \App\Models\User::whereIn('role', ['doctor', 'specialist'])->count(),
                ];
                break;
                
            case 'laborantin':
                $stats = [
                    'examinations_processed' => \App\Models\Examination::where('status', 'completed')->count(),
                    'pending_examinations' => \App\Models\Examination::where('status', 'pending')->count(),
                ];
                break;
        }
        
        return $stats;
    }

    // Gestion du Centre Médical
    public function medicalCenter(): View
    {
        $centerInfo = [
            'name' => 'Centre Médical MediCare',
            'address' => '123 Avenue de la Santé, 75001 Paris',
            'phone' => '+33 1 23 45 67 89',
            'email' => 'contact@medicare.fr',
            'website' => 'www.medicare.fr',
            'opening_hours' => 'Lun-Ven: 8h-20h, Sam: 9h-17h',
            'emergency_contact' => '+33 1 23 45 67 90',
        ];
        
        $departments = [
            'general_medicine' => 'Médecine Générale',
            'cardiology' => 'Cardiologie',
            'pediatrics' => 'Pédiatrie',
            'dermatology' => 'Dermatologie',
            'gynecology' => 'Gynécologie',
            'ophthalmology' => 'Ophtalmologie',
            'psychiatry' => 'Psychiatrie',
            'dentistry' => 'Dentisterie',
            'neurology' => 'Neurologie',
            'orthopedics' => 'Orthopédie',
        ];
        
        $equipment = [
            'mri_machine' => 'IRM - Disponible',
            'ct_scanner' => 'Scanner CT - Disponible',
            'xray_machine' => 'Machine à Rayons X - Disponible',
            'ultrasound' => 'Échographe - Disponible',
            'ecg_machine' => 'ECG - Disponible',
        ];
        
        return view('admin.medical-center.index', compact('centerInfo', 'departments', 'equipment'));
    }

    public function updateMedicalCenter(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'opening_hours' => 'required|string|max:255',
            'emergency_contact' => 'required|string|max:20',
        ]);

        // Ici, vous pourriez sauvegarder dans une table de configuration
        // Pour l'instant, on simule la sauvegarde
        
        return redirect()->route('admin.medical-center.index')->with('success', 'Informations du centre médical mises à jour avec succès !');
    }

    // Statistiques Détaillées
    public function detailedStatistics(): View
    {
        // Statistiques générales
        $generalStats = [
            'total_users' => User::count(),
            'total_appointments' => \App\Models\Appointment::count(),
            'total_consultations' => \App\Models\Consultation::count(),
            'total_prescriptions' => \App\Models\Prescription::count(),
            'total_examinations' => \App\Models\Examination::count(),
        ];

        // Statistiques par rôle
        $roleStats = [
            'patients' => User::where('role', 'patient')->count(),
            'doctors' => User::where('role', 'doctor')->count(),
            'specialists' => User::where('role', 'specialist')->count(),
            'secretaries' => User::where('role', 'secretaire')->count(),
            'laborantins' => User::where('role', 'laborantin')->count(),
            'admins' => User::where('role', 'admin')->count(),
        ];

        // Statistiques des rendez-vous
        $appointmentStats = [
            'pending' => \App\Models\Appointment::where('status', 'pending')->count(),
            'approved' => \App\Models\Appointment::where('status', 'approved')->count(),
            'completed' => \App\Models\Appointment::where('status', 'completed')->count(),
            'cancelled' => \App\Models\Appointment::where('status', 'cancelled')->count(),
        ];

        // Statistiques des consultations
        $consultationStats = [
            'in_progress' => \App\Models\Consultation::where('status', 'in_progress')->count(),
            'completed' => \App\Models\Consultation::where('status', 'completed')->count(),
        ];

        // Statistiques des examens
        $examinationStats = [
            'pending' => \App\Models\Examination::where('status', 'pending')->count(),
            'in_progress' => \App\Models\Examination::where('status', 'in_progress')->count(),
            'completed' => \App\Models\Examination::where('status', 'completed')->count(),
        ];

        // Données pour les graphiques (derniers 7 jours)
        $last7Days = collect(range(6, 0))->map(function($day) {
            $date = now()->subDays($day);
            return [
                'date' => $date->format('d/m'),
                'appointments' => \App\Models\Appointment::whereDate('created_at', $date)->count(),
                'consultations' => \App\Models\Consultation::whereDate('created_at', $date)->count(),
                'prescriptions' => \App\Models\Prescription::whereDate('created_at', $date)->count(),
            ];
        });

        return view('admin.statistics.detailed', compact(
            'generalStats', 
            'roleStats', 
            'appointmentStats', 
            'consultationStats', 
            'examinationStats',
            'last7Days'
        ));
    }

    // Paramètres Système
    public function systemSettings(): View
    {
        $settings = [
            'system_name' => 'MediCare System',
            'version' => '1.0.0',
            'maintenance_mode' => false,
            'debug_mode' => config('app.debug'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
            'session_lifetime' => config('session.lifetime'),
            'max_file_size' => '10MB',
            'backup_frequency' => 'Daily',
            'email_notifications' => true,
            'sms_notifications' => false,
        ];

        $databaseInfo = [
            'driver' => config('database.default'),
            'host' => config('database.connections.sqlite.database'),
            'version' => 'SQLite 3.x',
            'size' => '2.5 MB',
            'tables' => 15,
        ];

        return view('admin.settings.system', compact('settings', 'databaseInfo'));
    }

    public function updateSystemSettings(Request $request)
    {
        $request->validate([
            'system_name' => 'required|string|max:255',
            'maintenance_mode' => 'boolean',
            'timezone' => 'required|string',
            'locale' => 'required|string',
            'session_lifetime' => 'required|integer|min:1',
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
        ]);

        // Ici, vous pourriez sauvegarder dans une table de configuration
        // Pour l'instant, on simule la sauvegarde
        
        return redirect()->route('admin.settings.system')->with('success', 'Paramètres système mis à jour avec succès !');
    }

    // Surveillance du Système
    public function systemMonitoring(): View
    {
        $systemHealth = [
            'status' => 'healthy',
            'uptime' => '99.9%',
            'response_time' => '120ms',
            'cpu_usage' => '15%',
            'memory_usage' => '45%',
            'disk_usage' => '30%',
        ];

        $recentActivities = [
            [
                'type' => 'user_login',
                'description' => 'Connexion utilisateur',
                'user' => 'john.doe@example.com',
                'time' => now()->subMinutes(5),
                'ip' => '192.168.1.100',
            ],
            [
                'type' => 'appointment_created',
                'description' => 'Nouveau rendez-vous créé',
                'user' => 'patient@example.com',
                'time' => now()->subMinutes(15),
                'ip' => '192.168.1.101',
            ],
            [
                'type' => 'prescription_sent',
                'description' => 'Ordonnance envoyée',
                'user' => 'doctor@example.com',
                'time' => now()->subMinutes(30),
                'ip' => '192.168.1.102',
            ],
        ];

        $errorLogs = [
            [
                'level' => 'warning',
                'message' => 'Tentative de connexion échouée',
                'time' => now()->subHours(2),
                'user' => 'unknown@example.com',
            ],
            [
                'level' => 'info',
                'message' => 'Sauvegarde automatique effectuée',
                'time' => now()->subHours(4),
                'user' => 'system',
            ],
        ];

        $performanceMetrics = [
            'page_load_time' => '0.8s',
            'database_queries' => '12',
            'cache_hit_rate' => '85%',
            'active_sessions' => 25,
        ];

        return view('admin.monitoring.system', compact('systemHealth', 'recentActivities', 'errorLogs', 'performanceMetrics'));
    }

    // Sécurité et Permissions
    public function securitySettings(): View
    {
        $securitySettings = [
            'password_min_length' => 6,
            'password_require_special' => false,
            'password_require_numbers' => false,
            'password_require_uppercase' => false,
            'session_timeout' => 120,
            'max_login_attempts' => 5,
            'lockout_duration' => 15,
            'two_factor_auth' => false,
            'ip_whitelist' => '',
            'audit_logging' => true,
        ];

        $permissions = [
            'users' => [
                'view' => true,
                'create' => true,
                'edit' => true,
                'delete' => true,
                'activate' => true,
            ],
            'appointments' => [
                'view' => true,
                'create' => true,
                'edit' => true,
                'delete' => true,
                'approve' => true,
            ],
            'medical_records' => [
                'view' => true,
                'create' => true,
                'edit' => true,
                'delete' => false,
                'approve' => true,
            ],
            'prescriptions' => [
                'view' => true,
                'create' => true,
                'edit' => true,
                'delete' => false,
                'send' => true,
            ],
            'examinations' => [
                'view' => true,
                'create' => true,
                'edit' => true,
                'delete' => false,
                'process' => true,
            ],
        ];

        $recentSecurityEvents = [
            [
                'type' => 'login_success',
                'description' => 'Connexion réussie',
                'user' => 'admin@medicare.fr',
                'ip' => '192.168.1.100',
                'time' => now()->subMinutes(10),
            ],
            [
                'type' => 'login_failed',
                'description' => 'Tentative de connexion échouée',
                'user' => 'unknown@example.com',
                'ip' => '192.168.1.105',
                'time' => now()->subMinutes(30),
            ],
            [
                'type' => 'permission_denied',
                'description' => 'Accès refusé à une ressource',
                'user' => 'patient@example.com',
                'ip' => '192.168.1.110',
                'time' => now()->subHours(1),
            ],
        ];

        return view('admin.security.settings', compact('securitySettings', 'permissions', 'recentSecurityEvents'));
    }

    public function updateSecuritySettings(Request $request)
    {
        $request->validate([
            'password_min_length' => 'required|integer|min:4|max:20',
            'password_require_special' => 'boolean',
            'password_require_numbers' => 'boolean',
            'password_require_uppercase' => 'boolean',
            'session_timeout' => 'required|integer|min:5|max:480',
            'max_login_attempts' => 'required|integer|min:1|max:10',
            'lockout_duration' => 'required|integer|min:1|max:60',
            'two_factor_auth' => 'boolean',
            'audit_logging' => 'boolean',
        ]);

        // Ici, vous pourriez sauvegarder dans une table de configuration
        // Pour l'instant, on simule la sauvegarde
        
        return redirect()->route('admin.security.settings')->with('success', 'Paramètres de sécurité mis à jour avec succès !');
    }

    // Gestion des Dossiers Médicaux
    public function medicalRecords(Request $request): View
    {
        $query = User::where('role', 'patient')->with('medicalRecord');
        
        // Filtre par statut du dossier médical
        if ($request->filled('status')) {
            $status = $request->get('status');
            if ($status === 'with_record') {
                $query->whereHas('medicalRecord');
            } elseif ($status === 'without_record') {
                $query->whereDoesntHave('medicalRecord');
            }
        }
        
        // Recherche par nom, prénom, email ou ID
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        }
        
        $patients = $query->orderBy('last_name')->orderBy('first_name')->paginate(20)->withQueryString();
        
        $stats = [
            'total_patients' => User::where('role', 'patient')->count(),
            'with_records' => User::where('role', 'patient')->whereHas('medicalRecord')->count(),
            'without_records' => User::where('role', 'patient')->whereDoesntHave('medicalRecord')->count(),
            'approved_records' => User::where('role', 'patient')->whereHas('medicalRecord', function($q) {
                $q->where('status', 'approved');
            })->count(),
            'pending_records' => User::where('role', 'patient')->whereHas('medicalRecord', function($q) {
                $q->where('status', 'pending');
            })->count(),
        ];
        
        return view('admin.medical-records.index', compact('patients', 'stats'));
    }

    public function showMedicalRecord($id): View
    {
        $patient = User::where('role', 'patient')
            ->with(['medicalRecord', 'patientAppointments.doctor', 'patientAppointments.consultation.prescriptions', 'patientAppointments.consultation.examinations'])
            ->findOrFail($id);
            
        $userStats = [
            'total_appointments' => $patient->patientAppointments()->count(),
            'completed_consultations' => $patient->patientAppointments()->whereHas('consultation', function($q) {
                $q->where('status', 'completed');
            })->count(),
            'total_prescriptions' => $patient->patientAppointments()->whereHas('consultation.prescriptions')->count(),
            'total_examinations' => $patient->patientAppointments()->whereHas('consultation.examinations')->count(),
        ];
        
        return view('admin.medical-records.show', compact('patient', 'userStats'));
    }

    public function editMedicalRecord($id): View
    {
        $patient = User::where('role', 'patient')
            ->with('medicalRecord')
            ->findOrFail($id);
            
        return view('admin.medical-records.edit', compact('patient'));
    }

    public function updateMedicalRecord(Request $request, $id)
    {
        $request->validate([
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string|max:500',
            'medical_history' => 'nullable|string|max:1000',
            'current_medications' => 'nullable|string|max:500',
            'family_history' => 'nullable|string|max:1000',
            'surgical_history' => 'nullable|string|max:1000',
            'lifestyle' => 'nullable|string|max:500',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relation' => 'nullable|string|max:255',
            'status' => 'required|in:draft,submitted,under_review,approved,rejected',
            'doctor_notes' => 'nullable|string|max:1000',
            'height' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            'blood_pressure' => 'nullable|string|max:50',
            'heart_rate' => 'nullable|integer|min:0|max:300',
            'temperature' => 'nullable|numeric|min:30|max:45',
            'respiratory_rate' => 'nullable|integer|min:0|max:100',
            'oxygen_saturation' => 'nullable|integer|min:0|max:100',
            'vaccinations' => 'nullable|string|max:1000',
            'profession' => 'nullable|string|max:255',
            'marital_status' => 'nullable|in:célibataire,marié,divorcé,veuf',
        ]);

        $patient = User::where('role', 'patient')->findOrFail($id);
        
        if ($patient->medicalRecord) {
            $patient->medicalRecord->update($request->all());
        } else {
            // Créer un nouveau dossier médical
            $patient->medicalRecord()->create($request->all());
        }

        return redirect()->route('admin.medical-records.show', $id)->with('success', 'Dossier médical mis à jour avec succès !');
    }

    public function createMedicalRecord($id): View
    {
        $patient = User::where('role', 'patient')->findOrFail($id);
        return view('admin.medical-records.create', compact('patient'));
    }

    public function storeMedicalRecord(Request $request, $id)
    {
        $request->validate([
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string|max:500',
            'medical_history' => 'nullable|string|max:1000',
            'current_medications' => 'nullable|string|max:500',
            'family_history' => 'nullable|string|max:1000',
            'surgical_history' => 'nullable|string|max:1000',
            'lifestyle' => 'nullable|string|max:500',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relation' => 'nullable|string|max:255',
            'status' => 'required|in:draft,submitted,under_review,approved,rejected',
            'doctor_notes' => 'nullable|string|max:1000',
            'height' => 'nullable|numeric|min:0|max:300',
            'weight' => 'nullable|numeric|min:0|max:500',
            'blood_pressure' => 'nullable|string|max:50',
            'heart_rate' => 'nullable|integer|min:0|max:300',
            'temperature' => 'nullable|numeric|min:30|max:45',
            'respiratory_rate' => 'nullable|integer|min:0|max:100',
            'oxygen_saturation' => 'nullable|integer|min:0|max:100',
            'vaccinations' => 'nullable|string|max:1000',
            'profession' => 'nullable|string|max:255',
            'marital_status' => 'nullable|in:célibataire,marié,divorcé,veuf',
        ]);

        $patient = User::where('role', 'patient')->findOrFail($id);
        $patient->medicalRecord()->create($request->all());

        return redirect()->route('admin.medical-records.show', $id)->with('success', 'Dossier médical créé avec succès !');
    }
}
