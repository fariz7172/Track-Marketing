<x-admin-layout>
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Trip</h1>
            <p class="text-gray-500">{{ $trip->title }}</p>
        </div>
        <div class="flex gap-2">
            @if($trip->status === 'ongoing')
                <a href="{{ route('admin.trips.monitor', $trip) }}" class="btn btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Monitor Live
                </a>
            @endif
            <a href="{{ route('admin.trips.index') }}" class="btn btn-outline">Kembali</a>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Map -->
            <div class="card p-4">
                <h3 class="font-semibold text-gray-800 mb-3">📍 Lokasi</h3>
                <div id="map" class="map-container"></div>
            </div>

            <!-- Trip Info -->
            <div class="card p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Informasi Trip</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Status</p>
                        <span class="badge badge-{{ $trip->status }}">{{ $trip->status_label }}</span>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Total Jarak</p>
                        <p class="font-medium">{{ $trip->total_distance ? $trip->total_distance . ' km' : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Dimulai</p>
                        <p class="font-medium">{{ $trip->started_at?->format('d M Y, H:i') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Selesai</p>
                        <p class="font-medium">{{ $trip->completed_at?->format('d M Y, H:i') ?? '-' }}</p>
                    </div>
                </div>

                @if($trip->notes)
                    <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-500 mb-1">Catatan:</p>
                        <p class="text-gray-700">{{ $trip->notes }}</p>
                    </div>
                @endif
            </div>

            @if($trip->completion_photo)
                <div class="card p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">📸 Foto Bukti</h3>
                    <img src="{{ Storage::url($trip->completion_photo) }}" alt="Completion Photo" class="w-full max-w-md rounded-xl">
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <!-- Driver -->
            <div class="card p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Driver</h3>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-[var(--primary-100)] flex items-center justify-center text-[var(--primary-700)] font-bold">
                        {{ substr($trip->driver->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">{{ $trip->driver->name }}</p>
                        <p class="text-sm text-gray-500">{{ $trip->driver->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Vehicle -->
            <div class="card p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Kendaraan</h3>
                <p class="font-medium">{{ $trip->vehicle->name }}</p>
                <p class="text-sm text-gray-500">{{ $trip->vehicle->plate_number }} • {{ $trip->vehicle->type_label }}</p>
            </div>

            <!-- Destination -->
            <div class="card p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Tujuan</h3>
                <p class="font-medium">{{ $trip->destination_name }}</p>
                <p class="text-sm text-gray-500">{{ $trip->destination_address ?? 'No address' }}</p>
            </div>
        </div>
    </div>

@push('scripts')
<script>
    const map = L.map('map').setView([{{ $trip->destination_lat }}, {{ $trip->destination_lng }}], 14);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    L.marker([{{ $trip->destination_lat }}, {{ $trip->destination_lng }}])
        .addTo(map)
        .bindPopup('{{ $trip->destination_name }}');

    @if($trip->locations->count() > 1)
        // Draw route path
        const path = [
            @foreach($trip->locations as $loc)
                [{{ $loc->latitude }}, {{ $loc->longitude }}],
            @endforeach
        ];
        L.polyline(path, { color: '#4A90B8', weight: 4 }).addTo(map);
        map.fitBounds(L.latLngBounds(path).pad(0.2));
    @endif
</script>
@endpush
</x-admin-layout>
