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
        // Switch enum to a flexible string to avoid data truncation on import
        // Using raw SQL to avoid requiring doctrine/dbal for column modification
        $connection = config('database.default');
        $driver = config("database.connections.$connection.driver");

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE `medical_records` MODIFY `economic_status` VARCHAR(50) NULL");
        } else {
            // Fallback for other drivers: attempt schema change if supported
            Schema::table('medical_records', function (Blueprint $table) {
                if (Schema::hasColumn('medical_records', 'economic_status')) {
                    // This may not work for all drivers without DBAL, but keeps intent clear
                    $table->string('economic_status', 50)->nullable()->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to the previous enum definition used earlier if needed
        $connection = config('database.default');
        $driver = config("database.connections.$connection.driver");

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE `medical_records` MODIFY `economic_status` ENUM('faible','moyen','élevé') NULL");
        } else {
            Schema::table('medical_records', function (Blueprint $table) {
                if (Schema::hasColumn('medical_records', 'economic_status')) {
                    $table->enum('economic_status', ['faible','moyen','élevé'])->nullable()->change();
                }
            });
        }
    }
};


