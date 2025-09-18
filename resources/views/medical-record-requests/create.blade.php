@extends('layouts.app')

@section('title', 'Demande de Création de Dossier Médical - MediCare')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-file-medical me-2"></i>
                        Demande de Création de Dossier Médical
                    </h4>
                </div>
                
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Information importante :</strong> 
                        Votre demande sera automatiquement assignée à un médecin généraliste disponible. 
                        Le médecin vous contactera pour programmer un rendez-vous de création de dossier médical.
                    </div>

                    <form method="POST" action="{{ route('medical-record-requests.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="notes" class="form-label">
                                <i class="fas fa-comment me-2"></i>
                                Informations complémentaires (optionnel)
                            </label>
                            <textarea 
                                class="form-control @error('notes') is-invalid @enderror" 
                                id="notes" 
                                name="notes" 
                                rows="4" 
                                placeholder="Décrivez brièvement pourquoi vous souhaitez créer un dossier médical, vos antécédents médicaux, ou toute information que vous jugez importante..."
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Ces informations aideront le médecin à mieux préparer votre rendez-vous.
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>
                                Envoyer ma Demande
                            </button>
                            
                            <a href="{{ route('medical-records.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Retour
                            </a>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer bg-light">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="text-primary">
                                <i class="fas fa-user-md fa-2x mb-2"></i>
                                <h6>Médecin Assigné</h6>
                                <small>Attribution automatique</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-success">
                                <i class="fas fa-calendar-check fa-2x mb-2"></i>
                                <h6>Rendez-vous</h6>
                                <small>Programmé par le médecin</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-info">
                                <i class="fas fa-file-medical fa-2x mb-2"></i>
                                <h6>Dossier Créé</h6>
                                <small>Lors du rendez-vous</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    border-radius: 1rem;
}

.card-header {
    border-radius: 1rem 1rem 0 0 !important;
    border-bottom: none;
}

.alert {
    border-radius: 0.75rem;
    border: none;
}

.btn {
    border-radius: 0.75rem;
    font-weight: 600;
}

.btn-lg {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

.form-control {
    border-radius: 0.75rem;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.card-footer {
    border-radius: 0 0 1rem 1rem !important;
    border-top: none;
}

.text-primary i, .text-success i, .text-info i {
    opacity: 0.8;
}
</style>
@endsection 