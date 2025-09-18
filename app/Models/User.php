<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'role',
        'specialty',
        'address',
        'password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user's full name.
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Get the user's display name.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->role === 'patient' ? $this->full_name : "Dr. {$this->full_name}";
    }

    /**
     * Relation avec les notifications
     */
    public function notifications()
    {
        return $this->hasMany(\App\Models\Notification::class);
    }

    /**
     * Obtenir le nombre de notifications non lues
     */
    public function getUnreadNotificationsCountAttribute(): int
    {
        return $this->notifications()->where('is_read', false)->count();
    }

    /**
     * Check if user is a patient.
     */
    public function isPatient(): bool
    {
        return $this->role === 'patient';
    }

    /**
     * Check if user is a doctor.
     */
    public function isDoctor(): bool
    {
        return $this->role === 'doctor';
    }

    /**
     * Check if user is a specialist.
     */
    public function isSpecialist(): bool
    {
        return $this->role === 'specialist';
    }

    /**
     * Check if user is a secretary.
     */
    public function isSecretary(): bool
    {
        return $this->role === 'secretaire';
    }

    /**
     * Check if user is a lab technician.
     */
    public function isLabTechnician(): bool
    {
        return $this->role === 'laborantin';
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a medical professional (doctor or specialist).
     */
    public function isMedicalProfessional(): bool
    {
        return in_array($this->role, ['doctor', 'specialist']);
    }

    /**
     * Get the user's medical record.
     */
    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class, 'patient_id');
    }

    /**
     * Get appointments where user is the patient.
     */
    public function patientAppointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    /**
     * Get appointments where user is the doctor.
     */
    public function doctorAppointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    /**
     * Get consultations where user is the patient.
     */
    public function patientConsultations()
    {
        return $this->hasMany(Consultation::class, 'patient_id');
    }

    /**
     * Get consultations where user is the doctor.
     */
    public function doctorConsultations()
    {
        return $this->hasMany(Consultation::class, 'doctor_id');
    }

    /**
     * Get prescriptions where user is the patient.
     */
    public function patientPrescriptions()
    {
        return $this->hasMany(Prescription::class, 'patient_id');
    }

    /**
     * Get prescriptions where user is the doctor.
     */
    public function doctorPrescriptions()
    {
        return $this->hasMany(Prescription::class, 'doctor_id');
    }

    /**
     * Get examinations requested by the user (as doctor).
     */
    public function requestedExaminations()
    {
        return $this->hasMany(Examination::class, 'doctor_id');
    }

    /**
     * Get examinations performed by the user (as laborantin).
     */
    public function performedExaminations()
    {
        return $this->hasMany(Examination::class, 'laborantin_id');
    }

    /**
     * Get modification requests submitted by the user.
     */
    public function modificationRequests()
    {
        return $this->hasMany(ModificationRequest::class, 'patient_id');
    }

    /**
     * Get modification requests reviewed by the user.
     */
    public function reviewedModificationRequests()
    {
        return $this->hasMany(ModificationRequest::class, 'reviewed_by');
    }

    /**
     * Get doctor availabilities.
     */
    public function availabilities()
    {
        return $this->hasMany(DoctorAvailability::class, 'doctor_id');
    }

    /**
     * Get doctor unavailabilities.
     */
    public function unavailabilities()
    {
        return $this->hasMany(DoctorUnavailability::class, 'doctor_id');
    }

    /**
     * Get inventory items managed by the user.
     */
    public function managedInventory()
    {
        return $this->hasMany(Inventory::class, 'managed_by');
    }

    /**
     * Get medical records validated by the user.
     */
    public function validatedMedicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'validated_by');
    }



    /**
     * Get medical records assigned to the user (as doctor).
     */
    public function assignedMedicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'assigned_doctor_id');
    }

    /**
     * Get medical record requests submitted by the user (as patient).
     */
    public function medicalRecordRequests()
    {
        return $this->hasMany(MedicalRecordRequest::class, 'patient_id');
    }

    /**
     * Get medical record requests assigned to the user (as doctor).
     */
    public function assignedMedicalRecordRequests()
    {
        return $this->hasMany(MedicalRecordRequest::class, 'assigned_doctor_id');
    }

    /**
     * Get hospitalizations managed by the user (as doctor).
     */
    public function managedHospitalizations()
    {
        return $this->hasMany(Hospitalization::class, 'doctor_id');
    }

    /**
     * Scope to get only active users.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get users by role.
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope to get medical professionals.
     */
    public function scopeMedicalProfessionals($query)
    {
        return $query->whereIn('role', ['doctor', 'specialist']);
    }

    /**
     * Scope to get patients.
     */
    public function scopePatients($query)
    {
        return $query->where('role', 'patient');
    }
}
