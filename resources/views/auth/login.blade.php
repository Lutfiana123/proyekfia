<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Pengelolaan TI BPS Jateng</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            overflow-y: auto !important;
            min-height: 100vh;
        }

        /* Gradient Background */
        .bps-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #3b82f6 100%);
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Shapes */
        .bps-gradient::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .bps-gradient::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) scale(1);
            }
            50% {
                transform: translateY(-30px) scale(1.05);
            }
        }

        /* Logo Container - Tanpa Background Solid */
        .logo-wrapper {
            position: relative;
            animation: slideDown 0.8s ease-out;
        }

        /* Glow Effect untuk Logo */
        .logo-glow {
            position: absolute;
            inset: -20px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.4) 0%, transparent 70%);
            filter: blur(30px);
            animation: pulse 3s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 0.5;
                transform: scale(0.95);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }

        /* Logo Image Container */
        .logo-image-container {
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.3)) drop-shadow(0 0 20px rgba(255, 255, 255, 0.5));
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .logo-image-container:hover {
            transform: scale(1.1) rotate(-5deg);
            filter: drop-shadow(0 15px 40px rgba(0, 0, 0, 0.4)) drop-shadow(0 0 30px rgba(255, 255, 255, 0.8));
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Text Animation */
        .text-slide-in {
            animation: textSlide 1s ease-out;
        }

        @keyframes textSlide {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Text Glow Effect */
        .text-glow {
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.5), 0 0 40px rgba(255, 255, 255, 0.3);
        }

        /* Feature Cards Animation */
        .feature-card {
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
            transition: all 0.3s ease;
        }

        .feature-card:nth-child(1) { animation-delay: 0.2s; }
        .feature-card:nth-child(2) { animation-delay: 0.3s; }
        .feature-card:nth-child(3) { animation-delay: 0.4s; }
        .feature-card:nth-child(4) { animation-delay: 0.5s; }

        .feature-card:hover {
            transform: translateX(10px);
            background: rgba(255, 255, 255, 0.2) !important;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Illustration Float */
        .illustration {
            animation: floatIllustration 4s ease-in-out infinite;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.3));
        }

        @keyframes floatIllustration {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        /* Glass Effect Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Input Styles */
        .input-field {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }

        .input-field:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            transform: translateY(-2px);
        }

        /* Button Styles */
        .btn-login {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 30px -10px rgba(59, 130, 246, 0.5);
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        /* Alert Animation */
        .alert-slide {
            animation: slideInAlert 0.5s ease-out;
        }

        @keyframes slideInAlert {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Mobile Logo Glow */
        .mobile-logo-glow {
            position: absolute;
            inset: -15px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.4) 0%, transparent 70%);
            filter: blur(25px);
            animation: mobilePulse 3s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes mobilePulse {
            0%, 100% {
                opacity: 0.6;
                transform: scale(0.9);
            }
            50% {
                opacity: 1;
                transform: scale(1.1);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .bps-gradient {
                display: none;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        /* Modal Animation */
        .animate-modal {
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        /* Hide scrollbar when modal is open */
        body.modal-open {
            overflow: hidden;
        }
    </style>
</head>

<body class="bg-gray-50">

    <div class="flex min-h-screen">
        <!-- LEFT SIDE - Info Section -->
        <div class="hidden lg:flex lg:w-1/2 bps-gradient text-white relative">
            <div class="w-full p-12 flex flex-col justify-between relative z-10">

                <!-- Logo & Header -->
                <div class="logo-wrapper">
                    <div class="flex items-center gap-6 mb-12">
                        <!-- Logo BPS - Tanpa Background Solid -->
                        <div class="relative">
                            <!-- Glow Effect Background -->
                            <div class="logo-glow"></div>
                            <!-- Logo Image -->
                            <div class="logo-image-container">
                                <img src="{{ asset('img/logo_bps.png') }}" alt="Logo BPS" class="w-28 h-28 object-contain relative z-10">
                            </div>
                        </div>
                        
                        <!-- Text Header -->
                        <div class="leading-tight">
                            <p class="text-2xl font-black tracking-wide text-glow uppercase">BADAN PUSAT STATISTIK</p>
                            <p class="text-lg text-blue-100 font-bold mt-1">Provinsi Jawa Tengah</p>
                        </div>
                    </div>

                    <!-- Title & Description -->
                    <div class="max-w-lg text-slide-in">
                        <h1 class="text-5xl font-black mb-6 leading-tight">
                            Sistem Pengelolaan<br />
                            <span class="text-blue-200 text-glow">Perangkat TI</span>
                        </h1>
                        <p class="text-lg text-blue-100 mb-10 leading-relaxed font-medium">
                            Solusi terintegrasi untuk pengelolaan aset teknologi informasi yang efisien, modern, dan terstruktur
                        </p>

                        <!-- Feature Cards -->
                        <div class="space-y-4">
                            <!-- Laporan Kerusakan -->
                            <div class="feature-card flex items-start gap-4 bg-white/10 backdrop-blur-sm p-4 rounded-xl cursor-pointer border border-white/20">
                                <div class="bg-gradient-to-br from-blue-400 to-blue-600 p-3 rounded-xl shadow-lg flex-shrink-0">
                                    <i class="fas fa-tools text-2xl text-white"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg mb-1">Laporan Kerusakan</h3>
                                    <p class="text-sm text-blue-100 leading-relaxed">Kelola dan monitor laporan kerusakan perangkat secara real-time</p>
                                </div>
                            </div>

                            <!-- Peminjaman Perangkat -->
                            <div class="feature-card flex items-start gap-4 bg-white/10 backdrop-blur-sm p-4 rounded-xl cursor-pointer border border-white/20">
                                <div class="bg-gradient-to-br from-blue-400 to-blue-600 p-3 rounded-xl shadow-lg flex-shrink-0">
                                    <i class="fas fa-handshake text-2xl text-white"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg mb-1">Peminjaman Perangkat</h3>
                                    <p class="text-sm text-blue-100 leading-relaxed">Atur peminjaman perangkat dengan mudah dan cepat</p>
                                </div>
                            </div>

                            <!-- Laporan Gangguan -->
                            <div class="feature-card flex items-start gap-4 bg-white/10 backdrop-blur-sm p-4 rounded-xl cursor-pointer border border-white/20">
                                <div class="bg-gradient-to-br from-blue-400 to-blue-600 p-3 rounded-xl shadow-lg flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-2xl text-white"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg mb-1">Laporan Gangguan</h3>
                                    <p class="text-sm text-blue-100 leading-relaxed">Pantau dan kelola gangguan jaringan atau sistem</p>
                                </div>
                            </div>

                            <!-- Rekap Data -->
                            <div class="feature-card flex items-start gap-4 bg-white/10 backdrop-blur-sm p-4 rounded-xl cursor-pointer border border-white/20">
                                <div class="bg-gradient-to-br from-blue-400 to-blue-600 p-3 rounded-xl shadow-lg flex-shrink-0">
                                    <i class="fas fa-chart-bar text-2xl text-white"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg mb-1">Rekap Data</h3>
                                    <p class="text-sm text-blue-100 leading-relaxed">Rekapan seluruh aktivitas pengguna dalam sistem</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Illustration -->
                <div class="flex justify-center mt-8">
                    <img src="{{ asset('img/operator.png') }}" alt="Ilustrasi Operator" class="w-80 illustration">
                </div>

                <!-- Footer Info -->
                <div class="text-sm text-blue-100 border-t border-blue-400/30 pt-6 mt-8">
                    <p class="font-bold">&copy; 2025 Badan Pusat Statistik Provinsi Jawa Tengah</p>
                    <p class="text-xs mt-2 opacity-90">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Sistem Pengelolaan Perangkat TI - Version 2.0
                    </p>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-12 overflow-y-auto">
            <div class="w-full max-w-md">

                <!-- Mobile Logo -->
                <div class="lg:hidden flex flex-col items-center mb-10">
                    <div class="relative mb-6">
                        <!-- Mobile Glow Effect -->
                        <div class="mobile-logo-glow"></div>
                        <!-- Logo Image -->
                        <div class="relative z-10">
                            <img src="{{ asset('img/logo_bps.png') }}" alt="Logo BPS" class="w-24 h-24 object-contain" style="filter: drop-shadow(0 10px 25px rgba(59, 130, 246, 0.4));">
                        </div>
                    </div>
                    <div class="text-center">
                        <p class="text-xl font-black text-gray-800 mb-1">Badan Pusat Statistik</p>
                        <p class="text-sm text-gray-600 font-bold">Provinsi Jawa Tengah</p>
                    </div>
                </div>

                <!-- Login Card -->
                <div class="glass-card rounded-3xl p-8 lg:p-10">

                    <!-- Header -->
                    <div class="text-center mb-8">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl mb-5 shadow-xl">
                            <i class="fas fa-user-shield text-3xl text-white"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang</h2>
                        <p class="text-gray-600">Silakan login untuk melanjutkan ke sistem</p>
                    </div>

                    <!-- Success Alert -->
                    @if(session('success'))
                    <div class="alert-slide mb-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-xl shadow-sm">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Error Alert -->
                    @if(session('error'))
                    <div class="alert-slide mb-6 p-4 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 rounded-xl shadow-sm">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Validation Errors -->
                    @if($errors->any())
                    <div class="alert-slide mb-6 p-4 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 rounded-xl shadow-sm">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-red-500 text-xl mt-0.5"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                @foreach($errors->all() as $error)
                                <p class="text-sm font-medium text-red-800">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Login Form -->
                    <form action="{{ route('login') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Username Field -->
                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-semibold text-gray-700">
                                <i class="fas fa-user mr-2 text-gray-400"></i>
                                Username
                            </label>
                            <input
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Contoh: yuli.operator"
                                class="input-field w-full px-4 py-3.5 rounded-xl text-gray-700 font-medium focus:outline-none @error('username') border-red-400 @enderror"
                                required
                                autocomplete="username"
                                autofocus>
                            <div class="flex items-start mt-2">
                                <i class="fas fa-info-circle text-blue-500 text-xs mt-0.5 mr-2"></i>
                                <p class="text-xs text-gray-500 leading-relaxed">
                                    Gunakan username dari email BPS Anda (bagian sebelum @bps.go.id)
                                </p>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-2">
                            <label class="flex items-center text-sm font-semibold text-gray-700">
                                <i class="fas fa-lock mr-2 text-gray-400"></i>
                                Password
                            </label>
                            <div class="relative">
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    placeholder="Masukkan password Anda"
                                    class="input-field w-full px-4 py-3.5 pr-12 rounded-xl text-gray-700 font-medium focus:outline-none @error('password') border-red-400 @enderror"
                                    required>
                                <button
                                    type="button"
                                    onclick="togglePassword()"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors"
                                    tabindex="-1">
                                    <i class="fas fa-eye text-lg" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember & Forgot -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center cursor-pointer group">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                <span class="ml-2 text-sm text-gray-600 group-hover:text-gray-800 font-medium">Ingat saya</span>
                            </label>
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-700 font-semibold hover:underline">
                                Lupa password?
                            </a>
                        </div>

                        <!-- Submit Button -->
                        <button
                            type="submit"
                            class="btn-login w-full py-4 text-white font-bold rounded-xl shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-300 relative">
                            <span class="relative z-10 flex items-center justify-center">
                                <i class="fas fa-sign-in-alt mr-3"></i>
                                Masuk ke Sistem
                            </span>
                        </button>
                    </form>

                    <!-- Security Info -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <div class="flex items-center justify-center text-xs text-gray-500">
                            <i class="fas fa-shield-alt text-blue-500 mr-2"></i>
                            <span>Sistem ini dilindungi dan hanya untuk pengguna resmi BPS Jateng</span>
                        </div>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Butuh bantuan?
                        <button onclick="openContactModal()" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline ml-1 transition-colors">
                            <i class="fas fa-headset mr-1"></i>Hubungi Admin
                        </button>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hubungi Admin -->
    <div id="contactModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4" onclick="closeContactModal(event)">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 relative animate-modal" onclick="event.stopPropagation()">
            <!-- Close Button -->
            <button onclick="closeContactModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>

            <!-- Header -->
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl mb-4 shadow-lg">
                    <i class="fas fa-headset text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Hubungi Admin</h3>
                <p class="text-sm text-gray-600">Pilih salah satu cara untuk menghubungi tim admin kami</p>
            </div>

            <!-- Contact Options -->
            <div class="space-y-3">
                <!-- WhatsApp -->
                <a href="https://wa.me/6285225946100?text=Halo%20Admin%20BPS%20Jateng,%20saya%20butuh%20bantuan%20untuk%20login%20ke%20sistem" 
                   target="_blank"
                   class="flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 rounded-xl border border-green-200 transition-all group">
                    <div class="flex-shrink-0 w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fab fa-whatsapp text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800 group-hover:text-green-700">WhatsApp Admin</p>
                        <p class="text-sm text-gray-600">+62 852-2594-6100</p>
                    </div>
                    <i class="fas fa-arrow-right text-green-500 group-hover:translate-x-1 transition-transform"></i>
                </a>

                <!-- Email -->
                <a href="mailto:admin.ti@bps.go.id?subject=Bantuan%20Login%20Sistem%20TI&body=Halo%20Admin,%0A%0ASaya%20mengalami%20kendala%20dalam%20login%20ke%20sistem.%0A%0ANama:%20%0ANIP:%20%0AKendala:%20%0A%0ATerima%20kasih."
                   class="flex items-center gap-4 p-4 bg-gradient-to-r from-blue-50 to-sky-50 hover:from-blue-100 hover:to-sky-100 rounded-xl border border-blue-200 transition-all group">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-envelope text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800 group-hover:text-blue-700">Email Admin</p>
                        <p class="text-sm text-gray-600">admin.ti@bps.go.id</p>
                    </div>
                    <i class="fas fa-arrow-right text-blue-500 group-hover:translate-x-1 transition-transform"></i>
                </a>

                <!-- Telepon -->
                <a href="tel:+622470123456"
                   class="flex items-center gap-4 p-4 bg-gradient-to-r from-purple-50 to-indigo-50 hover:from-purple-100 hover:to-indigo-100 rounded-xl border border-purple-200 transition-all group">
                    <div class="flex-shrink-0 w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <i class="fas fa-phone text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800 group-hover:text-purple-700">Telepon Kantor</p>
                        <p class="text-sm text-gray-600">(024) 841-2802</p>
                    </div>
                    <i class="fas fa-arrow-right text-purple-500 group-hover:translate-x-1 transition-transform"></i>
                </a>

                <!-- Lokasi/Info -->
                <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-gray-50 to-slate-50 rounded-xl border border-gray-200">
                    <div class="flex-shrink-0 w-12 h-12 bg-gray-500 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800 mb-1">Lokasi Kantor</p>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            BPS Provinsi Jawa Tengah<br>
                            Jl. Pahlawan No.6, Pleburan, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50241<br>
                            <span class="text-gray-500">Jam Kerja: 07:30 - 16:00 WIB</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="mt-6 pt-4 border-t border-gray-200">
                <p class="text-xs text-center text-gray-500">
                    <i class="fas fa-info-circle mr-1"></i>
                    Tim admin kami siap membantu Anda dengan masalah login dan akses sistem
                </p>
            </div>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Open Contact Modal
        function openContactModal() {
            const modal = document.getElementById('contactModal');
            modal.classList.remove('hidden');
            document.body.classList.add('modal-open');
            
            // Add animation
            setTimeout(() => {
                modal.classList.add('opacity-100');
            }, 10);
        }

        // Close Contact Modal
        function closeContactModal(event) {
            const modal = document.getElementById('contactModal');
            
            // Check if clicked outside modal content or on close button
            if (!event || event.target === modal || event.target.closest('.fa-times')) {
                modal.classList.add('opacity-0');
                document.body.classList.remove('modal-open');
                
                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('opacity-0');
                }, 300);
            }
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeContactModal();
            }
        });

        // Auto-hide alerts after 6 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-slide');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 500);
            });
        }, 6000);

        // Smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';

        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        // Add loading state to button on submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        });
    </script>

</body>

</html>