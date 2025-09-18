<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Demande de Modification - MediCare</title>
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
            min-height: 120px;
            resize: vertical;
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
        }
        
        .change-item {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
        }
        
        .change-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
            margin-top: 0.5rem;
        }
        
        .add-change-btn {
            background: linear-gradient(135deg, #ffc107, #e0a800);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .add-change-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }
        
        .remove-change-btn {
            background: #e53e3e;
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }
        
        @media (max-width: 768px) {
            .form-actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👤 MediCare - Demande de Modification</div>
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
                    Demande de Modification du Dossier Médical
                </div>

                <!-- Informations du dossier -->
                <div class="info-section">
                    <div class="info-title">
                        <i class="fas fa-info-circle"></i> Informations du Dossier
                    </div>
                    <div class="info-item">
                        <span class="info-label">Patient:</span> {{ $medicalRecord->patient->first_name }} {{ $medicalRecord->patient->last_name }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Médecin assigné:</span> Dr. {{ $medicalRecord->assignedDoctor->first_name }} {{ $medicalRecord->assignedDoctor->last_name }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Statut:</span> {{ $medicalRecord->status_label }}
                    </div>
                    <div class="info-item">
                        <span class="info-label">Validé le:</span> {{ $medicalRecord->reviewed_at ? $medicalRecord->reviewed_at->format('d/m/Y à H:i') : 'Non spécifié' }}
                    </div>
                </div>

                <form method="POST" action="{{ route('modification-requests.store', $medicalRecord) }}">
                    @csrf
                    
                    <!-- Détails de la demande -->
                    <div class="form-group">
                        <label for="request_details" class="form-label">
                            <i class="fas fa-comment"></i> Détails de votre demande *
                        </label>
                        <textarea 
                            id="request_details" 
                            name="request_details" 
                            class="form-input form-textarea" 
                            required
                            placeholder="Expliquez en détail pourquoi vous souhaitez modifier votre dossier médical..."
                        >{{ old('request_details') }}</textarea>
                        @error('request_details')
                            <div style="color: #e53e3e; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Modifications demandées -->
                    <div class="changes-section">
                        <div class="changes-title">
                            <i class="fas fa-list"></i> Modifications demandées *
                        </div>
                        <p style="color: #856404; font-size: 0.9rem; margin-bottom: 1rem;">
                            Précisez les modifications que vous souhaitez apporter à votre dossier médical.
                        </p>
                        
                        <div id="changes-container">
                            <div class="change-item" data-index="0">
                                <label class="form-label">Modification #1</label>
                                <input 
                                    type="text" 
                                    name="requested_changes[0]" 
                                    class="change-input" 
                                    required
                                    placeholder="Ex: Corriger mon groupe sanguin de A+ vers O+"
                                >
                                <button type="button" class="remove-change-btn" onclick="removeChange(this)" style="display: none;">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                        
                        <button type="button" class="add-change-btn" onclick="addChange()">
                            <i class="fas fa-plus"></i> Ajouter une modification
                        </button>
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <a href="{{ route('medical-records.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Envoyer la Demande
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        let changeIndex = 1;

        function addChange() {
            const container = document.getElementById('changes-container');
            const changeItem = document.createElement('div');
            changeItem.className = 'change-item';
            changeItem.dataset.index = changeIndex;
            
            changeItem.innerHTML = `
                <label class="form-label">Modification #${changeIndex + 1}</label>
                <input 
                    type="text" 
                    name="requested_changes[${changeIndex}]" 
                    class="change-input" 
                    required
                    placeholder="Ex: Corriger mon adresse ou téléphone"
                >
                <button type="button" class="remove-change-btn" onclick="removeChange(this)">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            `;
            
            container.appendChild(changeItem);
            changeIndex++;
            
            // Afficher le bouton supprimer pour tous les items sauf le premier
            updateRemoveButtons();
        }

        function removeChange(button) {
            const changeItem = button.closest('.change-item');
            changeItem.remove();
            updateRemoveButtons();
        }

        function updateRemoveButtons() {
            const changeItems = document.querySelectorAll('.change-item');
            changeItems.forEach((item, index) => {
                const removeBtn = item.querySelector('.remove-change-btn');
                if (index === 0) {
                    removeBtn.style.display = 'none';
                } else {
                    removeBtn.style.display = 'block';
                }
            });
        }
    </script>
</body>
</html> 