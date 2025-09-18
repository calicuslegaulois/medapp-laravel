<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier Dossier Médical - MediCare</title>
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
        
        .patient-info {
            background: #e8f5e8;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border-left: 4px solid #28a745;
        }
        .patient-name {
            font-size: 1.2rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 0.5rem;
        }
        
        .form-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }
        .form-section h3 {
            color: #28a745;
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
            border-color: #28a745;
            box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.2);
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
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        
        .form-actions {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #ddd;
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Modification Dossier Médical</div>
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

            <div class="card">
                <div class="card-title">✏️ Modifier le Dossier Médical</div>
                
                <!-- Informations du patient -->
                <div class="patient-info">
                    <div class="patient-name">
                        Patient : {{ $medicalRecord->patient->first_name }} {{ $medicalRecord->patient->last_name }}
                    </div>
                    <div>Email : {{ $medicalRecord->patient->email }}</div>
                    <div>Téléphone : {{ $medicalRecord->patient->phone }}</div>
                    <div>Statut : <strong>{{ $medicalRecord->status_label }}</strong></div>
                </div>

                <form method="POST" action="{{ route('medical-records.doctor-update', $medicalRecord) }}">
                    @csrf
                    @method('PUT')

                    <!-- Informations d'identification -->
                    <div class="form-section">
                        <h3>🆔 Informations d'Identification</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nationalité <span class="required">*</span></label>
                                <input type="text" name="nationality" class="form-control" value="{{ old('nationality', $medicalRecord->nationality) }}" required>
                                @error('nationality')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Numéro CNI</label>
                                <input type="text" name="national_id" class="form-control" value="{{ old('national_id', $medicalRecord->national_id) }}">
                                @error('national_id')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Profession</label>
                                <input type="text" name="profession" class="form-control" value="{{ old('profession', $medicalRecord->profession) }}">
                                @error('profession')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Situation familiale</label>
                                <select name="marital_status" class="form-control">
                                    <option value="">Sélectionner...</option>
                                    <option value="célibataire" {{ old('marital_status', $medicalRecord->marital_status) == 'célibataire' ? 'selected' : '' }}>Célibataire</option>
                                    <option value="marié" {{ old('marital_status', $medicalRecord->marital_status) == 'marié' ? 'selected' : '' }}>Marié</option>
                                    <option value="divorcé" {{ old('marital_status', $medicalRecord->marital_status) == 'divorcé' ? 'selected' : '' }}>Divorcé</option>
                                    <option value="veuf" {{ old('marital_status', $medicalRecord->marital_status) == 'veuf' ? 'selected' : '' }}>Veuf</option>
                                </select>
                                @error('marital_status')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contact d'urgence -->
                    <div class="form-section">
                        <h3>🚨 Contact d'Urgence</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nom du contact</label>
                                <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name', $medicalRecord->emergency_contact_name) }}">
                                @error('emergency_contact_name')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Lien avec le patient</label>
                                <input type="text" name="emergency_contact_relation" class="form-control" value="{{ old('emergency_contact_relation', $medicalRecord->emergency_contact_relation) }}">
                                @error('emergency_contact_relation')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone', $medicalRecord->emergency_contact_phone) }}">
                            @error('emergency_contact_phone')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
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
                                @error('blood_type')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Allergies</label>
                            <textarea name="allergies" class="form-control" placeholder="Listez toutes les allergies connues...">{{ old('allergies', $medicalRecord->allergies) }}</textarea>
                            @error('allergies')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Antécédents médicaux</label>
                            <textarea name="medical_history" class="form-control" placeholder="Antécédents médicaux importants...">{{ old('medical_history', $medicalRecord->medical_history) }}</textarea>
                            @error('medical_history')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Antécédents chirurgicaux</label>
                            <textarea name="surgical_history" class="form-control" placeholder="Interventions chirurgicales passées...">{{ old('surgical_history', $medicalRecord->surgical_history) }}</textarea>
                            @error('surgical_history')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Antécédents familiaux</label>
                            <textarea name="family_history" class="form-control" placeholder="Maladies héréditaires ou antécédents familiaux...">{{ old('family_history', $medicalRecord->family_history) }}</textarea>
                            @error('family_history')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Médicaments actuels</label>
                            <textarea name="current_medications" class="form-control" placeholder="Médicaments pris régulièrement...">{{ old('current_medications', $medicalRecord->current_medications) }}</textarea>
                            @error('current_medications')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Vaccinations</label>
                            <textarea name="vaccinations" class="form-control" placeholder="Vaccins reçus et dates...">{{ old('vaccinations', $medicalRecord->vaccinations) }}</textarea>
                            @error('vaccinations')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mode de vie</label>
                            <textarea name="lifestyle" class="form-control" placeholder="Tabac, alcool, activité physique...">{{ old('lifestyle', $medicalRecord->lifestyle) }}</textarea>
                            @error('lifestyle')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Constantes vitales -->
                    <div class="form-section">
                        <h3>📊 Constantes Vitales</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Taille (cm)</label>
                                <input type="number" name="height" class="form-control" value="{{ old('height', $medicalRecord->height) }}" min="50" max="250" step="0.1">
                                @error('height')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Poids (kg)</label>
                                <input type="number" name="weight" class="form-control" value="{{ old('weight', $medicalRecord->weight) }}" min="10" max="300" step="0.1">
                                @error('weight')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Tension artérielle</label>
                                <input type="text" name="blood_pressure" class="form-control" value="{{ old('blood_pressure', $medicalRecord->blood_pressure) }}" placeholder="ex: 120/80">
                                @error('blood_pressure')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fréquence cardiaque (bpm)</label>
                                <input type="number" name="heart_rate" class="form-control" value="{{ old('heart_rate', $medicalRecord->heart_rate) }}" min="40" max="200">
                                @error('heart_rate')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Température (°C)</label>
                                <input type="number" name="temperature" class="form-control" value="{{ old('temperature', $medicalRecord->temperature) }}" min="30" max="45" step="0.1">
                                @error('temperature')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fréquence respiratoire (rpm)</label>
                                <input type="number" name="respiratory_rate" class="form-control" value="{{ old('respiratory_rate', $medicalRecord->respiratory_rate) }}" min="8" max="50">
                                @error('respiratory_rate')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Saturation en O₂ (%)</label>
                            <input type="number" name="oxygen_saturation" class="form-control" value="{{ old('oxygen_saturation', $medicalRecord->oxygen_saturation) }}" min="70" max="100">
                            @error('oxygen_saturation')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Informations complémentaires -->
                    <div class="form-section">
                        <h3>📝 Informations Complémentaires</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Langues parlées</label>
                                <input type="text" name="languages_spoken" class="form-control" value="{{ old('languages_spoken', $medicalRecord->languages_spoken) }}">
                                @error('languages_spoken')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Religion</label>
                                <input type="text" name="religion" class="form-control" value="{{ old('religion', $medicalRecord->religion) }}">
                                @error('religion')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Préférences culturelles</label>
                            <textarea name="cultural_preferences" class="form-control" placeholder="Préférences culturelles ou religieuses...">{{ old('cultural_preferences', $medicalRecord->cultural_preferences) }}</textarea>
                            @error('cultural_preferences')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Situation économique</label>
                            <select name="economic_status" class="form-control">
                                <option value="">Sélectionner...</option>
                                <option value="faible" {{ old('economic_status', $medicalRecord->economic_status) == 'faible' ? 'selected' : '' }}>Faible</option>
                                <option value="moyen" {{ old('economic_status', $medicalRecord->economic_status) == 'moyen' ? 'selected' : '' }}>Moyen</option>
                                <option value="élevé" {{ old('economic_status', $medicalRecord->economic_status) == 'élevé' ? 'selected' : '' }}>Élevé</option>
                            </select>
                            @error('economic_status')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Couverture médicale -->
                    <div class="form-section">
                        <h3>🏥 Couverture Médicale</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Numéro de sécurité sociale</label>
                                <input type="text" name="social_security_number" class="form-control" value="{{ old('social_security_number', $medicalRecord->social_security_number) }}">
                                @error('social_security_number')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Assureur</label>
                                <input type="text" name="insurance_provider" class="form-control" value="{{ old('insurance_provider', $medicalRecord->insurance_provider) }}">
                                @error('insurance_provider')
                                    <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Établissement de référence</label>
                            <input type="text" name="reference_health_facility" class="form-control" value="{{ old('reference_health_facility', $medicalRecord->reference_health_facility) }}">
                            @error('reference_health_facility')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Notes du médecin -->
                    <div class="form-section">
                        <h3>👨‍⚕️ Notes du Médecin</h3>
                        <div class="form-group">
                            <label class="form-label">Observations et recommandations</label>
                            <textarea name="doctor_notes" class="form-control" placeholder="Ajoutez vos observations médicales, recommandations ou notes importantes...">{{ old('doctor_notes', $medicalRecord->doctor_notes) }}</textarea>
                            @error('doctor_notes')
                                <div style="color: #dc3545; font-size: 0.9rem; margin-top: 0.25rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <a href="{{ route('medical-records.review', $medicalRecord) }}" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">💾 Enregistrer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html> 