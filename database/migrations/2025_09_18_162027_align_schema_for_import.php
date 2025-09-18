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
        // Align consultations table
        Schema::table('consultations', function (Blueprint $table) {
            if (!Schema::hasColumn('consultations', 'appointment_id')) {
                $table->unsignedBigInteger('appointment_id')->nullable()->index()->after('id');
            }
            if (!Schema::hasColumn('consultations', 'patient_id')) {
                $table->unsignedBigInteger('patient_id')->nullable()->index()->after('appointment_id');
            }
            if (!Schema::hasColumn('consultations', 'doctor_id')) {
                $table->unsignedBigInteger('doctor_id')->nullable()->index()->after('patient_id');
            }
            if (!Schema::hasColumn('consultations', 'status')) {
                $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled')->after('doctor_id');
            }
            if (!Schema::hasColumn('consultations', 'diagnosis')) {
                $table->text('diagnosis')->nullable()->after('status');
            }
            if (!Schema::hasColumn('consultations', 'symptoms')) {
                $table->text('symptoms')->nullable()->after('diagnosis');
            }
            if (!Schema::hasColumn('consultations', 'treatment_plan')) {
                $table->text('treatment_plan')->nullable()->after('symptoms');
            }
            if (!Schema::hasColumn('consultations', 'notes')) {
                $table->text('notes')->nullable()->after('treatment_plan');
            }
            if (!Schema::hasColumn('consultations', 'consultation_date')) {
                $table->date('consultation_date')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('consultations', 'consultation_time')) {
                $table->time('consultation_time')->nullable()->after('consultation_date');
            }
            if (!Schema::hasColumn('consultations', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('consultation_time');
            }
        });

        // Align examinations table
        Schema::table('examinations', function (Blueprint $table) {
            if (!Schema::hasColumn('examinations', 'consultation_id')) {
                $table->unsignedBigInteger('consultation_id')->nullable()->index()->after('id');
            }
            if (!Schema::hasColumn('examinations', 'doctor_id')) {
                $table->unsignedBigInteger('doctor_id')->nullable()->index()->after('consultation_id');
            }
            if (!Schema::hasColumn('examinations', 'laborantin_id')) {
                $table->unsignedBigInteger('laborantin_id')->nullable()->index()->after('doctor_id');
            }
            if (!Schema::hasColumn('examinations', 'examination_name')) {
                $table->string('examination_name')->nullable()->after('laborantin_id');
            }
            if (!Schema::hasColumn('examinations', 'examination_type')) {
                $table->string('examination_type')->nullable()->after('examination_name');
            }
            if (!Schema::hasColumn('examinations', 'description')) {
                $table->text('description')->nullable()->after('examination_type');
            }
            if (!Schema::hasColumn('examinations', 'status')) {
                $table->enum('status', ['requested', 'in_progress', 'completed', 'cancelled'])->default('requested')->after('description');
            }
            if (!Schema::hasColumn('examinations', 'result')) {
                $table->string('result')->nullable()->after('status');
            }
            if (!Schema::hasColumn('examinations', 'result_notes')) {
                $table->text('result_notes')->nullable()->after('result');
            }
            if (!Schema::hasColumn('examinations', 'requested_at')) {
                $table->timestamp('requested_at')->nullable()->after('result_notes');
            }
            if (!Schema::hasColumn('examinations', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('requested_at');
            }
        });

        // Align medical_records table
        Schema::table('medical_records', function (Blueprint $table) {
            if (!Schema::hasColumn('medical_records', 'patient_id')) {
                $table->unsignedBigInteger('patient_id')->index()->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            foreach (['appointment_id','patient_id','doctor_id','status','diagnosis','symptoms','treatment_plan','notes','consultation_date','consultation_time','completed_at'] as $col) {
                if (Schema::hasColumn('consultations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('examinations', function (Blueprint $table) {
            foreach (['consultation_id','doctor_id','laborantin_id','examination_name','examination_type','description','status','result','result_notes','requested_at','completed_at'] as $col) {
                if (Schema::hasColumn('examinations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('medical_records', function (Blueprint $table) {
            if (Schema::hasColumn('medical_records', 'patient_id')) {
                $table->dropColumn('patient_id');
            }
        });
    }
};
