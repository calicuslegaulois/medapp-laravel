<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Consultations - MediCare</title>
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
        
        .consultations-grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .consultation-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .consultation-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        
        .consultation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .doctor-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .doctor-avatar {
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
        
        .doctor-details h4 {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.25rem;
        }
        .doctor-details p {
            color: #4a5568;
            font-size: 0.9rem;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-in_progress { background: linear-gradient(135deg, #3182ce, #2b6cb0); color: white; }
        .status-completed { background: linear-gradient(135deg, #48bb78, #38a169); color: white; }
        .status-cancelled { background: linear-gradient(135deg, #e53e3e, #c53030); color: white; }
        
        .consultation-details {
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
        
        .consultation-summary {
            background: rgba(102, 126, 234, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }
        .consultation-summary h5 {
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .consultation-summary p {
            color: #4a5568;
            line-height: 1.5;
        }
        
        .consultation-actions {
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
                    <i class="fas fa-stethoscope"></i>
                    MediCare - Mes Consultations
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user"></i> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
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
                    <i class="fas fa-stethoscope"></i>
                    Mes Consultations
                </div>

                <!-- Statistiques -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">{{ $consultations->where('status', 'in_progress')->count() }}</div>
                        <div class="stat-label">En cours</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $consultations->where('status', 'completed')->count() }}</div>
                        <div class="stat-label">Terminées</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $consultations->count() }}</div>
                        <div class="stat-label">Total</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $consultations->where('status', 'in_progress')->sum(function($c) { return $c->examinations->where('status', 'pending')->count(); }) }}</div>
                        <div class="stat-label">Examens en attente</div>
                    </div>
                </div>

                @if($consultations->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-stethoscope"></i>
                        <h3>Aucune consultation</h3>
                        <p>Vous n'avez pas encore de consultations. Prenez un rendez-vous pour commencer.</p>
                    </div>
                @else
                    <div class="consultations-grid">
                        @foreach($consultations as $consultation)
                            <div class="consultation-card">
                                <div class="consultation-header">
                                    <div class="doctor-info">
                                        <div class="doctor-avatar">
                                            {{ strtoupper(substr($consultation->doctor->first_name, 0, 1) . substr($consultation->doctor->last_name, 0, 1)) }}
                                        </div>
                                        <div class="doctor-details">
                                            <h4>Dr. {{ $consultation->doctor->first_name }} {{ $consultation->doctor->last_name }}</h4>
                                            <p>{{ $consultation->doctor->email }}</p>
                                            @if($consultation->doctor->specialty)
                                                <p style="color: #3182ce; font-weight: 600;">{{ ucfirst($consultation->doctor->specialty) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <div class="status-badge status-{{ $consultation->status }}">
                                            {{ $consultation->status_label }}
                                        </div>
                                    </div>
                                </div>

                                <div class="consultation-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Date</span>
                                        <span class="detail-value">{{ $consultation->consultation_date->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Heure</span>
                                        <span class="detail-value">{{ $consultation->consultation_time }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Type de rendez-vous</span>
                                        <span class="detail-value">{{ $consultation->appointment->type_label }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Examens</span>
                                        <span class="detail-value">{{ $consultation->examinations->count() }} examens</span>
                                    </div>
                                </div>

                                @if($consultation->symptoms)
                                <div class="consultation-summary">
                                    <h5><i class="fas fa-notes-medical"></i> Symptômes</h5>
                                    <p>{{ Str::limit($consultation->symptoms, 150) }}</p>
                                </div>
                                @endif

                                @if($consultation->diagnosis)
                                <div class="consultation-summary">
                                    <h5><i class="fas fa-search"></i> Diagnostic</h5>
                                    <p>{{ Str::limit($consultation->diagnosis, 150) }}</p>
                                </div>
                                @endif

                                @if($consultation->treatment_plan)
                                <div class="consultation-summary">
                                    <h5><i class="fas fa-pills"></i> Plan de Traitement</h5>
                                    <p>{{ Str::limit($consultation->treatment_plan, 150) }}</p>
                                </div>
                                @endif

                                <div class="consultation-actions">
                                    <a href="{{ route('consultations.patient-show', $consultation) }}" class="btn btn-primary">
                                        <i class="fas fa-eye"></i> Voir Détails
                                    </a>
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