@extends('layouts.app')

@section('title', 'Mes Notifications - Spécialiste')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-bell me-2"></i>
                    Mes Notifications
                </h1>
                <div class="page-actions">
                    <form method="POST" action="{{ route('specialist.notifications.mark-all-read') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check-double me-2"></i>
                            Tout marquer comme lu
                        </button>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="notifications-container">
                @if($notifications->count() > 0)
                    @foreach($notifications as $notification)
                        <div class="notification-card {{ $notification->isRead() ? 'read' : 'unread' }}" 
                             data-notification-id="{{ $notification->id }}">
                            <div class="notification-icon">
                                {!! $notification->icon !!}
                            </div>
                            
                            <div class="notification-content">
                                <div class="notification-header">
                                    <h5 class="notification-title">{{ $notification->title }}</h5>
                                    <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                                </div>
                                
                                <p class="notification-message">{{ $notification->message }}</p>
                                
                                @if($notification->action_url)
                                    <div class="notification-actions">
                                        <a href="{{ route('specialist.notifications.read-and-redirect', $notification) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>
                                            Voir les détails
                                        </a>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="notification-actions-menu">
                                @if(!$notification->isRead())
                                    <form method="POST" action="{{ route('specialist.notifications.read', $notification) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm" title="Marquer comme lu">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                <form method="POST" action="{{ route('specialist.notifications.destroy', $notification) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')"
                                            title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                    
                    <div class="pagination-container">
                        {{ $notifications->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-bell-slash"></i>
                        </div>
                        <h3>Aucune notification</h3>
                        <p>Vous n'avez pas encore de notifications. Elles apparaîtront ici dès que vous aurez des activités dans votre espace spécialiste.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.notifications-container {
    max-width: 800px;
    margin: 0 auto;
}

.notification-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-left: 4px solid #e2e8f0;
    transition: all 0.3s ease;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.notification-card.unread {
    border-left-color: #8b5cf6;
    background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.15);
}

.notification-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.notification-icon {
    font-size: 2rem;
    flex-shrink: 0;
    margin-top: 0.25rem;
}

.notification-content {
    flex: 1;
}

.notification-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.5rem;
}

.notification-title {
    margin: 0;
    font-weight: 600;
    color: #1e293b;
}

.notification-time {
    font-size: 0.875rem;
    color: #64748b;
    white-space: nowrap;
}

.notification-message {
    color: #475569;
    margin-bottom: 1rem;
    line-height: 1.6;
}

.notification-actions {
    margin-top: 1rem;
}

.notification-actions-menu {
    display: flex;
    gap: 0.5rem;
    flex-shrink: 0;
}

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
}

.empty-state-icon {
    font-size: 4rem;
    color: #cbd5e1;
    margin-bottom: 1rem;
}

.empty-state h3 {
    color: #64748b;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #94a3b8;
    max-width: 400px;
    margin: 0 auto;
}

.pagination-container {
    margin-top: 2rem;
    text-align: center;
}

@media (max-width: 768px) {
    .notification-card {
        flex-direction: column;
        gap: 1rem;
    }
    
    .notification-header {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .notification-actions-menu {
        align-self: flex-end;
    }
}
</style>
@endsection 