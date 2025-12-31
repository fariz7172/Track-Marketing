<x-admin-layout>
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Trip</h1>
            <p class="text-gray-500">Kelola semua perjalanan driver</p>
        </div>
        <a href="{{ route('admin.trips.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Buat Trip Baru
        </a>
    </div>

    <!-- Filters -->
    <div class="card p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-3">
            <select name="status" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Berlangsung</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </form>
    </div>

    <!-- Trips Table -->
    @if($trips->isEmpty())
        <div class="card p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
            </svg>
            <p class="text-lg font-medium text-gray-600">Belum ada trip</p>
            <p class="text-gray-400 mb-4">Buat trip pertama untuk driver Anda</p>
            <a href="{{ route('admin.trips.create') }}" class="btn btn-primary">Buat Trip</a>
        </div>
    @else
        <div class="table-container">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Trip</th>
                        <th>Driver</th>
                        <th>Kendaraan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($trips as $trip)
                        <tr>
                            <td>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $trip->title }}</p>
                                    <p class="text-sm text-gray-500">{{ $trip->destination_name }}</p>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-[var(--primary-100)] flex items-center justify-center text-[var(--primary-700)] font-medium text-xs">
                                        {{ substr($trip->driver->name, 0, 2) }}
                                    </div>
                                    {{ $trip->driver->name }}
                                </div>
                            </td>
                            <td>
                                <span class="text-sm">{{ $trip->vehicle->name }}</span>
                                <p class="text-xs text-gray-400">{{ $trip->vehicle->plate_number }}</p>
                            </td>
                            <td>
                                <span class="badge badge-{{ $trip->status }}">{{ $trip->status_label }}</span>
                            </td>
                            <td class="text-sm text-gray-500">
                                {{ $trip->created_at->format('d M Y') }}
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    @if($trip->status === 'ongoing')
                                        <a href="{{ route('admin.trips.monitor', $trip) }}" class="btn btn-sm btn-primary">Monitor</a>
                                    @endif
                                    <a href="{{ route('admin.trips.show', $trip) }}" class="btn btn-sm btn-outline">Detail</a>
                                    @if($trip->status === 'pending')
                                        <a href="{{ route('admin.trips.edit', $trip) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $trips->links() }}
        </div>
    @endif
</x-admin-layout>
