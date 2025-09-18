<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dossier Médical - {{ $patient->first_name }} {{ $patient->last_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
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
        .btn-primary { 
            background: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }}; 
            color: white; 
        }
        .btn-primary:hover { 
            background: {{ auth()->user()->role === 'specialist' ? '#5a32a3' : '#218838' }}; 
        }
        .btn-warning { background: #ffc107; color: #333; }
        .btn-warning:hover { background: #e0a800; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        .btn-info { background: #17a2b8; color: white; }
        .btn-info:hover { background: #138496; }
        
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
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }}, {{ auth()->user()->role === 'specialist' ? '#5a32a3' : '#218838' }});
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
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
        
        .actions-bar {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .medical-record-section {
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
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 0.5rem;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .info-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
        }
        
        .info-title {
            font-weight: bold;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        .info-label {
            font-weight: bold;
            color: #666;
        }
        
        .info-value {
            color: #333;
            text-align: right;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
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
        
        @media print {
            .header, .actions-bar, .back-btn { display: none; }
            .medical-record-section { 
                box-shadow: none; 
                border: 1px solid #333;
            }
        }
        
        @media (max-width: 768px) {
            .patient-header { flex-direction: column; text-align: center; }
            .actions-bar { flex-direction: column; }
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    🏥 Système MediCare - {{ auth()->user()->role === 'specialist' ? 'Spécialiste' : 'Médecin Généraliste' }}
                </div>
                <div class="user-info">
                    <span>Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('medicare-system.index') }}" class="btn btn-secondary">Retour à la liste</a>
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
            <a href="{{ route('medicare-system.index') }}" class="back-btn">← Retour à la liste des patients</a>
            
            @if(session('success'))
                <div class="alert alert-success">
                    <strong>✅ Succès :</strong> {{ session('success') }}
                </div>
            @endif
            
            <div class="patient-header">
                <div class="patient-avatar">
                    {{ $patient->gender === 'M' ? '👨' : '👩' }}
                </div>
                <div class="patient-info">
                    <h1>{{ $patient->first_name }} {{ $patient->last_name }}</h1>
                    <div class="patient-details">
                        <p><strong>Email:</strong> {{ $patient->email }}</p>
                        <p><strong>Téléphone:</strong> {{ $patient->phone ?? 'Non renseigné' }}</p>
                        <p><strong>Date de naissance:</strong> {{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</p>
                        <p><strong>Genre:</strong> {{ $patient->gender === 'M' ? 'Masculin' : 'Féminin' }}</p>
                    </div>
                    
                    <div class="actions-bar">
                        <a href="{{ route('medicare-system.edit', $patient->id) }}" class="btn btn-warning">
                            ✏️ Modifier le dossier
                        </a>
                        <a href="{{ route('medicare-system.pdf', $patient->id) }}" class="btn btn-danger">
                            📄 Télécharger PDF
                        </a>
                        <a href="{{ route('medicare-system.print', $patient->id) }}" class="btn btn-info">
                            🖨️ Imprimer
                        </a>
                    </div>
                </div>
            </div>

            <div class="medical-record-section">
                <h2 class="section-title">📋 Informations Personnelles</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-title">🆔 Identité</div>
                        <div class="info-item">
                            <span class="info-label">Nationalité:</span>
                            <span class="info-value">{{ $patient->medicalRecord->nationality ?? 'Non renseignée' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Numéro national:</span>
                            <span class="info-value">{{ $patient->medicalRecord->national_id ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Profession:</span>
                            <span class="info-value">{{ $patient->medicalRecord->profession ?? 'Non renseignée' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Statut marital:</span>
                            <span class="info-value">{{ $patient->medicalRecord->marital_status ?? 'Non renseigné' }}</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-title">📞 Contact d'Urgence</div>
                        <div class="info-item">
                            <span class="info-label">Nom:</span>
                            <span class="info-value">{{ $patient->medicalRecord->emergency_contact_name ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Relation:</span>
                            <span class="info-value">{{ $patient->medicalRecord->emergency_contact_relation ?? 'Non renseignée' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Téléphone:</span>
                            <span class="info-value">{{ $patient->medicalRecord->emergency_contact_phone ?? 'Non renseigné' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="medical-record-section">
                <h2 class="section-title">🩺 Informations Médicales</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-title">🩸 Données Physiques</div>
                        <div class="info-item">
                            <span class="info-label">Groupe sanguin:</span>
                            <span class="info-value">{{ $patient->medicalRecord->blood_type ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Taille:</span>
                            <span class="info-value">{{ $patient->medicalRecord->height ? $patient->medicalRecord->height . ' cm' : 'Non renseignée' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Poids:</span>
                            <span class="info-value">{{ $patient->medicalRecord->weight ? $patient->medicalRecord->weight . ' kg' : 'Non renseigné' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">IMC:</span>
                            <span class="info-value">{{ $patient->medicalRecord->bmi ? number_format($patient->medicalRecord->bmi, 1) : 'Non calculé' }}</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-title">💓 Signes Vitaux</div>
                        <div class="info-item">
                            <span class="info-label">Tension artérielle:</span>
                            <span class="info-value">{{ $patient->medicalRecord->blood_pressure ?? 'Non renseignée' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Fréquence cardiaque:</span>
                            <span class="info-value">{{ $patient->medicalRecord->heart_rate ? $patient->medicalRecord->heart_rate . ' bpm' : 'Non renseignée' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Température:</span>
                            <span class="info-value">{{ $patient->medicalRecord->temperature ? $patient->medicalRecord->temperature . '°C' : 'Non renseignée' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Saturation O2:</span>
                            <span class="info-value">{{ $patient->medicalRecord->oxygen_saturation ? $patient->medicalRecord->oxygen_saturation . '%' : 'Non renseignée' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="medical-record-section">
                <h2 class="section-title">📋 Antécédents Médicaux</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-title">⚠️ Allergies</div>
                        <div class="info-value" style="text-align: left; margin-top: 1rem;">
                            {{ $patient->medicalRecord->allergies ?: 'Aucune allergie connue' }}
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-title">🏥 Antécédents Médicaux</div>
                        <div class="info-value" style="text-align: left; margin-top: 1rem;">
                            {{ $patient->medicalRecord->medical_history ?: 'Aucun antécédent médical' }}
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-title">🔪 Antécédents Chirurgicaux</div>
                        <div class="info-value" style="text-align: left; margin-top: 1rem;">
                            {{ $patient->medicalRecord->surgical_history ?: 'Aucun antécédent chirurgical' }}
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-title">👨‍👩‍👧‍👦 Antécédents Familiaux</div>
                        <div class="info-value" style="text-align: left; margin-top: 1rem;">
                            {{ $patient->medicalRecord->family_history ?: 'Aucun antécédent familial' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="medical-record-section">
                <h2 class="section-title">💊 Traitements et Vaccinations</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-title">💊 Médicaments Actuels</div>
                        <div class="info-value" style="text-align: left; margin-top: 1rem;">
                            {{ $patient->medicalRecord->current_medications ?: 'Aucun médicament en cours' }}
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-title">💉 Vaccinations</div>
                        <div class="info-value" style="text-align: left; margin-top: 1rem;">
                            {{ $patient->medicalRecord->vaccinations ?: 'Aucune vaccination renseignée' }}
                        </div>
                    </div>
                </div>
            </div>

            @if($patient->medicalRecord->doctor_notes)
            <div class="medical-record-section">
                <h2 class="section-title">📝 Notes du Médecin</h2>
                <div class="info-card">
                    <div class="info-value" style="text-align: left; margin-top: 1rem;">
                        {{ $patient->medicalRecord->doctor_notes }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </main>
</body>
</html> 