<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails Rendez-vous - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
        }
        .header { 
            background: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }}; 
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
        
        .main-content { padding: 2rem 0; }
        
        .appointment-header {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .appointment-title {
            font-size: 2rem;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            margin-bottom: 1rem;
        }
        
        .appointment-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .meta-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
        }
        
        .meta-label {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        .meta-value {
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        
        .status-completed { background: #d4edda; color: #155724; }
        .status-approved { background: #d1ecf1; color: #0c5460; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.5rem;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .consultation-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .detail-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
        }
        
        .detail-title {
            font-weight: bold;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            margin-bottom: 0.5rem;
        }
        
        .detail-content {
            line-height: 1.6;
        }
        
        .examinations-grid, .prescriptions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }
        
        .examination-card, .prescription-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .examination-card:hover, .prescription-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .card-title {
            font-weight: bold;
            font-size: 1.1rem;
        }
        
        .medications-list {
            margin-top: 1rem;
        }
        
        .medication-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 1rem;
            margin-bottom: 0.5rem;
        }
        
        .medication-name {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .medication-details {
            font-size: 0.9rem;
            color: #666;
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
        
        .no-data {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .no-data-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    👨‍⚕️ MediCare - {{ auth()->user()->role === 'specialist' ? 'Spécialiste' : 'Médecin Généraliste' }}
                </div>
                <div class="user-info">
                    <span>Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('my-patients.show', $appointment->patient_id) }}" class="btn btn-secondary">Retour au patient</a>
                    <a href="{{ route('my-patients.index') }}" class="btn btn-secondary">Mes Patients</a>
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
            <a href="{{ route('my-patients.show', $appointment->patient_id) }}" class="back-btn">← Retour au patient</a>
            
            <div class="appointment-header">
                <h1 class="appointment-title">📅 Détails du Rendez-vous</h1>
                
                <div class="appointment-meta">
                    <div class="meta-item">
                        <div class="meta-label">Patient</div>
                        <div class="meta-value">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Date et Heure</div>
                        <div class="meta-value">{{ $appointment->appointment_date->format('d/m/Y') }} à {{ $appointment->appointment_time }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Type</div>
                        <div class="meta-value">{{ $appointment->type_label }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Statut</div>
                        <div class="meta-value">
                            <span class="status-badge status-{{ $appointment->status }}">
                                {{ $appointment->status_label }}
                            </span>
                        </div>
                    </div>
                    @if($appointment->specialty)
                    <div class="meta-item">
                        <div class="meta-label">Spécialité</div>
                        <div class="meta-value">{{ $appointment->specialty }}</div>
                    </div>
                    @endif
                </div>
                
                @if($appointment->reason)
                <div class="detail-card">
                    <div class="detail-title">Raison du rendez-vous</div>
                    <div class="detail-content">{{ $appointment->reason }}</div>
                </div>
                @endif
                
                @if($appointment->notes)
                <div class="detail-card">
                    <div class="detail-title">Notes</div>
                    <div class="detail-content">{{ $appointment->notes }}</div>
                </div>
                @endif
            </div>

            @if($appointment->consultation)
                <div class="section">
                    <h2 class="section-title">🏥 Consultation</h2>
                    
                    <div class="consultation-details">
                        <div class="detail-card">
                            <div class="detail-title">Date de consultation</div>
                            <div class="detail-content">{{ $appointment->consultation->consultation_date->format('d/m/Y') }} à {{ $appointment->consultation->consultation_time }}</div>
                        </div>
                        
                        <div class="detail-card">
                            <div class="detail-title">Statut</div>
                            <div class="detail-content">
                                <span class="status-badge status-{{ $appointment->consultation->status }}">
                                    {{ $appointment->consultation->status_label }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    @if($appointment->consultation->symptoms)
                    <div class="detail-card">
                        <div class="detail-title">Symptômes</div>
                        <div class="detail-content">{{ $appointment->consultation->symptoms }}</div>
                    </div>
                    @endif
                    
                    @if($appointment->consultation->diagnosis)
                    <div class="detail-card">
                        <div class="detail-title">Diagnostic</div>
                        <div class="detail-content">{{ $appointment->consultation->diagnosis }}</div>
                    </div>
                    @endif
                    
                    @if($appointment->consultation->treatment_plan)
                    <div class="detail-card">
                        <div class="detail-title">Plan de traitement</div>
                        <div class="detail-content">{{ $appointment->consultation->treatment_plan }}</div>
                    </div>
                    @endif
                    
                    @if($appointment->consultation->notes)
                    <div class="detail-card">
                        <div class="detail-title">Notes de consultation</div>
                        <div class="detail-content">{{ $appointment->consultation->notes }}</div>
                    </div>
                    @endif
                </div>

                @if($appointment->consultation->examinations->count() > 0)
                <div class="section">
                    <h2 class="section-title">🔬 Examens Prescrits</h2>
                    
                    <div class="examinations-grid">
                        @foreach($appointment->consultation->examinations as $examination)
                            <div class="examination-card">
                                <div class="card-header">
                                    <div class="card-title">{{ $examination->examination_type }}</div>
                                    <span class="status-badge status-{{ $examination->status }}">
                                        {{ $examination->status_label }}
                                    </span>
                                </div>
                                
                                @if($examination->description)
                                <div class="detail-content">
                                    <strong>Description:</strong> {{ $examination->description }}
                                </div>
                                @endif
                                
                                @if($examination->results)
                                <div class="detail-content">
                                    <strong>Résultats:</strong> {{ $examination->results }}
                                </div>
                                @endif
                                
                                <div class="detail-content">
                                    <strong>Date de prescription:</strong> {{ $examination->created_at->format('d/m/Y') }}
                                </div>
                                
                                @if($examination->completed_at)
                                <div class="detail-content">
                                    <strong>Date de réalisation:</strong> {{ $examination->completed_at->format('d/m/Y') }}
                                </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($appointment->consultation->prescriptions->count() > 0)
                <div class="section">
                    <h2 class="section-title">💊 Prescriptions</h2>
                    
                    <div class="prescriptions-grid">
                        @foreach($appointment->consultation->prescriptions as $prescription)
                            <div class="prescription-card">
                                <div class="card-header">
                                    <div class="card-title">Prescription #{{ $prescription->id }}</div>
                                    <div class="detail-content">{{ $prescription->prescription_date->format('d/m/Y') }}</div>
                                </div>
                                
                                @if($prescription->diagnosis)
                                <div class="detail-content">
                                    <strong>Diagnostic:</strong> {{ $prescription->diagnosis }}
                                </div>
                                @endif
                                
                                @if($prescription->notes)
                                <div class="detail-content">
                                    <strong>Notes:</strong> {{ $prescription->notes }}
                                </div>
                                @endif
                                
                                @if($prescription->medications->count() > 0)
                                <div class="medications-list">
                                    <div class="detail-title">Médicaments prescrits:</div>
                                    @foreach($prescription->medications as $medication)
                                        <div class="medication-item">
                                            <div class="medication-name">{{ $medication->medication_name }}</div>
                                            <div class="medication-details">
                                                <strong>Posologie:</strong> {{ $medication->dosage }}<br>
                                                <strong>Durée:</strong> {{ $medication->duration }}<br>
                                                <strong>Instructions:</strong> {{ $medication->instructions ?? 'Aucune instruction spécifique' }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @else
                <div class="section">
                    <div class="no-data">
                        <div class="no-data-icon">🏥</div>
                        <h3>Aucune consultation associée</h3>
                        <p>Ce rendez-vous n'a pas encore de consultation associée.</p>
                    </div>
                </div>
            @endif
        </div>
    </main>
</body>
</html> 