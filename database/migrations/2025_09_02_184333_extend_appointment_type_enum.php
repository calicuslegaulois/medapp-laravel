<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // SQLite ne supporte pas ALTER TABLE pour modifier les ENUM
        // Nous devons recréer la table
        Schema::table('appointments', function (Blueprint $table) {
            // Supprimer la contrainte existante
            $table->dropColumn('appointment_type');
        });
        
        Schema::table('appointments', function (Blueprint $table) {
            // Recréer avec les nouvelles valeurs
            $table->enum('appointment_type', ['general', 'specialist', 'emergency', 'medical_record_creation'])->default('general');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('appointment_type');
        });
        
        Schema::table('appointments', function (Blueprint $table) {
            $table->enum('appointment_type', ['general', 'specialist', 'emergency'])->default('general');
        });
    }
};
