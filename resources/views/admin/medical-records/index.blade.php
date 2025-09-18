<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Dossiers Médicaux - Admin</title>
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

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        .btn-info:hover {
            background: #138496;
            transform: translateY(-2px);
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 1.5rem;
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
        }

        .filters-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .filters-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

        .patients-table {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .table-header {
            background: #f8f9fa;
            padding: 1.5rem 2rem;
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
            border-bottom: 1px solid #f0f0f0;
        }

        .table th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        .table tr:hover {
            background: #f8f9fa;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #dc3545, #c82333);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .user-details h4 {
            color: #333;
            margin-bottom: 0.25rem;
        }

        .user-details p {
            color: #666;
            font-size: 0.9rem;
        }

        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .status-no-record {
            background: #e9ecef;
            color: #6c757d;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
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
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .empty-text {
            margin-bottom: 2rem;
        }

        .pagination {
            display: flex;
            justify-content: center;
            padding: 2rem;
            background: white;
        }

        @media (max-width: 768px) {
            .filters-form {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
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
                    <h1>📋 Gestion des Dossiers Médicaux</h1>
                    <p>Gérez tous les dossiers médicaux des patients</p>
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

        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $stats['total_patients'] }}</div>
                <div class="stat-label">Total Patients</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['with_records'] }}</div>
                <div class="stat-label">Avec Dossier</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['without_records'] }}</div>
                <div class="stat-label">Sans Dossier</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['approved_records'] }}</div>
                <div class="stat-label">Dossiers Approuvés</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $stats['pending_records'] }}</div>
                <div class="stat-label">Dossiers En Attente</div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filters-section">
            <form method="GET" action="{{ route('admin.medical-records.index') }}" class="filters-form">
                <div class="form-group">
                    <label class="form-label">🔍 Recherche</label>
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Nom, prénom, email ou ID..." 
                           value="{{ request('search') }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label">📊 Statut Dossier</label>
                    <select name="status" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="with_record" {{ request('status') === 'with_record' ? 'selected' : '' }}>Avec dossier médical</option>
                        <option value="without_record" {{ request('status') === 'without_record' ? 'selected' : '' }}>Sans dossier médical</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">🔍 Filtrer</button>
                </div>
                
                <div class="form-group">
                    <a href="{{ route('admin.medical-records.index') }}" class="btn btn-warning">🔄 Réinitialiser</a>
                </div>
            </form>
        </div>

        <!-- Liste des Patients -->
        <div class="patients-table">
            <div class="table-header">
                <div class="table-title">
                    👥 Liste des Patients
                </div>
            </div>
            
            @if($patients->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Statut Dossier</th>
                            <th>Date d'inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patients as $patient)
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($patient->first_name, 0, 1)) }}{{ strtoupper(substr($patient->last_name, 0, 1)) }}
                                        </div>
                                        <div class="user-details">
                                            <h4>{{ $patient->first_name }} {{ $patient->last_name }}</h4>
                                            <p>ID: #{{ $patient->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $patient->email }}</td>
                                <td>{{ $patient->phone ?? 'Non renseigné' }}</td>
                                <td>
                                    @if($patient->medicalRecord)
                                        <span class="status-badge status-{{ $patient->medicalRecord->status }}">
                                            @switch($patient->medicalRecord->status)
                                                @case('approved')
                                                    ✅ Approuvé
                                                    @break
                                                @case('pending')
                                                    ⏳ En attente
                                                    @break
                                                @case('rejected')
                                                    ❌ Rejeté
                                                    @break
                                                @default
                                                    ❓ Inconnu
                                            @endswitch
                                        </span>
                                    @else
                                        <span class="status-badge status-no-record">
                                            📝 Pas de dossier
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $patient->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="actions">
                                        @if($patient->medicalRecord)
                                            <a href="{{ route('admin.medical-records.show', $patient->id) }}" class="btn btn-info btn-sm">
                                                👁️ Voir
                                            </a>
                                            <a href="{{ route('admin.medical-records.edit', $patient->id) }}" class="btn btn-warning btn-sm">
                                                ✏️ Modifier
                                            </a>
                                        @else
                                            <a href="{{ route('admin.medical-records.create', $patient->id) }}" class="btn btn-success btn-sm">
                                                ➕ Créer
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($patients->hasPages())
                    <div class="pagination">
                        {{ $patients->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-icon">👥</div>
                    <h2 class="empty-title">Aucun patient trouvé</h2>
                    <p class="empty-text">
                        @if(request('search') || request('status'))
                            Aucun patient ne correspond à vos critères de recherche.
                        @else
                            Il n'y a aucun patient enregistré dans le système.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</body>
</html> 