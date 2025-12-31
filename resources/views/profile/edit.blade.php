@if(auth()->user()->isDriver())
    <x-driver-layout>
        <h2 class="text-xl font-bold text-gray-800 mb-6">Profile</h2>
        
        <div class="space-y-6">
            <!-- Update Profile Information -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Profil</h3>
                
                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')
                    
                    <div>
                        <label for="name" class="form-label">Nama</label>
                        <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $user->name) }}" required>
                        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                        @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="form-label">Phone</label>
                        <input id="phone" name="phone" type="text" class="form-input" value="{{ old('phone', $user->phone) }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

                    @if (session('status') === 'profile-updated')
                        <p class="text-sm text-green-600">Tersimpan!</p>
                    @endif
                </form>
            </div>

            <!-- Update Password -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Ubah Password</h3>
                
                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    <div>
                        <label for="current_password" class="form-label">Password Saat Ini</label>
                        <input id="current_password" name="current_password" type="password" class="form-input">
                        @error('current_password', 'updatePassword') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="form-label">Password Baru</label>
                        <input id="password" name="password" type="password" class="form-input">
                        @error('password', 'updatePassword') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-input">
                    </div>

                    <button type="submit" class="btn btn-primary">Ubah Password</button>

                    @if (session('status') === 'password-updated')
                        <p class="text-sm text-green-600">Password berhasil diubah!</p>
                    @endif
                </form>
            </div>

            <!-- Logout -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Logout</h3>
                <p class="text-gray-500 mb-4">Keluar dari aplikasi.</p>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>
    </x-driver-layout>
@elseif(auth()->user()->isAdmin())
    <x-admin-layout>
        <div class="page-header">
            <h1 class="page-title">Profile</h1>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-6">
            <!-- Update Profile Information -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Profil</h3>
                
                <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('patch')
                    
                    <div>
                        <label for="name" class="form-label">Nama</label>
                        <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $user->name) }}" required>
                        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                        @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="form-label">Phone</label>
                        <input id="phone" name="phone" type="text" class="form-input" value="{{ old('phone', $user->phone) }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

                    @if (session('status') === 'profile-updated')
                        <p class="text-sm text-green-600">Tersimpan!</p>
                    @endif
                </form>
            </div>

            <!-- Update Password -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Ubah Password</h3>
                
                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')

                    <div>
                        <label for="current_password" class="form-label">Password Saat Ini</label>
                        <input id="current_password" name="current_password" type="password" class="form-input">
                        @error('current_password', 'updatePassword') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="form-label">Password Baru</label>
                        <input id="password" name="password" type="password" class="form-input">
                        @error('password', 'updatePassword') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-input">
                    </div>

                    <button type="submit" class="btn btn-primary">Ubah Password</button>

                    @if (session('status') === 'password-updated')
                        <p class="text-sm text-green-600">Password berhasil diubah!</p>
                    @endif
                </form>
            </div>
        </div>
    </x-admin-layout>
@else
    {{-- Fallback to Breeze layout --}}
    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Profile') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>
        </div>
    </x-app-layout>
@endif
