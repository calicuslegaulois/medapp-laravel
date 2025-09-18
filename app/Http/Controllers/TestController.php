<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModificationRequest;

class TestController extends Controller
{
    public function test()
    {
        return response()->json(['message' => 'Test controller works!']);
    }
    
    public function testModificationRequests()
    {
        try {
            $requests = ModificationRequest::where('assigned_doctor_id', auth()->id())
                ->with(['medicalRecord', 'patient'])
                ->orderBy('created_at', 'desc')
                ->get();
                
            return response()->json([
                'message' => 'ModificationRequest controller works!',
                'count' => $requests->count(),
                'requests' => $requests
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }
    
    public function testDoctorIndex()
    {
        try {
            // Test exactement la même logique que ModificationRequestController@doctorIndex
            $requests = ModificationRequest::where('assigned_doctor_id', auth()->id())
                ->with(['medicalRecord', 'patient'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'message' => 'doctorIndex method works!',
                'count' => $requests->count(),
                'user_id' => auth()->id(),
                'requests' => $requests
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
    
    public function testControllerInstantiation()
    {
        try {
            // Test si le contrôleur peut être instancié
            $controller = new \App\Http\Controllers\ModificationRequestController();
            return response()->json([
                'message' => 'ModificationRequestController can be instantiated!',
                'controller_class' => get_class($controller)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}
