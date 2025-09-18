<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'Utilisateur - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-primary {
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            color: white;
        }

        .btn-primary:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        .btn-info:hover {
            background: #138496;
            transform: translateY(-2px);
        }

        .user-info {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .user-header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 2rem;
            margin: 0 auto 1rem;
        }

        .user-name {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .user-role {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .user-body {
            padding: 2rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .info-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #dc3545;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 500;
            color: #666;
        }

        .info-value {
            color: #333;
            text-align: right;
            font-weight: 500;
        }

        .role-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .role-admin {
            background: #dc3545;
            color: white;
        }

        .role-doctor {
            background: #007bff;
            color: white;
        }

        .role-specialist {
            background: #6f42c1;
            color: white;
        }

        .role-patient {
            background: #28a745;
            color: white;
        }

        .role-secretaire {
            background: #fd7e14;
            color: white;
        }

        .role-laborantin {
            background: #20c997;
            color: white;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .stats-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .section-header {
            background: #f8f9fa;
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
            border-radius: 15px 15px 0 0;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            padding: 1.5rem;
        }

        .stat-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            border-left: 4px solid #dc3545;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #dc3545;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        .actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .actions {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="dashboard-header">
                <div>
                    <h1>👤 Détails de l'Utilisateur</h1>
                    <p>Informations complètes sur l'utilisateur</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-primary">
                    ← Retour à la liste
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="user-info">
            <div class="user-header">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->first_name, 0, 1)) }}{{ strtoupper(substr($user->last_name, 0, 1)) }}
                </div>
                <div class="user-name">
                    {{ $user->first_name }} {{ $user->last_name }}
                </div>
                <div class="user-role">
                    @switch($user->role)
                        @case('admin')
                            👑 Administrateur
                            @break
                        @case('doctor')
                            👨‍⚕️ Médecin Généraliste
                            @break
                        @case('specialist')
                            🏥 Spécialiste
                            @break
                        @case('patient')
                            👤 Patient
                            @break
                        @case('secretaire')
                            📋 Secrétaire
                            @break
                        @case('laborantin')
                            🔬 Laborantin
                            @break
                    @endswitch
                </div>
            </div>
            
            <div class="user-body">
                <div class="info-grid">
                    <div class="info-card">
                        <div class="card-title">
                            📋 Informations Personnelles
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">ID Utilisateur</span>
                            <span class="info-value">#{{ $user->id }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Prénom</span>
                            <span class="info-value">{{ $user->first_name }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Nom</span>
                            <span class="info-value">{{ $user->last_name }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $user->email }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Téléphone</span>
                            <span class="info-value">{{ $user->phone ?? 'Non renseigné' }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Genre</span>
                            <span class="info-value">
                                @switch($user->gender)
                                    @case('M')
                                        Masculin
                                        @break
                                    @case('F')
                                        Féminin
                                        @break
                                    @case('Autre')
                                        Autre
                                        @break
                                    @default
                                        Non renseigné
                                @endswitch
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Date de naissance</span>
                            <span class="info-value">{{ $user->date_of_birth ? $user->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</span>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="card-title">
                            🔐 Informations du Compte
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Rôle</span>
                            <span class="role-badge role-{{ $user->role }}">
                                @switch($user->role)
                                    @case('admin')
                                        👑 Admin
                                        @break
                                    @case('doctor')
                                        👨‍⚕️ Généraliste
                                        @break
                                    @case('specialist')
                                        🏥 Spécialiste
                                        @break
                                    @case('patient')
                                        👤 Patient
                                        @break
                                    @case('secretaire')
                                        📋 Secrétaire
                                        @break
                                    @case('laborantin')
                                        🔬 Laborantin
                                        @break
                                @endswitch
                            </span>
                        </div>
                        
                        @if($user->specialty)
                            <div class="info-item">
                                <span class="info-label">Spécialité</span>
                                <span class="info-value">{{ $user->specialty }}</span>
                            </div>
                        @endif
                        
                        <div class="info-item">
                            <span class="info-label">Statut du compte</span>
                            <span class="status-badge status-{{ $user->is_active ? 'active' : 'inactive' }}">
                                {{ $user->is_active ? '✅ Actif' : '❌ Inactif' }}
                            </span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Date d'inscription</span>
                            <span class="info-value">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">Dernière modification</span>
                            <span class="info-value">{{ $user->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>

                    @if($user->address)
                        <div class="info-card">
                            <div class="card-title">
                                📍 Adresse
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Adresse complète</span>
                                <span class="info-value">{{ $user->address }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if(!empty($userStats))
            <div class="stats-section">
                <div class="section-header">
                    <div class="section-title">
                        📊 Statistiques Spécifiques
                    </div>
                </div>
                
                <div class="stats-grid">
                    @foreach($userStats as $key => $value)
                        <div class="stat-card">
                            <div class="stat-number">{{ $value }}</div>
                            <div class="stat-label">
                                @switch($key)
                                    @case('appointments')
                                        Rendez-vous
                                        @break
                                    @case('consultations')
                                        Consultations
                                        @break
                                    @case('prescriptions')
                                        Prescriptions
                                        @break
                                    @case('medical_record')
                                        Dossier médical
                                        @break
                                    @case('assigned_records')
                                        Dossiers assignés
                                        @break
                                    @case('total_appointments')
                                        Total RDV
                                        @break
                                    @case('pending_appointments')
                                        RDV en attente
                                        @break
                                    @case('total_patients')
                                        Total patients
                                        @break
                                    @case('total_doctors')
                                        Total médecins
                                        @break
                                    @case('pending_examinations')
                                        Examens en attente
                                        @break
                                    @case('completed_examinations')
                                        Examens terminés
                                        @break
                                    @case('total_examinations')
                                        Total examens
                                        @break
                                    @case('total_users')
                                        Total utilisateurs
                                        @break
                                    @case('total_consultations')
                                        Total consultations
                                        @break
                                    @case('total_medical_records')
                                        Total dossiers
                                        @break
                                    @default
                                        {{ ucfirst(str_replace('_', ' ', $key)) }}
                                @endswitch
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="actions">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning">
                ✏️ Modifier l'utilisateur
            </a>
            
            @if($user->is_active)
                <form method="POST" action="{{ route('admin.users.deactivate', $user->id) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir désactiver ce compte ?')">
                        🚫 Désactiver le compte
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.users.activate', $user->id) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        ✅ Activer le compte
                    </button>
                </form>
            @endif
            
            @if($user->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                        🗑️ Supprimer l'utilisateur
                    </button>
                </form>
            @endif
            
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                🏠 Dashboard
            </a>
        </div>
    </div>
</body>
</html> 