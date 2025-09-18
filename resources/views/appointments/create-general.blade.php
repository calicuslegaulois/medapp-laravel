<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rendez-vous Général - MediCare</title>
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
            background: linear-gradient(135deg, #48bb78, #38a169); 
            color: white; 
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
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
            background: linear-gradient(135deg, #48bb78, #38a169);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-align: center;
            justify-content: center;
        }
        
        .form-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.05));
            border-radius: 16px;
            border-left: 4px solid #48bb78;
        }
        .form-section h3 {
            color: #38a169;
            margin-bottom: 1rem;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
        .required {
            color: #e53e3e;
        }
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #48bb78;
            box-shadow: 0 0 0 3px rgba(72, 187, 120, 0.1);
        }
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .time-slots {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        .time-slot {
            padding: 0.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .time-slot:hover {
            border-color: #48bb78;
            background: rgba(72, 187, 120, 0.1);
        }
        .time-slot.selected {
            border-color: #48bb78;
            background: #48bb78;
            color: white;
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
            background: linear-gradient(135deg, #ebf8ff, #bee3f8); 
            color: #2a4365; 
            border: 2px solid #63b3ed; 
        }
        .alert-danger { 
            background: linear-gradient(135deg, #fff5f5, #fed7d7); 
            color: #742a2a; 
            border: 2px solid #fc8181; 
        }
        
        .error-message {
            color: #e53e3e;
            font-size: 0.9rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-user-md"></i>
                    MediCare - Consultation Générale
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-circle"></i> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">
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

            <div class="card">
                <div class="card-title">
                    <i class="fas fa-user-md"></i>
                    Consultation Générale
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Consultation Générale :</strong><br>
                        Votre rendez-vous sera automatiquement assigné à un médecin généraliste disponible. Les consultations sont de 8h à 17h30 (pause de 12h30 à 14h).
                    </div>
                </div>

                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf
                    <input type="hidden" name="appointment_type" value="general">

                    <!-- Date et Heure -->
                    <div class="form-section">
                        <h3><i class="fas fa-calendar-alt"></i> Date et Heure du Rendez-vous</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Date <span class="required">*</span></label>
                                <input type="date" name="appointment_date" class="form-control" value="{{ old('appointment_date') }}" min="{{ $minDate }}" required>
                                @error('appointment_date')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Heure <span class="required">*</span></label>
                                <select name="appointment_time" class="form-control" required>
                                    <option value="">Sélectionnez une heure</option>
                                    @foreach($timeSlots as $slot)
                                        <option value="{{ $slot }}" {{ old('appointment_time') == $slot ? 'selected' : '' }}>
                                            {{ $slot }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('appointment_time')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="time-slots">
                            @foreach($timeSlots as $slot)
                                <div class="time-slot" onclick="selectTimeSlot('{{ $slot }}')">
                                    {{ $slot }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Raison de la consultation -->
                    <div class="form-section">
                        <h3><i class="fas fa-notes-medical"></i> Raison de la Consultation</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Décrivez votre problème ou symptômes <span class="required">*</span></label>
                            <textarea name="reason" class="form-control" placeholder="Décrivez en détail la raison de votre consultation, vos symptômes, la durée, etc. (minimum 10 caractères)" required>{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="error-message">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Actions -->
                    <div style="text-align: center; margin-top: 2rem;">
                        <a href="{{ route('appointments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-check"></i> Prendre Rendez-vous
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function selectTimeSlot(time) {
            // Désélectionner tous les créneaux
            document.querySelectorAll('.time-slot').forEach(slot => {
                slot.classList.remove('selected');
            });
            
            // Sélectionner le créneau cliqué
            event.target.classList.add('selected');
            
            // Mettre à jour le select
            document.querySelector('select[name="appointment_time"]').value = time;
        }
    </script>
</body>
</html> 