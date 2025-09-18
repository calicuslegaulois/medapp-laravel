<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Patient - Secrétaire</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .patient-info {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .patient-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .patient-avatar {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .patient-name {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .patient-number {
            font-size: 1.1rem;
            opacity: 0.8;
        }

        .patient-body {
            padding: 2rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .info-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 500;
            color: #666;
        }

        .info-value {
            color: #333;
            text-align: right;
            font-weight: 500;
        }

        .medical-record-status {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-none {
            background: #f8d7da;
            color: #721c24;
        }

        .appointments-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .section-header {
            background: #f8f9fa;
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            border-radius: 15px 15px 0 0;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .appointments-list {
            padding: 1.5rem;
        }

        .appointment-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }

        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .appointment-date {
            font-weight: bold;
            color: #333;
        }

        .appointment-status {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .appointment-details {
            color: #666;
            font-size: 0.9rem;
        }

        .actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #666;
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .empty-text {
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👤 Détails du Patient</h1>
            <p>Informations complètes sur le patient</p>
        </div>

        <div class="patient-info">
            <div class="patient-header">
                <div class="patient-avatar">
                    👤
                </div>
                <div class="patient-name">
                    {{ $patient->first_name }} {{ $patient->last_name }}
                </div>
                <div class="patient-number">
                    Patient #{{ $patient->id }}
                </div>
            </div>
            
            <div class="patient-body">
                <div class="info-grid">
                    <div class="info-card">
                        <div class="card-title">
                            📞 Coordonnées Personnelles
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $patient->email }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Téléphone</span>
                            <span class="info-value">{{ $patient->phone ?? 'Non renseigné' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Genre</span>
                            <span class="info-value">{{ $patient->gender === 'M' ? 'Masculin' : 'Féminin' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Date de naissance</span>
                            <span class="info-value">{{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</span>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="card-title">
                            📋 Dossier Médical
                        </div>
                        
                        @if($patient->medicalRecord)
                            <div class="info-item">
                                <span class="info-label">Statut</span>
                                <span class="medical-record-status status-{{ $patient->medicalRecord->status }}">
                                    {{ $patient->medicalRecord->status === 'approved' ? 'Approuvé' : 'En attente' }}
                                </span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Créé le</span>
                                <span class="info-value">{{ $patient->medicalRecord->created_at->format('d/m/Y') }}</span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Mis à jour le</span>
                                <span class="info-value">{{ $patient->medicalRecord->updated_at->format('d/m/Y') }}</span>
                            </div>
                        @else
                            <div class="info-item">
                                <span class="info-label">Statut</span>
                                <span class="medical-record-status status-none">Aucun dossier</span>
                            </div>
                        @endif
                    </div>

                    <div class="info-card">
                        <div class="card-title">
                            📅 Rendez-vous
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Total</span>
                            <span class="info-value">{{ $patient->patientAppointments->count() }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">En attente</span>
                            <span class="info-value">{{ $patient->patientAppointments->where('status', 'pending')->count() }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Approuvés</span>
                            <span class="info-value">{{ $patient->patientAppointments->where('status', 'approved')->count() }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Rejetés</span>
                            <span class="info-value">{{ $patient->patientAppointments->where('status', 'rejected')->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($patient->patientAppointments->count() > 0)
            <div class="appointments-section">
                <div class="section-header">
                    <div class="section-title">
                        📅 Historique des Rendez-vous
                    </div>
                </div>
                
                <div class="appointments-list">
                    @foreach($patient->patientAppointments->sortByDesc('appointment_date') as $appointment)
                        <div class="appointment-item">
                            <div class="appointment-header">
                                <div class="appointment-date">
                                    {{ $appointment->appointment_date->format('d/m/Y') }} à {{ $appointment->appointment_time }}
                                </div>
                                <div class="appointment-status status-{{ $appointment->status }}">
                                    {{ $appointment->status === 'pending' ? 'En attente' : ($appointment->status === 'approved' ? 'Approuvé' : 'Rejeté') }}
                                </div>
                            </div>
                            <div class="appointment-details">
                                <strong>Médecin :</strong> Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}
                                @if($appointment->doctor->role === 'specialist')
                                    (Spécialiste)
                                @else
                                    (Généraliste)
                                @endif
                                <br>
                                <strong>Type :</strong> {{ $appointment->appointment_type }}
                                @if($appointment->reason)
                                    <br>
                                    <strong>Raison :</strong> {{ $appointment->reason }}
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="appointments-section">
                <div class="section-header">
                    <div class="section-title">
                        📅 Historique des Rendez-vous
                    </div>
                </div>
                
                <div class="empty-state">
                    <div class="empty-icon">📅</div>
                    <div class="empty-text">Aucun rendez-vous enregistré pour ce patient.</div>
                </div>
            </div>
        @endif

        <div class="actions">
            <a href="{{ route('secretaire.patients.index') }}" class="btn btn-secondary">
                ← Retour à la liste
            </a>
            
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                🏠 Dashboard
            </a>
        </div>
    </div>
</body>
</html> 