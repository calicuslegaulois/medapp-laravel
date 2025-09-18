<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitalizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medical_record_id')->constrained('medical_records')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
            $table->string('service_name'); // chirurgie, gynécologie, cardiologie, etc.
            $table->date('admission_date');
            $table->date('discharge_date')->nullable();
            $table->text('admission_reason');
            $table->text('diagnosis')->nullable();
            $table->text('treatment_plan')->nullable();
            $table->text('discharge_summary')->nullable();
            $table->enum('status', ['admitted', 'discharged', 'transferred', 'deceased'])->default('admitted');
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index(['medical_record_id', 'admission_date']);
            $table->index(['doctor_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitalizations');
    }
}; 