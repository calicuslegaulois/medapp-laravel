<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails du Rendez-vous - Secrétaire</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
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
        
        .appointment-details {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1rem;
            margin-bottom: 1rem;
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
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .detail-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #20c997;
        }
        
        .section-title {
            font-size: 1.2rem;
            color: #20c997;
            margin-bottom: 1rem;
            font-weight: bold;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        .detail-label {
            font-weight: bold;
            color: #666;
        }
        
        .detail-value {
            color: #333;
            text-align: right;
        }
        
        .actions-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            text-align: center;
        }
        
        .actions-title {
            font-size: 1.5rem;
            color: #20c997;
            margin-bottom: 1.5rem;
        }
        
        .actions-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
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
        
        .back-btn {
            background: #6c757d;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-block;
            margin-bottom: 2rem;
        }
        
        .back-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">📋 Détails du Rendez-vous - Secrétaire</div>
                <div class="user-info">
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('secretaire.appointments.index') }}" class="btn btn-secondary">Retour à la liste</a>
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
            <div class="actions">
                <a href="{{ route('secretaire.appointments.index') }}" class="btn btn-secondary">Retour à la liste</a>
                
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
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

            <div class="page-header">
                <h1 class="page-title">📅 Détails du Rendez-vous #{{ $appointment->id }}</h1>
                <p class="page-subtitle">Informations complètes sur ce rendez-vous</p>
            </div>

            <div class="appointment-details">
                <span class="status-badge status-{{ $appointment->status }}">
                    @if($appointment->status === 'pending')
                        ⏳ En attente d'approbation
                    @elseif($appointment->status === 'approved')
                        ✅ Rendez-vous approuvé
                    @else
                        ❌ Rendez-vous rejeté
                    @endif
                </span>

                <div class="details-grid">
                    <div class="detail-section">
                        <h3 class="section-title">👤 Informations Patient</h3>
                        <div class="detail-item">
                            <span class="detail-label">Nom complet:</span>
                            <span class="detail-value">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value">{{ $appointment->patient->email }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Téléphone:</span>
                            <span class="detail-value">{{ $appointment->patient->phone ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Date de naissance:</span>
                            <span class="detail-value">{{ $appointment->patient->date_of_birth ? $appointment->patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Genre:</span>
                            <span class="detail-value">{{ $appointment->patient->gender === 'M' ? 'Masculin' : 'Féminin' }}</span>
                        </div>
                    </div>

                    <div class="detail-section">
                        <h3 class="section-title">👨‍⚕️ Informations Médecin</h3>
                        <div class="detail-item">
                            <span class="detail-label">Nom complet:</span>
                            <span class="detail-value">Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value">{{ $appointment->doctor->email }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Rôle:</span>
                            <span class="detail-value">{{ $appointment->doctor->role === 'specialist' ? 'Spécialiste' : 'Médecin Généraliste' }}</span>
                        </div>
                        @if($appointment->doctor->role === 'specialist' && $appointment->specialty)
                        <div class="detail-item">
                            <span class="detail-label">Spécialité:</span>
                            <span class="detail-value">{{ $appointment->specialty }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="detail-section">
                        <h3 class="section-title">📅 Informations Rendez-vous</h3>
                        <div class="detail-item">
                            <span class="detail-label">Date:</span>
                            <span class="detail-value">{{ $appointment->appointment_date->format('d/m/Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Heure:</span>
                            <span class="detail-value">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Type:</span>
                            <span class="detail-value">{{ $appointment->type_label }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Raison:</span>
                            <span class="detail-value">{{ $appointment->reason ?: 'Non renseignée' }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Créé le:</span>
                            <span class="detail-value">{{ $appointment->created_at->format('d/m/Y à H:i') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Modifié le:</span>
                            <span class="detail-value">{{ $appointment->updated_at->format('d/m/Y à H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($appointment->status === 'pending')
            <div class="actions-section">
                <h3 class="actions-title">🔧 Actions Disponibles</h3>
                <div class="actions-buttons">
                    <form method="POST" action="{{ route('secretaire.appointments.approve', $appointment->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            ✅ Approuver ce rendez-vous
                        </button>
                    </form>
                    <form method="POST" action="{{ route('secretaire.appointments.reject', $appointment->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            ❌ Rejeter ce rendez-vous
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </main>
</body>
</html> 