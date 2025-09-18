@extends('layouts.app')

@section('title', 'Demandes de Création de Dossier Médical - MediCare')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-file-medical me-2"></i>
                    Demandes de Création de Dossier Médical
                </h2>
                
                <div class="d-flex gap-2">
                    <span class="badge bg-primary fs-6">
                        {{ $requests->where('status', 'pending')->count() }} en attente
                    </span>
                    <span class="badge bg-info fs-6">
                        {{ $requests->where('status', 'approved')->count() }} approuvées
                    </span>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($requests->isEmpty())
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune demande de création de dossier médical</h5>
                        <p class="text-muted">Toutes les demandes ont été traitées.</p>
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
                                        <i class="fas fa-user me-2 text-primary"></i>
                                        {{ $request->patient->first_name }} {{ $request->patient->last_name }}
                                    </h6>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-envelope me-1"></i>
                                            {{ $request->patient->email }}
                                        </small>
                                    </div>
                                    
                                    @if($request->notes)
                                        <div class="mb-3">
                                            <strong>Notes du patient :</strong>
                                            <p class="text-muted mb-0 mt-1">
                                                {{ $request->notes }}
                                            </p>
                                        </div>
                                    @endif
                                    
                                    @if($request->hasAppointment())
                                        <div class="alert alert-info mb-3">
                                            <i class="fas fa-calendar-check me-2"></i>
                                            <strong>Rendez-vous programmé :</strong><br>
                                            <small>{{ $request->appointment_date_time }}</small>
                                        </div>
                                    @endif
                                    
                                    @if($request->isPending())
                                        <div class="alert alert-warning mb-3">
                                            <i class="fas fa-clock me-2"></i>
                                            <strong>En attente de programmation de rendez-vous</strong>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="card-footer bg-transparent border-0 pt-0">
                                    <div class="d-flex flex-column gap-2">
                                        @if($request->isPending())
                                            <a href="{{ route('medical-record-requests.schedule-appointment', $request) }}" 
                                               class="btn btn-primary btn-sm w-100">
                                                <i class="fas fa-calendar-plus me-2"></i>
                                                Programmer Rendez-vous
                                            </a>
                                            
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm w-100" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#rejectModal{{ $request->id }}">
                                                <i class="fas fa-times me-2"></i>
                                                Rejeter
                                            </button>
                                        @endif
                                        
                                        @if($request->isApproved())
                                            @if(!$request->patient->medicalRecord)
                                                <a href="{{ route('medical-records.create-for-patient', $request->patient) }}" 
                                                   class="btn btn-success btn-sm w-100">
                                                    <i class="fas fa-file-medical me-2"></i>
                                                    Créer le Dossier
                                                </a>
                                            @else
                                                <div class="alert alert-info alert-sm mb-2">
                                                    <i class="fas fa-check-circle me-2"></i>
                                                    Dossier médical déjà créé
                                                </div>
                                            @endif
                                            
                                            <button type="button" 
                                                    class="btn btn-outline-success btn-sm w-100" 
                                                    onclick="markAsCompleted({{ $request->id }})">
                                                <i class="fas fa-check me-2"></i>
                                                Marquer Terminé
                                            </button>
                                        @endif
                                        
                                        <small class="text-muted text-center">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $request->request_date->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Modal de rejet -->
                        @if($request->isPending())
                            <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Rejeter la Demande</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('medical-record-requests.reject', $request) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p>Êtes-vous sûr de vouloir rejeter cette demande ?</p>
                                                <div class="mb-3">
                                                    <label for="rejection_reason" class="form-label">Motif du rejet *</label>
                                                    <textarea 
                                                        class="form-control" 
                                                        id="rejection_reason" 
                                                        name="rejection_reason" 
                                                        rows="3" 
                                                        required
                                                        placeholder="Expliquez pourquoi vous rejetez cette demande..."
                                                    ></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-danger">Rejeter</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function markAsCompleted(requestId) {
    if (confirm('Êtes-vous sûr de vouloir marquer cette demande comme terminée ?')) {
        // Créer un formulaire temporaire pour envoyer la requête
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/medical-record-requests/${requestId}/complete`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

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

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

.card-header {
    padding: 1.25rem 1.25rem 0;
}

.card-footer {
    padding: 0 1.25rem 1.25rem;
}

.modal-content {
    border-radius: 1rem;
    border: none;
}

.modal-header {
    border-bottom: 1px solid #dee2e6;
    border-radius: 1rem 1rem 0 0;
}

.modal-footer {
    border-top: 1px solid #dee2e6;
    border-radius: 0 0 1rem 1rem;
}

.alert-sm {
    padding: 0.5rem;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.alert-info {
    background-color: #d1ecf1;
    border-color: #bee5eb;
    color: #0c5460;
}
</style>
@endsection 