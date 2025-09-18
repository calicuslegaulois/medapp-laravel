<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails Médecin - {{ $doctor->first_name }} {{ $doctor->last_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        .header { 
            background: #20c997; 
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
        
        .main-content { padding: 2rem 0; }
        
        .doctor-header {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .doctor-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #20c997, #17a2b8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
        }
        
        .doctor-info h1 {
            color: #20c997;
            margin-bottom: 0.5rem;
            font-size: 2.5rem;
        }
        
        .doctor-details {
            color: #666;
            margin-bottom: 1rem;
        }
        
        .doctor-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #20c997;
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            display: inline-block;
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
            margin-bottom: 2rem;
        }
        
        .back-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
        }
        
        .info-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        
        .card-title {
            font-size: 1.5rem;
            color: #20c997;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 0.5rem;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #20c997;
        }
        
        .info-label {
            font-weight: bold;
            color: #666;
        }
        
        .info-value {
            color: #333;
            text-align: right;
        }
        
        .appointments-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-top: 2rem;
        }
        
        .appointments-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }
        
        .appointment-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #20c997;
        }
        
        .appointment-date {
            font-weight: bold;
            color: #20c997;
            margin-bottom: 0.5rem;
        }
        
        .appointment-patient {
            color: #666;
            font-size: 0.9rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ Détails Médecin - Secrétaire</div>
                <div class="user-info">
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('secretaire.doctors.index') }}" class="btn btn-secondary">Retour à la liste</a>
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
            <a href="{{ route('secretaire.doctors.index') }}" class="back-btn">← Retour à la liste des médecins</a>
            
            <div class="doctor-header">
                <div class="doctor-avatar">
                    👨‍⚕️
                </div>
                <div class="doctor-info">
                    <h1>Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</h1>
                    <div class="doctor-details">
                        <p><strong>Rôle:</strong> {{ $doctor->role === 'specialist' ? 'Spécialiste' : 'Médecin Généraliste' }}</p>
                        <p><strong>Numéro:</strong> <span class="doctor-number">#{{ $doctor->id }}</span></p>
                        <p><strong>Membre depuis:</strong> {{ $doctor->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-card">
                    <h2 class="card-title">📞 Coordonnées Professionnelles</h2>
                    
                    <div class="info-item">
                        <span class="info-label">Email:</span>
                        <span class="info-value">{{ $doctor->email }}</span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Téléphone:</span>
                        <span class="info-value">{{ $doctor->phone ?? 'Non renseigné' }}</span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Genre:</span>
                        <span class="info-value">{{ $doctor->gender === 'M' ? 'Masculin' : 'Féminin' }}</span>
                    </div>
                </div>
            </div>

            <div class="appointments-section">
                <h2 class="card-title">📅 Rendez-vous Récents</h2>
                
                @if($doctor->doctorAppointments->count() > 0)
                    <div class="appointments-list">
                        @foreach($doctor->doctorAppointments->take(6) as $appointment)
                            <div class="appointment-item">
                                <div class="appointment-date">
                                    {{ $appointment->appointment_date->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                                </div>
                                <div class="appointment-patient">
                                    Patient: {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
                                </div>
                                <div class="appointment-patient">
                                    Type: {{ $appointment->type_label }}
                                </div>
                                <div class="appointment-patient">
                                    Statut: 
                                    @if($appointment->status === 'pending')
                                        ⏳ En attente
                                    @elseif($appointment->status === 'approved')
                                        ✅ Approuvé
                                    @else
                                        ❌ Rejeté
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if($doctor->doctorAppointments->count() > 6)
                        <div style="text-align: center; margin-top: 1rem;">
                            <p style="color: #666;">Et {{ $doctor->doctorAppointments->count() - 6 }} autres rendez-vous...</p>
                        </div>
                    @endif
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <h3>Aucun rendez-vous</h3>
                        <p>Ce médecin n'a pas encore de rendez-vous programmés.</p>
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html> 