<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer une Consultation - MediCare</title>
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
        .container { max-width: 800px; margin: 0 auto; padding: 0 24px; }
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
        
        .appointment-info {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            border: 2px solid rgba(102, 126, 234, 0.2);
        }
        
        .patient-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .patient-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .patient-info h3 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.25rem;
        }
        .patient-info p {
            color: #4a5568;
            font-size: 0.95rem;
        }
        
        .appointment-details {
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
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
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
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-stethoscope"></i>
                    MediCare - Nouvelle Consultation
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-md"></i> Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    @if(auth()->user()->specialty)
                        <span style="color: #3182ce; font-weight: 600;">({{ ucfirst(auth()->user()->specialty) }})</span>
                    @endif
                    <a href="{{ route('appointments.assigned') }}" class="btn btn-secondary">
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
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-plus-circle"></i>
                    Créer une Consultation
                </div>

                <!-- Informations du rendez-vous -->
                <div class="appointment-info">
                    <div class="patient-header">
                        <div class="patient-avatar">
                            {{ strtoupper(substr($appointment->patient->first_name, 0, 1) . substr($appointment->patient->last_name, 0, 1)) }}
                        </div>
                        <div class="patient-info">
                            <h3>{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</h3>
                            <p>{{ $appointment->patient->email }} • {{ $appointment->patient->phone }}</p>
                        </div>
                    </div>
                    
                    <div class="appointment-details">
                        <div class="detail-item">
                            <span class="detail-label">Date du rendez-vous</span>
                            <span class="detail-value">{{ $appointment->appointment_date->format('d/m/Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Heure</span>
                            <span class="detail-value">{{ $appointment->appointment_time }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Type</span>
                            <span class="detail-value">{{ $appointment->type_label }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Raison</span>
                            <span class="detail-value">{{ $appointment->reason }}</span>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Information :</strong> Vous allez créer une consultation pour ce patient. 
                        Après la création, vous pourrez ajouter des examens si nécessaire.
                    </div>
                </div>

                <!-- Formulaire de consultation -->
                <form method="POST" action="{{ route('consultations.store', $appointment) }}">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">Symptômes du patient <span style="color: #e53e3e;">*</span></label>
                        <textarea name="symptoms" class="form-control @error('symptoms') border-red-500 @enderror" 
                                placeholder="Décrivez les symptômes présentés par le patient..." required>{{ old('symptoms') }}</textarea>
                        @error('symptoms')
                            <p style="color: #e53e3e; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Diagnostic préliminaire</label>
                        <textarea name="diagnosis" class="form-control @error('diagnosis') border-red-500 @enderror" 
                                placeholder="Diagnostic préliminaire basé sur l'examen clinique...">{{ old('diagnosis') }}</textarea>
                        @error('diagnosis')
                            <p style="color: #e53e3e; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Plan de traitement</label>
                        <textarea name="treatment_plan" class="form-control @error('treatment_plan') border-red-500 @enderror" 
                                placeholder="Plan de traitement proposé...">{{ old('treatment_plan') }}</textarea>
                        @error('treatment_plan')
                            <p style="color: #e53e3e; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Notes supplémentaires</label>
                        <textarea name="notes" class="form-control @error('notes') border-red-500 @enderror" 
                                placeholder="Notes, observations ou recommandations supplémentaires...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p style="color: #e53e3e; font-size: 0.9rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('appointments.assigned') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Créer la Consultation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html> 