<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Examen Dossier Médical - MediCare</title>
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
        
        .patient-header {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border-left: 4px solid #28a745;
        }
        .patient-name {
            font-size: 1.3rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 0.5rem;
        }
        .patient-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        .info-item {
            display: flex;
            flex-direction: column;
        }
        .info-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
        }
        .info-value {
            color: #333;
        }
        
        .section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .section-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .section-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        .field-item {
            display: flex;
            flex-direction: column;
        }
        .field-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        .field-value {
            color: #333;
            padding: 0.5rem;
            background: white;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .field-value.empty {
            color: #999;
            font-style: italic;
        }
        
        .vital-signs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        .vital-item {
            text-align: center;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
        .vital-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #28a745;
        }
        .vital-label {
            font-size: 0.9rem;
            color: #666;
            margin-top: 0.5rem;
        }
        
        .doctor-actions {
            background: #e9ecef;
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 2rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-label {
            display: block;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #333;
        }
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        .form-control:focus {
            outline: none;
            border-color: #28a745;
            box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.2);
        }
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1rem;
        }
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Examen Dossier</div>
                <div class="user-info">
                    <span>Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('medical-records.assigned') }}" class="btn btn-secondary">Retour aux dossiers</a>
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
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 1rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-title">📋 Examen du Dossier Médical</div>
                
                <!-- En-tête du patient -->
                <div class="patient-header">
                    <div class="patient-name">
                        {{ $medicalRecord->patient->first_name }} {{ $medicalRecord->patient->last_name }}
                    </div>
                    <div class="patient-info">
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $medicalRecord->patient->email }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Téléphone</span>
                            <span class="info-value">{{ $medicalRecord->patient->phone ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Date de soumission</span>
                            <span class="info-value">{{ $medicalRecord->submitted_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Statut</span>
                            <span class="status-badge status-{{ $medicalRecord->status }}">
                                {{ $medicalRecord->status_label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Informations d'identification -->
                <div class="section">
                    <div class="section-title">🆔 Informations d'Identification</div>
                    <div class="section-content">
                        <div class="field-item">
                            <span class="field-label">Nationalité</span>
                            <div class="field-value">{{ $medicalRecord->nationality }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Numéro d'identité nationale</span>
                            <div class="field-value">{{ $medicalRecord->national_id }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Profession</span>
                            <div class="field-value">{{ $medicalRecord->profession }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">État civil</span>
                            <div class="field-value">{{ $medicalRecord->marital_status }}</div>
                        </div>
                    </div>
                </div>

                <!-- Contacts d'urgence -->
                <div class="section">
                    <div class="section-title">🚨 Contacts d'Urgence</div>
                    <div class="section-content">
                        <div class="field-item">
                            <span class="field-label">Nom du contact</span>
                            <div class="field-value">{{ $medicalRecord->emergency_contact_name }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Relation</span>
                            <div class="field-value">{{ $medicalRecord->emergency_contact_relation }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Téléphone</span>
                            <div class="field-value">{{ $medicalRecord->emergency_contact_phone }}</div>
                        </div>
                    </div>
                </div>

                <!-- Informations médicales -->
                <div class="section">
                    <div class="section-title">🏥 Informations Médicales</div>
                    <div class="section-content">
                        <div class="field-item">
                            <span class="field-label">Groupe sanguin</span>
                            <div class="field-value">{{ $medicalRecord->blood_type }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Allergies</span>
                            <div class="field-value">{{ $medicalRecord->allergies ?: 'Aucune allergie déclarée' }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Antécédents médicaux</span>
                            <div class="field-value">{{ $medicalRecord->medical_history ?: 'Aucun antécédent déclaré' }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Antécédents chirurgicaux</span>
                            <div class="field-value">{{ $medicalRecord->surgical_history ?: 'Aucun antécédent déclaré' }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Antécédents familiaux</span>
                            <div class="field-value">{{ $medicalRecord->family_history ?: 'Aucun antécédent déclaré' }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Médicaments actuels</span>
                            <div class="field-value">{{ $medicalRecord->current_medications ?: 'Aucun médicament déclaré' }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Vaccinations</span>
                            <div class="field-value">{{ $medicalRecord->vaccinations ?: 'Aucune vaccination déclarée' }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Mode de vie</span>
                            <div class="field-value">{{ $medicalRecord->lifestyle ?: 'Non renseigné' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Signes vitaux -->
                <div class="section">
                    <div class="section-title">💓 Signes Vitaux</div>
                    <div class="vital-signs">
                        <div class="vital-item">
                            <div class="vital-value">{{ $medicalRecord->height }} cm</div>
                            <div class="vital-label">Taille</div>
                        </div>
                        <div class="vital-item">
                            <div class="vital-value">{{ $medicalRecord->weight }} kg</div>
                            <div class="vital-label">Poids</div>
                        </div>
                        <div class="vital-item">
                            <div class="vital-value">{{ $medicalRecord->bmi }}</div>
                            <div class="vital-label">IMC</div>
                        </div>
                        <div class="vital-item">
                            <div class="vital-value">{{ $medicalRecord->blood_pressure }}</div>
                            <div class="vital-label">Tension artérielle</div>
                        </div>
                        <div class="vital-item">
                            <div class="vital-value">{{ $medicalRecord->heart_rate }} bpm</div>
                            <div class="vital-label">Fréquence cardiaque</div>
                        </div>
                        <div class="vital-item">
                            <div class="vital-value">{{ $medicalRecord->temperature }}°C</div>
                            <div class="vital-label">Température</div>
                        </div>
                        <div class="vital-item">
                            <div class="vital-value">{{ $medicalRecord->respiratory_rate }} rpm</div>
                            <div class="vital-label">Fréquence respiratoire</div>
                        </div>
                        <div class="vital-item">
                            <div class="vital-value">{{ $medicalRecord->oxygen_saturation }}%</div>
                            <div class="vital-label">Saturation en O₂</div>
                        </div>
                    </div>
                </div>

                <!-- Informations complémentaires -->
                <div class="section">
                    <div class="section-title">📝 Informations Complémentaires</div>
                    <div class="section-content">
                        <div class="field-item">
                            <span class="field-label">Langues parlées</span>
                            <div class="field-value">{{ $medicalRecord->languages_spoken }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Religion</span>
                            <div class="field-value">{{ $medicalRecord->religion }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Préférences culturelles</span>
                            <div class="field-value">{{ $medicalRecord->cultural_preferences }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Statut économique</span>
                            <div class="field-value">{{ $medicalRecord->economic_status }}</div>
                        </div>
                    </div>
                </div>

                <!-- Couverture médicale -->
                <div class="section">
                    <div class="section-title">🏥 Couverture Médicale</div>
                    <div class="section-content">
                        <div class="field-item">
                            <span class="field-label">Numéro de sécurité sociale</span>
                            <div class="field-value">{{ $medicalRecord->social_security_number }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Assureur</span>
                            <div class="field-value">{{ $medicalRecord->insurance_provider }}</div>
                        </div>
                        <div class="field-item">
                            <span class="field-label">Établissement de référence</span>
                            <div class="field-value">{{ $medicalRecord->reference_health_facility }}</div>
                        </div>
                    </div>
                </div>

                <!-- Actions du médecin -->
                <div class="doctor-actions">
                    @if($medicalRecord->isApproved())
                        <!-- Dossier déjà approuvé - Option de modification uniquement -->
                        <h3 style="margin-bottom: 1rem; color: #333;">✅ Dossier Approuvé</h3>
                        <div class="alert alert-success" style="margin-bottom: 2rem;">
                            <strong>Ce dossier a été approuvé le {{ $medicalRecord->reviewed_at ? $medicalRecord->reviewed_at->format('d/m/Y à H:i') : 'récemment' }}.</strong>
                            @if($medicalRecord->doctor_notes)
                                <br><br><strong>Notes du médecin :</strong><br>
                                {{ $medicalRecord->doctor_notes }}
                            @endif
                        </div>
                        
                        <div class="action-buttons">
                            <a href="{{ route('medical-records.assigned') }}" class="btn btn-secondary">Retour à la liste</a>
                            <a href="{{ route('medical-records.doctor-edit', $medicalRecord) }}" class="btn btn-primary">✏️ Modifier le dossier</a>
                        </div>
                    @else
                        <!-- Dossier en attente d'approbation -->
                        <h3 style="margin-bottom: 1rem; color: #333;">👨‍⚕️ Décision du Médecin</h3>
                        
                        <form method="POST" action="{{ route('medical-records.approve', $medicalRecord) }}" style="display: inline;">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Notes du médecin (optionnel)</label>
                                <textarea name="doctor_notes" class="form-control" placeholder="Ajoutez vos observations ou recommandations...">{{ old('doctor_notes', $medicalRecord->doctor_notes) }}</textarea>
                            </div>
                            <div class="action-buttons">
                                <a href="{{ route('medical-records.assigned') }}" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-success">✅ Approuver le dossier</button>
                            </div>
                        </form>

                        <hr style="margin: 2rem 0; border: none; border-top: 1px solid #ddd;">

                        <form method="POST" action="{{ route('medical-records.reject', $medicalRecord) }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Raison du rejet <span style="color: #dc3545;">*</span></label>
                                <textarea name="rejection_reason" class="form-control" placeholder="Expliquez pourquoi ce dossier est rejeté..." required>{{ old('rejection_reason') }}</textarea>
                            </div>
                            <div class="action-buttons">
                                <button type="submit" class="btn btn-danger">❌ Rejeter le dossier</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </main>
</body>
</html> 