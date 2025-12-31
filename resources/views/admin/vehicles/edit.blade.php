<x-admin-layout>
    <div class="page-header">
        <h1 class="page-title">Edit Kendaraan</h1>
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline">Kembali</a>
    </div>

    <div class="card p-6 max-w-xl">
        <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="form-label">Nama Kendaraan <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $vehicle->name) }}" required>
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Nomor Plat <span class="text-red-500">*</span></label>
                    <input type="text" name="plate_number" class="form-input" value="{{ old('plate_number', $vehicle->plate_number) }}" required>
                    @error('plate_number') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Tipe <span class="text-red-500">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="mobil" {{ old('type', $vehicle->type) == 'mobil' ? 'selected' : '' }}>Mobil</option>
                            <option value="motor" {{ old('type', $vehicle->type) == 'motor' ? 'selected' : '' }}>Motor</option>
                            <option value="truck" {{ old('type', $vehicle->type) == 'truck' ? 'selected' : '' }}>Truck</option>
                            <option value="van" {{ old('type', $vehicle->type) == 'van' ? 'selected' : '' }}>Van</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Warna</label>
                        <input type="text" name="color" class="form-input" value="{{ old('color', $vehicle->color) }}">
                    </div>
                </div>

                <div>
                    <label class="form-label flex items-center gap-2">
                        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $vehicle->is_available) ? 'checked' : '' }} class="w-4 h-4 text-[var(--primary-500)] rounded">
                        Tersedia untuk digunakan
                    </label>
                </div>

                <div>
                    <label class="form-label">Foto Kendaraan</label>
                    @if($vehicle->image)
                        <img src="{{ Storage::url($vehicle->image) }}" alt="{{ $vehicle->name }}" class="w-32 h-24 object-cover rounded-lg mb-2">
                    @endif
                    <input type="file" name="image" accept="image/*" class="form-input">
                    @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn btn-primary w-full">Update Kendaraan</button>
            </div>
        </form>
    </div>
</x-admin-layout>
