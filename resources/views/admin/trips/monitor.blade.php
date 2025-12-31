<x-admin-layout>
    <div class="page-header">
        <div>
            <h1 class="page-title">Monitor Trip - {{ $trip->title }}</h1>
            <p class="text-gray-500">{{ $trip->driver->name }} → {{ $trip->destination_name }}</p>
        </div>
        <a href="{{ route('admin.trips.index') }}" class="btn btn-outline">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Map -->
        <div class="lg:col-span-2">
            <div class="card p-4">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-gray-800">🗺️ Live Tracking</h2>
                    <div class="flex items-center gap-2">
                        <div id="status-indicator" class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></div>
                        <span id="last-update" class="text-sm text-gray-400">Memuat...</span>
                    </div>
                </div>
                <div id="map" class="map-container h-[500px]"></div>
            </div>
        </div>

        <!-- Trip Info -->
        <div class="space-y-4">
            <!-- Status Card -->
            <div class="card p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Status Trip</h3>
                <span class="badge badge-{{ $trip->status }} text-base px-4 py-2">{{ $trip->status_label }}</span>
                
                <div class="mt-4 space-y-3">
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Mulai</span>
                        <span class="font-medium">{{ $trip->started_at?->format('H:i, d M') ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">Durasi</span>
                        <span class="font-medium" id="duration">{{ $trip->started_at ? $trip->started_at->diffForHumans(null, true) : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <span class="text-gray-500">Jarak Tempuh</span>
                        <span class="font-medium" id="distance">-</span>
                    </div>
                </div>
            </div>

            <!-- Driver Card -->
            <div class="card p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Driver</h3>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-[var(--primary-100)] flex items-center justify-center text-[var(--primary-700)] font-bold">
                        {{ substr($trip->driver->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">{{ $trip->driver->name }}</p>
                        <p class="text-sm text-gray-500">{{ $trip->driver->phone ?? 'No phone' }}</p>
                    </div>
                </div>
            </div>

            <!-- Vehicle Card -->
            <div class="card p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Kendaraan</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nama</span>
                        <span class="font-medium">{{ $trip->vehicle->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Plat</span>
                        <span class="font-medium">{{ $trip->vehicle->plate_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tipe</span>
                        <span class="font-medium">{{ $trip->vehicle->type_label }}</span>
                    </div>
                </div>
            </div>

            <!-- Destination Card -->
            <div class="card p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Tujuan</h3>
                <p class="font-medium text-gray-800">{{ $trip->destination_name }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $trip->destination_address ?? 'No address' }}</p>
                @if($trip->notes)
                    <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600">📝 {{ $trip->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

@push('scripts')
<script>
    const tripId = {{ $trip->id }};
    const destinationLat = {{ $trip->destination_lat }};
    const destinationLng = {{ $trip->destination_lng }};
    const tripLocationUrl = '{{ route("admin.api.trip.location", $trip) }}';

    // Initialize map
    const map = L.map('map').setView([destinationLat, destinationLng], 13);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Destination marker
    const destinationIcon = L.divIcon({
        className: '',
        html: `<div style="background: var(--accent-500); width: 32px; height: 32px; border-radius: 50%; border: 4px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;">
                <svg style="width:16px;height:16px;color:white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
               </div>`,
        iconSize: [32, 32],
        iconAnchor: [16, 32]
    });

    L.marker([destinationLat, destinationLng], { icon: destinationIcon })
        .addTo(map)
        .bindPopup(`<strong>{{ $trip->destination_name }}</strong>`);

    // Driver marker
    const driverIcon = L.divIcon({
        className: 'driver-marker',
        html: `<div style="background: linear-gradient(135deg, var(--primary-500), var(--primary-400)); width: 32px; height: 32px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;">
                <svg style="width:16px;height:16px;color:white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                </svg>
               </div>`,
        iconSize: [32, 32],
        iconAnchor: [16, 16]
    });

    let driverMarker = null;
    let routeLayer = null;

    // Fetch route from OSRM
    async function fetchRoute(fromLat, fromLng, toLat, toLng) {
        try {
            const url = `https://router.project-osrm.org/route/v1/driving/${fromLng},${fromLat};${toLng},${toLat}?overview=full&geometries=geojson`;
            const response = await fetch(url);
            const data = await response.json();
            
            if (data.routes && data.routes.length > 0) {
                const route = data.routes[0];
                
                document.getElementById('distance').textContent = (route.distance / 1000).toFixed(1) + ' km';
                
                if (routeLayer) {
                    map.removeLayer(routeLayer);
                }
                
                routeLayer = L.geoJSON(route.geometry, {
                    style: {
                        color: '#4A90B8',
                        weight: 5,
                        opacity: 0.7
                    }
                }).addTo(map);
            }
        } catch (error) {
            console.error('Error fetching route:', error);
        }
    }

    // Poll for location updates
    async function updateLocation() {
        try {
            const response = await fetch(tripLocationUrl);
            const data = await response.json();
            
            document.getElementById('last-update').textContent = 'Update: ' + new Date().toLocaleTimeString('id-ID');
            
            if (data.driver && data.driver.lat && data.driver.lng) {
                const lat = data.driver.lat;
                const lng = data.driver.lng;
                
                if (driverMarker) {
                    driverMarker.setLatLng([lat, lng]);
                } else {
                    driverMarker = L.marker([lat, lng], { icon: driverIcon })
                        .addTo(map)
                        .bindPopup(`<strong>{{ $trip->driver->name }}</strong><br><small>${data.driver.updated_at}</small>`);
                    
                    // Fit bounds to show both markers
                    const bounds = L.latLngBounds([
                        [lat, lng],
                        [destinationLat, destinationLng]
                    ]);
                    map.fitBounds(bounds.pad(0.2));
                }
                
                // Update route
                fetchRoute(lat, lng, destinationLat, destinationLng);
            }

            // Check if trip is completed
            if (data.status === 'completed') {
                document.getElementById('status-indicator').classList.remove('bg-green-500', 'animate-pulse');
                document.getElementById('status-indicator').classList.add('bg-gray-400');
                window.location.reload();
            }
        } catch (error) {
            console.error('Error fetching location:', error);
            document.getElementById('status-indicator').classList.remove('bg-green-500');
            document.getElementById('status-indicator').classList.add('bg-red-500');
        }
    }

    // Initial update and polling
    updateLocation();
    setInterval(updateLocation, 3000);
</script>
@endpush
</x-admin-layout>
