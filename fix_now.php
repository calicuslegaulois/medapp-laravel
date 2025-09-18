<?php
require_once 'vendor/autoload.php';
 = require_once 'bootstrap/app.php';
->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
echo '=== CORRECTION IMMÉDIATE ===';
try {
     = App\Models\MedicalRecordRequest::find(4);
    if (!) { echo 'Demande non trouvée'; exit; }
     = App\Models\User::find(->assigned_doctor_id);
    auth()->login();
    ->update(['appointment_date' => '2025-09-05', 'appointment_time' => '14:00', 'status' => 'approved']);
    echo 'SUCCÈS ! Rendez-vous programmé pour le 05/09/2025 à 14:00';
} catch (Exception ) { echo 'ERREUR: ' . ->getMessage(); }
