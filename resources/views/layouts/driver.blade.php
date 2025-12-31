<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Track Marketing') }} - Driver</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[var(--primary-50)]/30 min-h-screen pb-20">
    <!-- Top Header -->
    <header class="fixed top-0 left-0 right-0 bg-white border-b border-gray-100 px-4 py-3 z-50">
        <div class="flex items-center justify-between max-w-4xl mx-auto">
            <div class="flex items-center gap-8">
                <div>
                    <h1 class="text-lg font-bold text-[var(--primary-700)]">
                        <span class="text-[var(--accent-400)]">Track</span>Marketing
                    </h1>
                    <p class="text-xs text-gray-400">Driver App</p>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('driver.dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('driver.dashboard') ? 'bg-[var(--primary-100)] text-[var(--primary-700)]' : 'text-gray-600 hover:bg-gray-100' }}">
                        Home
                    </a>
                    <a href="{{ route('driver.trip.active') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('driver.trip.*') ? 'bg-[var(--primary-100)] text-[var(--primary-700)]' : 'text-gray-600 hover:bg-gray-100' }}">
                        Trip Aktif
                    </a>
                    <a href="{{ route('driver.history') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('driver.history') ? 'bg-[var(--primary-100)] text-[var(--primary-700)]' : 'text-gray-600 hover:bg-gray-100' }}">
                        Riwayat
                    </a>
                </nav>
            </div>
            
            <div class="flex items-center gap-3">
                <!-- Desktop: Profile dropdown -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('profile.edit') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-red-500 hover:bg-red-50">
                            Logout
                        </button>
                    </form>
                </div>
                
                <!-- Mobile: Avatar only -->
                <div class="text-right md:hidden">
                    <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-400">Driver</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-[var(--primary-100)] flex items-center justify-center text-[var(--primary-700)] font-bold">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-20 pb-4 px-4 max-w-4xl mx-auto min-h-screen md:pb-4">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success mb-4">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error mb-4">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info mb-4">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                {{ session('info') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="{{ route('driver.dashboard') }}" class="bottom-nav-item {{ request()->routeIs('driver.dashboard') ? 'active' : '' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="text-xs">Home</span>
        </a>
        
        <a href="{{ route('driver.trip.active') }}" class="bottom-nav-item {{ request()->routeIs('driver.trip.*') ? 'active' : '' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
            </svg>
            <span class="text-xs">Trip</span>
        </a>
        
        <a href="{{ route('driver.history') }}" class="bottom-nav-item {{ request()->routeIs('driver.history') ? 'active' : '' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="text-xs">History</span>
        </a>
        
        <a href="{{ route('profile.edit') }}" class="bottom-nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span class="text-xs">Profile</span>
        </a>
    </nav>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @stack('scripts')
</body>
</html>
