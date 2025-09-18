<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dossier Médical - {{ $patient->first_name }} {{ $patient->last_name }} - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-primary {
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            color: white;
        }

        .btn-primary:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-2px);
        }

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        .btn-info:hover {
            background: #138496;
            transform: translateY(-2px);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: bold;
            color: #555;
        }

        .info-value {
            color: #333;
            text-align: right;
        }

        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #dc3545;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        .medical-info {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .medical-info h4 {
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .medical-info p {
            color: #666;
            line-height: 1.5;
        }

        .history-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .history-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 4px solid #dc3545;
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .history-title {
            font-weight: bold;
            color: #333;
        }

        .history-date {
            color: #666;
            font-size: 0.9rem;
        }

        .history-details {
            color: #666;
            font-size: 0.9rem;
        }

        .actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            }
            
            .actions {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="dashboard-header">
                <div>
                    <h1>📋 Dossier Médical</h1>
                    <p>{{ $patient->first_name }} {{ $patient->last_name }}</p>
                </div>
                <a href="{{ route('admin.medical-records.index') }}" class="btn btn-primary">
                    ← Retour à la liste
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="content-grid">
            <!-- Informations Patient -->
            <div class="card">
                <div class="card-title">
                    👤 Informations Patient
                </div>
                <div class="info-item">
                    <span class="info-label">Nom complet</span>
                    <span class="info-value">{{ $patient->first_name }} {{ $patient->last_name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $patient->email }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Téléphone</span>
                    <span class="info-value">{{ $patient->phone ?? 'Non renseigné' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Date de naissance</span>
                    <span class="info-value">{{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Genre</span>
                    <span class="info-value">
                        @switch($patient->gender)
                            @case('M')
                                Masculin
                                @break
                            @case('F')
                                Féminin
                                @break
                            @case('Autre')
                                Autre
                                @break
                            @default
                                Non renseigné
                        @endswitch
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Date d'inscription</span>
                    <span class="info-value">{{ $patient->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="card">
                <div class="card-title">
                    📊 Statistiques
                </div>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number">{{ $userStats['total_appointments'] }}</div>
                        <div class="stat-label">Rendez-vous</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ $userStats['completed_consultations'] }}</div>
                        <div class="stat-label">Consultations</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ $userStats['total_prescriptions'] }}</div>
                        <div class="stat-label">Ordonnances</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ $userStats['total_examinations'] }}</div>
                        <div class="stat-label">Examens</div>
                    </div>
                </div>
            </div>
        </div>

        @if($patient->medicalRecord)
            <!-- Dossier Médical -->
            <div class="card">
                <div class="card-title">
                    🏥 Dossier Médical
                    <span class="status-badge status-{{ $patient->medicalRecord->status }}">
                        @switch($patient->medicalRecord->status)
                            @case('approved')
                                ✅ Approuvé
                                @break
                            @case('pending')
                                ⏳ En attente
                                @break
                            @case('rejected')
                                ❌ Rejeté
                                @break
                            @default
                                ❓ Inconnu
                        @endswitch
                    </span>
                </div>

                @if($patient->medicalRecord->blood_type)
                    <div class="medical-info">
                        <h4>🩸 Groupe Sanguin</h4>
                        <p>{{ $patient->medicalRecord->blood_type }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->allergies)
                    <div class="medical-info">
                        <h4>⚠️ Allergies</h4>
                        <p>{{ $patient->medicalRecord->allergies }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->medical_history)
                    <div class="medical-info">
                        <h4>🏥 Antécédents Médicaux</h4>
                        <p>{{ $patient->medicalRecord->medical_history }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->current_medications)
                    <div class="medical-info">
                        <h4>💊 Médicaments Actuels</h4>
                        <p>{{ $patient->medicalRecord->current_medications }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->family_history)
                    <div class="medical-info">
                        <h4>👨‍👩‍👧‍👦 Antécédents Familiaux</h4>
                        <p>{{ $patient->medicalRecord->family_history }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->surgical_history)
                    <div class="medical-info">
                        <h4>🔪 Antécédents Chirurgicaux</h4>
                        <p>{{ $patient->medicalRecord->surgical_history }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->lifestyle)
                    <div class="medical-info">
                        <h4>🏃 Mode de Vie</h4>
                        <p>{{ $patient->medicalRecord->lifestyle }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->emergency_contact_name)
                    <div class="medical-info">
                        <h4>🚨 Contact d'Urgence</h4>
                        <p><strong>{{ $patient->medicalRecord->emergency_contact_name }}</strong><br>
                        {{ $patient->medicalRecord->emergency_contact_phone }}<br>
                        {{ $patient->medicalRecord->emergency_contact_relation }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->doctor_notes)
                    <div class="medical-info">
                        <h4>📝 Notes du Médecin</h4>
                        <p>{{ $patient->medicalRecord->doctor_notes }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->height || $patient->medicalRecord->weight)
                    <div class="medical-info">
                        <h4>📏 Mesures Physiques</h4>
                        <p>
                            @if($patient->medicalRecord->height)
                                <strong>Taille:</strong> {{ $patient->medicalRecord->height }} cm<br>
                            @endif
                            @if($patient->medicalRecord->weight)
                                <strong>Poids:</strong> {{ $patient->medicalRecord->weight }} kg<br>
                            @endif
                            @if($patient->medicalRecord->bmi)
                                <strong>IMC:</strong> {{ $patient->medicalRecord->bmi }}
                            @endif
                        </p>
                    </div>
                @endif

                @if($patient->medicalRecord->blood_pressure || $patient->medicalRecord->heart_rate || $patient->medicalRecord->temperature)
                    <div class="medical-info">
                        <h4>💓 Signes Vitaux</h4>
                        <p>
                            @if($patient->medicalRecord->blood_pressure)
                                <strong>Tension artérielle:</strong> {{ $patient->medicalRecord->blood_pressure }}<br>
                            @endif
                            @if($patient->medicalRecord->heart_rate)
                                <strong>Fréquence cardiaque:</strong> {{ $patient->medicalRecord->heart_rate }} bpm<br>
                            @endif
                            @if($patient->medicalRecord->temperature)
                                <strong>Température:</strong> {{ $patient->medicalRecord->temperature }}°C<br>
                            @endif
                            @if($patient->medicalRecord->respiratory_rate)
                                <strong>Fréquence respiratoire:</strong> {{ $patient->medicalRecord->respiratory_rate }} resp/min<br>
                            @endif
                            @if($patient->medicalRecord->oxygen_saturation)
                                <strong>Saturation en O2:</strong> {{ $patient->medicalRecord->oxygen_saturation }}%
                            @endif
                        </p>
                    </div>
                @endif

                @if($patient->medicalRecord->vaccinations)
                    <div class="medical-info">
                        <h4>💉 Vaccinations</h4>
                        <p>{{ $patient->medicalRecord->vaccinations }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->profession)
                    <div class="medical-info">
                        <h4>💼 Profession</h4>
                        <p>{{ $patient->medicalRecord->profession }}</p>
                    </div>
                @endif

                @if($patient->medicalRecord->marital_status)
                    <div class="medical-info">
                        <h4>💍 État Civil</h4>
                        <p>{{ $patient->medicalRecord->marital_status }}</p>
                    </div>
                @endif

                <div class="actions">
                    <a href="{{ route('admin.medical-records.edit', $patient->id) }}" class="btn btn-warning">
                        ✏️ Modifier le dossier
                    </a>
                </div>
            </div>
        @else
            <!-- Pas de Dossier Médical -->
            <div class="card">
                <div class="card-title">
                    📝 Pas de Dossier Médical
                </div>
                <p style="color: #666; margin-bottom: 1rem;">
                    Ce patient n'a pas encore de dossier médical. Vous pouvez en créer un.
                </p>
                <div class="actions">
                    <a href="{{ route('admin.medical-records.create', $patient->id) }}" class="btn btn-success">
                        ➕ Créer un dossier médical
                    </a>
                </div>
            </div>
        @endif

        <!-- Historique des Rendez-vous -->
        @if($patient->patientAppointments->count() > 0)
            <div class="history-section">
                <div class="card-title">
                    📅 Historique des Rendez-vous
                </div>
                @foreach($patient->patientAppointments as $appointment)
                    <div class="history-item">
                        <div class="history-header">
                            <div class="history-title">
                                {{ $appointment->getTypeLabelAttribute() }} - Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}
                            </div>
                            <div class="history-date">
                                {{ $appointment->getAppointmentDateTimeAttribute()->format('d/m/Y H:i') }}
                            </div>
                        </div>
                        <div class="history-details">
                            <strong>Statut:</strong> {{ $appointment->getStatusLabelAttribute() }}
                            @if($appointment->consultation)
                                <br><strong>Consultation:</strong> {{ $appointment->consultation->getStatusLabelAttribute() }}
                            @endif
                            @if($appointment->consultation && $appointment->consultation->prescriptions->count() > 0)
                                <br><strong>Ordonnances:</strong> {{ $appointment->consultation->prescriptions->count() }}
                            @endif
                            @if($appointment->consultation && $appointment->consultation->examinations->count() > 0)
                                <br><strong>Examens:</strong> {{ $appointment->consultation->examinations->count() }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html> 