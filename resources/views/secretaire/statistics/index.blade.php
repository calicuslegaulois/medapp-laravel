<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Secrétaire</title>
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
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .stat-description {
            color: #999;
            font-size: 0.9rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            margin-bottom: 2rem;
            text-align: center;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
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
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .chart-placeholder {
            text-align: center;
            color: #666;
        }

        .chart-placeholder .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .chart-placeholder .text {
            font-size: 1.1rem;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .data-table th,
        .data-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        .data-table th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        .data-table tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .progress-bar {
            width: 100%;
            height: 20px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            margin: 1rem 0;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }

        .percentage {
            font-size: 0.9rem;
            color: #666;
            text-align: center;
            margin-top: 0.5rem;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .summary-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .summary-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .summary-label {
            color: #666;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .dashboard-header {
                flex-direction: column;
                gap: 1rem;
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
                    <p>Vue d'ensemble complète du système médical</p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    🏠 Retour au Dashboard
                </a>
            </div>
        </div>

        <!-- Statistiques Principales -->
        <div class="section-title">📈 Statistiques Générales</div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-number">{{ $stats['appointments']['total'] }}</div>
                <div class="stat-label">Total Rendez-vous</div>
                <div class="stat-description">Tous les rendez-vous enregistrés</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-number">{{ $stats['patients']['total'] }}</div>
                <div class="stat-label">Total Patients</div>
                <div class="stat-description">Patients enregistrés dans le système</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">👨‍⚕️</div>
                <div class="stat-number">{{ $stats['doctors']['total'] }}</div>
                <div class="stat-label">Total Médecins</div>
                <div class="stat-description">Médecins et spécialistes actifs</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div class="stat-number">{{ $stats['patients']['with_medical_record'] }}</div>
                <div class="stat-label">Dossiers Médicaux</div>
                <div class="stat-description">Patients avec dossier médical</div>
            </div>
        </div>

        <!-- Résumé des Rendez-vous -->
        <div class="section-title">📅 État des Rendez-vous</div>
        
        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-number">{{ $stats['appointments']['pending'] }}</div>
                <div class="summary-label">En Attente</div>
            </div>
            <div class="summary-card">
                <div class="summary-number">{{ $stats['appointments']['approved'] }}</div>
                <div class="summary-label">Approuvés</div>
            </div>
            <div class="summary-card">
                <div class="summary-number">{{ $stats['appointments']['rejected'] }}</div>
                <div class="summary-label">Rejetés</div>
            </div>
            <div class="summary-card">
                <div class="summary-number">{{ $stats['appointments']['today'] }}</div>
                <div class="summary-label">Aujourd'hui</div>
            </div>
        </div>

        <!-- Graphiques et Analyses -->
        <div class="section-title">📊 Analyses Détaillées</div>
        
        <div class="charts-grid">
            <!-- Répartition des Rendez-vous -->
            <div class="chart-card">
                <div class="chart-title">📊 Répartition des Rendez-vous</div>
                <div class="chart-container">
                    <div class="chart-placeholder">
                        <div class="icon">📊</div>
                        <div class="text">Graphique de répartition</div>
                        <div style="margin-top: 1rem;">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['appointments']['total'] > 0 ? ($stats['appointments']['pending'] / $stats['appointments']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">En attente: {{ $stats['appointments']['total'] > 0 ? round(($stats['appointments']['pending'] / $stats['appointments']['total']) * 100, 1) : 0 }}%</div>
                            
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['appointments']['total'] > 0 ? ($stats['appointments']['approved'] / $stats['appointments']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">Approuvés: {{ $stats['appointments']['total'] > 0 ? round(($stats['appointments']['approved'] / $stats['appointments']['total']) * 100, 1) : 0 }}%</div>
                            
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['appointments']['total'] > 0 ? ($stats['appointments']['rejected'] / $stats['appointments']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">Rejetés: {{ $stats['appointments']['total'] > 0 ? round(($stats['appointments']['rejected'] / $stats['appointments']['total']) * 100, 1) : 0 }}%</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Répartition des Médecins -->
            <div class="chart-card">
                <div class="chart-title">👨‍⚕️ Répartition des Médecins</div>
                <div class="chart-container">
                    <div class="chart-placeholder">
                        <div class="icon">👨‍⚕️</div>
                        <div class="text">Répartition par spécialité</div>
                        <div style="margin-top: 1rem;">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['doctors']['total'] > 0 ? ($stats['doctors']['generalists'] / $stats['doctors']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">Généralistes: {{ $stats['doctors']['total'] > 0 ? round(($stats['doctors']['generalists'] / $stats['doctors']['total']) * 100, 1) : 0 }}%</div>
                            
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['doctors']['total'] > 0 ? ($stats['doctors']['specialists'] / $stats['doctors']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">Spécialistes: {{ $stats['doctors']['total'] > 0 ? round(($stats['doctors']['specialists'] / $stats['doctors']['total']) * 100, 1) : 0 }}%</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- État des Dossiers Médicaux -->
            <div class="chart-card">
                <div class="chart-title">📋 État des Dossiers Médicaux</div>
                <div class="chart-container">
                    <div class="chart-placeholder">
                        <div class="icon">📋</div>
                        <div class="text">Répartition des dossiers</div>
                        <div style="margin-top: 1rem;">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['patients']['total'] > 0 ? ($stats['patients']['with_medical_record'] / $stats['patients']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">Avec dossier: {{ $stats['patients']['total'] > 0 ? round(($stats['patients']['with_medical_record'] / $stats['patients']['total']) * 100, 1) : 0 }}%</div>
                            
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['patients']['total'] > 0 ? ($stats['patients']['without_medical_record'] / $stats['patients']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">Sans dossier: {{ $stats['patients']['total'] > 0 ? round(($stats['patients']['without_medical_record'] / $stats['patients']['total']) * 100, 1) : 0 }}%</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activité Temporelle -->
            <div class="chart-card">
                <div class="chart-title">📈 Activité Temporelle</div>
                <div class="chart-container">
                    <div class="chart-placeholder">
                        <div class="icon">📈</div>
                        <div class="text">Activité récente</div>
                        <div style="margin-top: 1rem;">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['appointments']['total'] > 0 ? ($stats['appointments']['today'] / $stats['appointments']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">Aujourd'hui: {{ $stats['appointments']['today'] }} RDV</div>
                            
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['appointments']['total'] > 0 ? ($stats['appointments']['this_week'] / $stats['appointments']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">Cette semaine: {{ $stats['appointments']['this_week'] }} RDV</div>
                            
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $stats['appointments']['total'] > 0 ? ($stats['appointments']['this_month'] / $stats['appointments']['total']) * 100 : 0 }}%"></div>
                            </div>
                            <div class="percentage">Ce mois: {{ $stats['appointments']['this_month'] }} RDV</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau de Données -->
        <div class="section-title">📋 Données Détaillées</div>
        
        <div class="chart-card">
            <div class="chart-title">📊 Résumé Complet</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Catégorie</th>
                        <th>Total</th>
                        <th>Pourcentage</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Rendez-vous Total</td>
                        <td>{{ $stats['appointments']['total'] }}</td>
                        <td>100%</td>
                        <td><span class="status-badge status-approved">Complet</span></td>
                    </tr>
                    <tr>
                        <td>Rendez-vous En Attente</td>
                        <td>{{ $stats['appointments']['pending'] }}</td>
                        <td>{{ $stats['appointments']['total'] > 0 ? round(($stats['appointments']['pending'] / $stats['appointments']['total']) * 100, 1) : 0 }}%</td>
                        <td><span class="status-badge status-pending">En attente</span></td>
                    </tr>
                    <tr>
                        <td>Rendez-vous Approuvés</td>
                        <td>{{ $stats['appointments']['approved'] }}</td>
                        <td>{{ $stats['appointments']['total'] > 0 ? round(($stats['appointments']['approved'] / $stats['appointments']['total']) * 100, 1) : 0 }}%</td>
                        <td><span class="status-badge status-approved">Approuvé</span></td>
                    </tr>
                    <tr>
                        <td>Rendez-vous Rejetés</td>
                        <td>{{ $stats['appointments']['rejected'] }}</td>
                        <td>{{ $stats['appointments']['total'] > 0 ? round(($stats['appointments']['rejected'] / $stats['appointments']['total']) * 100, 1) : 0 }}%</td>
                        <td><span class="status-badge status-rejected">Rejeté</span></td>
                    </tr>
                    <tr>
                        <td>Patients Total</td>
                        <td>{{ $stats['patients']['total'] }}</td>
                        <td>100%</td>
                        <td><span class="status-badge status-approved">Complet</span></td>
                    </tr>
                    <tr>
                        <td>Patients avec Dossier</td>
                        <td>{{ $stats['patients']['with_medical_record'] }}</td>
                        <td>{{ $stats['patients']['total'] > 0 ? round(($stats['patients']['with_medical_record'] / $stats['patients']['total']) * 100, 1) : 0 }}%</td>
                        <td><span class="status-badge status-approved">Avec dossier</span></td>
                    </tr>
                    <tr>
                        <td>Patients sans Dossier</td>
                        <td>{{ $stats['patients']['without_medical_record'] }}</td>
                        <td>{{ $stats['patients']['total'] > 0 ? round(($stats['patients']['without_medical_record'] / $stats['patients']['total']) * 100, 1) : 0 }}%</td>
                        <td><span class="status-badge status-pending">Sans dossier</span></td>
                    </tr>
                    <tr>
                        <td>Médecins Total</td>
                        <td>{{ $stats['doctors']['total'] }}</td>
                        <td>100%</td>
                        <td><span class="status-badge status-approved">Complet</span></td>
                    </tr>
                    <tr>
                        <td>Médecins Généralistes</td>
                        <td>{{ $stats['doctors']['generalists'] }}</td>
                        <td>{{ $stats['doctors']['total'] > 0 ? round(($stats['doctors']['generalists'] / $stats['doctors']['total']) * 100, 1) : 0 }}%</td>
                        <td><span class="status-badge status-approved">Généraliste</span></td>
                    </tr>
                    <tr>
                        <td>Médecins Spécialistes</td>
                        <td>{{ $stats['doctors']['specialists'] }}</td>
                        <td>{{ $stats['doctors']['total'] > 0 ? round(($stats['doctors']['specialists'] / $stats['doctors']['total']) * 100, 1) : 0 }}%</td>
                        <td><span class="status-badge status-approved">Spécialiste</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html> 