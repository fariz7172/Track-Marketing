<x-admin-layout>
    <div class="page-header">
        <h1 class="page-title">Edit Driver</h1>
        <a href="{{ route('admin.drivers.index') }}" class="btn btn-outline">Kembali</a>
    </div>

    <div class="card p-6 max-w-xl">
        <form action="{{ route('admin.drivers.update', $driver) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label class="form-label">Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $driver->name) }}" required>
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" class="form-input" value="{{ old('email', $driver->email) }}" required>
                    @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-input" value="{{ old('phone', $driver->phone) }}">
                </div>

                <div>
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-input" placeholder="Kosongkan jika tidak ingin mengubah">
                    @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-input">
                </div>

                <div>
                    <label class="form-label flex items-center gap-2">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $driver->is_active) ? 'checked' : '' }} class="w-4 h-4 text-[var(--primary-500)] rounded">
                        Driver aktif
                    </label>
                </div>

                <div>
                    <label class="form-label">Avatar</label>
                    @if($driver->avatar)
                        <img src="{{ Storage::url($driver->avatar) }}" alt="{{ $driver->name }}" class="w-16 h-16 rounded-full object-cover mb-2">
                    @endif
                    <input type="file" name="avatar" accept="image/*" class="form-input">
                    @error('avatar') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn btn-primary w-full">Update Driver</button>
            </div>
        </form>
    </div>
</x-admin-layout>
