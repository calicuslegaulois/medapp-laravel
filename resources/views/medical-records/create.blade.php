<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer Mon Dossier Médical - MediCare</title>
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
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .required {
            color: #dc3545;
        }
        .help-text {
            font-size: 0.9rem;
            color: #666;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👤 MediCare - Créer Mon Dossier Médical</div>
                <div class="user-info">
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('medical-records.index') }}" class="btn btn-secondary">Retour</a>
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
                <div class="card-title">📋 Créer Mon Dossier Médical</div>
                <p style="margin-bottom: 2rem; color: #666;">
                    Remplissez ce formulaire pour créer votre dossier médical complet. 
                    Les informations marquées d'un <span class="required">*</span> sont obligatoires.
                </p>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Erreurs de validation :</strong>
                        <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('medical-records.store') }}">
                    @csrf

                    <!-- Informations d'identification -->
                    <div class="form-section">
                        <h3>🆔 Informations d'Identification</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Nationalité <span class="required">*</span></label>
                            <input type="text" name="nationality" class="form-control" value="{{ old('nationality', 'Sénégalaise') }}" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Numéro CNI</label>
                                <input type="text" name="national_id" class="form-control" value="{{ old('national_id') }}" placeholder="Ex: 1234567890123">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Profession</label>
                                <input type="text" name="profession" class="form-control" value="{{ old('profession') }}" placeholder="Ex: Étudiant, Employé, Retraité">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Situation familiale</label>
                            <select name="marital_status" class="form-select">
                                <option value="">Sélectionner...</option>
                                <option value="célibataire" {{ old('marital_status') == 'célibataire' ? 'selected' : '' }}>Célibataire</option>
                                <option value="marié" {{ old('marital_status') == 'marié' ? 'selected' : '' }}>Marié</option>
                                <option value="divorcé" {{ old('marital_status') == 'divorcé' ? 'selected' : '' }}>Divorcé</option>
                                <option value="veuf" {{ old('marital_status') == 'veuf' ? 'selected' : '' }}>Veuf</option>
                            </select>
                        </div>
                    </div>

                    <!-- Contact d'urgence -->
                    <div class="form-section">
                        <h3>🚨 Contact d'Urgence</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Nom du contact d'urgence</label>
                            <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name') }}" placeholder="Nom et prénom">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Lien avec le contact</label>
                                <input type="text" name="emergency_contact_relation" class="form-control" value="{{ old('emergency_contact_relation') }}" placeholder="Ex: Époux, Parent, Ami">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Téléphone du contact</label>
                                <input type="text" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone') }}" placeholder="Ex: 0123456789">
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
                            <textarea name="allergies" class="form-textarea" placeholder="Listez vos allergies (médicaments, aliments, environnement)...">{{ old('allergies') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Maladies chroniques</label>
                            <textarea name="chronic_diseases" class="form-textarea" placeholder="Maladies chroniques (HTA, diabète, VIH, drépanocytose, etc.)...">{{ old('chronic_diseases') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Antécédents médicaux</label>
                            <textarea name="medical_history" class="form-textarea" placeholder="Maladies chroniques, hospitalisations, traitements en cours...">{{ old('medical_history') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Antécédents chirurgicaux</label>
                            <textarea name="surgical_history" class="form-textarea" placeholder="Opérations subies, dates, complications...">{{ old('surgical_history') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Antécédents familiaux</label>
                            <textarea name="family_history" class="form-textarea" placeholder="Maladies héréditaires dans la famille...">{{ old('family_history') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Médicaments en cours</label>
                            <textarea name="current_medications" class="form-textarea" placeholder="Traitements actuels, posologie...">{{ old('current_medications') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Vaccinations</label>
                            <textarea name="vaccinations" class="form-textarea" placeholder="Vaccins reçus, dates...">{{ old('vaccinations') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mode de vie</label>
                            <textarea name="lifestyle" class="form-textarea" placeholder="Tabac, alcool, activité physique, alimentation...">{{ old('lifestyle') }}</textarea>
                        </div>
                    </div>

                    <!-- Constantes vitales -->
                    <div class="form-section">
                        <h3>📊 Constantes Vitales</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Taille (cm)</label>
                                <input type="number" name="height" class="form-control" value="{{ old('height') }}" min="50" max="250" step="0.1" placeholder="Ex: 175">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Poids (kg)</label>
                                <input type="number" name="weight" class="form-control" value="{{ old('weight') }}" min="10" max="300" step="0.1" placeholder="Ex: 70">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Tension artérielle</label>
                                <input type="text" name="blood_pressure" class="form-control" value="{{ old('blood_pressure') }}" placeholder="Ex: 120/80">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fréquence cardiaque (bpm)</label>
                                <input type="number" name="heart_rate" class="form-control" value="{{ old('heart_rate') }}" min="40" max="200" placeholder="Ex: 72">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Température (°C)</label>
                                <input type="number" name="temperature" class="form-control" value="{{ old('temperature') }}" min="30" max="45" step="0.1" placeholder="Ex: 37.2">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fréquence respiratoire</label>
                                <input type="number" name="respiratory_rate" class="form-control" value="{{ old('respiratory_rate') }}" min="8" max="50" placeholder="Ex: 16">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Saturation en oxygène (%)</label>
                            <input type="number" name="oxygen_saturation" class="form-control" value="{{ old('oxygen_saturation') }}" min="70" max="100" placeholder="Ex: 98">
                        </div>
                    </div>

                    <!-- Informations complémentaires -->
                    <div class="form-section">
                        <h3>📝 Informations Complémentaires</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Langues parlées</label>
                            <textarea name="languages_spoken" class="form-textarea" placeholder="Ex: Français, Wolof, Anglais...">{{ old('languages_spoken') }}</textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Religion</label>
                                <input type="text" name="religion" class="form-control" value="{{ old('religion') }}" placeholder="Ex: Islam, Christianisme, Autre">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Situation économique</label>
                                <select name="economic_status" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="faible" {{ old('economic_status') == 'faible' ? 'selected' : '' }}>Faible</option>
                                    <option value="moyen" {{ old('economic_status') == 'moyen' ? 'selected' : '' }}>Moyen</option>
                                    <option value="élevé" {{ old('economic_status') == 'élevé' ? 'selected' : '' }}>Élevé</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Préférences culturelles</label>
                            <textarea name="cultural_preferences" class="form-textarea" placeholder="Préférences alimentaires, culturelles, etc...">{{ old('cultural_preferences') }}</textarea>
                        </div>
                    </div>

                    <!-- Couverture médicale -->
                    <div class="form-section">
                        <h3>🏛️ Couverture Médicale</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Numéro de sécurité sociale</label>
                                <input type="text" name="social_security_number" class="form-control" value="{{ old('social_security_number') }}" placeholder="Si applicable">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Assurance médicale</label>
                                <input type="text" name="insurance_provider" class="form-control" value="{{ old('insurance_provider') }}" placeholder="Nom de l'assurance">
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

                        <div class="form-group">
                            <label class="form-label">Établissement de santé de référence</label>
                            <input type="text" name="reference_health_facility" class="form-control" value="{{ old('reference_health_facility') }}" placeholder="Nom de l'établissement">
                        </div>
                    </div>

                    <div style="text-align: center; margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">
                            📋 Créer Mon Dossier Médical
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html> 