<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consultation d'Urgence - MediCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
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
            background: linear-gradient(135deg, #f56565, #e53e3e);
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
            background: linear-gradient(135deg, #f56565, #e53e3e); 
            color: white; 
            box-shadow: 0 4px 15px rgba(245, 101, 101, 0.4);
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
            background: linear-gradient(135deg, #f56565, #e53e3e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-align: center;
            justify-content: center;
        }
        
        .emergency-alert {
            background: linear-gradient(135deg, #fff5f5, #fed7d7);
            border: 3px solid #f56565;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: center;
            color: #742a2a;
        }
        
        .emergency-alert h3 {
            color: #c53030;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d3748;
        }
        
        .form-control {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #f56565;
            box-shadow: 0 0 0 3px rgba(245, 101, 101, 0.1);
        }
        
        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .time-slots {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .time-slot {
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        
        .time-slot:hover {
            border-color: #f56565;
            background: #fff5f5;
        }
        
        .time-slot.selected {
            border-color: #f56565;
            background: #f56565;
            color: white;
        }
        
        .time-slot.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: #f7fafc;
        }
        
        .submit-section {
            text-align: center;
            margin-top: 2rem;
        }
        
        .btn-emergency {
            background: linear-gradient(135deg, #f56565, #e53e3e);
            color: white;
            padding: 1.25rem 3rem;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 700;
            box-shadow: 0 8px 25px rgba(245, 101, 101, 0.4);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-emergency:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(245, 101, 101, 0.6);
        }
        
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        
        .alert-danger { 
            background: linear-gradient(135deg, #fff5f5, #fed7d7); 
            color: #742a2a; 
            border: 2px solid #f56565; 
        }
        
        .alert-success { 
            background: linear-gradient(135deg, #f0fff4, #c6f6d5); 
            color: #22543d; 
            border: 2px solid #48bb78; 
        }
        
        @media (max-width: 768px) {
            .container { padding: 0 16px; }
            .card { padding: 2rem; }
            .card-title { font-size: 1.5rem; }
            .time-slots { grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-ambulance"></i>
                    MediCare - Consultation d'Urgence
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-circle"></i> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('appointments.select-type') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="emergency-alert">
                <h3><i class="fas fa-exclamation-triangle"></i> ATTENTION : Consultation d'Urgence</h3>
                <p><strong>Cette consultation est réservée aux problèmes de santé nécessitant une attention médicale immédiate.</strong></p>
                <p>Pour les urgences médicales graves, appelez immédiatement le <strong>15 (SAMU)</strong> ou le <strong>18 (Pompiers)</strong>.</p>
            </div>

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-ambulance"></i>
                    Prise de Rendez-vous d'Urgence
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div>
                            <strong>Erreurs de validation :</strong>
                            <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf
                    <input type="hidden" name="appointment_type" value="emergency">
                    
                    <div class="form-group">
                        <label for="appointment_date" class="form-label">
                            <i class="fas fa-calendar"></i> Date de consultation
                        </label>
                        <input type="date" 
                               id="appointment_date" 
                               name="appointment_date" 
                               class="form-control" 
                               value="{{ old('appointment_date', $minDate) }}"
                               min="{{ $minDate }}"
                               required>
                        <small style="color: #718096; margin-top: 0.25rem; display: block;">
                            Les consultations d'urgence peuvent être prises le jour même.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="appointment_time" class="form-label">
                            <i class="fas fa-clock"></i> Heure de consultation
                        </label>
                        <div class="time-slots">
                            @foreach($timeSlots as $slot)
                                <div class="time-slot" data-time="{{ $slot }}">
                                    {{ $slot }}
                                </div>
                            @endforeach
                        </div>
                        <input type="hidden" id="selected_time" name="appointment_time" required>
                        <small style="color: #718096; margin-top: 0.25rem; display: block;">
                            Sélectionnez l'heure qui vous convient le mieux.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="reason" class="form-label">
                            <i class="fas fa-notes-medical"></i> Raison de la consultation d'urgence
                        </label>
                        <textarea id="reason" 
                                  name="reason" 
                                  class="form-control form-textarea" 
                                  placeholder="Décrivez brièvement votre problème de santé et pourquoi vous avez besoin d'une consultation d'urgence..."
                                  required>{{ old('reason') }}</textarea>
                        <small style="color: #718096; margin-top: 0.25rem; display: block;">
                            Décrivez vos symptômes et la raison de cette urgence médicale.
                        </small>
                    </div>

                    <div class="submit-section">
                        <button type="submit" class="btn-emergency">
                            <i class="fas fa-ambulance"></i>
                            Demander Consultation d'Urgence
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // Sélection des créneaux horaires
        document.querySelectorAll('.time-slot').forEach(slot => {
            slot.addEventListener('click', function() {
                // Désélectionner tous les créneaux
                document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                
                // Sélectionner le créneau cliqué
                this.classList.add('selected');
                
                // Mettre à jour l'input caché
                document.getElementById('selected_time').value = this.dataset.time;
            });
        });

        // Validation du formulaire
        document.querySelector('form').addEventListener('submit', function(e) {
            const selectedTime = document.getElementById('selected_time').value;
            const reason = document.getElementById('reason').value.trim();
            
            if (!selectedTime) {
                e.preventDefault();
                alert('Veuillez sélectionner une heure de consultation.');
                return;
            }
            
            if (reason.length < 20) {
                e.preventDefault();
                alert('Veuillez décrire votre problème de santé en détail (au moins 20 caractères).');
                return;
            }
        });
    </script>
</body>
</html> 