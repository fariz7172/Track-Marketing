<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Track Vehicle') }} - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            :root {
                --primary-50: #E8F4FD;
                --primary-100: #D1E9FB;
                --primary-200: #B8D4E8;
                --primary-300: #8CBAD9;
                --primary-400: #5E9DC5;
                --primary-500: #4A90B8;
                --primary-600: #3A7399;
                --primary-700: #2D5A78;
                
                --secondary-50: #E8F4E8;
                --secondary-100: #D4E8D4;
                --secondary-200: #A8C8A8;
                --secondary-300: #7DAE7D;
                
                --accent-50: #FFF0ED;
                --accent-100: #FFD9D1;
                --accent-200: #FFB5A7;
                --accent-300: #F4978E;
                --accent-400: #E8776C;
            }
            
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, var(--primary-50) 0%, #F8FAFC 50%, var(--secondary-50) 100%);
                min-height: 100vh;
                overflow-x: hidden;
            }

            /* Floating Background Shapes */
            .floating-shape {
                position: fixed;
                border-radius: 50%;
                opacity: 0.4;
                animation: float 6s ease-in-out infinite;
                z-index: 0;
            }
            
            .floating-shape-1 {
                width: 300px;
                height: 300px;
                background: linear-gradient(135deg, var(--primary-200), var(--primary-100));
                top: -100px;
                left: -100px;
                animation-delay: 0s;
            }
            
            .floating-shape-2 {
                width: 200px;
                height: 200px;
                background: linear-gradient(135deg, var(--secondary-200), var(--secondary-100));
                top: 20%;
                right: -50px;
                animation-delay: 2s;
            }
            
            .floating-shape-3 {
                width: 150px;
                height: 150px;
                background: linear-gradient(135deg, var(--accent-200), var(--accent-100));
                bottom: 20%;
                left: 10%;
                animation-delay: 4s;
            }
            
            .floating-shape-4 {
                width: 100px;
                height: 100px;
                background: linear-gradient(135deg, var(--primary-300), var(--primary-200));
                bottom: 10%;
                right: 20%;
                animation-delay: 1s;
            }
            
            @keyframes float {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(5deg); }
            }

            /* Grain Overlay */
            .grain-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: 1000;
                opacity: 0.03;
                background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
            }

            .auth-container {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 2rem 1rem;
                position: relative;
                z-index: 1;
            }

            .logo-section {
                margin-bottom: 2rem;
                text-align: center;
            }

            .logo {
                display: inline-flex;
                align-items: center;
                gap: 0.75rem;
                text-decoration: none;
            }

            .logo-icon {
                width: 48px;
                height: 48px;
                background: linear-gradient(135deg, var(--primary-500), var(--primary-400));
                border-radius: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                box-shadow: 0 4px 15px rgba(74, 144, 184, 0.3);
            }

            .logo-text {
                font-size: 1.5rem;
                font-weight: 700;
                color: var(--primary-700);
            }

            .auth-card {
                width: 100%;
                max-width: 420px;
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(20px);
                border-radius: 24px;
                padding: 2.5rem;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
                border: 1px solid rgba(255, 255, 255, 0.8);
                animation: fadeInUp 0.6s ease;
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .auth-card h2 {
                font-size: 1.5rem;
                font-weight: 700;
                color: #1E293B;
                margin-bottom: 0.5rem;
                text-align: center;
            }

            .auth-card p {
                color: #64748B;
                text-align: center;
                margin-bottom: 2rem;
            }

            .back-link {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                color: #64748B;
                text-decoration: none;
                font-size: 0.875rem;
                margin-top: 1.5rem;
                transition: color 0.3s;
            }

            .back-link:hover {
                color: var(--primary-600);
            }
        </style>
    </head>
    <body class="antialiased">
        <!-- Grain Overlay -->
        <div class="grain-overlay"></div>
        
        <!-- Floating Shapes -->
        <div class="floating-shape floating-shape-1"></div>
        <div class="floating-shape floating-shape-2"></div>
        <div class="floating-shape floating-shape-3"></div>
        <div class="floating-shape floating-shape-4"></div>

        <div class="auth-container">
            <!-- Logo -->
            <div class="logo-section">
                <a href="/" class="logo">
                    <div class="logo-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="logo-text">Track Vehicle</span>
                </a>
            </div>

            <!-- Auth Card -->
            <div class="auth-card">
                <h2>Selamat Datang</h2>
                <p>Masuk ke akun Anda untuk melanjutkan</p>
                
                {{ $slot }}
            </div>

            <!-- Back Link -->
            <a href="/" class="back-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    </body>
</html>
