<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Examens - MediCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: linear-gradient(135deg, #667eea, #764ba2);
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
            background: linear-gradient(135deg, #667eea, #764ba2); 
            color: white; 
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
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
            background: linear-gradient(135deg, #667eea, #764ba2);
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
        }
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        .stat-label {
            color: #4a5568;
            font-weight: 500;
        }
        
        .examinations-grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .examination-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .examination-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        
        .examination-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .patient-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .patient-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .patient-details h4 {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.25rem;
        }
        .patient-details p {
            color: #4a5568;
            font-size: 0.9rem;
        }
        
        .examination-type {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #2d3748;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-pending { background: linear-gradient(135deg, #ed8936, #dd6b20); color: white; }
        .status-in_progress { background: linear-gradient(135deg, #3182ce, #2b6cb0); color: white; }
        .status-completed { background: linear-gradient(135deg, #48bb78, #38a169); color: white; }
        
        .examination-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        .detail-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        .detail-value {
            color: #2d3748;
            font-weight: 500;
        }
        
        .examination-description {
            background: rgba(102, 126, 234, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }
        .examination-description h5 {
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .examination-description p {
            color: #4a5568;
            line-height: 1.5;
        }
        
        .examination-result {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.1));
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #48bb78;
        }
        .examination-result h5 {
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .examination-result p {
            color: #4a5568;
            line-height: 1.5;
        }
        
        .examination-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #4a5568;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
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
        .alert-info { 
            background: linear-gradient(135deg, #bee3f8, #90cdf4); 
            color: #2a4365; 
            border: 2px solid #63b3ed; 
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-flask"></i>
                    MediCare - Mes Examens
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-md"></i> Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    @if(auth()->user()->specialty)
                        <span style="color: #3182ce; font-weight: 600;">({{ ucfirst(auth()->user()->specialty) }})</span>
                    @endif
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Dashboard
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
                    <i class="fas fa-flask"></i>
                    Mes Examens Demandés
                </div>

                <!-- Statistiques -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">{{ $examinations->where('status', 'pending')->count() }}</div>
                        <div class="stat-label">En attente</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $examinations->where('status', 'in_progress')->count() }}</div>
                        <div class="stat-label">En cours</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $examinations->where('status', 'completed')->count() }}</div>
                        <div class="stat-label">Terminés</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $examinations->count() }}</div>
                        <div class="stat-label">Total</div>
                    </div>
                </div>

                @if($examinations->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-flask"></i>
                        <h3>Aucun examen demandé</h3>
                        <p>Vous n'avez pas encore demandé d'examens. Créez une consultation pour ajouter des examens.</p>
                    </div>
                @else
                    <div class="examinations-grid">
                        @foreach($examinations as $examination)
                            <div class="examination-card">
                                <div class="examination-header">
                                    <div class="patient-info">
                                        <div class="patient-avatar">
                                            {{ strtoupper(substr($examination->consultation->patient->first_name, 0, 1) . substr($examination->consultation->patient->last_name, 0, 1)) }}
                                        </div>
                                        <div class="patient-details">
                                            <h4>{{ $examination->consultation->patient->first_name }} {{ $examination->consultation->patient->last_name }}</h4>
                                            <p>{{ $examination->consultation->patient->email }}</p>
                                        </div>
                                    </div>
                                    
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <div class="examination-type">
                                            <i class="fas fa-{{ $examination->examination_type == 'blood' ? 'tint' : ($examination->examination_type == 'urine' ? 'droplet' : 'microscope') }}"></i>
                                            {{ $examination->examination_name }}
                                        </div>
                                        <div class="status-badge status-{{ $examination->status }}">
                                            {{ $examination->status_label }}
                                        </div>
                                    </div>
                                </div>

                                <div class="examination-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Type</span>
                                        <span class="detail-value">{{ $examination->type_label }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Demandé le</span>
                                        <span class="detail-value">{{ $examination->requested_at->format('d/m/Y à H:i') }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Date consultation</span>
                                        <span class="detail-value">{{ $examination->consultation->consultation_date->format('d/m/Y') }}</span>
                                    </div>
                                    @if($examination->laborantin)
                                    <div class="detail-item">
                                        <span class="detail-label">Laborantin</span>
                                        <span class="detail-value">{{ $examination->laborantin->first_name }} {{ $examination->laborantin->last_name }}</span>
                                    </div>
                                    @endif
                                </div>

                                @if($examination->description)
                                <div class="examination-description">
                                    <h5><i class="fas fa-notes-medical"></i> Description</h5>
                                    <p>{{ $examination->description }}</p>
                                </div>
                                @endif

                                @if($examination->isCompleted())
                                <div class="examination-result">
                                    <h5><i class="fas fa-check-circle"></i> Résultat</h5>
                                    <p><strong>Résultat :</strong> {{ $examination->result_label }}</p>
                                    @if($examination->result_notes)
                                    <p><strong>Notes :</strong> {{ $examination->result_notes }}</p>
                                    @endif
                                    <p><strong>Complété le :</strong> {{ $examination->completed_at->format('d/m/Y à H:i') }}</p>
                                </div>
                                @endif

                                <div class="examination-actions">
                                    <a href="{{ route('examinations.doctor-show', $examination) }}" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> Voir Détails
                                    </a>
                                    
                                    @if($examination->isCompleted())
                                        <!-- Bouton pour prescrire une ordonnance -->
                                        <a href="{{ route('prescriptions.create', ['consultation_id' => $examination->consultation_id]) }}" class="btn btn-success" style="background: linear-gradient(135deg, #48bb78, #38a169);">
                                            <i class="fas fa-pills"></i> Prescrire
                                        </a>
                                    @endif
                                    
                                    @if($examination->isPending())
                                        <form method="POST" action="{{ route('examinations.cancel', $examination) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary" onclick="return confirm('Êtes-vous sûr de vouloir annuler cet examen ?')">
                                                <i class="fas fa-times"></i> Annuler
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html> 