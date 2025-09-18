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
        Schema::table('appointments', function (Blueprint $table) {
            // Vérifier si les colonnes existent déjà avant de les ajouter
            if (!Schema::hasColumn('appointments', 'patient_id')) {
                $table->unsignedBigInteger('patient_id');
                $table->foreign('patient_id')->references('id')->on('users')->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('appointments', 'doctor_id')) {
                $table->unsignedBigInteger('doctor_id')->nullable();
                $table->foreign('doctor_id')->references('id')->on('users')->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('appointments', 'appointment_type')) {
                $table->enum('appointment_type', ['general', 'specialist', 'emergency'])->default('general');
            }
            
            if (!Schema::hasColumn('appointments', 'specialty')) {
                $table->string('specialty')->nullable();
            }
            
            if (!Schema::hasColumn('appointments', 'appointment_date')) {
                $table->date('appointment_date');
            }
            
            if (!Schema::hasColumn('appointments', 'appointment_time')) {
                $table->time('appointment_time');
            }
            
            if (!Schema::hasColumn('appointments', 'status')) {
                $table->enum('status', ['pending', 'approved', 'rejected', 'completed', 'cancelled'])->default('pending');
            }
            
            if (!Schema::hasColumn('appointments', 'reason')) {
                $table->text('reason')->nullable();
            }
            
            if (!Schema::hasColumn('appointments', 'notes')) {
                $table->text('notes')->nullable();
            }
            
            if (!Schema::hasColumn('appointments', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
            
            if (!Schema::hasColumn('appointments', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
            $table->dropForeign(['doctor_id']);
            $table->dropColumn([
                'patient_id',
                'doctor_id',
                'appointment_type',
                'specialty',
                'appointment_date',
                'appointment_time',
                'status',
                'reason',
                'notes',
                'rejection_reason'
            ]);
        });
    }
};
