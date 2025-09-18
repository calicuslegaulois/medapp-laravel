@extends('layouts.app')

@section('title', 'Mes Demandes de Dossier Médical - MediCare')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-file-medical me-2"></i>
                    Mes Demandes de Dossier Médical
                </h2>
                
                @if(!auth()->user()->medicalRecord)
                    <a href="{{ route('medical-record-requests.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        Nouvelle Demande
                    </a>
                @endif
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

            @if($requests->isEmpty())
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune demande de dossier médical</h5>
                        <p class="text-muted mb-4">
                            @if(!auth()->user()->medicalRecord)
                                Vous n'avez pas encore de dossier médical. Créez votre première demande !
                            @else
                                Vous avez déjà un dossier médical actif.
                            @endif
                        </p>
                        
                        @if(!auth()->user()->medicalRecord)
                            <a href="{{ route('medical-record-requests.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                Créer ma Première Demande
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="row">
                    @foreach($requests as $request)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-header bg-transparent border-0 pb-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge bg-{{ $request->status_color }} fs-6">
                                            {{ $request->status_label }}
                                        </span>
                                        <small class="text-muted">
                                            {{ $request->request_date->format('d/m/Y') }}
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <h6 class="card-title mb-3">
                                        <i class="fas fa-user-md me-2 text-primary"></i>
                                        Dr. {{ $request->assignedDoctor->first_name }} {{ $request->assignedDoctor->last_name }}
                                    </h6>
                                    
                                    @if($request->notes)
                                        <p class="card-text text-muted mb-3">
                                            <i class="fas fa-comment me-2"></i>
                                            {{ Str::limit($request->notes, 100) }}
                                        </p>
                                    @endif
                                    
                                    @if($request->hasAppointment())
                                        <div class="alert alert-info mb-3">
                                            <i class="fas fa-calendar-check me-2"></i>
                                            <strong>Rendez-vous programmé :</strong><br>
                                            <small>{{ $request->appointment_date_time }}</small>
                                        </div>
                                    @endif
                                    
                                    @if($request->isRejected())
                                        <div class="alert alert-danger mb-3">
                                            <i class="fas fa-times-circle me-2"></i>
                                            <strong>Motif du rejet :</strong><br>
                                            <small>{{ $request->rejection_reason }}</small>
                                        </div>
                                    @endif
                                    
                                    @if($request->isCompleted())
                                        <div class="alert alert-success mb-3">
                                            <i class="fas fa-check-circle me-2"></i>
                                            <strong>Dossier créé le :</strong><br>
                                            <small>{{ $request->completed_at->format('d/m/Y H:i') }}</small>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="card-footer bg-transparent border-0 pt-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $request->request_date->diffForHumans() }}
                                        </small>
                                        
                                        @if($request->isPending())
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-hourglass-half me-1"></i>
                                                En attente de réponse
                                            </span>
                                        @endif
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
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
}

.alert {
    border-radius: 0.75rem;
    border: none;
    font-size: 0.875rem;
}

.btn {
    border-radius: 0.75rem;
    font-weight: 600;
}

.card-header {
    padding: 1.25rem 1.25rem 0;
}

.card-footer {
    padding: 0 1.25rem 1.25rem;
}
</style>
@endsection 