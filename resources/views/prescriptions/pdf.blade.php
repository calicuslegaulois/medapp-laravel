<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription - MediCare</title>
    <style>
        @page {
            margin: 1.5cm;
            size: A4;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.3;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }
        
        .clinic-name {
            font-size: 20px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 3px;
        }
        
        .clinic-info {
            font-size: 10px;
            color: #666;
            line-height: 1.2;
        }
        
        .prescription-title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin: 15px 0;
            color: #2d3748;
        }
        
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .patient-info, .doctor-info {
            width: 48%;
        }
        
        .info-title {
            font-weight: bold;
            font-size: 12px;
            color: #667eea;
            margin-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 3px;
        }
        
        .info-item {
            margin-bottom: 6px;
            font-size: 10px;
        }
        
        .info-label {
            font-weight: bold;
            color: #4a5568;
        }
        
        .diagnosis-section {
            margin-bottom: 15px;
            padding: 10px;
            background: #f7fafc;
            border-left: 4px solid #667eea;
        }
        
        .diagnosis-title {
            font-weight: bold;
            font-size: 12px;
            color: #667eea;
            margin-bottom: 6px;
        }
        
        .medications-section {
            margin-bottom: 15px;
        }
        
        .medications-title {
            font-weight: bold;
            font-size: 13px;
            color: #2d3748;
            margin-bottom: 10px;
            border-bottom: 2px solid #48bb78;
            padding-bottom: 3px;
        }
        
        .medication-item {
            margin-bottom: 12px;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 3px;
            background: #f9f9f9;
        }
        
        .medication-name {
            font-weight: bold;
            font-size: 12px;
            color: #2d3748;
            margin-bottom: 6px;
        }
        
        .medication-details {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 6px;
            font-size: 9px;
        }
        
        .medication-detail {
            margin-bottom: 4px;
        }
        
        .detail-label {
            font-weight: bold;
            color: #4a5568;
        }
        
        .medication-instructions {
            margin-top: 6px;
            padding: 6px;
            background: #fff3cd;
            border-left: 3px solid #ffc107;
            font-size: 9px;
            font-style: italic;
        }
        
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
        }
        
        .signature-title {
            font-weight: bold;
            font-size: 11px;
            color: #4a5568;
            margin-bottom: 10px;
        }
        
        .signature-line {
            border-bottom: 1px solid #333;
            margin-bottom: 8px;
            height: 25px;
        }
        
        .doctor-signature {
            font-weight: bold;
            font-size: 10px;
            color: #2d3748;
        }
        
        .clinic-stamp {
            font-size: 9px;
            color: #666;
            line-height: 1.2;
        }
        
        .prescription-date {
            text-align: right;
            font-size: 10px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .notes-section {
            margin-top: 15px;
            padding: 8px;
            background: #fff3cd;
            border-left: 3px solid #ffc107;
            font-size: 10px;
            font-style: italic;
        }
        
        .treatment-plan {
            margin-bottom: 15px;
            padding: 8px;
            background: #e6fffa;
            border-left: 3px solid #38b2ac;
            font-size: 10px;
        }
        
        .page-number {
            text-align: center;
            font-size: 9px;
            color: #999;
            margin-top: 15px;
        }
        
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <!-- En-tête de l'ordonnance -->
    <div class="header">
        <div class="clinic-name">MediCare</div>
        <div class="clinic-info">
            Clinique Bellevue • Route de la Corniche Est, Cap Manuel • Dakar, Sénégal<br>
            Tél: +221 33 XXX XX XX | Email: contact@medicare.sn
        </div>
    </div>

    <div class="prescription-date">
        Date: {{ $prescription->prescription_date->format('d/m/Y') }}
    </div>

    <div class="prescription-title">
        ORDONNANCE MÉDICALE
    </div>

    <!-- Informations patient et médecin -->
    <div class="info-section">
        <div class="patient-info">
            <div class="info-title">INFORMATIONS PATIENT</div>
            <div class="info-item">
                <span class="info-label">Nom:</span> {{ $prescription->patient->first_name }} {{ $prescription->patient->last_name }}
            </div>
            <div class="info-item">
                <span class="info-label">Date de naissance:</span> {{ $prescription->patient->date_of_birth ? $prescription->patient->date_of_birth->format('d/m/Y') : 'Non spécifié' }}
            </div>
            <div class="info-item">
                <span class="info-label">Téléphone:</span> {{ $prescription->patient->phone ?? 'Non spécifié' }}
            </div>
            <div class="info-item">
                <span class="info-label">Email:</span> {{ $prescription->patient->email }}
            </div>
        </div>
        
        <div class="doctor-info">
            <div class="info-title">MÉDECIN PRESCRIPTEUR</div>
            <div class="info-item">
                <span class="info-label">Dr.</span> {{ $prescription->doctor->first_name }} {{ $prescription->doctor->last_name }}
            </div>
            <div class="info-item">
                <span class="info-label">Spécialité:</span> {{ $prescription->doctor->specialty ?? 'Généraliste' }}
            </div>
            <div class="info-item">
                <span class="info-label">N° RPPS:</span> {{ $prescription->doctor->id }}
            </div>
            <div class="info-item">
                <span class="info-label">Téléphone:</span> {{ $prescription->doctor->phone ?? 'Non spécifié' }}
            </div>
        </div>
    </div>

    <!-- Diagnostic -->
    <div class="diagnosis-section">
        <div class="diagnosis-title">DIAGNOSTIC</div>
        <div>{{ $prescription->diagnosis }}</div>
    </div>

    <!-- Plan de traitement -->
    @if($prescription->treatment_plan)
    <div class="treatment-plan">
        <div class="diagnosis-title">PLAN DE TRAITEMENT</div>
        <div>{{ $prescription->treatment_plan }}</div>
    </div>
    @endif

    <!-- Médicaments -->
    <div class="medications-section">
        <div class="medications-title">MÉDICAMENTS PRESCRITS</div>
        
        @foreach($prescription->medications as $index => $medication)
        <div class="medication-item">
            <div class="medication-name">{{ $index + 1 }}. {{ $medication->medication_name }}</div>
            
            <div class="medication-details">
                <div class="medication-detail">
                    <span class="detail-label">Dosage:</span> {{ $medication->dosage }}
                </div>
                <div class="medication-detail">
                    <span class="detail-label">Fréquence:</span> {{ $medication->frequency }}
                </div>
                <div class="medication-detail">
                    <span class="detail-label">Durée:</span> {{ $medication->duration }}
                </div>
                <div class="medication-detail">
                    <span class="detail-label">Quantité:</span> {{ $medication->quantity }} {{ $medication->unit }}
                </div>
            </div>
            
            @if($medication->instructions)
            <div class="medication-instructions">
                <strong>Instructions spéciales:</strong> {{ $medication->instructions }}
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <!-- Notes -->
    @if($prescription->notes)
    <div class="notes-section">
        <div class="diagnosis-title">NOTES ADDITIONNELLES</div>
        <div>{{ $prescription->notes }}</div>
    </div>
    @endif

    <!-- Signature -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-title">SIGNATURE DU MÉDECIN</div>
            <div class="signature-line"></div>
            <div class="doctor-signature">Dr. {{ $prescription->doctor->first_name }} {{ $prescription->doctor->last_name }}</div>
        </div>
        
        <div class="signature-box">
            <div class="signature-title">CACHET DE LA CLINIQUE</div>
            <div class="signature-line"></div>
            <div class="clinic-stamp">
                MediCare<br>
                Clinique Bellevue<br>
                Dakar, Sénégal<br>
                N° RPPS: {{ $prescription->doctor->id }}
            </div>
        </div>
    </div>

    <!-- Informations importantes -->
    <div style="margin-top: 20px; padding: 10px; background: #fff5f5; border: 1px solid #fed7d7; border-radius: 3px; font-size: 9px;">
        <strong>INFORMATIONS IMPORTANTES:</strong><br>
        • Cette ordonnance est valable pour la durée indiquée • Respectez strictement les doses et horaires prescrits<br>
        • Consultez votre médecin en cas d'effets secondaires • Conservez cette ordonnance pour vos prochaines consultations
    </div>

    <div class="page-number">
        Prescription générée le {{ now()->format('d/m/Y à H:i') }} - MediCare
    </div>
</body>
</html> 