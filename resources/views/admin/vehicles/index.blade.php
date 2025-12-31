<x-admin-layout>
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Kendaraan</h1>
            <p class="text-gray-500">Kelola semua kendaraan</p>
        </div>
        <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Kendaraan
        </a>
    </div>

    @if($vehicles->isEmpty())
        <div class="card p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7h8m-8 5h8m-4-9v18m-7-4h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
            </svg>
            <p class="text-lg font-medium text-gray-600">Belum ada kendaraan</p>
            <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary mt-4">Tambah Kendaraan</a>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($vehicles as $vehicle)
                <div class="card p-4">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-12 h-12 rounded-xl bg-[var(--secondary-100)] flex items-center justify-center text-[var(--secondary-600)]">
                            @if($vehicle->type === 'motor')
                                🏍️
                            @elseif($vehicle->type === 'truck')
                                🚚
                            @elseif($vehicle->type === 'van')
                                🚐
                            @else
                                🚗
                            @endif
                        </div>
                        <span class="badge {{ $vehicle->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $vehicle->is_available ? 'Tersedia' : 'Dipakai' }}
                        </span>
                    </div>
                    
                    <h3 class="font-bold text-gray-800">{{ $vehicle->name }}</h3>
                    <p class="text-[var(--primary-600)] font-medium">{{ $vehicle->plate_number }}</p>
                    <p class="text-sm text-gray-500 mt-1">{{ $vehicle->type_label }} {{ $vehicle->color ? '• ' . $vehicle->color : '' }}</p>
                    
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-sm btn-secondary flex-1">Edit</a>
                        <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Hapus kendaraan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $vehicles->links() }}
        </div>
    @endif
</x-admin-layout>
