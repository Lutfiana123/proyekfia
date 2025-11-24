<!DOCTYPE html>
<html lang="id" class="scroll-smooth transition-colors duration-500">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SIPPTI+')</title>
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
        html,
        body {
            transition: background-color 0.5s, color 0.5s;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        /* Sidebar styling - WIDTH FIXED */
        #sidebar {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 288px;
        }

        /* Main content area - SEJAJAR DENGAN SIDEBAR */
        @media (min-width: 1024px) {
            #main-content {
                margin-left: 288px;
                width: calc(100% - 288px);
            }
        }
        
        @media (max-width: 1023px) {
            #main-content {
                margin-left: 0;
                width: 100%;
            }
        }

        #main-content {
            transition: filter 0.3s ease, transform 0.3s ease;
        }

        .hover\:scale-105 {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #667eea, #764ba2);
            border-radius: 10px;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #374151, #1f2937);
        }

        .toast {
            animation: slideInRight 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            backdrop-filter: blur(10px);
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%) scale(0.8);
                opacity: 0;
            }
            to {
                transform: translateX(0) scale(1);
                opacity: 1;
            }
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
    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-60 hidden z-30 lg:hidden transition-all duration-300 backdrop-blur-sm" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR -->
    @include('layouts.sidebar')

    <!-- Main Content Wrapper -->
    <div id="main-content" class="flex-1 flex flex-col transition-all duration-500 ease-in-out min-h-screen">

        <!-- HEADER - SEJAJAR DENGAN CONTENT -->
        <header class="sticky top-0 z-20 bg-white/90 dark:bg-gray-800/90 backdrop-blur-lg border-b border-gray-200 dark:border-gray-700 shadow-lg">
            <div class="flex items-center justify-between px-6 py-4">
                <!-- Left: Toggle + Title -->
                <div class="flex items-center space-x-4 flex-1 min-w-0">
                    <!-- Mobile menu button -->
                    <button onclick="toggleSidebar()"
                        class="lg:hidden p-3 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-all duration-300 hover:scale-105 active:scale-95 flex-shrink-0">
                        <i class="fas fa-bars text-xl"></i>
                    </button>

                    <div class="flex flex-col min-w-0">
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent truncate">
                            @yield('title', 'Dashboard')
                        </h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400 font-medium truncate">
                            @yield('subtitle', 'Sistem Inventaris PTI+')
                        </p>
                    </div>
                </div>

                <!-- Right: Actions -->
                <div class="flex items-center space-x-3 flex-shrink-0">
                    <!-- Search (hidden on small screens) -->
                    <div class="hidden md:block relative">
                        <input type="text" placeholder="Cari..."
                            class="w-64 pl-10 pr-4 py-2 bg-gray-100 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button onclick="toggleDarkMode()"
                        class="dark-toggle px-4 py-2 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white rounded-xl transition-all duration-300 flex items-center space-x-2 shadow-lg hover:shadow-xl hover:scale-105 active:scale-95">
                        <i class="fas fa-moon transition-all duration-500"></i>
                        <span class="hidden sm:inline text-sm font-semibold">Mode</span>
                    </button>

                    <!-- Profile Menu -->
                    <div class="relative">
                        <button onclick="toggleProfileMenu()"
                            class="flex items-center space-x-3 p-2 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 active:scale-95">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <div class="hidden sm:block text-left">
                                <p class="text-sm font-semibold leading-tight">{{ auth()->user()?->nama_pegawai ?? auth()->user()?->name ?? session('nama', 'User') }}</p>
                                <p class="text-xs opacity-80 leading-tight">{{ auth()->user()?->nipbaru ?? session('nip', 'Guest') }}</p>
                            </div>
                            <i class="fas fa-chevron-down text-xs transition-transform duration-300" id="profile-chevron"></i>
                        </button>

                        <!-- Profile Dropdown -->
                        <div id="profile-menu"
                            class="hidden absolute right-0 mt-3 w-80 bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 py-3 z-50 backdrop-blur-xl transform origin-top-right scale-95 opacity-0 transition-all duration-300">

                            <!-- Profile Header -->
                            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-600 rounded-t-2xl">
                                <div class="flex items-center space-x-4">
                                    <div class="relative">
                                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center shadow-lg">
                                            <i class="fas fa-user text-white text-xl"></i>
                                        </div>
                                        <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-400 rounded-full border-3 border-white flex items-center justify-center">
                                            <i class="fas fa-check text-white text-xs"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-800 dark:text-gray-100 text-lg">{{ auth()->user()?->nama_pegawai ?? auth()->user()?->name ?? session('nama', 'User') }}</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ auth()->user()?->email ?? session('email', 'email@domain.com') }}</p>
                                        <p class="text-xs text-green-600 dark:text-green-400 font-medium bg-green-100 dark:bg-green-900 px-2 py-1 rounded-full inline-block mt-1">
                                            {{ auth()->user()?->nipbaru ?? session('nip', 'NIP: -') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Menu Items -->
                            <div class="py-2">
                                {{-- Profil Saya --}}
                                @php
                                    $profileUrl = null;
                                    if (Route::has('profile')) {
                                        $profileUrl = route('profile');
                                    } elseif (Route::has('admin.profile')) {
                                        $profileUrl = route('admin.profile');
                                    } else {
                                        $profileUrl = url('/profile');
                                    }

                                    $pengaturanUrl = Route::has('pengaturan') ? route('pengaturan') : (Route::has('admin.pengaturan') ? route('admin.pengaturan') : url('/pengaturan'));
                                    $bantuanUrl = Route::has('bantuan') ? route('bantuan') : (Route::has('admin.bantuan') ? route('admin.bantuan') : url('/bantuan'));
                                @endphp

                                <a href="{{ $profileUrl }}" class="flex items-center px-6 py-3 text-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200 group">
                                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                                        <i class="fas fa-user-circle text-blue-600 dark:text-blue-400"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 dark:text-gray-200">Profil Saya</p>
                                        <p class="text-xs text-gray-500">Kelola informasi akun</p>
                                    </div>
                                </a>

                                <a href="{{ $pengaturanUrl }}" class="flex items-center px-6 py-3 text-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200 group">
                                    <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                                        <i class="fas fa-cog text-purple-600 dark:text-purple-400"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 dark:text-gray-200">Pengaturan</p>
                                        <p class="text-xs text-gray-500">Preferensi aplikasi</p>
                                    </div>
                                </a>

                                <a href="{{ $bantuanUrl }}" class="flex items-center px-6 py-3 text-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-200 group">
                                    <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                                        <i class="fas fa-question-circle text-yellow-600 dark:text-yellow-400"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 dark:text-gray-200">Bantuan & FAQ</p>
                                        <p class="text-xs text-gray-500">Panduan pengguna</p>
                                    </div>
                                </a>
                            </div>

                            <!-- Logout -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-2">
                                @php
                                    $logoutAction = Route::has('logout') ? route('logout') : url('/logout');
                                @endphp

                                <form action="{{ $logoutAction }}" method="POST">
                                    @if (Route::has('logout'))
                                        @csrf
                                    @else
                                        {{-- jika route logout tidak didefinisikan, tetap kirim CSRF supaya aman --}}
                                        @csrf
                                    @endif

                                    <button type="submit"
                                        class="w-full flex items-center px-6 py-3 text-sm hover:bg-red-50 dark:hover:bg-red-900 text-red-600 dark:text-red-400 transition-all duration-200 group">
                                        <div class="w-10 h-10 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-200">
                                            <i class="fas fa-sign-out-alt text-red-600 dark:text-red-400"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium">Logout</p>
                                            <p class="text-xs opacity-75">Keluar dari sistem</p>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-6 bg-gray-50 dark:bg-gray-900 overflow-auto transition-colors duration-500">
            <div class="page-transition">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 transition-colors duration-500">
            <div class="px-6 py-4">
                <div class="flex flex-col sm:flex-row justify-between items-center text-sm text-gray-600 dark:text-gray-400">
                    <div class="flex items-center space-x-4">
                        <p>&copy; {{ date('Y') }} SIPPTI+. All rights reserved.</p>
                        <span class="text-gray-300 dark:text-gray-600">|</span>
                        <p>Made with <i class="fas fa-heart text-red-500 animate-pulse"></i> by IT Team</p>
                    </div>
                    <div class="flex items-center space-x-4 mt-2 sm:mt-0">
                        <span class="px-2 py-1 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-full text-xs font-semibold">
                            v2.1.0
                        </span>
                        <div class="flex items-center text-xs">
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse mr-2"></div>
                            <span>System Online</span>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Toast Notifications Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <!-- Session Toast Notifications -->
    @if (session('success'))
    <div id="toast-success" class="toast fixed top-4 right-4 z-50 bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-4 rounded-2xl shadow-2xl max-w-sm border border-green-400 border-opacity-30">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3 backdrop-blur-sm">
                    <i class="fas fa-check-circle text-lg"></i>
                </div>
                <div>
                    <p class="font-semibold">Success!</p>
                    <p class="text-sm opacity-90">{{ session('success') }}</p>
                </div>
            </div>
            <button onclick="hideToast(this)" class="ml-4 text-white hover:text-gray-200 transition-colors p-1 hover:bg-white hover:bg-opacity-20 rounded-lg">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-success');
            if (toast) hideToast(toast.querySelector('button'));
        }, 5000);
    </script>
    @endif

    @if (session('error'))
    <div id="toast-error" class="toast fixed top-4 right-4 z-50 bg-gradient-to-r from-red-500 to-pink-600 text-white px-6 py-4 rounded-2xl shadow-2xl max-w-sm border border-red-400 border-opacity-30">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-3 backdrop-blur-sm">
                    <i class="fas fa-exclamation-circle text-lg"></i>
                </div>
                <div>
                    <p class="font-semibold">Error!</p>
                    <p class="text-sm opacity-90">{{ session('error') }}</p>
                </div>
            </div>
            <button onclick="hideToast(this)" class="ml-4 text-white hover:text-gray-200 transition-colors p-1 hover:bg-white hover:bg-opacity-20 rounded-lg">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-error');
            if (toast) hideToast(toast.querySelector('button'));
        }, 5000);
    </script>
    @endif

    <!-- JavaScript Functions -->
    <script>
        // ============= DARK MODE =============
        
        function toggleDarkMode() {
            const htmlEl = document.documentElement;
            const isDark = htmlEl.classList.toggle('dark');
            localStorage.setItem('darkMode', isDark ? 'true' : 'false');

            const moonIcon = document.querySelector('.dark-toggle i');
            if (moonIcon) {
                moonIcon.style.transform = 'scale(0)';
                setTimeout(() => {
                    moonIcon.className = isDark ? 'fas fa-sun transition-all duration-500' : 'fas fa-moon transition-all duration-500';
                    moonIcon.style.transform = 'scale(1)';
                }, 200);
            }

            showMiniToast(isDark ? 'Mode gelap diaktifkan' : 'Mode terang diaktifkan', isDark ? '🌙' : '☀️');
        }

        function showMiniToast(message, icon) {
            const toast = document.createElement('div');
            toast.className = 'fixed top-20 right-4 z-50 bg-black bg-opacity-90 text-white px-4 py-2 rounded-xl text-sm backdrop-blur-sm transform scale-0 transition-all duration-300 shadow-lg';
            toast.innerHTML = `<span class="mr-2 text-lg">${icon}</span>${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.style.transform = 'scale(1)', 10);
            setTimeout(() => {
                toast.style.transform = 'scale(0)';
                setTimeout(() => toast.remove(), 300);
            }, 2500);
        }

        // ============= SIDEBAR =============
        
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const mainContent = document.getElementById('main-content');

            if (!sidebar || !overlay) return;

            const isHidden = sidebar.classList.contains('-translate-x-full');

            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                if (mainContent) mainContent.style.filter = 'blur(3px)';
                setTimeout(() => overlay.style.opacity = '1', 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.style.opacity = '0';
                if (mainContent) mainContent.style.filter = 'none';
                setTimeout(() => overlay.classList.add('hidden'), 300);
            }
        }

        // ============= PROFILE MENU =============
        
        function toggleProfileMenu() {
            const menu = document.getElementById('profile-menu');
            const chevron = document.getElementById('profile-chevron');

            if (!menu || !chevron) return;

            const isHidden = menu.classList.contains('hidden');

            if (isHidden) {
                menu.classList.remove('hidden');
                chevron.style.transform = 'rotate(180deg)';
                requestAnimationFrame(() => {
                    menu.classList.remove('scale-95', 'opacity-0');
                    menu.classList.add('scale-100', 'opacity-100');
                });
            } else {
                menu.classList.remove('scale-100', 'opacity-100');
                menu.classList.add('scale-95', 'opacity-0');
                chevron.style.transform = 'rotate(0deg)';
                setTimeout(() => menu.classList.add('hidden'), 300);
            }
        }

        // ============= TOAST SYSTEM =============
        
        function showToast(message, type = 'success', duration = 5000) {
            const toastContainer = document.getElementById('toast-container') || (() => {
                const container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'fixed top-4 right-4 z-50 space-y-2';
                document.body.appendChild(container);
                return container;
            })();

            const toast = document.createElement('div');
            const toastId = 'toast-' + Date.now();
            toast.id = toastId;

            const typeConfig = {
                success: { bg: 'from-green-500 to-emerald-600', icon: 'fa-check-circle', border: 'border-green-400' },
                error: { bg: 'from-red-500 to-pink-600', icon: 'fa-exclamation-circle', border: 'border-red-400' },
                warning: { bg: 'from-yellow-500 to-orange-600', icon: 'fa-exclamation-triangle', border: 'border-yellow-400' },
                info: { bg: 'from-blue-500 to-indigo-600', icon: 'fa-info-circle', border: 'border-blue-400' }
            };

            const config = typeConfig[type] || typeConfig.info;

            toast.className = `toast bg-gradient-to-r ${config.bg} text-white px-6 py-4 rounded-2xl shadow-2xl max-w-sm transform translate-x-full opacity-0 transition-all duration-500 backdrop-blur-sm border ${config.border} border-opacity-30`;

            toast.innerHTML = `
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm">
                            <i class="fas ${config.icon} text-lg"></i>
                        </div>
                        <div>
                            <p class="font-semibold capitalize">${type}!</p>
                            <p class="text-sm opacity-90">${message}</p>
                        </div>
                    </div>
                    <button onclick="hideToast(this)" class="ml-4 text-white hover:text-gray-200 transition-colors p-1 hover:bg-white hover:bg-opacity-20 rounded-lg">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;

            toastContainer.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.remove('translate-x-full', 'opacity-0');
                toast.classList.add('translate-x-0', 'opacity-100');
            });

            setTimeout(() => hideToast(toast.querySelector('button')), duration);
        }

        function hideToast(button) {
            const toast = button.closest('.toast');
            if (!toast) return;

            toast.classList.remove('translate-x-0', 'opacity-100');
            toast.classList.add('translate-x-full', 'opacity-0');

            setTimeout(() => toast.remove(), 500);
        }

        // ============= EVENT LISTENERS =============
        
        document.addEventListener('click', function(e) {
            const profileMenu = document.getElementById('profile-menu');
            const profileButton = profileMenu?.previousElementSibling;

            if (profileMenu && profileButton && !profileButton.contains(e.target) && !profileMenu.contains(e.target)) {
                if (!profileMenu.classList.contains('hidden')) {
                    toggleProfileMenu();
                }
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const savedDarkMode = localStorage.getItem('darkMode');
            if (savedDarkMode === 'true') {
                document.documentElement.classList.add('dark');
                const moonIcon = document.querySelector('.dark-toggle i');
                if (moonIcon) moonIcon.className = 'fas fa-sun transition-all duration-500';
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.altKey && e.key.toLowerCase() === 'd') {
                e.preventDefault();
                toggleDarkMode();
            }
            if (e.altKey && e.key.toLowerCase() === 's') {
                e.preventDefault();
                toggleSidebar();
            }
            if (e.key === 'Escape') {
                const profileMenu = document.getElementById('profile-menu');
                if (profileMenu && !profileMenu.classList.contains('hidden')) {
                    toggleProfileMenu();
                }
            }
        });

        window.SIPPTI = { showToast, hideToast, toggleDarkMode, toggleSidebar };
    </script>

    @stack('scripts')
</body>
</html>
