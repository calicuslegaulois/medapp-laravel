<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            // Ajouter les colonnes manquantes si elles n'existent pas
            if (!Schema::hasColumn('medical_records', 'assigned_doctor_id')) {
                $table->foreignId('assigned_doctor_id')->nullable()->constrained('users')->onDelete('set null');
            }
            
            if (!Schema::hasColumn('medical_records', 'status')) {
                $table->enum('status', ['draft', 'submitted', 'under_review', 'approved', 'rejected'])->default('draft');
            }
            
            if (!Schema::hasColumn('medical_records', 'nationality')) {
                $table->string('nationality')->default('Sénégalaise');
            }
            
            if (!Schema::hasColumn('medical_records', 'national_id')) {
                $table->string('national_id')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'profession')) {
                $table->string('profession')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'marital_status')) {
                $table->enum('marital_status', ['célibataire', 'marié', 'divorcé', 'veuf'])->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'emergency_contact_name')) {
                $table->string('emergency_contact_name')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'emergency_contact_relation')) {
                $table->string('emergency_contact_relation')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'emergency_contact_phone')) {
                $table->string('emergency_contact_phone')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'blood_type')) {
                $table->enum('blood_type', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'allergies')) {
                $table->text('allergies')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'medical_history')) {
                $table->text('medical_history')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'surgical_history')) {
                $table->text('surgical_history')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'family_history')) {
                $table->text('family_history')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'current_medications')) {
                $table->text('current_medications')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'vaccinations')) {
                $table->text('vaccinations')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'lifestyle')) {
                $table->text('lifestyle')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'height')) {
                $table->decimal('height', 5, 2)->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'weight')) {
                $table->decimal('weight', 5, 2)->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'bmi')) {
                $table->decimal('bmi', 4, 2)->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'blood_pressure')) {
                $table->string('blood_pressure')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'heart_rate')) {
                $table->integer('heart_rate')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'temperature')) {
                $table->decimal('temperature', 3, 1)->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'respiratory_rate')) {
                $table->integer('respiratory_rate')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'oxygen_saturation')) {
                $table->integer('oxygen_saturation')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'languages_spoken')) {
                $table->text('languages_spoken')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'religion')) {
                $table->string('religion')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'cultural_preferences')) {
                $table->text('cultural_preferences')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'economic_status')) {
                $table->enum('economic_status', ['faible', 'moyen', 'élevé'])->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'social_security_number')) {
                $table->string('social_security_number')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'insurance_provider')) {
                $table->string('insurance_provider')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'reference_health_facility')) {
                $table->string('reference_health_facility')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'doctor_notes')) {
                $table->text('doctor_notes')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable();
            }
            
            if (!Schema::hasColumn('medical_records', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            // Supprimer les colonnes ajoutées
            $columns = [
                'assigned_doctor_id', 'status', 'nationality', 'national_id', 'profession',
                'marital_status', 'emergency_contact_name', 'emergency_contact_relation',
                'emergency_contact_phone', 'blood_type', 'allergies', 'medical_history',
                'surgical_history', 'family_history', 'current_medications', 'vaccinations',
                'lifestyle', 'height', 'weight', 'bmi', 'blood_pressure', 'heart_rate',
                'temperature', 'respiratory_rate', 'oxygen_saturation', 'languages_spoken',
                'religion', 'cultural_preferences', 'economic_status', 'social_security_number',
                'insurance_provider', 'reference_health_facility', 'doctor_notes',
                'rejection_reason', 'submitted_at', 'reviewed_at'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('medical_records', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
