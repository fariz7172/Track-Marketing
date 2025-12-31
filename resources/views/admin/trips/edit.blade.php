<x-admin-layout>
    <div class="page-header">
        <h1 class="page-title">Edit Trip</h1>
        <a href="{{ route('admin.trips.index') }}" class="btn btn-outline">Kembali</a>
    </div>

    <div class="card p-6 max-w-xl">
        <form action="{{ route('admin.trips.update', $trip) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="form-label">Judul Trip <span class="text-red-500">*</span></label>
                    <input type="text" name="title" class="form-input" value="{{ old('title', $trip->title) }}" required>
                    @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Driver <span class="text-red-500">*</span></label>
                        <select name="driver_id" class="form-select" required>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id', $trip->driver_id) == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="form-label">Kendaraan <span class="text-red-500">*</span></label>
                        <select name="vehicle_id" class="form-select" required>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $trip->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->name }} ({{ $vehicle->plate_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="form-label">Status <span class="text-red-500">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="pending" {{ old('status', $trip->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="ongoing" {{ old('status', $trip->status) == 'ongoing' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="completed" {{ old('status', $trip->status) == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ old('status', $trip->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Nama Tujuan <span class="text-red-500">*</span></label>
                    <input type="text" name="destination_name" class="form-input" value="{{ old('destination_name', $trip->destination_name) }}" required>
                </div>

                <div>
                    <label class="form-label">Alamat Tujuan</label>
                    <input type="text" name="destination_address" class="form-input" value="{{ old('destination_address', $trip->destination_address) }}">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Latitude <span class="text-red-500">*</span></label>
                        <input type="number" step="any" name="destination_lat" class="form-input" value="{{ old('destination_lat', $trip->destination_lat) }}" required>
                    </div>
                    <div>
                        <label class="form-label">Longitude <span class="text-red-500">*</span></label>
                        <input type="number" step="any" name="destination_lng" class="form-input" value="{{ old('destination_lng', $trip->destination_lng) }}" required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-input" rows="3">{{ old('notes', $trip->notes) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-full">Update Trip</button>
            </div>
        </form>
    </div>
</x-admin-layout>
