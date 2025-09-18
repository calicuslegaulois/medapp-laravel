<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Dossier Médical - {{ $patient->first_name }} {{ $patient->last_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            color: #333;
            line-height: 1.6;
            font-size: 12px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #333;
        }
        
        .hospital-logo {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .hospital-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .document-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .patient-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
        }
        
        .patient-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #28a745;
        }
        
        .info-grid {
            display: table;
            width: 100%;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-item {
            display: table-cell;
            padding: 5px 10px;
            border-bottom: 1px solid #e9ecef;
            width: 50%;
        }
        
        .info-label {
            font-weight: bold;
            color: #666;
        }
        
        .info-value {
            color: #333;
        }
        
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #28a745;
        }
        
        .section-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .medical-data {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-row {
            display: table-row;
        }
        
        .data-item {
            display: table-cell;
            text-align: center;
            padding: 10px;
            background: white;
            border: 1px solid #dee2e6;
            width: 25%;
        }
        
        .data-label {
            font-weight: bold;
            color: #666;
            margin-bottom: 5px;
            font-size: 10px;
        }
        
        .data-value {
            font-size: 12px;
            color: #333;
        }
        
        .text-content {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
            min-height: 60px;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #333;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="hospital-logo">🏥</div>
        <div class="hospital-name">Système MediCare</div>
        <div class="document-title">DOSSIER MÉDICAL</div>
        <div>Généré le {{ now()->format('d/m/Y à H:i') }}</div>
    </div>

    <div class="patient-info">
        <div class="patient-name">{{ $patient->first_name }} {{ $patient->last_name }}</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $patient->email }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Téléphone:</span>
                    <span class="info-value">{{ $patient->phone ?? 'Non renseigné' }}</span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Date de naissance:</span>
                    <span class="info-value">{{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Genre:</span>
                    <span class="info-value">{{ $patient->gender === 'M' ? 'Masculin' : 'Féminin' }}</span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-item">
                    <span class="info-label">Nationalité:</span>
                    <span class="info-value">{{ $patient->medicalRecord->nationality ?? 'Non renseignée' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Profession:</span>
                    <span class="info-value">{{ $patient->medicalRecord->profession ?? 'Non renseignée' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">🩺 Données Physiques et Signes Vitaux</h2>
        <div class="section-content">
            <div class="medical-data">
                <div class="data-row">
                    <div class="data-item">
                        <div class="data-label">Groupe sanguin</div>
                        <div class="data-value">{{ $patient->medicalRecord->blood_type ?? 'Non renseigné' }}</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Taille</div>
                        <div class="data-value">{{ $patient->medicalRecord->height ? $patient->medicalRecord->height . ' cm' : 'Non renseignée' }}</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Poids</div>
                        <div class="data-value">{{ $patient->medicalRecord->weight ? $patient->medicalRecord->weight . ' kg' : 'Non renseigné' }}</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">IMC</div>
                        <div class="data-value">{{ $patient->medicalRecord->bmi ? number_format($patient->medicalRecord->bmi, 1) : 'Non calculé' }}</div>
                    </div>
                </div>
                <div class="data-row">
                    <div class="data-item">
                        <div class="data-label">Tension artérielle</div>
                        <div class="data-value">{{ $patient->medicalRecord->blood_pressure ?? 'Non renseignée' }}</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Fréquence cardiaque</div>
                        <div class="data-value">{{ $patient->medicalRecord->heart_rate ? $patient->medicalRecord->heart_rate . ' bpm' : 'Non renseignée' }}</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Température</div>
                        <div class="data-value">{{ $patient->medicalRecord->temperature ? $patient->medicalRecord->temperature . '°C' : 'Non renseignée' }}</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Saturation O2</div>
                        <div class="data-value">{{ $patient->medicalRecord->oxygen_saturation ? $patient->medicalRecord->oxygen_saturation . '%' : 'Non renseignée' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">📞 Contact d'Urgence</h2>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-item">
                        <span class="info-label">Nom:</span>
                        <span class="info-value">{{ $patient->medicalRecord->emergency_contact_name ?? 'Non renseigné' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Relation:</span>
                        <span class="info-value">{{ $patient->medicalRecord->emergency_contact_relation ?? 'Non renseignée' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-item">
                        <span class="info-label">Téléphone:</span>
                        <span class="info-value">{{ $patient->medicalRecord->emergency_contact_phone ?? 'Non renseigné' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label"></span>
                        <span class="info-value"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">⚠️ Allergies</h2>
        <div class="section-content">
            <div class="text-content">
                {{ $patient->medicalRecord->allergies ?: 'Aucune allergie connue' }}
            </div>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">🏥 Antécédents Médicaux</h2>
        <div class="section-content">
            <div class="text-content">
                {{ $patient->medicalRecord->medical_history ?: 'Aucun antécédent médical' }}
            </div>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">🔪 Antécédents Chirurgicaux</h2>
        <div class="section-content">
            <div class="text-content">
                {{ $patient->medicalRecord->surgical_history ?: 'Aucun antécédent chirurgical' }}
            </div>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">👨‍👩‍👧‍👦 Antécédents Familiaux</h2>
        <div class="section-content">
            <div class="text-content">
                {{ $patient->medicalRecord->family_history ?: 'Aucun antécédent familial' }}
            </div>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">💊 Médicaments Actuels</h2>
        <div class="section-content">
            <div class="text-content">
                {{ $patient->medicalRecord->current_medications ?: 'Aucun médicament en cours' }}
            </div>
        </div>
    </div>

    <div class="section">
        <h2 class="section-title">💉 Vaccinations</h2>
        <div class="section-content">
            <div class="text-content">
                {{ $patient->medicalRecord->vaccinations ?: 'Aucune vaccination renseignée' }}
            </div>
        </div>
    </div>

    @if($patient->medicalRecord->doctor_notes)
    <div class="section">
        <h2 class="section-title">📝 Notes du Médecin</h2>
        <div class="section-content">
            <div class="text-content">
                {{ $patient->medicalRecord->doctor_notes }}
            </div>
        </div>
    </div>
    @endif

    <div class="footer">
        <p><strong>Système MediCare</strong> - Dossier médical généré automatiquement</p>
        <p>Ce document est confidentiel et destiné uniquement aux professionnels de santé autorisés</p>
    </div>
</body>
</html> 