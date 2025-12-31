<x-driver-layout>
    <h2 class="text-xl font-bold text-gray-800 mb-4">Riwayat Trip</h2>

    @if($trips->isEmpty())
        <div class="card p-8 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-500">Belum ada riwayat trip</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach($trips as $trip)
                <div class="trip-card trip-card-{{ $trip->status }}">
                    <div class="flex items-start justify-between mb-2">
                        <div>
                            <h4 class="font-bold text-gray-800">{{ $trip->title }}</h4>
                            <p class="text-sm text-gray-500">{{ $trip->destination_name }}</p>
                        </div>
                        <span class="badge badge-{{ $trip->status }}">{{ $trip->status_label }}</span>
                    </div>
                    
                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span>{{ $trip->vehicle->plate_number }}</span>
                        <span>{{ $trip->completed_at?->format('d M Y, H:i') }}</span>
                        @if($trip->total_distance)
                            <span>{{ $trip->total_distance }} km</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-4">
            {{ $trips->links() }}
        </div>
    @endif
</x-driver-layout>
