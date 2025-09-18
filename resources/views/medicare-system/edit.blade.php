<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier Dossier Médical - {{ $patient->first_name }} {{ $patient->last_name }}</title>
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
        
        .main-content { padding: 2rem 0; }
        
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .form-title {
            font-size: 2rem;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            margin-bottom: 0.5rem;
        }
        
        .form-subtitle {
            color: #666;
            font-size: 1.1rem;
        }
        
        .form-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
        }
        
        .section-title {
            font-size: 1.3rem;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-label {
            display: block;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #555;
        }
        
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
        }
        
        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #e9ecef;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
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
        
        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-actions { flex-direction: column; }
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
            <a href="{{ route('medicare-system.show', $patient->id) }}" class="back-btn">← Retour au dossier médical</a>
            
            <div class="form-container">
                <div class="form-header">
                    <h1 class="form-title">✏️ Modifier le Dossier Médical</h1>
                    <p class="form-subtitle">{{ $patient->first_name }} {{ $patient->last_name }}</p>
                </div>

                <form method="POST" action="{{ route('medicare-system.update', $patient->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-section">
                        <h2 class="section-title">🆔 Informations Personnelles</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nationalité *</label>
                                <input type="text" name="nationality" class="form-input" value="{{ $patient->medicalRecord->nationality ?? '' }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Numéro national</label>
                                <input type="text" name="national_id" class="form-input" value="{{ $patient->medicalRecord->national_id ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Profession</label>
                                <input type="text" name="profession" class="form-input" value="{{ $patient->medicalRecord->profession ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Statut marital</label>
                                <select name="marital_status" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="célibataire" {{ ($patient->medicalRecord->marital_status ?? '') === 'célibataire' ? 'selected' : '' }}>Célibataire</option>
                                    <option value="marié" {{ ($patient->medicalRecord->marital_status ?? '') === 'marié' ? 'selected' : '' }}>Marié</option>
                                    <option value="divorcé" {{ ($patient->medicalRecord->marital_status ?? '') === 'divorcé' ? 'selected' : '' }}>Divorcé</option>
                                    <option value="veuf" {{ ($patient->medicalRecord->marital_status ?? '') === 'veuf' ? 'selected' : '' }}>Veuf</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-title">📞 Contact d'Urgence</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nom du contact</label>
                                <input type="text" name="emergency_contact_name" class="form-input" value="{{ $patient->medicalRecord->emergency_contact_name ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Relation</label>
                                <input type="text" name="emergency_contact_relation" class="form-input" value="{{ $patient->medicalRecord->emergency_contact_relation ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="emergency_contact_phone" class="form-input" value="{{ $patient->medicalRecord->emergency_contact_phone ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-title">🩺 Informations Médicales</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Groupe sanguin</label>
                                <select name="blood_type" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="A+" {{ ($patient->medicalRecord->blood_type ?? '') === 'A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A-" {{ ($patient->medicalRecord->blood_type ?? '') === 'A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ ($patient->medicalRecord->blood_type ?? '') === 'B+' ? 'selected' : '' }}>B+</option>
                                    <option value="B-" {{ ($patient->medicalRecord->blood_type ?? '') === 'B-' ? 'selected' : '' }}>B-</option>
                                    <option value="AB+" {{ ($patient->medicalRecord->blood_type ?? '') === 'AB+' ? 'selected' : '' }}>AB+</option>
                                    <option value="AB-" {{ ($patient->medicalRecord->blood_type ?? '') === 'AB-' ? 'selected' : '' }}>AB-</option>
                                    <option value="O+" {{ ($patient->medicalRecord->blood_type ?? '') === 'O+' ? 'selected' : '' }}>O+</option>
                                    <option value="O-" {{ ($patient->medicalRecord->blood_type ?? '') === 'O-' ? 'selected' : '' }}>O-</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Taille (cm)</label>
                                <input type="number" name="height" class="form-input" value="{{ $patient->medicalRecord->height ?? '' }}" min="50" max="250">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Poids (kg)</label>
                                <input type="number" name="weight" class="form-input" value="{{ $patient->medicalRecord->weight ?? '' }}" min="10" max="300" step="0.1">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tension artérielle</label>
                                <input type="text" name="blood_pressure" class="form-input" value="{{ $patient->medicalRecord->blood_pressure ?? '' }}" placeholder="ex: 120/80">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fréquence cardiaque (bpm)</label>
                                <input type="number" name="heart_rate" class="form-input" value="{{ $patient->medicalRecord->heart_rate ?? '' }}" min="40" max="200">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Température (°C)</label>
                                <input type="number" name="temperature" class="form-input" value="{{ $patient->medicalRecord->temperature ?? '' }}" min="30" max="45" step="0.1">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Fréquence respiratoire</label>
                                <input type="number" name="respiratory_rate" class="form-input" value="{{ $patient->medicalRecord->respiratory_rate ?? '' }}" min="8" max="50">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Saturation O2 (%)</label>
                                <input type="number" name="oxygen_saturation" class="form-input" value="{{ $patient->medicalRecord->oxygen_saturation ?? '' }}" min="70" max="100">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-title">📋 Antécédents Médicaux</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Allergies</label>
                                <textarea name="allergies" class="form-textarea" placeholder="Listez toutes les allergies connues...">{{ $patient->medicalRecord->allergies ?? '' }}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Antécédents médicaux</label>
                                <textarea name="medical_history" class="form-textarea" placeholder="Antécédents médicaux importants...">{{ $patient->medicalRecord->medical_history ?? '' }}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Antécédents chirurgicaux</label>
                                <textarea name="surgical_history" class="form-textarea" placeholder="Interventions chirurgicales passées...">{{ $patient->medicalRecord->surgical_history ?? '' }}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Antécédents familiaux</label>
                                <textarea name="family_history" class="form-textarea" placeholder="Maladies héréditaires familiales...">{{ $patient->medicalRecord->family_history ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-title">💊 Traitements et Vaccinations</h2>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Médicaments actuels</label>
                                <textarea name="current_medications" class="form-textarea" placeholder="Médicaments en cours de traitement...">{{ $patient->medicalRecord->current_medications ?? '' }}</textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Vaccinations</label>
                                <textarea name="vaccinations" class="form-textarea" placeholder="Vaccinations reçues...">{{ $patient->medicalRecord->vaccinations ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-title">📝 Notes du Médecin</h2>
                        <div class="form-group">
                            <textarea name="doctor_notes" class="form-textarea" placeholder="Notes et observations médicales...">{{ $patient->medicalRecord->doctor_notes ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('medicare-system.show', $patient->id) }}" class="btn btn-cancel">Annuler</a>
                        <button type="submit" class="btn btn-primary">✅ Enregistrer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html> 