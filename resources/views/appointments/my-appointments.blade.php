<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Rendez-vous - MediCare</title>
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
        
        .appointments-grid {
            display: grid;
            gap: 1.5rem;
        }
        
        .appointment-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .appointment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        
        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .appointment-type {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #2d3748;
        }
        
        .appointment-type.general {
            color: #38a169;
        }
        .appointment-type.specialist {
            color: #3182ce;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-pending { background: linear-gradient(135deg, #ed8936, #dd6b20); color: white; }
        .status-approved { background: linear-gradient(135deg, #48bb78, #38a169); color: white; }
        .status-rejected { background: linear-gradient(135deg, #f56565, #e53e3e); color: white; }
        .status-completed { background: linear-gradient(135deg, #4299e1, #3182ce); color: white; }
        .status-cancelled { background: linear-gradient(135deg, #718096, #4a5568); color: white; }
        
        .appointment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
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
        
        .appointment-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #4a5568;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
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
        .alert-success { 
            background: linear-gradient(135deg, #f0fff4, #c6f6d5); 
            color: #22543d; 
            border: 2px solid #9ae6b4; 
        }
        .alert-danger { 
            background: linear-gradient(135deg, #fff5f5, #fed7d7); 
            color: #742a2a; 
            border: 2px solid #fc8181; 
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <i class="fas fa-calendar-check"></i>
                    MediCare - Mes Rendez-vous
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-circle"></i> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                    <a href="{{ route('appointments.index') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouveau Rendez-vous
                    </a>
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
                    <i class="fas fa-calendar-alt"></i>
                    Mes Rendez-vous
                </div>

                @if($appointments->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-calendar-times"></i>
                        <h3>Aucun rendez-vous</h3>
                        <p>Vous n'avez pas encore de rendez-vous. Prenez votre premier rendez-vous maintenant !</p>
                        <a href="{{ route('appointments.index') }}" class="btn btn-primary" style="margin-top: 1rem;">
                            <i class="fas fa-plus"></i> Prendre un Rendez-vous
                        </a>
                    </div>
                @else
                    <div class="appointments-grid">
                        @foreach($appointments as $appointment)
                            <div class="appointment-card">
                                <div class="appointment-header">
                                    <div class="appointment-type {{ $appointment->appointment_type }}">
                                        <i class="fas fa-{{ $appointment->appointment_type == 'general' ? 'user-md' : 'stethoscope' }}"></i>
                                        {{ $appointment->type_label }}
                                        @if($appointment->specialty)
                                            - {{ ucfirst($appointment->specialty) }}
                                        @endif
                                    </div>
                                    <div class="status-badge status-{{ $appointment->status }}">
                                        {{ $appointment->status_label }}
                                    </div>
                                </div>

                                <div class="appointment-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Date</span>
                                        <span class="detail-value">{{ $appointment->appointment_date->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Heure</span>
                                        <span class="detail-value">{{ $appointment->appointment_time }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Médecin</span>
                                        <span class="detail-value">
                                            @if($appointment->doctor)
                                                Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}
                                                @if($appointment->doctor->specialty)
                                                    ({{ ucfirst($appointment->doctor->specialty) }})
                                                @endif
                                            @else
                                                À assigner
                                            @endif
                                        </span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Raison</span>
                                        <span class="detail-value">{{ Str::limit($appointment->reason, 50) }}</span>
                                    </div>
                                </div>

                                @if($appointment->notes)
                                    <div style="margin-bottom: 1rem; padding: 1rem; background: rgba(72, 187, 120, 0.1); border-radius: 8px; border-left: 4px solid #48bb78;">
                                        <strong>Notes du médecin :</strong><br>
                                        {{ $appointment->notes }}
                                    </div>
                                @endif

                                @if($appointment->rejection_reason)
                                    <div style="margin-bottom: 1rem; padding: 1rem; background: rgba(245, 101, 101, 0.1); border-radius: 8px; border-left: 4px solid #f56565;">
                                        <strong>Raison du rejet :</strong><br>
                                        {{ $appointment->rejection_reason }}
                                    </div>
                                @endif

                                <div class="appointment-actions">
                                    @if($appointment->isPending())
                                        <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?')">
                                                <i class="fas fa-times"></i> Annuler
                                            </button>
                                        </form>
                                    @endif
                                    
                                    @if($appointment->isApproved())
                                        <div style="color: #38a169; font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                                            <i class="fas fa-check-circle"></i>
                                            Rendez-vous confirmé
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html> 