<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' | ' : '' }}FinTrack - Smart Finance Management</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <!-- Animate.css for animations -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

        <style>
            /* ===== CSS Variables ===== */
            :root {
                /* Color Palette */
                --primary: #4361ee;
                --primary-dark: #3a0ca3;
                --primary-light: #4895ef;
                --secondary: #4cc9f0;
                --accent: #f72585;
                --success: #06d6a0;
                --warning: #ffd166;
                --danger: #ef476f;
                
                /* Neutral Colors */
                --dark: #1a1a2e;
                --darker: #0f1020;
                --light: #f8f9fa;
                --lighter: #ffffff;
                --gray-100: #f1f5f9;
                --gray-200: #e2e8f0;
                --gray-300: #cbd5e1;
                --gray-400: #94a3b8;
                --gray-500: #64748b;
                --gray-600: #475569;
                
                /* Gradients */
                --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
                --gradient-secondary: linear-gradient(135deg, var(--secondary) 0%, var(--primary-light) 100%);
                --gradient-accent: linear-gradient(135deg, var(--accent) 0%, #b5179e 100%);
                --gradient-dark: linear-gradient(135deg, var(--dark) 0%, var(--darker) 100%);
                
                /* Shadows */
                --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
                --shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
                --shadow-md: 0 6px 12px rgba(0,0,0,0.08);
                --shadow-lg: 0 10px 25px rgba(0,0,0,0.1);
                --shadow-xl: 0 20px 40px rgba(0,0,0,0.12);
                --shadow-xxl: 0 25px 50px rgba(0,0,0,0.15);
                
                /* Effects */
                --glass-bg: rgba(255, 255, 255, 0.1);
                --glass-border: rgba(255, 255, 255, 0.2);
                --backdrop-blur: blur(12px);
                
                /* Typography */
                --font-heading: 'Manrope', sans-serif;
                --font-body: 'Inter', sans-serif;
                
                /* Border Radius */
                --radius-sm: 8px;
                --radius-md: 12px;
                --radius-lg: 16px;
                --radius-xl: 24px;
                --radius-full: 9999px;
                
                /* Transitions */
                --transition-fast: 150ms ease;
                --transition: 300ms ease;
                --transition-slow: 500ms ease;
            }

            /* ===== Reset & Base Styles ===== */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                font-family: var(--font-body);
                background: var(--gradient-dark);
                color: var(--light);
                min-height: 100vh;
                overflow-x: hidden;
                line-height: 1.6;
            }

            /* ===== Typography ===== */
            h1, h2, h3, h4, h5, h6 {
                font-family: var(--font-heading);
                font-weight: 700;
                line-height: 1.2;
            }

            h1 {
                font-size: clamp(2.5rem, 5vw, 4rem);
            }

            h2 {
                font-size: clamp(2rem, 4vw, 3rem);
            }

            h3 {
                font-size: clamp(1.5rem, 3vw, 2rem);
            }

            .text-gradient {
                background: var(--gradient-secondary);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                color: transparent;
            }

            .text-glow {
                text-shadow: 0 0 20px rgba(76, 201, 240, 0.5);
            }

            /* ===== Layout ===== */
            .container {
                width: 100%;
                max-width: 1280px;
                margin: 0 auto;
                padding: 0 2rem;
            }

            .login-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
                position: relative;
                overflow: hidden;
            }

            .login-container::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -50%;
                width: 100%;
                height: 100%;
                background: radial-gradient(circle at center, rgba(67, 97, 238, 0.15) 0%, transparent 70%);
                z-index: -1;
                animation: pulse 8s ease-in-out infinite;
            }

            @keyframes pulse {
                0%, 100% { opacity: 0.5; transform: scale(1); }
                50% { opacity: 0.8; transform: scale(1.1); }
            }

            /* ===== Navigation ===== */
            .navbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 1000;
                padding: 1.5rem 0;
                background: rgba(26, 26, 46, 0.95);
                backdrop-filter: var(--backdrop-blur);
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                transition: all var(--transition);
            }

            .nav-container {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .nav-logo {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                text-decoration: none;
                font-weight: 800;
                font-size: 1.5rem;
                color: var(--lighter);
            }

            .nav-logo-icon {
                width: 40px;
                height: 40px;
                background: var(--gradient-primary);
                border-radius: var(--radius-md);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .nav-links {
                display: flex;
                gap: 2rem;
                align-items: center;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                padding: 0.875rem 2rem;
                border-radius: var(--radius-full);
                font-weight: 600;
                text-decoration: none;
                border: none;
                cursor: pointer;
                transition: all var(--transition);
                position: relative;
                overflow: hidden;
            }

            .btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s ease;
            }

            .btn:hover::before {
                left: 100%;
            }

            .btn-primary {
                background: var(--gradient-primary);
                color: var(--lighter);
                box-shadow: var(--shadow);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: var(--shadow-lg);
            }

            /* ===== Login Card ===== */
            .login-card {
                width: 100%;
                max-width: 480px;
                background: rgba(26, 26, 46, 0.8);
                backdrop-filter: var(--backdrop-blur);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: var(--radius-xl);
                padding: 3rem;
                box-shadow: var(--shadow-xxl);
                position: relative;
                overflow: hidden;
                z-index: 1;
            }

            .login-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: var(--gradient-primary);
                z-index: 2;
            }

            .login-header {
                text-align: center;
                margin-bottom: 2.5rem;
            }

            .login-logo {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 1rem;
                margin-bottom: 1.5rem;
            }

            .login-logo-icon {
                width: 60px;
                height: 60px;
                background: var(--gradient-primary);
                border-radius: var(--radius-lg);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
                color: var(--lighter);
            }

            .login-title {
                font-size: 2rem;
                margin-bottom: 0.5rem;
                color: var(--lighter);
            }

            .login-subtitle {
                color: var(--gray-400);
                font-size: 1rem;
            }

            /* ===== Form Styles ===== */
            .form-group {
                margin-bottom: 1.5rem;
            }

            .form-label {
                display: block;
                margin-bottom: 0.5rem;
                color: var(--gray-300);
                font-weight: 500;
                font-size: 0.875rem;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .input-group {
                position: relative;
            }

            .input-icon {
                position: absolute;
                left: 1rem;
                top: 50%;
                transform: translateY(-50%);
                color: var(--gray-400);
                z-index: 1;
            }

            .form-input {
                width: 100%;
                padding: 1rem 1rem 1rem 3rem;
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: var(--radius-lg);
                color: var(--lighter);
                font-size: 1rem;
                transition: all var(--transition);
            }

            .form-input:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
                background: rgba(255, 255, 255, 0.08);
            }

            .form-input.error {
                border-color: var(--danger);
                box-shadow: 0 0 0 3px rgba(239, 71, 111, 0.1);
            }

            .password-toggle {
                position: absolute;
                right: 1rem;
                top: 50%;
                transform: translateY(-50%);
                background: none;
                border: none;
                color: var(--gray-400);
                cursor: pointer;
                padding: 0.25rem;
                transition: color var(--transition-fast);
            }

            .password-toggle:hover {
                color: var(--lighter);
            }

            .error-message {
                color: var(--danger);
                font-size: 0.875rem;
                margin-top: 0.25rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            /* ===== Checkbox ===== */
            .checkbox-group {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                margin-bottom: 1.5rem;
            }

            .checkbox-container {
                position: relative;
                display: flex;
                align-items: center;
                cursor: pointer;
            }

            .checkbox-input {
                position: absolute;
                opacity: 0;
                cursor: pointer;
                height: 0;
                width: 0;
            }

            .checkmark {
                position: relative;
                height: 20px;
                width: 20px;
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: var(--radius-sm);
                transition: all var(--transition);
            }

            .checkbox-input:checked ~ .checkmark {
                background: var(--gradient-primary);
                border-color: transparent;
            }

            .checkmark::after {
                content: '';
                position: absolute;
                display: none;
                left: 7px;
                top: 3px;
                width: 5px;
                height: 10px;
                border: solid var(--lighter);
                border-width: 0 2px 2px 0;
                transform: rotate(45deg);
            }

            .checkbox-input:checked ~ .checkmark::after {
                display: block;
            }

            .checkbox-label {
                color: var(--gray-300);
                font-size: 0.875rem;
                cursor: pointer;
            }

            /* ===== Login Button ===== */
            .login-btn {
                width: 100%;
                padding: 1rem;
                background: var(--gradient-primary);
                color: var(--lighter);
                border: none;
                border-radius: var(--radius-lg);
                font-size: 1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all var(--transition);
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.75rem;
                margin-bottom: 1.5rem;
            }

            .login-btn:hover {
                transform: translateY(-2px);
                box-shadow: var(--shadow-lg);
            }

            .login-btn:active {
                transform: translateY(0);
            }

            /* ===== Links ===== */
            .form-links {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 2rem;
                padding-top: 1.5rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .form-link {
                color: var(--gray-400);
                text-decoration: none;
                font-size: 0.875rem;
                transition: color var(--transition-fast);
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .form-link:hover {
                color: var(--lighter);
            }

            .register-link {
                text-align: center;
                padding-top: 1.5rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .register-text {
                color: var(--gray-400);
                margin-bottom: 1rem;
            }

            .btn-outline {
                background: transparent;
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: var(--lighter);
            }

            .btn-outline:hover {
                background: rgba(255, 255, 255, 0.1);
                border-color: rgba(255, 255, 255, 0.3);
            }

            /* ===== Footer ===== */
            .footer {
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                padding: 2rem 0;
                text-align: center;
                color: var(--gray-400);
                font-size: 0.875rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                background: rgba(26, 26, 46, 0.8);
                backdrop-filter: var(--backdrop-blur);
            }

            .heart {
                color: var(--accent);
                animation: heartbeat 1.5s ease infinite;
                display: inline-block;
            }

            @keyframes heartbeat {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.1); }
            }

            /* ===== Animations ===== */
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }

            .float-animation {
                animation: float 4s ease-in-out infinite;
            }

            /* ===== Particles Background ===== */
            .particles {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: 0;
            }

            .particle {
                position: absolute;
                background: var(--gradient-secondary);
                border-radius: 50%;
                opacity: 0.3;
            }

            /* ===== Responsive Design ===== */
            @media (max-width: 768px) {
                .container {
                    padding: 0 1rem;
                }
                
                .login-container {
                    padding: 1rem;
                }
                
                .login-card {
                    padding: 2rem;
                    margin: 1rem;
                }
                
                .nav-links {
                    gap: 1rem;
                }
                
                .form-links {
                    flex-direction: column;
                    gap: 1rem;
                    align-items: flex-start;
                }
                
                .footer {
                    position: relative;
                    margin-top: 2rem;
                }
            }

            /* ===== Custom Scrollbar ===== */
            ::-webkit-scrollbar {
                width: 10px;
            }

            ::-webkit-scrollbar-track {
                background: var(--dark);
            }

            ::-webkit-scrollbar-thumb {
                background: var(--gradient-primary);
                border-radius: var(--radius-full);
            }

            ::-webkit-scrollbar-thumb:hover {
                background: var(--primary-light);
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar">
            <div class="container nav-container">
                <a href="{{ url('/') }}" class="nav-logo">
                    <div class="nav-logo-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <span>FinTrack</span>
                </a>
                
                <div class="nav-links">
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        <i class="fas fa-rocket"></i>
                        Get Started
                    </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="login-container">
            <!-- Animated Background Particles -->
            <div class="particles" id="particles"></div>
            
            <!-- Login Card -->
            <div class="login-card animate__animated animate__fadeInUp">
                <div class="login-header">
                    <div class="login-logo float-animation">
                        <div class="login-logo-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                    <h1 class="login-title">FinTrack</h1>
                    <p class="login-subtitle">Welcome back! Sign in to your account</p>
                </div>

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    <!-- Email Field -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="admin@gmail.com"
                                   class="form-input @error('email') error @enderror"
                                   required 
                                   autocomplete="email" 
                                   autofocus>
                        </div>
                        @error('email')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Enter your password"
                                   class="form-input @error('password') error @enderror"
                                   required 
                                   autocomplete="current-password">
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="form-links">
                        <label class="checkbox-container">
                            <input type="checkbox" 
                                   name="remember" 
                                   id="remember" 
                                   {{ old('remember') ? 'checked' : '' }}
                                   class="checkbox-input">
                            <span class="checkmark"></span>
                            <span class="checkbox-label">Remember me</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="form-link">
                                <i class="fas fa-key"></i>
                                Forgot your password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="login-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        LOG IN
                    </button>

                    <!-- Register Link -->
                    @if (Route::has('register'))
                        <div class="register-link">
                            <p class="register-text">Don't have an account?</p>
                            <a href="{{ route('register') }}" class="btn btn-outline">
                                <i class="fas fa-user-plus"></i>
                                Create Account
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <p>
                    © 2024 FinTrack. All rights reserved. | 
                    <span class="heart"><i class="fas fa-heart"></i></span> 
                    Smart Finance Management
                </p>
            </div>
        </footer>

        <!-- JavaScript -->
        <script>
            // Password visibility toggle
            document.getElementById('togglePassword').addEventListener('click', function() {
                const passwordInput = document.getElementById('password');
                const icon = this.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });

            // Form validation animation
            const form = document.getElementById('loginForm');
            const inputs = form.querySelectorAll('.form-input');

            inputs.forEach(input => {
                // Add focus effect
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });

                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });

                // Real-time validation
                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.remove('error');
                    }
                });
            });

            // Form submission animation
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('.login-btn');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in...';
                submitBtn.disabled = true;
            });

            // Create animated background particles
            function createParticles() {
                const particlesContainer = document.getElementById('particles');
                const particleCount = 20;

                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.classList.add('particle');
                    
                    // Random size between 2-8px
                    const size = Math.random() * 6 + 2;
                    particle.style.width = `${size}px`;
                    particle.style.height = `${size}px`;
                    
                    // Random position
                    particle.style.left = `${Math.random() * 100}%`;
                    particle.style.top = `${Math.random() * 100}%`;
                    
                    // Random animation
                    const duration = Math.random() * 10 + 10;
                    const delay = Math.random() * 5;
                    particle.style.animation = `float ${duration}s ease-in-out ${delay}s infinite`;
                    
                    // Random opacity
                    particle.style.opacity = Math.random() * 0.3 + 0.1;
                    
                    particlesContainer.appendChild(particle);
                }
            }

            // Initialize particles
            document.addEventListener('DOMContentLoaded', createParticles);

            // Add ripple effect to buttons
            document.querySelectorAll('.btn, .login-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    const x = e.clientX - e.target.getBoundingClientRect().left;
                    const y = e.clientY - e.target.getBoundingClientRect().top;
                    
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple');
                    ripple.style.left = `${x}px`;
                    ripple.style.top = `${y}px`;
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Add CSS for ripple effect
            const style = document.createElement('style');
            style.textContent = `
                .ripple {
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.3);
                    transform: scale(0);
                    animation: ripple-animation 0.6s linear;
                    pointer-events: none;
                }
                
                @keyframes ripple-animation {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                
                .btn, .login-btn {
                    position: relative;
                    overflow: hidden;
                }
            `;
            document.head.appendChild(style);
        </script>
    </body>
</html>