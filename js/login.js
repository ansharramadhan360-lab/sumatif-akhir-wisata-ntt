document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('form');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const rememberCheckbox = document.getElementById('remember');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            // Basic client-side validation
            if (!usernameInput.value.trim()) {
                e.preventDefault();
                showError('Username harus diisi');
                usernameInput.focus();
                return;
            }
            
            if (!passwordInput.value.trim()) {
                e.preventDefault();
                showError('Password harus diisi');
                passwordInput.focus();
                return;
            }
            
            // If validation passes, show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                submitBtn.disabled = true;
            }
            
            // Remember me functionality
            if (rememberCheckbox && rememberCheckbox.checked) {
                localStorage.setItem('rememberMe', 'true');
                localStorage.setItem('username', usernameInput.value.trim());
            } else {
                localStorage.removeItem('rememberMe');
                localStorage.removeItem('username');
            }
        });
    }
    
    // Auto-fill username if remembered
    if (localStorage.getItem('rememberMe') === 'true') {
        const rememberedUsername = localStorage.getItem('username');
        if (rememberedUsername && usernameInput) {
            usernameInput.value = rememberedUsername;
            if (rememberCheckbox) {
                rememberCheckbox.checked = true;
            }
        }
    }
    
    // Forgot password link
    const forgotPasswordLink = document.querySelector('.forgot-password');
    if (forgotPasswordLink) {
        forgotPasswordLink.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Fitur lupa password akan segera tersedia!\n\nSilakan hubungi admin untuk reset password.');
        });
    }
    
    // Demo account quick fill
    document.querySelectorAll('.demo-account').forEach(account => {
        account.addEventListener('click', function() {
            const credentials = this.querySelector('.credentials').textContent;
            const [username, password] = credentials.split(' / ');
            
            if (usernameInput) usernameInput.value = username.trim();
            if (passwordInput) passwordInput.value = password.trim();
            
            // Show success message
            const role = this.querySelector('.role').textContent;
            showSuccess(`Akun ${role} telah diisi!`);
        });
    });
    
    // Form field animations
    const formInputs = document.querySelectorAll('.input-with-icon input');
    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });
    
    // Back to home button
    const backToHome = document.querySelector('.back-to-home');
    if (backToHome) {
        backToHome.addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = 'index.php';
        });
    }
    
    // Sign up link
    const signupLink = document.querySelector('a[href="#"]');
    if (signupLink && signupLink.textContent.includes('Daftar')) {
        signupLink.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Fitur pendaftaran akan segera tersedia!\n\nGunakan akun demo untuk login.');
        });
    }
});

function showError(message) {
    // Remove existing error message
    const existingError = document.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }
    
    // Create new error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
    
    // Insert after login header or before form
    const loginHeader = document.querySelector('.login-header');
    const form = document.querySelector('form');
    
    if (loginHeader && form) {
        loginHeader.parentNode.insertBefore(errorDiv, form);
    }
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (errorDiv.parentNode) {
            errorDiv.remove();
        }
    }, 5000);
}

function showSuccess(message) {
    // Remove existing success message
    const existingSuccess = document.querySelector('.success-message');
    if (existingSuccess) {
        existingSuccess.remove();
    }
    
    // Create new success message
    const successDiv = document.createElement('div');
    successDiv.className = 'success-message';
    successDiv.style.cssText = `
        background: #d4edda;
        color: #155724;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-size: 0.9rem;
        border-left: 4px solid #28a745;
        animation: fadeIn 0.3s ease;
    `;
    successDiv.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
    
    // Insert after login header or before form
    const loginHeader = document.querySelector('.login-header');
    const form = document.querySelector('form');
    
    if (loginHeader && form) {
        loginHeader.parentNode.insertBefore(successDiv, form);
    }
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (successDiv.parentNode) {
            successDiv.remove();
        }
    }, 3000);
}

// Input validation on blur
document.addEventListener('DOMContentLoaded', function() {
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    
    if (usernameInput) {
        usernameInput.addEventListener('blur', function() {
            if (this.value.length < 3 && this.value.length > 0) {
                this.style.borderColor = '#ff6b6b';
                showError('Username minimal 3 karakter');
            } else {
                this.style.borderColor = '#2c5aa0';
            }
        });
    }
    
    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            if (this.value.length < 6 && this.value.length > 0) {
                this.style.borderColor = '#ff6b6b';
                showError('Password minimal 6 karakter');
            } else {
                this.style.borderColor = '#2c5aa0';
            }
        });
    }
});

// Enter key to submit
document.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const focusedElement = document.activeElement;
        if (focusedElement && (focusedElement.type === 'text' || focusedElement.type === 'password')) {
            const form = focusedElement.closest('form');
            if (form) {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.click();
                }
            }
        }
    }
});

// Password visibility toggle (future enhancement)
// Uncomment to add password visibility toggle
/*
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const inputWithIcon = document.querySelector('.input-with-icon');
    
    if (passwordInput && inputWithIcon) {
        // Create toggle button
        const toggleBtn = document.createElement('button');
        toggleBtn.type = 'button';
        toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';
        toggleBtn.style.cssText = `
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 1.1rem;
        `;
        
        inputWithIcon.style.position = 'relative';
        inputWithIcon.appendChild(toggleBtn);
        
        toggleBtn.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                passwordInput.type = 'password';
                this.innerHTML = '<i class="fas fa-eye"></i>';
            }
        });
    }
});
*/