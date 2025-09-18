<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Système MediCare - Tous les Patients</title>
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
        
        .search-section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .search-input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
        }
        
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
        
        .patient-details {
            margin-bottom: 1.5rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .detail-label {
            font-weight: bold;
            color: #666;
        }
        
        .detail-value {
            color: #333;
        }
        
        .patient-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .btn-action {
            flex: 1;
            padding: 0.75rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .btn-view {
            background: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
            color: white;
        }
        
        .btn-view:hover {
            background: {{ auth()->user()->role === 'specialist' ? '#5a32a3' : '#218838' }};
            transform: translateY(-2px);
        }
        
        .btn-edit {
            background: #ffc107;
            color: #333;
        }
        
        .btn-edit:hover {
            background: #e0a800;
            transform: translateY(-2px);
        }
        
        .btn-pdf {
            background: #dc3545;
            color: white;
        }
        
        .btn-pdf:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        
        .btn-print {
            background: #17a2b8;
            color: white;
        }
        
        .btn-print:hover {
            background: #138496;
            transform: translateY(-2px);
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
        
        .stats-bar {
            background: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-around;
            align-items: center;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: {{ auth()->user()->role === 'specialist' ? '#6f42c1' : '#28a745' }};
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    🏥 Système MediCare - {{ auth()->user()->role === 'specialist' ? 'Spécialiste' : 'Médecin Généraliste' }}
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
                <h1 class="page-title">🏥 Système MediCare</h1>
                <p class="page-subtitle">
                    Accès à tous les dossiers médicaux des patients de la plateforme
                </p>
            </div>

            <!-- Barre de statistiques -->
            <div class="stats-bar">
                <div class="stat-item">
                    <div class="stat-number">{{ $patients->count() }}</div>
                    <div class="stat-label">Patients avec dossiers approuvés</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $patients->where('gender', 'M')->count() }}</div>
                    <div class="stat-label">Hommes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $patients->where('gender', 'F')->count() }}</div>
                    <div class="stat-label">Femmes</div>
                </div>
            </div>

            <!-- Barre de recherche -->
            <div class="search-section">
                <input type="text" id="searchInput" class="search-input" placeholder="🔍 Rechercher un patient par nom, email ou téléphone..." onkeyup="filterPatients()">
            </div>

            @if($patients->count() > 0)
                <div class="patients-grid" id="patientsGrid">
                    @foreach($patients as $patient)
                        <div class="patient-card" data-name="{{ strtolower($patient->first_name . ' ' . $patient->last_name) }}" data-email="{{ strtolower($patient->email) }}" data-phone="{{ $patient->phone ?? '' }}">
                            <div class="patient-header">
                                <div class="patient-avatar">
                                    {{ $patient->gender === 'M' ? '👨' : '👩' }}
                                </div>
                                <div class="patient-name">
                                    {{ $patient->first_name }} {{ $patient->last_name }}
                                </div>
                                <div class="patient-info">
                                    {{ $patient->email }}
                                </div>
                            </div>
                            
                            <div class="patient-body">
                                <div class="patient-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Date de naissance:</span>
                                        <span class="detail-value">{{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Téléphone:</span>
                                        <span class="detail-value">{{ $patient->phone ?? 'Non renseigné' }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Groupe sanguin:</span>
                                        <span class="detail-value">{{ $patient->medicalRecord->blood_type ?? 'Non renseigné' }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Dossier créé:</span>
                                        <span class="detail-value">{{ $patient->medicalRecord->created_at->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                                
                                <div class="patient-actions">
                                    <a href="{{ route('medicare-system.show', $patient->id) }}" class="btn-action btn-view">
                                        👁️ Voir
                                    </a>
                                    <a href="{{ route('medicare-system.edit', $patient->id) }}" class="btn-action btn-edit">
                                        ✏️ Modifier
                                    </a>
                                    <a href="{{ route('medicare-system.pdf', $patient->id) }}" class="btn-action btn-pdf">
                                        📄 PDF
                                    </a>
                                    <a href="{{ route('medicare-system.print', $patient->id) }}" class="btn-action btn-print">
                                        🖨️ Imprimer
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">🏥</div>
                    <h2 class="empty-title">Aucun patient trouvé</h2>
                    <p class="empty-text">
                        Aucun patient avec un dossier médical approuvé n'est disponible pour le moment.
                    </p>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        Retour au Dashboard
                    </a>
                </div>
            @endif
        </div>
    </main>

    <script>
        function filterPatients() {
            const searchInput = document.getElementById('searchInput');
            const searchTerm = searchInput.value.toLowerCase();
            const patientCards = document.querySelectorAll('.patient-card');
            
            patientCards.forEach(card => {
                const name = card.getAttribute('data-name');
                const email = card.getAttribute('data-email');
                const phone = card.getAttribute('data-phone');
                
                if (name.includes(searchTerm) || email.includes(searchTerm) || phone.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html> 