<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Système Médical')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <!-- Styles spécifiques à la page -->
    @yield('styles')
    
    <style>
        /* Styles généraux */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }
        
        .container {
            max-width: 1200px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        
        .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        /* Animation de chargement */
        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .loading.show {
            display: flex;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Indicateur de rafraîchissement automatique */
        .auto-refresh-indicator {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(102, 126, 234, 0.9);
            color: white;
            padding: 10px 15px;
            border-radius: 25px;
            font-size: 12px;
            z-index: 1000;
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        
        .auto-refresh-indicator.hidden {
            opacity: 0;
            transform: translateY(20px);
        }
        
        /* Styles pour les tableaux */
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            font-weight: 600;
        }
        
        .table td {
            border-color: #f8f9fa;
            vertical-align: middle;
        }
        
        /* Styles pour les formulaires */
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        /* Styles pour les alertes */
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        /* Styles pour les badges */
        .badge {
            border-radius: 20px;
            font-weight: 500;
        }
        
        /* Styles pour les cartes d'action */
        .action-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .action-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .action-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .action-desc {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        /* Styles pour les statistiques */
        .stats-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .stats-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        /* Styles pour les compteurs clignotants */
        .counter-badge {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* Styles pour les sections médicales */
        .medical-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .medical-info h4 {
            color: #667eea;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        /* Styles pour les actions */
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .action-card {
                padding: 20px;
            }
            
            .action-icon {
                font-size: 2rem;
            }
            
            .action-title {
                font-size: 1.2rem;
            }
            
            .stats-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Indicateur de rafraîchissement automatique -->
    <div id="autoRefreshIndicator" class="auto-refresh-indicator">
        <i class="fas fa-sync-alt"></i> Rafraîchissement automatique dans <span id="countdown">20</span>s
    </div>
    
    <!-- Écran de chargement -->
    <div id="loadingScreen" class="loading">
        <div class="spinner"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="fas fa-heartbeat text-primary me-2"></i>
                Système Médical
            </a>
            
            @auth
                <div class="navbar-nav ms-auto">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a></li>
                            @if(Auth::user() && Auth::user()->isPatient())
                            <li><a class="dropdown-item" href="{{ route('prescriptions.patient-index') }}">
                                <i class="fas fa-prescription-bottle-medical me-2"></i>Mes ordonnances
                            </a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts spécifiques à la page -->
    @yield('scripts')
    
    <!-- Script de rafraîchissement automatique -->
    <script>
        // Configuration du rafraîchissement automatique
        const REFRESH_INTERVAL = 20000; // 20 secondes
        const INACTIVITY_THRESHOLD = 5000; // 5 secondes d'inactivité
        
        let lastActivity = Date.now();
        let refreshTimer;
        let countdownTimer;
        let countdown = 20;
        
        // Éléments DOM
        const indicator = document.getElementById('autoRefreshIndicator');
        const countdownElement = document.getElementById('countdown');
        const loadingScreen = document.getElementById('loadingScreen');
        
        // Détecter l'activité utilisateur
        function updateActivity() {
            lastActivity = Date.now();
            resetTimers();
        }
        
        // Événements pour détecter l'activité
        const activityEvents = ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart', 'click'];
        activityEvents.forEach(event => {
            document.addEventListener(event, updateActivity, true);
        });
        
        // Vérifier l'inactivité et rafraîchir
        function checkInactivity() {
            const now = Date.now();
            const timeSinceLastActivity = now - lastActivity;
            
            if (timeSinceLastActivity >= INACTIVITY_THRESHOLD) {
                // L'utilisateur est inactif, commencer le compte à rebours
                startCountdown();
            } else {
                // L'utilisateur est actif, masquer l'indicateur
                hideIndicator();
                resetTimers();
            }
        }
        
        // Démarrer le compte à rebours
        function startCountdown() {
            countdown = 20;
            showIndicator();
            
            countdownTimer = setInterval(() => {
                countdown--;
                countdownElement.textContent = countdown;
                
                if (countdown <= 0) {
                    refreshPage();
                }
            }, 1000);
        }
        
        // Afficher l'indicateur
        function showIndicator() {
            indicator.classList.remove('hidden');
        }
        
        // Masquer l'indicateur
        function hideIndicator() {
            indicator.classList.add('hidden');
        }
        
        // Réinitialiser les timers
        function resetTimers() {
            if (refreshTimer) {
                clearInterval(refreshTimer);
            }
            if (countdownTimer) {
                clearInterval(countdownTimer);
            }
            hideIndicator();
        }
        
        // Rafraîchir la page
        function refreshPage() {
            // Afficher l'écran de chargement
            loadingScreen.classList.add('show');
            
            // Rafraîchir après un court délai pour montrer l'animation
            setTimeout(() => {
                window.location.reload();
            }, 500);
        }
        
        // Démarrer la surveillance d'inactivité
        function startInactivityMonitoring() {
            refreshTimer = setInterval(checkInactivity, 1000);
        }
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Démarrer la surveillance après 5 secondes
            setTimeout(startInactivityMonitoring, 5000);
            
            // Masquer l'indicateur au départ
            hideIndicator();
        });
        
        // Empêcher le rafraîchissement sur les pages de formulaire
        const isFormPage = document.querySelector('form[method="POST"], form[method="PUT"], form[method="PATCH"]');
        if (isFormPage) {
            // Désactiver le rafraîchissement automatique sur les pages de formulaire
            clearInterval(refreshTimer);
            clearInterval(countdownTimer);
            hideIndicator();
        }
        
        // Empêcher le rafraîchissement sur les pages d'édition
        const isEditPage = window.location.pathname.includes('/edit') || 
                          window.location.pathname.includes('/create') ||
                          window.location.pathname.includes('/show');
        if (isEditPage) {
            // Désactiver le rafraîchissement automatique sur les pages de détail
            clearInterval(refreshTimer);
            clearInterval(countdownTimer);
            hideIndicator();
        }
    </script>
</body>
</html>
