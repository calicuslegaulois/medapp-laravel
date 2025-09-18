<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consultation - MediCare</title>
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
        .btn-success { 
            background: linear-gradient(135deg, #48bb78, #38a169); 
            color: white; 
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
        }
        .btn-warning { 
            background: linear-gradient(135deg, #ed8936, #dd6b20); 
            color: white; 
            box-shadow: 0 4px 15px rgba(237, 137, 54, 0.4);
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
        
        .patient-header {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            border: 2px solid rgba(102, 126, 234, 0.2);
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .patient-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: 700;
        }
        
        .patient-info h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        .patient-info p {
            color: #4a5568;
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }
        
        .consultation-details {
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
        
        .consultation-content {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #667eea;
        }
        .consultation-content h4 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .consultation-content p {
            color: #4a5568;
            line-height: 1.6;
            font-size: 1rem;
        }
        
        .examinations-section {
            margin-top: 2rem;
        }
        
        .examinations-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .examinations-grid {
            display: grid;
            gap: 1rem;
        }
        
        .examination-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.3);
            transition: all 0.3s ease;
        }
        .examination-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .examination-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .examination-type {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #2d3748;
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
        .status-completed { background: linear-gradient(135deg, #48bb78, #38a169); color: white; }
        
        .examination-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .examination-description {
            background: rgba(102, 126, 234, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 3px solid #667eea;
        }
        
        .examination-result {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.1));
            padding: 1rem;
            border-radius: 8px;
            border-left: 3px solid #48bb78;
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
        
        .actions-section {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 2rem;
        }
        
        /* Styles pour la section du dossier médical */
        .medical-record-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.05));
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            border: 2px solid rgba(102, 126, 234, 0.1);
        }
        
        .medical-record-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .medical-record-section .detail-section {
            background: linear-gradient(135deg, rgba(255,255,255,0.95), rgba(255,255,255,0.85));
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.4);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .medical-record-section .detail-section h4 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-bottom: 2px solid rgba(102, 126, 234, 0.2);
            padding-bottom: 0.5rem;
        }
        
        .medical-record-section .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .medical-record-section .detail-item:last-child {
            border-bottom: none;
        }
        
        .medical-record-section .detail-label {
            font-weight: 600;
            color: #4a5568;
            min-width: 140px;
        }
        
        .medical-record-section .detail-value {
            color: #2d3748;
            font-weight: 500;
            text-align: right;
            max-width: 200px;
            word-wrap: break-word;
        }
        
        .alert-warning {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .alert-warning h4 {
            color: #856404;
            margin-bottom: 0.5rem;
        }
        
        .alert-warning p {
            color: #856404;
            margin-bottom: 1rem;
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
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-stethoscope"></i>
                    MediCare - Consultation
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-md"></i> Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    @if(auth()->user()->specialty)
                        <span style="color: #3182ce; font-weight: 600;">({{ ucfirst(auth()->user()->specialty) }})</span>
                    @endif
                    <a href="{{ route('consultations.index') }}" class="btn btn-secondary">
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

            @if(session('info'))
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    {{ session('info') }}
                </div>
            @endif

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-stethoscope"></i>
                    Consultation du {{ $consultation->consultation_date->format('d/m/Y') }}
                </div>

                <!-- Informations du patient -->
                <div class="patient-header">
                    <div class="patient-avatar">
                        {{ strtoupper(substr($consultation->patient->first_name, 0, 1) . substr($consultation->patient->last_name, 0, 1)) }}
                    </div>
                    <div class="patient-info">
                        <h3>{{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}</h3>
                        <p><i class="fas fa-envelope"></i> {{ $consultation->patient->email }}</p>
                        <p><i class="fas fa-phone"></i> {{ $consultation->patient->phone }}</p>
                        <p><i class="fas fa-calendar"></i> {{ $consultation->patient->date_of_birth ? $consultation->patient->date_of_birth->format('d/m/Y') : 'Non renseigné' }}</p>
                    </div>
                </div>

                <!-- Détails de la consultation -->
                <div class="consultation-details">
                    <div class="detail-section">
                        <h4><i class="fas fa-calendar-alt"></i> Informations de la Consultation</h4>
                        <div class="detail-item">
                            <span class="detail-label">Date</span>
                            <span class="detail-value">{{ $consultation->consultation_date->format('d/m/Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Heure</span>
                            <span class="detail-value">{{ $consultation->consultation_time }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Statut</span>
                            <span class="detail-value">{{ $consultation->status_label }}</span>
                        </div>
                        @if($consultation->completed_at)
                        <div class="detail-item">
                            <span class="detail-label">Terminée le</span>
                            <span class="detail-value">{{ $consultation->completed_at->format('d/m/Y à H:i') }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="detail-section">
                        <h4><i class="fas fa-clock"></i> Informations du Rendez-vous</h4>
                        <div class="detail-item">
                            <span class="detail-label">Type</span>
                            <span class="detail-value">{{ $consultation->appointment->type_label }}</span>
                        </div>
                        @if($consultation->appointment->specialty)
                        <div class="detail-item">
                            <span class="detail-label">Spécialité</span>
                            <span class="detail-value">{{ ucfirst($consultation->appointment->specialty) }}</span>
                        </div>
                        @endif
                        <div class="detail-item">
                            <span class="detail-label">Raison</span>
                            <span class="detail-value">{{ $consultation->appointment->reason }}</span>
                        </div>
                    </div>
                </div>

                <!-- Dossier médical du patient -->
                @if($consultation->patient->medicalRecord)
                <div class="medical-record-section">
                    <h3 style="color: #2d3748; font-size: 1.5rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-folder-medical"></i> Dossier Médical du Patient
                    </h3>
                    
                    <div class="medical-record-grid">
                        <!-- Informations d'identification -->
                        <div class="detail-section">
                            <h4><i class="fas fa-id-card"></i> Informations d'Identification</h4>
                            <div class="detail-item">
                                <span class="detail-label">Nationalité</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->nationality ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Numéro CNI</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->cni_number ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Profession</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->profession ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Situation familiale</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->family_situation ?? 'Non renseigné' }}</span>
                            </div>
                        </div>

                        <!-- Contact d'urgence -->
                        <div class="detail-section">
                            <h4><i class="fas fa-phone"></i> Contact d'Urgence</h4>
                            <div class="detail-item">
                                <span class="detail-label">Nom</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->emergency_contact_name ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Lien</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->emergency_contact_relation ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Téléphone</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->emergency_contact_phone ?? 'Non renseigné' }}</span>
                            </div>
                        </div>

                        <!-- Informations médicales -->
                        <div class="detail-section">
                            <h4><i class="fas fa-heartbeat"></i> Informations Médicales</h4>
                            <div class="detail-item">
                                <span class="detail-label">Groupe sanguin</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->blood_group ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Allergies</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->allergies ?? 'Aucune' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Antécédents médicaux</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->medical_history ?? 'Aucun' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Antécédents chirurgicaux</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->surgical_history ?? 'Aucun' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Antécédents familiaux</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->family_history ?? 'Aucun' }}</span>
                            </div>
                        </div>

                        <!-- Constantes vitales -->
                        <div class="detail-section">
                            <h4><i class="fas fa-chart-line"></i> Constantes Vitales</h4>
                            <div class="detail-item">
                                <span class="detail-label">Taille</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->height ?? 'Non renseigné' }} cm</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Poids</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->weight ?? 'Non renseigné' }} kg</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">IMC</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->bmi ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Tension artérielle</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->blood_pressure ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Fréquence cardiaque</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->heart_rate ?? 'Non renseigné' }} bpm</span>
                            </div>
                        </div>

                        <!-- Informations complémentaires -->
                        <div class="detail-section">
                            <h4><i class="fas fa-info-circle"></i> Informations Complémentaires</h4>
                            <div class="detail-item">
                                <span class="detail-label">Langues parlées</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->languages ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Religion</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->religion ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Préférences culturelles</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->cultural_preferences ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Situation économique</span>
                                <span class="detail-value">{{ $consultation->patient->medicalRecord->economic_situation ?? 'Non renseigné' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bouton pour voir le dossier complet -->
                    <div style="text-align: center; margin-top: 2rem;">
                        <a href="{{ route('medical-records.review', $consultation->patient->medicalRecord) }}" class="btn btn-primary">
                            <i class="fas fa-eye"></i> Voir le Dossier Complet
                        </a>
                    </div>
                </div>
                @else
                <div class="medical-record-section">
                    <div class="alert alert-warning" style="background: linear-gradient(135deg, #fff3cd, #ffeaa7); color: #856404; padding: 1.5rem; border-radius: 12px; border: 1px solid #ffeaa7; text-align: center;">
                        <i class="fas fa-exclamation-triangle" style="font-size: 1.5rem; margin-bottom: 1rem;"></i>
                        <h4 style="margin-bottom: 0.5rem;">Aucun dossier médical disponible</h4>
                        <p style="margin-bottom: 1rem;">Ce patient n'a pas encore de dossier médical dans le système.</p>
                        <a href="{{ route('medical-records.assigned') }}" class="btn btn-warning">
                            <i class="fas fa-plus"></i> Créer un Dossier Médical
                        </a>
                    </div>
                </div>
                @endif

                <!-- Contenu de la consultation -->
                <div class="consultation-content">
                    <h4><i class="fas fa-notes-medical"></i> Symptômes</h4>
                    <p>{{ $consultation->symptoms }}</p>
                </div>

                @if($consultation->diagnosis)
                <div class="consultation-content">
                    <h4><i class="fas fa-search"></i> Diagnostic</h4>
                    <p>{{ $consultation->diagnosis }}</p>
                </div>
                @endif

                @if($consultation->treatment_plan)
                <div class="consultation-content">
                    <h4><i class="fas fa-pills"></i> Plan de Traitement</h4>
                    <p>{{ $consultation->treatment_plan }}</p>
                </div>
                @endif

                @if($consultation->notes)
                <div class="consultation-content">
                    <h4><i class="fas fa-sticky-note"></i> Notes</h4>
                    <p>{{ $consultation->notes }}</p>
                </div>
                @endif

                <!-- Section des examens -->
                <div class="examinations-section">
                    <div class="examinations-header">
                        <h3 style="color: #2d3748; font-size: 1.5rem;">
                            <i class="fas fa-flask"></i> Examens Demandés
                        </h3>
                        @if($consultation->isInProgress())
                        <a href="{{ route('consultations.add-examinations', $consultation) }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Ajouter des Examens
                        </a>
                        @endif
                    </div>

                    @if($consultation->examinations->isEmpty())
                        <div class="empty-state">
                            <i class="fas fa-flask"></i>
                            <h3>Aucun examen demandé</h3>
                            <p>Vous n'avez pas encore demandé d'examens pour cette consultation.</p>
                        </div>
                    @else
                        <div class="examinations-grid">
                            @foreach($consultation->examinations as $examination)
                                <div class="examination-card">
                                    <div class="examination-header">
                                        <div class="examination-type">
                                            <i class="fas fa-{{ $examination->examination_type == 'blood' ? 'tint' : ($examination->examination_type == 'urine' ? 'droplet' : 'microscope') }}"></i>
                                            {{ $examination->examination_name }}
                                        </div>
                                        <div class="status-badge status-{{ $examination->status }}">
                                            {{ $examination->status_label }}
                                        </div>
                                    </div>

                                    <div class="examination-details">
                                        <div class="detail-item">
                                            <span class="detail-label">Type</span>
                                            <span class="detail-value">{{ $examination->type_label }}</span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Demandé le</span>
                                            <span class="detail-value">{{ $examination->requested_at->format('d/m/Y à H:i') }}</span>
                                        </div>
                                        @if($examination->laborantin)
                                        <div class="detail-item">
                                            <span class="detail-label">Laborantin</span>
                                            <span class="detail-value">{{ $examination->laborantin->first_name }} {{ $examination->laborantin->last_name }}</span>
                                        </div>
                                        @endif
                                    </div>

                                    @if($examination->description)
                                    <div class="examination-description">
                                        <strong>Description :</strong> {{ $examination->description }}
                                    </div>
                                    @endif

                                    @if($examination->isCompleted())
                                    <div class="examination-result">
                                        <strong>Résultat :</strong> {{ $examination->result_label }}
                                        @if($examination->result_notes)
                                        <br><strong>Notes :</strong> {{ $examination->result_notes }}
                                        @endif
                                        <br><strong>Complété le :</strong> {{ $examination->completed_at->format('d/m/Y à H:i') }}
                                    </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="actions-section">
                    @if($consultation->isInProgress())
                        <a href="{{ route('consultations.edit', $consultation) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <form method="POST" action="{{ route('consultations.complete', $consultation) }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Terminer la Consultation
                            </button>
                        </form>
                    @elseif($consultation->isCompleted())
                        <div style="color: #38a169; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-check-circle"></i>
                            Consultation terminée le {{ $consultation->completed_at->format('d/m/Y à H:i') }}
                        </div>
                        
                        <!-- Bouton pour créer une prescription si des examens sont terminés -->
                        @if($consultation->examinations->where('status', 'completed')->count() > 0)
                            <a href="{{ route('prescriptions.create', ['consultation_id' => $consultation->id]) }}" class="btn btn-primary">
                                <i class="fas fa-pills"></i> Créer une Prescription
                            </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </main>
</body>
</html> 