@extends('layouts.app')

@section('title', 'Détails de l\'Hospitalisation')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-hospital me-2"></i>
                            Détails de l'Hospitalisation
                        </h4>
                        <div class="btn-group">
                            @if(auth()->user()->isMedicalProfessional() && auth()->id() === $hospitalization->doctor_id)
                                <a href="{{ route('hospitalizations.edit', $hospitalization) }}" 
                                   class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>
                                    Modifier
                                </a>
                                
                                @if($hospitalization->isAdmitted())
                                    <form action="{{ route('hospitalizations.discharge', $hospitalization) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-success"
                                                onclick="return confirm('Confirmer la sortie du patient ?')">
                                            <i class="fas fa-sign-out-alt me-2"></i>
                                            Marquer comme sorti
                                        </button>
                                    </form>
                                @endif
                                
                                <form action="{{ route('hospitalizations.destroy', $hospitalization) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette hospitalisation ?')">
                                        <i class="fas fa-trash me-2"></i>
                                        Supprimer
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-section mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-user me-2"></i>
                                    Informations du Patient
                                </h6>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar-lg me-3">
                                        <div class="avatar-title bg-primary rounded-circle">
                                            {{ substr($hospitalization->medicalRecord->patient->first_name, 0, 1) }}{{ substr($hospitalization->medicalRecord->patient->last_name, 0, 1) }}
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">{{ $hospitalization->medicalRecord->patient->full_name }}</h5>
                                        <p class="text-muted mb-0">
                                            ID: {{ $hospitalization->medicalRecord->patient->national_id }}
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Âge:</strong> {{ $hospitalization->medicalRecord->patient->age ?? 'N/A' }}</p>
                                        <p class="mb-1"><strong>Sexe:</strong> {{ $hospitalization->medicalRecord->patient->gender ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Groupe sanguin:</strong> {{ $hospitalization->medicalRecord->blood_type ?? 'N/A' }}</p>
                                        <p class="mb-1"><strong>Allergies:</strong> {{ $hospitalization->medicalRecord->allergies ?? 'Aucune' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="info-section mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-hospital me-2"></i>
                                    Détails de l'Hospitalisation
                                </h6>
                                
                                <div class="row">
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Service:</strong></p>
                                        <span class="badge bg-info fs-6">{{ $hospitalization->service_name }}</span>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Statut:</strong></p>
                                        <span class="badge bg-{{ $hospitalization->status_color }} fs-6">
                                            {{ $hospitalization->status_label }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Date d'admission:</strong></p>
                                        <span class="text-primary fw-bold">
                                            {{ $hospitalization->admission_date->format('d/m/Y') }}
                                        </span>
                                    </div>
                                    <div class="col-6">
                                        <p class="mb-1"><strong>Date de sortie:</strong></p>
                                        @if($hospitalization->discharge_date)
                                            <span class="text-success fw-bold">
                                                {{ $hospitalization->discharge_date->format('d/m/Y') }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($hospitalization->duration)
                                    <div class="mt-3">
                                        <p class="mb-1"><strong>Durée d'hospitalisation:</strong></p>
                                        <span class="badge bg-secondary fs-6">
                                            {{ $hospitalization->duration }} jour(s)
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="info-section mb-4">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-clipboard-list me-2"></i>
                            Motif d'Admission
                        </h6>
                        <div class="card bg-light">
                            <div class="card-body">
                                <p class="mb-0">{{ $hospitalization->admission_reason }}</p>
                            </div>
                        </div>
                    </div>

                    @if($hospitalization->diagnosis)
                        <div class="info-section mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-stethoscope me-2"></i>
                                Diagnostic
                            </h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <p class="mb-0">{{ $hospitalization->diagnosis }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($hospitalization->treatment_plan)
                        <div class="info-section mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-pills me-2"></i>
                                Plan de Traitement
                            </h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <p class="mb-0">{{ $hospitalization->treatment_plan }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($hospitalization->discharge_summary)
                        <div class="info-section mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-file-medical me-2"></i>
                                Résumé de Sortie
                            </h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <p class="mb-0">{{ $hospitalization->discharge_summary }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($hospitalization->notes)
                        <div class="info-section mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-notes-medical me-2"></i>
                                Notes Supplémentaires
                            </h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <p class="mb-0">{{ $hospitalization->notes }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="info-section">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-user-md me-2"></i>
                            Médecin Responsable
                        </h6>
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-3">
                                <div class="avatar-title bg-success rounded-circle">
                                    {{ substr($hospitalization->doctor->first_name, 0, 1) }}{{ substr($hospitalization->doctor->last_name, 0, 1) }}
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-1">Dr. {{ $hospitalization->doctor->first_name }} {{ $hospitalization->doctor->last_name }}</h6>
                                <p class="text-muted mb-0">{{ $hospitalization->doctor->specialty ?? 'Médecin généraliste' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-clock me-2"></i>
                        Informations Temporelles
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Admission</h6>
                                <p class="text-muted mb-0">{{ $hospitalization->admission_date->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        
                        @if($hospitalization->discharge_date)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Sortie</h6>
                                    <p class="text-muted mb-0">{{ $hospitalization->discharge_date->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        @endif
                        
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Création</h6>
                                <p class="text-muted mb-0">{{ $hospitalization->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Dernière modification</h6>
                                <p class="text-muted mb-0">{{ $hospitalization->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-actions me-2"></i>
                        Actions Rapides
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('medical-records.show', $hospitalization->medicalRecord) }}" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-folder-open me-2"></i>
                            Voir le dossier médical
                        </a>
                        
                        @if(auth()->user()->isMedicalProfessional() && auth()->id() === $hospitalization->doctor_id)
                            @if($hospitalization->isAdmitted())
                                <button type="button" 
                                        class="btn btn-outline-success"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#transferModal">
                                    <i class="fas fa-exchange-alt me-2"></i>
                                    Transférer le patient
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de transfert -->
@if(auth()->user()->isMedicalProfessional() && auth()->id() === $hospitalization->doctor_id && $hospitalization->isAdmitted())
<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transférer le patient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('hospitalizations.transfer', $hospitalization) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="new_service" class="form-label">Nouveau service</label>
                        <input type="text" name="new_service" id="new_service" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="transfer_reason" class="form-label">Raison du transfert</label>
                        <textarea name="transfer_reason" id="transfer_reason" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Confirmer le transfert</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@section('styles')
<style>
.avatar-lg {
    width: 60px;
    height: 60px;
}

.avatar-sm {
    width: 40px;
    height: 40px;
}

.avatar-title {
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: white;
}

.info-section {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 1.5rem;
}

.info-section:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
}

.timeline-marker {
    position: absolute;
    left: -35px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-content h6 {
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.timeline-content p {
    font-size: 0.8rem;
}
</style>
@endsection 