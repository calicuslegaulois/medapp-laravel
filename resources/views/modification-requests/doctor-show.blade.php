<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails de la Demande - MediCare</title>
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
        .btn-success { 
            background: linear-gradient(135deg, #28a745, #20c997); 
            color: white; 
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
        }
        .btn-danger { 
            background: linear-gradient(135deg, #dc3545, #c82333); 
            color: white; 
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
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
        
        .info-grid {
            display: grid;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .info-section {
            background: rgba(102, 126, 234, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid #667eea;
        }
        
        .info-title {
            font-weight: 600;
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .info-item {
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        
        .info-label {
            font-weight: 600;
            color: #4a5568;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        
        .changes-section {
            background: rgba(255, 193, 7, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #ffc107;
        }
        
        .changes-title {
            font-weight: 600;
            color: #856404;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .change-item {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
        }
        
        .doctor-response {
            background: rgba(33, 150, 243, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #2196f3;
        }
        
        .doctor-response-title {
            font-weight: 600;
            color: #1976d2;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }
        
        .decision-section {
            background: rgba(255, 255, 255, 0.9);
            padding: 2rem;
            border-radius: 12px;
            margin-top: 2rem;
            border: 2px solid #e2e8f0;
        }
        
        .decision-title {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Détails de la Demande</div>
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
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-file-alt"></i>
                    Demande de Modification #{{ $modificationRequest->id }}
                </div>

                <!-- Informations générales -->
                <div class="info-grid">
                    <div class="info-section">
                        <div class="info-title">
                            <i class="fas fa-info-circle"></i> Informations Générales
                        </div>
                        <div class="info-item">
                            <span class="info-label">Statut:</span>
                            <span class="status-badge status-{{ $modificationRequest->status }}">
                                {{ $modificationRequest->status_label }}
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Date de création:</span>
                            {{ $modificationRequest->created_at->format('d/m/Y à H:i') }}
                        </div>
                        @if($modificationRequest->processed_at)
                        <div class="info-item">
                            <span class="info-label">Date de traitement:</span>
                            {{ $modificationRequest->processed_at->format('d/m/Y à H:i') }}
                        </div>
                        @endif
                        <div class="info-item">
                            <span class="info-label">Patient:</span>
                            {{ $modificationRequest->patient->first_name }} {{ $modificationRequest->patient->last_name }}
                        </div>
                    </div>

                    <div class="info-section">
                        <div class="info-title">
                            <i class="fas fa-user"></i> Informations du Dossier
                        </div>
                        <div class="info-item">
                            <span class="info-label">Statut du dossier:</span>
                            {{ $modificationRequest->medicalRecord->status_label }}
                        </div>
                        <div class="info-item">
                            <span class="info-label">Validé le:</span>
                            {{ $modificationRequest->medicalRecord->reviewed_at ? $modificationRequest->medicalRecord->reviewed_at->format('d/m/Y à H:i') : 'Non spécifié' }}
                        </div>
                    </div>
                </div>

                <!-- Détails de la demande -->
                <div class="info-section">
                    <div class="info-title">
                        <i class="fas fa-comment"></i> Détails de la demande du patient
                    </div>
                    <div style="background: white; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                        {{ $modificationRequest->request_details }}
                    </div>
                </div>

                <!-- Modifications demandées -->
                <div class="changes-section">
                    <div class="changes-title">
                        <i class="fas fa-list"></i> Modifications demandées ({{ count($modificationRequest->requested_changes) }})
                    </div>
                    @foreach($modificationRequest->requested_changes as $index => $change)
                        <div class="change-item">
                            <strong>Modification #{{ $index + 1 }}:</strong><br>
                            {{ $change }}
                        </div>
                    @endforeach
                </div>

                <!-- Réponse du médecin -->
                @if($modificationRequest->doctor_notes)
                    <div class="doctor-response">
                        <div class="doctor-response-title">
                            <i class="fas fa-user-md"></i> Votre réponse
                        </div>
                        <div style="background: white; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                            {{ $modificationRequest->doctor_notes }}
                        </div>
                    </div>
                @endif

                <!-- Section de décision -->
                @if($modificationRequest->isPending())
                    <div class="decision-section">
                        <div class="decision-title">
                            <i class="fas fa-gavel"></i> Prendre une décision
                        </div>
                        
                        <!-- Approuver la demande -->
                        <form method="POST" action="{{ route('modification-requests.approve', $modificationRequest) }}" style="margin-bottom: 2rem;">
                            @csrf
                            <div class="form-group">
                                <label for="approve_notes" class="form-label">
                                    <i class="fas fa-check-circle"></i> Notes (optionnel)
                                </label>
                                <textarea 
                                    id="approve_notes" 
                                    name="doctor_notes" 
                                    class="form-input form-textarea" 
                                    placeholder="Ajoutez des notes pour le patient..."
                                >{{ old('doctor_notes') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Approuver la demande
                            </button>
                        </form>
                        
                        <!-- Rejeter la demande -->
                        <form method="POST" action="{{ route('modification-requests.reject', $modificationRequest) }}">
                            @csrf
                            <div class="form-group">
                                <label for="reject_notes" class="form-label">
                                    <i class="fas fa-times-circle"></i> Raison du rejet *
                                </label>
                                <textarea 
                                    id="reject_notes" 
                                    name="doctor_notes" 
                                    class="form-input form-textarea" 
                                    required
                                    placeholder="Expliquez pourquoi vous rejetez cette demande..."
                                >{{ old('doctor_notes') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times"></i> Rejeter la demande
                            </button>
                        </form>
                    </div>
                @endif

                @if($modificationRequest->isApproved())
                    <div class="decision-section">
                        <div class="decision-title">
                            <i class="fas fa-edit"></i> Modifier le dossier médical
                        </div>
                        <p style="margin-bottom: 1rem; color: #155724;">
                            <i class="fas fa-info-circle"></i> 
                            Cette demande a été approuvée. Vous pouvez maintenant modifier le dossier médical du patient.
                        </p>
                        <a href="{{ route('modification-requests.edit-medical-record', $modificationRequest) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Modifier le dossier médical
                        </a>
                    </div>
                @endif

                <!-- Actions -->
                <div class="actions">
                    <a href="{{ route('modification-requests.doctor-index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour à la liste
                    </a>
                    <a href="{{ route('medical-records.doctor-view', $modificationRequest->medicalRecord) }}" class="btn btn-primary">
                        <i class="fas fa-folder"></i> Voir le dossier médical
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html> 