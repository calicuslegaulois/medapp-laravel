@extends('layouts.app')

@section('title', 'Détails du Rendez-vous - MediCare')

@section('content')
<div class="appointment-details-page">
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="header-content">
                <div class="back-button">
                    <a href="{{ route('dashboard') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Retour au Dashboard
                    </a>
                </div>
                <div class="page-title">
                    <h1>Détails du Rendez-vous</h1>
                    <p>Informations complètes de votre consultation</p>
                </div>
            </div>
        </div>

        <!-- Informations principales -->
        <div class="appointment-card">
            <div class="appointment-header">
                <div class="appointment-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="appointment-info">
                    <h2>Rendez-vous avec Dr. {{ $appointment->doctor->last_name }}</h2>
                    <div class="appointment-meta">
                        <span class="meta-item">
                            <i class="fas fa-calendar"></i>
                            {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-clock"></i>
                            {{ $appointment->appointment_time }}
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-user-md"></i>
                            {{ $appointment->doctor->specialty ?? 'Médecin généraliste' }}
                        </span>
                    </div>
                </div>
                <div class="appointment-status">
                    <span class="status-badge {{ $appointment->status }}">
                        {{ ucfirst($appointment->status) }}
                    </span>
                </div>
            </div>

            <div class="appointment-content">
                <!-- Informations du médecin -->
                <div class="info-section">
                    <h3><i class="fas fa-user-md"></i> Informations du Médecin</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Nom complet:</label>
                            <span>Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}</span>
                        </div>
                        <div class="info-item">
                            <label>Spécialité:</label>
                            <span>{{ $appointment->doctor->specialty ?? 'Médecin généraliste' }}</span>
                        </div>
                        <div class="info-item">
                            <label>Email:</label>
                            <span>{{ $appointment->doctor->email }}</span>
                        </div>
                        <div class="info-item">
                            <label>Téléphone:</label>
                            <span>{{ $appointment->doctor->phone ?? 'Non renseigné' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Notes du rendez-vous -->
                @if($appointment->notes)
                <div class="info-section">
                    <h3><i class="fas fa-sticky-note"></i> Notes du Rendez-vous</h3>
                    <div class="notes-content">
                        {{ $appointment->notes }}
                    </div>
                </div>
                @endif

                <!-- Raison de rejet -->
                @if($appointment->status === 'rejected' && $appointment->rejection_reason)
                <div class="info-section">
                    <h3><i class="fas fa-times-circle"></i> Raison du Rejet</h3>
                    <div class="rejection-reason">
                        {{ $appointment->rejection_reason }}
                    </div>
                </div>
                @endif

                <!-- Consultation associée -->
                @if($appointment->consultation)
                <div class="info-section">
                    <h3><i class="fas fa-stethoscope"></i> Consultation</h3>
                    <div class="consultation-info">
                        <div class="consultation-status">
                            <span class="status-badge {{ $appointment->consultation->status }}">
                                {{ ucfirst($appointment->consultation->status) }}
                            </span>
                        </div>
                        
                        @if($appointment->consultation->symptoms)
                        <div class="consultation-detail">
                            <label>Symptômes:</label>
                            <p>{{ $appointment->consultation->symptoms }}</p>
                        </div>
                        @endif

                        @if($appointment->consultation->diagnosis)
                        <div class="consultation-detail">
                            <label>Diagnostic:</label>
                            <p>{{ $appointment->consultation->diagnosis }}</p>
                        </div>
                        @endif

                        @if($appointment->consultation->treatment_plan)
                        <div class="consultation-detail">
                            <label>Plan de traitement:</label>
                            <p>{{ $appointment->consultation->treatment_plan }}</p>
                        </div>
                        @endif

                        @if($appointment->consultation->notes)
                        <div class="consultation-detail">
                            <label>Notes du médecin:</label>
                            <p>{{ $appointment->consultation->notes }}</p>
                        </div>
                        @endif

                        <!-- Examens associés -->
                        @if($appointment->consultation->examinations->count() > 0)
                        <div class="consultation-detail">
                            <label>Examens prescrits:</label>
                            <div class="examinations-list">
                                @foreach($appointment->consultation->examinations as $examination)
                                <div class="examination-item">
                                    <span class="examination-name">{{ $examination->examination_type }}</span>
                                    <span class="examination-status {{ $examination->status }}">
                                        {{ ucfirst($examination->status) }}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Prescriptions associées -->
                        @if($appointment->consultation->prescriptions->count() > 0)
                        <div class="consultation-detail">
                            <label>Prescriptions:</label>
                            <div class="prescriptions-list">
                                @foreach($appointment->consultation->prescriptions as $prescription)
                                <div class="prescription-item">
                                    <span class="prescription-date">{{ $prescription->created_at->format('d/m/Y') }}</span>
                                    <span class="prescription-status {{ $prescription->status }}">
                                        {{ ucfirst($prescription->status) }}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="appointment-actions">
                @if($appointment->status === 'pending')
                <form action="{{ route('appointments.cancel', $appointment) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?')">
                        <i class="fas fa-times"></i>
                        Annuler le Rendez-vous
                    </button>
                </form>
                @endif

                @if($appointment->consultation)
                <a href="{{ route('consultations.patient-show', $appointment->consultation) }}" class="btn btn-primary">
                    <i class="fas fa-eye"></i>
                    Voir la Consultation
                </a>
                @endif

                <a href="{{ route('appointments.my-appointments') }}" class="btn btn-secondary">
                    <i class="fas fa-list"></i>
                    Mes Rendez-vous
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.appointment-details-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    padding: 2rem 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

.page-header {
    margin-bottom: 2rem;
}

.header-content {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.back-button {
    flex-shrink: 0;
}

.btn-back {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    background: var(--white);
    color: var(--gray-700);
    text-decoration: none;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    font-weight: 600;
}

.btn-back:hover {
    background: var(--gray-50);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    color: var(--gray-700);
}

.page-title h1 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.page-title p {
    color: var(--gray-600);
    font-size: 1.1rem;
}

.appointment-card {
    background: var(--white);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    border: 1px solid var(--gray-100);
}

.appointment-header {
    background: linear-gradient(135deg, #00d4aa 0%, #00b894 100%);
    color: var(--white);
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.appointment-icon {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    flex-shrink: 0;
}

.appointment-info {
    flex: 1;
}

.appointment-info h2 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.appointment-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    opacity: 0.9;
}

.appointment-status {
    flex-shrink: 0;
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-badge.approved {
    background: var(--success);
    color: var(--white);
}

.status-badge.pending {
    background: var(--warning);
    color: var(--white);
}

.status-badge.rejected {
    background: var(--danger);
    color: var(--white);
}

.status-badge.cancelled {
    background: var(--gray-500);
    color: var(--white);
}

.status-badge.completed {
    background: var(--info);
    color: var(--white);
}

.status-badge.in_progress {
    background: var(--accent);
    color: var(--white);
}

.appointment-content {
    padding: 2rem;
}

.info-section {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--gray-100);
}

.info-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.info-section h3 {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 1.5rem;
}

.info-section h3 i {
    color: var(--primary);
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.info-item label {
    font-weight: 600;
    color: var(--gray-700);
    font-size: 0.9rem;
}

.info-item span {
    color: var(--gray-900);
    font-size: 1rem;
}

.notes-content,
.rejection-reason {
    background: var(--gray-50);
    padding: 1rem;
    border-radius: 12px;
    color: var(--gray-800);
    line-height: 1.6;
}

.rejection-reason {
    background: rgba(255, 71, 87, 0.1);
    border-left: 4px solid var(--danger);
}

.consultation-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.consultation-status {
    margin-bottom: 1rem;
}

.consultation-detail {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.consultation-detail label {
    font-weight: 600;
    color: var(--gray-700);
    font-size: 0.9rem;
}

.consultation-detail p {
    color: var(--gray-800);
    line-height: 1.6;
    margin: 0;
}

.examinations-list,
.prescriptions-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.examination-item,
.prescription-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem;
    background: var(--gray-50);
    border-radius: 8px;
}

.examination-name,
.prescription-date {
    font-weight: 600;
    color: var(--gray-800);
}

.examination-status,
.prescription-status {
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.examination-status.pending,
.prescription-status.active {
    background: var(--warning);
    color: var(--white);
}

.examination-status.completed,
.prescription-status.completed {
    background: var(--success);
    color: var(--white);
}

.appointment-actions {
    padding: 2rem;
    background: var(--gray-50);
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
}

.btn-primary {
    background: var(--primary);
    color: var(--white);
}

.btn-primary:hover {
    background: var(--accent);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    color: var(--white);
}

.btn-secondary {
    background: var(--gray-200);
    color: var(--gray-700);
}

.btn-secondary:hover {
    background: var(--gray-300);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    color: var(--gray-700);
}

.btn-danger {
    background: var(--danger);
    color: var(--white);
}

.btn-danger:hover {
    background: #e74c3c;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    color: var(--white);
}

@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .appointment-header {
        flex-direction: column;
        text-align: center;
    }
    
    .appointment-meta {
        justify-content: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .appointment-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection 