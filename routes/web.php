<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MedicalRecordRequestController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SecretaireController;
use App\Http\Controllers\LaborantinController;
use App\Http\Controllers\MediCareSystemController;
use App\Http\Controllers\MyPatientsController;
use App\Http\Controllers\ModificationRequestController;
use Illuminate\Http\Request;
use App\Http\Controllers\PatientNotificationController;
use App\Http\Controllers\DoctorNotificationController;
use App\Http\Controllers\SpecialistNotificationController;
use App\Http\Controllers\SecretaryNotificationController;
use App\Http\Controllers\HospitalizationController;
use App\Http\Controllers\AdminHospitalizationController;

// Routes publiques
Route::get("/", [HomeController::class, "index"])->name("home");

// Routes d'authentification
Route::get("/login", [LoginController::class, "showLoginForm"])->name("login");
Route::post("/login", [LoginController::class, "login"]);
Route::post("/logout", [LoginController::class, "logout"])->name("logout");

Route::get("/register", [RegisterController::class, "showRegistrationForm"])->name("register");
Route::post("/register", [RegisterController::class, "register"]);

// Routes protégées par authentification
Route::middleware(["auth"])->group(function () {
    // Dashboard
    Route::get("/dashboard", [HomeController::class, "dashboard"])->name("dashboard");
    
    // Routes Admin
    Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users.index');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('admin.users.show');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.destroy');
        Route::post('/users/{user}/activate', [AdminController::class, 'activateUser'])->name('admin.users.activate');
        Route::post('/users/{user}/deactivate', [AdminController::class, 'deactivateUser'])->name('admin.users.deactivate');
        
        Route::get('/medical-records', [AdminController::class, 'medicalRecords'])->name('admin.medical-records.index');
        Route::get('/medical-records/create/{patient}', [AdminController::class, 'createMedicalRecord'])->name('admin.medical-records.create');
        Route::post('/medical-records/{patient}', [AdminController::class, 'storeMedicalRecord'])->name('admin.medical-records.store');
        Route::get('/medical-records/{patient}', [AdminController::class, 'showMedicalRecord'])->name('admin.medical-records.show');
        Route::get('/medical-records/{patient}/edit', [AdminController::class, 'editMedicalRecord'])->name('admin.medical-records.edit');
        Route::put('/medical-records/{patient}', [AdminController::class, 'updateMedicalRecord'])->name('admin.medical-records.update');
        Route::delete('/medical-records/{patient}', [AdminController::class, 'deleteMedicalRecord'])->name('admin.medical-records.destroy');
        
        // Routes pour les hospitalisations
        Route::get('/hospitalizations', [AdminHospitalizationController::class, 'index'])->name('admin.hospitalizations.index');
        Route::get('/hospitalizations/create', [AdminHospitalizationController::class, 'create'])->name('admin.hospitalizations.create');
        Route::post('/hospitalizations', [AdminHospitalizationController::class, 'store'])->name('admin.hospitalizations.store');
        Route::get('/hospitalizations/{hospitalization}', [AdminHospitalizationController::class, 'show'])->name('admin.hospitalizations.show');
        Route::get('/hospitalizations/{hospitalization}/edit', [AdminHospitalizationController::class, 'edit'])->name('admin.hospitalizations.edit');
        Route::put('/hospitalizations/{hospitalization}', [AdminHospitalizationController::class, 'update'])->name('admin.hospitalizations.update');
        Route::delete('/hospitalizations/{hospitalization}', [AdminHospitalizationController::class, 'destroy'])->name('admin.hospitalizations.destroy');
        Route::post('/hospitalizations/{hospitalization}/discharge', [AdminHospitalizationController::class, 'discharge'])->name('admin.hospitalizations.discharge');
        Route::post('/hospitalizations/{hospitalization}/transfer', [AdminHospitalizationController::class, 'transfer'])->name('admin.hospitalizations.transfer');
        Route::get('/hospitalizations/statistics', [AdminHospitalizationController::class, 'statistics'])->name('admin.hospitalizations.statistics');
        
        Route::get('/medical-center', [AdminController::class, 'medicalCenter'])->name('admin.medical-center.index');
        Route::post('/medical-center/update', [AdminController::class, 'updateMedicalCenter'])->name('admin.medical-center.update');
        Route::get('/statistics', [AdminController::class, 'detailedStatistics'])->name('admin.statistics.detailed');
        Route::get('/monitoring', [AdminController::class, 'systemMonitoring'])->name('admin.monitoring.system');
        Route::get('/security', [AdminController::class, 'securitySettings'])->name('admin.security.settings');
        Route::post('/security/update', [AdminController::class, 'updateSecuritySettings'])->name('admin.security.settings.update');
        Route::get('/settings', [AdminController::class, 'systemSettings'])->name('admin.settings.system');
        Route::post('/settings/update', [AdminController::class, 'updateSystemSettings'])->name('admin.settings.system.update');
    });
    
    // Routes pour les demandes de création de dossier médical
    Route::get("/medical-record-requests", [MedicalRecordRequestController::class, "index"])->name("medical-record-requests.index");
    Route::get("/medical-record-requests/create", [MedicalRecordRequestController::class, "create"])->name("medical-record-requests.create");
    Route::post("/medical-record-requests", [MedicalRecordRequestController::class, "store"])->name("medical-record-requests.store");
    Route::get("/medical-record-requests/assigned", [MedicalRecordRequestController::class, "assignedRequests"])->name("medical-record-requests.assigned");
    Route::get("/medical-record-requests/{request}/schedule-appointment", [MedicalRecordRequestController::class, "scheduleAppointment"])->name("medical-record-requests.schedule-appointment");
    Route::get("/medical-record-requests/{request}/appointment", [MedicalRecordRequestController::class, "showAppointmentForm"])->name("medical-record-requests.appointment");
    Route::post("/medical-record-requests/{request}/appointment", [MedicalRecordRequestController::class, "storeAppointment"])->name("medical-record-requests.store-appointment");
    Route::post("/medical-record-requests/{request}/complete", [MedicalRecordRequestController::class, "markAsCompleted"])->name("medical-record-requests.complete");
    Route::post("/medical-record-requests/{request}/reject", [MedicalRecordRequestController::class, "reject"])->name("medical-record-requests.reject");
    
    // Routes pour les dossiers médicaux
    Route::get("/medical-records", [MedicalRecordController::class, "index"])->name("medical-records.index");
    Route::post("/medical-records", [MedicalRecordController::class, "store"])->name("medical-records.store");
    Route::get("/medical-records/create", [MedicalRecordController::class, "create"])->name("medical-records.create");
    Route::get("/medical-records/assigned", [MedicalRecordController::class, "assignedRecords"])->name("medical-records.assigned");
    Route::get("/medical-records/create-for-patient/{patient}", [MedicalRecordController::class, "createForPatient"])->name("medical-records.create-for-patient");
    Route::post("/medical-records/store-for-patient", [MedicalRecordController::class, "storeForPatient"])->name("medical-records.store-for-patient");
    Route::get("/medical-records/{medicalRecord}", [MedicalRecordController::class, "show"])->name("medical-records.show");
    Route::get("/medical-records/{medicalRecord}/edit", [MedicalRecordController::class, "edit"])->name("medical-records.edit");
    Route::put("/medical-records/{medicalRecord}", [MedicalRecordController::class, "update"])->name("medical-records.update");
    Route::get("/medical-records/{medicalRecord}/review", [MedicalRecordController::class, "review"])->name("medical-records.review");
    Route::get("/medical-records/{medicalRecord}/doctor-edit", [MedicalRecordController::class, "doctorEdit"])->name("medical-records.doctor-edit");
    Route::get("/medical-records/{medicalRecord}/doctor-view", [MedicalRecordController::class, "doctorView"])->name("medical-records.doctor-view");
    
    // Routes pour les rendez-vous
    Route::get("/appointments", [AppointmentController::class, "index"])->name("appointments.index");
    Route::post("/appointments", [AppointmentController::class, "store"])->name("appointments.store");
    Route::get("/appointments/assigned", [AppointmentController::class, "assignedAppointments"])->name("appointments.assigned");
    Route::get("/appointments/doctor-appointments", [AppointmentController::class, "doctorAppointments"])->name("appointments.doctor-appointments");
    Route::get("/appointments/select-type", [AppointmentController::class, "selectAppointmentType"])->name("appointments.select-type");
    Route::get("/appointments/my-appointments", [AppointmentController::class, "myAppointments"])->name("appointments.my-appointments");
    Route::get("/appointments/create-general", [AppointmentController::class, "createGeneral"])->name("appointments.create-general");
    Route::get("/appointments/select-specialty", [AppointmentController::class, "selectSpecialty"])->name("appointments.select-specialty");
    Route::get("/appointments/create-specialist", [AppointmentController::class, "createSpecialist"])->name("appointments.create-specialist");
    Route::get("/appointments/create-emergency", [AppointmentController::class, "createEmergency"])->name("appointments.create-emergency");
    Route::get("/appointments/{appointment}", [AppointmentController::class, "show"])->name("appointments.show");
    Route::get("/appointments/{appointment}/review", [AppointmentController::class, "review"])->name("appointments.review");
    Route::post("/appointments/{appointment}/cancel", [AppointmentController::class, "cancel"])->name("appointments.cancel");
    Route::post("/appointments/{appointment}/approve", [AppointmentController::class, "approve"])->name("appointments.approve");
    Route::post("/appointments/{appointment}/reject", [AppointmentController::class, "reject"])->name("appointments.reject");
    
    // Routes pour les consultations
    // Placer d'abord les routes statiques pour éviter la capture par "/consultations/{consultation}"
    Route::get("/consultations/patient-index", [ConsultationController::class, "patientIndex"])->name("consultations.patient-index");
    Route::get("/consultations/specialist-index", [ConsultationController::class, "specialistIndex"])->name("consultations.specialist-index");
    Route::get("/consultations/in-progress", [ConsultationController::class, "inProgress"])->name("consultations.in-progress");
    Route::get("/consultations/completed", [ConsultationController::class, "completedConsultations"])->name("consultations.completed");

    Route::get("/consultations", [ConsultationController::class, "index"])->name("consultations.index");
    Route::post("/consultations", [ConsultationController::class, "store"])->name("consultations.store");
    Route::get("/consultations/create", [ConsultationController::class, "create"])->name("consultations.create");
    Route::get("/consultations/{consultation}", [ConsultationController::class, "show"])->name("consultations.show");
    Route::get("/consultations/{consultation}/edit", [ConsultationController::class, "edit"])->name("consultations.edit");
    Route::put("/consultations/{consultation}", [ConsultationController::class, "update"])->name("consultations.update");
    Route::get("/consultations/patient-show/{consultation}", [ConsultationController::class, "patientShow"])->name("consultations.patient-show");
    Route::get("/consultations/specialist-show/{consultation}", [ConsultationController::class, "specialistShow"])->name("consultations.specialist-show");
    Route::put("/consultations/specialist-update/{consultation}", [ConsultationController::class, "specialistUpdate"])->name("consultations.specialist-update");
    Route::post("/consultations/specialist-auto-save/{consultation}", [ConsultationController::class, "specialistAutoSave"])->name("consultations.specialist-auto-save");
    Route::post("/consultations/{consultation}/complete", [ConsultationController::class, "complete"])->name("consultations.complete");
    Route::get("/consultations/{consultation}/add-examinations", [ConsultationController::class, "addExaminations"])->name("consultations.add-examinations");
    Route::post("/consultations/{consultation}/store-examinations", [ConsultationController::class, "storeExaminations"])->name("consultations.store-examinations");
    
    // Routes pour les prescriptions
    // IMPORTANT: placer les routes "patient-*" avant la route dynamique "/prescriptions/{prescription}"
    Route::get("/prescriptions/patient-index", [PrescriptionController::class, "patientIndex"])->name("prescriptions.patient-index");
    Route::get("/prescriptions/patient-show/{prescription}", [PrescriptionController::class, "patientShow"])->name("prescriptions.patient-show");
    Route::get("/prescriptions/{prescription}/patient-pdf", [PrescriptionController::class, "downloadPdf"])->name("prescriptions.patient-pdf");

    Route::get("/prescriptions", [PrescriptionController::class, "index"])->name("prescriptions.index");
    Route::post("/prescriptions", [PrescriptionController::class, "store"])->name("prescriptions.store");
    Route::get("/prescriptions/create", [PrescriptionController::class, "create"])->name("prescriptions.create");
    Route::get("/prescriptions/{prescription}", [PrescriptionController::class, "show"])->name("prescriptions.show");
    Route::get("/prescriptions/{prescription}/edit", [PrescriptionController::class, "edit"])->name("prescriptions.edit");
    Route::put("/prescriptions/{prescription}", [PrescriptionController::class, "update"])->name("prescriptions.update");
    Route::post("/prescriptions/{prescription}/send", [PrescriptionController::class, "sendToPatient"])->name("prescriptions.send");
    Route::post("/prescriptions/{prescription}/cancel", [PrescriptionController::class, "cancel"])->name("prescriptions.cancel");
    Route::get("/prescriptions/specialist-create", [PrescriptionController::class, "specialistCreate"])->name("prescriptions.specialist-create");
    Route::get("/prescriptions/{prescription}/pdf", [PrescriptionController::class, "downloadPdf"])->name("prescriptions.pdf");
    
    // Routes pour les examens
    Route::get("/examinations", [ExaminationController::class, "index"])->name("examinations.index");
    Route::post("/examinations", [ExaminationController::class, "store"])->name("examinations.store");
    Route::get("/examinations/create", [ExaminationController::class, "create"])->name("examinations.create");
    Route::get("/examinations/patient-index", [ExaminationController::class, "patientIndex"])->name("examinations.patient-index");
    Route::get("/examinations/patient-show/{examination}", [ExaminationController::class, "patientShow"])->name("examinations.patient-show");
    Route::get("/examinations/doctor-index", [ExaminationController::class, "doctorIndex"])->name("examinations.doctor-index");
    Route::get("/examinations/doctor-show/{examination}", [ExaminationController::class, "doctorShow"])->name("examinations.doctor-show");
    Route::get("/examinations/laborantin-index", [ExaminationController::class, "laborantinIndex"])->name("examinations.laborantin-index");
    Route::get("/examinations/laborantin-show/{examination}", [ExaminationController::class, "laborantinShow"])->name("examinations.laborantin-show");
    Route::get("/examinations/laborantin-completed", [ExaminationController::class, "laborantinCompletedExaminations"])->name("examinations.laborantin-completed");
    Route::get("/examinations/pending", [ExaminationController::class, "pendingExaminations"])->name("examinations.pending");
    Route::get("/examinations/completed", [ExaminationController::class, "completedExaminations"])->name("examinations.completed");
    Route::get("/examinations/{examination}", [ExaminationController::class, "show"])->name("examinations.show");
    Route::get("/examinations/{examination}/edit", [ExaminationController::class, "edit"])->name("examinations.edit");
    Route::put("/examinations/{examination}", [ExaminationController::class, "update"])->name("examinations.update");
    Route::get("/examinations/{examination}/take", [ExaminationController::class, "takeExamination"])->name("examinations.take");
    Route::post("/examinations/{examination}/assign-to-me", [ExaminationController::class, "assignToMe"])->name("examinations.assign-to-me");
    Route::post("/examinations/{examination}/complete", [ExaminationController::class, "complete"])->name("examinations.complete");
    
    // Routes pour les notifications
    Route::get("/notifications", [NotificationController::class, "index"])->name("notifications.index");
    
    // Routes pour les notifications du patient
    Route::get("/patient/notifications", [PatientNotificationController::class, "index"])->name("patient.notifications.index");
    Route::post("/patient/notifications/{notification}/read", [PatientNotificationController::class, "markAsRead"])->name("patient.notifications.read");
    Route::get("/patient/notifications/{notification}/read-and-redirect", [PatientNotificationController::class, "readAndRedirect"])->name("patient.notifications.read-and-redirect");
    Route::post("/patient/notifications/mark-all-read", [PatientNotificationController::class, "markAllAsRead"])->name("patient.notifications.mark-all-read");
    Route::delete("/patient/notifications/{notification}", [PatientNotificationController::class, "destroy"])->name("patient.notifications.destroy");
    Route::get("/patient/notifications/unread-count", [PatientNotificationController::class, "getUnreadCount"])->name("patient.notifications.unread-count");
    
    // Routes pour les notifications du médecin généraliste
    Route::get("/doctor/notifications", [DoctorNotificationController::class, "index"])->name("doctor.notifications.index");
    Route::post("/doctor/notifications/{notification}/read", [DoctorNotificationController::class, "markAsRead"])->name("doctor.notifications.read");
    Route::get("/doctor/notifications/{notification}/read-and-redirect", [DoctorNotificationController::class, "readAndRedirect"])->name("doctor.notifications.read-and-redirect");
    Route::post("/doctor/notifications/mark-all-read", [DoctorNotificationController::class, "markAllAsRead"])->name("doctor.notifications.mark-all-read");
    Route::delete("/doctor/notifications/{notification}", [DoctorNotificationController::class, "destroy"])->name("doctor.notifications.destroy");
    Route::get("/doctor/notifications/unread-count", [DoctorNotificationController::class, "getUnreadCount"])->name("doctor.notifications.unread-count");
    
    // Routes pour les notifications du spécialiste
    Route::get("/specialist/notifications", [SpecialistNotificationController::class, "index"])->name("specialist.notifications.index");
    Route::post("/specialist/notifications/{notification}/read", [SpecialistNotificationController::class, "markAsRead"])->name("specialist.notifications.read");
    Route::get("/specialist/notifications/{notification}/read-and-redirect", [SpecialistNotificationController::class, "readAndRedirect"])->name("specialist.notifications.read-and-redirect");
    Route::post("/specialist/notifications/mark-all-read", [SpecialistNotificationController::class, "markAllAsRead"])->name("specialist.notifications.mark-all-read");
    Route::delete("/specialist/notifications/{notification}", [SpecialistNotificationController::class, "destroy"])->name("specialist.notifications.destroy");
    Route::get("/specialist/notifications/unread-count", [SpecialistNotificationController::class, "getUnreadCount"])->name("specialist.notifications.unread-count");
    
    // Routes pour les notifications de la secrétaire
    Route::get("/secretaire/notifications", [SecretaryNotificationController::class, "index"])->name("secretaire.notifications.index");
    Route::post("/secretaire/notifications/{notification}/read", [SecretaryNotificationController::class, "markAsRead"])->name("secretaire.notifications.read");
    Route::get("/secretaire/notifications/{notification}/read-and-redirect", [SecretaryNotificationController::class, "readAndRedirect"])->name("secretaire.notifications.read-and-redirect");
    Route::post("/secretaire/notifications/mark-all-read", [SecretaryNotificationController::class, "markAllAsRead"])->name("secretaire.notifications.mark-all-read");
    Route::delete("/secretaire/notifications/{notification}", [SecretaryNotificationController::class, "destroy"])->name("secretaire.notifications.destroy");
    Route::get("/secretaire/notifications/unread-count", [SecretaryNotificationController::class, "getUnreadCount"])->name("secretaire.notifications.unread-count");
    
    // Routes pour les patients
    Route::get("/patients", [PatientController::class, "index"])->name("patients.index");
    Route::get("/patients/create", [PatientController::class, "create"])->name("patients.create");
    Route::post("/patients", [PatientController::class, "store"])->name("patients.store");
    Route::get("/patients/{patient}", [PatientController::class, "show"])->name("patients.show");
    Route::get("/patients/{patient}/edit", [PatientController::class, "edit"])->name("patients.edit");
    Route::put("/patients/{patient}", [PatientController::class, "update"])->name("patients.update");
    Route::delete("/patients/{patient}", [PatientController::class, "destroy"])->name("patients.destroy");
    
    // Routes pour la secrétaire
    Route::prefix('secretaire')->middleware(['auth', 'role:secretaire'])->group(function () {
        Route::get('/', [SecretaireController::class, 'index'])->name('secretaire.dashboard');
        Route::get('/appointments', [SecretaireController::class, 'appointments'])->name('secretaire.appointments.index');
        Route::get('/appointments/{appointment}', [SecretaireController::class, 'showAppointment'])->name('secretaire.appointments.show');
        Route::post('/appointments/{appointment}/approve', [SecretaireController::class, 'approveAppointment'])->name('secretaire.appointments.approve');
        Route::post('/appointments/{appointment}/reject', [SecretaireController::class, 'rejectAppointment'])->name('secretaire.appointments.reject');
        Route::get('/doctors', [SecretaireController::class, 'doctors'])->name('secretaire.doctors.index');
        Route::get('/doctors/{doctor}', [SecretaireController::class, 'showDoctor'])->name('secretaire.doctors.show');
        Route::get('/patients', [SecretaireController::class, 'patients'])->name('secretaire.patients.index');
        Route::get('/patients/{patient}', [SecretaireController::class, 'showPatient'])->name('secretaire.patients.show');
        Route::get('/statistics', [SecretaireController::class, 'statistics'])->name('secretaire.statistics.index');
        Route::get('/today-appointments', [SecretaireController::class, 'todayAppointments'])->name('secretaire.today-appointments.index');
    });
    
    // Routes pour le laborantin
    Route::prefix('laborantin')->middleware(['auth', 'role:laborantin'])->group(function () {
        Route::get('/', [LaborantinController::class, 'index'])->name('laborantin.dashboard');
    });
    
    // Routes pour mes patients (médecins)
    Route::get("/my-patients", [MyPatientsController::class, "index"])->name("my-patients.index");
    Route::get("/my-patients/{patient}", [MyPatientsController::class, "show"])->name("my-patients.show");
    Route::get("/my-patients/{patient}/appointment-details/{appointment}", [MyPatientsController::class, "appointmentDetails"])->name("my-patients.appointment-details");
    
    // Routes pour les demandes de modification
    Route::get("/modification-requests", [ModificationRequestController::class, "index"])->name("modification-requests.index");
    Route::get("/modification-requests/create/{medicalRecord}", [ModificationRequestController::class, "create"])->name("modification-requests.create");
    Route::post("/modification-requests/{medicalRecord}", [ModificationRequestController::class, "store"])->name("modification-requests.store");
    Route::get("/modification-requests/doctor-index", [ModificationRequestController::class, "doctorIndex"])->name("modification-requests.doctor-index");
    Route::get("/modification-requests/doctor-show/{modificationRequest}", [ModificationRequestController::class, "doctorShow"])->name("modification-requests.doctor-show");
    Route::get("/modification-requests/patient-index", [ModificationRequestController::class, "patientIndex"])->name("modification-requests.patient-index");
    Route::get("/modification-requests/patient-show/{modificationRequest}", [ModificationRequestController::class, "patientShow"])->name("modification-requests.patient-show");
    Route::get("/modification-requests/edit-medical-record/{modificationRequest}", [ModificationRequestController::class, "editMedicalRecord"])->name("modification-requests.edit-medical-record");
    Route::get("/modification-requests/{modificationRequest}", [ModificationRequestController::class, "show"])->name("modification-requests.show");
    Route::get("/modification-requests/{modificationRequest}/edit", [ModificationRequestController::class, "edit"])->name("modification-requests.edit");
    Route::put("/modification-requests/{modificationRequest}", [ModificationRequestController::class, "update"])->name("modification-requests.update");
    Route::delete("/modification-requests/{modificationRequest}", [ModificationRequestController::class, "destroy"])->name("modification-requests.destroy");
    
    // Routes pour les hospitalisations
    Route::get("/hospitalizations", [HospitalizationController::class, "index"])->name("hospitalizations.index");
    Route::get("/hospitalizations/create/{medicalRecord}", [HospitalizationController::class, "create"])->name("hospitalizations.create");
    Route::post("/hospitalizations/{medicalRecord}", [HospitalizationController::class, "store"])->name("hospitalizations.store");
    Route::get("/hospitalizations/{hospitalization}", [HospitalizationController::class, "show"])->name("hospitalizations.show");
    Route::get("/hospitalizations/{hospitalization}/edit", [HospitalizationController::class, "edit"])->name("hospitalizations.edit");
    Route::put("/hospitalizations/{hospitalization}", [HospitalizationController::class, "update"])->name("hospitalizations.update");
    Route::delete("/hospitalizations/{hospitalization}", [HospitalizationController::class, "destroy"])->name("hospitalizations.destroy");
    Route::post("/hospitalizations/{hospitalization}/discharge", [HospitalizationController::class, "discharge"])->name("hospitalizations.discharge");
    Route::post("/hospitalizations/{hospitalization}/transfer", [HospitalizationController::class, "transfer"])->name("hospitalizations.transfer");
    
    // Routes pour le système MediCare
    Route::get("/medicare-system", [MediCareSystemController::class, "index"])->name("medicare-system.index");
    Route::get("/medicare-system/{medicalRecord}", [MediCareSystemController::class, "show"])->name("medicare-system.show");
    Route::get("/medicare-system/{medicalRecord}/edit", [MediCareSystemController::class, "edit"])->name("medicare-system.edit");
    Route::put("/medicare-system/{medicalRecord}", [MediCareSystemController::class, "update"])->name("medicare-system.update");
    Route::get("/medicare-system/{medicalRecord}/pdf", [MediCareSystemController::class, "downloadPdf"])->name("medicare-system.pdf");
    Route::get("/medicare-system/{medicalRecord}/print", [MediCareSystemController::class, "print"])->name("medicare-system.print");
});

// Route de test FINALE pour la programmation de rendez-vous
Route::post("/test-appointment-final/{request}", function (Request $request, $requestId) {
    try {
        $medicalRecordRequest = \App\Models\MedicalRecordRequest::find($requestId);
        if (!$medicalRecordRequest) {
            return response()->json(["success" => false, "error" => "Demande non trouvée"], 404);
        }
        
        $doctor = \App\Models\User::find($medicalRecordRequest->assigned_doctor_id);
        auth()->login($doctor);
        
        $validated = $request->validate([
            "appointment_date" => "required|date|after:today",
            "appointment_time" => "required|date_format:H:i",
            "notes" => "nullable|string|max:1000",
        ]);
        
        $medicalRecordRequest->update([
            "appointment_date" => $validated["appointment_date"],
            "appointment_time" => $validated["appointment_time"],
            "status" => "approved",
            "notes" => $validated["notes"] ?? $medicalRecordRequest->notes,
        ]);
        
        return response()->json([
            "success" => true,
            "message" => "Rendez-vous programmé avec succès !",
            "appointment_date" => $medicalRecordRequest->appointment_date,
            "appointment_time" => $medicalRecordRequest->appointment_time,
            "status" => $medicalRecordRequest->status
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            "success" => false,
            "error" => "Erreur: " . $e->getMessage()
        ], 500);
    }
})->name("test.appointment.final");

// Route de test pour afficher le formulaire
Route::get("/test-appointment", function () {
    return view("test-appointment");
})->name("test.appointment.page");

