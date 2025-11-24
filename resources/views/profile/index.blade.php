@extends('layouts.app')

@section('title', 'Profil Saya')
@section('subtitle', 'Kelola informasi akun Anda')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Profile Header Card -->
    <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl shadow-2xl overflow-hidden">
        <div class="p-8 lg:p-12 text-white">
            <div class="flex flex-col lg:flex-row items-center lg:items-start space-y-6 lg:space-y-0 lg:space-x-8">
                <!-- Avatar -->
                <div class="relative">
                    <div class="w-32 h-32 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm shadow-2xl">
                        <i class="fas fa-user text-6xl text-white"></i>
                    </div>
                    <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-green-400 rounded-full flex items-center justify-center border-4 border-white shadow-lg">
                        <i class="fas fa-check text-white text-xl"></i>
                    </div>
                </div>

                <!-- User Info -->
                <div class="flex-1 text-center lg:text-left">
                    <h1 class="text-4xl font-bold mb-2">{{ $pegawai->p_nama ?? $pegawai->nama ?? 'User' }}</h1>
                    <p class="text-xl text-green-100 mb-4">{{ $pegawai->bidang ?? $pegawai->unitkerja ?? 'BPS Jawa Tengah' }}</p>
                    
                    <div class="flex flex-wrap gap-3 justify-center lg:justify-start">
                        <span class="px-4 py-2 bg-white bg-opacity-20 rounded-full text-sm font-semibold backdrop-blur-sm">
                            <i class="fas fa-id-card mr-2"></i>
                            NIP: {{ $pegawai->nipbaru ?? $pegawai->niplama ?? '-' }}
                        </span>
                        <span class="px-4 py-2 bg-white bg-opacity-20 rounded-full text-sm font-semibold backdrop-blur-sm">
                            <i class="fas fa-envelope mr-2"></i>
                            {{ $pegawai->email ?? 'email@domain.com' }}
                        </span>
                        <span class="px-4 py-2 bg-white bg-opacity-20 rounded-full text-sm font-semibold backdrop-blur-sm">
                            <i class="fas fa-phone mr-2"></i>
                            {{ $pegawai->notlp ?? 'Belum diisi' }}
                        </span>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-4 lg:gap-6 text-center">
                    <div class="bg-white bg-opacity-20 rounded-xl p-4 backdrop-blur-sm">
                        <p class="text-3xl font-bold">{{ $stats['total_kerusakan'] }}</p>
                        <p class="text-xs text-green-100 mt-1">Kerusakan</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-xl p-4 backdrop-blur-sm">
                        <p class="text-3xl font-bold">{{ $stats['total_peminjaman'] }}</p>
                        <p class="text-xs text-green-100 mt-1">Peminjaman</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-xl p-4 backdrop-blur-sm">
                        <p class="text-3xl font-bold">{{ $stats['total_gangguan'] }}</p>
                        <p class="text-xs text-green-100 mt-1">Gangguan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Edit Profile Form -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <i class="fas fa-user-edit mr-3 text-blue-600"></i>
                Edit Profil
            </h2>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama (Read Only) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-user mr-2"></i>Nama Lengkap
                    </label>
                    <input type="text" value="{{ $pegawai->p_nama ?? $pegawai->nama ?? '' }}" disabled
                        class="w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 cursor-not-allowed">
                    <p class="text-xs text-gray-500 mt-1">Data ini tidak dapat diubah</p>
                </div>

                <!-- NIP (Read Only) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-id-card mr-2"></i>NIP
                    </label>
                    <input type="text" value="{{ $pegawai->nipbaru ?? $pegawai->niplama ?? '' }}" disabled
                        class="w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 cursor-not-allowed font-mono">
                    <p class="text-xs text-gray-500 mt-1">Data ini tidak dapat diubah</p>
                </div>

                <!-- Email (Editable) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email', $pegawai->email ?? '') }}" required
                        class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Telepon (Editable) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-phone mr-2"></i>No. Telepon
                    </label>
                    <input type="tel" name="telepon" value="{{ old('telepon', $pegawai->notlp ?? '') }}" placeholder="08123456789"
                        class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                </div>

                <!-- Unit Kerja (Read Only) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-building mr-2"></i>Unit Kerja
                    </label>
                    <input type="text" value="{{ $pegawai->bidang ?? $pegawai->unitkerja ?? '' }}" disabled
                        class="w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 cursor-not-allowed">
                    <p class="text-xs text-gray-500 mt-1">Data ini tidak dapat diubah</p>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center space-x-4 pt-4">
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 flex items-center justify-center">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Perubahan
                    </button>
                    <button type="reset"
                        class="px-6 py-3 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-300">
                        <i class="fas fa-undo mr-2"></i>
                        Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password & Info -->
        <div class="space-y-6">
            <!-- Change Password Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                    <i class="fas fa-lock mr-3 text-red-600"></i>
                    Ubah Password
                </h2>

                <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="current_password" required
                                class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300 pr-10 @error('current_password') border-red-500 @enderror">
                            <button type="button" onclick="togglePassword(this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="new_password" required minlength="6"
                                class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300 pr-10">
                            <button type="button" onclick="togglePassword(this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="new_password_confirmation" required minlength="6"
                                class="w-full px-4 py-3 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-300 pr-10">
                            <button type="button" onclick="togglePassword(this)"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 flex items-center justify-center">
                        <i class="fas fa-key mr-2"></i>
                        Ubah Password
                    </button>
                </form>
            </div>

            <!-- Account Info -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-3 text-blue-600"></i>
                    Informasi Akun
                </h2>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between py-2 border-b border-gray-200 dark:border-gray-700">
                        <span class="text-gray-600 dark:text-gray-400">Level Akses</span>
                        <span class="font-semibold text-gray-900 dark:text-white capitalize">
                            {{ session('level', 'User') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-gray-200 dark:border-gray-700">
                        <span class="text-gray-600 dark:text-gray-400">Status Akun</span>
                        <span class="px-3 py-1 bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 rounded-full text-xs font-semibold">
                            <i class="fas fa-check-circle mr-1"></i>Aktif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-br from-purple-500 to-indigo-600 rounded-2xl shadow-xl p-6 text-white">
                <h3 class="text-lg font-bold mb-4 flex items-center">
                    <i class="fas fa-rocket mr-2"></i>
                    Aksi Cepat
                </h3>
                <div class="space-y-2">
                    <a href="{{ route('home') }}"
                        class="block w-full bg-white bg-opacity-20 hover:bg-opacity-30 px-4 py-3 rounded-xl transition-all duration-300 text-sm font-semibold backdrop-blur-sm">
                        <i class="fas fa-home mr-2"></i>Kembali ke Dashboard
                    </a>
                    <a href="{{ route('pengaturan') }}"
                        class="block w-full bg-white bg-opacity-20 hover:bg-opacity-30 px-4 py-3 rounded-xl transition-all duration-300 text-sm font-semibold backdrop-blur-sm">
                        <i class="fas fa-cog mr-2"></i>Pengaturan
                    </a>
                    <a href="{{ route('bantuan') }}"
                        class="block w-full bg-white bg-opacity-20 hover:bg-opacity-30 px-4 py-3 rounded-xl transition-all duration-300 text-sm font-semibold backdrop-blur-sm">
                        <i class="fas fa-question-circle mr-2"></i>Bantuan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePassword(button) {
    const input = button.previousElementSibling;
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endpush
@endsection