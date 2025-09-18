<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Afficher la liste des notifications
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès non autorisé.');
        }
        
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('notifications.index', compact('notifications'));
    }
    
    /**
     * Marquer une notification comme lue
     */
    public function markAsRead(Request $request, $notificationId = null): JsonResponse
    {
        $user = Auth::user();
        
        // Si notificationId est dans l'URL (route avec paramètre)
        if (!$notificationId) {
            $notificationId = $request->input('notification_id');
        }
        
        if (!$notificationId) {
            return response()->json(['success' => false, 'message' => 'ID de notification manquant']);
        }
        
        $notification = Notification::where('id', $notificationId)
            ->where('user_id', $user->id)
            ->first();
            
        if (!$notification) {
            return response()->json(['success' => false, 'message' => 'Notification non trouvée']);
        }
        
        $notification->update(['is_read' => true]);
        
        // Retourner le nouveau nombre de notifications non lues
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
            
        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'message' => 'Notification marquée comme lue'
        ]);
    }
    
    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead(): JsonResponse
    {
        $user = Auth::user();
        
        Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
            
        return response()->json([
            'success' => true,
            'unread_count' => 0,
            'message' => 'Toutes les notifications ont été marquées comme lues'
        ]);
    }
    
    /**
     * Obtenir le nombre de notifications non lues
     */
    public function getUnreadCount(): JsonResponse
    {
        $user = Auth::user();
        
        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
            
        return response()->json(['unread_count' => $unreadCount]);
    }
}
