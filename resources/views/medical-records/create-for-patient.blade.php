<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer Dossier Médical - {{ $patient->first_name }} {{ $patient->last_name }} - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
        }
        .header { 
            background: #17a2b8; 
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
        .btn-primary { background: #17a2b8; color: white; }
        .btn-secondary { background: rgba(255,255,255,0.2); color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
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
            color: #17a2b8;
        }
        .patient-info {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 2rem;
        }
        .patient-info h3 {
            color: #1976d2;
            margin-bottom: 0.5rem;
        }
        .patient-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        .patient-detail {
            background: white;
            padding: 0.5rem;
            border-radius: 4px;
            border-left: 3px solid #1976d2;
        }
        .form-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #17a2b8;
        }
        .form-section h3 {
            color: #17a2b8;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #555;
        }
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-control:focus {
            outline: none;
            border-color: #17a2b8;
            box-shadow: 0 0 0 2px rgba(23, 162, 184, 0.2);
        }
        .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            background: white;
        }
        .form-textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            min-height: 100px;
            resize: vertical;
        }
        .form-textarea:focus {
            outline: none;
            border-color: #17a2b8;
            box-shadow: 0 0 0 2px rgba(23, 162, 184, 0.2);
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .alert-danger {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .form-actions {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #ddd;
        }
        .required {
            color: #dc3545;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .patient-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">🩺 MediCare - Créer Dossier Médical</div>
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
                <div class="card-title">📋 Créer le Dossier Médical</div>
                
                <div class="patient-info">
                    <h3>👤 Informations du Patient</h3>
                    <div class="patient-details">
                        <div class="patient-detail">
                            <strong>Nom:</strong> {{ $patient->first_name }} {{ $patient->last_name }}
                        </div>
                        <div class="patient-detail">
                            <strong>Email:</strong> {{ $patient->email }}
                        </div>
                        <div class="patient-detail">
                            <strong>Téléphone:</strong> {{ $patient->phone ?? 'Non renseigné' }}
                        </div>
                        <div class="patient-detail">
                            <strong>Date de naissance:</strong> {{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}
                        </div>
                        <div class="patient-detail">
                            <strong>Genre:</strong> {{ $patient->gender ?? 'Non renseigné' }}
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('medical-records.store-for-patient') }}">
                    @csrf
                    <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                    
                    <!-- Informations personnelles -->
                    <div class="form-section">
                        <h3>👤 Informations Personnelles</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nationalité <span class="required">*</span></label>
                                <input type="text" name="nationality" class="form-control" value="{{ old('nationality') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Numéro CNI</label>
                                <input type="text" name="national_id" class="form-control" value="{{ old('national_id') }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Profession</label>
                                <input type="text" name="profession" class="form-control" value="{{ old('profession') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Situation familiale</label>
                                <select name="marital_status" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="célibataire" {{ old('marital_status') == 'célibataire' ? 'selected' : '' }}>Célibataire</option>
                                    <option value="marié(e)" {{ old('marital_status') == 'marié(e)' ? 'selected' : '' }}>Marié(e)</option>
                                    <option value="divorcé(e)" {{ old('marital_status') == 'divorcé(e)' ? 'selected' : '' }}>Divorcé(e)</option>
                                    <option value="veuf/veuve" {{ old('marital_status') == 'veuf/veuve' ? 'selected' : '' }}>Veuf/Veuve</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Contact d'urgence -->
                    <div class="form-section">
                        <h3>🚨 Contact d'Urgence</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nom du contact</label>
                                <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Relation</label>
                                <input type="text" name="emergency_contact_relation" class="form-control" value="{{ old('emergency_contact_relation') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone') }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Adresse du contact d'urgence</label>
                            <textarea name="emergency_contact_address" class="form-textarea" placeholder="Adresse complète du contact d'urgence...">{{ old('emergency_contact_address') }}</textarea>
                        </div>
                    </div>

                    <!-- Informations médicales -->
                    <div class="form-section">
                        <h3>🏥 Informations Médicales</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Groupe sanguin</label>
                                <select name="blood_type" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="A+" {{ old('blood_type') == 'A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A-" {{ old('blood_type') == 'A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ old('blood_type') == 'B+' ? 'selected' : '' }}>B+</option>
                                    <option value="B-" {{ old('blood_type') == 'B-' ? 'selected' : '' }}>B-</option>
                                    <option value="AB+" {{ old('blood_type') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                    <option value="AB-" {{ old('blood_type') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                    <option value="O+" {{ old('blood_type') == 'O+' ? 'selected' : '' }}>O+</option>
                                    <option value="O-" {{ old('blood_type') == 'O-' ? 'selected' : '' }}>O-</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Allergies</label>
                                <textarea name="allergies" class="form-textarea" placeholder="Listez les allergies connues...">{{ old('allergies') }}</textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Maladies chroniques</label>
                            <textarea name="chronic_diseases" class="form-textarea" placeholder="Maladies chroniques (HTA, diabète, VIH, drépanocytose, etc.)...">{{ old('chronic_diseases') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Antécédents médicaux</label>
                            <textarea name="medical_history" class="form-textarea" placeholder="Antécédents médicaux importants...">{{ old('medical_history') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Antécédents chirurgicaux</label>
                            <textarea name="surgical_history" class="form-textarea" placeholder="Interventions chirurgicales passées...">{{ old('surgical_history') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Antécédents familiaux</label>
                            <textarea name="family_history" class="form-textarea" placeholder="Maladies héréditaires ou antécédents familiaux...">{{ old('family_history') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Médicaments actuels</label>
                            <textarea name="current_medications" class="form-textarea" placeholder="Médicaments pris régulièrement...">{{ old('current_medications') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Vaccinations</label>
                            <textarea name="vaccinations" class="form-textarea" placeholder="Vaccins reçus et dates...">{{ old('vaccinations') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mode de vie</label>
                            <textarea name="lifestyle" class="form-textarea" placeholder="Tabac, alcool, activité physique...">{{ old('lifestyle') }}</textarea>
                        </div>
                    </div>

                    <!-- Signes vitaux -->
                    <div class="form-section">
                        <h3>📊 Signes Vitaux</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Taille (cm)</label>
                                <input type="number" name="height" class="form-control" value="{{ old('height') }}" min="50" max="250">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Poids (kg)</label>
                                <input type="number" name="weight" class="form-control" value="{{ old('weight') }}" min="10" max="300" step="0.1">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tension artérielle</label>
                                <input type="text" name="blood_pressure" class="form-control" value="{{ old('blood_pressure') }}" placeholder="ex: 120/80">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Fréquence cardiaque (bpm)</label>
                                <input type="number" name="heart_rate" class="form-control" value="{{ old('heart_rate') }}" min="40" max="200">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Température (°C)</label>
                                <input type="number" name="temperature" class="form-control" value="{{ old('temperature') }}" min="30" max="45" step="0.1">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fréquence respiratoire (rpm)</label>
                                <input type="number" name="respiratory_rate" class="form-control" value="{{ old('respiratory_rate') }}" min="8" max="50">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Saturation en oxygène (%)</label>
                            <input type="number" name="oxygen_saturation" class="form-control" value="{{ old('oxygen_saturation') }}" min="70" max="100" step="0.1">
                        </div>
                    </div>

                    <!-- Informations sociales -->
                    <div class="form-section">
                        <h3>🌍 Informations Sociales</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Langues parlées</label>
                                <input type="text" name="languages_spoken" class="form-control" value="{{ old('languages_spoken') }}" placeholder="ex: Français, Anglais">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Religion</label>
                                <input type="text" name="religion" class="form-control" value="{{ old('religion') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Situation économique</label>
                                <select name="economic_status" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="aisé" {{ old('economic_status') == 'aisé' ? 'selected' : '' }}>Aisé</option>
                                    <option value="moyen" {{ old('economic_status') == 'moyen' ? 'selected' : '' }}>Moyen</option>
                                    <option value="modeste" {{ old('economic_status') == 'modeste' ? 'selected' : '' }}>Modeste</option>
                                    <option value="précaire" {{ old('economic_status') == 'précaire' ? 'selected' : '' }}>Précaire</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Préférences culturelles</label>
                            <textarea name="cultural_preferences" class="form-textarea" placeholder="Préférences culturelles importantes...">{{ old('cultural_preferences') }}</textarea>
                        </div>
                    </div>

                    <!-- Informations administratives -->
                    <div class="form-section">
                        <h3>📋 Informations Administratives</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Numéro de sécurité sociale</label>
                                <input type="text" name="social_security_number" class="form-control" value="{{ old('social_security_number') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Assurance maladie</label>
                                <input type="text" name="insurance_provider" class="form-control" value="{{ old('insurance_provider') }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Établissement de référence</label>
                                <input type="text" name="reference_health_facility" class="form-control" value="{{ old('reference_health_facility') }}">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Type de couverture</label>
                                <select name="insurance_type" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="CNAM" {{ old('insurance_type') == 'CNAM' ? 'selected' : '' }}>CNAM</option>
                                    <option value="IPM" {{ old('insurance_type') == 'IPM' ? 'selected' : '' }}>IPM</option>
                                    <option value="mutuelle_privee" {{ old('insurance_type') == 'mutuelle_privee' ? 'selected' : '' }}>Mutuelle privée</option>
                                    <option value="sans_couverture" {{ old('insurance_type') == 'sans_couverture' ? 'selected' : '' }}>Sans couverture</option>
                                    <option value="autre" {{ old('insurance_type') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Numéro d'assurance</label>
                                <input type="text" name="insurance_number" class="form-control" value="{{ old('insurance_number') }}" placeholder="Numéro de police d'assurance">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Date d'expiration de l'assurance</label>
                            <input type="date" name="insurance_expiry_date" class="form-control" value="{{ old('insurance_expiry_date') }}">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">💾 Créer le Dossier Médical</button>
                        <a href="{{ url()->previous() }}" class="btn btn-warning">↩️ Retour</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html> 