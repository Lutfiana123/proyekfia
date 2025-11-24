<!-- KERUSAKAN -->
<a href="{{ route('admin.kerusakan.index') }}" 
   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.kerusakan.*') && !request()->routeIs('admin.laporan.kerusakan.*') ? 'bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 shadow-md border-l-4 border-red-500' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
    <div class="w-10 h-10 {{ request()->routeIs('admin.kerusakan.*') && !request()->routeIs('admin.laporan.kerusakan.*') ? 'bg-red-100 dark:bg-red-800' : 'bg-gray-100 dark:bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
        <i class="fas fa-tools {{ request()->routeIs('admin.kerusakan.*') && !request()->routeIs('admin.laporan.kerusakan.*') ? 'text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-gray-400' }}"></i>
    </div>
    <div class="flex-1">
        <span class="font-semibold">Kerusakan</span>
        <p class="text-xs opacity-70">Laporan kerusakan</p>
    </div>
    @if(request()->routeIs('admin.kerusakan.*') && !request()->routeIs('admin.laporan.kerusakan.*'))
    <i class="fas fa-chevron-right text-red-500"></i>
    @endif
</a>

<!-- PEMINJAMAN -->
<a href="{{ route('admin.peminjaman.index') }}" 
   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.peminjaman.*') && !request()->routeIs('admin.laporan.peminjaman.*') ? 'bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 shadow-md border-l-4 border-green-500' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
    <div class="w-10 h-10 {{ request()->routeIs('admin.peminjaman.*') && !request()->routeIs('admin.laporan.peminjaman.*') ? 'bg-green-100 dark:bg-green-800' : 'bg-gray-100 dark:bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
        <i class="fas fa-handshake {{ request()->routeIs('admin.peminjaman.*') && !request()->routeIs('admin.laporan.peminjaman.*') ? 'text-green-600 dark:text-green-400' : 'text-gray-600 dark:text-gray-400' }}"></i>
    </div>
    <div class="flex-1">
        <span class="font-semibold">Peminjaman</span>
        <p class="text-xs opacity-70">Kelola peminjaman</p>
    </div>
    @if(request()->routeIs('admin.peminjaman.*') && !request()->routeIs('admin.laporan.peminjaman.*'))
    <i class="fas fa-chevron-right text-green-500"></i>
    @endif
</a>

<!-- GANGGUAN -->
<a href="{{ route('admin.gangguan.index') }}" 
   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.gangguan.*') && !request()->routeIs('admin.laporan.gangguan.*') ? 'bg-yellow-50 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 shadow-md border-l-4 border-yellow-500' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
    <div class="w-10 h-10 {{ request()->routeIs('admin.gangguan.*') && !request()->routeIs('admin.laporan.gangguan.*') ? 'bg-yellow-100 dark:bg-yellow-800' : 'bg-gray-100 dark:bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
        <i class="fas fa-exclamation-triangle {{ request()->routeIs('admin.gangguan.*') && !request()->routeIs('admin.laporan.gangguan.*') ? 'text-yellow-600 dark:text-yellow-400' : 'text-gray-600 dark:text-gray-400' }}"></i>
    </div>
    <div class="flex-1">
        <span class="font-semibold">Gangguan</span>
        <p class="text-xs opacity-70">Laporan gangguan</p>
    </div>
    @if(request()->routeIs('admin.gangguan.*') && !request()->routeIs('admin.laporan.gangguan.*'))
    <i class="fas fa-chevron-right text-yellow-500"></i>
    @endif
</a>

<!-- MENU LAPORAN (DROPDOWN) -->
<div class="space-y-2">
    <button onclick="toggleLaporan()" type="button"
        class="group w-full flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.laporan.*') ? 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 shadow-md border-l-4 border-purple-500' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
        <div class="w-10 h-10 {{ request()->routeIs('admin.laporan.*') ? 'bg-purple-100 dark:bg-purple-800' : 'bg-gray-100 dark:bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
            <i class="fas fa-file-alt {{ request()->routeIs('admin.laporan.*') ? 'text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-gray-400' }}"></i>
        </div>
        <div class="flex-1 text-left">
            <span class="font-semibold">Laporan</span>
            <p class="text-xs opacity-70">Ekspor & Analisis</p>
        </div>
        <i id="laporanChevron" class="fas fa-chevron-down text-sm transition-transform duration-300 {{ request()->routeIs('admin.laporan.*') ? 'rotate-180' : '' }}"></i>
    </button>

    <!-- DROPDOWN SUBMENU LAPORAN -->
    <div id="laporanDropdown" class="hidden ml-4 space-y-2 pl-4 border-l-2 border-purple-200 dark:border-purple-700">

        <a href="{{ route('admin.laporan.kerusakan.index') }}"
            class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.laporan.kerusakan.*') ? 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <div class="w-10 h-10 bg-red-100 dark:bg-red-800 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform shadow-sm">
                <i class="fas fa-tools text-red-500"></i>
            </div>
            <div class="flex-1">
                <span class="font-semibold text-sm block">Laporan Kerusakan</span>
                <span class="text-xs opacity-70">Ekspor & analisis</span>
            </div>
            @if(request()->routeIs('admin.laporan.kerusakan.*'))
            <i class="fas fa-circle text-red-500 text-xs animate-pulse"></i>
            @endif
        </a>

        <a href="{{ route('admin.laporan.peminjaman.index') }}"
            class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.laporan.peminjaman.*') ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <div class="w-10 h-10 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform shadow-sm">
                <i class="fas fa-handshake text-green-500"></i>
            </div>
            <div class="flex-1">
                <span class="font-semibold text-sm block">Laporan Peminjaman</span>
                <span class="text-xs opacity-70">Ekspor & analisis</span>
            </div>
            @if(request()->routeIs('admin.laporan.peminjaman.*'))
            <i class="fas fa-circle text-green-500 text-xs animate-pulse"></i>
            @endif
        </a>

        <a href="{{ route('admin.laporan.gangguan.index') }}"
            class="group flex items-center py-3 px-4 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.laporan.gangguan.*') ? 'bg-yellow-50 dark:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400 shadow-md' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-800 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform shadow-sm">
                <i class="fas fa-exclamation-triangle text-yellow-500"></i>
            </div>
            <div class="flex-1">
                <span class="font-semibold text-sm block">Laporan Gangguan</span>
                <span class="text-xs opacity-70">Ekspor & analisis</span>
            </div>
            @if(request()->routeIs('admin.laporan.gangguan.*'))
            <i class="fas fa-circle text-yellow-500 text-xs animate-pulse"></i>
            @endif
        </a>

    </div>
</div>

<!-- JAVASCRIPT -->
<script>
function toggleLaporan() {
    const dropdown = document.getElementById('laporanDropdown');
    const chevron = document.getElementById('laporanChevron');
    if (!dropdown || !chevron) return;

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

document.addEventListener('DOMContentLoaded', function() {
    const dropdown = document.getElementById('laporanDropdown');
    const chevron = document.getElementById('laporanChevron');
    if (!dropdown || !chevron) return;

    const isLaporanPage = window.location.pathname.includes('/admin/laporan');
    const wasOpen = localStorage.getItem('laporanDropdownOpen') === 'true';
    if (isLaporanPage || wasOpen) {
        dropdown.classList.remove('hidden');
        chevron.classList.add('rotate-180');
        localStorage.setItem('laporanDropdownOpen', 'true');
    }
});
</script>
