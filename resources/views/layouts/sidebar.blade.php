<!-- resources/views/layouts/sidebar.blade.php -->
<div id="sidebar" 
     class="fixed top-0 left-0 h-screen bg-white dark:bg-gray-800 text-gray-800 dark:text-white transform -translate-x-full lg:translate-x-0 transition-all duration-500 ease-in-out z-30 shadow-2xl border-r border-gray-200 dark:border-gray-700"
     style="width: 288px;">
    
    <!-- Header Sidebar - SAMA TINGGI DENGAN HEADER UTAMA (89px) -->
    <div class="h-[89px] px-6 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center">
        <div class="flex items-center space-x-3">
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm shadow-lg">
                <i class="fas fa-server text-white text-xl"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold tracking-wide text-white">SIPPTI+</h2>
                <p class="text-sm text-blue-100 opacity-90">Sistem Inventaris PTI+</p>
            </div>
        </div>
    </div>

    <!-- Navigation - Scrollable (dikurangi tinggi header + logout button) -->
    <div class="h-[calc(100vh-89px-88px)] overflow-y-auto overflow-x-hidden scrollbar-thin">
        <nav class="mt-4 px-4 space-y-2">
            
            <!-- DASHBOARD -->
            <a href="{{ route('home') }}" 
               class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('home') ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 shadow-md border-l-4 border-blue-500' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-10 h-10 {{ request()->routeIs('home') ? 'bg-blue-100 dark:bg-blue-800' : 'bg-gray-100 dark:bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
                    <i class="fas fa-home {{ request()->routeIs('home') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-600 dark:text-gray-400' }}"></i>
                </div>
                <div class="flex-1">
                    <span class="font-semibold">Dashboard</span>
                    <p class="text-xs opacity-70">Beranda utama</p>
                </div>
                @if(request()->routeIs('home'))
                <i class="fas fa-chevron-right text-blue-500"></i>
                @endif
            </a>

            <!-- KERUSAKAN -->
            <a href="{{ route('kerusakan.index') }}" 
               class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('kerusakan.*') && !request()->routeIs('laporan.kerusakan.*') ? 'bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 shadow-md border-l-4 border-red-500' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-10 h-10 {{ request()->routeIs('kerusakan.*') && !request()->routeIs('laporan.kerusakan.*') ? 'bg-red-100 dark:bg-red-800' : 'bg-gray-100 dark:bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
                    <i class="fas fa-tools {{ request()->routeIs('kerusakan.*') && !request()->routeIs('laporan.kerusakan.*') ? 'text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-gray-400' }}"></i>
                </div>
                <div class="flex-1">
                    <span class="font-semibold">Kerusakan</span>
                    <p class="text-xs opacity-70">Laporan kerusakan</p>
                </div>
                @if(request()->routeIs('kerusakan.*') && !request()->routeIs('laporan.kerusakan.*'))
                <i class="fas fa-chevron-right text-red-500"></i>
                @endif
            </a>

            <!-- PEMINJAMAN -->
            <a href="{{ route('peminjaman.index') }}" 
               class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('peminjaman.*') && !request()->routeIs('laporan.peminjaman.*') ? 'bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 shadow-md border-l-4 border-green-500' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-10 h-10 {{ request()->routeIs('peminjaman.*') && !request()->routeIs('laporan.peminjaman.*') ? 'bg-green-100 dark:bg-green-800' : 'bg-gray-100 dark:bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
                    <i class="fas fa-handshake {{ request()->routeIs('peminjaman.*') && !request()->routeIs('laporan.peminjaman.*') ? 'text-green-600 dark:text-green-400' : 'text-gray-600 dark:text-gray-400' }}"></i>
                </div>
                <div class="flex-1">
                    <span class="font-semibold">Peminjaman</span>
                    <p class="text-xs opacity-70">Kelola peminjaman</p>
                </div>
                @if(request()->routeIs('peminjaman.*') && !request()->routeIs('laporan.peminjaman.*'))
                <i class="fas fa-chevron-right text-green-500"></i>
                @endif
            </a>

            <!-- GANGGUAN -->
            <a href="{{ route('gangguan.index') }}" 
               class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('gangguan.*') && !request()->routeIs('laporan.gangguan.*') ? 'bg-yellow-50 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 shadow-md border-l-4 border-yellow-500' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                <div class="w-10 h-10 {{ request()->routeIs('gangguan.*') && !request()->routeIs('laporan.gangguan.*') ? 'bg-yellow-100 dark:bg-yellow-800' : 'bg-gray-100 dark:bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
                    <i class="fas fa-exclamation-triangle {{ request()->routeIs('gangguan.*') && !request()->routeIs('laporan.gangguan.*') ? 'text-yellow-600 dark:text-yellow-400' : 'text-gray-600 dark:text-gray-400' }}"></i>
                </div>
                <div class="flex-1">
                    <span class="font-semibold">Gangguan</span>
                    <p class="text-xs opacity-70">Laporan gangguan</p>
                </div>
                @if(request()->routeIs('gangguan.*') && !request()->routeIs('laporan.gangguan.*'))
                <i class="fas fa-chevron-right text-yellow-500"></i>
                @endif
            </a>

            <!-- DIVIDER -->
            <div class="border-t border-gray-200 dark:border-gray-700 my-4"></div>

            <!-- MENU LAPORAN (DROPDOWN) -->
            <div class="space-y-2">
                <button onclick="toggleLaporan()" type="button"
                    class="group w-full flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('laporan.*') ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 shadow-md border-l-4 border-purple-500' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <div class="w-10 h-10 {{ request()->routeIs('laporan.*') ? 'bg-purple-100 dark:bg-purple-800' : 'bg-gray-100 dark:bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
                        <i class="fas fa-file-alt {{ request()->routeIs('laporan.*') ? 'text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400' }}"></i>
                    </div>
                    <div class="flex-1 text-left">
                        <span class="font-semibold">Laporan</span>
                        <p class="text-xs opacity-70">Ekspor & Analisis</p>
                    </div>
                    <i id="laporanChevron" class="fas fa-chevron-down text-sm transition-transform duration-300 {{ request()->routeIs('laporan.*') ? 'rotate-180' : '' }}"></i>
                </button>

                <!-- DROPDOWN SUBMENU LAPORAN -->
                <div id="laporanDropdown" class="hidden ml-4 space-y-2 pl-4 border-l-2 border-purple-200 dark:border-purple-700">
                    
                    <!-- Laporan Kerusakan -->
                    <a href="{{ route('laporan.kerusakan.index') }}"
                        class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 {{ request()->routeIs('laporan.kerusakan.*') ? 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <div class="w-10 h-10 bg-red-100 dark:bg-red-800 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform shadow-sm">
                            <i class="fas fa-tools text-red-500"></i>
                        </div>
                        <div class="flex-1">
                            <span class="font-semibold text-sm block">Laporan Kerusakan</span>
                            <span class="text-xs opacity-70">Ekspor & analisis</span>
                        </div>
                        @if(request()->routeIs('laporan.kerusakan.*'))
                        <i class="fas fa-circle text-red-500 text-xs animate-pulse"></i>
                        @endif
                    </a>

                    <!-- Laporan Peminjaman -->
                    <a href="{{ route('laporan.peminjaman.index') }}"
                        class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 {{ request()->routeIs('laporan.peminjaman.*') ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <div class="w-10 h-10 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform shadow-sm">
                            <i class="fas fa-handshake text-green-500"></i>
                        </div>
                        <div class="flex-1">
                            <span class="font-semibold text-sm block">Laporan Peminjaman</span>
                            <span class="text-xs opacity-70">Ekspor & analisis</span>
                        </div>
                        @if(request()->routeIs('laporan.peminjaman.*'))
                        <i class="fas fa-circle text-green-500 text-xs animate-pulse"></i>
                        @endif
                    </a>

                    <!-- Laporan Gangguan -->
                    <a href="{{ route('laporan.gangguan.index') }}"
                        class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 {{ request()->routeIs('laporan.gangguan.*') ? 'bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400 shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-800 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform shadow-sm">
                            <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                        </div>
                        <div class="flex-1">
                            <span class="font-semibold text-sm block">Laporan Gangguan</span>
                            <span class="text-xs opacity-70">Ekspor & analisis</span>
                        </div>
                        @if(request()->routeIs('laporan.gangguan.*'))
                        <i class="fas fa-circle text-yellow-500 text-xs animate-pulse"></i>
                        @endif
                    </a>

                </div>
            </div>

            <!-- DIVIDER -->
            <div class="border-t border-gray-200 dark:border-gray-700 my-4"></div>

            <!-- USER INFO CARD -->
            @auth
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 rounded-xl p-4 border border-blue-100 dark:border-gray-600 shadow-md">
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-user-circle text-white text-lg"></i>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-400 rounded-full border-2 border-white animate-pulse"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 dark:text-white truncate text-sm">{{ Auth::user()->nama_pegawai ?? Auth::user()->name ?? session('nama', 'User') }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400 truncate">{{ Auth::user()->nipbaru ?? session('nip', 'Guest') }}</p>
                        <div class="flex items-center mt-1">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse mr-2"></div>
                            <span class="text-xs text-green-600 dark:text-green-400 font-medium">Online</span>
                        </div>
                    </div>
                </div>
            </div>
            @endauth
        </nav>
    </div>

    <!-- LOGOUT BUTTON - FIXED DI BAWAH (88px) -->
    <div class="absolute bottom-0 left-0 right-0 h-[88px] p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 flex items-center">
        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit"
                class="w-full bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white px-4 py-3 rounded-xl transition-all duration-300 flex items-center justify-center shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 font-semibold group">
                <i class="fas fa-sign-out-alt mr-2 group-hover:rotate-12 transition-transform duration-300"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>

<!-- CUSTOM SCROLLBAR STYLES -->
<style>
.scrollbar-thin::-webkit-scrollbar {
    width: 6px;
}
.scrollbar-thin::-webkit-scrollbar-track {
    background: rgba(243, 244, 246, 0.5);
    border-radius: 10px;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
    background: rgba(156, 163, 175, 0.5);
    border-radius: 10px;
}
.scrollbar-thin::-webkit-scrollbar-thumb:hover {
    background: rgba(107, 114, 128, 0.7);
}
.dark .scrollbar-thin::-webkit-scrollbar-track {
    background: rgba(55, 65, 81, 0.5);
}
.dark .scrollbar-thin::-webkit-scrollbar-thumb {
    background: rgba(107, 114, 128, 0.5);
}
.dark .scrollbar-thin::-webkit-scrollbar-thumb:hover {
    background: rgba(156, 163, 175, 0.7);
}
</style>

<!-- JAVASCRIPT -->
<script>
// Toggle Dropdown Laporan
function toggleLaporan() {
    const dropdown = document.getElementById('laporanDropdown');
    const chevron = document.getElementById('laporanChevron');

    if (dropdown && chevron) {
        const isHidden = dropdown.classList.contains('hidden');
        
        if (isHidden) {
            dropdown.classList.remove('hidden');
            chevron.classList.add('rotate-180');
            localStorage.setItem('laporanDropdownOpen', 'true');
        } else {
            dropdown.classList.add('hidden');
            chevron.classList.remove('rotate-180');
            localStorage.setItem('laporanDropdownOpen', 'false');
        }
    }
}

// Auto-expand dropdown
document.addEventListener('DOMContentLoaded', function() {
    const dropdown = document.getElementById('laporanDropdown');
    const chevron = document.getElementById('laporanChevron');
    
    if (!dropdown || !chevron) return;
    
    const isLaporanPage = window.location.pathname.includes('/laporan');
    const wasOpen = localStorage.getItem('laporanDropdownOpen') === 'true';
    
    if (isLaporanPage || wasOpen) {
        dropdown.classList.remove('hidden');
        chevron.classList.add('rotate-180');
        localStorage.setItem('laporanDropdownOpen', 'true');
    }
});
</script>