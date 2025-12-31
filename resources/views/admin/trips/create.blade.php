<x-admin-layout>
    <div class="page-header">
        <div>
            <h1 class="page-title">Buat Trip Baru</h1>
            <p class="text-gray-500">Assign driver ke tujuan tertentu</p>
        </div>
        <a href="{{ route('admin.trips.index') }}" class="btn btn-outline">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Form -->
        <div class="card p-6">
            <form action="{{ route('admin.trips.store') }}" method="POST" id="trip-form">
                @csrf
                
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Judul Trip <span class="text-red-500">*</span></label>
                        <input type="text" name="title" class="form-input" placeholder="e.g., Pengiriman ke Toko ABC" value="{{ old('title') }}" required>
                        @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Driver <span class="text-red-500">*</span></label>
                            <select name="driver_id" class="form-select" required>
                                <option value="">Pilih Driver</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                        {{ $driver->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('driver_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label class="form-label">Kendaraan <span class="text-red-500">*</span></label>
                            <select name="vehicle_id" class="form-select" required>
                                <option value="">Pilih Kendaraan</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->name }} ({{ $vehicle->plate_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Nama Tujuan <span class="text-red-500">*</span></label>
                        <input type="text" name="destination_name" id="destination_name" class="form-input" placeholder="e.g., Mall Taman Anggrek" value="{{ old('destination_name') }}" required>
                        @error('destination_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">Alamat Tujuan</label>
                        <input type="text" name="destination_address" id="destination_address" class="form-input" placeholder="Klik di peta atau ketik alamat" value="{{ old('destination_address') }}">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Latitude <span class="text-red-500">*</span></label>
                            <input type="number" step="any" name="destination_lat" id="destination_lat" class="form-input" placeholder="-6.1234" value="{{ old('destination_lat') }}" required readonly>
                        </div>
                        <div>
                            <label class="form-label">Longitude <span class="text-red-500">*</span></label>
                            <input type="number" step="any" name="destination_lng" id="destination_lng" class="form-input" placeholder="106.1234" value="{{ old('destination_lng') }}" required readonly>
                        </div>
                    </div>
                    
                    <p class="text-sm text-gray-400">💡 Klik pada peta untuk memilih lokasi tujuan</p>

                    <div>
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-input" rows="3" placeholder="Instruksi tambahan untuk driver...">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Buat Trip
                    </button>
                </div>
            </form>
        </div>

        <!-- Map -->
        <div class="card p-4">
            <h3 class="font-semibold text-gray-800 mb-3">📍 Pilih Lokasi Tujuan</h3>
            <div id="map" class="map-container"></div>
            
            <!-- Search Box -->
            <div class="mt-4">
                <label class="form-label">Cari Lokasi</label>
                <div class="relative">
                    <input type="text" id="search-input" class="form-input pr-10" placeholder="Cari alamat atau tempat...">
                    <button type="button" id="search-btn" class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </div>
                <div id="search-results" class="hidden mt-2 max-h-48 overflow-y-auto bg-white border border-gray-200 rounded-xl shadow-lg"></div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    // Initialize map centered on Jakarta
    const map = L.map('map').setView([-6.2088, 106.8456], 11);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Marker for destination
    let destinationMarker = null;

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

    function setDestination(lat, lng, address = '') {
        document.getElementById('destination_lat').value = lat;
        document.getElementById('destination_lng').value = lng;
        
        if (address) {
            document.getElementById('destination_address').value = address;
        }

        if (destinationMarker) {
            destinationMarker.setLatLng([lat, lng]);
        } else {
            destinationMarker = L.marker([lat, lng], { icon: destinationIcon }).addTo(map);
        }
        
        map.setView([lat, lng], 15);
    }

    // Click on map to set destination
    map.on('click', async (e) => {
        const { lat, lng } = e.latlng;
        setDestination(lat, lng);

        // Reverse geocode
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`);
            const data = await response.json();
            if (data.display_name) {
                document.getElementById('destination_address').value = data.display_name;
            }
        } catch (error) {
            console.error('Geocoding error:', error);
        }
    });

    // Search functionality
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');
    let searchTimeout = null;

    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        const query = searchInput.value.trim();
        
        if (query.length < 3) {
            searchResults.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(async () => {
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=id&limit=5`);
                const results = await response.json();
                
                if (results.length > 0) {
                    searchResults.innerHTML = results.map(r => `
                        <div class="p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0" 
                             onclick="selectSearchResult(${r.lat}, ${r.lon}, '${r.display_name.replace(/'/g, "\\'")}')">
                            <p class="font-medium text-gray-800 text-sm">${r.display_name.split(',')[0]}</p>
                            <p class="text-xs text-gray-500 truncate">${r.display_name}</p>
                        </div>
                    `).join('');
                    searchResults.classList.remove('hidden');
                } else {
                    searchResults.innerHTML = '<p class="p-3 text-gray-500 text-sm">Tidak ditemukan</p>';
                    searchResults.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Search error:', error);
            }
        }, 500);
    });

    function selectSearchResult(lat, lng, address) {
        setDestination(lat, lng, address);
        searchResults.classList.add('hidden');
        searchInput.value = '';
    }

    // Close search results when clicking outside
    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });
</script>
@endpush
</x-admin-layout>
