<x-driver-layout>
    <!-- Map Container (Full Width) -->
    <div class="fixed inset-0 pt-14 pb-16 z-0">
        <div id="map" class="h-full w-full"></div>
    </div>

    <!-- Trip Info Overlay -->
    <div class="fixed top-16 left-4 right-4 z-10">
        <div class="card p-4 shadow-lg">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <span class="badge badge-{{ $trip->status }} mb-2">{{ $trip->status === 'ongoing' ? 'Berlangsung' : 'Menunggu' }}</span>
                    <h2 class="font-bold text-gray-800">{{ $trip->title }}</h2>
                    <p class="text-sm text-gray-500 flex items-center gap-1 mt-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        {{ $trip->destination_name }}
                    </p>
                </div>
                <a href="{{ route('driver.dashboard') }}" class="p-2 text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </a>
            </div>
            
            <!-- Route Info -->
            <div id="route-info" class="hidden mt-3 pt-3 border-t border-gray-100">
                <div class="grid grid-cols-2 gap-4 text-center">
                    <div>
                        <p class="text-2xl font-bold text-[var(--primary-600)]" id="distance">-</p>
                        <p class="text-xs text-gray-500">Jarak</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-[var(--accent-500)]" id="duration">-</p>
                        <p class="text-xs text-gray-500">Estimasi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Actions -->
    <div class="fixed bottom-20 left-4 right-4 z-10">
        @if($trip->status === 'pending')
            <form action="{{ route('driver.trip.start', $trip) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg w-full shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Mulai Trip
                </button>
            </form>
        @else
            <button id="complete-btn" class="btn btn-accent btn-lg w-full shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Selesaikan Trip
            </button>
        @endif
    </div>

    <!-- Complete Modal -->
    <div id="complete-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-end justify-center">
        <div class="bg-white rounded-t-3xl w-full max-w-lg p-6 animate-slide-up">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800">Selesaikan Trip</h3>
                <button id="close-modal" class="text-gray-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="complete-form" action="{{ route('driver.trip.complete', $trip) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label">Foto Bukti (Opsional)</label>
                    <div class="relative">
                        <input type="file" name="completion_photo" accept="image/*" capture="environment" id="photo-input" class="hidden">
                        <label for="photo-input" class="block border-2 border-dashed border-gray-200 rounded-xl p-8 text-center cursor-pointer hover:border-[var(--primary-400)] transition-colors">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <p class="text-gray-500">Tap untuk ambil foto</p>
                        </label>
                        <img id="photo-preview" class="hidden w-full h-48 object-cover rounded-xl mt-2">
                    </div>
                </div>
                
                <button type="submit" id="submit-complete" class="btn btn-accent btn-lg w-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Konfirmasi Selesai
                </button>
            </form>
        </div>
    </div>

    <!-- GPS Status Indicator -->
    <div id="gps-status" class="fixed bottom-36 right-4 z-10">
        <div class="card p-2 shadow-lg flex items-center gap-2">
            <div id="gps-indicator" class="w-3 h-3 rounded-full bg-gray-300"></div>
            <span id="gps-text" class="text-xs text-gray-500">GPS...</span>
        </div>
    </div>

@push('scripts')
<style>
    @keyframes slide-up {
        from { transform: translateY(100%); }
        to { transform: translateY(0); }
    }
    .animate-slide-up {
        animation: slide-up 0.3s ease-out;
    }
</style>

<script>
    const tripId = {{ $trip->id }};
    const tripStatus = '{{ $trip->status }}';
    const destinationLat = {{ $trip->destination_lat }};
    const destinationLng = {{ $trip->destination_lng }};
    const updateLocationUrl = '{{ route("driver.location.update") }}';
    const csrfToken = '{{ csrf_token() }}';

    // Initialize map centered on destination
    const map = L.map('map').setView([destinationLat, destinationLng], 14);
    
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

    const destinationMarker = L.marker([destinationLat, destinationLng], { icon: destinationIcon })
        .addTo(map)
        .bindPopup(`<strong>{{ $trip->destination_name }}</strong>`);

    // Driver marker (current position)
    const driverIcon = L.divIcon({
        className: 'driver-marker',
        html: `<div style="background: linear-gradient(135deg, #4A90B8, #5E9DC5); width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"></div>`,
        iconSize: [24, 24],
        iconAnchor: [12, 12]
    });

    let driverMarker = null;
    let routeLayer = null;
    let watchId = null;

    // GPS Status update
    function updateGpsStatus(status, color) {
        document.getElementById('gps-indicator').style.backgroundColor = color;
        document.getElementById('gps-text').textContent = status;
    }

    // Fetch route from OSRM
    async function fetchRoute(fromLat, fromLng, toLat, toLng) {
        try {
            const url = `https://router.project-osrm.org/route/v1/driving/${fromLng},${fromLat};${toLng},${toLat}?overview=full&geometries=geojson`;
            const response = await fetch(url);
            const data = await response.json();
            
            if (data.routes && data.routes.length > 0) {
                const route = data.routes[0];
                
                // Show route info
                document.getElementById('route-info').classList.remove('hidden');
                document.getElementById('distance').textContent = (route.distance / 1000).toFixed(1) + ' km';
                document.getElementById('duration').textContent = Math.round(route.duration / 60) + ' min';
                
                // Draw route on map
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
                
                // Fit bounds to show full route
                const bounds = L.latLngBounds([
                    [fromLat, fromLng],
                    [toLat, toLng]
                ]);
                map.fitBounds(bounds.pad(0.2));
            }
        } catch (error) {
            console.error('Error fetching route:', error);
        }
    }

    // Send location to server
    async function sendLocation(lat, lng, speed, heading) {
        try {
            const response = await fetch(updateLocationUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    latitude: lat,
                    longitude: lng,
                    speed: speed,
                    heading: heading
                })
            });
            
            if (response.ok) {
                updateGpsStatus('Live', '#22c55e');
            }
        } catch (error) {
            console.error('Error sending location:', error);
            updateGpsStatus('Error', '#ef4444');
        }
    }

    // Start watching position
    function startTracking() {
        if (!navigator.geolocation) {
            updateGpsStatus('Not supported', '#ef4444');
            return;
        }

        updateGpsStatus('Mencari...', '#fbbf24');

        watchId = navigator.geolocation.watchPosition(
            (position) => {
                const { latitude, longitude, speed, heading } = position.coords;
                
                // Update driver marker
                if (!driverMarker) {
                    driverMarker = L.marker([latitude, longitude], { icon: driverIcon }).addTo(map);
                    fetchRoute(latitude, longitude, destinationLat, destinationLng);
                } else {
                    driverMarker.setLatLng([latitude, longitude]);
                }
                
                // Send location to server if trip is ongoing
                if (tripStatus === 'ongoing') {
                    sendLocation(latitude, longitude, speed, heading);
                }
            },
            (error) => {
                console.error('Geolocation error:', error);
                updateGpsStatus('Error: ' + error.message, '#ef4444');
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 5000
            }
        );
    }

    // Start tracking when trip is ongoing
    if (tripStatus === 'ongoing') {
        startTracking();
        // Also send location every 5 seconds
        setInterval(() => {
            if (driverMarker) {
                const latlng = driverMarker.getLatLng();
                sendLocation(latlng.lat, latlng.lng, null, null);
            }
        }, 5000);
    } else {
        // Just get initial position for pending trips
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const { latitude, longitude } = position.coords;
                driverMarker = L.marker([latitude, longitude], { icon: driverIcon }).addTo(map);
                fetchRoute(latitude, longitude, destinationLat, destinationLng);
                updateGpsStatus('Ready', '#22c55e');
            },
            (error) => {
                updateGpsStatus('GPS Off', '#94a3b8');
            }
        );
    }

    // Complete modal
    document.getElementById('complete-btn')?.addEventListener('click', () => {
        document.getElementById('complete-modal').classList.remove('hidden');
    });
    
    document.getElementById('close-modal')?.addEventListener('click', () => {
        document.getElementById('complete-modal').classList.add('hidden');
    });
    
    document.getElementById('complete-modal')?.addEventListener('click', (e) => {
        if (e.target === e.currentTarget) {
            e.currentTarget.classList.add('hidden');
        }
    });

    // Photo preview
    document.getElementById('photo-input')?.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                document.getElementById('photo-preview').src = e.target.result;
                document.getElementById('photo-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
</x-driver-layout>
