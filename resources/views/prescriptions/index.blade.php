<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Prescriptions - MediCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
        }
        .header { 
            background: linear-gradient(135deg, #28a745, #20c997); 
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
        .btn-primary { background: #28a745; color: white; }
        .btn-primary:hover { background: #218838; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        
        .main-content { padding: 2rem 0; }
        .page-header { 
            background: white; 
            padding: 2rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-title { 
            color: #28a745; 
            font-size: 1.8rem; 
            font-weight: bold;
        }
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 1.5rem; 
            margin-bottom: 2rem;
        }
        .stat-card { 
            background: white; 
            padding: 1.5rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-number { 
            font-size: 2.5rem; 
            font-weight: bold; 
            color: #28a745; 
            margin-bottom: 0.5rem;
        }
        .stat-label { color: #666; font-size: 0.9rem; }
        
        .prescriptions-grid { 
            display: grid; 
            gap: 1.5rem;
        }
        .prescription-card { 
            background: white; 
            padding: 1.5rem; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .prescription-card:hover { transform: translateY(-2px); }
        .prescription-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 1rem;
        }
        .prescription-title { 
            font-weight: bold; 
            color: #28a745; 
            font-size: 1.1rem;
        }
        .prescription-date { 
            color: #666; 
            font-size: 0.9rem;
        }
        .prescription-patient { 
            color: #333; 
            margin-bottom: 0.5rem;
        }
        .prescription-diagnosis { 
            color: #666; 
            font-style: italic;
            margin-bottom: 1rem;
        }
        .prescription-medications { 
            background: #f8f9fa; 
            padding: 0.75rem; 
            border-radius: 5px; 
            margin-bottom: 1rem;
        }
        .medication-count { 
            color: #28a745; 
            font-weight: bold;
        }
        .prescription-actions { 
            display: flex; 
            gap: 0.5rem;
        }
        .btn-sm { 
            padding: 0.25rem 0.5rem; 
            font-size: 0.8rem;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-expired { background: #f8d7da; color: #721c24; }
        .status-cancelled { background: #fff3cd; color: #856404; }
        
        .empty-state { 
            text-align: center; 
            padding: 3rem; 
            background: white; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .empty-icon { 
            font-size: 4rem; 
            color: #ccc; 
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .page-header { flex-direction: column; gap: 1rem; }
            .prescription-header { flex-direction: column; align-items: flex-start; }
            .prescription-actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ MediCare - Mes Prescriptions</div>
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
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('prescription_sent'))
                <div style="background: #e3f2fd; border: 1px solid #2196f3; color: #1976d2; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                    <strong>📤 Prescription envoyée :</strong> 
                    La prescription a été envoyée avec succès à {{ session('prescription_sent')['patient_name'] }} 
                    ({{ session('prescription_sent')['patient_email'] }}) 
                    le {{ session('prescription_sent')['prescription_date'] }} 
                    avec {{ session('prescription_sent')['medications_count'] }} médicament(s).
                </div>
            @endif

            <div class="page-header">
                <h1 class="page-title">💊 Mes Prescriptions</h1>
                <a href="{{ route('prescriptions.create') }}" class="btn btn-primary">➕ Nouvelle Prescription</a>
            </div>

            <!-- Statistiques -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">{{ $prescriptions->where('status', 'active')->count() }}</div>
                    <div class="stat-label">Prescriptions Actives</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $prescriptions->where('status', 'expired')->count() }}</div>
                    <div class="stat-label">Prescriptions Expirées</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $prescriptions->where('status', 'cancelled')->count() }}</div>
                    <div class="stat-label">Prescriptions Annulées</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ $prescriptions->count() }}</div>
                    <div class="stat-label">Total Prescriptions</div>
                </div>
            </div>

            <!-- Liste des prescriptions -->
            @if($prescriptions->count() > 0)
                <div class="prescriptions-grid">
                    @foreach($prescriptions as $prescription)
                        <div class="prescription-card">
                            <div class="prescription-header">
                                <div>
                                    <div class="prescription-title">
                                        Prescription #{{ $prescription->id }}
                                        <span class="status-badge status-{{ $prescription->status }}">
                                            {{ ucfirst($prescription->status) }}
                                        </span>
                                    </div>
                                    <div class="prescription-date">
                                        {{ $prescription->formatted_date }}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="prescription-patient">
                                <strong>Patient:</strong> {{ $prescription->patient->first_name }} {{ $prescription->patient->last_name }}
                            </div>
                            
                            <div class="prescription-diagnosis">
                                <strong>Diagnostic:</strong> {{ Str::limit($prescription->diagnosis, 100) }}
                            </div>
                            
                            <div class="prescription-medications">
                                <span class="medication-count">{{ $prescription->total_medications }}</span> médicament(s) prescrit(s)
                            </div>
                            
                            <div class="prescription-actions">
                                <a href="{{ route('prescriptions.show', $prescription) }}" class="btn btn-primary btn-sm">👁️ Voir</a>
                                <a href="{{ route('prescriptions.pdf', $prescription) }}" class="btn btn-danger btn-sm">📄 PDF</a>
                                @if($prescription->isActive())
                                    <a href="{{ route('prescriptions.edit', $prescription) }}" class="btn btn-secondary btn-sm">✏️ Modifier</a>
                                    <form method="POST" action="{{ route('prescriptions.cancel', $prescription) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette prescription ?')">❌ Annuler</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">💊</div>
                    <h3>Aucune prescription trouvée</h3>
                    <p>Vous n'avez pas encore créé de prescriptions.</p>
                    <a href="{{ route('prescriptions.create') }}" class="btn btn-primary">Créer votre première prescription</a>
                </div>
            @endif
        </div>
    </main>
</body>
</html> 