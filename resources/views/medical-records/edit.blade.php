<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier Mon Dossier Médical - MediCare</title>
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
            font-size: 1.2rem;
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
        .required {
            color: #dc3545;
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
            border-color: #17a2b8;
            box-shadow: 0 0 0 2px rgba(23, 162, 184, 0.2);
        }
        textarea.form-control {
            min-height: 80px;
            resize: vertical;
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
        .alert-danger { 
            background: #f8d7da; 
            color: #721c24; 
            border: 1px solid #f5c6cb; 
        }
        .submit-section {
            text-align: center;
            margin-top: 2rem;
            padding: 2rem;
            background: #e9ecef;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👤 MediCare - Modifier Mon Dossier</div>
                <div class="user-info">
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('medical-records.index') }}" class="btn btn-secondary">Retour au dossier</a>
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
                <div class="card-title">📋 Modifier Mon Dossier Médical</div>
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 1rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('medical-records.update', $medicalRecord) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- Informations d'identification -->
                    <div class="form-section">
                        <h3>🆔 Informations d'Identification</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nationalité <span class="required">*</span></label>
                                <input type="text" name="nationality" class="form-control" value="{{ old('nationality', $medicalRecord->nationality) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Numéro d'identité nationale <span class="required">*</span></label>
                                <input type="text" name="national_id" class="form-control" value="{{ old('national_id', $medicalRecord->national_id) }}" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Profession</label>
                                <input type="text" name="profession" class="form-control" value="{{ old('profession', $medicalRecord->profession) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">État civil</label>
                                <select name="marital_status" class="form-control">
                                    <option value="">Sélectionner...</option>
                                    <option value="célibataire" {{ old('marital_status', $medicalRecord->marital_status) == 'célibataire' ? 'selected' : '' }}>Célibataire</option>
                                    <option value="marié(e)" {{ old('marital_status', $medicalRecord->marital_status) == 'marié(e)' ? 'selected' : '' }}>Marié(e)</option>
                                    <option value="divorcé(e)" {{ old('marital_status', $medicalRecord->marital_status) == 'divorcé(e)' ? 'selected' : '' }}>Divorcé(e)</option>
                                    <option value="veuf/veuve" {{ old('marital_status', $medicalRecord->marital_status) == 'veuf/veuve' ? 'selected' : '' }}>Veuf/Veuve</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Contacts d'urgence -->
                    <div class="form-section">
                        <h3>🚨 Contacts d'Urgence</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nom du contact <span class="required">*</span></label>
                                <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name', $medicalRecord->emergency_contact_name) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Relation <span class="required">*</span></label>
                                <input type="text" name="emergency_contact_relation" class="form-control" value="{{ old('emergency_contact_relation', $medicalRecord->emergency_contact_relation) }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Téléphone du contact <span class="required">*</span></label>
                            <input type="text" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone', $medicalRecord->emergency_contact_phone) }}" required>
                        </div>
                    </div>

                    <!-- Informations médicales -->
                    <div class="form-section">
                        <h3>🏥 Informations Médicales</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Groupe sanguin</label>
                                <select name="blood_type" class="form-control">
                                    <option value="">Sélectionner...</option>
                                    <option value="A+" {{ old('blood_type', $medicalRecord->blood_type) == 'A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A-" {{ old('blood_type', $medicalRecord->blood_type) == 'A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ old('blood_type', $medicalRecord->blood_type) == 'B+' ? 'selected' : '' }}>B+</option>
                                    <option value="B-" {{ old('blood_type', $medicalRecord->blood_type) == 'B-' ? 'selected' : '' }}>B-</option>
                                    <option value="AB+" {{ old('blood_type', $medicalRecord->blood_type) == 'AB+' ? 'selected' : '' }}>AB+</option>
                                    <option value="AB-" {{ old('blood_type', $medicalRecord->blood_type) == 'AB-' ? 'selected' : '' }}>AB-</option>
                                    <option value="O+" {{ old('blood_type', $medicalRecord->blood_type) == 'O+' ? 'selected' : '' }}>O+</option>
                                    <option value="O-" {{ old('blood_type', $medicalRecord->blood_type) == 'O-' ? 'selected' : '' }}>O-</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Allergies</label>
                                <textarea name="allergies" class="form-control" placeholder="Listez vos allergies (médicaments, aliments, etc.)">{{ old('allergies', $medicalRecord->allergies) }}</textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Antécédents médicaux</label>
                            <textarea name="medical_history" class="form-control" placeholder="Maladies chroniques, conditions médicales importantes...">{{ old('medical_history', $medicalRecord->medical_history) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Antécédents chirurgicaux</label>
                            <textarea name="surgical_history" class="form-control" placeholder="Opérations, interventions chirurgicales...">{{ old('surgical_history', $medicalRecord->surgical_history) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Antécédents familiaux</label>
                            <textarea name="family_history" class="form-control" placeholder="Maladies héréditaires dans la famille...">{{ old('family_history', $medicalRecord->family_history) }}</textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Médicaments actuels</label>
                                <textarea name="current_medications" class="form-control" placeholder="Médicaments pris régulièrement...">{{ old('current_medications', $medicalRecord->current_medications) }}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Vaccinations</label>
                                <textarea name="vaccinations" class="form-control" placeholder="Vaccins reçus et dates...">{{ old('vaccinations', $medicalRecord->vaccinations) }}</textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mode de vie</label>
                            <textarea name="lifestyle" class="form-control" placeholder="Activités physiques, habitudes alimentaires, tabac, alcool...">{{ old('lifestyle', $medicalRecord->lifestyle) }}</textarea>
                        </div>
                    </div>

                    <!-- Signes vitaux -->
                    <div class="form-section">
                        <h3>💓 Signes Vitaux</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Taille (cm)</label>
                                <input type="number" name="height" class="form-control" value="{{ old('height', $medicalRecord->height) }}" step="0.01">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Poids (kg)</label>
                                <input type="number" name="weight" class="form-control" value="{{ old('weight', $medicalRecord->weight) }}" step="0.01">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Tension artérielle</label>
                                <input type="text" name="blood_pressure" class="form-control" value="{{ old('blood_pressure', $medicalRecord->blood_pressure) }}" placeholder="ex: 12/8">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fréquence cardiaque (bpm)</label>
                                <input type="number" name="heart_rate" class="form-control" value="{{ old('heart_rate', $medicalRecord->heart_rate) }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Température (°C)</label>
                                <input type="number" name="temperature" class="form-control" value="{{ old('temperature', $medicalRecord->temperature) }}" step="0.1">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fréquence respiratoire (rpm)</label>
                                <input type="number" name="respiratory_rate" class="form-control" value="{{ old('respiratory_rate', $medicalRecord->respiratory_rate) }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Saturation en oxygène (%)</label>
                            <input type="number" name="oxygen_saturation" class="form-control" value="{{ old('oxygen_saturation', $medicalRecord->oxygen_saturation) }}" min="0" max="100">
                        </div>
                    </div>

                    <!-- Informations complémentaires -->
                    <div class="form-section">
                        <h3>📝 Informations Complémentaires</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Langues parlées</label>
                                <input type="text" name="languages_spoken" class="form-control" value="{{ old('languages_spoken', $medicalRecord->languages_spoken) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Religion</label>
                                <input type="text" name="religion" class="form-control" value="{{ old('religion', $medicalRecord->religion) }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Préférences culturelles</label>
                                <input type="text" name="cultural_preferences" class="form-control" value="{{ old('cultural_preferences', $medicalRecord->cultural_preferences) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Statut économique</label>
                                <select name="economic_status" class="form-control">
                                    <option value="">Sélectionner...</option>
                                    <option value="faible" {{ old('economic_status', $medicalRecord->economic_status) == 'faible' ? 'selected' : '' }}>Faible</option>
                                    <option value="moyen" {{ old('economic_status', $medicalRecord->economic_status) == 'moyen' ? 'selected' : '' }}>Moyen</option>
                                    <option value="élevé" {{ old('economic_status', $medicalRecord->economic_status) == 'élevé' ? 'selected' : '' }}>Élevé</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Couverture médicale -->
                    <div class="form-section">
                        <h3>🏥 Couverture Médicale</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Numéro de sécurité sociale</label>
                                <input type="text" name="social_security_number" class="form-control" value="{{ old('social_security_number', $medicalRecord->social_security_number) }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Assureur</label>
                                <input type="text" name="insurance_provider" class="form-control" value="{{ old('insurance_provider', $medicalRecord->insurance_provider) }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Établissement de référence</label>
                            <input type="text" name="reference_health_facility" class="form-control" value="{{ old('reference_health_facility', $medicalRecord->reference_health_facility) }}">
                        </div>
                    </div>

                    <div class="submit-section">
                        <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">
                            💾 Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html> 