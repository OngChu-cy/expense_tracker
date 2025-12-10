<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Register | FinTrack - Smart Finance Management</title>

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
                --gradient-success: linear-gradient(135deg, var(--success) 0%, #04b484 100%);
                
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
                font-size: clamp(2rem, 4vw, 3rem);
            }

            h2 {
                font-size: clamp(1.5rem, 3vw, 2.5rem);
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

            .register-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
                position: relative;
                overflow: hidden;
            }

            .register-container::before {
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

            /* ===== Register Card ===== */
            .register-card {
                width: 100%;
                max-width: 520px;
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

            .register-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: var(--gradient-success);
                z-index: 2;
            }

            .register-header {
                text-align: center;
                margin-bottom: 2.5rem;
            }

            .register-logo {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 1rem;
                margin-bottom: 1.5rem;
            }

            .register-logo-icon {
                width: 60px;
                height: 60px;
                background: var(--gradient-success);
                border-radius: var(--radius-lg);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
                color: var(--lighter);
            }

            .register-title {
                font-size: 2rem;
                margin-bottom: 0.5rem;
                color: var(--lighter);
            }

            .register-subtitle {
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
                border-color: var(--success);
                box-shadow: 0 0 0 3px rgba(6, 214, 160, 0.1);
                background: rgba(255, 255, 255, 0.08);
            }

            .form-input.error {
                border-color: var(--danger);
                box-shadow: 0 0 0 3px rgba(239, 71, 111, 0.1);
            }

            .form-input.success {
                border-color: var(--success);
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
                z-index: 2;
            }

            .password-toggle:hover {
                color: var(--lighter);
            }

            .password-strength {
                margin-top: 0.5rem;
                height: 4px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: var(--radius-full);
                overflow: hidden;
                position: relative;
            }

            .password-strength-meter {
                height: 100%;
                width: 0%;
                background: var(--gradient-primary);
                border-radius: var(--radius-full);
                transition: width var(--transition-slow), background var(--transition);
            }

            .strength-text {
                font-size: 0.75rem;
                color: var(--gray-400);
                margin-top: 0.25rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .strength-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: var(--gray-400);
                display: inline-block;
            }

            .strength-dot.active {
                background: var(--success);
            }

            .error-message {
                color: var(--danger);
                font-size: 0.875rem;
                margin-top: 0.25rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .success-message {
                color: var(--success);
                font-size: 0.875rem;
                margin-top: 0.25rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            /* ===== Terms & Conditions ===== */
            .terms-group {
                margin: 2rem 0;
                padding: 1.5rem;
                background: rgba(255, 255, 255, 0.05);
                border-radius: var(--radius-lg);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .checkbox-container {
                display: flex;
                align-items: flex-start;
                gap: 1rem;
                cursor: pointer;
            }

            .checkbox-input {
                margin-top: 0.25rem;
                appearance: none;
                width: 20px;
                height: 20px;
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: var(--radius-sm);
                position: relative;
                cursor: pointer;
                transition: all var(--transition);
            }

            .checkbox-input:checked {
                background: var(--gradient-success);
                border-color: transparent;
            }

            .checkbox-input:checked::after {
                content: '✓';
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                color: var(--lighter);
                font-size: 0.75rem;
                font-weight: bold;
            }

            .terms-label {
                color: var(--gray-300);
                font-size: 0.875rem;
                line-height: 1.5;
            }

            .terms-link {
                color: var(--secondary);
                text-decoration: none;
                transition: color var(--transition-fast);
            }

            .terms-link:hover {
                color: var(--lighter);
                text-decoration: underline;
            }

            /* ===== Register Button ===== */
            .register-btn {
                width: 100%;
                padding: 1rem;
                background: var(--gradient-success);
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

            .register-btn:hover:not(:disabled) {
                transform: translateY(-2px);
                box-shadow: var(--shadow-lg);
            }

            .register-btn:disabled {
                opacity: 0.6;
                cursor: not-allowed;
            }

            .register-btn:active {
                transform: translateY(0);
            }

            /* ===== Links ===== */
            .form-links {
                display: flex;
                justify-content: center;
                align-items: center;
                margin-top: 2rem;
                padding-top: 2rem;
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

            /* ===== Features Preview ===== */
            .features-preview {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
                margin: 2rem 0;
            }

            .feature-preview {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 1rem;
                background: rgba(255, 255, 255, 0.05);
                border-radius: var(--radius-md);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .feature-preview-icon {
                width: 36px;
                height: 36px;
                background: rgba(76, 201, 240, 0.1);
                border-radius: var(--radius-md);
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--secondary);
            }

            .feature-preview-text {
                font-size: 0.875rem;
                color: var(--gray-300);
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

            @keyframes checkmark {
                0% { transform: scale(0); opacity: 0; }
                50% { transform: scale(1.2); }
                100% { transform: scale(1); opacity: 1; }
            }

            .checkmark-animation {
                animation: checkmark 0.3s ease-out;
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

            /* ===== Progress Steps ===== */
            .progress-steps {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 2.5rem;
                position: relative;
            }

            .progress-steps::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 2rem;
                right: 2rem;
                height: 2px;
                background: rgba(255, 255, 255, 0.1);
                transform: translateY(-50%);
                z-index: 1;
            }

            .step {
                position: relative;
                z-index: 2;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
            }

            .step-circle {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
                border: 2px solid rgba(255, 255, 255, 0.2);
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--gray-400);
                font-weight: 600;
                transition: all var(--transition);
            }

            .step.active .step-circle {
                background: var(--gradient-success);
                border-color: transparent;
                color: var(--lighter);
                transform: scale(1.1);
            }

            .step-label {
                font-size: 0.75rem;
                color: var(--gray-400);
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .step.active .step-label {
                color: var(--lighter);
            }

            /* ===== Responsive Design ===== */
            @media (max-width: 768px) {
                .container {
                    padding: 0 1rem;
                }
                
                .register-container {
                    padding: 1rem;
                }
                
                .register-card {
                    padding: 2rem;
                    margin: 1rem;
                }
                
                .nav-links {
                    gap: 1rem;
                }
                
                .features-preview {
                    grid-template-columns: 1fr;
                }
                
                .progress-steps {
                    gap: 1rem;
                }
                
                .progress-steps::before {
                    display: none;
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
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Sign In
                    </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="register-container">
            <!-- Animated Background Particles -->
            <div class="particles" id="particles"></div>
            
            <!-- Register Card -->
            <div class="register-card animate__animated animate__fadeInUp">
                <div class="register-header">
                    <div class="register-logo float-animation">
                        <div class="register-logo-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                    </div>
                    <h1 class="register-title">Create Account</h1>
                    <p class="register-subtitle">Join FinTrack and take control of your finances</p>
                </div>

                <!-- Progress Steps -->
                <!-- <div class="progress-steps">
                    <div class="step active">
                        <div class="step-circle">1</div>
                        <div class="step-label">Details</div>
                    </div>
                    <div class="step">
                        <div class="step-circle">2</div>
                        <div class="step-label">Security</div>
                    </div>
                    <div class="step">
                        <div class="step-circle">3</div>
                        <div class="step-label">Complete</div>
                    </div>
                </div> -->

                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf

                    <!-- Name Field -->
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <div class="input-group">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   placeholder="John Doe"
                                   class="form-input @error('name') error @enderror"
                                   required 
                                   autofocus 
                                   autocomplete="name">
                        </div>
                        @error('name')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="john@example.com"
                                   class="form-input @error('email') error @enderror"
                                   required 
                                   autocomplete="email">
                        </div>
                        @error('email')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        @if(!$errors->has('email') && old('email'))
                            <div class="success-message">
                                <i class="fas fa-check-circle"></i>
                                Email available
                            </div>
                        @endif
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Create a strong password"
                                   class="form-input @error('password') error @enderror"
                                   required 
                                   autocomplete="new-password">
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="password-strength-meter" id="passwordStrength"></div>
                        </div>
                        <div class="strength-text" id="strengthText">
                            <span class="strength-dot"></span>
                            <span class="strength-dot"></span>
                            <span class="strength-dot"></span>
                            <span class="strength-dot"></span>
                            <span id="strengthLabel">Password strength</span>
                        </div>
                        @error('password')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="Confirm your password"
                                   class="form-input"
                                   required 
                                   autocomplete="new-password">
                            <button type="button" class="password-toggle" id="toggleConfirmPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="strength-text" id="passwordMatch">
                            <i class="fas fa-times"></i>
                            <span>Passwords must match</span>
                        </div>
                        @error('password_confirmation')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Features Preview -->
                    <!-- <div class="features-preview animate__animated animate__fadeInUp animate__delay-1s">
                        <div class="feature-preview">
                            <div class="feature-preview-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="feature-preview-text">Smart Analytics</div>
                        </div>
                        <div class="feature-preview">
                            <div class="feature-preview-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="feature-preview-text">Bank-Level Security</div>
                        </div>
                        <div class="feature-preview">
                            <div class="feature-preview-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="feature-preview-text">Anywhere Access</div>
                        </div>
                        <div class="feature-preview">
                            <div class="feature-preview-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div class="feature-preview-text">Real-time Updates</div>
                        </div>
                    </div> -->

                    <!-- Terms & Conditions -->
                    <div class="terms-group">
                        <label class="checkbox-container">
                            <input type="checkbox" 
                                   id="terms" 
                                   name="terms"
                                   class="checkbox-input"
                                   required>
                            <span class="terms-label">
                                I agree to the <a href="#" class="terms-link">Terms of Service</a> and <a href="#" class="terms-link">Privacy Policy</a>. I understand that FinTrack will process my information in accordance with these terms.
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="register-btn" id="registerBtn">
                        <i class="fas fa-user-plus"></i>
                        CREATE ACCOUNT
                    </button>

                    <!-- Login Link -->
                    <div class="form-links">
                        <a href="{{ route('login') }}" class="form-link">
                            <i class="fas fa-sign-in-alt"></i>
                            Already have an account? Sign In
                        </a>
                    </div>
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
            // Password visibility toggles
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

            document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
                const confirmInput = document.getElementById('password_confirmation');
                const icon = this.querySelector('i');
                
                if (confirmInput.type === 'password') {
                    confirmInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    confirmInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });

            // Password strength checker
            const passwordInput = document.getElementById('password');
            const passwordStrength = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('strengthLabel');
            const strengthDots = document.querySelectorAll('.strength-dot');
            const passwordMatch = document.getElementById('passwordMatch');

            function checkPasswordStrength(password) {
                let strength = 0;
                
                // Length check
                if (password.length >= 8) strength++;
                if (password.length >= 12) strength++;
                
                // Complexity checks
                if (/[A-Z]/.test(password)) strength++;
                if (/[a-z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;
                
                // Cap strength at 5
                strength = Math.min(strength, 5);
                
                return strength;
            }

            function updatePasswordStrength() {
                const password = passwordInput.value;
                const strength = checkPasswordStrength(password);
                
                // Update strength meter
                const percentage = (strength / 5) * 100;
                passwordStrength.style.width = `${percentage}%`;
                
                // Update strength label and color
                let strengthLabel = '';
                let strengthColor = '';
                
                if (strength === 0) {
                    strengthLabel = 'Very Weak';
                    strengthColor = '#ef476f';
                } else if (strength <= 2) {
                    strengthLabel = 'Weak';
                    strengthColor = '#ffd166';
                } else if (strength === 3) {
                    strengthLabel = 'Good';
                    strengthColor = '#06d6a0';
                } else {
                    strengthLabel = 'Strong';
                    strengthColor = '#06d6a0';
                }
                
                passwordStrength.style.background = `linear-gradient(135deg, ${strengthColor} 0%, ${strengthColor}80 100%)`;
                strengthText.textContent = strengthLabel;
                
                // Update dots
                strengthDots.forEach((dot, index) => {
                    if (index < strength) {
                        dot.classList.add('active');
                        dot.style.background = strengthColor;
                    } else {
                        dot.classList.remove('active');
                        dot.style.background = '';
                    }
                });
            }

            // Check password match
            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = document.getElementById('password_confirmation').value;
                
                if (confirmPassword.length === 0) {
                    passwordMatch.innerHTML = '<i class="fas fa-times"></i><span>Confirm your password</span>';
                    passwordMatch.style.color = 'var(--gray-400)';
                    return false;
                }
                
                if (password === confirmPassword && password.length > 0) {
                    passwordMatch.innerHTML = '<i class="fas fa-check"></i><span>Passwords match</span>';
                    passwordMatch.style.color = 'var(--success)';
                    return true;
                } else {
                    passwordMatch.innerHTML = '<i class="fas fa-times"></i><span>Passwords do not match</span>';
                    passwordMatch.style.color = 'var(--danger)';
                    return false;
                }
            }

            // Event listeners for password validation
            passwordInput.addEventListener('input', function() {
                updatePasswordStrength();
                checkPasswordMatch();
            });

           