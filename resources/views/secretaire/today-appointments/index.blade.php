<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rendez-vous d'Aujourd'hui - Secrétaire</title>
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
            text-align: center;
        }
        
        .page-title {
            font-size: 2.5rem;
            color: #20c997;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: #666;
            font-size: 1.2rem;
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
        
        .appointments-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
        }
        
        .appointment-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .appointment-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .appointment-header {
            background: linear-gradient(135deg, #20c997, #17a2b8);
            color: white;
            padding: 1.5rem;
            position: relative;
        }
        
        .appointment-time {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .appointment-date {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        .status-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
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
        
        .appointment-body {
            padding: 1.5rem;
        }
        
        .info-section {
            margin-bottom: 1.5rem;
        }
        
        .section-title {
            font-size: 1.1rem;
            color: #20c997;
            margin-bottom: 1rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .info-label {
            font-weight: bold;
            color: #666;
        }
        
        .info-value {
            color: #333;
            text-align: right;
        }
        
        .appointment-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .empty-icon {
            font-size: 5rem;
            color: #ccc;
            margin-bottom: 1rem;
        }
        
        .empty-title {
            font-size: 1.5rem;
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        .empty-text {
            color: #999;
            margin-bottom: 2rem;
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
                <div class="logo">📅 Rendez-vous d'Aujourd'hui - Secrétaire</div>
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
                <h1 class="page-title">📅 Rendez-vous d'Aujourd'hui</h1>
                <p class="page-subtitle">Gestion complète des rendez-vous du {{ now()->format('d/m/Y') }}</p>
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
            </div>

            @if($appointments->count() > 0)
                <div class="appointments-container">
                    @foreach($appointments as $appointment)
                        <div class="appointment-card">
                            <div class="appointment-header">
                                <div class="appointment-time">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</div>
                                <div class="appointment-date">{{ $appointment->appointment_date->format('d/m/Y') }}</div>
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
                            
                            <div class="appointment-body">
                                <div class="info-section">
                                    <div class="section-title">👤 Patient</div>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <span class="info-label">Nom:</span>
                                            <span class="info-value">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Email:</span>
                                            <span class="info-value">{{ $appointment->patient->email }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Téléphone:</span>
                                            <span class="info-value">{{ $appointment->patient->phone ?? 'Non renseigné' }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Date de naissance:</span>
                                            <span class="info-value">{{ $appointment->patient->date_of_birth ? $appointment->patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="info-section">
                                    <div class="section-title">👨‍⚕️ Médecin</div>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <span class="info-label">Nom:</span>
                                            <span class="info-value">Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Email:</span>
                                            <span class="info-value">{{ $appointment->doctor->email }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Rôle:</span>
                                            <span class="info-value">{{ $appointment->doctor->role === 'specialist' ? 'Spécialiste' : 'Médecin Généraliste' }}</span>
                                        </div>
                                        @if($appointment->doctor->role === 'specialist' && $appointment->specialty)
                                        <div class="info-item">
                                            <span class="info-label">Spécialité:</span>
                                            <span class="info-value">{{ $appointment->specialty }}</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="info-section">
                                    <div class="section-title">📋 Détails Rendez-vous</div>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <span class="info-label">Type:</span>
                                            <span class="info-value">{{ $appointment->type_label }}</span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Créé le:</span>
                                            <span class="info-value">{{ $appointment->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <div class="info-item" style="grid-column: 1 / -1;">
                                            <span class="info-label">Raison:</span>
                                            <span class="info-value">{{ $appointment->reason ?: 'Non renseignée' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="appointment-actions">
                                    <a href="{{ route('secretaire.appointments.show', $appointment->id) }}" class="btn btn-info btn-sm">
                                        👁️ Voir détails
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
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">📅</div>
                    <h2 class="empty-title">Aucun rendez-vous aujourd'hui</h2>
                    <p class="empty-text">Tous les rendez-vous d'aujourd'hui ont été traités ou il n'y en a pas.</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Retour au Dashboard</a>
                </div>
            @endif
        </div>
    </main>
</body>
</html> 