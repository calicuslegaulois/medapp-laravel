<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consultations en Cours - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
        }
        .header { 
            background: #ffc107; 
            color: #333; 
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
        .btn-secondary { background: rgba(0,0,0,0.2); color: #333; }
        .btn-secondary:hover { background: rgba(0,0,0,0.3); }
        .btn-primary { background: #007bff; color: white; }
        .btn-primary:hover { background: #0056b3; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #1e7e34; }
        
        .main-content { padding: 2rem 0; }
        .page-header { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .consultations-grid {
            display: grid;
            gap: 1.5rem;
        }
        .consultation-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #ffc107;
        }
        .consultation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        .patient-info h3 {
            color: #ffc107;
            margin-bottom: 0.5rem;
        }
        .consultation-date {
            color: #666;
            font-size: 0.9rem;
        }
        .consultation-details {
            margin-bottom: 1rem;
        }
        .detail-row {
            display: flex;
            margin-bottom: 0.5rem;
        }
        .detail-label {
            font-weight: bold;
            width: 120px;
            color: #555;
        }
        .detail-value {
            flex: 1;
        }
        .examinations-section {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }
        .examination-item {
            background: #f8f9fa;
            padding: 0.75rem;
            border-radius: 5px;
            margin-bottom: 0.5rem;
            border-left: 3px solid #17a2b8;
        }
        .examination-status {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .status-completed { background: #d4edda; color: #155724; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-in_progress { background: #cce5ff; color: #004085; }
        .actions-section {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
        }
        .no-consultations {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Consultations en Cours</div>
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
                <div>
                    <h1>Consultations en Cours</h1>
                    <p>Vos consultations actuellement en cours</p>
                </div>
                <div>
                    <a href="{{ route('consultations.index') }}" class="btn btn-primary">Retour aux Consultations</a>
                </div>
            </div>

            @if($consultations->count() > 0)
                <div class="consultations-grid">
                    @foreach($consultations as $consultation)
                        <div class="consultation-card">
                            <div class="consultation-header">
                                <div class="patient-info">
                                    <h3>{{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}</h3>
                                    <div class="consultation-date">
                                        {{ \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y') }} 
                                        à {{ $consultation->consultation_time }}
                                    </div>
                                </div>
                                <div>
                                    <span class="examination-status status-in_progress">En cours</span>
                                </div>
                            </div>

                            <div class="consultation-details">
                                <div class="detail-row">
                                    <span class="detail-label">Symptômes :</span>
                                    <span class="detail-value">{{ $consultation->symptoms }}</span>
                                </div>
                                
                                @if($consultation->diagnosis)
                                <div class="detail-row">
                                    <span class="detail-label">Diagnostic :</span>
                                    <span class="detail-value">{{ $consultation->diagnosis }}</span>
                                </div>
                                @endif
                                
                                @if($consultation->treatment_plan)
                                <div class="detail-row">
                                    <span class="detail-label">Plan de traitement :</span>
                                    <span class="detail-value">{{ $consultation->treatment_plan }}</span>
                                </div>
                                @endif
                                
                                @if($consultation->notes)
                                <div class="detail-row">
                                    <span class="detail-label">Notes :</span>
                                    <span class="detail-value">{{ $consultation->notes }}</span>
                                </div>
                                @endif
                            </div>

                            @if($consultation->examinations->count() > 0)
                                <div class="examinations-section">
                                    <h4>Examens demandés :</h4>
                                    @foreach($consultation->examinations as $examination)
                                        <div class="examination-item">
                                            <strong>{{ $examination->examination_name }}</strong>
                                            <span class="examination-status status-{{ $examination->status }}">
                                                {{ ucfirst(str_replace('_', ' ', $examination->status)) }}
                                            </span>
                                            @if($examination->result)
                                                <br><small>Résultat: {{ $examination->result }}</small>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="actions-section">
                                <a href="{{ route('consultations.show', $consultation) }}" class="btn btn-primary">
                                    Continuer Consultation
                                </a>
                                @if($consultation->examinations->count() == 0)
                                    <a href="{{ route('consultations.add-examinations', $consultation) }}" class="btn btn-success">
                                        Ajouter Examens
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('consultations.complete', $consultation) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Êtes-vous sûr de vouloir terminer cette consultation ?')">
                                        Terminer Consultation
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-consultations">
                    <h3>Aucune consultation en cours</h3>
                    <p>Vous n'avez pas de consultations actuellement en cours.</p>
                    <a href="{{ route('consultations.index') }}" class="btn btn-primary">Voir mes consultations</a>
                </div>
            @endif
        </div>
    </main>
</body>
</html> 