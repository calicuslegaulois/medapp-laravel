// ===== AUTHENTICATION ENHANCEMENTS =====

document.addEventListener('DOMContentLoaded', function() {
    // Password strength indicator
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = calculatePasswordStrength(password);
            updatePasswordStrengthIndicator(strength);
        });
    }

    // Real-time email validation
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            validateEmail(this.value);
        });
    }

    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            formatPhoneNumber(this);
        });
    }

    // Date of birth validation
    const dobInput = document.getElementById('date_of_birth');
    if (dobInput) {
        dobInput.addEventListener('change', function() {
            validateDateOfBirth(this.value);
        });
    }

    // Form validation before submission
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                showNotification('Veuillez corriger les erreurs dans le formulaire.', 'error');
            }
        });
    });

    // Auto-hide notifications
    setTimeout(() => {
        const notifications = document.querySelectorAll('.notification');
        notifications.forEach(notification => {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 300);
        });
    }, 5000);
});

// Calculate password strength
function calculatePasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    
    return strength;
}

// Update password strength indicator
function updatePasswordStrengthIndicator(strength) {
    let strengthText = '';
    let strengthClass = '';
    
    switch(strength) {
        case 0:
        case 1:
            strengthText = 'Très faible';
            strengthClass = 'very-weak';
            break;
        case 2:
            strengthText = 'Faible';
            strengthClass = 'weak';
            break;
        case 3:
            strengthText = 'Moyen';
            strengthClass = 'medium';
            break;
        case 4:
            strengthText = 'Fort';
            strengthClass = 'strong';
            break;
        case 5:
            strengthText = 'Très fort';
            strengthClass = 'very-strong';
            break;
    }
    
    // Create or update strength indicator
    let indicator = document.getElementById('password-strength');
    if (!indicator) {
        indicator = document.createElement('div');
        indicator.id = 'password-strength';
        indicator.className = 'password-strength';
        const passwordInput = document.getElementById('password');
        if (passwordInput) {
            passwordInput.parentNode.appendChild(indicator);
        }
    }
    
    indicator.textContent = strengthText;
    indicator.className = `password-strength ${strengthClass}`;
}

// Validate email format
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const emailInput = document.getElementById('email');
    
    if (email && !emailRegex.test(email)) {
        showFieldError(emailInput, 'Format d\'email invalide');
        return false;
    } else {
        clearFieldError(emailInput);
        return true;
    }
}

// Format phone number
function formatPhoneNumber(input) {
    let value = input.value.replace(/\D/g, '');
    
    if (value.length > 0) {
        if (value.length <= 2) {
            value = value;
        } else if (value.length <= 4) {
            value = value.slice(0, 2) + ' ' + value.slice(2);
        } else if (value.length <= 6) {
            value = value.slice(0, 2) + ' ' + value.slice(2, 4) + ' ' + value.slice(4);
        } else if (value.length <= 8) {
            value = value.slice(0, 2) + ' ' + value.slice(2, 4) + ' ' + value.slice(4, 6) + ' ' + value.slice(6);
        } else {
            value = value.slice(0, 2) + ' ' + value.slice(2, 4) + ' ' + value.slice(4, 6) + ' ' + value.slice(6, 8) + ' ' + value.slice(8, 10);
        }
    }
    
    input.value = value;
}

// Validate date of birth
function validateDateOfBirth(dob) {
    const dobInput = document.getElementById('date_of_birth');
    const selectedDate = new Date(dob);
    const today = new Date();
    const age = today.getFullYear() - selectedDate.getFullYear();
    
    if (age < 0 || age > 120) {
        showFieldError(dobInput, 'Date de naissance invalide');
        return false;
    } else {
        clearFieldError(dobInput);
        return true;
    }
}

// Show field error
function showFieldError(input, message) {
    clearFieldError(input);
    
    input.classList.add('error');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    input.parentNode.appendChild(errorDiv);
}

// Clear field error
function clearFieldError(input) {
    input.classList.remove('error');
    const errorDiv = input.parentNode.querySelector('.error-message');
    if (errorDiv) {
        errorDiv.remove();
    }
}

// Validate entire form
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'Ce champ est requis');
            isValid = false;
        } else {
            clearFieldError(field);
        }
    });
    
    // Validate email if present
    const emailField = form.querySelector('input[type="email"]');
    if (emailField && emailField.value) {
        if (!validateEmail(emailField.value)) {
            isValid = false;
        }
    }
    
    // Validate password confirmation
    const passwordField = form.querySelector('input[name="password"]');
    const confirmField = form.querySelector('input[name="password_confirmation"]');
    if (passwordField && confirmField && confirmField.value) {
        if (passwordField.value !== confirmField.value) {
            showFieldError(confirmField, 'Les mots de passe ne correspondent pas');
            isValid = false;
        }
    }
    
    return isValid;
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Add close button
    const closeBtn = document.createElement('button');
    closeBtn.className = 'notification-close';
    closeBtn.innerHTML = '&times;';
    closeBtn.onclick = () => notification.remove();
    notification.appendChild(closeBtn);
    
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

// Add CSS for password strength indicator
const style = document.createElement('style');
style.textContent = `
    .password-strength {
        font-size: 0.8rem;
        margin-top: 5px;
        padding: 2px 8px;
        border-radius: 4px;
        display: inline-block;
    }
    
    .password-strength.very-weak {
        background-color: #ffebee;
        color: #c62828;
    }
    
    .password-strength.weak {
        background-color: #fff3e0;
        color: #ef6c00;
    }
    
    .password-strength.medium {
        background-color: #fff8e1;
        color: #f57f17;
    }
    
    .password-strength.strong {
        background-color: #e8f5e8;
        color: #2e7d32;
    }
    
    .password-strength.very-strong {
        background-color: #e3f2fd;
        color: #1565c0;
    }
    
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 10000;
        max-width: 300px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: opacity 0.3s ease;
    }
    
    .notification-info {
        background-color: #2196f3;
    }
    
    .notification-success {
        background-color: #4caf50;
    }
    
    .notification-error {
        background-color: #f44336;
    }
    
    .notification-close {
        background: none;
        border: none;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        margin-left: 10px;
        padding: 0;
        line-height: 1;
    }
`;
document.head.appendChild(style); 