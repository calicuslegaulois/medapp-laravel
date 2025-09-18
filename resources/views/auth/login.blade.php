@extends('layouts.app')

@section('title', 'Connexion - MediCare')

@section('content')
<div class="login-page">
    <!-- Arrière-plan avec motif géométrique -->
    <div class="background-pattern">
        <div class="geometric-shapes">
            <div class="shape circle"></div>
            <div class="shape square"></div>
            <div class="shape triangle"></div>
            <div class="shape hexagon"></div>
        </div>
    </div>

    <!-- Container principal -->
    <div class="login-wrapper">
        <!-- Section gauche - Formulaire -->
        <div class="login-form-section">
            <div class="form-container">
                <!-- Header -->
                <div class="form-header">
                    <div class="brand">
                        <div class="brand-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h1 class="brand-name">MediCare</h1>
                    </div>
                    <h2 class="welcome-text">Bon retour !</h2>
                    <p class="welcome-description">Connectez-vous pour accéder à votre espace personnel</p>
                </div>

                <!-- Formulaire -->
                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf
                    
                    <!-- Email -->
                    <div class="input-group">
                        <label for="email" class="input-label">Email</label>
                        <div class="input-wrapper">
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   class="form-input @error('email') error @enderror"
                                   placeholder="votre@email.com"
                                   value="{{ old('email') }}"
                                   required 
                                   autocomplete="email"
                                   autofocus>
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        @error('email')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div class="input-group">
                        <label for="password" class="input-label">Mot de passe</label>
                        <div class="input-wrapper">
                            <input type="password" 
                                   name="password" 
                                   id="password"
                                   class="form-input @error('password') error @enderror"
                                   placeholder="Votre mot de passe"
                                   required 
                                   autocomplete="current-password">
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye" id="password-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Options -->
                    <div class="form-options">
                        <label class="checkbox-wrapper">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span class="custom-checkbox"></span>
                            <span class="checkbox-label">Se souvenir de moi</span>
                        </label>
                        
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>

                    <!-- Bouton de connexion -->
                    <button type="submit" class="submit-btn">
                        <span class="btn-text">Se connecter</span>
                        <div class="btn-loader">
                            <div class="loader-spinner"></div>
                        </div>
                    </button>
                </form>

                <!-- Séparateur -->
                <div class="divider">
                    <span class="divider-line"></span>
                    <span class="divider-text">ou</span>
                    <span class="divider-line"></span>
                </div>

                <!-- Liens alternatifs -->
                <div class="alternative-actions">
                    <p class="register-prompt">
                        Pas encore de compte ? 
                        <a href="{{ route('register') }}" class="register-link">Créer un compte</a>
                    </p>
                </div>

                <!-- Retour accueil -->
                <div class="back-to-home">
                    <a href="{{ url('/') }}" class="home-link">
                        <i class="fas fa-arrow-left"></i>
                        <span>Retour à l'accueil</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Section droite - Illustration -->
        <div class="illustration-section">
            <div class="illustration-content">
                <div class="illustration-header">
                    <h3 class="illustration-title">Bienvenue sur MediCare</h3>
                    <p class="illustration-subtitle">Votre plateforme de santé connectée</p>
                </div>
                
                <div class="feature-highlights">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Sécurité maximale</h4>
                            <p>Vos données sont protégées par les meilleures technologies</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Disponible 24/7</h4>
                            <p>Accédez à vos informations médicales à tout moment</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="feature-content">
                            <h4>Responsive sur Mobile</h4>
                            <p>Utilisez MediCare depuis n'importe quel appareil</p>
                        </div>
                    </div>
                </div>
                
                <div class="stats-preview">
                    <div class="stat-item">
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">Patients</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"></div>
                        <div class="stat-label"></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">99%</div>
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
    --primary: #2563eb;
    --primary-dark: #1d4ed8;
    --secondary: #7c3aed;
    --success: #10b981;
    --danger: #ef4444;
    --warning: #f59e0b;
    --info: #3b82f6;
    --light: #f8fafc;
    --dark: #1e293b;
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

/* Page de connexion */
.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

/* Arrière-plan avec motif */
.background-pattern {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: 1;
}

.geometric-shapes {
    position: relative;
    width: 100%;
    height: 100%;
}

.shape {
    position: absolute;
    opacity: 0.1;
    animation: float 6s ease-in-out infinite;
}

.circle {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: var(--gradient-primary);
    top: 10%;
    right: 10%;
    animation-delay: 0s;
}

.square {
    width: 150px;
    height: 150px;
    background: var(--gradient-secondary);
    top: 60%;
    left: 5%;
    animation-delay: 1s;
}

.triangle {
    width: 0;
    height: 0;
    border-left: 100px solid transparent;
    border-right: 100px solid transparent;
    border-bottom: 173px solid var(--gradient-accent);
    top: 20%;
    left: 20%;
    animation-delay: 2s;
}

.hexagon {
    width: 120px;
    height: 120px;
    background: var(--primary);
    clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
    bottom: 20%;
    right: 20%;
    animation-delay: 3s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

/* Wrapper principal */
.login-wrapper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    max-width: 1200px;
    width: 100%;
    height: 100vh;
    position: relative;
    z-index: 2;
}

/* Section formulaire */
.login-form-section {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.form-container {
    width: 100%;
    max-width: 400px;
    background: var(--white);
    border-radius: 24px;
    padding: 3rem 2rem;
    box-shadow: var(--shadow-xl);
    border: 1px solid var(--gray-100);
}

/* Header du formulaire */
.form-header {
    text-align: center;
    margin-bottom: 2.5rem;
}

.brand {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

.brand-icon {
    width: 48px;
    height: 48px;
    background: var(--gradient-primary);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-size: 1.25rem;
}

.brand-name {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gray-900);
}

.welcome-text {
    font-size: 1.875rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.welcome-description {
    color: var(--gray-600);
    font-size: 1rem;
}

/* Formulaire */
.login-form {
    margin-bottom: 2rem;
}

.input-group {
    margin-bottom: 1.5rem;
}

.input-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 0.5rem;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.form-input {
    width: 100%;
    padding: 0.875rem 1rem 0.875rem 3rem;
    border: 2px solid var(--gray-200);
    border-radius: 12px;
    font-size: 1rem;
    background: var(--white);
    transition: all 0.2s ease;
    color: var(--gray-900);
}

.form-input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgb(37 99 235 / 0.1);
}

.form-input::placeholder {
    color: var(--gray-400);
}

.form-input.error {
    border-color: var(--danger);
}

.input-icon {
    position: absolute;
    left: 1rem;
    color: var(--gray-400);
    font-size: 1rem;
    transition: color 0.2s ease;
}

.form-input:focus + .input-icon {
    color: var(--primary);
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

.error-text {
    display: block;
    color: var(--danger);
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

/* Options du formulaire */
.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.checkbox-wrapper {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
}

.checkbox-wrapper input[type="checkbox"] {
    display: none;
}

.custom-checkbox {
    width: 18px;
    height: 18px;
    border: 2px solid var(--gray-300);
    border-radius: 4px;
    position: relative;
    transition: all 0.2s ease;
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

.checkbox-label {
    font-size: 0.875rem;
    color: var(--gray-600);
}

.forgot-link {
    color: var(--primary);
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: color 0.2s ease;
}

.forgot-link:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

/* Bouton de soumission */
.submit-btn {
    width: 100%;
    padding: 0.875rem 1.5rem;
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
}

.submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-lg);
}

.submit-btn:active {
    transform: translateY(0);
}

.btn-loader {
    display: none;
}

.submit-btn.loading .btn-text {
    opacity: 0;
}

.submit-btn.loading .btn-loader {
    display: block;
}

.loader-spinner {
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

/* Séparateur */
.divider {
    display: flex;
    align-items: center;
    margin: 2rem 0;
}

.divider-line {
    flex: 1;
    height: 1px;
    background: var(--gray-200);
}

.divider-text {
    padding: 0 1rem;
    color: var(--gray-500);
    font-size: 0.875rem;
}

/* Actions alternatives */
.alternative-actions {
    text-align: center;
    margin-bottom: 2rem;
}

.register-prompt {
    color: var(--gray-600);
    font-size: 0.875rem;
}

.register-link {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.2s ease;
}

.register-link:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

/* Retour à l'accueil */
.back-to-home {
    text-align: center;
}

.home-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-500);
    text-decoration: none;
    font-size: 0.875rem;
    transition: color 0.2s ease;
}

.home-link:hover {
    color: var(--primary);
}

/* Section illustration */
.illustration-section {
    background: var(--gradient-primary);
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
    max-width: 500px;
    text-align: center;
}

.illustration-header {
    margin-bottom: 3rem;
}

.illustration-title {
    font-size: 2.25rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.illustration-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    line-height: 1.6;
}

/* Fonctionnalités */
.feature-highlights {
    margin-bottom: 3rem;
}

.feature-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.5rem;
    text-align: left;
}

.feature-icon {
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

.feature-content h4 {
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.feature-content p {
    font-size: 0.875rem;
    opacity: 0.8;
    line-height: 1.5;
}

/* Statistiques */
.stats-preview {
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
    .login-wrapper {
        grid-template-columns: 1fr;
        height: auto;
        min-height: 100vh;
    }
    
    .illustration-section {
        display: none;
    }
    
    .form-container {
        margin: 1rem;
        padding: 2rem 1.5rem;
    }
}

@media (max-width: 768px) {
    .form-options {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .welcome-text {
        font-size: 1.5rem;
    }
    
    .brand-name {
        font-size: 1.5rem;
    }
    
    .illustration-title {
        font-size: 1.75rem;
    }
}

@media (max-width: 480px) {
    .form-container {
        margin: 0.5rem;
        padding: 1.5rem 1rem;
    }
    
    .welcome-text {
        font-size: 1.25rem;
    }
    
    .form-input {
        padding: 0.75rem 0.75rem 0.75rem 2.5rem;
    }
    
    .input-icon {
        left: 0.75rem;
    }
}
</style>
@endsection

@section('scripts')
<script>
// Toggle password visibility
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const passwordIcon = document.getElementById('password-icon');
    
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

// Form submission with loading state
document.querySelector('.login-form').addEventListener('submit', function(e) {
    const button = document.querySelector('.submit-btn');
    button.classList.add('loading');
    
    // Simulate loading (remove in production)
    setTimeout(() => {
        button.classList.remove('loading');
    }, 2000);
});

// Input focus effects
document.querySelectorAll('.form-input').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.querySelector('.input-icon').style.color = '#2563eb';
    });
    
    input.addEventListener('blur', function() {
        if (!this.value) {
            this.parentElement.querySelector('.input-icon').style.color = '#9ca3af';
        }
    });
});

// Animate elements on load
document.addEventListener('DOMContentLoaded', function() {
    const elements = document.querySelectorAll('.form-container > *');
    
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

// Floating shapes animation
const shapes = document.querySelectorAll('.shape');
shapes.forEach((shape, index) => {
    shape.style.animationDelay = `${index * 0.5}s`;
});
</script>
@endsection
