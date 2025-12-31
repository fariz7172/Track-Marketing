<x-driver-layout>
    <!-- Greeting -->
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Halo, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h2>
        <p class="text-gray-500">{{ now()->format('l, d M Y') }}</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 gap-3 mb-6">
        <div class="card card-pastel-green p-4 text-center">
            <p class="text-3xl font-bold text-[var(--secondary-600)]">{{ $completedToday }}</p>
            <p class="text-sm text-gray-600">Selesai Hari Ini</p>
        </div>
        <div class="card card-pastel-coral p-4 text-center">
            <p class="text-3xl font-bold text-[var(--accent-500)]">{{ $pendingTrips->count() }}</p>
            <p class="text-sm text-gray-600">Menunggu</p>
        </div>
    </div>

    <!-- Active Trip -->
    @if($activeTrip)
        <div class="mb-6">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Trip Aktif</h3>
            <a href="{{ route('driver.trip.active') }}" class="trip-card trip-card-ongoing block">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h4 class="font-bold text-gray-800">{{ $activeTrip->title }}</h4>
                        <p class="text-sm text-gray-500">{{ $activeTrip->destination_name }}</p>
                    </div>
                    <span class="badge badge-ongoing">Berlangsung</span>
                </div>
                
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8m-8 5h8m-4-9v18m-7-4h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        {{ $activeTrip->vehicle->plate_number }}
                    </span>
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $activeTrip->started_at->diffForHumans() }}
                    </span>
                </div>
                
                <div class="mt-4 flex items-center justify-between">
                    <span class="text-[var(--primary-600)] font-medium">Lihat Peta →</span>
                    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                </div>
            </a>
        </div>
    @endif

    <!-- Pending Trips -->
    <div>
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Trip Menunggu</h3>
        
        @if($pendingTrips->isEmpty())
            <div class="card p-8 text-center">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-500">Tidak ada trip menunggu</p>
                <p class="text-sm text-gray-400">Semua tugas sudah selesai!</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($pendingTrips as $trip)
                    <div class="trip-card trip-card-pending">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h4 class="font-bold text-gray-800">{{ $trip->title }}</h4>
                                <p class="text-sm text-gray-500">{{ $trip->destination_name }}</p>
                            </div>
                            <span class="badge badge-pending">Menunggu</span>
                        </div>
                        
                        <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8m-8 5h8m-4-9v18m-7-4h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                {{ $trip->vehicle->name }} ({{ $trip->vehicle->plate_number }})
                            </span>
                        </div>
                        
                        @if($trip->notes)
                            <p class="text-sm text-gray-500 bg-gray-50 p-2 rounded-lg mb-4">
                                📝 {{ $trip->notes }}
                            </p>
                        @endif
                        
                        @if(!$activeTrip)
                            <form action="{{ route('driver.trip.start', $trip) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-full">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Mulai Trip
                                </button>
                            </form>
                        @else
                            <p class="text-sm text-center text-gray-400">Selesaikan trip aktif terlebih dahulu</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-driver-layout>
