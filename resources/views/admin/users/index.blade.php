<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - Admin</title>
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
            max-width: 1400px;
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #dc3545;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .filters-section {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .filters-form {
            display: grid;
            grid-template-columns: 1fr auto auto auto auto;
            gap: 1rem;
            align-items: end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .form-control {
            padding: 0.8rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }

        .users-table {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-header {
            background: #f8f9fa;
            padding: 1rem;
            border-bottom: 1px solid #e9ecef;
        }

        .table-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        .table th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        .table tr:hover {
            background: #f8f9fa;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dc3545;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-details h4 {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.2rem;
        }

        .user-details p {
            color: #666;
            font-size: 0.9rem;
        }

        .role-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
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
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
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

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .pagination .page-link {
            color: #dc3545;
            background: white;
            border: 1px solid #dee2e6;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 0.25rem;
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            background: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        .pagination .page-item.active .page-link {
            background: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #666;
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .empty-title {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .empty-text {
            margin-bottom: 2rem;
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
            .filters-form {
                grid-template-columns: 1fr;
            }
            
            .table {
                font-size: 0.9rem;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="dashboard-header">
                <div>
                    <h1>👥 Gestion des Utilisateurs</h1>
                    <p>Gérez tous les utilisateurs du système médical</p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    🏠 Retour au Dashboard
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

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">Total Utilisateurs</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['active'] }}</div>
                <div class="stat-label">Comptes Actifs</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['inactive'] }}</div>
                <div class="stat-label">Comptes Inactifs</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['patients'] }}</div>
                <div class="stat-label">Patients</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['doctors'] }}</div>
                <div class="stat-label">Médecins</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['staff'] }}</div>
                <div class="stat-label">Personnel</div>
            </div>
        </div>

        <div class="filters-section">
            <form method="GET" action="{{ route('admin.users.index') }}" class="filters-form">
                <div class="form-group">
                    <label class="form-label">🔍 Recherche</label>
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Nom, prénom, email ou ID..." 
                           value="{{ request('search') }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label">👤 Rôle</label>
                    <select name="role" class="form-control">
                        <option value="all" {{ request('role') === 'all' ? 'selected' : '' }}>Tous les rôles</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrateur</option>
                        <option value="doctor" {{ request('role') === 'doctor' ? 'selected' : '' }}>Médecin Généraliste</option>
                        <option value="specialist" {{ request('role') === 'specialist' ? 'selected' : '' }}>Spécialiste</option>
                        <option value="patient" {{ request('role') === 'patient' ? 'selected' : '' }}>Patient</option>
                        <option value="secretaire" {{ request('role') === 'secretaire' ? 'selected' : '' }}>Secrétaire</option>
                        <option value="laborantin" {{ request('role') === 'laborantin' ? 'selected' : '' }}>Laborantin</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">📊 Statut</label>
                    <select name="status" class="form-control">
                        <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Tous les statuts</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">🔍 Filtrer</button>
                </div>
                
                <div class="form-group">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-warning">🔄 Réinitialiser</a>
                </div>
            </form>
        </div>

        <div class="users-table">
            <div class="table-header">
                <div class="table-title">
                    👥 Liste des Utilisateurs
                    <a href="{{ route('admin.users.create') }}" class="btn btn-success" style="margin-left: auto;">
                        ➕ Nouvel Utilisateur
                    </a>
                </div>
            </div>
            
            @if($users->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Rôle</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Statut</th>
                            <th>Date d'inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($user->first_name, 0, 1)) }}{{ strtoupper(substr($user->last_name, 0, 1)) }}
                                        </div>
                                        <div class="user-details">
                                            <h4>{{ $user->first_name }} {{ $user->last_name }}</h4>
                                            <p>ID: #{{ $user->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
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
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? 'Non renseigné' }}</td>
                                <td>
                                    <span class="status-badge status-{{ $user->is_active ? 'active' : 'inactive' }}">
                                        {{ $user->is_active ? '✅ Actif' : '❌ Inactif' }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-info btn-sm">
                                            👁️ Voir
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                                            ✏️ Modifier
                                        </a>
                                        
                                        @if($user->role !== 'admin')
                                            @if($user->is_active)
                                                <form method="POST" action="{{ route('admin.users.deactivate', $user->id) }}" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir désactiver ce compte ?')">
                                                        🚫 Désactiver
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.activate', $user->id) }}" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        ✅ Activer
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                        
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')">
                                                    🗑️ Supprimer
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($users->hasPages())
                    <div class="pagination">
                        {{ $users->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-icon">👥</div>
                    <h2 class="empty-title">Aucun utilisateur trouvé</h2>
                    <p class="empty-text">
                        @if(request('search') || request('role') !== 'all' || request('status') !== 'all')
                            Aucun utilisateur ne correspond à vos critères de recherche.
                        @else
                            Il n'y a aucun utilisateur enregistré dans le système.
                        @endif
                    </p>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                        ➕ Créer le premier utilisateur
                    </a>
                </div>
            @endif
        </div>
    </div>
</body>
</html> 