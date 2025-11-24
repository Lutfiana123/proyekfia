@extends('layouts.app')

@section('title', 'Pengaturan')
@section('subtitle', 'Kelola preferensi aplikasi Anda')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-500 to-indigo-600 rounded-2xl shadow-2xl p-8 text-white">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm">
                <i class="fas fa-cog text-3xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold">Pengaturan Aplikasi</h1>
                <p class="text-purple-100 mt-1">Sesuaikan preferensi dan tampilan aplikasi</p>
            </div>
        </div>
    </div>

    <!-- Appearance Settings -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
            <i class="fas fa-palette mr-3 text-blue-600"></i>
            Tampilan
        </h2>

        <div class="space-y-6">
            <!-- Dark Mode Toggle -->
            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                        <i class="fas fa-moon mr-2 text-indigo-600"></i>
                        Mode Gelap
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        Aktifkan tema gelap untuk mengurangi ketegangan mata
                    </p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="darkModeToggle" class="sr-only peer" onchange="toggleDarkMode()">
                    <div class="w-14 h-7 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <!-- Font Size -->
            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-text-height mr-2 text-green-600"></i>
                    Ukuran Font
                </h3>
                <div class="flex items-center space-x-4">
                    <button onclick="changeFontSize('small')" data-size="small"
                        class="font-size-btn px-4 py-2 bg-white dark:bg-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-500 transition-colors">
                        <span class="text-sm">A</span>
                    </button>
                    <button onclick="changeFontSize('medium')" data-size="medium"
                        class="font-size-btn px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                        <span class="text-base">A</span>
                    </button>
                    <button onclick="changeFontSize('large')" data-size="large"
                        class="font-size-btn px-4 py-2 bg-white dark:bg-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-500 transition-colors">
                        <span class="text-lg">A</span>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-2">Ukuran saat ini: <span id="current-font-size">Medium</span></p>
            </div>

            <!-- Color Scheme -->
            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                    <i class="fas fa-swatchbook mr-2 text-purple-600"></i>
                    Skema Warna Aksen
                </h3>
                <div class="grid grid-cols-5 gap-3">
                    <button onclick="changeColorScheme('green')" data-scheme="green"
                        class="color-btn h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl hover:scale-105 transition-transform shadow-lg ring-4 ring-green-500 ring-opacity-50">
                        <i class="fas fa-check text-white text-xl"></i>
                    </button>
                    <button onclick="changeColorScheme('blue')" data-scheme="blue"
                        class="color-btn h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl hover:scale-105 transition-transform shadow-lg">
                    </button>
                    <button onclick="changeColorScheme('purple')" data-scheme="purple"
                        class="color-btn h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl hover:scale-105 transition-transform shadow-lg">
                    </button>
                    <button onclick="changeColorScheme('orange')" data-scheme="orange"
                        class="color-btn h-16 bg-gradient-to-br from-orange-500 to-red-600 rounded-xl hover:scale-105 transition-transform shadow-lg">
                    </button>
                    <button onclick="changeColorScheme('teal')" data-scheme="teal"
                        class="color-btn h-16 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-xl hover:scale-105 transition-transform shadow-lg">
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-2">Warna saat ini: <span id="current-color-scheme">Hijau</span></p>
            </div>
        </div>
    </div>

    <!-- Notification Settings -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
            <i class="fas fa-bell mr-3 text-yellow-600"></i>
            Notifikasi
        </h2>

        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900 dark:text-white">Notifikasi Email</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        Terima pemberitahuan melalui email
                    </p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="emailNotif" checked class="sr-only peer" onchange="toggleSetting('emailNotif', this.checked)">
                    <div class="w-14 h-7 bg-gray-300 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600"></div>
                </label>
            </div>

            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900 dark:text-white">Notifikasi Browser</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        Tampilkan notifikasi di browser
                    </p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="browserNotif" checked class="sr-only peer" onchange="toggleSetting('browserNotif', this.checked)">
                    <div class="w-14 h-7 bg-gray-300 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600"></div>
                </label>
            </div>

            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900 dark:text-white">Suara Notifikasi</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        Putar suara saat ada notifikasi
                    </p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="soundNotif" class="sr-only peer" onchange="toggleSetting('soundNotif', this.checked)">
                    <div class="w-14 h-7 bg-gray-300 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600"></div>
                </label>
            </div>
        </div>
    </div>

    <!-- Privacy & Security -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
            <i class="fas fa-shield-alt mr-3 text-red-600"></i>
            Privasi & Keamanan
        </h2>

        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900 dark:text-white">Sesi Login</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        Ingat saya setelah logout
                    </p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="rememberMe" checked class="sr-only peer" onchange="toggleSetting('rememberMe', this.checked)">
                    <div class="w-14 h-7 bg-gray-300 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600"></div>
                </label>
            </div>

            <div class="p-4 bg-red-50 dark:bg-red-900 dark:bg-opacity-20 rounded-xl border border-red-200 dark:border-red-800">
                <h3 class="font-semibold text-red-900 dark:text-red-300 mb-2">Zona Bahaya</h3>
                <p class="text-sm text-red-700 dark:text-red-400 mb-4">
                    Tindakan di bawah ini bersifat permanen dan tidak dapat dibatalkan
                </p>
                <button onclick="clearCache()"
                    class="w-full bg-white dark:bg-gray-800 text-red-600 border border-red-600 px-4 py-3 rounded-xl font-semibold hover:bg-red-50 dark:hover:bg-red-900 dark:hover:bg-opacity-20 transition-all duration-300">
                    <i class="fas fa-trash mr-2"></i>
                    Hapus Cache & Data Lokal
                </button>
            </div>
        </div>
    </div>

    <!-- Save Settings Button -->
    <div class="flex items-center space-x-4">
        <button onclick="saveSettings()"
            class="flex-1 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-6 py-4 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 flex items-center justify-center">
            <i class="fas fa-save mr-2"></i>
            Simpan Pengaturan
        </button>
        <button onclick="resetSettings()"
            class="px-6 py-4 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-300">
            <i class="fas fa-undo mr-2"></i>
            Reset
        </button>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    loadSettings();
});

function loadSettings() {
    // Dark mode
    const isDark = localStorage.getItem('darkMode') === 'true';
    document.getElementById('darkModeToggle').checked = isDark;
    
    // Font size
    const fontSize = localStorage.getItem('fontSize') || 'medium';
    applyFontSize(fontSize);
    updateFontSizeButtons(fontSize);
    
    // Color scheme
    const colorScheme = localStorage.getItem('colorScheme') || 'green';
    updateColorSchemeButtons(colorScheme);
    
    // Notifications
    document.getElementById('emailNotif').checked = localStorage.getItem('emailNotif') !== 'false';
    document.getElementById('browserNotif').checked = localStorage.getItem('browserNotif') !== 'false';
    document.getElementById('soundNotif').checked = localStorage.getItem('soundNotif') === 'true';
    
    // Remember me
    document.getElementById('rememberMe').checked = localStorage.getItem('rememberMe') !== 'false';
}

function changeFontSize(size) {
    const sizes = { 
        small: '14px', 
        medium: '16px', 
        large: '18px' 
    };
    
    const sizeNames = {
        small: 'Kecil',
        medium: 'Medium',
        large: 'Besar'
    };
    
    document.body.style.fontSize = sizes[size];
    localStorage.setItem('fontSize', size);
    
    document.getElementById('current-font-size').textContent = sizeNames[size];
    updateFontSizeButtons(size);
    
    if (window.SIPPTI && window.SIPPTI.showToast) {
        window.SIPPTI.showToast('Ukuran font diubah ke ' + sizeNames[size], 'success', 2000);
    }
}

function updateFontSizeButtons(activeSize) {
    document.querySelectorAll('.font-size-btn').forEach(btn => {
        const size = btn.getAttribute('data-size');
        if (size === activeSize) {
            btn.classList.add('bg-blue-500', 'text-white');
            btn.classList.remove('bg-white', 'dark:bg-gray-600');
        } else {
            btn.classList.remove('bg-blue-500', 'text-white');
            btn.classList.add('bg-white', 'dark:bg-gray-600');
        }
    });
}

function applyFontSize(size) {
    const sizes = { 
        small: '14px', 
        medium: '16px', 
        large: '18px' 
    };
    
    const sizeNames = {
        small: 'Kecil',
        medium: 'Medium',
        large: 'Besar'
    };
    
    document.body.style.fontSize = sizes[size] || sizes.medium;
    document.getElementById('current-font-size').textContent = sizeNames[size] || sizeNames.medium;
}

function changeColorScheme(scheme) {
    const schemeNames = {
        green: 'Hijau',
        blue: 'Biru',
        purple: 'Ungu',
        orange: 'Oranye',
        teal: 'Teal'
    };
    
    localStorage.setItem('colorScheme', scheme);
    updateColorSchemeButtons(scheme);
    
    document.getElementById('current-color-scheme').textContent = schemeNames[scheme];
    
    if (window.SIPPTI && window.SIPPTI.showToast) {
        window.SIPPTI.showToast('Skema warna ' + schemeNames[scheme] + ' dipilih', 'info', 2000);
    }
}

function updateColorSchemeButtons(activeScheme) {
    document.querySelectorAll('.color-btn').forEach(btn => {
        const scheme = btn.getAttribute('data-scheme');
        const ringColors = {
            green: 'ring-green-500',
            blue: 'ring-blue-500',
            purple: 'ring-purple-500',
            orange: 'ring-orange-500',
            teal: 'ring-teal-500'
        };
        
        // Remove all ring classes
        Object.values(ringColors).forEach(color => btn.classList.remove(color));
        btn.classList.remove('ring-4', 'ring-opacity-50');
        btn.innerHTML = '';
        
        if (scheme === activeScheme) {
            btn.classList.add('ring-4', ringColors[scheme], 'ring-opacity-50');
            btn.innerHTML = '<i class="fas fa-check text-white text-xl"></i>';
        }
    });
}

function toggleSetting(setting, value) {
    localStorage.setItem(setting, value);
    
    const messages = {
        emailNotif: 'Notifikasi email ' + (value ? 'diaktifkan' : 'dinonaktifkan'),
        browserNotif: 'Notifikasi browser ' + (value ? 'diaktifkan' : 'dinonaktifkan'),
        soundNotif: 'Suara notifikasi ' + (value ? 'diaktifkan' : 'dinonaktifkan'),
        rememberMe: 'Sesi login ' + (value ? 'akan diingat' : 'tidak akan diingat')
    };
    
    if (window.SIPPTI && window.SIPPTI.showToast) {
        window.SIPPTI.showToast(messages[setting], 'success', 2000);
    }
}

function clearCache() {
    if (confirm('⚠️ Yakin ingin menghapus semua cache dan data lokal?\n\nAnda akan logout otomatis dan harus login kembali.')) {
        const rememberMe = localStorage.getItem('rememberMe') === 'true';
        const credentials = rememberMe ? {
            rememberedNip: localStorage.getItem('rememberedNip'),
            rememberedPassword: localStorage.getItem('rememberedPassword')
        } : {};
        
        localStorage.clear();
        sessionStorage.clear();
        
        if (rememberMe && credentials.rememberedNip) {
            localStorage.setItem('rememberedNip', credentials.rememberedNip);
            localStorage.setItem('rememberedPassword', credentials.rememberedPassword);
            localStorage.setItem('rememberMe', 'true');
        }
        
        if (window.SIPPTI && window.SIPPTI.showToast) {
            window.SIPPTI.showToast('Cache berhasil dihapus. Mengalihkan ke halaman login...', 'success', 2000);
        } else {
            alert('Cache berhasil dihapus. Anda akan diarahkan ke halaman login.');
        }
        
        setTimeout(() => {
            window.location.href = '/logout';
        }, 2000);
    }
}

function saveSettings() {
    if (window.SIPPTI && window.SIPPTI.showToast) {
        window.SIPPTI.showToast('✅ Semua pengaturan berhasil disimpan!', 'success');
    } else {
        alert('✅ Pengaturan berhasil disimpan!');
    }
}

function resetSettings() {
    if (confirm('⚠️ Yakin ingin mereset semua pengaturan ke default?\n\nSemua preferensi Anda akan dikembalikan ke pengaturan awal.')) {
        localStorage.removeItem('fontSize');
        localStorage.removeItem('colorScheme');
        localStorage.setItem('emailNotif', 'true');
        localStorage.setItem('browserNotif', 'true');
        localStorage.setItem('soundNotif', 'false');
        localStorage.setItem('rememberMe', 'true');
        
        document.body.style.fontSize = '16px';
        
        if (window.SIPPTI && window.SIPPTI.showToast) {
            window.SIPPTI.showToast('Pengaturan direset ke default. Halaman akan dimuat ulang...', 'info', 2000);
        } else {
            alert('Pengaturan direset ke default.');
        }
        
        setTimeout(() => location.reload(), 1500);
    }
}
</script>
@endpush
@endsection