<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dossier Médical - {{ $patient->first_name }} {{ $patient->last_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            color: #333;
            line-height: 1.6;
            background: white;
        }
        
        .print-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #333;
        }
        
        .hospital-logo {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .hospital-name {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .document-title {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .patient-info {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border: 1px solid #dee2e6;
        }
        
        .patient-name {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: #28a745;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .info-label {
            font-weight: bold;
            color: #666;
        }
        
        .info-value {
            color: #333;
        }
        
        .section {
            margin-bottom: 2rem;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #28a745;
        }
        
        .section-content {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .medical-data {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .data-item {
            text-align: center;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .data-label {
            font-weight: bold;
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        .data-value {
            font-size: 1.2rem;
            color: #333;
        }
        
        .text-content {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #dee2e6;
            min-height: 100px;
        }
        
        .footer {
            margin-top: 3rem;
            padding-top: 1rem;
            border-top: 2px solid #333;
            text-align: center;
            font-size: 0.9rem;
            color: #666;
        }
        
        .print-actions {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .print-btn {
            background: #28a745;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-left: 0.5rem;
        }
        
        .back-btn {
            background: #6c757d;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }
        
        @media print {
            .print-actions { display: none; }
            body { margin: 0; }
            .section { page-break-inside: avoid; }
        }
        
        @media screen {
            body { padding: 2rem; }
        }
    </style>
</head>
<body>
    <div class="print-actions">
        <a href="{{ route('medicare-system.show', $patient->id) }}" class="back-btn">← Retour</a>
        <button onclick="window.print()" class="print-btn">🖨️ Imprimer</button>
    </div>

    <div class="print-header">
        <div class="hospital-logo">🏥</div>
        <div class="hospital-name">Système MediCare</div>
        <div class="document-title">DOSSIER MÉDICAL</div>
        <div>Généré le {{ now()->format('d/m/Y à H:i') }}</div>
    </div>

    <div class="patient-info">
        <div class="patient-name">{{ $patient->first_name }} {{ $patient->last_name }}</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $patient->email }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Téléphone:</span>
                <span class="info-value">{{ $patient->phone ?? 'Non renseigné' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Date de naissance:</span>
                <span class="info-value">{{ $patient->date_of_birth ? $patient->date_of_birth->format('d/m/Y') : 'Non renseignée' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Genre:</span>
                <span class="info-value">{{ $patient->gender === 'M' ? 'Masculin' : 'Féminin' }}</span>
            </div>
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

    <div class="section">
        <h2 class="section-title">🩺 Données Physiques et Signes Vitaux</h2>
        <div class="section-content">
            <div class="medical-data">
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

    <div class="section">
        <h2 class="section-title">📞 Contact d'Urgence</h2>
        <div class="section-content">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Nom:</span>
                    <span class="info-value">{{ $patient->medicalRecord->emergency_contact_name ?? 'Non renseigné' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Relation:</span>
                    <span class="info-value">{{ $patient->medicalRecord->emergency_contact_relation ?? 'Non renseignée' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Téléphone:</span>
                    <span class="info-value">{{ $patient->medicalRecord->emergency_contact_phone ?? 'Non renseigné' }}</span>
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