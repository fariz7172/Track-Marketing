<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Track vehicle') }} - Smart Fleet Tracking</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            /* App Colors */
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
        
        /* Lofi Floating Elements */
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.4;
            animation: float 6s ease-in-out infinite;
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
        
        /* Lofi Grain Overlay */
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
        
        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        
        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-400));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 4px 15px rgba(74, 144, 184, 0.3);
        }
        
        .logo-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-700);
        }
        
        .nav-links {
            display: none;
            gap: 2rem;
        }
        
        @media (min-width: 768px) {
            .nav-links {
                display: flex;
            }
        }
        
        .nav-link {
            text-decoration: none;
            color: #64748B;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-link:hover {
            color: var(--primary-600);
        }
        
        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .btn {
            padding: 0.625rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
        }
        
        .btn-ghost {
            color: #64748B;
        }
        
        .btn-ghost:hover {
            color: var(--primary-600);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-500), var(--primary-400));
            color: white;
            box-shadow: 0 4px 15px rgba(74, 144, 184, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 144, 184, 0.4);
        }
        
        /* Hero Section */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 6rem 1.5rem 4rem;
        }
        
        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem;
            align-items: center;
        }
        
        @media (min-width: 1024px) {
            .hero-content {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        .hero-text {
            text-align: center;
        }
        
        @media (min-width: 1024px) {
            .hero-text {
                text-align: left;
            }
        }
        
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: white;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--primary-600);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease;
        }
        
        .pulse-dot {
            width: 8px;
            height: 8px;
            background: var(--accent-300);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }
        
        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1E293B;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease 0.1s both;
        }
        
        @media (min-width: 768px) {
            .hero-title {
                font-size: 3.5rem;
            }
        }
        
        @media (min-width: 1024px) {
            .hero-title {
                font-size: 4rem;
            }
        }
        
        .hero-title span {
            background: linear-gradient(135deg, var(--primary-500), var(--secondary-300));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-description {
            font-size: 1.125rem;
            color: #64748B;
            line-height: 1.7;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease 0.2s both;
        }
        
        @media (min-width: 768px) {
            .hero-description {
                font-size: 1.25rem;
            }
        }
        
        .hero-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            animation: fadeInUp 0.8s ease 0.3s both;
        }
        
        @media (min-width: 640px) {
            .hero-buttons {
                flex-direction: row;
                justify-content: center;
            }
        }
        
        @media (min-width: 1024px) {
            .hero-buttons {
                justify-content: flex-start;
            }
        }
        
        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1rem;
        }
        
        .btn-secondary {
            background: white;
            color: var(--primary-600);
            border: 2px solid var(--primary-200);
        }
        
        .btn-secondary:hover {
            border-color: var(--primary-400);
            background: var(--primary-50);
        }
        
        /* Hero Illustration */
        .hero-visual {
            position: relative;
            animation: fadeInUp 0.8s ease 0.4s both;
        }
        
        .hero-card {
            background: white;
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }
        
        .hero-card-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #E2E8F0;
        }
        
        .hero-card-dots {
            display: flex;
            gap: 0.375rem;
        }
        
        .hero-card-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        
        .hero-card-dot-red { background: var(--accent-300); }
        .hero-card-dot-yellow { background: #FBBF24; }
        .hero-card-dot-green { background: var(--secondary-300); }
        
        .hero-card-title {
            font-size: 0.875rem;
            color: #64748B;
            font-weight: 500;
        }
        
        .map-placeholder {
            background: linear-gradient(135deg, var(--primary-50), var(--secondary-50));
            border-radius: 16px;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        @media (min-width: 768px) {
            .map-placeholder {
                height: 280px;
            }
        }
        
        .map-grid {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(rgba(74, 144, 184, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(74, 144, 184, 0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        
        .map-route {
            position: absolute;
            width: 60%;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-400), var(--secondary-300));
            top: 50%;
            left: 20%;
            border-radius: 2px;
        }
        
        .map-route::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 12px;
            height: 12px;
            background: var(--primary-500);
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(74, 144, 184, 0.2);
        }
        
        .map-route::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 12px;
            height: 12px;
            background: var(--accent-300);
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(244, 151, 142, 0.2);
        }
        
        .vehicle-marker {
            position: absolute;
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            animation: vehicleMove 4s ease-in-out infinite;
            top: 45%;
            left: 40%;
        }
        
        @keyframes vehicleMove {
            0%, 100% { left: 25%; }
            50% { left: 55%; }
        }
        
        .vehicle-marker svg {
            width: 20px;
            height: 20px;
            color: var(--primary-500);
        }
        
        /* Floating Stats */
        .floating-stat {
            position: absolute;
            background: white;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            animation: floatStat 3s ease-in-out infinite;
        }
        
        .floating-stat-1 {
            top: 10%;
            right: -10px;
            animation-delay: 0s;
        }
        
        .floating-stat-2 {
            bottom: 15%;
            left: -10px;
            animation-delay: 1.5s;
        }
        
        @keyframes floatStat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .stat-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .stat-icon-blue {
            background: var(--primary-100);
            color: var(--primary-600);
        }
        
        .stat-icon-green {
            background: var(--secondary-100);
            color: var(--secondary-500);
        }
        
        .stat-text strong {
            display: block;
            color: #1E293B;
            font-weight: 700;
        }
        
        .stat-text span {
            font-size: 0.75rem;
            color: #94A3B8;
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
        
        /* Features Section */
        .features {
            padding: 5rem 1.5rem;
            position: relative;
        }
        
        .features-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: 1rem;
        }
        
        @media (min-width: 768px) {
            .section-title {
                font-size: 2.5rem;
            }
        }
        
        .section-subtitle {
            font-size: 1.125rem;
            color: #64748B;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        @media (min-width: 768px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (min-width: 1024px) {
            .features-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }
        
        .feature-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
        }
        
        .feature-icon-blue {
            background: linear-gradient(135deg, var(--primary-100), var(--primary-50));
            color: var(--primary-600);
        }
        
        .feature-icon-green {
            background: linear-gradient(135deg, var(--secondary-100), var(--secondary-50));
            color: var(--secondary-500);
        }
        
        .feature-icon-coral {
            background: linear-gradient(135deg, var(--accent-100), var(--accent-50));
            color: var(--accent-400);
        }
        
        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1E293B;
            margin-bottom: 0.75rem;
        }
        
        .feature-description {
            color: #64748B;
            line-height: 1.6;
        }
        
        /* CTA Section */
        .cta {
            padding: 5rem 1.5rem;
            position: relative;
        }
        
        .cta-card {
            max-width: 900px;
            margin: 0 auto;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-400));
            border-radius: 32px;
            padding: 3rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        @media (min-width: 768px) {
            .cta-card {
                padding: 4rem;
            }
        }
        
        .cta-pattern {
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .cta-content {
            position: relative;
            z-index: 1;
        }
        
        .cta-title {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
        }
        
        @media (min-width: 768px) {
            .cta-title {
                font-size: 2.5rem;
            }
        }
        
        .cta-text {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .btn-white {
            background: white;
            color: var(--primary-600);
            font-weight: 600;
        }
        
        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        /* Footer */
        .footer {
            padding: 3rem 1.5rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
        }
        
        @media (min-width: 768px) {
            .footer-content {
                flex-direction: row;
                justify-content: space-between;
            }
        }
        
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .footer-logo-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-400));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .footer-logo-text {
            font-weight: 600;
            color: #1E293B;
        }
        
        .footer-copy {
            font-size: 0.875rem;
            color: #94A3B8;
        }
        
        .footer-links {
            display: flex;
            gap: 1.5rem;
        }
        
        .footer-link {
            font-size: 0.875rem;
            color: #64748B;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-link:hover {
            color: var(--primary-600);
        }
    </style>
</head>

<body>
    <!-- Grain Overlay for Lofi Effect -->
    <div class="grain-overlay"></div>
    
    <!-- Floating Background Shapes -->
    <div class="floating-shape floating-shape-1"></div>
    <div class="floating-shape floating-shape-2"></div>
    <div class="floating-shape floating-shape-3"></div>
    <div class="floating-shape floating-shape-4"></div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-content">
            <a href="/" class="logo">
                <div class="logo-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="logo-text">Track Vehicle</span>
            </a>
            
            <div class="nav-links">
                <a href="#features" class="nav-link">Fitur</a>
                <a href="#cta" class="nav-link">Tentang</a>
            </div>
            
            <div class="nav-buttons">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                        <a href="{{ route('login') }}" class="btn btn-primary">Mulai</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge">
                    <span class="pulse-dot"></span>
                    Live GPS Tracking
                </div>
                
                <h1 class="hero-title">
                    Pantau Armada <span>Anda</span> dengan Mudah
                </h1>
                
                <p class="hero-description">
                    Platform tracking kendaraan modern dengan tampilan real-time, manajemen driver, dan laporan perjalanan lengkap untuk bisnis Anda.
                </p>
                
                <div class="hero-buttons">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        Mulai Sekarang
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="#features" class="btn btn-secondary btn-lg">
                        Lihat Fitur
                    </a>
                </div>
            </div>
            
            <div class="hero-visual">
                <div class="hero-card">
                    <div class="hero-card-header">
                        <div class="hero-card-dots">
                            <div class="hero-card-dot hero-card-dot-red"></div>
                            <div class="hero-card-dot hero-card-dot-yellow"></div>
                            <div class="hero-card-dot hero-card-dot-green"></div>
                        </div>
                        <span class="hero-card-title">Live Dashboard</span>
                    </div>
                    
                    <div class="map-placeholder">
                        <div class="map-grid"></div>
                        <div class="map-route"></div>
                        <div class="vehicle-marker">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                        </div>
                    </div>
                    
                    <div class="floating-stat floating-stat-1">
                        <div class="stat-icon stat-icon-blue">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                        </div>
                        <div class="stat-text">
                            <strong>12</strong>
                            <span>Kendaraan Aktif</span>
                        </div>
                    </div>
                    
                    <div class="floating-stat floating-stat-2">
                        <div class="stat-icon stat-icon-green">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="stat-text">
                            <strong>98%</strong>
                            <span>Trip Sukses</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="features-content">
            <div class="section-header">
                <h2 class="section-title">Fitur Unggulan</h2>
                <p class="section-subtitle">Semua yang Anda butuhkan untuk mengelola armada kendaraan dengan efisien.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon feature-icon-blue">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="feature-title">Real-time GPS</h3>
                    <p class="feature-description">Pantau lokasi kendaraan secara akurat dengan update posisi real-time setiap detik.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon feature-icon-green">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="feature-title">Manajemen Driver</h3>
                    <p class="feature-description">Kelola driver dengan mudah, assign trip, dan pantau performa mereka secara real-time.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon feature-icon-coral">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="feature-title">Laporan Lengkap</h3>
                    <p class="feature-description">Dapatkan insight mendalam tentang rute perjalanan, jarak tempuh, dan efisiensi armada.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="cta" class="cta">
        <div class="cta-card">
            <div class="cta-pattern"></div>
            <div class="cta-content">
                <h2 class="cta-title">Siap Memulai?</h2>
                <p class="cta-text">Bergabunglah dan mulai pantau armada kendaraan Anda dengan platform tracking modern kami.</p>
                <a href="{{ route('login') }}" class="btn btn-white btn-lg">
                    Mulai Sekarang
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <div class="footer-logo-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="footer-logo-text">Track Vehicle</span>
            </div>
            
            <p class="footer-copy">© {{ date('Y') }} Track Vehicle. All rights reserved.</p>
            
            <div class="footer-links">
                <a href="#" class="footer-link">Privacy</a>
                <a href="#" class="footer-link">Terms</a>
            </div>
        </div>
    </footer>
</body>
</html>
