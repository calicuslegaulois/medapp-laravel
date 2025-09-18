<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consultations Spécialisées - MediCare</title>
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
            display: inline-block;
        }
        .btn-secondary { background: rgba(255,255,255,0.2); color: white; }
        .btn-secondary:hover { background: rgba(255,255,255,0.3); }
        .btn-primary { background: #2196f3; color: white; }
        .btn-primary:hover { background: #1976d2; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-warning:hover { background: #e0a800; }
        
        .main-content { padding: 2rem 0; }
        .page-header { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .consultations-grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .consultation-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .consultation-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .consultation-header {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: white;
            padding: 1.5rem;
        }
        
        .consultation-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .consultation-date {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .consultation-body {
            padding: 1.5rem;
        }
        
        .patient-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        
        .patient-avatar {
            width: 50px;
            height: 50px;
            background: #17a2b8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .patient-details h4 {
            margin-bottom: 0.25rem;
            color: #333;
        }
        
        .patient-details p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .consultation-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .detail-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 3px solid #17a2b8;
        }
        
        .detail-label {
            font-size: 0.8rem;
            color: #666;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }
        
        .detail-value {
            font-size: 1rem;
            color: #333;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-in-progress { background: #fff3cd; color: #856404; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-pending { background: #cce5ff; color: #004085; }
        
        .consultation-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .empty-state .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #17a2b8;
        }
        
        .stats-bar {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .stat-card {
            text-align: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #17a2b8;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #17a2b8;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }
        
        @media (max-width: 768px) {
            .consultation-details {
                grid-template-columns: 1fr;
            }
            .consultation-actions {
                flex-direction: column;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">🩺 MediCare - Consultations Spécialisées</div>
                <div class="user-info">
                    <span>Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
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
                <h1>🩺 Mes Consultations Spécialisées</h1>
                <p>Gérez vos consultations et examens spécialisés</p>
            </div>

            <!-- Statistiques -->
            <div class="stats-bar">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['in_progress'] }}</div>
                        <div class="stat-label">En cours</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['completed'] }}</div>
                        <div class="stat-label">Terminées</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['total'] }}</div>
                        <div class="stat-label">Total</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $stats['this_week'] }}</div>
                        <div class="stat-label">Cette semaine</div>
                    </div>
                </div>
            </div>

            <!-- Liste des consultations -->
            <div class="consultations-grid">
                @if($consultations->count() > 0)
                    @foreach($consultations as $consultation)
                    <div class="consultation-card">
                        <div class="consultation-header">
                            <div class="consultation-title">
                                Consultation - {{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}
                            </div>
                            <div class="consultation-date">
                                {{ $consultation->consultation_date->format('d/m/Y') }} à {{ $consultation->consultation_time }}
                            </div>
                        </div>
                        
                        <div class="consultation-body">
                            <div class="patient-info">
                                <div class="patient-avatar">
                                    {{ strtoupper(substr($consultation->patient->first_name, 0, 1)) }}{{ strtoupper(substr($consultation->patient->last_name, 0, 1)) }}
                                </div>
                                <div class="patient-details">
                                    <h4>{{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}</h4>
                                    <p>{{ $consultation->patient->email }}</p>
                                </div>
                            </div>
                            
                            <div class="consultation-details">
                                <div class="detail-item">
                                    <div class="detail-label">Statut</div>
                                    <div class="detail-value">
                                        <span class="status-badge status-{{ $consultation->status }}">
                                            {{ ucfirst(str_replace('_', ' ', $consultation->status)) }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">Examens</div>
                                    <div class="detail-value">{{ $consultation->examinations->count() }} examen(s)</div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">Diagnostic</div>
                                    <div class="detail-value">
                                        @if($consultation->diagnosis)
                                            {{ Str::limit($consultation->diagnosis, 50) }}
                                        @else
                                            <em>Non renseigné</em>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="detail-item">
                                    <div class="detail-label">Créée le</div>
                                    <div class="detail-value">{{ $consultation->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                            </div>
                            
                            <div class="consultation-actions">
                                <a href="{{ route('consultations.specialist-show', $consultation) }}" class="btn btn-primary">
                                    📋 Voir la consultation
                                </a>
                                
                                @if($consultation->status === 'completed')
                                <a href="{{ route('prescriptions.create', ['consultation_id' => $consultation->id]) }}" class="btn btn-success">
                                    💊 Créer prescription
                                </a>
                                @endif
                                
                                @if($consultation->status === 'in_progress')
                                <a href="{{ route('consultations.specialist-show', $consultation) }}" class="btn btn-warning">
                                    ✏️ Continuer
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <div class="icon">🩺</div>
                        <h3>Aucune consultation</h3>
                        <p>Vous n'avez pas encore de consultations spécialisées.</p>
                        <p>Les consultations seront créées automatiquement lorsque vous approuverez des rendez-vous.</p>
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html> 