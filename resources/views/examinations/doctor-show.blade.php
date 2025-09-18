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
        .container { max-width: 1000px; margin: 0 auto; padding: 0 24px; }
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
            border: 2px solid rgba(102, 126, 234, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .examination-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .result-badge {
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .result-positive { background: linear-gradient(135deg, #48bb78, #38a169); color: white; }
        .result-negative { background: linear-gradient(135deg, #e53e3e, #c53030); color: white; }
        .result-normal { background: linear-gradient(135deg, #3182ce, #2b6cb0); color: white; }
        .result-abnormal { background: linear-gradient(135deg, #ed8936, #dd6b20); color: white; }
        
        .examination-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .detail-section {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .detail-section h4 {
            color: #2d3748;
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 2px solid rgba(102, 126, 234, 0.2);
            padding-bottom: 1rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .detail-item:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 600;
            color: #4a5568;
            min-width: 150px;
        }
        
        .detail-value {
            color: #2d3748;
            font-weight: 500;
            text-align: right;
            max-width: 200px;
            word-wrap: break-word;
        }
        
        .result-section {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.1));
            padding: 2rem;
            border-radius: 16px;
            border-left: 4px solid #48bb78;
            margin-bottom: 2rem;
        }
        
        .result-section h4 {
            color: #2d3748;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .result-notes {
            background: rgba(255, 255, 255, 0.8);
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 1.5rem;
            border-left: 3px solid #48bb78;
        }
        
        .result-notes strong {
            color: #2d3748;
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .actions-section {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(0,0,0,0.1);
        }
        
        .status-info {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #667eea;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .status-info i {
            font-size: 1.5rem;
            color: #667eea;
        }
        
        .status-info div {
            color: #2d3748;
        }
        
        .status-info strong {
            color: #4a5568;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Détails de l'Examen</div>
                <div class="user-info">
                    <span>Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('examinations.completed') }}" class="btn btn-secondary">Retour aux Examens</a>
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
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-microscope"></i>
                    Détails de l'Examen
                </div>

                <!-- En-tête de l'examen -->
                <div class="examination-header">
                    <div class="examination-title">
                        <i class="fas fa-{{ $examination->examination_type == 'blood' ? 'tint' : ($examination->examination_type == 'urine' ? 'droplet' : 'microscope') }}"></i>
                        {{ $examination->examination_name }}
                    </div>
                    <span class="result-badge result-{{ $examination->result }}">
                        {{ $examination->result_label }}
                    </span>
                </div>

                <!-- Informations de l'examen -->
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
                        <div class="detail-item">
                            <span class="detail-label">Examen terminé le</span>
                            <span class="detail-value">{{ $examination->completed_at->format('d/m/Y à H:i') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Temps de traitement</span>
                            <span class="detail-value">{{ $examination->requested_at->diffForHumans($examination->completed_at) }}</span>
                        </div>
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
                        @if($examination->description)
                        <div class="detail-item">
                            <span class="detail-label">Description</span>
                            <span class="detail-value">{{ $examination->description }}</span>
                        </div>
                        @endif
                        <div class="detail-item">
                            <span class="detail-label">Statut</span>
                            <span class="detail-value">{{ $examination->status_label }}</span>
                        </div>
                    </div>

                    <div class="detail-section">
                        <h4><i class="fas fa-user-md"></i> Informations Laborantin</h4>
                        @if($examination->laborantin)
                        <div class="detail-item">
                            <span class="detail-label">Nom</span>
                            <span class="detail-value">{{ $examination->laborantin->first_name }} {{ $examination->laborantin->last_name }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Email</span>
                            <span class="detail-value">{{ $examination->laborantin->email }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Téléphone</span>
                            <span class="detail-value">{{ $examination->laborantin->phone }}</span>
                        </div>
                        @else
                        <div class="detail-item">
                            <span class="detail-label">Laborantin</span>
                            <span class="detail-value">Non assigné</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Résultats de l'examen -->
                <div class="result-section">
                    <h4><i class="fas fa-clipboard-check"></i> Résultats de l'Examen</h4>
                    <div class="detail-item">
                        <span class="detail-label">Statut final</span>
                        <span class="detail-value">{{ $examination->status_label }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Résultat</span>
                        <span class="detail-value">{{ $examination->result_label }}</span>
                    </div>
                    @if($examination->result_notes)
                    <div class="result-notes">
                        <strong>Notes détaillées du laborantin :</strong>
                        {{ $examination->result_notes }}
                    </div>
                    @endif
                </div>

                <!-- Informations sur la consultation -->
                <div class="status-info">
                    <i class="fas fa-notes-medical"></i>
                    <div>
                        <strong>Consultation associée :</strong> 
                        {{ $examination->consultation->symptoms ? 'Symptômes : ' . Str::limit($examination->consultation->symptoms, 100) : 'Aucun symptôme renseigné' }}
                        @if($examination->consultation->diagnosis)
                        <br><strong>Diagnostic :</strong> {{ Str::limit($examination->consultation->diagnosis, 100) }}
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="actions-section">
                    <a href="{{ route('examinations.completed') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour aux Examens
                    </a>
                    <a href="{{ route('consultations.show', $examination->consultation) }}" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Voir la Consultation
                    </a>
                    
                    <!-- Bouton pour prescrire une ordonnance -->
                    <a href="{{ route('prescriptions.create', ['consultation_id' => $examination->consultation_id]) }}" class="btn btn-success" style="background: linear-gradient(135deg, #48bb78, #38a169);">
                        <i class="fas fa-pills"></i> Prescrire une Ordonnance
                    </a>
                    
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html> 