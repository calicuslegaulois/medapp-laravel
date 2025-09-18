@extends('layouts.app')

@section('title', 'Modifier l\'Hospitalisation')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Modifier l'Hospitalisation
                    </h4>
                    <p class="text-muted mb-0">
                        Patient: <strong>{{ $hospitalization->medicalRecord->patient->full_name }}</strong>
                    </p>
                </div>
                <div class="card-body">
                    <form action="{{ route('hospitalizations.update', $hospitalization) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="service_name" class="form-label">
                                        <i class="fas fa-stethoscope me-2"></i>
                                        Service *
                                    </label>
                                    <select name="service_name" id="service_name" class="form-select @error('service_name') is-invalid @enderror" required>
                                        <option value="">Sélectionner un service</option>
                                        <option value="Chirurgie générale" {{ old('service_name', $hospitalization->service_name) == 'Chirurgie générale' ? 'selected' : '' }}>Chirurgie générale</option>
                                        <option value="Chirurgie cardiaque" {{ old('service_name', $hospitalization->service_name) == 'Chirurgie cardiaque' ? 'selected' : '' }}>Chirurgie cardiaque</option>
                                        <option value="Gynécologie" {{ old('service_name', $hospitalization->service_name) == 'Gynécologie' ? 'selected' : '' }}>Gynécologie</option>
                                        <option value="Obstétrique" {{ old('service_name', $hospitalization->service_name) == 'Obstétrique' ? 'selected' : '' }}>Obstétrique</option>
                                        <option value="Cardiologie" {{ old('service_name', $hospitalization->service_name) == 'Cardiologie' ? 'selected' : '' }}>Cardiologie</option>
                                        <option value="Pneumologie" {{ old('service_name', $hospitalization->service_name) == 'Pneumologie' ? 'selected' : '' }}>Pneumologie</option>
                                        <option value="Gastro-entérologie" {{ old('service_name', $hospitalization->service_name) == 'Gastro-entérologie' ? 'selected' : '' }}>Gastro-entérologie</option>
                                        <option value="Néphrologie" {{ old('service_name', $hospitalization->service_name) == 'Néphrologie' ? 'selected' : '' }}>Néphrologie</option>
                                        <option value="Neurologie" {{ old('service_name', $hospitalization->service_name) == 'Neurologie' ? 'selected' : '' }}>Neurologie</option>
                                        <option value="Psychiatrie" {{ old('service_name', $hospitalization->service_name) == 'Psychiatrie' ? 'selected' : '' }}>Psychiatrie</option>
                                        <option value="Pédiatrie" {{ old('service_name', $hospitalization->service_name) == 'Pédiatrie' ? 'selected' : '' }}>Pédiatrie</option>
                                        <option value="Urgences" {{ old('service_name', $hospitalization->service_name) == 'Urgences' ? 'selected' : '' }}>Urgences</option>
                                        <option value="Réanimation" {{ old('service_name', $hospitalization->service_name) == 'Réanimation' ? 'selected' : '' }}>Réanimation</option>
                                        <option value="Autre" {{ old('service_name', $hospitalization->service_name) == 'Autre' ? 'selected' : '' }}>Autre</option>
                                    </select>
                                    @error('service_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Statut *
                                    </label>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="admitted" {{ old('status', $hospitalization->status) == 'admitted' ? 'selected' : '' }}>Hospitalisé</option>
                                        <option value="discharged" {{ old('status', $hospitalization->status) == 'discharged' ? 'selected' : '' }}>Sorti</option>
                                        <option value="transferred" {{ old('status', $hospitalization->status) == 'transferred' ? 'selected' : '' }}>Transféré</option>
                                        <option value="deceased" {{ old('status', $hospitalization->status) == 'deceased' ? 'selected' : '' }}>Décédé</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="admission_date" class="form-label">
                                        <i class="fas fa-calendar-plus me-2"></i>
                                        Date d'admission *
                                    </label>
                                    <input type="date" 
                                           name="admission_date" 
                                           id="admission_date" 
                                           class="form-control @error('admission_date') is-invalid @enderror" 
                                           value="{{ old('admission_date', $hospitalization->admission_date->format('Y-m-d')) }}" 
                                           required>
                                    @error('admission_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="discharge_date" class="form-label">
                                        <i class="fas fa-calendar-minus me-2"></i>
                                        Date de sortie
                                    </label>
                                    <input type="date" 
                                           name="discharge_date" 
                                           id="discharge_date" 
                                           class="form-control @error('discharge_date') is-invalid @enderror" 
                                           value="{{ old('discharge_date', $hospitalization->discharge_date ? $hospitalization->discharge_date->format('Y-m-d') : '') }}">
                                    @error('discharge_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="admission_reason" class="form-label">
                                <i class="fas fa-clipboard-list me-2"></i>
                                Motif d'admission *
                            </label>
                            <textarea name="admission_reason" 
                                      id="admission_reason" 
                                      class="form-control @error('admission_reason') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Décrivez le motif de l'hospitalisation..." 
                                      required>{{ old('admission_reason', $hospitalization->admission_reason) }}</textarea>
                            @error('admission_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="diagnosis" class="form-label">
                                <i class="fas fa-stethoscope me-2"></i>
                                Diagnostic
                            </label>
                            <textarea name="diagnosis" 
                                      id="diagnosis" 
                                      class="form-control @error('diagnosis') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Diagnostic établi...">{{ old('diagnosis', $hospitalization->diagnosis) }}</textarea>
                            @error('diagnosis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="treatment_plan" class="form-label">
                                <i class="fas fa-pills me-2"></i>
                                Plan de traitement
                            </label>
                            <textarea name="treatment_plan" 
                                      id="treatment_plan" 
                                      class="form-control @error('treatment_plan') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Plan de traitement prévu...">{{ old('treatment_plan', $hospitalization->treatment_plan) }}</textarea>
                            @error('treatment_plan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="discharge_summary" class="form-label">
                                <i class="fas fa-file-medical me-2"></i>
                                Résumé de sortie
                            </label>
                            <textarea name="discharge_summary" 
                                      id="discharge_summary" 
                                      class="form-control @error('discharge_summary') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Résumé de la sortie...">{{ old('discharge_summary', $hospitalization->discharge_summary) }}</textarea>
                            @error('discharge_summary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-notes-medical me-2"></i>
                                Notes supplémentaires
                            </label>
                            <textarea name="notes" 
                                      id="notes" 
                                      class="form-control @error('notes') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Notes, observations, recommandations...">{{ old('notes', $hospitalization->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('hospitalizations.show', $hospitalization) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>
                                Retour aux détails
                            </a>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validation de la date de sortie
    const admissionDate = document.getElementById('admission_date');
    const dischargeDate = document.getElementById('discharge_date');
    
    admissionDate.addEventListener('change', function() {
        dischargeDate.min = this.value;
        if (dischargeDate.value && dischargeDate.value < this.value) {
            dischargeDate.value = '';
        }
    });
    
    // Validation du statut et de la date de sortie
    const status = document.getElementById('status');
    
    function toggleDischargeDate() {
        if (status.value === 'discharged' || status.value === 'transferred') {
            dischargeDate.required = true;
            dischargeDate.disabled = false;
        } else {
            dischargeDate.required = false;
            dischargeDate.disabled = false;
        }
    }
    
    status.addEventListener('change', toggleDischargeDate);
    toggleDischargeDate(); // Initialisation
});
</script>
@endsection 