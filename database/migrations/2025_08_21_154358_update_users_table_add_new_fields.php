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
        Schema::table('users', function (Blueprint $table) {
            // Supprimer la colonne name existante
            $table->dropColumn('name');
            
            // Ajouter les nouveaux champs
            $table->string('first_name', 100)->after('id');
            $table->string('last_name', 100)->after('first_name');
            $table->string('phone', 20)->nullable()->after('email');
            $table->date('date_of_birth')->nullable()->after('phone');
            $table->enum('gender', ['M', 'F', 'Autre'])->nullable()->after('date_of_birth');
            $table->enum('role', ['patient', 'doctor', 'specialist', 'secretaire', 'laborantin', 'admin'])->default('patient')->after('gender');
            $table->enum('specialty', [
                'generaliste', 'cardiologue', 'pediatre', 'dermatologue', 'gynecologue', 
                'ophtalmologue', 'psychiatre', 'dentiste', 'neurologue', 'orthopediste', 
                'endocrinologue', 'urologue', 'nephrologue', 'hepato_gastro', 'rhumatologue', 
                'orl', 'oncologue', 'chirurgien', 'anesthesiste', 'allergologue', 
                'infectiologue', 'pneumologue'
            ])->nullable()->after('role');
            $table->text('address')->nullable()->after('specialty');
            $table->boolean('is_active')->default(true)->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Supprimer les nouveaux champs
            $table->dropColumn([
                'first_name', 'last_name', 'phone', 'date_of_birth', 'gender', 
                'role', 'specialty', 'address', 'is_active'
            ]);
            
            // Restaurer la colonne name
            $table->string('name')->after('id');
        });
    }
};
