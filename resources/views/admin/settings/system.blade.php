<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres Système - Admin</title>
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
            max-width: 1200px;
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
            grid-template-columns: 2fr 1fr;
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .form-control {
            padding: 0.8rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #dc3545;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .form-text {
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
        }

        .checkbox-group label {
            font-size: 0.9rem;
            color: #666;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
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

        .status-enabled {
            background: #d4edda;
            color: #155724;
        }

        .status-disabled {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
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
                    <h1>⚙️ Paramètres Système</h1>
                    <p>Configuration avancée du système médical</p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    🏠 Retour au Dashboard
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
            <!-- Formulaire des Paramètres -->
            <div class="card">
                <div class="card-title">
                    ⚙️ Configuration Générale
                </div>
                <form method="POST" action="{{ route('admin.settings.system.update') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="system_name" class="form-label">Nom du Système</label>
                            <input type="text" 
                                   id="system_name" 
                                   name="system_name" 
                                   class="form-control @error('system_name') is-invalid @enderror"
                                   value="{{ old('system_name', $settings['system_name']) }}" 
                                   required>
                            @error('system_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="timezone" class="form-label">Fuseau Horaire</label>
                            <select id="timezone" 
                                    name="timezone" 
                                    class="form-control @error('timezone') is-invalid @enderror"
                                    required>
                                <option value="Europe/Paris" {{ old('timezone', $settings['timezone']) === 'Europe/Paris' ? 'selected' : '' }}>Europe/Paris</option>
                                <option value="UTC" {{ old('timezone', $settings['timezone']) === 'UTC' ? 'selected' : '' }}>UTC</option>
                                <option value="America/New_York" {{ old('timezone', $settings['timezone']) === 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                                <option value="Asia/Tokyo" {{ old('timezone', $settings['timezone']) === 'Asia/Tokyo' ? 'selected' : '' }}>Asia/Tokyo</option>
                            </select>
                            @error('timezone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="locale" class="form-label">Langue</label>
                            <select id="locale" 
                                    name="locale" 
                                    class="form-control @error('locale') is-invalid @enderror"
                                    required>
                                <option value="fr" {{ old('locale', $settings['locale']) === 'fr' ? 'selected' : '' }}>Français</option>
                                <option value="en" {{ old('locale', $settings['locale']) === 'en' ? 'selected' : '' }}>English</option>
                                <option value="es" {{ old('locale', $settings['locale']) === 'es' ? 'selected' : '' }}>Español</option>
                            </select>
                            @error('locale')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="session_lifetime" class="form-label">Durée de Session (minutes)</label>
                            <input type="number" 
                                   id="session_lifetime" 
                                   name="session_lifetime" 
                                   class="form-control @error('session_lifetime') is-invalid @enderror"
                                   value="{{ old('session_lifetime', $settings['session_lifetime']) }}" 
                                   min="5" 
                                   max="480"
                                   required>
                            @error('session_lifetime')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Entre 5 et 480 minutes</div>
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="maintenance_mode" 
                                       name="maintenance_mode" 
                                       value="1"
                                       {{ old('maintenance_mode', $settings['maintenance_mode']) ? 'checked' : '' }}>
                                <label for="maintenance_mode">Mode Maintenance</label>
                            </div>
                            <div class="form-text">Le système sera temporairement indisponible</div>
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="email_notifications" 
                                       name="email_notifications" 
                                       value="1"
                                       {{ old('email_notifications', $settings['email_notifications']) ? 'checked' : '' }}>
                                <label for="email_notifications">Notifications par Email</label>
                            </div>
                            <div class="form-text">Activer les notifications automatiques</div>
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="sms_notifications" 
                                       name="sms_notifications" 
                                       value="1"
                                       {{ old('sms_notifications', $settings['sms_notifications']) ? 'checked' : '' }}>
                                <label for="sms_notifications">Notifications par SMS</label>
                            </div>
                            <div class="form-text">Activer les notifications SMS (optionnel)</div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">
                            💾 Sauvegarder les paramètres
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-warning">
                            ❌ Annuler
                        </a>
                    </div>
                </form>
            </div>

            <!-- Informations Système -->
            <div class="card">
                <div class="card-title">
                    ℹ️ Informations Système
                </div>
                <div class="info-item">
                    <span class="info-label">Version</span>
                    <span class="info-value">{{ $settings['version'] }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Mode Debug</span>
                    <span class="info-value">
                        <span class="status-badge {{ $settings['debug_mode'] ? 'status-enabled' : 'status-disabled' }}">
                            {{ $settings['debug_mode'] ? 'Activé' : 'Désactivé' }}
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Taille Max. Fichier</span>
                    <span class="info-value">{{ $settings['max_file_size'] }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Fréquence Sauvegarde</span>
                    <span class="info-value">{{ $settings['backup_frequency'] }}</span>
                </div>
            </div>
        </div>

        <!-- Informations Base de Données -->
        <div class="card">
            <div class="card-title">
                🗄️ Base de Données
            </div>
            <div class="form-grid">
                <div class="info-item">
                    <span class="info-label">Type de Base</span>
                    <span class="info-value">{{ $databaseInfo['driver'] }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Version</span>
                    <span class="info-value">{{ $databaseInfo['version'] }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Taille</span>
                    <span class="info-value">{{ $databaseInfo['size'] }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Nombre de Tables</span>
                    <span class="info-value">{{ $databaseInfo['tables'] }}</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 