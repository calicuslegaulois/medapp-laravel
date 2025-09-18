<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prendre Rendez-vous - MediCare</title>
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
            text-align: center;
            justify-content: center;
        }
        
        .appointment-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .appointment-type {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            backdrop-filter: blur(10px);
            padding: 2.5rem;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        .appointment-type:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .appointment-type .icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }
        .appointment-type.general .icon {
            background: linear-gradient(135deg, #48bb78, #38a169);
        }
        .appointment-type.specialist .icon {
            background: linear-gradient(135deg, #4299e1, #3182ce);
        }
        .appointment-type.emergency .icon {
            background: linear-gradient(135deg, #f56565, #e53e3e);
        }
        
        .appointment-type h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #2d3748;
        }
        
        .appointment-type p {
            color: #4a5568;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .appointment-type .features {
            list-style: none;
            text-align: left;
            margin-bottom: 1.5rem;
        }
        .appointment-type .features li {
            padding: 0.5rem 0;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .appointment-type .features li i {
            color: #48bb78;
            font-size: 0.9rem;
        }
        
        .coming-soon {
            opacity: 0.6;
            pointer-events: none;
        }
        .coming-soon .icon {
            background: linear-gradient(135deg, #718096, #4a5568) !important;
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
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-calendar-check"></i>
                    MediCare - Prendre Rendez-vous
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

                <div class="appointment-types">
                    <!-- Consultation Générale -->
                    <a href="{{ route('appointments.create-general') }}" class="appointment-type general">
                        <div class="icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h3>Consultation Générale</h3>
                        <p>Consultation avec un médecin généraliste pour des problèmes de santé courants.</p>
                        <ul class="features">
                            <li><i class="fas fa-check"></i> Assignation automatique</li>
                            <li><i class="fas fa-check"></i> Disponible immédiatement</li>
                            <li><i class="fas fa-check"></i> Créneaux flexibles</li>
                        </ul>
                        <div class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Prendre Rendez-vous
                        </div>
                    </a>

                    <!-- Consultation Spécialisée -->
                    <a href="{{ route('appointments.select-specialty') }}" class="appointment-type specialist">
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
                        <div class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Choisir Spécialité
                        </div>
                    </a>

                    <!-- Consultation d'Urgence -->
                    <div class="appointment-type emergency coming-soon">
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
                        <div class="btn btn-secondary">
                            <i class="fas fa-clock"></i> Bientôt Disponible
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html> 