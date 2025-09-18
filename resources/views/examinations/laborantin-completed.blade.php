<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Examens Terminés - MediCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #fd7e14 0%, #f56500 100%);
            color: #2d3748;
            min-height: 100vh;
        }
        
        .header { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            color: #2d3748; 
            padding: 1.5rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .nav { display: flex; justify-content: space-between; align-items: center; }
        .logo { 
            font-size: 1.75rem; 
            font-weight: 700; 
            background: linear-gradient(135deg, #fd7e14, #f56500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .user-info { display: flex; align-items: center; gap: 1rem; }
        .btn { 
            padding: 0.75rem 1.5rem; 
            border-radius: 12px; 
            text-decoration: none; 
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        .btn-primary { 
            background: linear-gradient(135deg, #fd7e14, #f56500); 
            color: white; 
            box-shadow: 0 4px 15px rgba(253, 126, 20, 0.4);
        }
        .btn-secondary { 
            background: rgba(45, 55, 72, 0.1); 
            color: #4a5568; 
            border: 1px solid rgba(45, 55, 72, 0.2);
        }
        .btn:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .main-content { padding: 3rem 0; }
        
        .card { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2.5rem; 
            border-radius: 20px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .card-title { 
            font-size: 2rem; 
            font-weight: 700; 
            margin-bottom: 2rem;
            background: linear-gradient(135deg, #fd7e14, #f56500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fd7e14;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #4a5568;
            font-weight: 600;
        }
        
        .examinations-grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .examination-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .examination-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
        
        .examination-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(253, 126, 20, 0.2);
        }
        
        .examination-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .result-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .result-positive { background: linear-gradient(135deg, #48bb78, #38a169); color: white; }
        .result-negative { background: linear-gradient(135deg, #e53e3e, #c53030); color: white; }
        .result-normal { background: linear-gradient(135deg, #3182ce, #2b6cb0); color: white; }
        .result-abnormal { background: linear-gradient(135deg, #ed8936, #dd6b20); color: white; }
        
        .examination-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .detail-section {
            background: rgba(253, 126, 20, 0.05);
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 3px solid #fd7e14;
        }
        
        .detail-section h4 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .detail-item:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 600;
            color: #4a5568;
        }
        
        .detail-value {
            color: #2d3748;
            font-weight: 500;
        }
        
        .result-section {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.1));
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid #48bb78;
            margin-top: 1rem;
        }
        
        .result-section h4 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .result-notes {
            background: rgba(255, 255, 255, 0.7);
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            border-left: 3px solid #48bb78;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #4a5568;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #cbd5e0;
        }
        
        .empty-state h3 {
            margin-bottom: 1rem;
            color: #4a5568;
        }
        
        .empty-state p {
            margin-bottom: 2rem;
            color: #718096;
        }
        
        .alert {
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .alert-success { 
            background: linear-gradient(135deg, #f0fff4, #c6f6d5); 
            color: #22543d; 
            border: 2px solid #9ae6b4; 
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">🔬 MediCare - Mes Examens Terminés</div>
                <div class="user-info">
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('examinations.laborantin-index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour aux Examens
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-clipboard-check"></i>
                    Mes Examens Terminés
                </div>

                <!-- Statistiques -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">{{ $examinations->count() }}</div>
                        <div class="stat-label">Total Examens Terminés</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $examinations->where('result', 'positive')->count() }}</div>
                        <div class="stat-label">Résultats Positifs</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $examinations->where('result', 'negative')->count() }}</div>
                        <div class="stat-label">Résultats Négatifs</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $examinations->where('result', 'normal')->count() }}</div>
                        <div class="stat-label">Valeurs Normales</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $examinations->where('result', 'abnormal')->count() }}</div>
                        <div class="stat-label">Valeurs Anormales</div>
                    </div>
                </div>

                @if($examinations->count() > 0)
                    <div class="examinations-grid">
                        @foreach($examinations as $examination)
                            <div class="examination-card">
                                <div class="examination-header">
                                    <div class="examination-title">
                                        <i class="fas fa-{{ $examination->examination_type == 'blood' ? 'tint' : ($examination->examination_type == 'urine' ? 'droplet' : 'microscope') }}"></i>
                                        {{ $examination->examination_name }}
                                    </div>
                                    <span class="result-badge result-{{ $examination->result }}">
                                        {{ $examination->result_label }}
                                    </span>
                                </div>

                                <div class="examination-details">
                                    <div class="detail-section">
                                        <h4><i class="fas fa-user"></i> Informations Patient</h4>
                                        <div class="detail-item">
                                            <span class="detail-label">Nom</span>
                                            <span class="detail-value">{{ $examination->consultation->patient->first_name }} {{ $examination->consultation->patient->last_name }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Email</span>
                                            <span class="detail-value">{{ $examination->consultation->patient->email }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Téléphone</span>
                                            <span class="detail-value">{{ $examination->consultation->patient->phone }}</span>
                                        </div>
                                    </div>

                                    <div class="detail-section">
                                        <h4><i class="fas fa-user-md"></i> Informations Médecin</h4>
                                        <div class="detail-item">
                                            <span class="detail-label">Nom</span>
                                            <span class="detail-value">Dr. {{ $examination->consultation->doctor->first_name }} {{ $examination->consultation->doctor->last_name }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Email</span>
                                            <span class="detail-value">{{ $examination->consultation->doctor->email }}</span>
                                        </div>
                                    </div>

                                    <div class="detail-section">
                                        <h4><i class="fas fa-calendar"></i> Informations Temporelles</h4>
                                        <div class="detail-item">
                                            <span class="detail-label">Date de consultation</span>
                                            <span class="detail-value">{{ $examination->consultation->consultation_date->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Demandé le</span>
                                            <span class="detail-value">{{ $examination->requested_at->format('d/m/Y à H:i') }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Terminé le</span>
                                            <span class="detail-value">{{ $examination->completed_at->format('d/m/Y à H:i') }}</span>
                                        </div>
                                    </div>

                                    <div class="detail-section">
                                        <h4><i class="fas fa-info-circle"></i> Détails de l'Examen</h4>
                                        <div class="detail-item">
                                            <span class="detail-label">Type</span>
                                            <span class="detail-value">{{ $examination->type_label }}</span>
                                        </div>
                                        @if($examination->description)
                                        <div class="detail-item">
                                            <span class="detail-label">Description</span>
                                            <span class="detail-value">{{ $examination->description }}</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Résultats -->
                                <div class="result-section">
                                    <h4><i class="fas fa-clipboard-check"></i> Résultats de l'Examen</h4>
                                    <div class="detail-item">
                                        <span class="detail-label">Statut</span>
                                        <span class="detail-value">{{ $examination->status_label }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Résultat</span>
                                        <span class="detail-value">{{ $examination->result_label }}</span>
                                    </div>
                                    @if($examination->result_notes)
                                    <div class="result-notes">
                                        <strong>Vos notes :</strong><br>
                                        {{ $examination->result_notes }}
                                    </div>
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div style="text-align: center; margin-top: 1.5rem;">
                                    <a href="{{ route('examinations.laborantin-show', $examination) }}" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> Voir les Détails Complets
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-clipboard-check"></i>
                        <h3>Aucun examen terminé</h3>
                        <p>Vous n'avez pas encore terminé d'examens. Commencez par traiter les examens en attente.</p>
                        <a href="{{ route('examinations.pending') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Voir les Examens en Attente
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html> 