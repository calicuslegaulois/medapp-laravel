<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des Rendez-vous - Secrétaire</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
        }
        .header { 
            background: #20c997; 
            color: white; 
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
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
            transition: all 0.3s ease;
        }
        .btn-secondary { background: rgba(255,255,255,0.2); color: white; }
        .btn-secondary:hover { background: rgba(255,255,255,0.3); }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        .btn-info { background: #17a2b8; color: white; }
        .btn-info:hover { background: #138496; }
        
        .main-content { padding: 2rem 0; }
        
        .page-header {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 2rem;
            color: #20c997;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: #666;
            font-size: 1.1rem;
        }
        
        .stats-bar {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .stat-item {
            text-align: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #20c997;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #20c997;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .appointments-table {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            background: #20c997;
            color: white;
            padding: 1rem 2rem;
            font-weight: bold;
        }
        
        .appointment-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr auto;
            gap: 1rem;
            padding: 1rem 2rem;
            border-bottom: 1px solid #e9ecef;
            align-items: center;
        }
        
        .appointment-row:hover {
            background: #f8f9fa;
        }
        
        .appointment-row:last-child {
            border-bottom: none;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-align: center;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
        
        .actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
            gap: 0.5rem;
        }
        
        .pagination a {
            padding: 0.5rem 1rem;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            text-decoration: none;
            color: #20c997;
        }
        
        .pagination a:hover {
            background: #20c997;
            color: white;
        }
        
        .pagination .active {
            background: #20c997;
            color: white;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">📋 Gestion des Rendez-vous - Secrétaire</div>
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
                <h1 class="page-title">📅 Gestion des Rendez-vous</h1>
                <p class="page-subtitle">Gérez tous les rendez-vous du système médical</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <strong>✅ Succès :</strong> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <strong>❌ Erreur :</strong> {{ session('error') }}
                </div>
            @endif

            <div class="stats-bar">
                <div class="stat-item">
                    <div class="stat-number">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $stats['pending'] }}</div>
                    <div class="stat-label">En attente</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $stats['approved'] }}</div>
                    <div class="stat-label">Approuvés</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $stats['rejected'] }}</div>
                    <div class="stat-label">Rejetés</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $stats['today'] }}</div>
                    <div class="stat-label">Aujourd'hui</div>
                </div>
            </div>

            <div class="appointments-table">
                <div class="table-header">
                    <div class="appointment-row">
                        <div>Patient</div>
                        <div>Médecin</div>
                        <div>Date & Heure</div>
                        <div>Type</div>
                        <div>Raison</div>
                        <div>Statut</div>
                        <div>Actions</div>
                    </div>
                </div>

                @forelse($appointments as $appointment)
                    <div class="appointment-row">
                        <div>
                            <strong>{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</strong><br>
                            <small>{{ $appointment->patient->email }}</small>
                        </div>
                        <div>
                            <strong>Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}</strong><br>
                            <small>{{ $appointment->doctor->role === 'specialist' ? 'Spécialiste' : 'Médecin Généraliste' }}</small>
                        </div>
                        <div>
                            <strong>{{ $appointment->appointment_date->format('d/m/Y') }}</strong><br>
                            <small>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</small>
                        </div>
                        <div>{{ $appointment->type_label }}</div>
                        <div>{{ $appointment->reason ?: 'Non renseignée' }}</div>
                        <div>
                            <span class="status-badge status-{{ $appointment->status }}">
                                @if($appointment->status === 'pending')
                                    ⏳ En attente
                                @elseif($appointment->status === 'approved')
                                    ✅ Approuvé
                                @else
                                    ❌ Rejeté
                                @endif
                            </span>
                        </div>
                        <div class="actions">
                            <a href="{{ route('secretaire.appointments.show', $appointment->id) }}" class="btn btn-info btn-sm">
                                👁️ Voir
                            </a>
                            @if($appointment->status === 'pending')
                                <form method="POST" action="{{ route('secretaire.appointments.approve', $appointment->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">✅ Approuver</button>
                                </form>
                                <form method="POST" action="{{ route('secretaire.appointments.reject', $appointment->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">❌ Rejeter</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="appointment-row">
                        <div colspan="7" style="text-align: center; padding: 2rem; color: #666;">
                            Aucun rendez-vous trouvé
                        </div>
                    </div>
                @endforelse
            </div>

            @if($appointments->hasPages())
                <div class="pagination">
                    {{ $appointments->links() }}
                </div>
            @endif
        </div>
    </main>
</body>
</html> 