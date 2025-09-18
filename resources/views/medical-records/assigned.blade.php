<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dossiers Médicaux Assignés - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
        }
        .header { 
            background: #28a745; 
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
            display: inline-block;
            margin: 0.25rem;
        }
        .btn-primary { background: #28a745; color: white; }
        .btn-secondary { background: rgba(255,255,255,0.2); color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn:hover { opacity: 0.8; }
        
        .main-content { padding: 2rem 0; }
        .card { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .card-title { 
            font-size: 1.5rem; 
            font-weight: bold; 
            margin-bottom: 1rem;
            color: #28a745;
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .status-submitted { background: #ffc107; color: #333; }
        .status-under_review { background: #17a2b8; color: white; }
        .status-approved { background: #28a745; color: white; }
        .status-rejected { background: #dc3545; color: white; }
        
        .records-grid {
            display: grid;
            gap: 1.5rem;
        }
        .record-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #28a745;
            transition: transform 0.3s ease;
        }
        .record-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .record-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .patient-info {
            font-weight: bold;
            color: #28a745;
            font-size: 1.1rem;
        }
        .record-details {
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
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
        }
        .detail-value {
            color: #333;
        }
        .record-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Dossiers Assignés</div>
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
            @if(session('success'))
                <div class="alert alert-info">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-title">📋 Dossiers Médicaux Assignés</div>
                
                @if($assignedRecords->isEmpty())
                    <div class="alert alert-warning">
                        <strong>Aucun dossier assigné :</strong> Vous n'avez actuellement aucun dossier médical à valider.
                    </div>
                @else
                    <p style="margin-bottom: 2rem; color: #666;">
                        Voici les dossiers médicaux qui vous ont été assignés pour validation.
                    </p>

                    <div class="records-grid">
                        @foreach($assignedRecords as $record)
                            <div class="record-card">
                                <div class="record-header">
                                    <div class="patient-info">
                                        {{ $record->patient->first_name }} {{ $record->patient->last_name }}
                                    </div>
                                    <div class="status-badge status-{{ $record->status }}">
                                        {{ $record->status_label }}
                                    </div>
                                </div>

                                <div class="record-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Email</span>
                                        <span class="detail-value">{{ $record->patient->email }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Téléphone</span>
                                        <span class="detail-value">{{ $record->patient->phone ?? 'Non renseigné' }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Date de soumission</span>
                                        <span class="detail-value">
                                            {{ $record->submitted_at ? $record->submitted_at->format('d/m/Y H:i') : 'Non soumis' }}
                                        </span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Nationalité</span>
                                        <span class="detail-value">{{ $record->nationality }}</span>
                                    </div>
                                    @if($record->profession)
                                    <div class="detail-item">
                                        <span class="detail-label">Profession</span>
                                        <span class="detail-value">{{ $record->profession }}</span>
                                    </div>
                                    @endif
                                    @if($record->blood_type)
                                    <div class="detail-item">
                                        <span class="detail-label">Groupe sanguin</span>
                                        <span class="detail-value">{{ $record->blood_type }}</span>
                                    </div>
                                    @endif
                                </div>

                                @if($record->allergies)
                                <div style="margin-bottom: 1rem;">
                                    <strong>Allergies :</strong> {{ Str::limit($record->allergies, 100) }}
                                </div>
                                @endif

                                @if($record->medical_history)
                                <div style="margin-bottom: 1rem;">
                                    <strong>Antécédents médicaux :</strong> {{ Str::limit($record->medical_history, 100) }}
                                </div>
                                @endif

                                <div class="record-actions">
                                    <a href="{{ route('medical-records.review', $record) }}" class="btn btn-primary">
                                        📋 Examiner le dossier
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