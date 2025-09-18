<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Examiner Rendez-vous - MediCare</title>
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
        .btn-danger { 
            background: linear-gradient(135deg, #f56565, #e53e3e); 
            color: white; 
            box-shadow: 0 4px 15px rgba(245, 101, 101, 0.4);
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
        
        .appointment-details {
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
        
        .appointment-reason {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #667eea;
        }
        .appointment-reason h4 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .appointment-reason p {
            color: #4a5568;
            line-height: 1.6;
            font-size: 1rem;
        }
        
        .decision-section {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        .decision-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .decision-tab {
            flex: 1;
            padding: 1rem;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .decision-tab.approve {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.1));
            border-color: #48bb78;
        }
        .decision-tab.reject {
            background: linear-gradient(135deg, rgba(245, 101, 101, 0.1), rgba(229, 62, 62, 0.1));
            border-color: #f56565;
        }
        .decision-tab.active {
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .decision-tab h4 {
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .decision-tab p {
            color: #4a5568;
            font-size: 0.9rem;
        }
        
        .decision-form {
            display: none;
        }
        .decision-form.active {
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
        .alert-danger { 
            background: linear-gradient(135deg, #fff5f5, #fed7d7); 
            color: #742a2a; 
            border: 2px solid #fc8181; 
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
                    <i class="fas fa-stethoscope"></i>
                    MediCare - Examiner Rendez-vous
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-md"></i> Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    @if(auth()->user()->specialty)
                        <span style="color: #3182ce; font-weight: 600;">({{ ucfirst(auth()->user()->specialty) }})</span>
                    @endif
                    <a href="{{ route('appointments.assigned') }}" class="btn btn-secondary">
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

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-eye"></i>
                    Examiner le Rendez-vous
                </div>

                <!-- Informations du patient -->
                <div class="patient-header">
                    <div class="patient-avatar">
                        {{ strtoupper(substr($appointment->patient->first_name, 0, 1) . substr($appointment->patient->last_name, 0, 1)) }}
                    </div>
                    <div class="patient-info">
                        <h3>{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</h3>
                        <p><i class="fas fa-envelope"></i> {{ $appointment->patient->email }}</p>
                        <p><i class="fas fa-phone"></i> {{ $appointment->patient->phone }}</p>
                        <p><i class="fas fa-calendar"></i> {{ $appointment->patient->date_of_birth ? $appointment->patient->date_of_birth->format('d/m/Y') : 'Non renseigné' }}</p>
                    </div>
                </div>

                <!-- Détails du rendez-vous -->
                <div class="appointment-details">
                    <div class="detail-section">
                        <h4><i class="fas fa-calendar-alt"></i> Informations du Rendez-vous</h4>
                        <div class="detail-item">
                            <span class="detail-label">Date</span>
                            <span class="detail-value">{{ $appointment->appointment_date->format('d/m/Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Heure</span>
                            <span class="detail-value">{{ $appointment->appointment_time }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Type</span>
                            <span class="detail-value">{{ $appointment->type_label }}</span>
                        </div>
                        @if($appointment->specialty)
                        <div class="detail-item">
                            <span class="detail-label">Spécialité</span>
                            <span class="detail-value">{{ ucfirst($appointment->specialty) }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="detail-section">
                        <h4><i class="fas fa-clock"></i> Informations Temporelles</h4>
                        <div class="detail-item">
                            <span class="detail-label">Créé le</span>
                            <span class="detail-value">{{ $appointment->created_at->format('d/m/Y à H:i') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Statut</span>
                            <span class="detail-value">{{ $appointment->status_label }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Jours d'attente</span>
                            <span class="detail-value">{{ $appointment->created_at->diffInDays(now()) }} jour(s)</span>
                        </div>
                    </div>
                </div>

                <!-- Raison de la consultation -->
                <div class="appointment-reason">
                    <h4><i class="fas fa-notes-medical"></i> Raison de la Consultation</h4>
                    <p>{{ $appointment->reason }}</p>
                </div>

                <!-- Section de décision -->
                <div class="decision-section">
                    <h4 style="margin-bottom: 1.5rem; color: #2d3748; font-size: 1.3rem;">
                        <i class="fas fa-gavel"></i> Prendre une Décision
                    </h4>

                    <!-- Alerte informative sur le processus automatique -->
                    <div class="alert alert-info" style="margin-bottom: 2rem;">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <strong>Processus automatique :</strong> 
                            Lorsque vous approuvez un rendez-vous, une consultation sera automatiquement créée 
                            et vous serez redirigé vers la page de consultation pour compléter les informations du patient.
                        </div>
                    </div>

                    <div class="decision-tabs">
                        <div class="decision-tab approve active" onclick="showDecisionForm('approve')">
                            <h4><i class="fas fa-check-circle"></i> Approuver</h4>
                            <p>Accepter le rendez-vous</p>
                        </div>
                        <div class="decision-tab reject" onclick="showDecisionForm('reject')">
                            <h4><i class="fas fa-times-circle"></i> Rejeter</h4>
                            <p>Refuser le rendez-vous</p>
                        </div>
                    </div>

                    <!-- Formulaire d'approbation -->
                    <div id="approve-form" class="decision-form active">
                        <form method="POST" action="{{ route('appointments.approve', $appointment) }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Notes du médecin (optionnel)</label>
                                <textarea name="notes" class="form-control" placeholder="Ajoutez vos observations, recommandations ou notes importantes pour le patient...">{{ old('notes') }}</textarea>
                            </div>
                            <div style="display: flex; gap: 1rem; justify-content: center;">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check"></i> Approuver & Créer Consultation
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Formulaire de rejet -->
                    <div id="reject-form" class="decision-form">
                        <form method="POST" action="{{ route('appointments.reject', $appointment) }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Raison du rejet <span style="color: #e53e3e;">*</span></label>
                                <textarea name="rejection_reason" class="form-control" placeholder="Expliquez pourquoi ce rendez-vous est rejeté..." required>{{ old('rejection_reason') }}</textarea>
                            </div>
                            <div style="display: flex; gap: 1rem; justify-content: center;">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-times"></i> Rejeter le Rendez-vous
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function showDecisionForm(type) {
            // Masquer tous les formulaires
            document.querySelectorAll('.decision-form').forEach(form => {
                form.classList.remove('active');
            });
            
            // Masquer tous les onglets
            document.querySelectorAll('.decision-tab').forEach(tab => {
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