@extends('layouts.app')

@section('title', 'Programmer Rendez-vous - MediCare')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar-plus me-2"></i>
                        Programmer le Rendez-vous
                    </h4>
                </div>
                
                <div class="card-body">
                    <!-- Informations du patient -->
                    <div class="patient-info mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-user me-2"></i>
                            Informations du Patient
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nom :</strong> {{ $medicalRecordRequest->patient->first_name }} {{ $medicalRecordRequest->patient->last_name }}</p>
                                <p><strong>Email :</strong> {{ $medicalRecordRequest->patient->email }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Téléphone :</strong> {{ $medicalRecordRequest->patient->phone ?? 'Non renseigné' }}</p>
                                <p><strong>Date de naissance :</strong> {{ $medicalRecordRequest->patient->date_of_birth ? $medicalRecordRequest->patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</p>
                            </div>
                        </div>
                        
                        @if($medicalRecordRequest->notes)
                            <div class="mt-3">
                                <strong>Notes du patient :</strong>
                                <div class="alert alert-info mt-2">
                                    {{ $medicalRecordRequest->notes }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Horaires de travail -->
                    <div class="working-hours mb-4">
                        <h5 class="text-success mb-3">
                            <i class="fas fa-clock me-2"></i>
                            Horaires de Travail
                        </h5>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="time-slot morning">
                                    <h6><i class="fas fa-sun me-2"></i>Matin</h6>
                                    <p>8h00 - 12h00</p>
                                    <small class="text-muted">Créneaux de 30 min</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="time-slot lunch">
                                    <h6><i class="fas fa-utensils me-2"></i>Pause Déjeuner</h6>
                                    <p>12h00 - 14h00</p>
                                    <small class="text-muted">Fermé</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="time-slot afternoon">
                                    <h6><i class="fas fa-cloud-sun me-2"></i>Après-midi</h6>
                                    <p>14h00 - 18h00</p>
                                    <small class="text-muted">Créneaux de 30 min</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="time-slot evening">
                                    <h6><i class="fas fa-moon me-2"></i>Soirée</h6>
                                    <p>18h00 - 20h00</p>
                                    <small class="text-muted">Créneaux de 30 min</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire de programmation -->
                    <form method="POST" action="{{ route('medical-record-requests.store-appointment', $medicalRecordRequest) }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="appointment_date" class="form-label">
                                    <i class="fas fa-calendar me-2"></i>
                                    Date du rendez-vous *
                                </label>
                                <input 
                                    type="date" 
                                    class="form-control @error('appointment_date') is-invalid @enderror" 
                                    id="appointment_date" 
                                    name="appointment_date" 
                                    value="{{ old('appointment_date') }}"
                                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                    required
                                >
                                @error('appointment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Sélectionnez une date à partir de demain
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="appointment_time" class="form-label">
                                    <i class="fas fa-clock me-2"></i>
                                    Heure du rendez-vous *
                                </label>
                                <select 
                                    class="form-control @error('appointment_time') is-invalid @enderror" 
                                    id="appointment_time" 
                                    name="appointment_time" 
                                    required
                                >
                                    <option value="">Sélectionnez une heure</option>
                                    
                                    <!-- Matin : 8h00 - 12h00 (par créneaux de 30 min) -->
                                    <optgroup label="Matin (8h00 - 12h00)">
                                        <option value="08:00" {{ old('appointment_time') == '08:00' ? 'selected' : '' }}>08:00</option>
                                        <option value="08:30" {{ old('appointment_time') == '08:30' ? 'selected' : '' }}>08:30</option>
                                        <option value="09:00" {{ old('appointment_time') == '09:00' ? 'selected' : '' }}>09:00</option>
                                        <option value="09:30" {{ old('appointment_time') == '09:30' ? 'selected' : '' }}>09:30</option>
                                        <option value="10:00" {{ old('appointment_time') == '10:00' ? 'selected' : '' }}>10:00</option>
                                        <option value="10:30" {{ old('appointment_time') == '10:30' ? 'selected' : '' }}>10:30</option>
                                        <option value="11:00" {{ old('appointment_time') == '11:00' ? 'selected' : '' }}>11:00</option>
                                        <option value="11:30" {{ old('appointment_time') == '11:30' ? 'selected' : '' }}>11:30</option>
                                    </optgroup>
                                    
                                    <!-- Pause déjeuner : 12h00 - 14h00 -->
                                    <optgroup label="Pause déjeuner (12h00 - 14h00)" disabled>
                                        <option value="12:00" disabled>12:00 - Pause déjeuner</option>
                                        <option value="12:30" disabled>12:30 - Pause déjeuner</option>
                                        <option value="13:00" disabled>13:00 - Pause déjeuner</option>
                                        <option value="13:30" disabled>13:30 - Pause déjeuner</option>
                                    </optgroup>
                                    
                                    <!-- Après-midi : 14h00 - 18h00 (par créneaux de 30 min) -->
                                    <optgroup label="Après-midi (14h00 - 18h00)">
                                        <option value="14:00" {{ old('appointment_time') == '14:00' ? 'selected' : '' }}>14:00</option>
                                        <option value="14:30" {{ old('appointment_time') == '14:30' ? 'selected' : '' }}>14:30</option>
                                        <option value="15:00" {{ old('appointment_time') == '15:00' ? 'selected' : '' }}>15:00</option>
                                        <option value="15:30" {{ old('appointment_time') == '15:30' ? 'selected' : '' }}>15:30</option>
                                        <option value="16:00" {{ old('appointment_time') == '16:00' ? 'selected' : '' }}>16:00</option>
                                        <option value="16:30" {{ old('appointment_time') == '16:30' ? 'selected' : '' }}>16:30</option>
                                        <option value="17:00" {{ old('appointment_time') == '17:00' ? 'selected' : '' }}>17:00</option>
                                        <option value="17:30" {{ old('appointment_time') == '17:30' ? 'selected' : '' }}>17:30</option>
                                    </optgroup>
                                    
                                    <!-- Soirée : 18h00 - 20h00 (par créneaux de 30 min) -->
                                    <optgroup label="Soirée (18h00 - 20h00)">
                                        <option value="18:00" {{ old('appointment_time') == '18:00' ? 'selected' : '' }}>18:00</option>
                                        <option value="18:30" {{ old('appointment_time') == '18:30' ? 'selected' : '' }}>18:30</option>
                                        <option value="19:00" {{ old('appointment_time') == '19:00' ? 'selected' : '' }}>19:00</option>
                                        <option value="19:30" {{ old('appointment_time') == '19:30' ? 'selected' : '' }}>19:30</option>
                                    </optgroup>
                                </select>
                                @error('appointment_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Créneaux disponibles de 8h00 à 20h00 (pause déjeuner 12h00-14h00)
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="notes" class="form-label">
                                <i class="fas fa-comment me-2"></i>
                                Notes pour le patient (optionnel)
                            </label>
                            <textarea 
                                class="form-control @error('notes') is-invalid @enderror" 
                                id="notes" 
                                name="notes" 
                                rows="3" 
                                placeholder="Instructions spéciales, documents à apporter, préparation requise..."
                            >{{ old('notes', $medicalRecordRequest->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Ces informations seront transmises au patient
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-calendar-check me-2"></i>
                                Confirmer le Rendez-vous
                            </button>
                            
                            <a href="{{ route('medical-record-requests.assigned') }}" class="btn btn-outline-secondary">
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
                                <small>Vous êtes responsable</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-success">
                                <i class="fas fa-calendar-check fa-2x mb-2"></i>
                                <h6>Rendez-vous</h6>
                                <small>À programmer</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-info">
                                <i class="fas fa-file-medical fa-2x mb-2"></i>
                                <h6>Dossier à Créer</h6>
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

.patient-info {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 0.75rem;
    border-left: 4px solid #0d6efd;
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

.form-label {
    font-weight: 600;
    color: #495057;
}

/* Horaires de travail */
.working-hours {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 0.75rem;
    border: 1px solid #e9ecef;
}

.time-slot {
    text-align: center;
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.time-slot:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.time-slot.morning {
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    border: 2px solid #ffc107;
    color: #856404;
}

.time-slot.lunch {
    background: linear-gradient(135deg, #f8d7da, #f5c6cb);
    border: 2px solid #dc3545;
    color: #721c24;
    opacity: 0.7;
}

.time-slot.afternoon {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    border: 2px solid #17a2b8;
    color: #0c5460;
}

.time-slot.evening {
    background: linear-gradient(135deg, #e2e3e5, #d6d8db);
    border: 2px solid #6c757d;
    color: #495057;
}

.time-slot h6 {
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.time-slot p {
    margin-bottom: 0.25rem;
    font-weight: 500;
}

.time-slot small {
    font-size: 0.75rem;
}

/* Amélioration du select */
select.form-control {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
}

optgroup {
    font-weight: 600;
    color: #495057;
}

optgroup[label*="Pause"] {
    color: #dc3545;
    font-style: italic;
}
</style>
@endsection 