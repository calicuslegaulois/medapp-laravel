<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            // Ajout du champ maladies chroniques
            $table->text('chronic_diseases')->nullable()->after('allergies');
            
            // Ajout de l'adresse du contact d'urgence
            $table->string('emergency_contact_address')->nullable()->after('emergency_contact_phone');
            
            // Amélioration de la couverture médicale
            $table->enum('insurance_type', ['CNAM', 'IPM', 'mutuelle_privee', 'sans_couverture', 'autre'])->default('sans_couverture')->after('insurance_provider');
            $table->string('insurance_number')->nullable()->after('insurance_type');
            $table->date('insurance_expiry_date')->nullable()->after('insurance_number');
        });
    }

    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropColumn([
                'chronic_diseases',
                'emergency_contact_address',
                'insurance_type',
                'insurance_number',
                'insurance_expiry_date'
            ]);
        });
    }
}; 