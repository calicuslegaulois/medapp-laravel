<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon Dossier Médical - MediCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&family=Source+Sans+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Source Sans Pro', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #1e293b;
            line-height: 1.6;
            min-height: 100vh;
        }
        
        /* Header Style Médical Professionnel */
        .header { 
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            color: white; 
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(30, 64, 175, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .container { max-width: 1400px; margin: 0 auto; padding: 0 2rem; }
        
        .nav { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        
        .logo { 
            font-size: 1.5rem; 
            font-weight: 700; 
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .logo i { color: #60a5fa; }
        
        .user-info { 
            display: flex; 
            align-items: center; 
            gap: 1rem; 
        }
        
        .btn { 
            padding: 0.5rem 1rem; 
            border-radius: 8px; 
            text-decoration: none; 
            font-weight: 500;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }
        
        .btn-primary { 
            background: #60a5fa; 
            color: white; 
        }
        
        .btn-secondary { 
            background: rgba(255,255,255,0.2); 
            color: white; 
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }
        
        /* Main Content - Style Dossier Médical Professionnel */
        .main-content { 
            padding: 2rem 0; 
        }
        
        /* Carte Principale - En-tête du Dossier */
        .medical-record-header {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            margin-bottom: 2rem;
            border-left: 8px solid #1e40af;
            overflow: hidden;
            backdrop-filter: blur(20px);
        }
        
        .record-header-top {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            color: white;
            padding: 3rem 2rem;
            position: relative;
            text-align: center;
        }
        
        .record-header-top::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><circle cx="50" cy="50" r="25" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/><circle cx="50" cy="50" r="10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></svg>') repeat;
            opacity: 0.3;
        }
        
        .record-title {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 1rem;
            font-family: 'Roboto', sans-serif;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .record-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            font-weight: 300;
            margin-bottom: 2rem;
        }
        
        .record-status {
            display: inline-block;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .record-header-bottom {
            padding: 2rem;
            background: white;
        }
        
        .patient-basic-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 15px;
            border-left: 6px solid #60a5fa;
            transition: all 0.3s ease;
        }
        
        .info-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(96, 165, 250, 0.2);
        }
        
        .info-item i {
            color: #1e40af;
            font-size: 1.5rem;
            width: 30px;
            text-align: center;
        }
        
        .info-label {
            font-weight: 700;
            color: #64748b;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.25rem;
        }
        
        .info-value {
            font-weight: 600;
            color: #1e293b;
            font-size: 1.1rem;
        }
        
        .approval-info {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 2px solid #a7f3d0;
            border-radius: 15px;
            padding: 2rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .approval-info i {
            color: #10b981;
            font-size: 2rem;
        }
        
        .approval-text {
            color: #065f46;
            font-weight: 600;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        /* Grille des Informations Médicales */
        .medical-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .info-section {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border-top: 6px solid #1e40af;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .info-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        .section-header {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            padding: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .section-title i {
            color: #1e40af;
            font-size: 1.3rem;
        }
        
        .section-content {
            padding: 2rem;
        }
        
        .data-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.2s ease;
        }
        
        .data-row:hover {
            background: #f8fafc;
            padding-left: 1rem;
            padding-right: 1rem;
            margin-left: -1rem;
            margin-right: -1rem;
            border-radius: 8px;
        }
        
        .data-row:last-child {
            border-bottom: none;
        }
        
        .data-label {
            font-weight: 700;
            color: #64748b;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        
        .data-value {
            font-weight: 600;
            color: #1e293b;
            text-align: right;
            max-width: 250px;
            font-size: 1rem;
        }
        
        .data-value.empty {
            color: #94a3b8;
            font-style: italic;
        }
        
        /* Section Signes Vitaux - Style Spécial */
        .vitals-section {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-top-color: #f59e0b;
        }
        
        .vitals-section .section-header {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        }
        
        .vitals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
        }
        
        .vital-item {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            border: 2px solid #fde68a;
            transition: all 0.3s ease;
        }
        
        .vital-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.2);
        }
        
        .vital-value {
            font-size: 2rem;
            font-weight: 900;
            color: #92400e;
            margin-bottom: 0.5rem;
            font-family: 'Roboto', sans-serif;
        }
        
        .vital-label {
            font-size: 0.9rem;
            color: #92400e;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        
        /* Section Hospitalisations */
        .hospitalizations-section {
            background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
            border-top-color: #ec4899;
        }
        
        .hospitalizations-section .section-header {
            background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
        }
        
        .hospitalization-item {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            border: 2px solid #fbcfe8;
            transition: all 0.3s ease;
        }
        
        .hospitalization-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(236, 72, 153, 0.15);
        }
        
        .hospitalization-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .hospitalization-status {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        
        .status-admitted { background: #fef3c7; color: #92400e; }
        .status-discharged { background: #d1fae5; color: #065f46; }
        .status-transferred { background: #dbeafe; color: #1e40af; }
        .status-deceased { background: #fee2e2; color: #991b1b; }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container { padding: 0 1rem; }
            .record-title { font-size: 2.5rem; }
            .medical-info-grid { grid-template-columns: 1fr; }
            .patient-basic-info { grid-template-columns: 1fr; }
            .vitals-grid { grid-template-columns: repeat(2, 1fr); }
        }
        
        /* Boutons d'action */
        .action-buttons {
            display: flex;
            gap: 1.5rem;
            margin-top: 3rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 1rem 2rem;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
        }
        
        .btn-edit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(245, 158, 11, 0.4);
        }
        
        .btn-back {
            background: linear-gradient(135deg, #64748b, #475569);
            color: white;
            padding: 1rem 2rem;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            box-shadow: 0 8px 25px rgba(100, 116, 139, 0.3);
        }
        
        .btn-back:hover {
            background: #475569;
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(100, 116, 139, 0.4);
        }
        
        .btn-requests {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            color: white;
            padding: 1rem 2rem;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            box-shadow: 0 8px 25px rgba(139, 92, 246, 0.3);
        }
        
        .btn-requests:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(139, 92, 246, 0.4);
        }
        
        /* Animations spéciales */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .info-section {
            animation: fadeInUp 0.6s ease forwards;
        }
        
        .info-section:nth-child(1) { animation-delay: 0.1s; }
        .info-section:nth-child(2) { animation-delay: 0.2s; }
        .info-section:nth-child(3) { animation-delay: 0.3s; }
        .info-section:nth-child(4) { animation-delay: 0.4s; }
        .info-section:nth-child(5) { animation-delay: 0.5s; }
        .info-section:nth-child(6) { animation-delay: 0.6s; }
        
        /* Style pour les messages d'alerte */
        .alert {
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            color: #065f46;
            border: 2px solid #a7f3d0;
        }
        
        .alert-error {
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            color: #991b1b;
            border: 2px solid #fecaca;
        }
        
        .alert-info {
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            color: #1e40af;
            border: 2px solid #93c5fd;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-heartbeat"></i>
                    MediCare
                </div>
                <div class="user-info">
                    <span>{{ auth()->user()->full_name }}</span>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-home"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('logout') }}" class="btn btn-secondary">
                        <i class="fas fa-sign-out-alt"></i>
                        Déconnexion
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($medicalRecord)
                <!-- En-tête du Dossier Médical -->
                <div class="medical-record-header">
                    <div class="record-header-top">
                        <h1 class="record-title">🏥 MON DOSSIER MÉDICAL</h1>
                        <p class="record-subtitle">Patient: {{ $medicalRecord->patient->full_name }}</p>
                        <div class="record-status">
                            <i class="fas fa-check-circle"></i>
                            {{ strtoupper($medicalRecord->status) }}
                        </div>
                    </div>
                    
                    <div class="record-header-bottom">
                        <!-- Informations de base du patient -->
                        <div class="patient-basic-info">
                            <div class="info-item">
                                <i class="fas fa-user"></i>
                                <div>
                                    <div class="info-label">Nom Complet</div>
                                    <div class="info-value">{{ $medicalRecord->patient->full_name }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <div class="info-label">Email</div>
                                    <div class="info-value">{{ $medicalRecord->patient->email }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <div class="info-label">Téléphone</div>
                                    <div class="info-value">{{ $medicalRecord->patient->phone ?? 'Non renseigné' }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-calendar"></i>
                                <div>
                                    <div class="info-label">Date de naissance</div>
                                    <div class="info-value">{{ $medicalRecord->patient->date_of_birth ? $medicalRecord->patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-venus-mars"></i>
                                <div>
                                    <div class="info-label">Genre</div>
                                    <div class="info-value">{{ $medicalRecord->patient->gender ?? 'Non renseigné' }}</div>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <i class="fas fa-user-md"></i>
                                <div>
                                    <div class="info-label">Médecin Assigné</div>
                                    <div class="info-value">{{ $medicalRecord->assignedDoctor ? $medicalRecord->assignedDoctor->full_name : 'Non assigné' }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Informations d'approbation -->
                        @if($medicalRecord->status === 'approved')
                        <div class="approval-info">
                            <i class="fas fa-user-check"></i>
                            <div class="approval-text">
                                <strong>✅ Votre dossier médical a été validé par un médecin !</strong><br>
                                <strong>Validé par le Dr. {{ $medicalRecord->assignedDoctor ? $medicalRecord->assignedDoctor->full_name : 'Non assigné' }}</strong><br>
                                Dossier approuvé le {{ $medicalRecord->reviewed_at ? $medicalRecord->reviewed_at->format('d/m/Y à H:i') : 'Date non disponible' }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Grille des Informations Médicales -->
                <div class="medical-info-grid">
                    <!-- Informations Personnelles -->
                    <div class="info-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-id-card"></i>
                                Informations Personnelles
                            </h2>
                        </div>
                        <div class="section-content">
                            <div class="data-row">
                                <span class="data-label">Nationalité</span>
                                <span class="data-value">{{ $medicalRecord->nationality ?: 'Non renseignée' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Numéro CNI</span>
                                <span class="data-value">{{ $medicalRecord->national_id ?: 'Non renseigné' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Profession</span>
                                <span class="data-value">{{ $medicalRecord->profession ?: 'Non renseignée' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Situation familiale</span>
                                <span class="data-value">{{ $medicalRecord->marital_status ?: 'Non renseignée' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact d'Urgence -->
                    <div class="info-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-exclamation-triangle"></i>
                                Contact d'Urgence
                            </h2>
                        </div>
                        <div class="section-content">
                            <div class="data-row">
                                <span class="data-label">Nom du contact</span>
                                <span class="data-value">{{ $medicalRecord->emergency_contact_name ?: 'Non renseigné' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Relation</span>
                                <span class="data-value">{{ $medicalRecord->emergency_contact_relation ?: 'Non renseignée' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Téléphone</span>
                                <span class="data-value">{{ $medicalRecord->emergency_contact_phone ?: 'Non renseigné' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Adresse</span>
                                <span class="data-value">{{ $medicalRecord->emergency_contact_address ?: 'Non renseignée' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Informations Médicales -->
                    <div class="info-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-heartbeat"></i>
                                Informations Médicales
                            </h2>
                        </div>
                        <div class="section-content">
                            <div class="data-row">
                                <span class="data-label">Groupe sanguin</span>
                                <span class="data-value">{{ $medicalRecord->blood_type ?: 'Non renseigné' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Allergies</span>
                                <span class="data-value">{{ $medicalRecord->allergies ?: 'Aucune allergie connue' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Maladies chroniques</span>
                                <span class="data-value">{{ $medicalRecord->chronic_diseases ?: 'Aucune maladie chronique connue' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Antécédents médicaux</span>
                                <span class="data-value">{{ $medicalRecord->medical_history ?: 'Aucun antécédent' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Antécédents chirurgicaux</span>
                                <span class="data-value">{{ $medicalRecord->surgical_history ?: 'Aucun antécédent' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Antécédents familiaux</span>
                                <span class="data-value">{{ $medicalRecord->family_history ?: 'Aucun antécédent' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Médicaments actuels</span>
                                <span class="data-value">{{ $medicalRecord->current_medications ?: 'Aucun médicament' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Vaccinations</span>
                                <span class="data-value">{{ $medicalRecord->vaccinations ?: 'Aucune vaccination renseignée' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Mode de vie</span>
                                <span class="data-value">{{ $medicalRecord->lifestyle ?: 'Non renseigné' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Signes Vitaux -->
                    <div class="info-section vitals-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-chart-line"></i>
                                Signes Vitaux
                            </h2>
                        </div>
                        <div class="section-content">
                            <div class="vitals-grid">
                                <div class="vital-item">
                                    <div class="vital-value">{{ $medicalRecord->height ? $medicalRecord->height . ' cm' : '--' }}</div>
                                    <div class="vital-label">Taille</div>
                                </div>
                                <div class="vital-item">
                                    <div class="vital-value">{{ $medicalRecord->weight ? $medicalRecord->weight . ' kg' : '--' }}</div>
                                    <div class="vital-label">Poids</div>
                                </div>
                                <div class="vital-item">
                                    <div class="vital-value">{{ $medicalRecord->bmi ? $medicalRecord->bmi : '--' }}</div>
                                    <div class="vital-label">IMC</div>
                                </div>
                                <div class="vital-item">
                                    <div class="vital-value">{{ $medicalRecord->blood_pressure ?: '--' }}</div>
                                    <div class="vital-label">Tension</div>
                                </div>
                                <div class="vital-item">
                                    <div class="vital-value">{{ $medicalRecord->heart_rate ? $medicalRecord->heart_rate . ' bpm' : '--' }}</div>
                                    <div class="vital-label">Fréquence cardiaque</div>
                                </div>
                                <div class="vital-item">
                                    <div class="vital-value">{{ $medicalRecord->temperature ? $medicalRecord->temperature . '°C' : '--' }}</div>
                                    <div class="vital-label">Température</div>
                                </div>
                                <div class="vital-item">
                                    <div class="vital-value">{{ $medicalRecord->respiratory_rate ? $medicalRecord->respiratory_rate . ' rpm' : '--' }}</div>
                                    <div class="vital-label">Fréquence respiratoire</div>
                                </div>
                                <div class="vital-item">
                                    <div class="vital-value">{{ $medicalRecord->oxygen_saturation ? $medicalRecord->oxygen_saturation . '%' : '--' }}</div>
                                    <div class="vital-label">Saturation O₂</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations Sociales -->
                    <div class="info-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-globe"></i>
                                Informations Sociales
                            </h2>
                        </div>
                        <div class="section-content">
                            <div class="data-row">
                                <span class="data-label">Langues parlées</span>
                                <span class="data-value">{{ $medicalRecord->languages_spoken ?: 'Non renseignées' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Religion</span>
                                <span class="data-value">{{ $medicalRecord->religion ?: 'Non renseignée' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Préférences culturelles</span>
                                <span class="data-value">{{ $medicalRecord->cultural_preferences ?: 'Non renseignées' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Situation économique</span>
                                <span class="data-value">{{ $medicalRecord->economic_status ?: 'Non renseignée' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Informations Administratives -->
                    <div class="info-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-file-medical"></i>
                                Informations Administratives
                            </h2>
                        </div>
                        <div class="section-content">
                            <div class="data-row">
                                <span class="data-label">Numéro de sécurité sociale</span>
                                <span class="data-value">{{ $medicalRecord->social_security_number ?: 'Non renseigné' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Assurance maladie</span>
                                <span class="data-value">{{ $medicalRecord->insurance_provider ?: 'Non renseignée' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Type de couverture</span>
                                <span class="data-value">{{ $medicalRecord->insurance_type ?: 'Non renseigné' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Numéro d'assurance</span>
                                <span class="data-value">{{ $medicalRecord->insurance_number ?: 'Non renseigné' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Date d'expiration assurance</span>
                                <span class="data-value">{{ $medicalRecord->insurance_expiry_date ? $medicalRecord->insurance_expiry_date->format('d/m/Y') : 'Non renseignée' }}</span>
                            </div>
                            <div class="data-row">
                                <span class="data-label">Établissement de référence</span>
                                <span class="data-value">{{ $medicalRecord->reference_health_facility ?: 'Non renseigné' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Hospitalisations -->
                    @if($medicalRecord->hospitalizations && $medicalRecord->hospitalizations->count() > 0)
                    <div class="info-section hospitalizations-section">
                        <div class="section-header">
                            <h2 class="section-title">
                                <i class="fas fa-hospital"></i>
                                Historique des Hospitalisations
                            </h2>
                        </div>
                        <div class="section-content">
                            @foreach($medicalRecord->hospitalizations as $hospitalization)
                            <div class="hospitalization-item">
                                <div class="hospitalization-header">
                                    <strong>{{ $hospitalization->service_name }}</strong>
                                    <span class="hospitalization-status status-{{ $hospitalization->status }}">
                                        {{ $hospitalization->status_label }}
                                    </span>
                                </div>
                                <div class="data-row">
                                    <span class="data-label">Date d'admission</span>
                                    <span class="data-value">{{ $hospitalization->admission_date->format('d/m/Y') }}</span>
                                </div>
                                @if($hospitalization->discharge_date)
                                <div class="data-row">
                                    <span class="data-label">Date de sortie</span>
                                    <span class="data-value">{{ $hospitalization->discharge_date->format('d/m/Y') }}</span>
                                </div>
                                @endif
                                <div class="data-row">
                                    <span class="data-label">Raison d'admission</span>
                                    <span class="data-value">{{ $hospitalization->admission_reason }}</span>
                                </div>
                                @if($hospitalization->diagnosis)
                                <div class="data-row">
                                    <span class="data-label">Diagnostic</span>
                                    <span class="data-value">{{ $hospitalization->diagnosis }}</span>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Boutons d'action -->
                <div class="action-buttons">
                    <a href="{{ route('modification-requests.create', $medicalRecord) }}" class="btn-edit">
                        <i class="fas fa-edit"></i>
                        Demander une modification
                    </a>
                    <a href="{{ route('modification-requests.patient-index') }}" class="btn-requests">
                        <i class="fas fa-list"></i>
                        Voir mes demandes
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Retour au Dashboard
                    </a>
                </div>
            @else
                <!-- Message si pas de dossier -->
                <div class="medical-record-header">
                    <div class="record-header-top">
                        <h1 class="record-title">📋 CRÉER MON DOSSIER MÉDICAL</h1>
                        <p class="record-subtitle">Vous n'avez pas encore de dossier médical</p>
                    </div>
                    
                    <div class="record-header-bottom">
                        <div class="approval-info">
                            <i class="fas fa-info-circle"></i>
                            <div class="approval-text">
                                <strong>💡 Pourquoi créer un dossier médical ?</strong><br>
                                • Suivre votre santé et vos antécédents médicaux<br>
                                • Faciliter les consultations avec les médecins<br>
                                • Centraliser toutes vos informations médicales<br>
                                • Améliorer la qualité des soins reçus
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="{{ route('medical-records.create') }}" class="btn-edit">
                                <i class="fas fa-plus"></i>
                                Créer Mon Dossier
                            </a>
                            <a href="{{ route('dashboard') }}" class="btn-back">
                                <i class="fas fa-arrow-left"></i>
                                Retour au Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>
</body>
</html> 