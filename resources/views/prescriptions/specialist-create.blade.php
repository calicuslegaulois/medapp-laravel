<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Prescription Spécialisée - MediCare</title>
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
        
        .main-content { padding: 2rem 0; }
        .page-header { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .prescription-form {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        
        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #eee;
        }
        
        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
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
        
        .patient-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
        
        .examination-results {
            background: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .examination-item {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #2196f3;
        }
        
        .examination-title {
            font-weight: bold;
            color: #1976d2;
            margin-bottom: 0.5rem;
        }
        
        .examination-results-text {
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        .examination-interpretation {
            font-style: italic;
            color: #888;
            font-size: 0.9rem;
        }
        
        .medication-item {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #e9ecef;
        }
        
        .medication-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .medication-title {
            font-weight: bold;
            color: #17a2b8;
        }
        
        .remove-medication {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.8rem;
        }
        
        .medication-fields {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .add-medication-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 0.75rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 1rem;
        }
        
        .actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .workflow-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .workflow-info h3 {
            color: #856404;
            margin-bottom: 0.5rem;
        }
        
        .workflow-info p {
            color: #856404;
            margin: 0;
        }
        
        @media (max-width: 768px) {
            .patient-info {
                grid-template-columns: 1fr;
            }
            .medication-fields {
                grid-template-columns: 1fr;
            }
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">💊 MediCare - Prescription Spécialisée</div>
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
            <div class="page-header">
                <h1>💊 Prescription Spécialisée</h1>
                <p>Créer une prescription basée sur la consultation et les examens réalisés</p>
            </div>

            <div class="workflow-info">
                <h3>🩺 Workflow Spécialiste Complet</h3>
                <p><strong>✅ Consultation → ✅ Examens → ✅ Résultats → 💊 Prescription → 📤 Envoi Patient</strong></p>
            </div>

            <!-- Informations du patient -->
            <div class="prescription-form">
                <div class="form-section">
                    <div class="section-title">👤 Informations du Patient</div>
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
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $consultation->patient->email }}</div>
                        </div>
                        <div class="info-card">
                            <div class="info-label">Date de consultation</div>
                            <div class="info-value">{{ $consultation->consultation_date->format('d/m/Y') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Résultats des examens -->
                @if($consultation->examinations && $consultation->examinations->count() > 0)
                <div class="form-section">
                    <div class="section-title">🔬 Résultats des Examens Réalisés</div>
                    <div class="examination-results">
                        @foreach($consultation->examinations as $examination)
                        <div class="examination-item">
                            <div class="examination-title">{{ $examination->examination_name }}</div>
                            <div class="examination-results-text"><strong>Résultats :</strong> {{ $examination->result }}</div>
                            @if($examination->result_notes)
                            <div class="examination-interpretation"><strong>Interprétation :</strong> {{ $examination->result_notes }}</div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Formulaire de prescription -->
                <form method="POST" action="{{ route('prescriptions.store') }}" id="prescriptionForm">
                    @csrf
                    <input type="hidden" name="consultation_id" value="{{ $consultation->id }}">
                    <input type="hidden" name="patient_id" value="{{ $consultation->patient_id }}">
                    <input type="hidden" name="doctor_id" value="{{ auth()->id() }}">
                    
                    <div class="form-section">
                        <div class="section-title">📋 Informations de Prescription</div>
                        
                        <div class="form-group">
                            <label class="form-label">Diagnostic final</label>
                            <textarea name="diagnosis" class="form-control" rows="3" placeholder="Diagnostic basé sur la consultation et les examens..." required>{{ $consultation->diagnosis }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Plan de traitement</label>
                            <textarea name="treatment_plan" class="form-control" rows="3" placeholder="Plan de traitement détaillé...">{{ $consultation->treatment_plan }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Notes importantes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Notes pour le patient..."></textarea>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-title">💊 Médicaments Prescrits</div>
                        
                        <div id="medications-container">
                            <!-- Les médicaments seront ajoutés ici dynamiquement -->
                        </div>
                        
                        <button type="button" class="add-medication-btn" onclick="addMedication()">+ Ajouter un médicament</button>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-success">💊 Créer et Envoyer la Prescription</button>
                        <a href="{{ route('consultations.specialist-show', $consultation) }}" class="btn btn-secondary">📋 Retour à la consultation</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        let medicationIndex = 0;

        function addMedication() {
            const container = document.getElementById('medications-container');
            const medicationHtml = `
                <div class="medication-item" data-index="${medicationIndex}">
                    <div class="medication-header">
                        <span class="medication-title">Médicament ${medicationIndex + 1}</span>
                        <button type="button" class="remove-medication" onclick="removeMedication(${medicationIndex})">Supprimer</button>
                    </div>
                    <div class="medication-fields">
                        <div class="form-group">
                            <label class="form-label">Nom du médicament</label>
                            <input type="text" name="medications[${medicationIndex}][medication_name]" class="form-control" placeholder="Ex: Paracétamol" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Dosage</label>
                            <input type="text" name="medications[${medicationIndex}][dosage]" class="form-control" placeholder="Ex: 500mg" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Fréquence</label>
                            <input type="text" name="medications[${medicationIndex}][frequency]" class="form-control" placeholder="Ex: 3 fois par jour" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Durée</label>
                            <input type="text" name="medications[${medicationIndex}][duration]" class="form-control" placeholder="Ex: 7 jours" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Quantité</label>
                            <input type="number" name="medications[${medicationIndex}][quantity]" class="form-control" placeholder="Ex: 30" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Unité</label>
                            <input type="text" name="medications[${medicationIndex}][unit]" class="form-control" placeholder="Ex: comprimés" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Instructions spéciales</label>
                        <textarea name="medications[${medicationIndex}][instructions]" class="form-control" rows="2" placeholder="Instructions pour le patient..."></textarea>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', medicationHtml);
            medicationIndex++;
        }

        function removeMedication(index) {
            const medication = document.querySelector(`[data-index="${index}"]`);
            if (medication) {
                medication.remove();
            }
        }

        // Ajouter automatiquement un premier médicament
        document.addEventListener('DOMContentLoaded', function() {
            addMedication();
        });
    </script>
</body>
</html> 