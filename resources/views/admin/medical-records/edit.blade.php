<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Dossier Médical - {{ $patient->first_name }} {{ $patient->last_name }} - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-primary {
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            color: white;
        }

        .btn-primary:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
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

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 2rem;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .form-control {
            padding: 0.8rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .form-text {
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
        }

        .patient-info {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .patient-info h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .patient-info p {
            color: #666;
            margin-bottom: 0.25rem;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="dashboard-header">
                <div>
                    <h1>✏️ Modifier Dossier Médical</h1>
                    <p>{{ $patient->first_name }} {{ $patient->last_name }}</p>
                </div>
                <a href="{{ route('admin.medical-records.show', $patient->id) }}" class="btn btn-primary">
                    ← Retour au dossier
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="form-card">
            <div class="form-title">
                ✏️ Modifier le Dossier Médical
            </div>

            <div class="patient-info">
                <h3>👤 Patient</h3>
                <p><strong>Nom:</strong> {{ $patient->first_name }} {{ $patient->last_name }}</p>
                <p><strong>Email:</strong> {{ $patient->email }}</p>
                <p><strong>ID:</strong> #{{ $patient->id }}</p>
            </div>

            <form method="POST" action="{{ route('admin.medical-records.update', $patient->id) }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label for="blood_type" class="form-label">Groupe Sanguin</label>
                        <select id="blood_type" name="blood_type" class="form-control @error('blood_type') is-invalid @enderror">
                            <option value="">Sélectionner...</option>
                            <option value="A+" {{ old('blood_type', $patient->medicalRecord->blood_type ?? '') === 'A+' ? 'selected' : '' }}>A+</option>
                            <option value="A-" {{ old('blood_type', $patient->medicalRecord->blood_type ?? '') === 'A-' ? 'selected' : '' }}>A-</option>
                            <option value="B+" {{ old('blood_type', $patient->medicalRecord->blood_type ?? '') === 'B+' ? 'selected' : '' }}>B+</option>
                            <option value="B-" {{ old('blood_type', $patient->medicalRecord->blood_type ?? '') === 'B-' ? 'selected' : '' }}>B-</option>
                            <option value="AB+" {{ old('blood_type', $patient->medicalRecord->blood_type ?? '') === 'AB+' ? 'selected' : '' }}>AB+</option>
                            <option value="AB-" {{ old('blood_type', $patient->medicalRecord->blood_type ?? '') === 'AB-' ? 'selected' : '' }}>AB-</option>
                            <option value="O+" {{ old('blood_type', $patient->medicalRecord->blood_type ?? '') === 'O+' ? 'selected' : '' }}>O+</option>
                            <option value="O-" {{ old('blood_type', $patient->medicalRecord->blood_type ?? '') === 'O-' ? 'selected' : '' }}>O-</option>
                        </select>
                        @error('blood_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Statut du Dossier</label>
                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="draft" {{ old('status', $patient->medicalRecord->status ?? '') === 'draft' ? 'selected' : '' }}>📝 Brouillon</option>
                            <option value="submitted" {{ old('status', $patient->medicalRecord->status ?? '') === 'submitted' ? 'selected' : '' }}>📤 Soumis</option>
                            <option value="under_review" {{ old('status', $patient->medicalRecord->status ?? '') === 'under_review' ? 'selected' : '' }}>🔍 En cours de validation</option>
                            <option value="approved" {{ old('status', $patient->medicalRecord->status ?? '') === 'approved' ? 'selected' : '' }}>✅ Approuvé</option>
                            <option value="rejected" {{ old('status', $patient->medicalRecord->status ?? '') === 'rejected' ? 'selected' : '' }}>❌ Rejeté</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="allergies" class="form-label">Allergies</label>
                        <textarea id="allergies" 
                                  name="allergies" 
                                  class="form-control @error('allergies') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Liste des allergies connues...">{{ old('allergies', $patient->medicalRecord->allergies ?? '') }}</textarea>
                        @error('allergies')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="medical_history" class="form-label">Antécédents Médicaux</label>
                        <textarea id="medical_history" 
                                  name="medical_history" 
                                  class="form-control @error('medical_history') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Antécédents médicaux et maladies chroniques...">{{ old('medical_history', $patient->medicalRecord->medical_history ?? '') }}</textarea>
                        @error('medical_history')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="current_medications" class="form-label">Médicaments Actuels</label>
                        <textarea id="current_medications" 
                                  name="current_medications" 
                                  class="form-control @error('current_medications') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Médicaments pris actuellement...">{{ old('current_medications', $patient->medicalRecord->current_medications ?? '') }}</textarea>
                        @error('current_medications')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="family_history" class="form-label">Antécédents Familiaux</label>
                        <textarea id="family_history" 
                                  name="family_history" 
                                  class="form-control @error('family_history') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Antécédents médicaux familiaux...">{{ old('family_history', $patient->medicalRecord->family_history ?? '') }}</textarea>
                        @error('family_history')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="surgical_history" class="form-label">Antécédents Chirurgicaux</label>
                        <textarea id="surgical_history" 
                                  name="surgical_history" 
                                  class="form-control @error('surgical_history') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Interventions chirurgicales passées...">{{ old('surgical_history', $patient->medicalRecord->surgical_history ?? '') }}</textarea>
                        @error('surgical_history')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lifestyle" class="form-label">Mode de Vie</label>
                        <textarea id="lifestyle" 
                                  name="lifestyle" 
                                  class="form-control @error('lifestyle') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Habitudes de vie (tabac, alcool, sport...)...">{{ old('lifestyle', $patient->medicalRecord->lifestyle ?? '') }}</textarea>
                        @error('lifestyle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="emergency_contact_name" class="form-label">Nom Contact d'Urgence</label>
                        <input type="text" 
                               id="emergency_contact_name" 
                               name="emergency_contact_name" 
                               class="form-control @error('emergency_contact_name') is-invalid @enderror"
                               value="{{ old('emergency_contact_name', $patient->medicalRecord->emergency_contact_name ?? '') }}"
                               placeholder="Nom du contact d'urgence">
                        @error('emergency_contact_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="emergency_contact_phone" class="form-label">Téléphone Contact d'Urgence</label>
                        <input type="text" 
                               id="emergency_contact_phone" 
                               name="emergency_contact_phone" 
                               class="form-control @error('emergency_contact_phone') is-invalid @enderror"
                               value="{{ old('emergency_contact_phone', $patient->medicalRecord->emergency_contact_phone ?? '') }}"
                               placeholder="Téléphone du contact d'urgence">
                        @error('emergency_contact_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="emergency_contact_relation" class="form-label">Relation Contact d'Urgence</label>
                        <input type="text" 
                               id="emergency_contact_relation" 
                               name="emergency_contact_relation" 
                               class="form-control @error('emergency_contact_relation') is-invalid @enderror"
                               value="{{ old('emergency_contact_relation', $patient->medicalRecord->emergency_contact_relation ?? '') }}"
                               placeholder="Relation avec le contact d'urgence">
                        @error('emergency_contact_relation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="doctor_notes" class="form-label">Notes du Médecin</label>
                        <textarea id="doctor_notes" 
                                  name="doctor_notes" 
                                  class="form-control @error('doctor_notes') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Notes médicales supplémentaires...">{{ old('doctor_notes', $patient->medicalRecord->doctor_notes ?? '') }}</textarea>
                        @error('doctor_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="height" class="form-label">Taille (cm)</label>
                                <input type="number" 
                                       id="height" 
                                       name="height" 
                                       class="form-control @error('height') is-invalid @enderror"
                                       value="{{ old('height', $patient->medicalRecord->height ?? '') }}"
                                       step="0.01"
                                       placeholder="170">
                                @error('height')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="weight" class="form-label">Poids (kg)</label>
                                <input type="number" 
                                       id="weight" 
                                       name="weight" 
                                       class="form-control @error('weight') is-invalid @enderror"
                                       value="{{ old('weight', $patient->medicalRecord->weight ?? '') }}"
                                       step="0.01"
                                       placeholder="70">
                                @error('weight')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="blood_pressure" class="form-label">Tension Artérielle</label>
                                <input type="text" 
                                       id="blood_pressure" 
                                       name="blood_pressure" 
                                       class="form-control @error('blood_pressure') is-invalid @enderror"
                                       value="{{ old('blood_pressure', $patient->medicalRecord->blood_pressure ?? '') }}"
                                       placeholder="120/80">
                                @error('blood_pressure')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="heart_rate" class="form-label">Fréquence Cardiaque (bpm)</label>
                                <input type="number" 
                                       id="heart_rate" 
                                       name="heart_rate" 
                                       class="form-control @error('heart_rate') is-invalid @enderror"
                                       value="{{ old('heart_rate', $patient->medicalRecord->heart_rate ?? '') }}"
                                       placeholder="72">
                                @error('heart_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="temperature" class="form-label">Température (°C)</label>
                                <input type="number" 
                                       id="temperature" 
                                       name="temperature" 
                                       class="form-control @error('temperature') is-invalid @enderror"
                                       value="{{ old('temperature', $patient->medicalRecord->temperature ?? '') }}"
                                       step="0.1"
                                       placeholder="37.0">
                                @error('temperature')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="respiratory_rate" class="form-label">Fréquence Respiratoire</label>
                                <input type="number" 
                                       id="respiratory_rate" 
                                       name="respiratory_rate" 
                                       class="form-control @error('respiratory_rate') is-invalid @enderror"
                                       value="{{ old('respiratory_rate', $patient->medicalRecord->respiratory_rate ?? '') }}"
                                       placeholder="16">
                                @error('respiratory_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="oxygen_saturation" class="form-label">Saturation O2 (%)</label>
                                <input type="number" 
                                       id="oxygen_saturation" 
                                       name="oxygen_saturation" 
                                       class="form-control @error('oxygen_saturation') is-invalid @enderror"
                                       value="{{ old('oxygen_saturation', $patient->medicalRecord->oxygen_saturation ?? '') }}"
                                       placeholder="98">
                                @error('oxygen_saturation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="vaccinations" class="form-label">Vaccinations</label>
                        <textarea id="vaccinations" 
                                  name="vaccinations" 
                                  class="form-control @error('vaccinations') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Vaccinations reçues...">{{ old('vaccinations', $patient->medicalRecord->vaccinations ?? '') }}</textarea>
                        @error('vaccinations')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="profession" class="form-label">Profession</label>
                        <input type="text" 
                               id="profession" 
                               name="profession" 
                               class="form-control @error('profession') is-invalid @enderror"
                               value="{{ old('profession', $patient->medicalRecord->profession ?? '') }}"
                               placeholder="Profession du patient">
                        @error('profession')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="marital_status" class="form-label">État Civil</label>
                        <select id="marital_status" name="marital_status" class="form-control @error('marital_status') is-invalid @enderror">
                            <option value="">Sélectionner...</option>
                            <option value="célibataire" {{ old('marital_status', $patient->medicalRecord->marital_status ?? '') === 'célibataire' ? 'selected' : '' }}>Célibataire</option>
                            <option value="marié" {{ old('marital_status', $patient->medicalRecord->marital_status ?? '') === 'marié' ? 'selected' : '' }}>Marié</option>
                            <option value="divorcé" {{ old('marital_status', $patient->medicalRecord->marital_status ?? '') === 'divorcé' ? 'selected' : '' }}>Divorcé</option>
                            <option value="veuf" {{ old('marital_status', $patient->medicalRecord->marital_status ?? '') === 'veuf' ? 'selected' : '' }}>Veuf</option>
                        </select>
                        @error('marital_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">
                        💾 Sauvegarder les modifications
                    </button>
                    <a href="{{ route('admin.medical-records.show', $patient->id) }}" class="btn btn-warning">
                        ❌ Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html> 