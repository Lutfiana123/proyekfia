<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SIPPTI+</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Mobile responsive adjustments */
        @media (max-width: 1024px) {
            main {
                margin-left: 0 !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300">

    <!-- Wrapper untuk seluruh layout -->
    <div class="min-h-screen">
        
        <!-- Header (Fixed di atas) -->
        @include('layouts.header')
        
        <!-- Sidebar (Fixed di kiri) -->
        @include('layouts.sidebar')
        
        <!-- Main Content Area (dengan margin left untuk sidebar & padding top untuk header) -->
        <main class="lg:ml-[288px] pt-[89px] min-h-screen transition-all duration-500 bg-gray-50 dark:bg-gray-900">
            <div class="p-0">
                @yield('content')
            </div>
        </main>
        
    </div>

    <!-- Overlay untuk mobile sidebar (muncul saat sidebar terbuka di mobile) -->
    <div id="sidebar-overlay" 
         class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden hidden transition-opacity duration-300"
         onclick="toggleSidebar()">
    </div>

    <!-- JavaScript -->
    <script>
        // ============================================
        // Toggle Sidebar untuk Mobile
        // ============================================
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            if (sidebar && overlay) {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }
        }

        // ============================================
        // Toggle Profile Dropdown Menu
        // ============================================
        function toggleProfileMenu() {
            const menu = document.getElementById('profile-menu');
            const chevron = document.getElementById('profile-chevron');
            
            if (menu && chevron) {
                if (menu.classList.contains('hidden')) {
                    // Buka menu
                    menu.classList.remove('hidden');
                    setTimeout(() => {
                        menu.classList.remove('scale-95', 'opacity-0');
                        menu.classList.add('scale-100', 'opacity-100');
                    }, 10);
                    chevron.classList.add('rotate-180');
                } else {
                    // Tutup menu
                    menu.classList.remove('scale-100', 'opacity-100');
                    menu.classList.add('scale-95', 'opacity-0');
                    chevron.classList.remove('rotate-180');
                    setTimeout(() => {
                        menu.classList.add('hidden');
                    }, 300);
                }
            }
        }

        // ============================================
        // Close profile menu saat klik di luar
        // ============================================
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('profile-menu');
            const button = event.target.closest('button[onclick="toggleProfileMenu()"]');
            
            if (menu && !menu.contains(event.target) && !button) {
                if (!menu.classList.contains('hidden')) {
                    toggleProfileMenu();
                }
            }
        });

        // ============================================
        // Dark Mode Toggle
        // ============================================
        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = html.classList.contains('dark');
            const icon = document.querySelector('.dark-toggle i');
            
            if (isDark) {
                // Switch ke Light Mode
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                if (icon) {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                }
            } else {
                // Switch ke Dark Mode
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                if (icon) {
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                }
            }
        }

        // ============================================
        // Load theme saat halaman dimuat
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            const theme = localStorage.getItem('theme');
            const icon = document.querySelector('.dark-toggle i');
            
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                if (icon) {
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                }
            } else {
                if (icon) {
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                }
            }

            console.log('✅ Layout loaded successfully');
            console.log('📱 Theme:', theme || 'light');
        });

        // ============================================
        // Close sidebar saat klik link di mobile
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('#sidebar a');
            
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 1024) {
                        toggleSidebar();
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>