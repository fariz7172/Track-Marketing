<x-admin-layout>
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="text-gray-500 mt-1">Selamat datang, {{ Auth::user()->name }}! 👋</p>
        </div>
        <a href="{{ route('admin.trips.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Buat Trip Baru
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card card-pastel-blue">
            <div class="stat-icon stat-icon-blue">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['active_drivers'] }}</p>
                <p class="text-sm text-gray-500">Drivers Aktif</p>
            </div>
        </div>

        <div class="stat-card card-pastel-green">
            <div class="stat-icon stat-icon-green">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['ongoing_trips'] }}</p>
                <p class="text-sm text-gray-500">Trip Berlangsung</p>
            </div>
        </div>

        <div class="stat-card card-pastel-coral">
            <div class="stat-icon stat-icon-coral">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['pending_trips'] }}</p>
                <p class="text-sm text-gray-500">Trip Pending</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-gray-100 text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['completed_trips'] }}</p>
                <p class="text-sm text-gray-500">Trip Selesai</p>
            </div>
        </div>
    </div>

    <!-- Map & Ongoing Trips -->
    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Live Map -->
        <div class="lg:col-span-2">
            <div class="card p-4">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-800">🗺️ Live Tracking</h2>
                    <span class="text-sm text-gray-400" id="last-update">Memuat...</span>
                </div>
                <div id="map" class="map-container"></div>
            </div>
        </div>

        <!-- Ongoing Trips List -->
        <div class="lg:col-span-1">
            <div class="card p-4 h-full">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">🚗 Trip Berlangsung</h2>
                
                @if($ongoingTrips->isEmpty())
                    <div class="empty-state">
                        <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                        <p class="empty-state-title">Tidak ada trip aktif</p>
                        <p class="empty-state-text">Semua driver sedang standby</p>
                    </div>
                @else
                    <div class="space-y-3 max-h-80 overflow-y-auto">
                        @foreach($ongoingTrips as $trip)
                            <a href="{{ route('admin.trips.monitor', $trip) }}" class="block p-3 rounded-xl bg-[var(--primary-50)] hover:bg-[var(--primary-100)] transition-colors">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[var(--primary-200)] flex items-center justify-center text-[var(--primary-700)] font-bold text-sm">
                                        {{ substr($trip->driver->name, 0, 2) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-medium text-gray-800 truncate">{{ $trip->driver->name }}</h4>
                                        <p class="text-sm text-gray-500 truncate">{{ $trip->destination_name }}</p>
                                        <p class="text-xs text-gray-400 mt-1">{{ $trip->vehicle->name }} • {{ $trip->vehicle->plate_number }}</p>
                                    </div>
                                    <span class="badge badge-ongoing">Live</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Trips Table -->
    <div class="mt-6">
        <div class="card">
            <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">📋 Trip Terbaru</h2>
                <a href="{{ route('admin.trips.index') }}" class="text-sm text-[var(--primary-600)] hover:underline">Lihat Semua</a>
            </div>
            
            @if($recentTrips->isEmpty())
                <div class="empty-state">
                    <p class="empty-state-title">Belum ada trip</p>
                    <a href="{{ route('admin.trips.create') }}" class="btn btn-primary mt-4">Buat Trip Pertama</a>
                </div>
            @else
                <div class="table-container rounded-none border-0 shadow-none">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Driver</th>
                                <th>Tujuan</th>
                                <th>Kendaraan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTrips as $trip)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-[var(--primary-100)] flex items-center justify-center text-[var(--primary-700)] font-medium text-xs">
                                                {{ substr($trip->driver->name, 0, 2) }}
                                            </div>
                                            <span>{{ $trip->driver->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $trip->destination_name }}</td>
                                    <td>{{ $trip->vehicle->plate_number }}</td>
                                    <td>
                                        <span class="badge badge-{{ $trip->status }}">{{ $trip->status_label }}</span>
                                    </td>
                                    <td>
                                        @if($trip->status === 'ongoing')
                                            <a href="{{ route('admin.trips.monitor', $trip) }}" class="btn btn-sm btn-primary">Monitor</a>
                                        @else
                                            <a href="{{ route('admin.trips.show', $trip) }}" class="btn btn-sm btn-outline">Detail</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

@push('scripts')
<script>
    // Initialize map
    const map = L.map('map').setView([-6.2088, 106.8456], 11); // Jakarta center
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Custom driver icon
    const driverIcon = L.divIcon({
        className: 'driver-marker',
        html: `<div style="background: linear-gradient(135deg, var(--accent-400), var(--accent-300)); width: 32px; height: 32px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;">
                <svg style="width:16px;height:16px;color:white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                </svg>
               </div>`,
        iconSize: [32, 32],
        iconAnchor: [16, 16]
    });

    // Destination icon
    const destinationIcon = L.divIcon({
        className: '',
        html: `<div style="background: var(--secondary-500); width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.2);"></div>`,
        iconSize: [24, 24],
        iconAnchor: [12, 12]
    });

    let driverMarkers = {};

    // Fetch and update driver positions
    function updateDrivers() {
        fetch('{{ route("admin.api.drivers") }}')
            .then(res => res.json())
            .then(drivers => {
                document.getElementById('last-update').textContent = 'Update: ' + new Date().toLocaleTimeString('id-ID');
                
                drivers.forEach(driver => {
                    if (driverMarkers[driver.id]) {
                        // Update existing marker
                        driverMarkers[driver.id].setLatLng([driver.lat, driver.lng]);
                    } else {
                        // Create new marker
                        const marker = L.marker([driver.lat, driver.lng], { icon: driverIcon })
                            .addTo(map)
                            .bindPopup(`
                                <div class="text-center">
                                    <strong>${driver.name}</strong><br>
                                    <small class="text-gray-500">${driver.updated_at || 'Baru saja'}</small>
                                    ${driver.trip ? `<br><span class="text-xs">→ ${driver.trip.destination}</span>` : ''}
                                </div>
                            `);
                        driverMarkers[driver.id] = marker;
                    }
                });

                // Fit bounds if there are drivers
                if (drivers.length > 0) {
                    const bounds = L.latLngBounds(drivers.map(d => [d.lat, d.lng]));
                    map.fitBounds(bounds.pad(0.2));
                }
            })
            .catch(err => console.error('Error fetching drivers:', err));
    }

    // Initial load and polling every 5 seconds
    updateDrivers();
    setInterval(updateDrivers, 5000);
</script>
@endpush
</x-admin-layout>
