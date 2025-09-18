<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surveillance du Système - Admin</title>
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
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        .status-healthy {
            color: #28a745;
        }

        .status-warning {
            color: #ffc107;
        }

        .status-danger {
            color: #dc3545;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .activity-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }

        .activity-info {
            flex: 1;
        }

        .activity-type {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.25rem;
        }

        .activity-details {
            color: #666;
            font-size: 0.9rem;
        }

        .activity-time {
            color: #999;
            font-size: 0.8rem;
            text-align: right;
        }

        .error-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            border-left: 4px solid;
        }

        .error-warning {
            border-left-color: #ffc107;
        }

        .error-info {
            border-left-color: #17a2b8;
        }

        .error-danger {
            border-left-color: #dc3545;
        }

        .error-info-content {
            flex: 1;
        }

        .error-level {
            font-weight: bold;
            margin-bottom: 0.25rem;
        }

        .error-warning .error-level {
            color: #856404;
        }

        .error-info .error-level {
            color: #0c5460;
        }

        .error-danger .error-level {
            color: #721c24;
        }

        .error-message {
            color: #666;
            font-size: 0.9rem;
        }

        .error-time {
            color: #999;
            font-size: 0.8rem;
            text-align: right;
        }

        .performance-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .performance-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
        }

        .performance-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.25rem;
        }

        .performance-label {
            color: #666;
            font-size: 0.9rem;
        }

        .refresh-btn {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .refresh-btn:hover {
            transform: scale(1.1);
            background: #218838;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
            
            .performance-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="dashboard-header">
                <div>
                    <h1>📈 Surveillance du Système</h1>
                    <p>Monitoring et métriques de performance en temps réel</p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    🏠 Retour au Dashboard
                </a>
            </div>
        </div>

        <!-- État du Système -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number status-{{ $systemHealth['status'] === 'healthy' ? 'healthy' : ($systemHealth['status'] === 'warning' ? 'warning' : 'danger') }}">
                    {{ $systemHealth['status'] === 'healthy' ? '✅' : ($systemHealth['status'] === 'warning' ? '⚠️' : '❌') }}
                </div>
                <div class="stat-label">État du Système</div>
            </div>
            <div class="stat-card">
                <div class="stat-number status-healthy">{{ $systemHealth['uptime'] }}</div>
                <div class="stat-label">Disponibilité</div>
            </div>
            <div class="stat-card">
                <div class="stat-number status-healthy">{{ $systemHealth['response_time'] }}</div>
                <div class="stat-label">Temps de Réponse</div>
            </div>
            <div class="stat-card">
                <div class="stat-number status-healthy">{{ $systemHealth['cpu_usage'] }}</div>
                <div class="stat-label">Utilisation CPU</div>
            </div>
            <div class="stat-card">
                <div class="stat-number status-warning">{{ $systemHealth['memory_usage'] }}</div>
                <div class="stat-label">Utilisation Mémoire</div>
            </div>
            <div class="stat-card">
                <div class="stat-number status-healthy">{{ $systemHealth['disk_usage'] }}</div>
                <div class="stat-label">Utilisation Disque</div>
            </div>
        </div>

        <div class="content-grid">
            <!-- Activités Récentes -->
            <div class="card">
                <div class="card-title">
                    📝 Activités Récentes
                </div>
                @foreach($recentActivities as $activity)
                    <div class="activity-item">
                        <div class="activity-info">
                            <div class="activity-type">{{ $activity['description'] }}</div>
                            <div class="activity-details">{{ $activity['user'] }} - {{ $activity['ip'] }}</div>
                        </div>
                        <div class="activity-time">
                            {{ $activity['time']->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Logs d'Erreurs -->
            <div class="card">
                <div class="card-title">
                    ⚠️ Logs d'Erreurs
                </div>
                @foreach($errorLogs as $error)
                    <div class="error-item error-{{ $error['level'] }}">
                        <div class="error-info-content">
                            <div class="error-level">{{ ucfirst($error['level']) }}</div>
                            <div class="error-message">{{ $error['message'] }}</div>
                            @if(isset($error['user']))
                                <div class="error-message">Utilisateur: {{ $error['user'] }}</div>
                            @endif
                        </div>
                        <div class="error-time">
                            {{ $error['time']->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Métriques de Performance -->
        <div class="card">
            <div class="card-title">
                🚀 Métriques de Performance
            </div>
            <div class="performance-grid">
                <div class="performance-item">
                    <div class="performance-value">{{ $performanceMetrics['page_load_time'] }}</div>
                    <div class="performance-label">Temps de Chargement</div>
                </div>
                <div class="performance-item">
                    <div class="performance-value">{{ $performanceMetrics['database_queries'] }}</div>
                    <div class="performance-label">Requêtes DB</div>
                </div>
                <div class="performance-item">
                    <div class="performance-value">{{ $performanceMetrics['cache_hit_rate'] }}</div>
                    <div class="performance-label">Taux de Cache</div>
                </div>
                <div class="performance-item">
                    <div class="performance-value">{{ $performanceMetrics['active_sessions'] }}</div>
                    <div class="performance-label">Sessions Actives</div>
                </div>
            </div>
        </div>

        <!-- Bouton de Rafraîchissement -->
        <button class="refresh-btn" onclick="location.reload()" title="Rafraîchir les données">
            🔄
        </button>
    </div>

    <script>
        // Auto-refresh toutes les 30 secondes
        setInterval(function() {
            // Optionnel: rafraîchir automatiquement
            // location.reload();
        }, 30000);

        // Animation pour les cartes de statistiques
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Animation pour les éléments d'activité
        document.querySelectorAll('.activity-item, .error-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#e9ecef';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '#f8f9fa';
            });
        });
    </script>
</body>
</html> 