<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier le Dossier Médical - MediCare</title>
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
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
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
        
        .info-section {
            background: rgba(102, 126, 234, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #667eea;
        }
        
        .info-title {
            font-weight: 600;
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .info-item {
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        
        .info-label {
            font-weight: 600;
            color: #4a5568;
        }
        
        .changes-section {
            background: rgba(255, 193, 7, 0.1);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 4px solid #ffc107;
        }
        
        .changes-title {
            font-weight: 600;
            color: #856404;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .change-item {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        @media (max-width: 768px) {
            .form-actions { flex-direction: column; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Modifier le Dossier</div>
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
                <div class="card-title">
                    <i class="fas fa-edit"></i>
                    Modifier le Dossier Médical
                </div>

                <!-- Informations de la demande -->
                <div class="info-section">
                    <div class="info-title">
                        <i class="fas fa-info-circle"></i> Informations de la demande
                    </div>
                    <div class="info-item">
                        <span class="info-label">Patient:</span> {{ $medicalRecord->patient->first_name }} {{ $medicalRecord->patient->last_name }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Demande #:</span> {{ $modificationRequest->id }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date de la demande:</span> {{ $modificationRequest->created_at->format('d/m/Y à H:i') }}
                    </div>
                </div>

                <!-- Modifications demandées -->
                <div class="changes-section">
                    <div class="changes-title">
                        <i class="fas fa-list"></i> Modifications demandées par le patient
                    </div>
                    @foreach($requestedChanges as $index => $change)
                        <div class="change-item">
                            <strong>Modification #{{ $index + 1 }}:</strong><br>
                            {{ $change }}
                        </div>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('modification-requests.update-medical-record', $modificationRequest) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-grid">
                        <!-- Informations d'identification -->
                        <div>
                            <h3 style="color: #667eea; margin-bottom: 1rem;">
                                <i class="fas fa-id-card"></i> Informations d'Identification
                            </h3>
                            
                            <div class="form-group">
                                <label for="nationality" class="form-label">Nationalité *</label>
                                <input type="text" id="nationality" name="nationality" class="form-input" value="{{ $medicalRecord->nationality }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="national_id" class="form-label">Numéro CNI</label>
                                <input type="text" id="national_id" name="national_id" class="form-input" value="{{ $medicalRecord->national_id }}">
                            </div>
                            
                            <div class="form-group">
                                <label for="profession" class="form-label">Profession</label>
                                <input type="text" id="profession" name="profession" class="form-input" value="{{ $medicalRecord->profession }}">
                            </div>
                            
                            <div class="form-group">
                                <label for="marital_status" class="form-label">Situation familiale</label>
                                <select id="marital_status" name="marital_status" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="célibataire" {{ $medicalRecord->marital_status == 'célibataire' ? 'selected' : '' }}>Célibataire</option>
                                    <option value="marié" {{ $medicalRecord->marital_status == 'marié' ? 'selected' : '' }}>Marié</option>
                                    <option value="divorcé" {{ $medicalRecord->marital_status == 'divorcé' ? 'selected' : '' }}>Divorcé</option>
                                    <option value="veuf" {{ $medicalRecord->marital_status == 'veuf' ? 'selected' : '' }}>Veuf</option>
                                </select>
                            </div>
                        </div>

                        <!-- Contact d'urgence -->
                        <div>
                            <h3 style="color: #667eea; margin-bottom: 1rem;">
                                <i class="fas fa-phone-alt"></i> Contact d'Urgence
                            </h3>
                            
                            <div class="form-group">
                                <label for="emergency_contact_name" class="form-label">Nom du contact</label>
                                <input type="text" id="emergency_contact_name" name="emergency_contact_name" class="form-input" value="{{ $medicalRecord->emergency_contact_name }}">
                            </div>
                            
                            <div class="form-group">
                                <label for="emergency_contact_relation" class="form-label">Lien avec le patient</label>
                                <input type="text" id="emergency_contact_relation" name="emergency_contact_relation" class="form-input" value="{{ $medicalRecord->emergency_contact_relation }}">
                            </div>
                            
                            <div class="form-group">
                                <label for="emergency_contact_phone" class="form-label">Téléphone</label>
                                <input type="text" id="emergency_contact_phone" name="emergency_contact_phone" class="form-input" value="{{ $medicalRecord->emergency_contact_phone }}">
                            </div>
                        </div>

                        <!-- Informations médicales -->
                        <div>
                            <h3 style="color: #667eea; margin-bottom: 1rem;">
                                <i class="fas fa-heartbeat"></i> Informations Médicales
                            </h3>
                            
                            <div class="form-group">
                                <label for="blood_type" class="form-label">Groupe sanguin</label>
                                <select id="blood_type" name="blood_type" class="form-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="A+" {{ $medicalRecord->blood_type == 'A+' ? 'selected' : '' }}>A+</option>
                                    <option value="A-" {{ $medicalRecord->blood_type == 'A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ $medicalRecord->blood_type == 'B+' ? 'selected' : '' }}>B+</option>
                                    <option value="B-" {{ $medicalRecord->blood_type == 'B-' ? 'selected' : '' }}>B-</option>
                                    <option value="AB+" {{ $medicalRecord->blood_type == 'AB+' ? 'selected' : '' }}>AB+</option>
                                    <option value="AB-" {{ $medicalRecord->blood_type == 'AB-' ? 'selected' : '' }}>AB-</option>
                                    <option value="O+" {{ $medicalRecord->blood_type == 'O+' ? 'selected' : '' }}>O+</option>
                                    <option value="O-" {{ $medicalRecord->blood_type == 'O-' ? 'selected' : '' }}>O-</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="allergies" class="form-label">Allergies</label>
                                <textarea id="allergies" name="allergies" class="form-input form-textarea">{{ $medicalRecord->allergies }}</textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="medical_history" class="form-label">Antécédents médicaux</label>
                                <textarea id="medical_history" name="medical_history" class="form-input form-textarea">{{ $medicalRecord->medical_history }}</textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="surgical_history" class="form-label">Antécédents chirurgicaux</label>
                                <textarea id="surgical_history" name="surgical_history" class="form-input form-textarea">{{ $medicalRecord->surgical_history }}</textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="family_history" class="form-label">Antécédents familiaux</label>
                                <textarea id="family_history" name="family_history" class="form-input form-textarea">{{ $medicalRecord->family_history }}</textarea>
                            </div>
                        </div>

                        <!-- Constantes vitales -->
                        <div>
                            <h3 style="color: #667eea; margin-bottom: 1rem;">
                                <i class="fas fa-chart-line"></i> Constantes Vitales
                            </h3>
                            
                            <div class="form-group">
                                <label for="height" class="form-label">Taille (cm)</label>
                                <input type="number" id="height" name="height" class="form-input" value="{{ $medicalRecord->height }}" min="50" max="250">
                            </div>
                            
                            <div class="form-group">
                                <label for="weight" class="form-label">Poids (kg)</label>
                                <input type="number" id="weight" name="weight" class="form-input" value="{{ $medicalRecord->weight }}" min="10" max="300" step="0.1">
                            </div>
                            
                            <div class="form-group">
                                <label for="blood_pressure" class="form-label">Tension artérielle</label>
                                <input type="text" id="blood_pressure" name="blood_pressure" class="form-input" value="{{ $medicalRecord->blood_pressure }}" placeholder="ex: 120/80">
                            </div>
                            
                            <div class="form-group">
                                <label for="heart_rate" class="form-label">Fréquence cardiaque (bpm)</label>
                                <input type="number" id="heart_rate" name="heart_rate" class="form-input" value="{{ $medicalRecord->heart_rate }}" min="40" max="200">
                            </div>
                            
                            <div class="form-group">
                                <label for="temperature" class="form-label">Température (°C)</label>
                                <input type="number" id="temperature" name="temperature" class="form-input" value="{{ $medicalRecord->temperature }}" min="30" max="45" step="0.1">
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <a href="{{ route('modification-requests.doctor-show', $modificationRequest) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Mettre à jour le dossier
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html> 