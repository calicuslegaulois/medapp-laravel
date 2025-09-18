<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sécurité et Permissions - Admin</title>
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

        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .permission-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            border: 1px solid #e9ecef;
        }

        .permission-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .permission-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .permission-item:last-child {
            border-bottom: none;
        }

        .permission-name {
            color: #555;
            font-size: 0.9rem;
        }

        .permission-status {
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.8rem;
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

        .security-event {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            border-left: 4px solid;
        }

        .event-success {
            border-left-color: #28a745;
        }

        .event-warning {
            border-left-color: #ffc107;
        }

        .event-danger {
            border-left-color: #dc3545;
        }

        .event-info {
            flex: 1;
        }

        .event-type {
            font-weight: bold;
            margin-bottom: 0.25rem;
        }

        .event-success .event-type {
            color: #155724;
        }

        .event-warning .event-type {
            color: #856404;
        }

        .event-danger .event-type {
            color: #721c24;
        }

        .event-details {
            color: #666;
            font-size: 0.9rem;
        }

        .event-time {
            color: #999;
            font-size: 0.8rem;
            text-align: right;
        }

        @media (max-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .permissions-grid {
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
                    <h1>🔒 Sécurité et Permissions</h1>
                    <p>Gérez la sécurité et les permissions du système</p>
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
            <!-- Paramètres de Sécurité -->
            <div class="card">
                <div class="card-title">
                    🔐 Paramètres de Sécurité
                </div>
                <form method="POST" action="{{ route('admin.security.settings.update') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="password_min_length" class="form-label">Longueur Min. Mot de Passe</label>
                            <input type="number" 
                                   id="password_min_length" 
                                   name="password_min_length" 
                                   class="form-control @error('password_min_length') is-invalid @enderror"
                                   value="{{ old('password_min_length', $securitySettings['password_min_length']) }}" 
                                   min="4" 
                                   max="20"
                                   required>
                            @error('password_min_length')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="session_timeout" class="form-label">Timeout Session (minutes)</label>
                            <input type="number" 
                                   id="session_timeout" 
                                   name="session_timeout" 
                                   class="form-control @error('session_timeout') is-invalid @enderror"
                                   value="{{ old('session_timeout', $securitySettings['session_timeout']) }}" 
                                   min="5" 
                                   max="480"
                                   required>
                            @error('session_timeout')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="max_login_attempts" class="form-label">Tentatives Max. Connexion</label>
                            <input type="number" 
                                   id="max_login_attempts" 
                                   name="max_login_attempts" 
                                   class="form-control @error('max_login_attempts') is-invalid @enderror"
                                   value="{{ old('max_login_attempts', $securitySettings['max_login_attempts']) }}" 
                                   min="1" 
                                   max="10"
                                   required>
                            @error('max_login_attempts')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="lockout_duration" class="form-label">Durée Verrouillage (minutes)</label>
                            <input type="number" 
                                   id="lockout_duration" 
                                   name="lockout_duration" 
                                   class="form-control @error('lockout_duration') is-invalid @enderror"
                                   value="{{ old('lockout_duration', $securitySettings['lockout_duration']) }}" 
                                   min="1" 
                                   max="60"
                                   required>
                            @error('lockout_duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="password_require_special" 
                                       name="password_require_special" 
                                       value="1"
                                       {{ old('password_require_special', $securitySettings['password_require_special']) ? 'checked' : '' }}>
                                <label for="password_require_special">Caractères spéciaux requis</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="password_require_numbers" 
                                       name="password_require_numbers" 
                                       value="1"
                                       {{ old('password_require_numbers', $securitySettings['password_require_numbers']) ? 'checked' : '' }}>
                                <label for="password_require_numbers">Chiffres requis</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="password_require_uppercase" 
                                       name="password_require_uppercase" 
                                       value="1"
                                       {{ old('password_require_uppercase', $securitySettings['password_require_uppercase']) ? 'checked' : '' }}>
                                <label for="password_require_uppercase">Majuscules requises</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="two_factor_auth" 
                                       name="two_factor_auth" 
                                       value="1"
                                       {{ old('two_factor_auth', $securitySettings['two_factor_auth']) ? 'checked' : '' }}>
                                <label for="two_factor_auth">Authentification à deux facteurs</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="audit_logging" 
                                       name="audit_logging" 
                                       value="1"
                                       {{ old('audit_logging', $securitySettings['audit_logging']) ? 'checked' : '' }}>
                                <label for="audit_logging">Journalisation d'audit</label>
                            </div>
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

            <!-- Événements de Sécurité -->
            <div class="card">
                <div class="card-title">
                    🚨 Événements de Sécurité
                </div>
                @foreach($recentSecurityEvents as $event)
                    <div class="security-event event-{{ $event['type'] === 'login_success' ? 'success' : ($event['type'] === 'login_failed' ? 'danger' : 'warning') }}">
                        <div class="event-info">
                            <div class="event-type">{{ $event['description'] }}</div>
                            <div class="event-details">{{ $event['user'] }} - {{ $event['ip'] }}</div>
                        </div>
                        <div class="event-time">
                            {{ $event['time']->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Permissions par Module -->
        <div class="card">
            <div class="card-title">
                🔑 Permissions par Module
            </div>
            <div class="permissions-grid">
                @foreach($permissions as $module => $modulePermissions)
                    <div class="permission-card">
                        <div class="permission-title">
                            @switch($module)
                                @case('users')
                                    👥 Utilisateurs
                                    @break
                                @case('appointments')
                                    📅 Rendez-vous
                                    @break
                                @case('medical_records')
                                    📋 Dossiers Médicaux
                                    @break
                                @case('prescriptions')
                                    💊 Ordonnances
                                    @break
                                @case('examinations')
                                    🔬 Examens
                                    @break
                            @endswitch
                        </div>
                        @foreach($modulePermissions as $permission => $enabled)
                            <div class="permission-item">
                                <span class="permission-name">{{ ucfirst($permission) }}</span>
                                <span class="permission-status {{ $enabled ? 'status-enabled' : 'status-disabled' }}">
                                    {{ $enabled ? 'Activé' : 'Désactivé' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html> 