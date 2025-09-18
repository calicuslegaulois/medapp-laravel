<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails de l'Examen - MediCare</title>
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
        
        .examination-header {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            border-left: 4px solid #667eea;
        }
        
        .examination-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .status-badge {
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            margin-left: auto;
        }
        .status-pending { background: linear-gradient(135deg, #ed8936, #dd6b20); color: white; }
        .status-in_progress { background: linear-gradient(135deg, #3182ce, #2b6cb0); color: white; }
        .status-completed { background: linear-gradient(135deg, #48bb78, #38a169); color: white; }
        
        .examination-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .detail-section {
            background: rgba(255, 255, 255, 0.7);
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        
        .detail-section h4 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        .detail-item:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
        }
        .detail-value {
            color: #2d3748;
            font-weight: 500;
            text-align: right;
        }
        
        .examination-description {
            background: rgba(102, 126, 234, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #667eea;
        }
        .examination-description h5 {
            color: #2d3748;
            margin-bottom: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .examination-description p {
            color: #4a5568;
            line-height: 1.6;
        }
        
        .examination-result {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.1));
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid #48bb78;
            margin-bottom: 2rem;
        }
        .examination-result h5 {
            color: #2d3748;
            margin-bottom: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .examination-result p {
            color: #4a5568;
            line-height: 1.6;
        }
        
        .actions-section {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(0,0,0,0.1);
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
                    MediCare - Détails de l'Examen
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-cog"></i> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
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

            @if(session('error'))
                <div class="alert alert-info">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-flask"></i>
                    Détails de l'Examen
                </div>

                <div class="examination-header">
                    <div class="examination-title">
                        <i class="fas fa-{{ $examination->examination_type == 'blood' ? 'tint' : ($examination->examination_type == 'urine' ? 'droplet' : 'microscope') }}"></i>
                        {{ $examination->examination_name }}
                    </div>
                    <span class="status-badge status-{{ $examination->status }}">
                        {{ $examination->status_label }}
                    </span>
                </div>

                <div class="examination-details">
                    <div class="detail-section">
                        <h4><i class="fas fa-user"></i> Informations Patient</h4>
                        <div class="detail-item">
                            <span class="detail-label">Nom complet</span>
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
                        <div class="detail-item">
                            <span class="detail-label">Date de naissance</span>
                            <span class="detail-value">{{ $examination->consultation->patient->date_of_birth ? $examination->consultation->patient->date_of_birth->format('d/m/Y') : 'Non renseigné' }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Genre</span>
                            <span class="detail-value">{{ ucfirst($examination->consultation->patient->gender) }}</span>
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
                        <div class="detail-item">
                            <span class="detail-label">Téléphone</span>
                            <span class="detail-value">{{ $examination->consultation->doctor->phone }}</span>
                        </div>
                        @if($examination->consultation->doctor->specialty)
                        <div class="detail-item">
                            <span class="detail-label">Spécialité</span>
                            <span class="detail-value">{{ ucfirst($examination->consultation->doctor->specialty) }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="detail-section">
                        <h4><i class="fas fa-calendar"></i> Informations Temporelles</h4>
                        <div class="detail-item">
                            <span class="detail-label">Date de consultation</span>
                            <span class="detail-value">{{ $examination->consultation->consultation_date->format('d/m/Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Heure de consultation</span>
                            <span class="detail-value">{{ $examination->consultation->consultation_time }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Examen demandé le</span>
                            <span class="detail-value">{{ $examination->requested_at->format('d/m/Y à H:i') }}</span>
                        </div>
                        @if($examination->completed_at)
                        <div class="detail-item">
                            <span class="detail-label">Examen terminé le</span>
                            <span class="detail-value">{{ $examination->completed_at->format('d/m/Y à H:i') }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="detail-section">
                        <h4><i class="fas fa-info-circle"></i> Détails de l'Examen</h4>
                        <div class="detail-item">
                            <span class="detail-label">Type d'examen</span>
                            <span class="detail-value">{{ $examination->type_label }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Nom de l'examen</span>
                            <span class="detail-value">{{ $examination->examination_name }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Statut</span>
                            <span class="detail-value">{{ $examination->status_label }}</span>
                        </div>
                        @if($examination->laborantin_id)
                        <div class="detail-item">
                            <span class="detail-label">Assigné à</span>
                            <span class="detail-value">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                @if($examination->description)
                <div class="examination-description">
                    <h5><i class="fas fa-notes-medical"></i> Description de l'Examen</h5>
                    <p>{{ $examination->description }}</p>
                </div>
                @endif

                @if($examination->isCompleted())
                <div class="examination-result">
                    <h5><i class="fas fa-check-circle"></i> Résultats de l'Examen</h5>
                    <p><strong>Résultat :</strong> {{ $examination->result_label }}</p>
                    @if($examination->result_notes)
                    <p><strong>Notes :</strong> {{ $examination->result_notes }}</p>
                    @endif
                </div>
                @endif

                <div class="actions-section">
                    <a href="{{ route('examinations.laborantin-index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour aux Examens
                    </a>
                    
                    @if($examination->isInProgress())
                        <a href="{{ route('examinations.take', $examination) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Compléter l'Examen
                        </a>
                    @endif
                    
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html> 