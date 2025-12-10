<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>FinTrack - Smart Finance Management</title>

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

            .section {
                padding: 6rem 0;
            }

            .section-header {
                text-align: center;
                margin-bottom: 4rem;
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

            .navbar.scrolled {
                padding: 1rem 0;
                box-shadow: var(--shadow-lg);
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

            .nav-link {
                color: var(--gray-300);
                text-decoration: none;
                font-weight: 500;
                transition: color var(--transition-fast);
                position: relative;
            }

            .nav-link:hover {
                color: var(--lighter);
            }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: -4px;
                left: 0;
                width: 0;
                height: 2px;
                background: var(--gradient-secondary);
                transition: width var(--transition);
            }

            .nav-link:hover::after {
                width: 100%;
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

            .btn-secondary {
                background: rgba(255, 255, 255, 0.1);
                color: var(--lighter);
                border: 1px solid rgba(255, 255, 255, 0.2);
                backdrop-filter: var(--backdrop-blur);
            }

            .btn-secondary:hover {
                background: rgba(255, 255, 255, 0.2);
                transform: translateY(-2px);
            }

            /* ===== Hero Section ===== */
            .hero {
                min-height: 100vh;
                display: flex;
                align-items: center;
                position: relative;
                overflow: hidden;
                padding-top: 80px;
            }

            .hero::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -50%;
                width: 100%;
                height: 100%;
                background: radial-gradient(circle at center, rgba(67, 97, 238, 0.15) 0%, transparent 70%);
                z-index: -1;
            }

            .hero-content {
                max-width: 800px;
                margin: 0 auto;
                text-align: center;
                position: relative;
                z-index: 1;
            }

            .hero-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                background: rgba(76, 201, 240, 0.1);
                border: 1px solid rgba(76, 201, 240, 0.3);
                color: var(--secondary);
                padding: 0.5rem 1.25rem;
                border-radius: var(--radius-full);
                font-size: 0.875rem;
                font-weight: 600;
                margin-bottom: 2rem;
                backdrop-filter: var(--backdrop-blur);
            }

            .hero-title {
                margin-bottom: 1.5rem;
            }

            .hero-subtitle {
                font-size: 1.25rem;
                color: var(--gray-300);
                max-width: 600px;
                margin: 0 auto 3rem;
            }

            .hero-stats {
                display: flex;
                justify-content: center;
                gap: 3rem;
                flex-wrap: wrap;
                margin: 4rem 0;
            }

            .stat-item {
                text-align: center;
            }

            .stat-number {
                font-size: 2.5rem;
                font-weight: 800;
                background: var(--gradient-secondary);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 0.5rem;
            }

            .stat-label {
                color: var(--gray-400);
                font-size: 0.875rem;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            /* ===== Features Section ===== */
            .features {
                background: rgba(26, 26, 46, 0.5);
                backdrop-filter: var(--backdrop-blur);
                border-radius: var(--radius-xl);
                margin: 0 2rem;
                padding: 4rem;
            }

            .features-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
            }

            .feature-card {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: var(--radius-lg);
                padding: 2.5rem;
                transition: all var(--transition);
                position: relative;
                overflow: hidden;
            }

            .feature-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 3px;
                background: var(--gradient-primary);
                transform: scaleX(0);
                transition: transform var(--transition);
            }

            .feature-card:hover {
                transform: translateY(-8px);
                background: rgba(255, 255, 255, 0.08);
                box-shadow: var(--shadow-xl);
            }

            .feature-card:hover::before {
                transform: scaleX(1);
            }

            .feature-icon {
                width: 64px;
                height: 64px;
                background: var(--gradient-primary);
                border-radius: var(--radius-md);
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 1.5rem;
                font-size: 1.5rem;
                color: var(--lighter);
            }

            .feature-title {
                margin-bottom: 1rem;
                color: var(--lighter);
            }

            .feature-description {
                color: var(--gray-300);
                line-height: 1.7;
            }

            /* ===== CTA Section ===== */
            .cta {
                position: relative;
                background: var(--gradient-primary);
                border-radius: var(--radius-xl);
                overflow: hidden;
                margin: 0 2rem;
                padding: 6rem 4rem;
                text-align: center;
            }

            .cta::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100"><path fill="%23ffffff" opacity="0.1" d="M0,60c240,0,480-60,720-60s240,60,480,60s240-60,480-60v100H0Z"/></svg>') bottom center/cover no-repeat;
            }

            .cta-content {
                position: relative;
                z-index: 2;
                max-width: 600px;
                margin: 0 auto;
            }

            .cta-title {
                margin-bottom: 1.5rem;
                color: var(--lighter);
            }

            .cta-description {
                color: rgba(255, 255, 255, 0.9);
                margin-bottom: 3rem;
                font-size: 1.125rem;
            }

            .cta-buttons {
                display: flex;
                gap: 1rem;
                justify-content: center;
                flex-wrap: wrap;
            }

            .cta .btn-primary {
                background: var(--lighter);
                color: var(--primary);
            }

            .cta .btn-secondary {
                background: rgba(255, 255, 255, 0.1);
                color: var(--lighter);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }

            /* ===== Footer ===== */
            .footer {
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                padding: 4rem 0 2rem;
                margin-top: 4rem;
            }

            .footer-content {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 2rem;
            }

            .footer-logo {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                font-size: 1.25rem;
                font-weight: 700;
                color: var(--lighter);
                text-decoration: none;
            }

            .footer-links {
                display: flex;
                gap: 2rem;
            }

            .footer-link {
                color: var(--gray-400);
                text-decoration: none;
                transition: color var(--transition-fast);
            }

            .footer-link:hover {
                color: var(--lighter);
            }

            .footer-bottom {
                text-align: center;
                padding-top: 2rem;
                margin-top: 2rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                color: var(--gray-400);
                font-size: 0.875rem;
            }

            .heart {
                color: var(--accent);
                animation: heartbeat 1.5s ease infinite;
            }

            @keyframes heartbeat {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.1); }
            }

            /* ===== Animations ===== */
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }

            .float-animation {
                animation: float 6s ease-in-out infinite;
            }

            /* ===== Responsive Design ===== */
            @media (max-width: 768px) {
                .container {
                    padding: 0 1rem;
                }
                
                .section {
                    padding: 4rem 0;
                }
                
                .nav-links {
                    display: none;
                }
                
                .hero-stats {
                    gap: 2rem;
                }
                
                .stat-number {
                    font-size: 2rem;
                }
                
                .features, .cta {
                    margin: 0 1rem;
                    padding: 2rem;
                }
                
                .features-grid {
                    grid-template-columns: 1fr;
                }
                
                .cta-buttons {
                    flex-direction: column;
                }
                
                .footer-content {
                    flex-direction: column;
                    text-align: center;
                }
                
                .footer-links {
                    flex-wrap: wrap;
                    justify-content: center;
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
        <nav class="navbar" id="navbar">
            <div class="container nav-container">
                <a href="#" class="nav-logo">
                    <div class="nav-logo-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <span>FinTrack</span>
                </a>
                
                <div class="nav-links">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Log In</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="fas fa-rocket"></i>
                            Get Started
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero section">
            <div class="container">
                <div class="hero-content">
                    <!-- <div class="hero-badge animate__animated animate__fadeInUp">
                        <i class="fas fa-bolt"></i>
                        <span>Trusted by 100K+ Users Worldwide</span>
                    </div> -->
                    
                    <h1 class="hero-title animate__animated animate__fadeInUp animate__delay-1s">
                        Take Control of Your<br>
                        <span class="text-gradient text-glow">Financial Future</span>
                    </h1>
                    
                    <p class="hero-subtitle animate__animated animate__fadeInUp animate__delay-2s">
                        Track expenses, monitor income, and achieve your financial goals with our 
                        intuitive personal finance management platform.
                    </p>
                    
                    <!-- <div class="hero-stats animate__animated animate__fadeInUp animate__delay-3s">
                        <div class="stat-item float-animation">
                            <div class="stat-number">100K+</div>
                            <div class="stat-label">Users Trusted</div>
                        </div>
                        <div class="stat-item float-animation" style="animation-delay: 0.2s">
                            <div class="stat-number">$10M+</div>
                            <div class="stat-label">Tracked</div>
                        </div>
                        <div class="stat-item float-animation" style="animation-delay: 0.4s">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Secure Access</div>
                        </div>
                    </div> -->
                    
                    <div class="cta-buttons animate__animated animate__fadeInUp animate__delay-4s">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                <i class="fas fa-rocket"></i>
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                <i class="fas fa-rocket"></i>
                                Start Free Trial
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-secondary">
                                <i class="fas fa-sign-in-alt"></i>
                                Sign In
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="section">
            <div class="container">
                <div class="section-header">
                    <h2 class="animate__animated animate__fadeInUp">Powerful Features for <span class="text-gradient">Smart Finance</span></h2>
                    <p class="hero-subtitle animate__animated animate__fadeInUp animate__delay-1s">
                        Everything you need to manage your finances effectively
                    </p>
                </div>
                
                <div class="features">
                    <div class="features-grid">
                        <!-- Feature 1 -->
                        <div class="feature-card animate__animated animate__fadeInUp">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3 class="feature-title">Smart Analytics</h3>
                            <p class="feature-description">
                                Visualize your spending patterns with interactive charts and get 
                                personalized insights to optimize your budget effectively.
                            </p>
                        </div>
                        
                        <!-- Feature 2 -->
                        <div class="feature-card animate__animated animate__fadeInUp animate__delay-1s">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3 class="feature-title">Bank-Level Security</h3>
                            <p class="feature-description">
                                Your financial data is protected with enterprise-grade encryption 
                                and multi-factor authentication for maximum security.
                            </p>
                        </div>
                        
                        <!-- Feature 3 -->
                        <div class="feature-card animate__animated animate__fadeInUp animate__delay-2s">
                            <div class="feature-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h3 class="feature-title">Anywhere Access</h3>
                            <p class="feature-description">
                                Manage your finances on the go with our responsive web app that 
                                works perfectly on all your devices.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="section">
            <div class="container">
                <div class="cta">
                    <div class="cta-content">
                        <h2 class="cta-title animate__animated animate__fadeInUp">
                            Start Your Financial Journey Today
                        </h2>
                        <p class="cta-description animate__animated animate__fadeInUp animate__delay-1s">
                            Join thousands of users who have transformed their financial lives with FinTrack
                        </p>
                        <div class="cta-buttons animate__animated animate__fadeInUp animate__delay-2s">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-chart-line"></i>
                                    View Dashboard
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-primary">
                                    <i class="fas fa-gem"></i>
                                    Start Free Trial
                                </a>
                                <a href="{{ route('login') }}" class="btn btn-secondary">
                                    <i class="fas fa-user-check"></i>
                                    Sign In to Account
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <a href="#" class="footer-logo">
                        <div class="nav-logo-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <span>FinTrack</span>
                    </a>
                    
                    <div class="footer-links">
                        <a href="#" class="footer-link">Privacy Policy</a>
                        <a href="#" class="footer-link">Terms of Service</a>
                        <a href="#" class="footer-link">Contact Us</a>
                        <a href="#" class="footer-link">Support</a>
                    </div>
                </div>
                
                <div class="footer-bottom">
                    <p>
                        © 2024 FinTrack. All rights reserved. | 
                        <span class="heart"><i class="fas fa-heart"></i></span> 
                        Built for smart financial management
                    </p>
                </div>
            </div>
        </footer>

        <!-- JavaScript -->
        <script>
            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                const navbar = document.getElementById('navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            // Add animation classes on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    }
                });
            }, observerOptions);

            // Observe elements for animation
            document.querySelectorAll('.feature-card, .section-header, .cta-content').forEach(el => {
                observer.observe(el);
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        </script>
    </body>
</html>