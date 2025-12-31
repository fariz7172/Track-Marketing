<x-admin-layout>
    <div class="page-header">
        <h1 class="page-title">Tambah Kendaraan</h1>
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline">Kembali</a>
    </div>

    <div class="card p-6 max-w-xl">
        <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label class="form-label">Nama Kendaraan <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="form-input" placeholder="e.g., Avanza Putih" value="{{ old('name') }}" required>
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Nomor Plat <span class="text-red-500">*</span></label>
                    <input type="text" name="plate_number" class="form-input" placeholder="e.g., B 1234 ABC" value="{{ old('plate_number') }}" required>
                    @error('plate_number') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Tipe <span class="text-red-500">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="mobil" {{ old('type') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                            <option value="motor" {{ old('type') == 'motor' ? 'selected' : '' }}>Motor</option>
                            <option value="truck" {{ old('type') == 'truck' ? 'selected' : '' }}>Truck</option>
                            <option value="van" {{ old('type') == 'van' ? 'selected' : '' }}>Van</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Warna</label>
                        <input type="text" name="color" class="form-input" placeholder="e.g., Putih" value="{{ old('color') }}">
                    </div>
                </div>

                <div>
                    <label class="form-label">Foto Kendaraan</label>
                    <input type="file" name="image" accept="image/*" class="form-input">
                    @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn btn-primary w-full">Simpan Kendaraan</button>
            </div>
        </form>
    </div>
</x-admin-layout>
