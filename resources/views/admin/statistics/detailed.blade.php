<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques Détaillées - Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
        }

        .chart-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .detailed-stats {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        .stats-table th,
        .stats-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        .stats-table th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        .stats-table tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-completed {
            background: #cce5ff;
            color: #004085;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .status-in-progress {
            background: #fff3cd;
            color: #856404;
        }

        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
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
                    <h1>📊 Statistiques Détaillées</h1>
                    <p>Analysez les performances et l'activité du système médical</p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    🏠 Retour au Dashboard
                </a>
            </div>
        </div>

        <!-- Statistiques Générales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $generalStats['total_users'] }}</div>
                <div class="stat-label">Total Utilisateurs</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $generalStats['total_appointments'] }}</div>
                <div class="stat-label">Total Rendez-vous</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $generalStats['total_consultations'] }}</div>
                <div class="stat-label">Total Consultations</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $generalStats['total_prescriptions'] }}</div>
                <div class="stat-label">Total Ordonnances</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $generalStats['total_examinations'] }}</div>
                <div class="stat-label">Total Examens</div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="charts-grid">
            <!-- Graphique des Rendez-vous -->
            <div class="chart-card">
                <div class="chart-title">📅 Évolution des Rendez-vous (7 derniers jours)</div>
                <div class="chart-container">
                    <canvas id="appointmentsChart"></canvas>
                </div>
            </div>

            <!-- Graphique des Consultations -->
            <div class="chart-card">
                <div class="chart-title">🏥 Évolution des Consultations (7 derniers jours)</div>
                <div class="chart-container">
                    <canvas id="consultationsChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Statistiques Détaillées -->
        <div class="detailed-stats">
            <div class="section-title">👥 Répartition par Rôle</div>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th>Rôle</th>
                        <th>Nombre</th>
                        <th>Pourcentage</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>👤 Patients</td>
                        <td>{{ $roleStats['patients'] }}</td>
                        <td>{{ round(($roleStats['patients'] / $generalStats['total_users']) * 100, 1) }}%</td>
                    </tr>
                    <tr>
                        <td>👨‍⚕️ Médecins Généralistes</td>
                        <td>{{ $roleStats['doctors'] }}</td>
                        <td>{{ round(($roleStats['doctors'] / $generalStats['total_users']) * 100, 1) }}%</td>
                    </tr>
                    <tr>
                        <td>🏥 Spécialistes</td>
                        <td>{{ $roleStats['specialists'] }}</td>
                        <td>{{ round(($roleStats['specialists'] / $generalStats['total_users']) * 100, 1) }}%</td>
                    </tr>
                    <tr>
                        <td>📋 Secrétaires</td>
                        <td>{{ $roleStats['secretaries'] }}</td>
                        <td>{{ round(($roleStats['secretaries'] / $generalStats['total_users']) * 100, 1) }}%</td>
                    </tr>
                    <tr>
                        <td>🔬 Laborantins</td>
                        <td>{{ $roleStats['laborantins'] }}</td>
                        <td>{{ round(($roleStats['laborantins'] / $generalStats['total_users']) * 100, 1) }}%</td>
                    </tr>
                    <tr>
                        <td>👑 Administrateurs</td>
                        <td>{{ $roleStats['admins'] }}</td>
                        <td>{{ round(($roleStats['admins'] / $generalStats['total_users']) * 100, 1) }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="detailed-stats">
            <div class="section-title">📋 Statut des Rendez-vous</div>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th>Statut</th>
                        <th>Nombre</th>
                        <th>Pourcentage</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="status-badge status-pending">En attente</span></td>
                        <td>{{ $appointmentStats['pending'] }}</td>
                        <td>{{ $generalStats['total_appointments'] > 0 ? round(($appointmentStats['pending'] / $generalStats['total_appointments']) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="status-badge status-approved">Approuvé</span></td>
                        <td>{{ $appointmentStats['approved'] }}</td>
                        <td>{{ $generalStats['total_appointments'] > 0 ? round(($appointmentStats['approved'] / $generalStats['total_appointments']) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="status-badge status-completed">Terminé</span></td>
                        <td>{{ $appointmentStats['completed'] }}</td>
                        <td>{{ $generalStats['total_appointments'] > 0 ? round(($appointmentStats['completed'] / $generalStats['total_appointments']) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="status-badge status-cancelled">Annulé</span></td>
                        <td>{{ $appointmentStats['cancelled'] }}</td>
                        <td>{{ $generalStats['total_appointments'] > 0 ? round(($appointmentStats['cancelled'] / $generalStats['total_appointments']) * 100, 1) : 0 }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="detailed-stats">
            <div class="section-title">🏥 Statut des Consultations</div>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th>Statut</th>
                        <th>Nombre</th>
                        <th>Pourcentage</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="status-badge status-in-progress">En cours</span></td>
                        <td>{{ $consultationStats['in_progress'] }}</td>
                        <td>{{ $generalStats['total_consultations'] > 0 ? round(($consultationStats['in_progress'] / $generalStats['total_consultations']) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="status-badge status-completed">Terminée</span></td>
                        <td>{{ $consultationStats['completed'] }}</td>
                        <td>{{ $generalStats['total_consultations'] > 0 ? round(($consultationStats['completed'] / $generalStats['total_consultations']) * 100, 1) : 0 }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="detailed-stats">
            <div class="section-title">🔬 Statut des Examens</div>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th>Statut</th>
                        <th>Nombre</th>
                        <th>Pourcentage</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="status-badge status-pending">En attente</span></td>
                        <td>{{ $examinationStats['pending'] }}</td>
                        <td>{{ $generalStats['total_examinations'] > 0 ? round(($examinationStats['pending'] / $generalStats['total_examinations']) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="status-badge status-in-progress">En cours</span></td>
                        <td>{{ $examinationStats['in_progress'] }}</td>
                        <td>{{ $generalStats['total_examinations'] > 0 ? round(($examinationStats['in_progress'] / $generalStats['total_examinations']) * 100, 1) : 0 }}%</td>
                    </tr>
                    <tr>
                        <td><span class="status-badge status-completed">Terminé</span></td>
                        <td>{{ $examinationStats['completed'] }}</td>
                        <td>{{ $generalStats['total_examinations'] > 0 ? round(($examinationStats['completed'] / $generalStats['total_examinations']) * 100, 1) : 0 }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Données pour les graphiques
        const chartData = @json($last7Days);
        
        // Graphique des rendez-vous
        const appointmentsCtx = document.getElementById('appointmentsChart').getContext('2d');
        new Chart(appointmentsCtx, {
            type: 'line',
            data: {
                labels: chartData.map(item => item.date),
                datasets: [{
                    label: 'Rendez-vous',
                    data: chartData.map(item => item.appointments),
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Graphique des consultations
        const consultationsCtx = document.getElementById('consultationsChart').getContext('2d');
        new Chart(consultationsCtx, {
            type: 'bar',
            data: {
                labels: chartData.map(item => item.date),
                datasets: [{
                    label: 'Consultations',
                    data: chartData.map(item => item.consultations),
                    backgroundColor: '#28a745',
                    borderColor: '#28a745',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html> 