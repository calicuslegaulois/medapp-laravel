<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Utilisateur - Admin</title>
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
            max-width: 800px;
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

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .form-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 2rem;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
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

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
        }

        .special-rules {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .special-rules h4 {
            color: #856404;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .special-rules ul {
            color: #856404;
            margin-left: 1.5rem;
        }

        .special-rules li {
            margin-bottom: 0.25rem;
        }

        .required-field {
            color: #dc3545;
        }

        @media (max-width: 768px) {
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
                    <h1>➕ Créer un Utilisateur</h1>
                    <p>Ajoutez un nouvel utilisateur au système</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-primary">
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

        <div class="form-card">
            <div class="form-title">
                ➕ Créer un Nouvel Utilisateur
            </div>

            <div class="special-rules">
                <h4>ℹ️ Règles de Création</h4>
                <ul>
                    <li>Les <strong>patients</strong> sont <strong>toujours actifs par défaut</strong></li>
                    <li>Les <strong>mots de passe</strong> doivent contenir au moins <strong>6 caractères</strong></li>
                    <li>La <strong>spécialité</strong> est requise pour les médecins et spécialistes</li>
                    <li>L'<strong>email</strong> doit être unique dans le système</li>
                </ul>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name" class="form-label">
                            Prénom <span class="required-field">*</span>
                        </label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               class="form-control @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name') }}" 
                               required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="last_name" class="form-label">
                            Nom <span class="required-field">*</span>
                        </label>
                        <input type="text" 
                               id="last_name" 
                               name="last_name" 
                               class="form-control @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name') }}" 
                               required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            Email <span class="required-field">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" 
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Téléphone</label>
                        <input type="text" 
                               id="phone" 
                               name="phone" 
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="date_of_birth" class="form-label">Date de naissance</label>
                        <input type="date" 
                               id="date_of_birth" 
                               name="date_of_birth" 
                               class="form-control @error('date_of_birth') is-invalid @enderror"
                               value="{{ old('date_of_birth') }}">
                        @error('date_of_birth')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="gender" class="form-label">Genre</label>
                        <select id="gender" 
                                name="gender" 
                                class="form-control @error('gender') is-invalid @enderror">
                            <option value="">Sélectionner...</option>
                            <option value="M" {{ old('gender') === 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('gender') === 'F' ? 'selected' : '' }}>Féminin</option>
                            <option value="Autre" {{ old('gender') === 'Autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="role" class="form-label">
                            Rôle <span class="required-field">*</span>
                        </label>
                        <select id="role" 
                                name="role" 
                                class="form-control @error('role') is-invalid @enderror"
                                required>
                            <option value="">Sélectionner un rôle...</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>👑 Administrateur</option>
                            <option value="doctor" {{ old('role') === 'doctor' ? 'selected' : '' }}>👨‍⚕️ Médecin Généraliste</option>
                            <option value="specialist" {{ old('role') === 'specialist' ? 'selected' : '' }}>🏥 Spécialiste</option>
                            <option value="patient" {{ old('role') === 'patient' ? 'selected' : '' }}>👤 Patient</option>
                            <option value="secretaire" {{ old('role') === 'secretaire' ? 'selected' : '' }}>📋 Secrétaire</option>
                            <option value="laborantin" {{ old('role') === 'laborantin' ? 'selected' : '' }}>🔬 Laborantin</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" id="specialty-group" style="display: none;">
                        <label for="specialty" class="form-label">
                            Spécialité <span class="required-field">*</span>
                        </label>
                        <select id="specialty" 
                                name="specialty" 
                                class="form-control @error('specialty') is-invalid @enderror">
                            <option value="">Sélectionner une spécialité...</option>
                            <option value="generaliste" {{ old('specialty') === 'generaliste' ? 'selected' : '' }}>Médecin Généraliste</option>
                            <option value="cardiologue" {{ old('specialty') === 'cardiologue' ? 'selected' : '' }}>Cardiologue</option>
                            <option value="pediatre" {{ old('specialty') === 'pediatre' ? 'selected' : '' }}>Pédiatre</option>
                            <option value="dermatologue" {{ old('specialty') === 'dermatologue' ? 'selected' : '' }}>Dermatologue</option>
                            <option value="gynecologue" {{ old('specialty') === 'gynecologue' ? 'selected' : '' }}>Gynécologue</option>
                            <option value="ophtalmologue" {{ old('specialty') === 'ophtalmologue' ? 'selected' : '' }}>Ophtalmologue</option>
                            <option value="psychiatre" {{ old('specialty') === 'psychiatre' ? 'selected' : '' }}>Psychiatre</option>
                            <option value="dentiste" {{ old('specialty') === 'dentiste' ? 'selected' : '' }}>Dentiste</option>
                            <option value="neurologue" {{ old('specialty') === 'neurologue' ? 'selected' : '' }}>Neurologue</option>
                            <option value="orthopediste" {{ old('specialty') === 'orthopediste' ? 'selected' : '' }}>Orthopédiste</option>
                            <option value="endocrinologue" {{ old('specialty') === 'endocrinologue' ? 'selected' : '' }}>Endocrinologue</option>
                            <option value="urologue" {{ old('specialty') === 'urologue' ? 'selected' : '' }}>Urologue</option>
                            <option value="nephrologue" {{ old('specialty') === 'nephrologue' ? 'selected' : '' }}>Néphrologue</option>
                            <option value="hepato_gastro" {{ old('specialty') === 'hepato_gastro' ? 'selected' : '' }}>Hépato-Gastroentérologue</option>
                            <option value="rhumatologue" {{ old('specialty') === 'rhumatologue' ? 'selected' : '' }}>Rhumatologue</option>
                            <option value="orl" {{ old('specialty') === 'orl' ? 'selected' : '' }}>ORL</option>
                            <option value="oncologue" {{ old('specialty') === 'oncologue' ? 'selected' : '' }}>Oncologue</option>
                            <option value="chirurgien" {{ old('specialty') === 'chirurgien' ? 'selected' : '' }}>Chirurgien</option>
                            <option value="anesthesiste" {{ old('specialty') === 'anesthesiste' ? 'selected' : '' }}>Anesthésiste</option>
                            <option value="allergologue" {{ old('specialty') === 'allergologue' ? 'selected' : '' }}>Allergologue</option>
                            <option value="infectiologue" {{ old('specialty') === 'infectiologue' ? 'selected' : '' }}>Infectiologue</option>
                            <option value="pneumologue" {{ old('specialty') === 'pneumologue' ? 'selected' : '' }}>Pneumologue</option>
                        </select>
                        @error('specialty')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Requis pour les médecins et spécialistes</div>
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">Adresse</label>
                        <textarea id="address" 
                                  name="address" 
                                  class="form-control @error('address') is-invalid @enderror"
                                  rows="3">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            Mot de passe <span class="required-field">*</span>
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-control @error('password') is-invalid @enderror"
                               minlength="6"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Minimum 6 caractères</div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            Confirmer le mot de passe <span class="required-field">*</span>
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               class="form-control"
                               minlength="6"
                               required>
                    </div>

                    <div class="form-group" id="activation-group">
                        <div class="checkbox-group">
                            <input type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', '1') ? 'checked' : '' }}>
                            <label for="is_active">Compte actif</label>
                        </div>
                        <div class="form-text" id="activation-text">Le compte sera actif par défaut</div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">
                        ➕ Créer l'utilisateur
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        ❌ Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Gestion dynamique de la spécialité selon le rôle
        document.getElementById('role').addEventListener('change', function() {
            const role = this.value;
            const specialtyGroup = document.getElementById('specialty-group');
            const specialtyField = document.getElementById('specialty');
            const activationGroup = document.getElementById('activation-group');
            const activationText = document.getElementById('activation-text');
            const isActiveCheckbox = document.getElementById('is_active');
            
            // Gestion de la spécialité
            if (role === 'doctor' || role === 'specialist') {
                specialtyGroup.style.display = 'block';
                specialtyField.required = true;
            } else {
                specialtyGroup.style.display = 'none';
                specialtyField.required = false;
                specialtyField.value = '';
            }
            
            // Gestion de l'activation selon le rôle
            if (role === 'patient') {
                activationGroup.style.display = 'none';
                isActiveCheckbox.checked = true;
                isActiveCheckbox.disabled = true;
            } else {
                activationGroup.style.display = 'block';
                isActiveCheckbox.disabled = false;
                if (role === 'admin') {
                    activationText.textContent = 'Les administrateurs sont actifs par défaut';
                    isActiveCheckbox.checked = true;
                } else {
                    activationText.textContent = 'Le compte sera actif par défaut';
                    isActiveCheckbox.checked = true;
                }
            }
        });

        // Déclencher l'événement au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('role').dispatchEvent(new Event('change'));
        });

        // Validation du mot de passe
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmation = this.value;
            
            if (password !== confirmation) {
                this.setCustomValidity('Les mots de passe ne correspondent pas');
            } else {
                this.setCustomValidity('');
            }
        });

        document.getElementById('password').addEventListener('input', function() {
            const confirmation = document.getElementById('password_confirmation');
            if (confirmation.value) {
                confirmation.dispatchEvent(new Event('input'));
            }
        });
    </script>
</body>
</html> 