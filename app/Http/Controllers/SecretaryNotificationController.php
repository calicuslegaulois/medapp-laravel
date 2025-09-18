<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class SecretaryNotificationController extends Controller
{
    /**
     * Afficher toutes les notifications de la secrétaire
     */
    public function index(): View
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications.secretary-index', compact('notifications'));
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead(Notification $notification): RedirectResponse
    {
        // Vérifier que la notification appartient à la secrétaire connectée
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $notification->markAsRead();

        return redirect()->back()->with('success', 'Notification marquée comme lue.');
    }

    /**
     * Marquer une notification comme lue et rediriger vers l'URL d'action
     */
    public function readAndRedirect(Notification $notification): RedirectResponse
    {
        // Vérifier que la notification appartient à la secrétaire connectée
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        // Marquer la notification comme lue
        $notification->markAsRead();

        // Rediriger vers l'URL d'action si elle existe
        if ($notification->action_url) {
            return redirect($notification->action_url);
        }

        // Sinon, rediriger vers la liste des notifications
        return redirect()->route('secretaire.notifications.index')
            ->with('success', 'Notification marquée comme lue.');
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead(): RedirectResponse
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    /**
     * Supprimer une notification
     */
    public function destroy(Notification $notification): RedirectResponse
    {
        // Vérifier que la notification appartient à la secrétaire connectée
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $notification->delete();

        return redirect()->back()->with('success', 'Notification supprimée.');
    }

    /**
     * Obtenir le nombre de notifications non lues (pour AJAX)
     */
    public function getUnreadCount(): \Illuminate\Http\JsonResponse
    {
        $count = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
} 