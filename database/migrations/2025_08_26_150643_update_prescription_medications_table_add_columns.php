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
        Schema::table('prescription_medications', function (Blueprint $table) {
            $table->foreignId('prescription_id')->constrained('prescriptions')->onDelete('cascade');
            $table->string('medication_name');
            $table->string('dosage');
            $table->string('frequency');
            $table->string('duration');
            $table->text('instructions')->nullable();
            $table->integer('quantity');
            $table->string('unit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescription_medications', function (Blueprint $table) {
            $table->dropForeign(['prescription_id']);
            $table->dropColumn([
                'prescription_id',
                'medication_name',
                'dosage',
                'frequency',
                'duration',
                'instructions',
                'quantity',
                'unit'
            ]);
        });
    }
};
