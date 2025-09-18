<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Consultation Spécialisée - MediCare</title>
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
        }
        .btn-secondary { background: rgba(255,255,255,0.2); color: white; }
        .btn-secondary:hover { background: rgba(255,255,255,0.3); }
        .btn-primary { background: #2196f3; color: white; }
        .btn-primary:hover { background: #1976d2; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-warning:hover { background: #e0a800; }
        
        .main-content { padding: 2rem 0; }
        .consultation-header { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .patient-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .info-card {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #17a2b8;
        }
        .info-label { font-weight: bold; color: #666; font-size: 0.9rem; }
        .info-value { font-size: 1.1rem; margin-top: 0.25rem; }
        
        .consultation-sections {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        
        .section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .section-title {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #17a2b8;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #555;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #17a2b8;
            box-shadow: 0 0 0 2px rgba(23, 162, 184, 0.2);
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .examination-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #e9ecef;
        }
        
        .examination-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .examination-title {
            font-weight: bold;
            color: #17a2b8;
        }
        
        .remove-exam {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.8rem;
        }
        
        .add-exam-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 0.75rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 1rem;
        }
        
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-in-progress { background: #fff3cd; color: #856404; }
        .status-completed { background: #d4edda; color: #155724; }
        
        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }
        
        .prescription-section {
            background: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .prescription-title {
            color: #1976d2;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .workflow-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 2rem 0;
            padding: 1rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            flex: 1;
            position: relative;
        }
        
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 20px;
            right: -50%;
            width: 100%;
            height: 2px;
            background: #e9ecef;
            z-index: 1;
        }
        
        .step.completed:not(:last-child)::after {
            background: #28a745;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }
        
        .step.completed .step-number {
            background: #28a745;
            color: white;
        }
        
        .step.pending .step-number {
            background: #e9ecef;
            color: #666;
        }
        
        .step-text {
            font-size: 0.8rem;
            color: #666;
            font-weight: bold;
        }
        
        .step.completed .step-text {
            color: #28a745;
        }
        
        .medical-record-info {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .info-item {
            background: white;
            padding: 0.75rem;
            border-radius: 6px;
            border-left: 4px solid #007bff;
        }
        
        .medical-record-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        
        .alert-warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }
        
        @media (max-width: 768px) {
            .consultation-sections {
                grid-template-columns: 1fr;
            }
            .patient-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">🩺 MediCare - Consultation Spécialisée</div>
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
            <div class="consultation-header">
                <h1>Consultation Spécialisée</h1>
                <p>Patient: {{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }} | Date: {{ $consultation->consultation_date->format('d/m/Y') }} à {{ $consultation->consultation_time }}</p>
                
                <div class="patient-info">
                    <div class="info-card">
                        <div class="info-label">Patient</div>
                        <div class="info-value">{{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}</div>
                    </div>
                    <div class="info-card">
                        <div class="info-label">Âge</div>
                        <div class="info-value">{{ $consultation->patient->age ?? 'Non renseigné' }} ans</div>
                    </div>
                    <div class="info-card">
                        <div class="info-label">Téléphone</div>
                        <div class="info-value">{{ $consultation->patient->phone ?? 'Non renseigné' }}</div>
                    </div>
                    <div class="info-card">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $consultation->patient->email }}</div>
                    </div>
                </div>
                
                <div style="text-align: center;">
                    <span class="status-badge status-{{ $consultation->status }}">
                        {{ ucfirst(str_replace('_', ' ', $consultation->status)) }}
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('consultations.specialist-update', $consultation) }}" id="consultationForm">
                @csrf
                @method('PUT')
                
                <div class="consultation-sections">
                    <!-- Section Dossier Médical -->
                    <div class="section">
                        <div class="section-title">📋 Dossier Médical du Patient</div>
                        <p style="color: #666; margin-bottom: 1rem; font-style: italic;">
                            Informations médicales du patient
                        </p>
                        
                        @if($consultation->patient->medicalRecord)
                            <div class="medical-record-info">
                                <div class="info-grid">
                                    <div class="info-item">
                                        <strong>Groupe sanguin:</strong> {{ $consultation->patient->medicalRecord->blood_type ?? 'Non renseigné' }}
                                    </div>
                                    <div class="info-item">
                                        <strong>Allergies:</strong> {{ $consultation->patient->medicalRecord->allergies ?? 'Aucune allergie déclarée' }}
                                    </div>
                                    <div class="info-item">
                                        <strong>Antécédents médicaux:</strong> {{ $consultation->patient->medicalRecord->medical_history ?? 'Aucun antécédent déclaré' }}
                                    </div>
                                    <div class="info-item">
                                        <strong>Antécédents chirurgicaux:</strong> {{ $consultation->patient->medicalRecord->surgical_history ?? 'Aucun antécédent déclaré' }}
                                    </div>
                                    <div class="info-item">
                                        <strong>Antécédents familiaux:</strong> {{ $consultation->patient->medicalRecord->family_history ?? 'Aucun antécédent déclaré' }}
                                    </div>
                                    <div class="info-item">
                                        <strong>Médicaments actuels:</strong> {{ $consultation->patient->medicalRecord->current_medications ?? 'Aucun médicament déclaré' }}
                                    </div>
                                    <div class="info-item">
                                        <strong>Taille:</strong> {{ $consultation->patient->medicalRecord->height ?? 'Non renseigné' }} cm
                                    </div>
                                    <div class="info-item">
                                        <strong>Poids:</strong> {{ $consultation->patient->medicalRecord->weight ?? 'Non renseigné' }} kg
                                    </div>
                                    <div class="info-item">
                                        <strong>IMC:</strong> {{ $consultation->patient->medicalRecord->bmi ?? 'Non calculé' }}
                                    </div>
                                </div>
                                
                                <div class="medical-record-actions">
                                    <a href="{{ route('medical-records.doctor-view', $consultation->patient->medicalRecord) }}" class="btn btn-info">
                                        👁️ Voir le dossier complet
                                    </a>
                                    <a href="{{ route('medical-records.doctor-edit', $consultation->patient->medicalRecord) }}" class="btn btn-warning">
                                        ✏️ Modifier le dossier
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <strong>⚠️ Attention:</strong> Ce patient n'a pas encore de dossier médical.
                                <br>
                                <a href="{{ route('medical-records.create-for-patient', $consultation->patient->id) }}" class="btn btn-primary btn-sm">
                                    📋 Créer un dossier médical
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Section Consultation -->
                    <div class="section">
                        <div class="section-title">🩺 Consultation Spécialisée</div>
                        <p style="color: #666; margin-bottom: 1rem; font-style: italic;">
                            Étape 1 : Consultation et diagnostic initial
                        </p>
                        
                        <div class="form-group">
                            <label class="form-label">Symptômes du patient</label>
                            <textarea name="symptoms" class="form-control" rows="4" placeholder="Décrivez les symptômes du patient...">{{ $consultation->symptoms }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Diagnostic</label>
                            <textarea name="diagnosis" class="form-control" rows="4" placeholder="Diagnostic établi...">{{ $consultation->diagnosis }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Plan de traitement</label>
                            <textarea name="treatment_plan" class="form-control" rows="3" placeholder="Plan de traitement proposé...">{{ $consultation->treatment_plan }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Notes supplémentaires</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Notes importantes...">{{ $consultation->notes }}</textarea>
                        </div>
                    </div>

                    <!-- Section Examens -->
                    <div class="section">
                        <div class="section-title">🔬 Examens Spécialisés (Réalisés par le spécialiste)</div>
                        <p style="color: #666; margin-bottom: 1rem; font-style: italic;">
                            En tant que spécialiste, vous réalisez vous-même les examens avec vos appareils spécialisés.
                        </p>
                        
                        <div id="examinations-container">
                            @if($consultation->examinations && $consultation->examinations->count() > 0)
                                @foreach($consultation->examinations as $index => $examination)
                                <div class="examination-item" data-index="{{ $index }}">
                                    <div class="examination-header">
                                        <span class="examination-title">Examen {{ $index + 1 }}</span>
                                        <button type="button" class="remove-exam" onclick="removeExamination({{ $index }})">Supprimer</button>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Type d'examen</label>
                                        <input type="text" name="examinations[{{ $index }}][type]" class="form-control" value="{{ $examination->examination_name }}" placeholder="Ex: Échographie, Scanner, etc.">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Résultats</label>
                                        <textarea name="examinations[{{ $index }}][results]" class="form-control" rows="3" placeholder="Résultats de l'examen...">{{ $examination->result }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Interprétation</label>
                                        <textarea name="examinations[{{ $index }}][interpretation]" class="form-control" rows="2" placeholder="Interprétation des résultats...">{{ $examination->result_notes }}</textarea>
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                        
                        <button type="button" class="add-exam-btn" onclick="addExamination()">+ Ajouter un examen</button>
                    </div>
                </div>

                <!-- Section Prescription -->
                <div class="prescription-section">
                    <div class="prescription-title">💊 Prescription Spécialisée</div>
                    <p><strong>Workflow spécialiste :</strong> Consultation → Examens → Résultats → Prescription → Envoi au patient</p>
                    
                    <div class="workflow-steps">
                        <div class="step completed">
                            <div class="step-number">1</div>
                            <div class="step-text">Consultation</div>
                        </div>
                        <div class="step {{ $consultation->examinations && $consultation->examinations->count() > 0 ? 'completed' : 'pending' }}">
                            <div class="step-number">2</div>
                            <div class="step-text">Examens</div>
                        </div>
                        <div class="step {{ $consultation->examinations && $consultation->examinations->count() > 0 ? 'completed' : 'pending' }}">
                            <div class="step-number">3</div>
                            <div class="step-text">Résultats</div>
                        </div>
                        <div class="step pending">
                            <div class="step-number">4</div>
                            <div class="step-text">Prescription</div>
                        </div>
                        <div class="step pending">
                            <div class="step-number">5</div>
                            <div class="step-text">Envoi Patient</div>
                        </div>
                    </div>
                    
                    <div class="actions">
                        <button type="submit" class="btn btn-success">💾 Sauvegarder la consultation</button>
                        <a href="{{ route('prescriptions.create', ['consultation_id' => $consultation->id]) }}" class="btn btn-primary">💊 Créer une prescription</a>
                        <a href="{{ route('consultations.specialist-index') }}" class="btn btn-secondary">📋 Retour aux consultations</a>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <script>
        let examinationIndex = {{ $consultation->examinations ? $consultation->examinations->count() : 0 }};

        function addExamination() {
            const container = document.getElementById('examinations-container');
            const examinationHtml = `
                <div class="examination-item" data-index="${examinationIndex}">
                    <div class="examination-header">
                        <span class="examination-title">Examen ${examinationIndex + 1}</span>
                        <button type="button" class="remove-exam" onclick="removeExamination(${examinationIndex})">Supprimer</button>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type d'examen</label>
                        <input type="text" name="examinations[${examinationIndex}][type]" class="form-control" placeholder="Ex: Échographie, Scanner, etc.">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Résultats</label>
                        <textarea name="examinations[${examinationIndex}][results]" class="form-control" rows="3" placeholder="Résultats de l'examen..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Interprétation</label>
                        <textarea name="examinations[${examinationIndex}][interpretation]" class="form-control" rows="2" placeholder="Interprétation des résultats..."></textarea>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', examinationHtml);
            examinationIndex++;
        }

        function removeExamination(index) {
            const examination = document.querySelector(`[data-index="${index}"]`);
            if (examination) {
                examination.remove();
            }
        }

        // Auto-sauvegarde périodique
        setInterval(() => {
            const form = document.getElementById('consultationForm');
            const formData = new FormData(form);
            
            fetch('{{ route("consultations.specialist-auto-save", $consultation) }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
        }, 30000); // Auto-sauvegarde toutes les 30 secondes
    </script>
</body>
</html> 