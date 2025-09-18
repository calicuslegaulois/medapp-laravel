<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecordRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TestAppointmentController extends Controller
{
    /**
     * Afficher la page de test
     */
    public function show(): \Illuminate\View\View
    {
        return view('test-appointment');
    }
    
    /**
     * Programmer le rendez-vous (sans authentification)
     */
    public function store(Request $request, $requestId): JsonResponse
    {
        try {
            // Log pour débogage
            \Log::info('TestAppointmentController - Début de la programmation', [
                'request_id' => $requestId,
                'data' => $request->all()
            ]);
            
            // Vérifier que la demande existe
            $medicalRecordRequest = MedicalRecordRequest::find($requestId);
            
            if (!$medicalRecordRequest) {
                \Log::warning('TestAppointmentController - Demande non trouvée', ['request_id' => $requestId]);
                return response()->json([
                    'success' => false,
                    'error' => 'Demande non trouvée'
                ], 404);
            }
            
            \Log::info('TestAppointmentController - Demande trouvée', [
                'request_id' => $medicalRecordRequest->id,
                'patient' => $medicalRecordRequest->patient->first_name . ' ' . $medicalRecordRequest->patient->last_name,
                'assigned_doctor' => $medicalRecordRequest->assignedDoctor->first_name . ' ' . $medicalRecordRequest->assignedDoctor->last_name
            ]);
            
            // Valider les données
            $validated = $request->validate([
                'appointment_date' => 'required|date|after:today',
                'appointment_time' => 'required|date_format:H:i',
                'notes' => 'nullable|string|max:1000',
            ]);
            
            \Log::info('TestAppointmentController - Validation OK', $validated);
            
            // Mettre à jour la demande
            $medicalRecordRequest->update([
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'status' => 'approved',
                'notes' => $validated['notes'] ?? $medicalRecordRequest->notes,
            ]);
            
            \Log::info('TestAppointmentController - Mise à jour OK', [
                'new_status' => $medicalRecordRequest->status,
                'new_appointment_date' => $medicalRecordRequest->appointment_date,
                'new_appointment_time' => $medicalRecordRequest->appointment_time
            ]);
            
            // Retourner le succès
            return response()->json([
                'success' => true,
                'message' => 'Rendez-vous programmé avec succès',
                'appointment_date' => $medicalRecordRequest->appointment_date,
                'appointment_time' => $medicalRecordRequest->appointment_time,
                'status' => $medicalRecordRequest->status
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('TestAppointmentController - Erreur de validation', [
                'errors' => $e->errors(),
                'message' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Données invalides',
                'details' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            \Log::error('TestAppointmentController - Erreur générale', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Erreur interne du serveur: ' . $e->getMessage()
            ], 500);
        }
    }
} 