<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifications - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
        }
        .header { 
            background: #17a2b8; 
            color: white; 
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .container { max-width: 800px; margin: 0 auto; padding: 0 20px; }
        .nav { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.5rem; font-weight: bold; }
        .user-info { display: flex; align-items: center; gap: 1rem; }
        .btn { 
            padding: 0.5rem 1rem; 
            border-radius: 5px; 
            text-decoration: none; 
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        .btn-secondary { background: rgba(255,255,255,0.2); color: white; }
        .btn-secondary:hover { background: rgba(255,255,255,0.3); }
        
        .main-content { padding: 2rem 0; }
        .page-header { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .notifications-list {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .notification-item {
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            transition: background-color 0.3s ease;
            cursor: pointer;
        }
        
        .notification-item:hover {
            background-color: #f8f9fa;
        }
        
        .notification-item:last-child {
            border-bottom: none;
        }
        
        .notification-item.unread {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
        }
        
        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.5rem;
        }
        
        .notification-icon {
            font-size: 1.5rem;
            margin-right: 1rem;
        }
        
        .notification-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.25rem;
        }
        
        .notification-time {
            font-size: 0.8rem;
            color: #666;
        }
        
        .notification-message {
            color: #666;
            line-height: 1.4;
        }
        
        .notification-actions {
            margin-top: 1rem;
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: #2196f3;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .btn-primary:hover {
            background: #1976d2;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .empty-state .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .mark-all-read {
            background: #28a745;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        .mark-all-read:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">🔔 MediCare - Notifications</div>
                <div class="user-info">
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Déconnexion</button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1>🔔 Mes Notifications</h1>
                <p>Restez informé de vos dernières activités médicales</p>
                
                @if($notifications->where('is_read', false)->count() > 0)
                <a href="#" onclick="markAllAsRead()" class="mark-all-read">
                    Marquer toutes comme lues
                </a>
                @endif
            </div>

            <div class="notifications-list">
                @if($notifications->count() > 0)
                    @foreach($notifications as $notification)
                    <div class="notification-item {{ $notification->is_read ? '' : 'unread' }}" 
                         data-notification-id="{{ $notification->id }}">
                        <div class="notification-header">
                            <div style="display: flex; align-items: flex-start; flex: 1;">
                                <div class="notification-icon">{{ $notification->icon }}</div>
                                <div style="flex: 1;">
                                    <div class="notification-title">{{ $notification->title }}</div>
                                    <div class="notification-time">{{ $notification->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="notification-message">
                            {{ $notification->message }}
                        </div>
                        
                        @if($notification->action_url)
                        <div class="notification-actions">
                            <a href="{{ $notification->action_url }}" class="btn-primary">
                                Voir les détails
                            </a>
                        </div>
                        @endif
                    </div>
                    @endforeach
                    
                    <div style="padding: 1rem; text-align: center;">
                        {{ $notifications->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <div class="icon">🔔</div>
                        <h3>Aucune notification</h3>
                        <p>Vous n'avez pas encore reçu de notifications.</p>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <script>
        // Marquer une notification comme lue quand on clique dessus
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function() {
                const notificationId = this.dataset.notificationId;
                markAsRead(notificationId);
            });
        });

        function markAsRead(notificationId) {
            fetch(`/notifications/${notificationId}/mark-as-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Retirer la classe unread
                    const notification = document.querySelector(`[data-notification-id="${notificationId}"]`);
                    if (notification) {
                        notification.classList.remove('unread');
                        notification.style.backgroundColor = 'white'; // Changer en blanc
                    }
                    
                    // Mettre à jour le compteur global
                    updateNotificationCount(data.unread_count);
                    
                    // Mettre à jour le bouton "Marquer toutes comme lues"
                    updateMarkAllButton();
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
        }

        function markAllAsRead() {
            fetch('/notifications/mark-all-as-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Retirer la classe unread de toutes les notifications
                    document.querySelectorAll('.notification-item.unread').forEach(item => {
                        item.classList.remove('unread');
                        item.style.backgroundColor = 'white'; // Changer en blanc
                    });
                    
                    // Mettre à jour le compteur global
                    updateNotificationCount(0);
                    
                    // Masquer le bouton "Marquer toutes comme lues"
                    const markAllButton = document.querySelector('.mark-all-read');
                    if (markAllButton) {
                        markAllButton.style.display = 'none';
                    }
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
        }

        function updateNotificationCount(count) {
            // Mettre à jour le compteur dans le header si il existe
            const counter = document.querySelector('.notification-counter');
            if (counter) {
                counter.textContent = count;
                if (count === 0) {
                    counter.style.display = 'none';
                } else {
                    counter.style.display = 'flex';
                }
            }
        }

        function updateMarkAllButton() {
            const unreadCount = document.querySelectorAll('.notification-item.unread').length;
            const markAllButton = document.querySelector('.mark-all-read');
            
            if (markAllButton) {
                if (unreadCount === 0) {
                    markAllButton.style.display = 'none';
                } else {
                    markAllButton.textContent = `Marquer toutes comme lues (${unreadCount})`;
                }
            }
        }

        // Initialiser le bouton "Marquer toutes comme lues"
        document.addEventListener('DOMContentLoaded', function() {
            updateMarkAllButton();
        });
    </script>
</body>
</html> 