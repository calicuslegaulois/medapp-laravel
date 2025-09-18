@extends('layouts.app')

@section('title', 'Dashboard Médecin - MediCare')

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
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="brand-text">
                        <h1>MediCare</h1>
                        <span>Médecin Généraliste</span>
                    </div>
                </div>
            </div>
            
            <div class="header-center">
                <div class="welcome-message">
                    <h2>Bienvenue, Dr. {{ auth()->user()->first_name }} !</h2>
                    <p>Gérez vos patients et consultations</p>
                </div>
            </div>
            
            <div class="header-right">
                <div class="notifications-section">
                    <div class="notifications-icon" id="notifications-toggle">
                        <i class="fas fa-bell"></i>
                        @if($unreadNotificationsCount > 0)
                            <span class="notifications-badge">{{ $unreadNotificationsCount }}</span>
                        @endif
                    </div>
                    
                    <!-- Dropdown des notifications -->
                    <div class="notifications-dropdown" id="notifications-dropdown">
                        <div class="notifications-header">
                            <h6>Notifications récentes</h6>
                            @if($unreadNotificationsCount > 0)
                                <a href="{{ route('doctor.notifications.index') }}" class="view-all-link">
                                    Voir tout ({{ $unreadNotificationsCount }})
                                </a>
                            @endif
                        </div>
                        
                        <div class="notifications-list">
                            @forelse($recentNotifications as $notification)
                                <div class="notification-item {{ $notification->isRead() ? 'read' : 'unread' }}">
                                    <div class="notification-icon">
                                        {!! $notification->icon !!}
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title">{{ $notification->title }}</div>
                                        <div class="notification-message">{{ Str::limit($notification->message, 50) }}</div>
                                        <div class="notification-time">{{ $notification->created_at->diffForHumans() }}</div>
                                    </div>
                                    @if($notification->action_url)
                                        <div class="notification-actions">
                                            <a href="{{ route('doctor.notifications.read-and-redirect', $notification) }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye me-1"></i>
                                                Voir
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="no-notifications">
                                    <i class="fas fa-bell-slash"></i>
                                    <p>Aucune notification</p>
                                </div>
                            @endforelse
                        </div>
                        
                        <div class="notifications-footer">
                            <a href="{{ route('doctor.notifications.index') }}" class="btn btn-primary btn-sm w-100">
                                <i class="fas fa-bell me-2"></i>
                                Voir toutes les notifications
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="user-section">
                    <div class="user-avatar">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="user-info">
                        <span class="user-name">Dr. {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                        <span class="user-role">Médecin Généraliste</span>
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
                <p class="section-subtitle">Statistiques de votre activité médicale</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['today_appointments'] }}">0</div>
                        <div class="stat-label">Rendez-vous Aujourd'hui</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>Priorité</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['pending_appointments'] }}">0</div>
                        <div class="stat-label">En Attente</div>
                        <div class="stat-trend neutral">
                            <i class="fas fa-minus"></i>
                            <span>À traiter</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_patients'] }}">0</div>
                        <div class="stat-label">Mes Patients</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+5%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_consultations'] }}">0</div>
                        <div class="stat-label">Consultations</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="500">
                    <div class="stat-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['pending_examinations'] }}">0</div>
                        <div class="stat-label">Examens en Attente</div>
                        <div class="stat-trend neutral">
                            <i class="fas fa-minus"></i>
                            <span>À suivre</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="600">
                    <div class="stat-icon">
                        <i class="fas fa-folder-medical"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['assigned_medical_records'] }}">0</div>
                        <div class="stat-label">Dossiers à Examiner</div>
                        <div class="stat-trend neutral">
                            <i class="fas fa-minus"></i>
                            <span>En attente</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="700">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['completed_examinations'] }}">0</div>
                        <div class="stat-label">Examens Terminés</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+8%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
                
                <div class="stat-card" data-aos="fade-up" data-aos-delay="800">
                    <div class="stat-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number" data-target="{{ $stats['total_prescriptions'] ?? 0 }}">0</div>
                        <div class="stat-label">Prescriptions</div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+15%</span>
                        </div>
                    </div>
                    <div class="stat-bg"></div>
                </div>
            </div>
        </section>

        <!-- Section rendez-vous d'aujourd'hui -->
        @if($stats['today_appointments'] > 0)
        <section class="today-appointments-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-calendar-day"></i>
                    Rendez-vous d'Aujourd'hui
                </h3>
                <p class="section-subtitle">Vos consultations programmées pour aujourd'hui</p>
            </div>
            
            <div class="appointments-grid">
                @foreach($todayAppointments as $appointment)
                <div class="appointment-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="appointment-header">
                        <div class="appointment-time">
                            <div class="time">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</div>
                            <div class="date">{{ $appointment->appointment_date->format('d/m/Y') }}</div>
                        </div>
                        <div class="appointment-status">
                            <span class="status-badge status-pending">En attente</span>
                        </div>
                    </div>
                    <div class="appointment-content">
                        <div class="patient-info">
                            <div class="patient-avatar">
                                {{ strtoupper(substr($appointment->patient->first_name, 0, 1) . substr($appointment->patient->last_name, 0, 1)) }}
                            </div>
                            <div class="patient-details">
                                <h4>{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</h4>
                                <p>{{ $appointment->type_label }}</p>
                            </div>
                        </div>
                        @if($appointment->reason)
                        <div class="appointment-reason">
                            <strong>Raison :</strong> {{ $appointment->reason }}
                        </div>
                        @endif
                        <div class="appointment-actions">
                            <a href="{{ route('appointments.review', $appointment->id) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i> Voir détails
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @else
        <section class="today-appointments-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-check-circle"></i>
                    Excellent Travail !
                </h3>
                <p class="section-subtitle">Tous vos rendez-vous d'aujourd'hui ont été traités</p>
            </div>
            <div class="success-message">
                <div class="success-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <h4>Félicitations !</h4>
                <p>Vous avez terminé tous vos rendez-vous pour aujourd'hui. Vous pouvez consulter vos consultations terminées ou gérer vos autres tâches.</p>
            </div>
        </section>
        @endif

        <!-- Section actions -->
        <section class="actions-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-cogs"></i>
                    Gestion Médicale
                </h3>
                <p class="section-subtitle">Accédez à toutes vos fonctionnalités médicales</p>
            </div>
            
            <div class="actions-grid">
                <a href="{{ route('appointments.assigned') }}" class="action-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="action-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="action-content">
                        <h4>Mes Rendez-vous</h4>
                        <p>Gérer mes rendez-vous assignés</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['pending_appointments'] }} en attente</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('appointments.doctor-appointments') }}" class="action-card" data-aos="zoom-in" data-aos-delay="150">
                    <div class="action-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="action-content">
                        <h4>Tous mes Rendez-vous</h4>
                        <p>Voir tous mes rendez-vous programmés</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['total_appointments'] }} total</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('my-patients.index') }}" class="action-card" data-aos="zoom-in" data-aos-delay="250">
                    <div class="action-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="action-content">
                        <h4>Mes Patients</h4>
                        <p>Gérer ma liste de patients</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['total_patients'] }} patients</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('consultations.index') }}" class="action-card" data-aos="zoom-in" data-aos-delay="350">
                    <div class="action-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="action-content">
                        <h4>Mes Consultations</h4>
                        <p>Gérer mes consultations</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['total_consultations'] }} consultations</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('examinations.doctor-index') }}" class="action-card" data-aos="zoom-in" data-aos-delay="450">
                    <div class="action-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <div class="action-content">
                        <h4>Mes Examens</h4>
                        <p>Suivre mes examens demandés</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['pending_examinations'] }} en attente</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('medical-records.assigned') }}" class="action-card" data-aos="zoom-in" data-aos-delay="550">
                    <div class="action-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <div class="action-content">
                        <h4>Dossiers Médicaux</h4>
                        <p>Examiner les dossiers patients</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['assigned_medical_records'] }} à examiner</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('prescriptions.index') }}" class="action-card" data-aos="zoom-in" data-aos-delay="650">
                    <div class="action-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="action-content">
                        <h4>Mes Prescriptions</h4>
                        <p>Gérer mes prescriptions</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['total_prescriptions'] ?? 0 }} prescriptions</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('medical-record-requests.assigned') }}" class="action-card" data-aos="zoom-in" data-aos-delay="650">
                    <div class="action-icon">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    <div class="action-content">
                        <h4>Demandes de Création</h4>
                        <p>Gérer les demandes de création de dossier médical</p>
                        <div class="action-stats">
                            <span class="stat-badge">Demandes</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('medicare-system.index') }}" class="action-card" data-aos="zoom-in" data-aos-delay="700">
                    <div class="action-icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <div class="action-content">
                        <h4>Système MediCare</h4>
                        <p>Accès à tous les dossiers</p>
                        <div class="action-stats">
                            <span class="stat-badge">Système complet</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('consultations.completed') }}" class="action-card" data-aos="zoom-in" data-aos-delay="800">
                    <div class="action-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="action-content">
                        <h4>Consultations Terminées</h4>
                        <p>Historique des consultations</p>
                        <div class="action-stats">
                            <span class="stat-badge">Historique</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('examinations.completed') }}" class="action-card" data-aos="zoom-in" data-aos-delay="900">
                    <div class="action-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="action-content">
                        <h4>Résultats d'Examens</h4>
                        <p>Consulter les résultats</p>
                        <div class="action-stats">
                            <span class="stat-badge">{{ $stats['completed_examinations'] }} terminés</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
                
                <a href="{{ route('modification-requests.doctor-index') }}" class="action-card" data-aos="zoom-in" data-aos-delay="1000">
                    <div class="action-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="action-content">
                        <h4>Demandes de Modification</h4>
                        <p>Traiter les demandes patients</p>
                        <div class="action-stats">
                            <span class="stat-badge">Demandes</span>
                        </div>
                    </div>
                    <div class="action-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="action-bg"></div>
                </a>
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

/* Section rendez-vous d'aujourd'hui */
.today-appointments-section {
    margin-bottom: 3rem;
}

.appointments-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 1.5rem;
}

.appointment-card {
    background: var(--white);
            padding: 1.5rem;
    border-radius: 16px;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-100);
            transition: all 0.3s ease;
        }
        
.appointment-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.appointment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--gray-100);
        }
        
        .appointment-time {
            text-align: center;
        }
        
        .time {
            font-size: 1.5rem;
    font-weight: 700;
    color: var(--accent);
            margin-bottom: 0.25rem;
        }
        
        .date {
    font-size: 0.875rem;
    color: var(--gray-500);
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-pending {
    background: var(--gradient-warning);
    color: var(--white);
}

.appointment-content {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.patient-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.patient-avatar {
    width: 50px;
    height: 50px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-weight: 600;
    font-size: 1.125rem;
}

.patient-details h4 {
    font-weight: 600;
    color: var(--gray-900);
            margin-bottom: 0.25rem;
        }

.patient-details p {
    color: var(--gray-600);
    font-size: 0.875rem;
        }
        
        .appointment-reason {
    background: var(--gray-50);
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid var(--accent);
    font-size: 0.875rem;
    color: var(--gray-700);
        }
        
        .appointment-actions {
    display: flex;
    justify-content: flex-end;
}

.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
            text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
            transition: all 0.3s ease;
    font-size: 0.875rem;
}

.btn-primary {
    background: var(--gradient-primary);
    color: var(--white);
    box-shadow: var(--shadow-sm);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    color: var(--white);
}

/* Message de succès */
.success-message {
    text-align: center;
    padding: 3rem;
    background: var(--gradient-success);
    border-radius: 20px;
    color: var(--white);
}

.success-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.9;
}

.success-message h4 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.success-message p {
    font-size: 1.125rem;
    opacity: 0.9;
    line-height: 1.6;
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

/* Notifications */
.notifications-section {
    position: relative;
    margin-right: 1rem;
}

.notifications-icon {
    position: relative;
    width: 50px;
    height: 50px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: var(--white);
    cursor: pointer;
    box-shadow: var(--shadow-sm);
    transition: all 0.3s ease;
}

.notifications-icon:hover {
    transform: scale(1.05);
    box-shadow: var(--shadow-md);
}

.notifications-badge {
    position: absolute;
    top: 0;
    right: 0;
    background: var(--danger);
    color: var(--white);
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.notifications-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    width: 350px;
    background: var(--white);
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    z-index: 1000;
    display: none;
    flex-direction: column;
    overflow: hidden;
    transform-origin: top right;
    transition: all 0.3s ease;
    border: 1px solid var(--gray-100);
}

.notifications-dropdown.active {
    display: flex;
}

.notifications-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--gray-100);
}

.notifications-header h6 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--gray-900);
}

.view-all-link {
    font-size: 0.875rem;
    color: var(--info);
    text-decoration: none;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.view-all-link:hover {
    background: var(--light);
    color: var(--info);
}

.notifications-list {
    flex-grow: 1;
    overflow-y: auto;
    padding: 0.5rem 1.5rem;
}

.notification-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid var(--gray-100);
    cursor: pointer;
    transition: all 0.3s ease;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item.read {
    background: var(--gray-50);
}

.notification-item.unread {
    background: var(--white);
}

.notification-item:hover {
    background: var(--light);
}

.notification-icon {
    width: 40px;
    height: 40px;
    background: var(--gradient-primary);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.125rem;
    color: var(--white);
}

.notification-content {
    flex: 1;
}

.notification-title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 0.25rem;
}

.notification-message {
    font-size: 0.875rem;
    color: var(--gray-600);
    margin-bottom: 0.25rem;
}

.notification-time {
    font-size: 0.75rem;
    color: var(--gray-500);
}

.notification-actions {
    display: flex;
    gap: 0.5rem;
}

.notification-actions .btn-sm {
    padding: 0.4rem 0.8rem;
    font-size: 0.75rem;
}

.no-notifications {
    text-align: center;
    padding: 2rem;
    color: var(--gray-500);
}

.no-notifications i {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.notifications-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--gray-100);
}

.notifications-footer .btn-sm {
    padding: 0.75rem 1.5rem;
    font-size: 0.875rem;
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
    
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    }
    
    .appointments-grid {
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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
    
    .appointments-grid {
        grid-template-columns: 1fr;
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
    .appointment-card {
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
<script>
// Gestion des notifications
document.addEventListener('DOMContentLoaded', function() {
    const notificationsToggle = document.getElementById('notifications-toggle');
    const notificationsDropdown = document.getElementById('notifications-dropdown');
    
    // Ouvrir/fermer le dropdown des notifications
    notificationsToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        notificationsDropdown.classList.toggle('active');
    });
    
    // Fermer le dropdown en cliquant ailleurs
    document.addEventListener('click', function(e) {
        if (!notificationsToggle.contains(e.target) && !notificationsDropdown.contains(e.target)) {
            notificationsDropdown.classList.remove('active');
        }
    });
    
    // Fermer le dropdown avec la touche Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            notificationsDropdown.classList.remove('active');
        }
    });
    
    // Actualiser automatiquement le compteur de notifications toutes les 30 secondes
    setInterval(function() {
        fetch('{{ route("doctor.notifications.unread-count") }}')
            .then(response => response.json())
            .then(data => {
                const badge = document.querySelector('.notifications-badge');
                if (data.count > 0) {
                    if (badge) {
                        badge.textContent = data.count;
                    } else {
                        // Créer le badge s'il n'existe pas
                        const newBadge = document.createElement('span');
                        newBadge.className = 'notifications-badge';
                        newBadge.textContent = data.count;
                        notificationsToggle.appendChild(newBadge);
                    }
                } else {
                    if (badge) {
                        badge.remove();
                    }
                }
            })
            .catch(error => console.error('Erreur lors de la récupération du compteur:', error));
    }, 30000);
});

// Animation des statistiques
function animateStats() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    statNumbers.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-target'));
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            stat.textContent = Math.floor(current);
        }, 16);
    });
}

// Lancer l'animation quand la page est chargée
document.addEventListener('DOMContentLoaded', function() {
    animateStats();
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