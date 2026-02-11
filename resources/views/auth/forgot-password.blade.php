<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Point of Sale - Password Recovery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-teal-50 to-teal-100 flex items-center justify-center p-5">
    <div class="w-full max-w-md">
        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-10">
            <!-- Back Link -->
            <a href="login.html" class="inline-flex items-center gap-2 text-gray-700 hover:text-teal-500 font-medium mb-8 transition-colors group">
                <svg class="transform group-hover:-translate-x-1 transition-transform" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 5l-5 5 5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Back to Login
            </a>

            <!-- Icon Circle -->
            <div class="w-20 h-20 bg-teal-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" stroke="#17a2b8" stroke-width="2"/>
                    <path d="M12 8v5m0 3h.01" stroke="#17a2b8" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>

            <!-- Title -->
            <h2 class="text-3xl font-semibold text-gray-800 text-center mb-3">Password Recovery</h2>
            <p class="text-gray-600 text-center mb-8">Contact your administrator for assistance</p>

            <!-- Info Box -->
            <div class="bg-gray-50 border-2 border-gray-200 rounded-xl p-6 mb-5">
                <div class="flex items-start gap-4 mb-4">
                    <svg class="flex-shrink-0 text-teal-500 mt-1" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 6h18c1.1 0 2 .9 2 2v8c0 1.1-.9 2-2 2H3c-1.1 0-2-.9-2-2V8c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2" fill="none"/>
                        <path d="M23 8l-11 6L1 8" stroke="currentColor" stroke-width="2" fill="none"/>
                    </svg>
                    <div>
                        <div class="text-sm text-gray-600 mb-1">Email Support</div>
                        <div class="text-base font-semibold text-teal-500">admin@store.com</div>
                    </div>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed">
                    For security reasons, password resets must be handled by your system administrator. Please send an email with your employee ID and store location.
                </p>
            </div>

            <!-- Warning Box -->
            <div class="bg-amber-50 border-2 border-amber-200 rounded-xl p-4 mb-6">
                <p class="text-sm text-amber-900">
                    <span class="font-bold text-amber-950">Important:</span> Password reset requests are typically processed within 24 hours during business days.
                </p>
            </div>

            <!-- Return Button -->
            <a
                href="login.html"
                class="block w-full bg-teal-500 hover:bg-teal-600 text-white text-center font-semibold py-3.5 rounded-xl transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0"
            >
                Return to Login
            </a>
        </div>
    </div>

    <script src="script.js"></script>
</body>

// Login form handling
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const remember = document.getElementById('remember').checked;

            // Simulation de connexion
            console.log('Login attempt:', {
                email: email,
                password: '***hidden***',
                remember: remember
            });

            // Animation du bouton
            const submitBtn = loginForm.querySelector('.btn-primary');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Signing in...';
            submitBtn.disabled = true;

            // Simulation d'une requête
            setTimeout(() => {
                alert('Login successful! (This is a demo)');
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }, 1500);
        });
    }

    // Input focus effects
    const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.01)';
        });

        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });

    // Checkbox animation
    const checkbox = document.getElementById('remember');
    if (checkbox) {
        checkbox.addEventListener('change', function() {
            this.parentElement.style.transform = this.checked ? 'scale(1.05)' : 'scale(1)';
            setTimeout(() => {
                this.parentElement.style.transform = 'scale(1)';
            }, 200);
        });
    }
});

// Password visibility toggle (optional enhancement)
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
    }
}

// Email validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Form validation on input
document.addEventListener('DOMContentLoaded', function() {
    const emailInput = document.getElementById('email');

    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            if (this.value && !validateEmail(this.value)) {
                this.style.borderColor = '#ef4444';
            } else {
                this.style.borderColor = '#e5e7eb';
            }
        });
    }
});
</html>
