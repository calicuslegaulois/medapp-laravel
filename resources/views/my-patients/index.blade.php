<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Patients - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
        }
        .header { 
            background: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }}; 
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
        .btn-primary { 
            background: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }}; 
            color: white; 
        }
        .btn-primary:hover { 
            background: {{ auth()->user()->role === 'specialist' ? '#5a32a3' : '#218838' }}; 
        }
        
        .main-content { padding: 2rem 0; }
        .page-header { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .page-title { 
            font-size: 2rem; 
            margin-bottom: 0.5rem;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
        }
        .page-subtitle { color: #666; font-size: 1.1rem; }
        
        .patients-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        
        .patient-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .patient-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .patient-header {
            background: linear-gradient(135deg, {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }}, {{ auth()->user()->role === 'specialist' ? '#5a32a3' : '#218838' }});
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        
        .patient-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1rem;
            border: 3px solid rgba(255,255,255,0.3);
        }
        
        .patient-name {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .patient-info {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .patient-body {
            padding: 1.5rem;
        }
        
        .patient-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .stat-item {
            text-align: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: #666;
        }
        
        .patient-actions {
            text-align: center;
        }
        
        .btn-view {
            background: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .btn-view:hover {
            background: {{ auth()->user()->role === 'specialist' ? '#5a32a3' : '#218838' }};
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .empty-icon {
            font-size: 4rem;
            color: #ccc;
            margin-bottom: 1rem;
        }
        
        .empty-title {
            font-size: 1.5rem;
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        .empty-text {
            color: #999;
            margin-bottom: 2rem;
        }
        
        .back-btn {
            background: #6c757d;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .back-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    👨‍⚕️ MediCare - {{ auth()->user()->role === 'specialist' ? 'Spécialiste' : 'Médecin Généraliste' }}
                </div>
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
                <h1 class="page-title">👥 Mes Patients</h1>
                <p class="page-subtitle">
                    Liste de tous les patients qui ont pris rendez-vous avec vous
                </p>
            </div>

            @if($patients->count() > 0)
                <div class="patients-grid">
                    @foreach($patients as $patient)
                        <div class="patient-card">
                            <div class="patient-header">
                                <div class="patient-avatar">
                                    👤
                                </div>
                                <div class="patient-name">
                                    {{ $patient->first_name }} {{ $patient->last_name }}
                                </div>
                                <div class="patient-info">
                                    {{ $patient->email }}
                                </div>
                            </div>
                            
                            <div class="patient-body">
                                <div class="patient-stats">
                                    <div class="stat-item">
                                        <div class="stat-number">{{ $patient->patient_appointments_count }}</div>
                                        <div class="stat-label">Rendez-vous</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-number">{{ $patient->patient_consultations_count }}</div>
                                        <div class="stat-label">Consultations</div>
                                    </div>
                                </div>
                                
                                <div class="patient-actions">
                                    <a href="{{ route('my-patients.show', $patient->id) }}" class="btn-view">
                                        Voir les détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">👥</div>
                    <h2 class="empty-title">Aucun patient trouvé</h2>
                    <p class="empty-text">
                        Vous n'avez pas encore de patients qui ont pris rendez-vous avec vous.
                    </p>
                    <a href="{{ route('dashboard') }}" class="back-btn">
                        Retour au Dashboard
                    </a>
                </div>
            @endif
        </div>
    </main>
</body>
</html> 