<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier Prescription - MediCare</title>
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
        .btn-success {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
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
        
        .medications-section {
            background: rgba(102, 126, 234, 0.05);
            padding: 1.5rem;
            border-radius: 16px;
            border: 2px solid rgba(102, 126, 234, 0.1);
            margin-bottom: 2rem;
        }
        
        .medications-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .medications-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2d3748;
        }
        
        .medication-item {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
            position: relative;
        }
        
        .medication-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .medication-number {
            font-weight: 600;
            color: #667eea;
            font-size: 1.1rem;
        }
        
        .remove-medication {
            background: #e53e3e;
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .remove-medication:hover {
            background: #c53030;
            transform: scale(1.05);
        }
        
        .medication-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .add-medication-btn {
            background: linear-gradient(135deg, #48bb78, #38a169);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .add-medication-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(72, 187, 120, 0.3);
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }
        
        .patient-info {
            background: rgba(72, 187, 120, 0.1);
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #48bb78;
        }
        
        .patient-info h4 {
            color: #2d3748;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        
        .patient-details {
            color: #4a5568;
            font-size: 0.95rem;
        }
        
        @media (max-width: 768px) {
            .medication-grid { grid-template-columns: 1fr; }
            .form-actions { flex-direction: column; }
            .medications-header { flex-direction: column; gap: 1rem; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Modifier Prescription</div>
                <div class="user-info">
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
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
                    Modifier la Prescription
                </div>

                <!-- Informations du patient -->
                <div class="patient-info">
                    <h4><i class="fas fa-user"></i> Informations Patient</h4>
                    <div class="patient-details">
                        <strong>Nom:</strong> {{ $prescription->patient->first_name }} {{ $prescription->patient->last_name }}<br>
                        <strong>Email:</strong> {{ $prescription->patient->email }}<br>
                        <strong>Date de naissance:</strong> {{ $prescription->patient->date_of_birth ? $prescription->patient->date_of_birth->format('d/m/Y') : 'Non spécifié' }}
                    </div>
                </div>

                <form method="POST" action="{{ route('prescriptions.update', $prescription) }}">
                    @csrf
                    @method('PUT')
                    
                    <input type="hidden" name="consultation_id" value="{{ $prescription->consultation_id }}">

                    <!-- Diagnostic -->
                    <div class="form-group">
                        <label for="diagnosis" class="form-label">
                            <i class="fas fa-stethoscope"></i> Diagnostic *
                        </label>
                        <textarea 
                            id="diagnosis" 
                            name="diagnosis" 
                            class="form-input form-textarea" 
                            required
                            placeholder="Décrivez le diagnostic du patient..."
                        >{{ old('diagnosis', $prescription->diagnosis) }}</textarea>
                        @error('diagnosis')
                            <div style="color: #e53e3e; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Plan de traitement -->
                    <div class="form-group">
                        <label for="treatment_plan" class="form-label">
                            <i class="fas fa-clipboard-list"></i> Plan de Traitement
                        </label>
                        <textarea 
                            id="treatment_plan" 
                            name="treatment_plan" 
                            class="form-input form-textarea" 
                            placeholder="Décrivez le plan de traitement..."
                        >{{ old('treatment_plan', $prescription->treatment_plan) }}</textarea>
                        @error('treatment_plan')
                            <div style="color: #e53e3e; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="form-group">
                        <label for="notes" class="form-label">
                            <i class="fas fa-notes-medical"></i> Notes Additionnelles
                        </label>
                        <textarea 
                            id="notes" 
                            name="notes" 
                            class="form-input form-textarea" 
                            placeholder="Ajoutez des notes ou recommandations..."
                        >{{ old('notes', $prescription->notes) }}</textarea>
                        @error('notes')
                            <div style="color: #e53e3e; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Section des médicaments -->
                    <div class="medications-section">
                        <div class="medications-header">
                            <div class="medications-title">
                                <i class="fas fa-pills"></i> Médicaments Prescrits
                            </div>
                            <button type="button" class="add-medication-btn" onclick="addMedication()">
                                <i class="fas fa-plus"></i> Ajouter un Médicament
                            </button>
                        </div>

                        <div id="medications-container">
                            @foreach($prescription->medications as $index => $medication)
                            <div class="medication-item" data-index="{{ $index }}">
                                <div class="medication-header">
                                    <div class="medication-number">Médicament #{{ $index + 1 }}</div>
                                    <button type="button" class="remove-medication" onclick="removeMedication(this)">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </div>
                                
                                <div class="medication-grid">
                                    <div class="form-group">
                                        <label class="form-label">Nom du médicament *</label>
                                        <input 
                                            type="text" 
                                            name="medications[{{ $index }}][medication_name]" 
                                            class="form-input" 
                                            value="{{ $medication->medication_name }}" 
                                            required
                                            placeholder="Ex: Paracétamol"
                                        >
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Dosage *</label>
                                        <input 
                                            type="text" 
                                            name="medications[{{ $index }}][dosage]" 
                                            class="form-input" 
                                            value="{{ $medication->dosage }}" 
                                            required
                                            placeholder="Ex: 500mg"
                                        >
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Fréquence *</label>
                                        <input 
                                            type="text" 
                                            name="medications[{{ $index }}][frequency]" 
                                            class="form-input" 
                                            value="{{ $medication->frequency }}" 
                                            required
                                            placeholder="Ex: 3 fois par jour"
                                        >
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Durée *</label>
                                        <input 
                                            type="text" 
                                            name="medications[{{ $index }}][duration]" 
                                            class="form-input" 
                                            value="{{ $medication->duration }}" 
                                            required
                                            placeholder="Ex: 7 jours"
                                        >
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Quantité *</label>
                                        <input 
                                            type="number" 
                                            name="medications[{{ $index }}][quantity]" 
                                            class="form-input" 
                                            value="{{ $medication->quantity }}" 
                                            required
                                            min="1"
                                            placeholder="Ex: 20"
                                        >
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Unité *</label>
                                        <input 
                                            type="text" 
                                            name="medications[{{ $index }}][unit]" 
                                            class="form-input" 
                                            value="{{ $medication->unit }}" 
                                            required
                                            placeholder="Ex: comprimés"
                                        >
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Instructions spéciales</label>
                                    <textarea 
                                        name="medications[{{ $index }}][instructions]" 
                                        class="form-input" 
                                        placeholder="Instructions particulières pour ce médicament..."
                                    >{{ $medication->instructions }}</textarea>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <a href="{{ route('prescriptions.show', $prescription) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Mettre à Jour la Prescription
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        let medicationIndex = {{ $prescription->medications->count() }};

        function addMedication() {
            const container = document.getElementById('medications-container');
            const medicationItem = document.createElement('div');
            medicationItem.className = 'medication-item';
            medicationItem.dataset.index = medicationIndex;
            
            medicationItem.innerHTML = `
                <div class="medication-header">
                    <div class="medication-number">Médicament #${medicationIndex + 1}</div>
                    <button type="button" class="remove-medication" onclick="removeMedication(this)">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </div>
                
                <div class="medication-grid">
                    <div class="form-group">
                        <label class="form-label">Nom du médicament *</label>
                        <input 
                            type="text" 
                            name="medications[${medicationIndex}][medication_name]" 
                            class="form-input" 
                            required
                            placeholder="Ex: Paracétamol"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Dosage *</label>
                        <input 
                            type="text" 
                            name="medications[${medicationIndex}][dosage]" 
                            class="form-input" 
                            required
                            placeholder="Ex: 500mg"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Fréquence *</label>
                        <input 
                            type="text" 
                            name="medications[${medicationIndex}][frequency]" 
                            class="form-input" 
                            required
                            placeholder="Ex: 3 fois par jour"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Durée *</label>
                        <input 
                            type="text" 
                            name="medications[${medicationIndex}][duration]" 
                            class="form-input" 
                            required
                            placeholder="Ex: 7 jours"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Quantité *</label>
                        <input 
                            type="number" 
                            name="medications[${medicationIndex}][quantity]" 
                            class="form-input" 
                            required
                            min="1"
                            placeholder="Ex: 20"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Unité *</label>
                        <input 
                            type="text" 
                            name="medications[${medicationIndex}][unit]" 
                            class="form-input" 
                            required
                            placeholder="Ex: comprimés"
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Instructions spéciales</label>
                    <textarea 
                        name="medications[${medicationIndex}][instructions]" 
                        class="form-input" 
                        placeholder="Instructions particulières pour ce médicament..."
                    ></textarea>
                </div>
            `;
            
            container.appendChild(medicationItem);
            medicationIndex++;
            
            // Mettre à jour les numéros des médicaments
            updateMedicationNumbers();
        }

        function removeMedication(button) {
            const medicationItem = button.closest('.medication-item');
            medicationItem.remove();
            updateMedicationNumbers();
        }

        function updateMedicationNumbers() {
            const medicationItems = document.querySelectorAll('.medication-item');
            medicationItems.forEach((item, index) => {
                const numberElement = item.querySelector('.medication-number');
                numberElement.textContent = `Médicament #${index + 1}`;
                
                // Mettre à jour les noms des champs
                const inputs = item.querySelectorAll('input, textarea');
                inputs.forEach(input => {
                    const name = input.name;
                    if (name.includes('medications[')) {
                        input.name = name.replace(/medications\[\d+\]/, `medications[${index}]`);
                    }
                });
            });
        }
    </script>
</body>
</html> 