<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Patients - Secrétaire</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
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

        .stats-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-item {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .search-section {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search-input {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .search-btn {
            background: #667eea;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }

        .clear-btn {
            background: #6c757d;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .clear-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .search-info {
            margin-top: 1rem;
            padding: 1rem;
            background: #e8f5e8;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .search-info strong {
            color: #667eea;
        }

        .loading-indicator {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .loading-spinner {
            width: 20px;
            height: 20px;
            border: 3px solid #e9ecef;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .patients-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }

        .patient-avatar {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .patient-name {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .patient-number {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .patient-body {
            padding: 1.5rem;
        }

        .info-section {
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 0.5rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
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
        }

        .medical-record-status {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-none {
            background: #f8d7da;
            color: #721c24;
        }

        .patient-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin-top: 1rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        .btn-info:hover {
            background: #138496;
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

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .pagination .page-link {
            color: #667eea;
            background: white;
            border: 1px solid #dee2e6;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 0.25rem;
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .pagination .page-item.active .page-link {
            background: #667eea;
            border-color: #667eea;
            color: white;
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
            margin-bottom: 1rem;
        }

        .empty-title {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .empty-text {
            color: #666;
            margin-bottom: 2rem;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <div>
                    <h1>👥 Gestion des Patients</h1>
                    <p>Gérez tous les patients enregistrés dans le système</p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary" style="background: rgba(255,255,255,0.2); border: 2px solid white; color: white; padding: 0.8rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: bold; transition: all 0.3s ease;">
                    🏠 Retour au Dashboard
                </a>
            </div>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label">Total Patients</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $stats['with_records'] }}</div>
                <div class="stat-label">Avec Dossier Médical</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $stats['without_records'] }}</div>
                <div class="stat-label">Sans Dossier Médical</div>
            </div>
        </div>

        <!-- Section de recherche -->
        <div class="search-section">
            <form method="GET" action="{{ route('secretaire.patients.index') }}" class="search-form" id="searchForm">
                <input type="text" 
                       name="search" 
                       class="search-input" 
                       id="searchInput"
                       placeholder="🔍 Rechercher par nom, prénom, email ou numéro..." 
                       value="{{ request('search') }}"
                       autocomplete="off">
                <button type="submit" class="search-btn" id="searchBtn">Rechercher</button>
                @if(request('search'))
                    <a href="{{ route('secretaire.patients.index') }}" class="clear-btn">Effacer</a>
                @endif
            </form>
            
            @if(request('search'))
                <div class="search-info">
                    <strong>🔍 Recherche active :</strong> "{{ request('search') }}" - {{ $patients->total() }} résultat(s) trouvé(s)
                </div>
            @endif
            
            <!-- Indicateur de chargement -->
            <div id="loadingIndicator" class="loading-indicator" style="display: none;">
                <div class="loading-spinner"></div>
                <span>Recherche en cours...</span>
            </div>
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
                            <div class="patient-number">
                                #{{ $patient->id }}
                            </div>
                        </div>
                        
                        <div class="patient-body">
                            <div class="info-section">
                                <div class="section-title">📞 Coordonnées</div>
                                
                                <div class="info-item">
                                    <span class="info-label">Email</span>
                                    <span class="info-value">{{ $patient->email }}</span>
                                </div>
                                
                                <div class="info-item">
                                    <span class="info-label">Téléphone</span>
                                    <span class="info-value">{{ $patient->phone ?? 'Non renseigné' }}</span>
                                </div>
                                
                                <div class="info-item">
                                    <span class="info-label">Genre</span>
                                    <span class="info-value">{{ $patient->gender === 'M' ? 'Masculin' : 'Féminin' }}</span>
                                </div>
                            </div>

                            <div class="info-section">
                                <div class="section-title">📋 Dossier Médical</div>
                                
                                @if($patient->medicalRecord)
                                    <div class="info-item">
                                        <span class="info-label">Statut</span>
                                        <span class="medical-record-status status-{{ $patient->medicalRecord->status }}">
                                            {{ $patient->medicalRecord->status === 'approved' ? 'Approuvé' : 'En attente' }}
                                        </span>
                                    </div>
                                    
                                    <div class="info-item">
                                        <span class="info-label">Créé le</span>
                                        <span class="info-value">{{ $patient->medicalRecord->created_at->format('d/m/Y') }}</span>
                                    </div>
                                @else
                                    <div class="info-item">
                                        <span class="info-label">Statut</span>
                                        <span class="medical-record-status status-none">Aucun dossier</span>
                                    </div>
                                @endif
                            </div>

                            <div class="patient-actions">
                                <a href="{{ route('secretaire.patients.show', $patient->id) }}" class="btn btn-info">
                                    👁️ Voir détails
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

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
                    @if(request('search'))
                        Aucun patient ne correspond à votre recherche "{{ request('search') }}".
                    @else
                        Il n'y a aucun patient enregistré dans le système.
                    @endif
                </p>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    Retour au Dashboard
                </a>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');
            const loadingIndicator = document.getElementById('loadingIndicator');
            let searchTimeout;

            // Fonction pour effectuer la recherche automatique
            function performSearch() {
                const searchValue = searchInput.value.trim();
                
                // Afficher l'indicateur de chargement
                loadingIndicator.style.display = 'flex';
                
                // Construire l'URL avec les paramètres de recherche
                const url = new URL(window.location);
                if (searchValue) {
                    url.searchParams.set('search', searchValue);
                } else {
                    url.searchParams.delete('search');
                }
                
                // Rediriger vers la nouvelle URL
                window.location.href = url.toString();
            }

            // Écouter les changements dans le champ de recherche
            searchInput.addEventListener('input', function() {
                // Annuler le timeout précédent
                clearTimeout(searchTimeout);
                
                // Définir un nouveau timeout (500ms de délai)
                searchTimeout = setTimeout(function() {
                    performSearch();
                }, 500);
            });

            // Empêcher la soumission du formulaire par défaut
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                performSearch();
            });

            // Recherche immédiate si on appuie sur Entrée
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(searchTimeout);
                    performSearch();
                }
            });

            // Focus automatique sur le champ de recherche
            searchInput.focus();
        });
    </script>
</body>
</html> 