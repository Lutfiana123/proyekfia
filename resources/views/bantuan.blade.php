@extends('layouts.app')

@section('title', 'Bantuan & FAQ')
@section('subtitle', 'Pusat bantuan dan pertanyaan umum')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-yellow-500 to-orange-600 rounded-2xl shadow-2xl p-8 text-white">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center backdrop-blur-sm">
                <i class="fas fa-question-circle text-3xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-bold">Pusat Bantuan</h1>
                <p class="text-yellow-100 mt-1">Temukan jawaban untuk pertanyaan Anda</p>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
        <div class="relative">
            <input type="text" id="searchFAQ" placeholder="Cari pertanyaan atau topik..." onkeyup="filterFAQ()"
                class="w-full pl-12 pr-4 py-4 bg-gray-100 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-300 text-lg">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl"></i>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="#kerusakan" onclick="scrollToSection('kerusakan')"
            class="group bg-gradient-to-br from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 p-6 rounded-2xl text-white transition-all duration-300 shadow-lg hover:shadow-2xl hover:scale-105">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-tools text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold">Kerusakan</h3>
                    <p class="text-sm text-red-100">Cara lapor kerusakan</p>
                </div>
            </div>
        </a>

        <a href="#peminjaman" onclick="scrollToSection('peminjaman')"
            class="group bg-gradient-to-br from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 p-6 rounded-2xl text-white transition-all duration-300 shadow-lg hover:shadow-2xl hover:scale-105">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-handshake text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold">Peminjaman</h3>
                    <p class="text-sm text-green-100">Cara pinjam peralatan</p>
                </div>
            </div>
        </a>

        <a href="#gangguan" onclick="scrollToSection('gangguan')"
            class="group bg-gradient-to-br from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 p-6 rounded-2xl text-white transition-all duration-300 shadow-lg hover:shadow-2xl hover:scale-105">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold">Gangguan</h3>
                    <p class="text-sm text-yellow-100">Lapor gangguan sistem</p>
                </div>
            </div>
        </a>
    </div>

    <!-- FAQ Sections -->
    <div class="space-y-6">
        
        <!-- Kerusakan Section -->
        <div id="kerusakan" class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8 scroll-mt-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <i class="fas fa-tools mr-3 text-red-600"></i>
                FAQ Kerusakan
            </h2>

            <div class="space-y-3">
                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Bagaimana cara melaporkan kerusakan peralatan?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <ol class="list-decimal list-inside space-y-2 text-gray-600 dark:text-gray-400">
                            <li>Klik menu <strong>Kerusakan</strong> di sidebar</li>
                            <li>Pilih tombol <strong>Lapor Kerusakan Baru</strong></li>
                            <li>Isi form dengan lengkap (Jenis Barang, Nama Barang, Deskripsi)</li>
                            <li>Upload foto kerusakan (opsional tapi direkomendasikan)</li>
                            <li>Klik <strong>Submit Laporan</strong></li>
                        </ol>
                        <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-900 dark:bg-opacity-20 rounded-lg">
                            <p class="text-sm text-blue-800 dark:text-blue-300">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Tips:</strong> Sertakan foto kerusakan untuk mempercepat proses perbaikan
                            </p>
                        </div>
                    </div>
                </div>

                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Berapa lama waktu proses perbaikan?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-gray-600 dark:text-gray-400 mb-3">Waktu perbaikan bervariasi tergantung tingkat kerusakan:</p>
                        <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span><strong>Ringan:</strong> 1-3 hari kerja</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-yellow-500 mr-2 mt-1"></i>
                                <span><strong>Sedang:</strong> 3-7 hari kerja</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-red-500 mr-2 mt-1"></i>
                                <span><strong>Berat:</strong> 7-14 hari kerja</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Bagaimana cara mengecek status perbaikan?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-gray-600 dark:text-gray-400">
                            Anda bisa mengecek status di menu <strong>Kerusakan</strong> → Cari laporan Anda berdasarkan ID atau Nama Barang. 
                            Status akan ditampilkan dengan warna berbeda: <span class="text-yellow-600">Diajukan</span>, 
                            <span class="text-blue-600">Proses Perbaikan</span>, atau <span class="text-green-600">Selesai</span>.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peminjaman Section -->
        <div id="peminjaman" class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8 scroll-mt-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <i class="fas fa-handshake mr-3 text-green-600"></i>
                FAQ Peminjaman
            </h2>

            <div class="space-y-3">
                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Bagaimana cara mengajukan peminjaman?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <ol class="list-decimal list-inside space-y-2 text-gray-600 dark:text-gray-400">
                            <li>Klik menu <strong>Peminjaman</strong> di sidebar</li>
                            <li>Klik tombol <strong>Ajukan Peminjaman</strong></li>
                            <li>Pilih jenis dan nama barang yang ingin dipinjam</li>
                            <li>Tentukan tanggal pinjam dan rencana kembali</li>
                            <li>Isi keperluan peminjaman dengan jelas</li>
                            <li>Klik <strong>Submit Permohonan</strong></li>
                        </ol>
                        <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900 dark:bg-opacity-20 rounded-lg">
                            <p class="text-sm text-yellow-800 dark:text-yellow-300">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Permohonan memerlukan persetujuan admin sebelum disetujui
                            </p>
                        </div>
                    </div>
                </div>

                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Berapa lama maksimal peminjaman?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-gray-600 dark:text-gray-400 mb-3">Durasi peminjaman maksimal:</p>
                        <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                            <li><i class="fas fa-laptop text-blue-600 mr-2"></i><strong>Laptop/Komputer:</strong> 7 hari</li>
                            <li><i class="fas fa-video text-purple-600 mr-2"></i><strong>Proyektor:</strong> 3 hari</li>
                            <li><i class="fas fa-camera text-red-600 mr-2"></i><strong>Kamera:</strong> 5 hari</li>
                            <li><i class="fas fa-print text-green-600 mr-2"></i><strong>Printer:</strong> 14 hari</li>
                        </ul>
                        <p class="text-sm text-gray-500 mt-3">*Perpanjangan dapat diajukan jika diperlukan</p>
                    </div>
                </div>

                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Apa yang terjadi jika terlambat mengembalikan?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-gray-600 dark:text-gray-400 mb-3">Keterlambatan pengembalian akan mengakibatkan:</p>
                        <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                            <li class="flex items-start">
                                <i class="fas fa-times text-red-500 mr-2 mt-1"></i>
                                <span>Peringatan tertulis kepada atasan</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-times text-red-500 mr-2 mt-1"></i>
                                <span>Pemblokiran akses peminjaman sementara</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-times text-red-500 mr-2 mt-1"></i>
                                <span>Sanksi sesuai ketentuan berlaku</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gangguan Section -->
        <div id="gangguan" class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8 scroll-mt-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <i class="fas fa-exclamation-triangle mr-3 text-yellow-600"></i>
                FAQ Gangguan
            </h2>

            <div class="space-y-3">
                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Apa perbedaan Gangguan dan Kerusakan?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="p-4 bg-red-50 dark:bg-red-900 dark:bg-opacity-20 rounded-lg">
                                <h4 class="font-bold text-red-800 dark:text-red-300 mb-2">
                                    <i class="fas fa-tools mr-2"></i>Kerusakan
                                </h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Masalah pada <strong>hardware/perangkat fisik</strong> seperti laptop rusak, printer error, dll.
                                </p>
                            </div>
                            <div class="p-4 bg-yellow-50 dark:bg-yellow-900 dark:bg-opacity-20 rounded-lg">
                                <h4 class="font-bold text-yellow-800 dark:text-yellow-300 mb-2">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>Gangguan
                                </h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Masalah pada <strong>jaringan/sistem/software</strong> seperti internet lemot, aplikasi error, dll.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Apa saja jenis gangguan yang bisa dilaporkan?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                            <li><i class="fas fa-wifi text-blue-600 mr-2"></i><strong>Gangguan Jaringan:</strong> Internet lemot, WiFi error, koneksi terputus</li>
                            <li><i class="fas fa-cog text-purple-600 mr-2"></i><strong>Setting Jaringan:</strong> Perlu konfigurasi IP, VLAN, routing</li>
                            <li><i class="fas fa-desktop text-red-600 mr-2"></i><strong>Gangguan Perangkat:</strong> Software error, sistem hang, aplikasi crash</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Umum Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 lg:p-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                <i class="fas fa-question-circle mr-3 text-blue-600"></i>
                FAQ Umum
            </h2>

            <div class="space-y-3">
                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Bagaimana cara mengubah password?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-gray-600 dark:text-gray-400 mb-3">
                            Klik menu <strong>Profil</strong> di pojok kanan atas → Pilih <strong>Profil Saya</strong> → 
                            Scroll ke section <strong>Ubah Password</strong> → Masukkan password lama dan password baru → Klik <strong>Simpan</strong>.
                        </p>
                    </div>
                </div>

                <div class="faq-item border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                    <button onclick="toggleFAQ(this)" class="w-full flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors text-left">
                        <span class="font-semibold text-gray-900 dark:text-white">Siapa yang bisa saya hubungi jika ada masalah?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <div class="space-y-3">
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-phone text-green-600 mt-1"></i>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">Telepon</p>
                                    <p class="text-gray-600 dark:text-gray-400">024-1234567 ext. 123</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-envelope text-blue-600 mt-1"></i>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">Email</p>
                                    <p class="text-gray-600 dark:text-gray-400">it.support@bps.go.id</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-map-marker-alt text-red-600 mt-1"></i>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">Lokasi</p>
                                    <p class="text-gray-600 dark:text-gray-400">Ruang IT Lantai 2, BPS Jawa Tengah</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Support Card -->
    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-2xl p-8 text-white text-center">
        <i class="fas fa-headset text-6xl mb-4 opacity-80"></i>
        <h2 class="text-2xl font-bold mb-2">Tidak Menemukan Jawaban?</h2>
        <p class="text-blue-100 mb-6">Tim support kami siap membantu Anda</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="tel:024-1234567" 
                class="bg-white text-blue-600 px-6 py-3 rounded-xl font-semibold hover:bg-blue-50 transition-all duration-300 shadow-lg hover:scale-105">
                <i class="fas fa-phone mr-2"></i>
                Hubungi Kami
            </a>
            <a href="mailto:it.support@bps.go.id"
                class="bg-white bg-opacity-20 text-white border-2 border-white px-6 py-3 rounded-xl font-semibold hover:bg-opacity-30 transition-all duration-300 backdrop-blur-sm">
                <i class="fas fa-envelope mr-2"></i>
                Kirim Email
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('i');
    const isHidden = content.classList.contains('hidden');
    
    // Close all other FAQs
    document.querySelectorAll('.faq-content').forEach(item => {
        if (item !== content) {
            item.classList.add('hidden');
            item.previousElementSibling.querySelector('i').style.transform = 'rotate(0deg)';
        }
    });
    
    if (isHidden) {
        content.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
    }
}

function filterFAQ() {
    const searchValue = document.getElementById('searchFAQ').value.toLowerCase();
    const faqItems = document.querySelectorAll('.faq-item');
    let foundCount = 0;
    
    faqItems.forEach(item => {
        const question = item.querySelector('button span').textContent.toLowerCase();
        const answer = item.querySelector('.faq-content').textContent.toLowerCase();
        
        if (question.includes(searchValue) || answer.includes(searchValue)) {
            item.style.display = 'block';
            foundCount++;
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show toast if search is active
    if (searchValue.length > 2) {
        const message = foundCount > 0 
            ? `Ditemukan ${foundCount} hasil untuk "${searchValue}"` 
            : `Tidak ada hasil untuk "${searchValue}"`;
        
        if (window.SIPPTI && window.SIPPTI.showToast) {
            window.SIPPTI.showToast(message, foundCount > 0 ? 'info' : 'warning', 2000);
        }
    }
}

function scrollToSection(id) {
    event.preventDefault();
    const element = document.getElementById(id);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        
        // Highlight the section
        element.style.transition = 'all 0.3s ease';
        element.style.transform = 'scale(1.02)';
        setTimeout(() => {
            element.style.transform = 'scale(1)';
        }, 300);
    }
}

// Auto-close FAQs when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.faq-item')) {
        document.querySelectorAll('.faq-content').forEach(content => {
            content.classList.add('hidden');
            content.previousElementSibling.querySelector('i').style.transform = 'rotate(0deg)';
        });
    }
});

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.faq-content').forEach(content => {
            content.classList.add('hidden');
            content.previousElementSibling.querySelector('i').style.transform = 'rotate(0deg)';
        });
    }
    
    // Ctrl+F untuk fokus ke search
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        document.getElementById('searchFAQ').focus();
    }
});

// Highlight search terms
function highlightSearchTerms() {
    const searchValue = document.getElementById('searchFAQ').value.toLowerCase();
    if (searchValue.length < 3) return;
    
    document.querySelectorAll('.faq-item').forEach(item => {
        const question = item.querySelector('button span');
        const originalText = question.getAttribute('data-original') || question.textContent;
        
        if (!question.getAttribute('data-original')) {
            question.setAttribute('data-original', originalText);
        }
        
        if (originalText.toLowerCase().includes(searchValue)) {
            const regex = new RegExp(`(${searchValue})`, 'gi');
            const highlighted = originalText.replace(regex, '<mark class="bg-yellow-300 dark:bg-yellow-600">$1</mark>');
            question.innerHTML = highlighted;
        } else {
            question.textContent = originalText;
        }
    });
}

// Clear search
document.getElementById('searchFAQ').addEventListener('input', function() {
    if (this.value === '') {
        document.querySelectorAll('.faq-item').forEach(item => {
            item.style.display = 'block';
            const question = item.querySelector('button span');
            const original = question.getAttribute('data-original');
            if (original) {
                question.textContent = original;
            }
        });
    } else {
        highlightSearchTerms();
    }
});

console.log('✅ Bantuan page loaded successfully');
</script>
@endpush
@endsection