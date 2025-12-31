<x-admin-layout>
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Driver</h1>
            <p class="text-gray-500">Kelola semua driver</p>
        </div>
        <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Driver
        </a>
    </div>

    @if($drivers->isEmpty())
        <div class="card p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <p class="text-lg font-medium text-gray-600">Belum ada driver</p>
            <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary mt-4">Tambah Driver</a>
        </div>
    @else
        <div class="table-container">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Driver</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($drivers as $driver)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[var(--primary-100)] flex items-center justify-center text-[var(--primary-700)] font-bold">
                                        {{ substr($driver->name, 0, 2) }}
                                    </div>
                                    <span class="font-medium">{{ $driver->name }}</span>
                                </div>
                            </td>
                            <td class="text-gray-500">{{ $driver->email }}</td>
                            <td>{{ $driver->phone ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $driver->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $driver->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                @if($driver->current_lat && $driver->current_lng)
                                    <span class="text-xs text-green-600">📍 Online</span>
                                @else
                                    <span class="text-xs text-gray-400">Offline</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" onsubmit="return confirm('Hapus driver ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-6">
            {{ $drivers->links() }}
        </div>
    @endif
</x-admin-layout>
