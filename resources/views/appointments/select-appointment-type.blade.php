<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Type de Consultation - MediCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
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
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 1rem;
            text-align: center;
            justify-content: center;
        }
        
        .appointment-types-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .appointment-type-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .appointment-type-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .appointment-type-card .icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        
        .appointment-type-card.general .icon {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        
        .appointment-type-card.specialist .icon {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .appointment-type-card.emergency .icon {
            background: linear-gradient(135deg, #a0aec0, #718096);
        }
        
        .appointment-type-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
            color: #2d3748;
        }
        
        .appointment-type-card p {
            color: #4a5568;
            text-align: center;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .appointment-type-card .features {
            list-style: none;
            margin-bottom: 2rem;
        }
        
        .appointment-type-card .features li {
            padding: 0.5rem 0;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .appointment-type-card .features li i {
            color: #48bb78;
            font-size: 0.9rem;
        }
        
        .appointment-type-card.emergency .features li i {
            color: #a0aec0;
        }
        
        .appointment-type-card .action-btn {
            padding: 1rem 2rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            width: 100%;
            justify-content: center;
            border: none;
            cursor: pointer;
        }
        
        .appointment-type-card.general .action-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .appointment-type-card.specialist .action-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .appointment-type-card.emergency .action-btn {
            background: #a0aec0;
            color: white;
            box-shadow: 0 4px 15px rgba(160, 174, 192, 0.3);
            cursor: not-allowed;
        }
        
        .appointment-type-card .action-btn:hover:not(.disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            color: white;
            text-decoration: none;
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
        
        .alert-info { 
            background: linear-gradient(135deg, #ebf8ff, #bee3f8); 
            color: #2a4365; 
            border: 2px solid #63b3ed; 
        }
        
        @media (max-width: 768px) {
            .appointment-types-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .appointment-type-card {
                padding: 2rem;
            }
            
            .card-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-calendar-plus"></i>
                    MediCare - Type de Consultation
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-circle"></i> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Dashboard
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
                    <i class="fas fa-calendar-plus"></i>
                    Choisissez le Type de Consultation
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Informations importantes :</strong><br>
                        • Les consultations sont disponibles de 8h à 17h30<br>
                        • Pause déjeuner de 12h30 à 14h<br>
                        • Les rendez-vous d'urgence seront disponibles prochainement
                    </div>
                </div>

                <div class="appointment-types-grid">
                    <!-- Consultation Générale -->
                    <div class="appointment-type-card general">
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Consultation Générale</h3>
                        <p>Consultation avec un médecin généraliste pour des problèmes de santé courants.</p>
                        <ul class="features">
                            <li><i class="fas fa-check"></i> Assignation automatique</li>
                            <li><i class="fas fa-check"></i> Disponible immédiatement</li>
                            <li><i class="fas fa-check"></i> Créneaux flexibles</li>
                        </ul>
                        <a href="{{ route('appointments.create-general') }}" class="action-btn">
                            <span>Prendre Rendez-vous</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Consultation Spécialisée -->
                    <div class="appointment-type-card specialist">
                        <div class="icon">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <h3>Consultation Spécialisée</h3>
                        <p>Consultation avec un spécialiste pour des problèmes spécifiques.</p>
                        <ul class="features">
                            <li><i class="fas fa-check"></i> Choix de la spécialité</li>
                            <li><i class="fas fa-check"></i> Spécialistes qualifiés</li>
                            <li><i class="fas fa-check"></i> Expertise pointue</li>
                        </ul>
                        <a href="{{ route('appointments.select-specialty') }}" class="action-btn">
                            <span>Choisir Spécialité</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Consultation d'Urgence -->
                    <div class="appointment-type-card emergency">
                        <div class="icon">
                            <i class="fas fa-ambulance"></i>
                        </div>
                        <h3>Consultation d'Urgence</h3>
                        <p>Consultation d'urgence pour des problèmes de santé critiques.</p>
                        <ul class="features">
                            <li><i class="fas fa-clock"></i> Disponible 24h/24</li>
                            <li><i class="fas fa-clock"></i> Priorité absolue</li>
                            <li><i class="fas fa-clock"></i> Intervention immédiate</li>
                        </ul>
                        <button class="action-btn disabled" disabled>
                            <span>Bientôt Disponible</span>
                            <i class="fas fa-clock"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html> 