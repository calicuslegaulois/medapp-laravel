@extends('layouts.app')

@section('title', 'Inscription - MediCare')

@section('content')
<div class="register-page">
    <!-- Arrière-plan avec gradient animé -->
    <div class="animated-background">
        <div class="gradient-layer"></div>
        <div class="particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
    </div>

    <!-- Container principal -->
    <div class="register-container">
        <!-- Carte d'inscription -->
        <div class="register-card">
            <!-- Header -->
            <div class="card-header">
                <div class="logo-section">
                    <div class="logo-circle">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div class="logo-text">
                        <h1>MediCare</h1>
                        <span>Votre santé, notre priorité</span>
                    </div>
                </div>
                <h2 class="page-title">Créer votre compte</h2>
                <p class="page-subtitle">Rejoignez notre communauté médicale</p>
            </div>

            <!-- Formulaire -->
            <form method="POST" action="{{ route('register') }}" class="register-form" id="registerForm">
                @csrf
                
                <!-- Informations de base -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3>Informations personnelles</h3>
                    </div>
                    
                    <div class="input-row">
                        <div class="input-field">
                            <label for="first_name">Prénom</label>
                            <input type="text" 
                                   id="first_name"
                                   name="first_name"
                                   value="{{ old('first_name') }}"
                                   placeholder="Entrez votre prénom"
                                   required
                                   autocomplete="given-name"
                                   autofocus>
                            @error('first_name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="input-field">
                            <label for="last_name">Nom</label>
                            <input type="text" 
                                   id="last_name"
                                   name="last_name"
                                   value="{{ old('last_name') }}"
                                   placeholder="Entrez votre nom"
                                   required
                                   autocomplete="family-name">
                            @error('last_name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="input-row">
                        <div class="input-field">
                            <label for="email">Email</label>
                            <input type="email" 
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="votre@email.com"
                                   required
                                   autocomplete="email">
                            @error('email')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="input-field">
                            <label for="phone">Téléphone</label>
                            <input type="tel" 
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="+33 6 12 34 56 78"
                                   autocomplete="tel">
                            @error('phone')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="input-row">
                        <div class="input-field">
                            <label for="date_of_birth">Date de naissance</label>
                            <input type="date" 
                                   id="date_of_birth"
                                   name="date_of_birth"
                                   value="{{ old('date_of_birth') }}"
                                   required>
                            @error('date_of_birth')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="input-field">
                            <label for="gender">Genre</label>
                            <select id="gender" name="gender" required>
                                <option value="">Sélectionnez</option>
                                <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}>Féminin</option>
                                <option value="Autre" {{ old('gender') == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('gender')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="input-field full-width">
                        <label for="address">Adresse</label>
                        <textarea id="address"
                                  name="address"
                                  rows="3"
                                  placeholder="Votre adresse complète">{{ old('address') }}</textarea>
                        @error('address')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Sécurité -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Sécurité du compte</h3>
                    </div>
                    
                    <div class="input-field">
                        <label for="password">Mot de passe</label>
                        <div class="password-input">
                            <input type="password" 
                                   id="password"
                                   name="password"
                                   placeholder="Créez un mot de passe sécurisé"
                                   required
                                   autocomplete="new-password">
                            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                <i class="fas fa-eye" id="password-icon"></i>
                            </button>
                        </div>
                        <div class="password-strength" id="password-strength">
                            <div class="strength-bars">
                                <div class="strength-bar" data-strength="1"></div>
                                <div class="strength-bar" data-strength="2"></div>
                                <div class="strength-bar" data-strength="3"></div>
                                <div class="strength-bar" data-strength="4"></div>
                            </div>
                            <span class="strength-text" id="strength-text">Force du mot de passe</span>
                        </div>
                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="input-field">
                        <label for="password_confirmation">Confirmer le mot de passe</label>
                        <div class="password-input">
                            <input type="password" 
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Confirmez votre mot de passe"
                                   required
                                   autocomplete="new-password">
                            <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                                <i class="fas fa-eye" id="confirm-password-icon"></i>
                            </button>
                        </div>
                        <div class="password-match" id="password-match">
                            <i class="fas fa-check-circle"></i>
                            <span>Les mots de passe correspondent</span>
                        </div>
                    </div>
                </div>

                <!-- Conditions -->
                <div class="form-section">
                    <div class="checkbox-container">
                        <label class="checkbox-wrapper">
                            <input type="checkbox" name="terms" id="terms" required>
                            <span class="custom-checkbox"></span>
                            <span class="checkbox-text">
                                J'accepte les <a href="#" class="link">conditions d'utilisation</a> et la 
                                <a href="#" class="link">politique de confidentialité</a>
                            </span>
                        </label>
                    </div>
                </div>

                <input type="hidden" name="role" value="patient">

                <!-- Bouton de soumission -->
                <button type="submit" class="submit-button">
                    <span class="button-text">Créer mon compte</span>
                    <div class="button-loader">
                        <div class="spinner"></div>
                    </div>
                </button>
            </form>

            <!-- Liens alternatifs -->
            <div class="alternative-links">
                <p>Vous avez déjà un compte ? <a href="{{ route('login') }}" class="link">Se connecter</a></p>
                <a href="{{ url('/') }}" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    Retour à l'accueil
                </a>
            </div>
        </div>

        <!-- Section d'illustration -->
        <div class="illustration-section">
            <div class="illustration-content">
                <div class="welcome-message">
                    <h2>Bienvenue chez MediCare</h2>
                    <p>Rejoignez notre plateforme médicale innovante</p>
                </div>
                
                <div class="benefits">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Confidentialité garantie</h4>
                            <p>Vos données sont protégées selon les normes médicales</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Accès 24/7</h4>
                            <p>Consultez vos dossiers à tout moment</p>
                        </div>
                    </div>
                    
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="benefit-content">
                            <h4>Application mobile</h4>
                            <p>Accédez depuis votre smartphone</p>
                        </div>
                    </div>
                </div>
                
                <div class="stats">
                    <div class="stat-item">
                        <div class="stat-number">15K+</div>
                        <div class="stat-label">Patients</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">200+</div>
                        <div class="stat-label">Médecins</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Variables CSS */
:root {
    --primary: #6366f1;
    --primary-dark: #4f46e5;
    --secondary: #8b5cf6;
    --accent: #06b6d4;
    --success: #10b981;
    --warning: #f59e0b;
    --error: #ef4444;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-800: #1f2937;
    --gray-900: #111827;
    --white: #ffffff;
    --black: #000000;
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
    --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --gradient-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

/* Reset et base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    line-height: 1.6;
    color: var(--gray-900);
    background: var(--white);
    overflow-x: hidden;
}

/* Page d'inscription */
.register-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem;
}

/* Arrière-plan animé */
.animated-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.gradient-layer {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #f5576c);
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.particles {
    position: absolute;
    width: 100%;
    height: 100%;
}

.particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
}

.particle:nth-child(1) {
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.particle:nth-child(2) {
    top: 60%;
    right: 20%;
    animation-delay: 1s;
}

.particle:nth-child(3) {
    bottom: 30%;
    left: 30%;
    animation-delay: 2s;
}

.particle:nth-child(4) {
    top: 40%;
    right: 10%;
    animation-delay: 3s;
}

.particle:nth-child(5) {
    bottom: 20%;
    right: 40%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) scale(1); opacity: 0.3; }
    50% { transform: translateY(-20px) scale(1.2); opacity: 0.8; }
}

/* Container principal */
.register-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    max-width: 1200px;
    width: 100%;
    background: var(--white);
    border-radius: 24px;
    box-shadow: var(--shadow-xl);
    overflow: hidden;
    position: relative;
    z-index: 10;
}

/* Carte d'inscription */
.register-card {
    padding: 3rem 2.5rem;
    background: var(--white);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Header de la carte */
.card-header {
    text-align: center;
    margin-bottom: 2.5rem;
}

.logo-section {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.logo-circle {
    width: 60px;
    height: 60px;
    background: var(--gradient-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-size: 1.5rem;
    box-shadow: var(--shadow-lg);
}

.logo-text h1 {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.25rem;
}

.logo-text span {
    font-size: 0.875rem;
    color: var(--gray-600);
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.page-subtitle {
    color: var(--gray-600);
    font-size: 1rem;
}

/* Formulaire */
.register-form {
    flex: 1;
}

.form-section {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: var(--gray-50);
    border-radius: 16px;
    border: 1px solid var(--gray-100);
}

.section-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

.section-icon {
    width: 40px;
    height: 40px;
    background: var(--primary);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-size: 1rem;
}

.section-header h3 {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--gray-800);
}

/* Champs de saisie */
.input-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.input-row:last-child {
    margin-bottom: 0;
}

.input-field {
    margin-bottom: 1rem;
}

.input-field.full-width {
    grid-column: 1 / -1;
}

.input-field label {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 0.5rem;
}

.input-field input,
.input-field select,
.input-field textarea {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid var(--gray-200);
    border-radius: 12px;
    font-size: 1rem;
    background: var(--white);
    transition: all 0.2s ease;
    color: var(--gray-900);
    font-family: inherit;
}

.input-field input:focus,
.input-field select:focus,
.input-field textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgb(99 102 241 / 0.1);
}

.input-field input::placeholder,
.input-field textarea::placeholder {
    color: var(--gray-400);
}

.input-field textarea {
    resize: vertical;
    min-height: 80px;
}

/* Champ mot de passe */
.password-input {
    position: relative;
    display: flex;
    align-items: center;
}

.password-input input {
    padding-right: 3rem;
}

.password-toggle {
    position: absolute;
    right: 1rem;
    background: none;
    border: none;
    color: var(--gray-400);
    cursor: pointer;
    font-size: 1rem;
    transition: color 0.2s ease;
}

.password-toggle:hover {
    color: var(--primary);
}

/* Force du mot de passe */
.password-strength {
    margin-top: 0.75rem;
}

.strength-bars {
    display: flex;
    gap: 0.25rem;
    margin-bottom: 0.5rem;
}

.strength-bar {
    flex: 1;
    height: 4px;
    background: var(--gray-200);
    border-radius: 2px;
    transition: all 0.3s ease;
}

.strength-bar.active {
    background: var(--error);
}

.strength-bar.active.weak {
    background: var(--error);
}

.strength-bar.active.fair {
    background: var(--warning);
}

.strength-bar.active.good {
    background: var(--accent);
}

.strength-bar.active.strong {
    background: var(--success);
}

.strength-text {
    font-size: 0.75rem;
    color: var(--gray-500);
}

/* Correspondance des mots de passe */
.password-match {
    display: none;
    align-items: center;
    gap: 0.5rem;
    margin-top: 0.5rem;
    font-size: 0.875rem;
    color: var(--success);
}

.password-match.show {
    display: flex;
}

.password-match i {
    font-size: 1rem;
}

/* Messages d'erreur */
.error-message {
    display: block;
    color: var(--error);
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

/* Checkbox */
.checkbox-container {
    margin-top: 1rem;
}

.checkbox-wrapper {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    cursor: pointer;
}

.checkbox-wrapper input[type="checkbox"] {
    display: none;
}

.custom-checkbox {
    width: 20px;
    height: 20px;
    border: 2px solid var(--gray-300);
    border-radius: 4px;
    position: relative;
    transition: all 0.2s ease;
    flex-shrink: 0;
    margin-top: 0.125rem;
}

.checkbox-wrapper input[type="checkbox"]:checked + .custom-checkbox {
    background: var(--primary);
    border-color: var(--primary);
}

.checkbox-wrapper input[type="checkbox"]:checked + .custom-checkbox::after {
    content: '✓';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: var(--white);
    font-size: 0.75rem;
    font-weight: bold;
}

.checkbox-text {
    font-size: 0.875rem;
    color: var(--gray-600);
    line-height: 1.5;
}

/* Bouton de soumission */
.submit-button {
    width: 100%;
    padding: 1rem 2rem;
    background: var(--gradient-primary);
    color: var(--white);
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    margin-bottom: 2rem;
}

.submit-button:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.submit-button:active {
    transform: translateY(0);
}

.button-loader {
    display: none;
}

.submit-button.loading .button-text {
    opacity: 0;
}

.submit-button.loading .button-loader {
    display: block;
}

.spinner {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top: 2px solid var(--white);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Liens alternatifs */
.alternative-links {
    text-align: center;
}

.alternative-links p {
    color: var(--gray-600);
    font-size: 0.875rem;
    margin-bottom: 1rem;
}

.link {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s ease;
}

.link:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-500);
    text-decoration: none;
    font-size: 0.875rem;
    transition: color 0.2s ease;
}

.back-link:hover {
    color: var(--primary);
}

/* Section illustration */
.illustration-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem 2rem;
    color: var(--white);
    position: relative;
    overflow: hidden;
}

.illustration-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
    opacity: 0.3;
}

.illustration-content {
    position: relative;
    z-index: 2;
    max-width: 400px;
    text-align: center;
}

.welcome-message {
    margin-bottom: 3rem;
}

.welcome-message h2 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.welcome-message p {
    font-size: 1.125rem;
    opacity: 0.9;
    line-height: 1.6;
}

/* Avantages */
.benefits {
    margin-bottom: 3rem;
}

.benefit-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.5rem;
    text-align: left;
}

.benefit-icon {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.benefit-content h4 {
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.benefit-content p {
    font-size: 0.875rem;
    opacity: 0.8;
    line-height: 1.5;
}

/* Statistiques */
.stats {
    display: flex;
    justify-content: space-around;
    gap: 1rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.875rem;
    opacity: 0.8;
}

/* Responsive */
@media (max-width: 1024px) {
    .register-container {
        grid-template-columns: 1fr;
        max-width: 600px;
    }
    
    .illustration-section {
        display: none;
    }
    
    .register-card {
        padding: 2rem 1.5rem;
    }
}

@media (max-width: 768px) {
    .register-page {
        padding: 1rem;
    }
    
    .input-row {
        grid-template-columns: 1fr;
    }
    
    .page-title {
        font-size: 1.75rem;
    }
    
    .logo-text h1 {
        font-size: 1.5rem;
    }
    
    .welcome-message h2 {
        font-size: 1.75rem;
    }
}

@media (max-width: 480px) {
    .register-card {
        padding: 1.5rem 1rem;
    }
    
    .form-section {
        padding: 1rem;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .logo-circle {
        width: 50px;
        height: 50px;
        font-size: 1.25rem;
    }
}
</style>
@endsection

@section('scripts')
<script>
// Toggle password visibility
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const iconId = inputId === 'password' ? 'password-icon' : 'confirm-password-icon';
    const passwordIcon = document.getElementById(iconId);
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.classList.remove('fa-eye');
        passwordIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        passwordIcon.classList.remove('fa-eye-slash');
        passwordIcon.classList.add('fa-eye');
    }
}

// Password strength checker
function checkPasswordStrength(password) {
    let strength = 0;
    let feedback = '';
    
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    
    const strengthBars = document.querySelectorAll('.strength-bar');
    const strengthText = document.getElementById('strength-text');
    
    // Reset all bars
    strengthBars.forEach(bar => {
        bar.classList.remove('active', 'weak', 'fair', 'good', 'strong');
    });
    
    // Activate bars based on strength
    for (let i = 0; i < strength && i < 4; i++) {
        strengthBars[i].classList.add('active');
        
        if (strength <= 2) {
            strengthBars[i].classList.add('weak');
            feedback = 'Faible';
        } else if (strength <= 3) {
            strengthBars[i].classList.add('fair');
            feedback = 'Moyen';
        } else if (strength <= 4) {
            strengthBars[i].classList.add('good');
            feedback = 'Bon';
        } else {
            strengthBars[i].classList.add('strong');
            feedback = 'Fort';
        }
    }
    
    strengthText.textContent = `Force du mot de passe: ${feedback}`;
}

// Password confirmation checker
function checkPasswordMatch() {
    const password = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;
    const matchIndicator = document.getElementById('password-match');
    
    if (confirmation && password === confirmation) {
        matchIndicator.classList.add('show');
    } else {
        matchIndicator.classList.remove('show');
    }
}

// Event listeners
document.getElementById('password').addEventListener('input', function() {
    checkPasswordStrength(this.value);
    checkPasswordMatch();
});

document.getElementById('password_confirmation').addEventListener('input', checkPasswordMatch);

// Form submission with loading state
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const button = document.querySelector('.submit-button');
    button.classList.add('loading');
    
    // Simulate loading (remove in production)
    setTimeout(() => {
        button.classList.remove('loading');
    }, 2000);
});

// Input focus effects
document.querySelectorAll('input, select, textarea').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
    });
});

// Animate elements on load
document.addEventListener('DOMContentLoaded', function() {
    const elements = document.querySelectorAll('.register-card > *');
    
    elements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'all 0.6s ease';
        
        setTimeout(() => {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 100);
    });
});

// Particle animation
const particles = document.querySelectorAll('.particle');
particles.forEach((particle, index) => {
    particle.style.animationDelay = `${index * 0.5}s`;
});
</script>
@endsection
