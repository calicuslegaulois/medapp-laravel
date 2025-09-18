<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails Patient - MediCare</title>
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
        
        .patient-header {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .patient-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }}, {{ auth()->user()->role === 'specialist' ? '#5a32a3' : '#218838' }});
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
        }
        
        .patient-info h1 {
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            margin-bottom: 0.5rem;
        }
        
        .patient-details {
            color: #666;
            margin-bottom: 1rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .stat-card {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: #666;
            margin-top: 0.25rem;
        }
        
        .appointments-section {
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
        
        .appointment-card {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            margin-bottom: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .appointment-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .appointment-header {
            background: #f8f9fa;
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .appointment-date {
            font-weight: bold;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
        }
        
        .appointment-status {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-completed { background: #d4edda; color: #155724; }
        .status-approved { background: #d1ecf1; color: #0c5460; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .appointment-body {
            padding: 1rem;
        }
        
        .appointment-details {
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
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.25rem;
        }
        
        .detail-value {
            font-weight: bold;
        }
        
        .consultation-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1rem;
        }
        
        .consultation-title {
            font-weight: bold;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            margin-bottom: 0.5rem;
        }
        
        .examinations-list, .prescriptions-list {
            margin-top: 1rem;
        }
        
        .examination-item, .prescription-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .examination-name, .prescription-name {
            font-weight: bold;
        }
        
        .examination-status, .prescription-status {
            padding: 0.25rem 0.5rem;
            border-radius: 10px;
            font-size: 0.7rem;
        }
        
        .btn-view-details {
            background: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        
        .btn-view-details:hover {
            background: {{ auth()->user()->role === 'specialist' ? '#5a32a3' : '#218838' }};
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
        
        .empty-appointments {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .empty-icon {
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
                    <a href="{{ route('my-patients.index') }}" class="btn btn-secondary">Mes Patients</a>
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
            <a href="{{ route('my-patients.index') }}" class="back-btn">← Retour à la liste</a>
            
            <div class="patient-header">
                <div class="patient-avatar">👤</div>
                <div class="patient-info">
                    <h1>{{ $patient->first_name }} {{ $patient->last_name }}</h1>
                    <div class="patient-details">
                        <p><strong>Email:</strong> {{ $patient->email }}</p>
                        <p><strong>Téléphone:</strong> {{ $patient->phone ?? 'Non renseigné' }}</p>
                        <p><strong>Date de naissance:</strong> {{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</p>
                    </div>
                    
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['total_appointments'] }}</div>
                            <div class="stat-label">Total Rendez-vous</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['completed_appointments'] }}</div>
                            <div class="stat-label">Terminés</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['total_consultations'] }}</div>
                            <div class="stat-label">Consultations</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['total_examinations'] }}</div>
                            <div class="stat-label">Examens</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['total_prescriptions'] }}</div>
                            <div class="stat-label">Prescriptions</div>
                        </div>
                        @if($stats['first_appointment'])
                        <div class="stat-card">
                            <div class="stat-number">{{ $stats['first_appointment']->format('d/m/Y') }}</div>
                            <div class="stat-label">Premier RDV</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="appointments-section">
                <h2 class="section-title">📅 Historique des Rendez-vous</h2>
                
                @if($appointments->count() > 0)
                    @foreach($appointments as $appointment)
                        <div class="appointment-card">
                            <div class="appointment-header">
                                <div class="appointment-date">
                                    📅 {{ $appointment->appointment_date->format('d/m/Y') }} à {{ $appointment->appointment_time }}
                                </div>
                                <div class="appointment-status status-{{ $appointment->status }}">
                                    {{ $appointment->status_label }}
                                </div>
                            </div>
                            
                            <div class="appointment-body">
                                <div class="appointment-details">
                                    <div class="detail-item">
                                        <div class="detail-label">Type de rendez-vous</div>
                                        <div class="detail-value">{{ $appointment->type_label }}</div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Raison</div>
                                        <div class="detail-value">{{ $appointment->reason ?? 'Non spécifiée' }}</div>
                                    </div>
                                    @if($appointment->specialty)
                                    <div class="detail-item">
                                        <div class="detail-label">Spécialité</div>
                                        <div class="detail-value">{{ $appointment->specialty }}</div>
                                    </div>
                                    @endif
                                </div>
                                
                                @if($appointment->consultation)
                                    <div class="consultation-info">
                                        <div class="consultation-title">🏥 Consultation du {{ $appointment->consultation->consultation_date->format('d/m/Y') }}</div>
                                        
                                        @if($appointment->consultation->symptoms)
                                        <div class="detail-item">
                                            <div class="detail-label">Symptômes</div>
                                            <div class="detail-value">{{ $appointment->consultation->symptoms }}</div>
                                        </div>
                                        @endif
                                        
                                        @if($appointment->consultation->diagnosis)
                                        <div class="detail-item">
                                            <div class="detail-label">Diagnostic</div>
                                            <div class="detail-value">{{ $appointment->consultation->diagnosis }}</div>
                                        </div>
                                        @endif
                                        
                                        @if($appointment->consultation->treatment_plan)
                                        <div class="detail-item">
                                            <div class="detail-label">Plan de traitement</div>
                                            <div class="detail-value">{{ $appointment->consultation->treatment_plan }}</div>
                                        </div>
                                        @endif
                                        
                                        @if($appointment->consultation->examinations->count() > 0)
                                        <div class="examinations-list">
                                            <div class="detail-label">🔬 Examens prescrits:</div>
                                            @foreach($appointment->consultation->examinations as $examination)
                                                <div class="examination-item">
                                                    <div class="examination-name">{{ $examination->examination_type }}</div>
                                                    <div class="examination-status status-{{ $examination->status }}">
                                                        {{ $examination->status_label }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        @endif
                                        
                                        @if($appointment->consultation->prescriptions->count() > 0)
                                        <div class="prescriptions-list">
                                            <div class="detail-label">💊 Prescriptions:</div>
                                            @foreach($appointment->consultation->prescriptions as $prescription)
                                                <div class="prescription-item">
                                                    <div class="prescription-name">Prescription #{{ $prescription->id }}</div>
                                                    <div class="prescription-status status-completed">
                                                        {{ $prescription->prescription_date->format('d/m/Y') }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        @endif
                                    </div>
                                @else
                                    <div class="consultation-info">
                                        <p>Aucune consultation associée à ce rendez-vous.</p>
                                    </div>
                                @endif
                                
                                <div style="text-align: right; margin-top: 1rem;">
                                    <a href="{{ route('my-patients.appointment-details', [$patient->id, $appointment->id]) }}" class="btn-view-details">
                                        Voir les détails complets
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-appointments">
                        <div class="empty-icon">📅</div>
                        <h3>Aucun rendez-vous trouvé</h3>
                        <p>Ce patient n'a pas encore de rendez-vous avec vous.</p>
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html> 