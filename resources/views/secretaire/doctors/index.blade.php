<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des Médecins - Secrétaire</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: #f5f5f5;
            color: #333;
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
        .btn-info { background: #17a2b8; color: white; }
        .btn-info:hover { background: #138496; }
        
        .main-content { padding: 2rem 0; }
        
        .page-header {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 2rem;
            color: #20c997;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            color: #666;
            font-size: 1.1rem;
        }
        
        .stats-bar {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .stat-item {
            text-align: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #20c997;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #20c997;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        
        .doctor-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .doctor-header {
            background: linear-gradient(135deg, #20c997, #17a2b8);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
        }
        
        .doctor-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 1rem;
            border: 4px solid rgba(255,255,255,0.3);
        }
        
        .doctor-name {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .doctor-role {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }
        
        .doctor-number {
            font-size: 2rem;
            font-weight: bold;
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            display: inline-block;
        }
        
        .doctor-body {
            padding: 2rem;
        }
        
        .contact-section {
            margin-bottom: 1.5rem;
        }
        
        .section-title {
            font-size: 1.2rem;
            color: #20c997;
            margin-bottom: 1rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .contact-item:last-child {
            border-bottom: none;
        }
        
        .contact-icon {
            font-size: 1.2rem;
            width: 30px;
            text-align: center;
        }
        
        .contact-info {
            flex: 1;
        }
        
        .contact-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
        }
        
        .contact-value {
            color: #333;
            font-size: 1rem;
        }
        
        .doctor-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            flex: 1;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
            gap: 0.5rem;
        }
        
        .pagination a {
            padding: 0.5rem 1rem;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            text-decoration: none;
            color: #20c997;
        }
        
        .pagination a:hover {
            background: #20c997;
            color: white;
        }
        
        .pagination .active {
            background: #20c997;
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
            border-color: #20c997;
        }
        
        .search-btn {
            background: #20c997;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .search-btn:hover {
            background: #17a2b8;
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
            border-left: 4px solid #20c997;
        }
        
        .search-info strong {
            color: #20c997;
        }
        
        .loading-indicator {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #20c997;
        }
        
        .loading-spinner {
            width: 20px;
            height: 20px;
            border: 3px solid #e9ecef;
            border-top: 3px solid #20c997;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .search-input:focus {
            outline: none;
            border-color: #20c997;
            box-shadow: 0 0 0 3px rgba(32, 201, 151, 0.1);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">👨‍⚕️ Gestion des Médecins - Secrétaire</div>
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
            <div class="page-header">
                <h1 class="page-title">👨‍⚕️ Gestion des Médecins</h1>
                <p class="page-subtitle">Consultez les informations et coordonnées de tous les médecins</p>
            </div>

            <div class="stats-bar">
                <div class="stat-item">
                    <div class="stat-number">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total Médecins</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $stats['generalists'] }}</div>
                    <div class="stat-label">Médecins Généralistes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $stats['specialists'] }}</div>
                    <div class="stat-label">Spécialistes</div>
                </div>
            </div>

            <!-- Section de recherche -->
            <div class="search-section">
                <form method="GET" action="{{ route('secretaire.doctors.index') }}" class="search-form" id="searchForm">
                    <input type="text" 
                           name="search" 
                           class="search-input" 
                           id="searchInput"
                           placeholder="🔍 Rechercher par nom, prénom, email ou numéro..." 
                           value="{{ request('search') }}"
                           autocomplete="off">
                    <button type="submit" class="search-btn" id="searchBtn">Rechercher</button>
                    @if(request('search'))
                        <a href="{{ route('secretaire.doctors.index') }}" class="clear-btn">Effacer</a>
                    @endif
                </form>
                
                @if(request('search'))
                    <div class="search-info">
                        <strong>🔍 Recherche active :</strong> "{{ request('search') }}" - {{ $doctors->total() }} résultat(s) trouvé(s)
                    </div>
                @endif
                
                <!-- Indicateur de chargement -->
                <div id="loadingIndicator" class="loading-indicator" style="display: none;">
                    <div class="loading-spinner"></div>
                    <span>Recherche en cours...</span>
                </div>
            </div>

            @if($doctors->count() > 0)
                <div class="doctors-grid">
                    @foreach($doctors as $doctor)
                        <div class="doctor-card">
                            <div class="doctor-header">
                                <div class="doctor-avatar">
                                    👨‍⚕️
                                </div>
                                <div class="doctor-name">
                                    Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}
                                </div>
                                <div class="doctor-role">
                                    {{ $doctor->role === 'specialist' ? 'Spécialiste' : 'Médecin Généraliste' }}
                                </div>
                                <div class="doctor-number">
                                    #{{ $doctor->id }}
                                </div>
                            </div>
                            
                            <div class="doctor-body">
                                <div class="contact-section">
                                    <div class="section-title">📞 Coordonnées</div>
                                    
                                    <div class="contact-item">
                                        <div class="contact-icon">📧</div>
                                        <div class="contact-info">
                                            <div class="contact-label">Email</div>
                                            <div class="contact-value">{{ $doctor->email }}</div>
                                        </div>
                                    </div>
                                    
                                    <div class="contact-item">
                                        <div class="contact-icon">📱</div>
                                        <div class="contact-info">
                                            <div class="contact-label">Téléphone</div>
                                            <div class="contact-value">{{ $doctor->phone ?? 'Non renseigné' }}</div>
                                        </div>
                                    </div>
                                    
                                    <div class="contact-item">
                                        <div class="contact-icon">👤</div>
                                        <div class="contact-info">
                                            <div class="contact-label">Genre</div>
                                            <div class="contact-value">{{ $doctor->gender === 'M' ? 'Masculin' : 'Féminin' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="doctor-actions">
                                    <a href="{{ route('secretaire.doctors.show', $doctor->id) }}" class="btn btn-info btn-sm">
                                        👁️ Voir détails
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($doctors->hasPages())
                    <div class="pagination">
                        {{ $doctors->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-icon">👨‍⚕️</div>
                    <h2 class="empty-title">Aucun médecin trouvé</h2>
                    <p class="empty-text">Il n'y a aucun médecin enregistré dans le système.</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        Retour au Dashboard
                    </a>
                </div>
            @endif
        </div>
    </main>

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