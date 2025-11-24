<!DOCTYPE html>
<html lang="id" class="scroll-smooth transition-colors duration-500">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Dashboard') - SIPPTI+</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                        }
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        html, body {
            transition: background-color 0.5s, color 0.5s;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        #admin-sidebar {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 288px;
        }

        @media (min-width: 1024px) {
            #admin-main-content {
                margin-left: 288px;
                width: calc(100% - 288px);
            }
        }
        
        @media (max-width: 1023px) {
            #admin-main-content {
                margin-left: 0;
                width: 100%;
            }
        }

        #admin-main-content {
            transition: filter 0.3s ease, transform 0.3s ease;
        }

        .admin-badge {
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { box-shadow: 0 0 10px rgba(239, 68, 68, 0.5); }
            50% { box-shadow: 0 0 20px rgba(239, 68, 68, 0.8); }
        }

        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #ef4444, #dc2626);
            border-radius: 10px;
        }
        .dark ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #374151, #1f2937);
        }
    </style>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('darkMode');
            if (savedTheme === 'true' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @stack('styles')
</head>

<body class="flex bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-all duration-500 min-h-screen overflow-x-hidden">

    <!-- Overlay untuk mobile -->
    <div id="admin-overlay" class="fixed inset-0 bg-black bg-opacity-60 hidden z-30 lg:hidden transition-all duration-300 backdrop-blur-sm" onclick="toggleAdminSidebar()"></div>

    <!-- ADMIN SIDEBAR -->
    <div id="admin-sidebar" 
         class="fixed top-0 left-0 h-screen bg-gradient-to-b from-gray-900 to-gray-800 text-white transform -translate-x-full lg:translate-x-0 transition-all duration-500 ease-in-out z-30 shadow-2xl border-r border-red-600">
        
        <!-- Header Sidebar -->
        <div class="h-[89px] px-6 border-b border-red-600 bg-gradient-to-r from-red-600 to-red-700 flex items-center">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm shadow-lg admin-badge">
                    <i class="fas fa-user-shield text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold tracking-wide text-white">ADMIN PANEL</h2>
                    <p class="text-sm text-red-100 opacity-90">Control Center</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="h-[calc(100vh-89px-88px)] overflow-y-auto overflow-x-hidden scrollbar-thin">
            <nav class="mt-4 px-4 space-y-2">
                
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'bg-red-500 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700' }}">
                    <div class="w-10 h-10 {{ request()->routeIs('admin.dashboard') ? 'bg-white bg-opacity-20' : 'bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <div class="flex-1">
                        <span class="font-semibold">Dashboard</span>
                        <p class="text-xs opacity-70">Overview & Stats</p>
                    </div>
                    @if(request()->routeIs('admin.dashboard'))
                    <i class="fas fa-chevron-right"></i>
                    @endif
                </a>

                <!-- Divider -->
                <div class="border-t border-gray-700 my-4"></div>

                <!-- Management Section -->
                <div class="px-4 py-2">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Management</p>
                </div>

                <!-- Kerusakan -->
                <a href="{{ route('admin.kerusakan.index') }}" 
                   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.kerusakan.*') ? 'bg-red-500 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700' }}">
                    <div class="w-10 h-10 {{ request()->routeIs('admin.kerusakan.*') ? 'bg-white bg-opacity-20' : 'bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="flex-1">
                        <span class="font-semibold">Kerusakan</span>
                        <p class="text-xs opacity-70">Kelola laporan</p>
                    </div>
                </a>

                <!-- Peminjaman -->
                <a href="{{ route('admin.peminjaman.index') }}" 
                   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.peminjaman.*') ? 'bg-red-500 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700' }}">
                    <div class="w-10 h-10 {{ request()->routeIs('admin.peminjaman.*') ? 'bg-white bg-opacity-20' : 'bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="flex-1">
                        <span class="font-semibold">Peminjaman</span>
                        <p class="text-xs opacity-70">Kelola transaksi</p>
                    </div>
                </a>

                <!-- Gangguan -->
                <a href="{{ route('admin.gangguan.index') }}" 
                   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('admin.gangguan.*') ? 'bg-red-500 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700' }}">
                    <div class="w-10 h-10 {{ request()->routeIs('admin.gangguan.*') ? 'bg-white bg-opacity-20' : 'bg-gray-700' }} rounded-lg flex items-center justify-center mr-3 transition-all duration-300 group-hover:scale-110">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="flex-1">
                        <span class="font-semibold">Gangguan</span>
                        <p class="text-xs opacity-70">Kelola masalah</p>
                    </div>
                </a>

                <!-- Divider -->
                <div class="border-t border-gray-700 my-4"></div>

                <!-- Reports -->
                <div class="px-4 py-2">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Reports</p>
                </div>

                <a href="{{ route('laporan.kerusakan.index') }}" 
                   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('laporan.kerusakan.*') ? 'bg-red-500 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700' }}">
                    <div class="w-10 h-10 {{ request()->routeIs('laporan.kerusakan.*') ? 'bg-white bg-opacity-20' : 'bg-gray-700' }} rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="flex-1">
                        <span class="font-semibold text-sm">Laporan Kerusakan</span>
                    </div>
                </a>

                <a href="{{ route('laporan.peminjaman.index') }}" 
                   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('laporan.peminjaman.*') ? 'bg-red-500 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700' }}">
                    <div class="w-10 h-10 {{ request()->routeIs('laporan.peminjaman.*') ? 'bg-white bg-opacity-20' : 'bg-gray-700' }} rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="flex-1">
                        <span class="font-semibold text-sm">Laporan Peminjaman</span>
                    </div>
                </a>

                <a href="{{ route('laporan.gangguan.index') }}" 
                   class="group flex items-center py-3 px-4 rounded-xl transition-all duration-300 {{ request()->routeIs('laporan.gangguan.*') ? 'bg-red-500 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-700' }}">
                    <div class="w-10 h-10 {{ request()->routeIs('laporan.gangguan.*') ? 'bg-white bg-opacity-20' : 'bg-gray-700' }} rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-file-contract"></i>
                    </div>
                    <div class="flex-1">
                        <span class="font-semibold text-sm">Laporan Gangguan</span>
                    </div>
                </a>

                <!-- Divider -->
                <div class="border-t border-gray-700 my-4"></div>

            </nav>
        </div>

        <!-- Logout Bottom -->
        <div class="absolute bottom-0 left-0 right-0 h-[88px] p-4 bg-gray-900 border-t border-red-600">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white px-4 py-3 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div id="admin-main-content" class="flex-1 flex flex-col min-h-screen transition-all duration-500 ease-in-out">
        @yield('header')
        <main class="flex-1 p-6 bg-gray-50 dark:bg-gray-900 overflow-auto transition-colors duration-500">
            @yield('content')
        </main>
        <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 transition-colors duration-500 p-4 text-sm text-gray-600 dark:text-gray-400">
            &copy; {{ date('Y') }} SIPPTI+ Admin Panel | BPS Provinsi Jawa Tengah
        </footer>
    </div>

    <!-- Scripts -->
    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-overlay');
            const main = document.getElementById('admin-main-content');
            const isHidden = sidebar.classList.contains('-translate-x-full');
            if(isHidden) {
                sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('hidden'); main.style.filter='blur(3px)';
                setTimeout(()=>overlay.style.opacity='1',10);
            } else {
                sidebar.classList.add('-translate-x-full'); overlay.style.opacity='0'; main.style.filter='none';
                setTimeout(()=>overlay.classList.add('hidden'),300);
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
