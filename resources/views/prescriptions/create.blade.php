<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer une Prescription - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        .header { 
            background: linear-gradient(135deg, #28a745, #20c997); 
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
        .btn-primary { background: #28a745; color: white; }
        .btn-primary:hover { background: #218838; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; }
        
        .main-content { padding: 2rem 0; }
        .form-container { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .form-title { 
            color: #28a745; 
            font-size: 1.5rem; 
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #28a745;
            padding-bottom: 0.5rem;
        }
        .form-group { margin-bottom: 1.5rem; }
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
            border-color: #28a745; 
            box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.2);
        }
        .form-row { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 1rem; 
        }
        .medications-section { 
            border: 2px solid #e9ecef; 
            border-radius: 10px; 
            padding: 1.5rem; 
            margin-top: 1rem;
        }
        .medication-item { 
            border: 1px solid #dee2e6; 
            border-radius: 8px; 
            padding: 1rem; 
            margin-bottom: 1rem; 
            background: #f8f9fa;
            position: relative;
        }
        .medication-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 1rem;
        }
        .medication-title { 
            font-weight: bold; 
            color: #28a745; 
        }
        .remove-medication { 
            background: #dc3545; 
            color: white; 
            border: none; 
            border-radius: 50%; 
            width: 30px; 
            height: 30px; 
            cursor: pointer;
            font-size: 1rem;
        }
        .add-medication { 
            background: #28a745; 
            color: white; 
            border: none; 
            padding: 0.75rem 1.5rem; 
            border-radius: 5px; 
            cursor: pointer;
            font-weight: bold;
            margin-top: 1rem;
        }
        .add-medication:hover { background: #218838; }
        .patient-info { 
            background: #e8f5e8; 
            padding: 1rem; 
            border-radius: 8px; 
            margin-bottom: 1.5rem;
            border-left: 4px solid #28a745;
        }
        .patient-name { 
            font-weight: bold; 
            color: #28a745; 
            font-size: 1.1rem;
        }
        .alert { 
            padding: 1rem; 
            border-radius: 5px; 
            margin-bottom: 1rem;
        }
        .alert-info { 
            background: #d1ecf1; 
            color: #0c5460; 
            border: 1px solid #bee5eb;
        }
        .btn-group { 
            display: flex; 
            gap: 1rem; 
            justify-content: flex-end; 
            margin-top: 2rem;
        }
        @media (max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
            .btn-group { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Créer une Prescription</div>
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

            <div class="form-container">
                <h2 class="form-title">📋 Créer une Nouvelle Prescription</h2>

                @if($consultation)
                    <div class="patient-info">
                        <div class="patient-name">Patient : {{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}</div>
                        <div>Consultation du : {{ $consultation->consultation_date->format('d/m/Y') }}</div>
                        <div>Diagnostic : {{ $consultation->diagnosis ?? 'Non spécifié' }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('prescriptions.store') }}" id="prescriptionForm">
                    @csrf
                    
                    @if($consultation)
                        <input type="hidden" name="consultation_id" value="{{ $consultation->id }}">
                    @else
                        <div class="form-group">
                            <label class="form-label">Consultation</label>
                            <select name="consultation_id" class="form-control" required>
                                <option value="">Sélectionner une consultation</option>
                                @foreach(auth()->user()->doctorConsultations()->where('status', 'completed')->get() as $consultation)
                                    <option value="{{ $consultation->id }}">
                                        {{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }} - 
                                        {{ $consultation->consultation_date->format('d/m/Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="form-group">
                        <label class="form-label">Diagnostic</label>
                        <textarea name="diagnosis" class="form-control" rows="3" placeholder="Diagnostic du patient..." required>{{ old('diagnosis') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Plan de traitement</label>
                        <textarea name="treatment_plan" class="form-control" rows="3" placeholder="Plan de traitement recommandé...">{{ old('treatment_plan') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Notes supplémentaires</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Notes ou recommandations supplémentaires...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="medications-section">
                        <h3 style="color: #28a745; margin-bottom: 1rem;">💊 Médicaments Prescrits</h3>
                        
                        <div id="medications-container">
                            <!-- Les médicaments seront ajoutés ici dynamiquement -->
                        </div>

                        <button type="button" class="add-medication" onclick="addMedication()">
                            ➕ Ajouter un médicament
                        </button>
                    </div>

                    <div class="btn-group">
                        <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">💾 Enregistrer la Prescription</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        let medicationCount = 0;

        function addMedication() {
            medicationCount++;
            const container = document.getElementById('medications-container');
            
            const medicationHtml = `
                <div class="medication-item" id="medication-${medicationCount}">
                    <div class="medication-header">
                        <span class="medication-title">Médicament ${medicationCount}</span>
                        <button type="button" class="remove-medication" onclick="removeMedication(${medicationCount})">×</button>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nom du médicament</label>
                            <input type="text" name="medications[${medicationCount}][medication_name]" class="form-control" placeholder="Ex: Paracétamol" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Dosage</label>
                            <input type="text" name="medications[${medicationCount}][dosage]" class="form-control" placeholder="Ex: 500mg" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Fréquence</label>
                            <input type="text" name="medications[${medicationCount}][frequency]" class="form-control" placeholder="Ex: 3 fois par jour" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Durée</label>
                            <input type="text" name="medications[${medicationCount}][duration]" class="form-control" placeholder="Ex: 7 jours" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Quantité</label>
                            <input type="number" name="medications[${medicationCount}][quantity]" class="form-control" placeholder="Ex: 20" min="1" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Unité</label>
                            <select name="medications[${medicationCount}][unit]" class="form-control" required>
                                <option value="">Sélectionner</option>
                                <option value="comprimés">Comprimés</option>
                                <option value="gélules">Gélules</option>
                                <option value="sirop">Sirop</option>
                                <option value="ampoules">Ampoules</option>
                                <option value="pommade">Pommade</option>
                                <option value="suppositoires">Suppositoires</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Instructions spéciales</label>
                        <textarea name="medications[${medicationCount}][instructions]" class="form-control" rows="2" placeholder="Instructions particulières (optionnel)..."></textarea>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', medicationHtml);
        }

        function removeMedication(id) {
            const medication = document.getElementById(`medication-${id}`);
            medication.remove();
        }

        // Ajouter automatiquement un premier médicament au chargement
        document.addEventListener('DOMContentLoaded', function() {
            addMedication();
        });

        // Validation du formulaire
        document.getElementById('prescriptionForm').addEventListener('submit', function(e) {
            const medications = document.querySelectorAll('.medication-item');
            if (medications.length === 0) {
                e.preventDefault();
                alert('Veuillez ajouter au moins un médicament à la prescription.');
                return false;
            }
        });
    </script>
</body>
</html> 