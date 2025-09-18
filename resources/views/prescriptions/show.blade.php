<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prescription - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        .header { 
            background: linear-gradient(135deg, #28a745, #20c997); 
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
        .btn-primary { background: #28a745; color: white; }
        .btn-primary:hover { background: #218838; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; }
        
        .main-content { padding: 2rem 0; }
        .prescription-container { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* En-tête de l'ordonnance */
        .prescription-header {
            text-align: center;
            border-bottom: 3px solid #28a745;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        .clinic-name {
            font-size: 2rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 0.5rem;
        }
        .clinic-info {
            color: #666;
            font-size: 0.9rem;
        }
        .prescription-date {
            font-size: 1.1rem;
            color: #333;
            margin-top: 1rem;
        }
        
        /* Informations patient et médecin */
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .patient-info, .doctor-info {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }
        .info-title {
            font-weight: bold;
            color: #28a745;
            margin-bottom: 0.5rem;
        }
        
        /* Section diagnostic */
        .diagnosis-section {
            background: #e8f5e8;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .diagnosis-title {
            font-weight: bold;
            color: #28a745;
            margin-bottom: 0.5rem;
        }
        
        /* Section médicaments */
        .medications-section {
            margin-bottom: 2rem;
        }
        .medications-title {
            font-weight: bold;
            color: #28a745;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            border-bottom: 2px solid #28a745;
            padding-bottom: 0.5rem;
        }
        .medication-item {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            background: #f8f9fa;
        }
        .medication-name {
            font-weight: bold;
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        .medication-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 0.5rem;
        }
        .medication-detail {
            background: white;
            padding: 0.5rem;
            border-radius: 4px;
            border: 1px solid #e9ecef;
        }
        .detail-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
        }
        .detail-value {
            color: #333;
            font-weight: 500;
        }
        .medication-instructions {
            background: #fff3cd;
            padding: 0.5rem;
            border-radius: 4px;
            border-left: 3px solid #ffc107;
            margin-top: 0.5rem;
        }
        
        /* Section signature */
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid #dee2e6;
        }
        .signature-box {
            text-align: center;
            padding: 1rem;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .signature-title {
            font-weight: bold;
            color: #28a745;
            margin-bottom: 1rem;
        }
        .signature-line {
            border-bottom: 2px solid #333;
            margin: 1rem 0;
            height: 2px;
        }
        .doctor-signature {
            font-family: 'Brush Script MT', cursive;
            font-size: 1.5rem;
            color: #28a745;
        }
        .clinic-stamp {
            font-size: 0.8rem;
            color: #666;
            margin-top: 0.5rem;
        }
        
        /* Actions */
        .actions-section {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #dee2e6;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-expired { background: #f8d7da; color: #721c24; }
        .status-cancelled { background: #fff3cd; color: #856404; }
        
        @media print {
            .header, .actions-section { display: none; }
            .prescription-container { 
                box-shadow: none; 
                border: 1px solid #333;
            }
        }
        
        @media (max-width: 768px) {
            .info-section, .signature-section { grid-template-columns: 1fr; }
            .medication-details { grid-template-columns: 1fr; }
            .actions-section { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Prescription</div>
                <div class="user-info">
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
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
                <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #c3e6cb;">
                    <strong>✅ Succès :</strong> {{ session('success') }}
                </div>
            @endif
            
            <div class="prescription-container">
                <!-- En-tête de l'ordonnance -->
                <div class="prescription-header">
                    <div class="clinic-name">MediCare</div>
                    <div class="clinic-info">
                        Clinique Bellevue<br>
                        Route de la Corniche Est, Cap Manuel<br>
                        Dakar, Sénégal<br>
                        Tél: +221 33 XXX XX XX
                    </div>
                    <div class="prescription-date">
                        Date: {{ $prescription->formatted_date }}
                    </div>
                </div>

                <!-- Informations patient et médecin -->
                <div class="info-section">
                    <div class="patient-info">
                        <div class="info-title">👤 Patient</div>
                        <div><strong>Nom:</strong> {{ $prescription->patient->first_name }} {{ $prescription->patient->last_name }}</div>
                        <div><strong>Date de naissance:</strong> {{ $prescription->patient->date_of_birth ? $prescription->patient->date_of_birth->format('d/m/Y') : 'Non spécifié' }}</div>
                        <div><strong>Téléphone:</strong> {{ $prescription->patient->phone ?? 'Non spécifié' }}</div>
                    </div>
                    
                    <div class="doctor-info">
                        <div class="info-title">👨‍⚕️ Médecin Prescripteur</div>
                        <div><strong>Dr.</strong> {{ $prescription->doctor->first_name }} {{ $prescription->doctor->last_name }}</div>
                        <div><strong>Spécialité:</strong> {{ $prescription->doctor->specialty ?? 'Généraliste' }}</div>
                        <div><strong>N° RPPS:</strong> {{ $prescription->doctor->id }}</div>
                    </div>
                </div>

                <!-- Diagnostic -->
                <div class="diagnosis-section">
                    <div class="diagnosis-title">🔍 Diagnostic</div>
                    <div>{{ $prescription->diagnosis }}</div>
                </div>

                <!-- Plan de traitement -->
                @if($prescription->treatment_plan)
                <div class="diagnosis-section">
                    <div class="diagnosis-title">📋 Plan de Traitement</div>
                    <div>{{ $prescription->treatment_plan }}</div>
                </div>
                @endif

                <!-- Médicaments -->
                <div class="medications-section">
                    <div class="medications-title">💊 Médicaments Prescrits</div>
                    
                    @foreach($prescription->medications as $index => $medication)
                    <div class="medication-item">
                        <div class="medication-name">{{ $index + 1 }}. {{ $medication->medication_name }}</div>
                        
                        <div class="medication-details">
                            <div class="medication-detail">
                                <div class="detail-label">Dosage</div>
                                <div class="detail-value">{{ $medication->full_dosage }}</div>
                            </div>
                            <div class="medication-detail">
                                <div class="detail-label">Fréquence</div>
                                <div class="detail-value">{{ $medication->frequency }}</div>
                            </div>
                            <div class="medication-detail">
                                <div class="detail-label">Durée</div>
                                <div class="detail-value">{{ $medication->duration }}</div>
                            </div>
                            <div class="medication-detail">
                                <div class="detail-label">Quantité</div>
                                <div class="detail-value">{{ $medication->quantity }} {{ $medication->unit }}</div>
                            </div>
                        </div>
                        
                        @if($medication->instructions)
                        <div class="medication-instructions">
                            <strong>Instructions spéciales:</strong> {{ $medication->instructions }}
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>

                <!-- Notes -->
                @if($prescription->notes)
                <div class="diagnosis-section">
                    <div class="diagnosis-title">📝 Notes</div>
                    <div>{{ $prescription->notes }}</div>
                </div>
                @endif

                <!-- Signature -->
                <div class="signature-section">
                    <div class="signature-box">
                        <div class="signature-title">Signature du Médecin</div>
                        <div class="signature-line"></div>
                        <div class="doctor-signature">Dr. {{ $prescription->doctor->first_name }} {{ $prescription->doctor->last_name }}</div>
                    </div>
                    
                    <div class="signature-box">
                        <div class="signature-title">Cachet de la Clinique</div>
                        <div class="signature-line"></div>
                        <div class="clinic-stamp">
                            MediCare<br>
                            Clinique Bellevue<br>
                            Dakar, Sénégal
                        </div>
                    </div>
                </div>

                <!-- Statut -->
                <div style="text-align: center; margin-top: 2rem;">
                    <span class="status-badge status-{{ $prescription->status }}">
                        {{ ucfirst($prescription->status) }}
                    </span>
                </div>
            </div>

            <!-- Actions -->
            <div class="actions-section">
                @if(auth()->user()->isMedicalProfessional() && $prescription->doctor_id === auth()->id())
                    <a href="{{ route('prescriptions.edit', $prescription) }}" class="btn btn-primary">✏️ Modifier</a>
                    
                    <!-- Bouton pour envoyer au patient -->
                    <form method="POST" action="{{ route('prescriptions.send', $prescription) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-info" style="background: linear-gradient(135deg, #17a2b8, #138496);">
                            📤 Envoyer au Patient
                        </button>
                    </form>
                    
                    <form method="POST" action="{{ route('prescriptions.cancel', $prescription) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette prescription ?')">❌ Annuler</button>
                    </form>
                @endif
                
                <button onclick="window.print()" class="btn btn-success">🖨️ Imprimer</button>
                <a href="{{ route('prescriptions.pdf', $prescription) }}" class="btn btn-primary" style="background: linear-gradient(135deg, #e53e3e, #c53030);">
                    📄 Télécharger PDF
                </a>
                <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">← Retour</a>
            </div>
        </div>
    </main>
</body>
</html> 