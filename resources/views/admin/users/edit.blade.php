<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Utilisateur - Admin</title>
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
                    <h1>✏️ Modifier l'Utilisateur</h1>
                    <p>Modifiez les informations de l'utilisateur</p>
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
                ✏️ Modifier {{ $user->first_name }} {{ $user->last_name }}
            </div>

            @if($user->role === 'patient')
                <div class="special-rules">
                    <h4>⚠️ Règles Spéciales pour les Patients</h4>
                    <ul>
                        <li>Les patients sont <strong>toujours actifs par défaut</strong></li>
                        <li>Il n'est pas possible de désactiver un compte patient</li>
                        <li>Cette règle assure l'accès continu aux services médicaux</li>
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name" class="form-label">Prénom *</label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               class="form-control @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name', $user->first_name) }}" 
                               required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="last_name" class="form-label">Nom *</label>
                        <input type="text" 
                               id="last_name" 
                               name="last_name" 
                               class="form-control @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name', $user->last_name) }}" 
                               required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" 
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
                               value="{{ old('phone', $user->phone) }}">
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
                               value="{{ old('date_of_birth', $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '') }}">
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
                            <option value="M" {{ old('gender', $user->gender) === 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('gender', $user->gender) === 'F' ? 'selected' : '' }}>Féminin</option>
                            <option value="Autre" {{ old('gender', $user->gender) === 'Autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="role" class="form-label">Rôle *</label>
                        <select id="role" 
                                name="role" 
                                class="form-control @error('role') is-invalid @enderror"
                                required>
                            <option value="">Sélectionner un rôle...</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>👑 Administrateur</option>
                            <option value="doctor" {{ old('role', $user->role) === 'doctor' ? 'selected' : '' }}>👨‍⚕️ Médecin Généraliste</option>
                            <option value="specialist" {{ old('role', $user->role) === 'specialist' ? 'selected' : '' }}>🏥 Spécialiste</option>
                            <option value="patient" {{ old('role', $user->role) === 'patient' ? 'selected' : '' }}>👤 Patient</option>
                            <option value="secretaire" {{ old('role', $user->role) === 'secretaire' ? 'selected' : '' }}>📋 Secrétaire</option>
                            <option value="laborantin" {{ old('role', $user->role) === 'laborantin' ? 'selected' : '' }}>🔬 Laborantin</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="specialty" class="form-label">Spécialité</label>
                        <select id="specialty" 
                                name="specialty" 
                                class="form-control @error('specialty') is-invalid @enderror">
                            <option value="">Sélectionner une spécialité...</option>
                            <option value="generaliste" {{ old('specialty', $user->specialty) === 'generaliste' ? 'selected' : '' }}>Médecin Généraliste</option>
                            <option value="cardiologue" {{ old('specialty', $user->specialty) === 'cardiologue' ? 'selected' : '' }}>Cardiologue</option>
                            <option value="pediatre" {{ old('specialty', $user->specialty) === 'pediatre' ? 'selected' : '' }}>Pédiatre</option>
                            <option value="dermatologue" {{ old('specialty', $user->specialty) === 'dermatologue' ? 'selected' : '' }}>Dermatologue</option>
                            <option value="gynecologue" {{ old('specialty', $user->specialty) === 'gynecologue' ? 'selected' : '' }}>Gynécologue</option>
                            <option value="ophtalmologue" {{ old('specialty', $user->specialty) === 'ophtalmologue' ? 'selected' : '' }}>Ophtalmologue</option>
                            <option value="psychiatre" {{ old('specialty', $user->specialty) === 'psychiatre' ? 'selected' : '' }}>Psychiatre</option>
                            <option value="dentiste" {{ old('specialty', $user->specialty) === 'dentiste' ? 'selected' : '' }}>Dentiste</option>
                            <option value="neurologue" {{ old('specialty', $user->specialty) === 'neurologue' ? 'selected' : '' }}>Neurologue</option>
                            <option value="orthopediste" {{ old('specialty', $user->specialty) === 'orthopediste' ? 'selected' : '' }}>Orthopédiste</option>
                            <option value="endocrinologue" {{ old('specialty', $user->specialty) === 'endocrinologue' ? 'selected' : '' }}>Endocrinologue</option>
                            <option value="urologue" {{ old('specialty', $user->specialty) === 'urologue' ? 'selected' : '' }}>Urologue</option>
                            <option value="nephrologue" {{ old('specialty', $user->specialty) === 'nephrologue' ? 'selected' : '' }}>Néphrologue</option>
                            <option value="hepato_gastro" {{ old('specialty', $user->specialty) === 'hepato_gastro' ? 'selected' : '' }}>Hépato-Gastroentérologue</option>
                            <option value="rhumatologue" {{ old('specialty', $user->specialty) === 'rhumatologue' ? 'selected' : '' }}>Rhumatologue</option>
                            <option value="orl" {{ old('specialty', $user->specialty) === 'orl' ? 'selected' : '' }}>ORL</option>
                            <option value="oncologue" {{ old('specialty', $user->specialty) === 'oncologue' ? 'selected' : '' }}>Oncologue</option>
                            <option value="chirurgien" {{ old('specialty', $user->specialty) === 'chirurgien' ? 'selected' : '' }}>Chirurgien</option>
                            <option value="anesthesiste" {{ old('specialty', $user->specialty) === 'anesthesiste' ? 'selected' : '' }}>Anesthésiste</option>
                            <option value="allergologue" {{ old('specialty', $user->specialty) === 'allergologue' ? 'selected' : '' }}>Allergologue</option>
                            <option value="infectiologue" {{ old('specialty', $user->specialty) === 'infectiologue' ? 'selected' : '' }}>Infectiologue</option>
                            <option value="pneumologue" {{ old('specialty', $user->specialty) === 'pneumologue' ? 'selected' : '' }}>Pneumologue</option>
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
                                  rows="3">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Nouveau mot de passe</label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-control @error('password') is-invalid @enderror"
                               minlength="6">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Laissez vide pour conserver le mot de passe actuel</div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               class="form-control"
                               minlength="6">
                    </div>

                    @if($user->role !== 'patient')
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1"
                                       {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                <label for="is_active">Compte actif</label>
                            </div>
                            <div class="form-text">Décochez pour désactiver le compte</div>
                        </div>
                    @else
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1"
                                       checked
                                       disabled>
                                <label for="is_active">Compte actif (toujours actif pour les patients)</label>
                            </div>
                            <div class="form-text">Les patients sont toujours actifs par défaut</div>
                        </div>
                    @endif
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">
                        💾 Enregistrer les modifications
                    </button>
                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary">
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
            const specialtyField = document.getElementById('specialty');
            const specialtyGroup = specialtyField.parentElement;
            
            if (role === 'doctor' || role === 'specialist') {
                specialtyGroup.style.display = 'block';
                specialtyField.required = true;
            } else {
                specialtyGroup.style.display = 'none';
                specialtyField.required = false;
                specialtyField.value = '';
            }
        });

        // Déclencher l'événement au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('role').dispatchEvent(new Event('change'));
        });
    </script>
</body>
</html> 