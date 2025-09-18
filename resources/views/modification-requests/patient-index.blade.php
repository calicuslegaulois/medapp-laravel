<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes Demandes de Modification - MediCare</title>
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
        
        .page-header { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2rem; 
            border-radius: 20px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border: 1px solid rgba(255,255,255,0.2);
            text-align: center;
        }
        .page-title { 
            color: #667eea; 
            font-size: 1.8rem; 
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .page-subtitle {
            color: #666;
            font-size: 1rem;
        }
        
        .requests-grid { 
            display: grid; 
            gap: 1.5rem;
        }
        .request-card { 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 1.5rem; 
            border-radius: 16px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            transition: transform 0.3s ease;
        }
        .request-card:hover { transform: translateY(-2px); }
        .request-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 1rem;
        }
        .request-title { 
            font-weight: bold; 
            color: #667eea; 
            font-size: 1.1rem;
        }
        .request-date { 
            color: #666; 
            font-size: 0.9rem;
        }
        .request-doctor { 
            color: #333; 
            margin-bottom: 0.5rem;
        }
        .request-details { 
            color: #666; 
            font-style: italic;
            margin-bottom: 1rem;
        }
        .request-changes { 
            background: #f8f9fa; 
            padding: 0.75rem; 
            border-radius: 8px; 
            margin-bottom: 1rem;
        }
        .changes-count { 
            font-weight: bold;
            color: #667eea;
        }
        .request-actions {
            display: flex;
            gap: 0.5rem;
        }
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        
        .empty-state { 
            text-align: center; 
            padding: 3rem; 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }
        .empty-icon { 
            font-size: 4rem; 
            color: #ccc; 
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .request-header { flex-direction: column; align-items: flex-start; }
            .request-actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👤 MediCare - Mes Demandes de Modification</div>
                <div class="user-info">
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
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
                <div style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                    <strong>✅ Succès :</strong> {{ session('success') }}
                </div>
            @endif

            <div class="page-header">
                <h1 class="page-title">📝 Mes Demandes de Modification</h1>
                <p class="page-subtitle">Suivez l'état de vos demandes de correction du dossier médical</p>
            </div>

            <!-- Liste des demandes -->
            @if($requests->count() > 0)
                <div class="requests-grid">
                    @foreach($requests as $request)
                        <div class="request-card">
                            <div class="request-header">
                                <div>
                                    <div class="request-title">
                                        Demande #{{ $request->id }}
                                        <span class="status-badge status-{{ $request->status }}">
                                            {{ $request->status_label }}
                                        </span>
                                    </div>
                                    <div class="request-date">
                                        {{ $request->created_at->format('d/m/Y à H:i') }}
                                    </div>
                                </div>
                            </div>
                            
                            <div class="request-doctor">
                                <strong>Médecin:</strong> Dr. {{ $request->assignedDoctor->first_name }} {{ $request->assignedDoctor->last_name }}
                            </div>
                            
                            <div class="request-details">
                                <strong>Détails:</strong> {{ Str::limit($request->request_details, 150) }}
                            </div>
                            
                            <div class="request-changes">
                                <span class="changes-count">{{ count($request->requested_changes) }}</span> modification(s) demandée(s)
                            </div>
                            
                            @if($request->doctor_notes)
                            <div style="background: #e3f2fd; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; border-left: 3px solid #2196f3;">
                                <strong>Réponse du médecin:</strong><br>
                                {{ $request->doctor_notes }}
                            </div>
                            @endif
                            
                            <div class="request-actions">
                                <a href="{{ route('modification-requests.patient-show', $request) }}" class="btn btn-primary btn-sm">👁️ Voir Détails</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">📝</div>
                    <h3>Aucune demande de modification</h3>
                    <p>Vous n'avez pas encore fait de demande de modification de votre dossier médical.</p>
                    <a href="{{ route('medical-records.index') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Faire une demande
                    </a>
                </div>
            @endif
        </div>
    </main>
</body>
</html> 