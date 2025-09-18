@extends('layouts.app')

@section('title', 'Mes Rendez-vous - MediCare')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-calendar-check me-2"></i>
                    Mes Rendez-vous
                </h2>
                
                <div class="d-flex gap-2">
                    <a href="{{ route('appointments.assigned') }}" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i>
                        Rendez-vous Assignés
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        Dashboard
                    </a>
                </div>
            </div>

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

            @if($appointments->isEmpty())
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucun rendez-vous programmé</h5>
                        <p class="text-muted">Vous n'avez pas encore de rendez-vous programmés.</p>
                    </div>
                </div>
            @else
                <div class="row">
                    @foreach($appointments as $appointment)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header bg-transparent border-0 pb-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge bg-{{ $appointment->status_color }} fs-6">
                                            {{ $appointment->status_label }}
                                        </span>
                                        <small class="text-muted">
                                            {{ $appointment->appointment_date->format('d/m/Y') }}
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <h6 class="card-title mb-3">
                                        <i class="fas fa-user me-2 text-primary"></i>
                                        {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
                                    </h6>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $appointment->appointment_time->format('H:i') }}
                                        </small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-tag me-1"></i>
                                            {{ $appointment->appointment_type_label }}
                                        </small>
                                    </div>
                                    
                                    @if($appointment->notes)
                                        <div class="mb-3">
                                            <strong>Notes :</strong>
                                            <p class="text-muted mb-0 mt-1">
                                                {{ Str::limit($appointment->notes, 100) }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="card-footer bg-transparent border-0 pt-0">
                                    <div class="d-flex flex-column gap-2">
                                        <a href="{{ route('appointments.show', $appointment) }}" 
                                           class="btn btn-primary btn-sm w-100">
                                            <i class="fas fa-eye me-2"></i>
                                            Voir Détails
                                        </a>
                                        
                                        <small class="text-muted text-center">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $appointment->appointment_date->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 1rem;
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-5px);
}

.badge {
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
}

.btn {
    border-radius: 0.75rem;
    font-weight: 600;
}

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

.card-footer {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}
</style>
@endsection 