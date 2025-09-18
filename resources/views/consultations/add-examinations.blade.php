<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter des Examens - MediCare</title>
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
        .container { max-width: 900px; margin: 0 auto; padding: 0 24px; }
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
        .btn-danger { 
            background: linear-gradient(135deg, #f56565, #e53e3e); 
            color: white; 
            box-shadow: 0 4px 15px rgba(245, 101, 101, 0.4);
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
        
        .consultation-info {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            border: 2px solid rgba(102, 126, 234, 0.2);
        }
        
        .patient-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .patient-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .patient-details h4 {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.25rem;
        }
        .patient-details p {
            color: #4a5568;
            font-size: 0.9rem;
        }
        
        .consultation-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        .detail-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        .detail-value {
            color: #2d3748;
            font-weight: 500;
        }
        
        .examinations-form {
            margin-top: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        select.form-control {
            cursor: pointer;
        }
        textarea.form-control {
            min-height: 80px;
            resize: vertical;
        }
        
        .examination-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.3);
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .examination-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .examination-number {
            font-weight: 700;
            color: #667eea;
            font-size: 1.1rem;
        }
        
        .remove-exam-btn {
            background: none;
            border: none;
            color: #e53e3e;
            cursor: pointer;
            font-size: 1.2rem;
            padding: 0.25rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .remove-exam-btn:hover {
            background: rgba(229, 62, 62, 0.1);
        }
        
        .examination-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .examination-fields .form-group:last-child {
            grid-column: 1 / -1;
        }
        
        .add-exam-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.1));
            border: 2px dashed #48bb78;
            border-radius: 12px;
            color: #48bb78;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .add-exam-btn:hover {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.2), rgba(56, 161, 105, 0.2));
            border-color: #38a169;
            color: #38a169;
        }
        
        .alert {
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .alert-info { 
            background: linear-gradient(135deg, #bee3f8, #90cdf4); 
            color: #2a4365; 
            border: 2px solid #63b3ed; 
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .examination-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .type-option {
            padding: 0.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        .type-option:hover {
            background: rgba(102, 126, 234, 0.1);
            border-color: #667eea;
        }
        .type-option.selected {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-flask"></i>
                    MediCare - Ajouter des Examens
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-md"></i> Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    @if(auth()->user()->specialty)
                        <span style="color: #3182ce; font-weight: 600;">({{ ucfirst(auth()->user()->specialty) }})</span>
                    @endif
                    <a href="{{ route('consultations.show', $consultation) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="card">
                <div class="card-title">
                    <i class="fas fa-plus-circle"></i>
                    Ajouter des Examens
                </div>

                <!-- Informations de la consultation -->
                <div class="consultation-info">
                    <div class="patient-info">
                        <div class="patient-avatar">
                            {{ strtoupper(substr($consultation->patient->first_name, 0, 1) . substr($consultation->patient->last_name, 0, 1)) }}
                        </div>
                        <div class="patient-details">
                            <h4>{{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}</h4>
                            <p>{{ $consultation->patient->email }}</p>
                        </div>
                    </div>
                    
                    <div class="consultation-details">
                        <div class="detail-item">
                            <span class="detail-label">Date de consultation</span>
                            <span class="detail-value">{{ $consultation->consultation_date->format('d/m/Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Heure</span>
                            <span class="detail-value">{{ $consultation->consultation_time }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Statut</span>
                            <span class="detail-value">{{ $consultation->status_label }}</span>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Information :</strong> Ajoutez les examens que vous souhaitez demander pour ce patient. 
                        Les examens seront envoyés au laboratoire pour analyse.
                    </div>
                </div>

                <!-- Formulaire des examens -->
                <form method="POST" action="{{ route('consultations.store-examinations', $consultation) }}" id="examinations-form">
                    @csrf
                    
                    <div id="examinations-container">
                        <!-- Les examens seront ajoutés ici dynamiquement -->
                    </div>

                    <button type="button" class="add-exam-btn" onclick="addExamination()">
                        <i class="fas fa-plus"></i> Ajouter un Examen
                    </button>

                    <div class="form-actions">
                        <a href="{{ route('consultations.show', $consultation) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> Envoyer au Laboratoire
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        let examCount = 0;

        function addExamination() {
            examCount++;
            const container = document.getElementById('examinations-container');
            
            const examCard = document.createElement('div');
            examCard.className = 'examination-card';
            examCard.innerHTML = `
                <div class="examination-header">
                    <span class="examination-number">Examen #${examCount}</span>
                    <button type="button" class="remove-exam-btn" onclick="removeExamination(this)">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="examination-fields">
                    <div class="form-group">
                        <label class="form-label">Type d'examen <span style="color: #e53e3e;">*</span></label>
                        <select name="examinations[${examCount-1}][examination_type]" class="form-control" required>
                            <option value="">Sélectionner un type</option>
                            <option value="blood">Analyse sanguine</option>
                            <option value="urine">Analyse d'urine</option>
                            <option value="imaging">Imagerie médicale</option>
                            <option value="cardiology">Examen cardiologique</option>
                            <option value="neurology">Examen neurologique</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nom de l'examen <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="examinations[${examCount-1}][examination_name]" class="form-control" 
                               placeholder="Ex: Numération formule sanguine" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description (optionnel)</label>
                        <textarea name="examinations[${examCount-1}][description]" class="form-control" 
                                  placeholder="Description détaillée de l'examen demandé..."></textarea>
                    </div>
                </div>
            `;
            
            container.appendChild(examCard);
        }

        function removeExamination(button) {
            const examCard = button.closest('.examination-card');
            examCard.remove();
        }

        // Ajouter un premier examen par défaut
        document.addEventListener('DOMContentLoaded', function() {
            addExamination();
        });
    </script>
</body>
</html> 