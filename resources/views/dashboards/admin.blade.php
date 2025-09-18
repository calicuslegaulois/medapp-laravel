@extends('layouts.app')

@section('title', 'Dashboard Admin - MediCare')

@section('content')
<div class="admin-dashboard">
    <!-- Arrière-plan animé -->
    <div class="animated-background">
        <div class="gradient-overlay"></div>
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
            <div class="shape shape-5"></div>
        </div>
        <div class="particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
    </div>

    <!-- Header principal -->
    <header class="dashboard-header">
        <div class="header-content">
            <div class="header-left">
                <div class="brand-section">
                    <div class="brand-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <div class="brand-text">
                        <h1>MediCare</h1>
                        <span>Administration</span>
                    </div>
                </div>
            </div>
            
            <div class="header-center">
                <div class="welcome-message">
                    <h2>Bienvenue, {{ auth()->user()->first_name }} !</h2>
                    <p>Supervisez votre empire médical</p>
                </div>
            </div>
            
            <div class="header-right">
                <div class="user-section">
                    <div class="user-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="user-info">
                        <span class="user-name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                        <span class="user-role">Administrateur</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="dashboard-main">
        <!-- Section statistiques -->
        <section class="stats-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-chart-line"></i>
                    Vue d'ensemble
                </h3>
                <p class="section-subtitle">Statistiques en temps réel de votre plateforme</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_users'] }}">0</div>
                        <div class="stat-label">Utilisateurs</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_doctors'] }}">0</div>
                        <div class="stat-label">Médecins</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+8%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon">
                        <i class="fas fa-user-injured"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_patients'] }}">0</div>
                        <div class="stat-label">Patients</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+15%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_appointments'] }}">0</div>
                        <div class="stat-label">Rendez-vous</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+22%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="500">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['pending_appointments'] }}">0</div>
                        <div class="stat-label">En attente</div>
                        <div class="stat-trend neutral">
                            <i class="fas fa-minus"></i>
                            <span>0%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="600">
                    <div class="stat-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_consultations'] }}">0</div>
                        <div class="stat-label">Consultations</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+18%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="700">
                    <div class="stat-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_examinations'] }}">0</div>
                        <div class="stat-label">Examens</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+9%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="800">
                    <div class="stat-icon">
                        <i class="fas fa-folder-medical"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_medical_records'] }}">0</div>
                        <div class="stat-label">Dossiers</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+14%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
            </div>
        </section>

        <!-- Section actions -->
        <section class="actions-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-cogs"></i>
                    Gestion du système
                </h3>
                <p class="section-subtitle">Contrôlez tous les aspects de votre plateforme</p>
            </div>
            
            <div class="actions-grid">
                <a href="{{ route('admin.users.index') }}" class="action-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="action-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <div class="action-content">
                        <h4>Gestion Utilisateurs</h4>
                        <p>Gérer les comptes et permissions</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['total_users'] }} utilisateurs</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('admin.medical-center.index') }}" class="action-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="action-icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <div class="action-content">
                        <h4>Centre Médical</h4>
                        <p>Configuration du centre</p>
                        <div class="action-stats">
                            <span class="stat-badge">Configuration</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('admin.statistics.detailed') }}" class="action-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="action-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="action-content">
                        <h4>Statistiques</h4>
                        <p>Graphiques et analyses détaillées</p>
                        <div class="action-stats">
                            <span class="stat-badge">Analytics</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('admin.settings.system') }}" class="action-card" data-aos="zoom-in" data-aos-delay="400">
                    <div class="action-icon">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                    <div class="action-content">
                        <h4>Paramètres</h4>
                        <p>Configuration avancée du système</p>
                        <div class="action-stats">
                            <span class="stat-badge">Système</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('admin.monitoring.system') }}" class="action-card" data-aos="zoom-in" data-aos-delay="500">
                    <div class="action-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <div class="action-content">
                        <h4>Surveillance</h4>
                        <p>Monitoring du système en temps réel</p>
                        <div class="action-stats">
                            <span class="stat-badge">Monitoring</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('admin.security.settings') }}" class="action-card" data-aos="zoom-in" data-aos-delay="600">
                    <div class="action-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="action-content">
                        <h4>Sécurité</h4>
                        <p>Gestion des permissions et sécurité</p>
                        <div class="action-stats">
                            <span class="stat-badge">Protection</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('admin.medical-records.index') }}" class="action-card" data-aos="zoom-in" data-aos-delay="700">
                    <div class="action-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <div class="action-content">
                        <h4>Dossiers Médicaux</h4>
                        <p>Gestion des dossiers patients</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['total_medical_records'] }} dossiers</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
            </div>
        </section>

        <!-- Section graphiques -->
        <section class="charts-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-chart-pie"></i>
                    Analyses avancées
                </h3>
                <p class="section-subtitle">Visualisez les tendances et performances</p>
            </div>
            
            <div class="charts-grid">
                <div class="chart-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="chart-header">
                        <h4>Activité récente</h4>
                        <div class="chart-actions">
                            <button class="chart-btn active">7j</button>
                            <button class="chart-btn">30j</button>
                            <button class="chart-btn">90j</button>
                        </div>
                    </div>
                    <div class="chart-content">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="chart-header">
                        <h4>Répartition des utilisateurs</h4>
                    </div>
                    <div class="chart-content">
                        <canvas id="usersChart"></canvas>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
@endsection

@section('styles')
<style>
/* Variables CSS */
:root {
    --primary: #000000;
    --secondary: #ffffff;
    --accent: #ff6b35;
    --success: #00d4aa;
    --warning: #ffa726;
    --danger: #ff4757;
    --info: #3742fa;
    --dark: #2f3542;
    --light: #f1f2f6;
    --gray-50: #f8f9fa;
    --gray-100: #e9ecef;
    --gray-200: #dee2e6;
    --gray-300: #ced4da;
    --gray-400: #adb5bd;
    --gray-500: #6c757d;
    --gray-600: #495057;
    --gray-700: #343a40;
    --gray-800: #212529;
    --gray-900: #000000;
    --white: #ffffff;
    --black: #000000;
    --shadow-sm: 0 2px 4px rgba(0,0,0,0.1);
    --shadow: 0 4px 6px rgba(0,0,0,0.1);
    --shadow-md: 0 6px 12px rgba(0,0,0,0.15);
    --shadow-lg: 0 10px 20px rgba(0,0,0,0.2);
    --shadow-xl: 0 20px 40px rgba(0,0,0,0.25);
    --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --gradient-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --gradient-nike: linear-gradient(135deg, #000000 0%, #333333 100%);
    --gradient-success: linear-gradient(135deg, #00d4aa 0%, #00b894 100%);
    --gradient-warning: linear-gradient(135deg, #ffa726 0%, #ff9800 100%);
    --gradient-danger: linear-gradient(135deg, #ff4757 0%, #ff3742 100%);
}

/* Reset et base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    line-height: 1.6;
    color: var(--gray-900);
    background: var(--white);
    overflow-x: hidden;
}

/* Dashboard principal */
.admin-dashboard {
    min-height: 100vh;
    position: relative;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

/* Arrière-plan animé */
.animated-background {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    overflow: hidden;
}

.gradient-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, rgba(0,0,0,0.02) 0%, rgba(102,126,234,0.02) 100%);
}

.floating-shapes {
    position: absolute;
    width: 100%;
    height: 100%;
}

.shape {
    position: absolute;
    border-radius: 50%;
    background: var(--gradient-primary);
    opacity: 0.1;
    animation: float 20s ease-in-out infinite;
}

.shape-1 {
    width: 100px;
    height: 100px;
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.shape-2 {
    width: 150px;
    height: 150px;
    top: 60%;
    right: 15%;
    animation-delay: 5s;
}

.shape-3 {
    width: 80px;
    height: 80px;
    bottom: 30%;
    left: 30%;
    animation-delay: 10s;
}

.shape-4 {
    width: 120px;
    height: 120px;
    top: 20%;
    right: 40%;
    animation-delay: 15s;
}

.shape-5 {
    width: 60px;
    height: 60px;
    bottom: 20%;
    right: 10%;
    animation-delay: 20s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.1; }
    50% { transform: translateY(-30px) rotate(180deg); opacity: 0.3; }
}

.particles {
    position: absolute;
    width: 100%;
    height: 100%;
}

.particle {
    position: absolute;
    width: 3px;
    height: 3px;
    background: var(--accent);
    border-radius: 50%;
    animation: particle 15s linear infinite;
}

.particle:nth-child(1) {
    top: 20%;
    left: 20%;
    animation-delay: 0s;
}

.particle:nth-child(2) {
    top: 40%;
    right: 30%;
    animation-delay: 3s;
}

.particle:nth-child(3) {
    bottom: 30%;
    left: 50%;
    animation-delay: 6s;
}

.particle:nth-child(4) {
    top: 70%;
    right: 20%;
    animation-delay: 9s;
}

.particle:nth-child(5) {
    bottom: 60%;
    left: 10%;
    animation-delay: 12s;
}

@keyframes particle {
    0% { transform: translateY(0px) scale(0); opacity: 0; }
    50% { transform: translateY(-100px) scale(1); opacity: 1; }
    100% { transform: translateY(-200px) scale(0); opacity: 0; }
}

/* Header du dashboard */
.dashboard-header {
    background: var(--gradient-nike);
    color: var(--white);
    padding: 1.5rem 0;
    position: relative;
    overflow: hidden;
}

.dashboard-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.header-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
    display: grid;
    grid-template-columns: 1fr 2fr 1fr;
    gap: 2rem;
    align-items: center;
    position: relative;
    z-index: 2;
}

.brand-section {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.brand-icon {
    width: 60px;
    height: 60px;
    background: var(--accent);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--white);
    box-shadow: var(--shadow-lg);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.brand-text h1 {
    font-size: 1.75rem;
    font-weight: 800;
    margin-bottom: 0.25rem;
}

.brand-text span {
    font-size: 0.875rem;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.welcome-message {
    text-align: center;
}

.welcome-message h2 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.welcome-message p {
    font-size: 1rem;
    opacity: 0.9;
}

.user-section {
    display: flex;
    align-items: center;
    gap: 1rem;
    justify-content: flex-end;
}

.user-avatar {
    width: 50px;
    height: 50px;
    background: var(--accent);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: var(--white);
}

.user-info {
    text-align: right;
}

.user-name {
    display: block;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.user-role {
    font-size: 0.875rem;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.logout-btn {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    border-radius: 50%;
    color: var(--white);
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logout-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: scale(1.1);
}

/* Contenu principal */
.dashboard-main {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem;
}

/* Sections */
.section-header {
    margin-bottom: 2rem;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.section-title i {
    color: var(--accent);
}

.section-subtitle {
    color: var(--gray-600);
    font-size: 1rem;
}

/* Section statistiques */
.stats-section {
    margin-bottom: 3rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.stat-card {
    background: var(--white);
    padding: 1.25rem;
    border-radius: 16px;
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid var(--gray-100);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-primary);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.stat-card:hover::before {
    transform: scaleX(1);
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: var(--gradient-primary);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: var(--white);
    margin-bottom: 0.75rem;
}

.stat-content {
    position: relative;
    z-index: 2;
}

.stat-number {
    font-size: 2rem;
    font-weight: 800;
    color: var(--gray-900);
    margin-bottom: 0.25rem;
}

.stat-label {
    color: var(--gray-600);
    font-weight: 600;
    margin-bottom: 0.75rem;
    font-size: 0.875rem;
}

.stat-trend {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.stat-trend.positive {
    color: var(--success);
}

.stat-trend.negative {
    color: var(--danger);
}

.stat-trend.neutral {
    color: var(--gray-500);
}

.stat-bg {
    position: absolute;
    top: 0;
    right: 0;
    width: 80px;
    height: 80px;
    background: var(--gradient-primary);
    opacity: 0.05;
    border-radius: 50%;
    transform: translate(25px, -25px);
}

/* Section actions */
.actions-section {
    margin-bottom: 3rem;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 1.5rem;
}

.action-card {
    background: var(--white);
    padding: 2rem;
    border-radius: 20px;
    box-shadow: var(--shadow);
    text-decoration: none;
    color: inherit;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid var(--gray-100);
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.action-card:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: var(--shadow-xl);
    color: inherit;
}

.action-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gradient-accent);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.action-card:hover::before {
    transform: scaleX(1);
}

.action-icon {
    width: 70px;
    height: 70px;
    background: var(--gradient-accent);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    color: var(--white);
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.action-card:hover .action-icon {
    transform: scale(1.1) rotate(5deg);
}

.action-content {
    flex: 1;
}

.action-content h4 {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.action-content p {
    color: var(--gray-600);
    margin-bottom: 1rem;
}

.action-stats {
    display: flex;
    gap: 0.5rem;
}

.stat-badge {
    background: var(--gray-100);
    color: var(--gray-700);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.action-arrow {
    color: var(--gray-400);
    font-size: 1.25rem;
    transition: all 0.3s ease;
}

.action-card:hover .action-arrow {
    color: var(--accent);
    transform: translateX(5px);
}

.action-bg {
    position: absolute;
    top: 0;
    right: 0;
    width: 120px;
    height: 120px;
    background: var(--gradient-accent);
    opacity: 0.05;
    border-radius: 50%;
    transform: translate(40px, -40px);
}

/* Section graphiques */
.charts-section {
    margin-bottom: 2rem;
}

.charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
    gap: 2rem;
}

.chart-card {
    background: var(--white);
    padding: 2rem;
    border-radius: 20px;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-100);
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.chart-header h4 {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gray-900);
}

.chart-actions {
    display: flex;
    gap: 0.5rem;
}

.chart-btn {
    padding: 0.5rem 1rem;
    border: 1px solid var(--gray-200);
    background: var(--white);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.875rem;
    font-weight: 600;
}

.chart-btn.active,
.chart-btn:hover {
    background: var(--accent);
    color: var(--white);
    border-color: var(--accent);
}

.chart-content {
    height: 300px;
    position: relative;
}

/* Responsive */
@media (max-width: 1200px) {
    .header-content {
        grid-template-columns: 1fr;
        gap: 1rem;
        text-align: center;
    }
    
    .user-section {
        justify-content: center;
    }
    
    .charts-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    }
}

@media (max-width: 768px) {
    .dashboard-main {
        padding: 1rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 0.75rem;
    }
    
    .actions-grid {
        grid-template-columns: 1fr;
    }
    
    .action-card {
        flex-direction: column;
        text-align: center;
    }
    
    .welcome-message h2 {
        font-size: 1.5rem;
    }
    
    .brand-text h1 {
        font-size: 1.5rem;
    }
    
    .stat-card {
        padding: 1rem;
    }
    
    .stat-number {
        font-size: 1.75rem;
    }
    
    .stat-icon {
        width: 45px;
        height: 45px;
        font-size: 1.125rem;
    }
}

@media (max-width: 480px) {
    .header-content {
        padding: 0 1rem;
    }
    
    .dashboard-main {
        padding: 0.5rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
    }
    
    .stat-card,
    .action-card,
    .chart-card {
        padding: 0.75rem;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .stat-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
}
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Animation des statistiques
function animateStats() {
    const stats = document.querySelectorAll('.stat-number');
    
    stats.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-target'));
        const duration = 2000; // 2 secondes
        const increment = target / (duration / 16); // 60 FPS
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            stat.textContent = Math.floor(current).toLocaleString();
        }, 16);
    });
}

// Intersection Observer pour les animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            if (entry.target.classList.contains('stats-grid')) {
                animateStats();
            }
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observer les éléments
document.addEventListener('DOMContentLoaded', () => {
    const animatedElements = document.querySelectorAll('.stat-card, .action-card, .chart-card');
    
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
    
    // Observer la section stats
    const statsSection = document.querySelector('.stats-grid');
    if (statsSection) {
        observer.observe(statsSection);
    }
    
    // Initialiser les graphiques
    initializeCharts();
});

// Graphiques
function initializeCharts() {
    // Graphique d'activité
    const activityCtx = document.getElementById('activityChart');
    if (activityCtx) {
        new Chart(activityCtx, {
            type: 'line',
            data: {
                labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                datasets: [{
                    label: 'Rendez-vous',
                    data: [65, 59, 80, 81, 56, 55, 40],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Consultations',
                    data: [28, 48, 40, 19, 86, 27, 90],
                    borderColor: '#ff6b35',
                    backgroundColor: 'rgba(255, 107, 53, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Graphique des utilisateurs
    const usersCtx = document.getElementById('usersChart');
    if (usersCtx) {
        new Chart(usersCtx, {
            type: 'doughnut',
            data: {
                labels: ['Patients', 'Médecins', 'Spécialistes', 'Secrétaires'],
                datasets: [{
                    data: [{{ $stats['total_patients'] }}, {{ $stats['total_doctors'] }}, 50, 25],
                    backgroundColor: [
                        '#667eea',
                        '#ff6b35',
                        '#00d4aa',
                        '#ffa726'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    }
}

// Gestion des boutons de graphique
document.addEventListener('DOMContentLoaded', () => {
    const chartBtns = document.querySelectorAll('.chart-btn');
    
    chartBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Retirer la classe active de tous les boutons
            chartBtns.forEach(b => b.classList.remove('active'));
            // Ajouter la classe active au bouton cliqué
            this.classList.add('active');
            
            // Ici vous pouvez ajouter la logique pour changer les données du graphique
        });
    });
});

// Animation des particules
const particles = document.querySelectorAll('.particle');
particles.forEach((particle, index) => {
    particle.style.animationDelay = `${index * 3}s`;
});

// Animation des formes flottantes
const shapes = document.querySelectorAll('.shape');
shapes.forEach((shape, index) => {
    shape.style.animationDelay = `${index * 4}s`;
});
</script>
@endsection 