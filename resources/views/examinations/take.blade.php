<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Traiter un Examen - MediCare</title>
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
        .container { max-width: 900px; margin: 0 auto; padding: 0 24px; }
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
        .btn-success { 
            background: linear-gradient(135deg, #48bb78, #38a169); 
            color: white; 
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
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
        }
        
        .examination-title {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .examination-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }
        
        .examination-info h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        .examination-info p {
            color: #4a5568;
            font-size: 1rem;
        }
        
        .examination-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .detail-section {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.3);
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
            padding: 0.75rem 0;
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
        
        .examination-description {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #667eea;
        }
        .examination-description h4 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .examination-description p {
            color: #4a5568;
            line-height: 1.6;
            font-size: 1rem;
        }
        
        .result-form {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        .result-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .result-tab {
            flex: 1;
            padding: 1rem;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .result-tab.positive {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.1));
            border-color: #48bb78;
        }
        .result-tab.negative {
            background: linear-gradient(135deg, rgba(237, 137, 54, 0.1), rgba(221, 107, 32, 0.1));
            border-color: #ed8936;
        }
        .result-tab.normal {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-color: #667eea;
        }
        .result-tab.abnormal {
            background: linear-gradient(135deg, rgba(245, 101, 101, 0.1), rgba(229, 62, 62, 0.1));
            border-color: #f56565;
        }
        .result-tab.active {
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .result-tab h4 {
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .result-tab p {
            color: #4a5568;
            font-size: 0.9rem;
        }
        
        .result-form-section {
            display: none;
        }
        .result-form-section.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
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
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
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
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-flask"></i>
                    MediCare - Traiter un Examen
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-cog"></i> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('examinations.pending') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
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
                    <i class="fas fa-microscope"></i>
                    Traiter l'Examen
                </div>

                <!-- Informations de l'examen -->
                <div class="examination-header">
                    <div class="examination-title">
                        <div class="examination-icon">
                            <i class="fas fa-{{ $examination->examination_type == 'blood' ? 'tint' : ($examination->examination_type == 'urine' ? 'droplet' : 'microscope') }}"></i>
                        </div>
                        <div class="examination-info">
                            <h3>{{ $examination->examination_name }}</h3>
                            <p>{{ $examination->type_label }} • Demandé par Dr. {{ $examination->doctor->first_name }} {{ $examination->doctor->last_name }}</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div class="status-badge status-{{ $examination->status }}">
                            {{ $examination->status_label }}
                        </div>
                        @if(!$examination->laborantin_id)
                            <form method="POST" action="{{ route('examinations.assign-to-me', $examination) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-hand-paper"></i> Prendre en Charge
                                </button>
                            </form>
                        @elseif($examination->laborantin_id == auth()->id())
                            <span style="color: #48bb78; font-weight: 600;">
                                <i class="fas fa-check-circle"></i> Vous êtes assigné à cet examen
                            </span>
                        @else
                            <span style="color: #e53e3e; font-weight: 600;">
                                <i class="fas fa-user-lock"></i> Assigné à {{ $examination->laborantin->first_name }} {{ $examination->laborantin->last_name }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Détails de l'examen -->
                <div class="examination-details">
                    <div class="detail-section">
                        <h4><i class="fas fa-user"></i> Informations du Patient</h4>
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
                            <span class="detail-label">Temps d'attente</span>
                            <span class="detail-value">{{ $examination->requested_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>

                @if($examination->description)
                <div class="examination-description">
                    <h4><i class="fas fa-notes-medical"></i> Description de l'Examen</h4>
                    <p>{{ $examination->description }}</p>
                </div>
                @endif

                @if($examination->laborantin_id == auth()->id() && $examination->isInProgress())
                <!-- Formulaire de résultat -->
                <div class="result-form">
                    <h4 style="margin-bottom: 1.5rem; color: #2d3748; font-size: 1.3rem;">
                        <i class="fas fa-clipboard-check"></i> Saisir les Résultats
                    </h4>

                    <div class="result-tabs">
                        <div class="result-tab positive active" onclick="showResultForm('positive')">
                            <h4><i class="fas fa-check-circle"></i> Positif</h4>
                            <p>Résultat positif</p>
                        </div>
                        <div class="result-tab negative" onclick="showResultForm('negative')">
                            <h4><i class="fas fa-times-circle"></i> Négatif</h4>
                            <p>Résultat négatif</p>
                        </div>
                        <div class="result-tab normal" onclick="showResultForm('normal')">
                            <h4><i class="fas fa-check"></i> Normal</h4>
                            <p>Valeurs normales</p>
                        </div>
                        <div class="result-tab abnormal" onclick="showResultForm('abnormal')">
                            <h4><i class="fas fa-exclamation-triangle"></i> Anormal</h4>
                            <p>Valeurs anormales</p>
                        </div>
                    </div>

                    <!-- Formulaire pour résultat positif -->
                    <div id="positive-form" class="result-form-section active">
                        <form method="POST" action="{{ route('examinations.complete', $examination) }}">
                            @csrf
                            <input type="hidden" name="result" value="positive">
                            <div class="form-group">
                                <label class="form-label">Notes sur le résultat positif (optionnel)</label>
                                <textarea name="result_notes" class="form-control" 
                                        placeholder="Détails sur le résultat positif, valeurs mesurées, observations...">{{ old('result_notes') }}</textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check"></i> Valider Résultat Positif
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Formulaire pour résultat négatif -->
                    <div id="negative-form" class="result-form-section">
                        <form method="POST" action="{{ route('examinations.complete', $examination) }}">
                            @csrf
                            <input type="hidden" name="result" value="negative">
                            <div class="form-group">
                                <label class="form-label">Notes sur le résultat négatif (optionnel)</label>
                                <textarea name="result_notes" class="form-control" 
                                        placeholder="Détails sur le résultat négatif, valeurs mesurées, observations...">{{ old('result_notes') }}</textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check"></i> Valider Résultat Négatif
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Formulaire pour résultat normal -->
                    <div id="normal-form" class="result-form-section">
                        <form method="POST" action="{{ route('examinations.complete', $examination) }}">
                            @csrf
                            <input type="hidden" name="result" value="normal">
                            <div class="form-group">
                                <label class="form-label">Notes sur les valeurs normales (optionnel)</label>
                                <textarea name="result_notes" class="form-control" 
                                        placeholder="Détails sur les valeurs normales, plages de référence, observations...">{{ old('result_notes') }}</textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check"></i> Valider Valeurs Normales
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Formulaire pour résultat anormal -->
                    <div id="abnormal-form" class="result-form-section">
                        <form method="POST" action="{{ route('examinations.complete', $examination) }}">
                            @csrf
                            <input type="hidden" name="result" value="abnormal">
                            <div class="form-group">
                                <label class="form-label">Notes sur les valeurs anormales (optionnel)</label>
                                <textarea name="result_notes" class="form-control" 
                                        placeholder="Détails sur les valeurs anormales, déviations, observations importantes...">{{ old('result_notes') }}</textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check"></i> Valider Valeurs Anormales
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @elseif($examination->isCompleted())
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Examen terminé :</strong> 
                        Résultat : {{ $examination->result_label }}
                        @if($examination->result_notes)
                            <br>Notes : {{ $examination->result_notes }}
                        @endif
                        <br>Complété le : {{ $examination->completed_at->format('d/m/Y à H:i') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </main>

    <script>
        function showResultForm(type) {
            // Masquer tous les formulaires
            document.querySelectorAll('.result-form-section').forEach(form => {
                form.classList.remove('active');
            });
            
            // Masquer tous les onglets
            document.querySelectorAll('.result-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Afficher le formulaire sélectionné
            document.getElementById(type + '-form').classList.add('active');
            
            // Activer l'onglet sélectionné
            event.currentTarget.classList.add('active');
        }
    </script>
</body>
</html> 