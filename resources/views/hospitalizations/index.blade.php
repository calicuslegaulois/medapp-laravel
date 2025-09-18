@extends('layouts.app')

@section('title', 'Hospitalisations')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-hospital me-2"></i>
                        Liste des Hospitalisations
                    </h4>
                    @if(auth()->user()->isMedicalProfessional())
                        <a href="{{ route('hospitalizations.create', ['medicalRecord' => 1]) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>
                            Nouvelle Hospitalisation
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($hospitalizations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Patient</th>
                                        <th>Service</th>
                                        <th>Date d'admission</th>
                                        <th>Date de sortie</th>
                                        <th>Statut</th>
                                        <th>Médecin</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($hospitalizations as $hospitalization)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-3">
                                                        <div class="avatar-title bg-primary rounded-circle">
                                                            {{ substr($hospitalization->medicalRecord->patient->first_name, 0, 1) }}{{ substr($hospitalization->medicalRecord->patient->last_name, 0, 1) }}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $hospitalization->medicalRecord->patient->full_name }}</h6>
                                                        <small class="text-muted">{{ $hospitalization->medicalRecord->patient->national_id }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $hospitalization->service_name }}</span>
                                            </td>
                                            <td>
                                                <span class="text-primary fw-bold">
                                                    {{ $hospitalization->admission_date->format('d/m/Y') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($hospitalization->discharge_date)
                                                    <span class="text-success fw-bold">
                                                        {{ $hospitalization->discharge_date->format('d/m/Y') }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $hospitalization->status_color }}">
                                                    {{ $hospitalization->status_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-muted">
                                                    Dr. {{ $hospitalization->doctor->first_name }} {{ $hospitalization->doctor->last_name }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('hospitalizations.show', $hospitalization) }}" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="Voir les détails">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    @if(auth()->user()->isMedicalProfessional() && auth()->id() === $hospitalization->doctor_id)
                                                        <a href="{{ route('hospitalizations.edit', $hospitalization) }}" 
                                                           class="btn btn-sm btn-outline-warning" 
                                                           title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        
                                                        @if($hospitalization->isAdmitted())
                                                            <form action="{{ route('hospitalizations.discharge', $hospitalization) }}" 
                                                                  method="POST" 
                                                                  class="d-inline">
                                                                @csrf
                                                                <button type="submit" 
                                                                        class="btn btn-sm btn-outline-success" 
                                                                        title="Marquer comme sorti"
                                                                        onclick="return confirm('Confirmer la sortie du patient ?')">
                                                                    <i class="fas fa-sign-out-alt"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        
                                                        <form action="{{ route('hospitalizations.destroy', $hospitalization) }}" 
                                                              method="POST" 
                                                              class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-danger" 
                                                                    title="Supprimer"
                                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette hospitalisation ?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $hospitalizations->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-hospital fa-3x text-muted"></i>
                            </div>
                            <h5 class="text-muted">Aucune hospitalisation trouvée</h5>
                            <p class="text-muted">Il n'y a actuellement aucune hospitalisation enregistrée dans le système.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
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
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    
    .btn-group .btn {
        margin-right: 2px;
    }
    
    .btn-group .btn:last-child {
        margin-right: 0;
    }
</style>
@endsection 