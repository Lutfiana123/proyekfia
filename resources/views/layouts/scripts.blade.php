<script>
// Enhanced Dark Mode Toggle
function toggleDarkMode() {
    const htmlEl = document.documentElement;
    const isDark = htmlEl.classList.toggle('dark');
    localStorage.setItem('darkMode', isDark ? 'true' : 'false');
    
    // Update icon with smooth transition
    const moonIcon = document.querySelector('.dark-toggle i');
    if (moonIcon) {
        moonIcon.style.transform = 'scale(0)';
        setTimeout(() => {
            if (isDark) {
                moonIcon.className = 'fas fa-sun transition-transform duration-500';
            } else {
                moonIcon.className = 'fas fa-moon transition-transform duration-500';
            }
            moonIcon.style.transform = 'scale(1)';
        }, 150);
    }
    
    // Show a brief toast notification
    const message = isDark ? 'Mode gelap diaktifkan' : 'Mode terang diaktifkan';
    showMiniToast(message, isDark ? '🌙' : '☀️');
}

// Mini toast for dark mode toggle
function showMiniToast(message, icon) {
    const toast = document.createElement('div');
    toast.className = 'fixed top-20 right-4 z-50 bg-black bg-opacity-80 text-white px-4 py-2 rounded-lg text-sm backdrop-blur-sm transform scale-0 transition-all duration-300';
    toast.innerHTML = `<span class="mr-2">${icon}</span>${message}`;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.transform = 'scale(1)';
    }, 10);
    
    setTimeout(() => {
        toast.style.transform = 'scale(0)';
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}

// Enhanced Sidebar Toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const mainContent = document.getElementById('main-content');
    
    if (!sidebar || !overlay) return;
    
    const isHidden = sidebar.classList.contains('-translate-x-full');
    
    if (isHidden) {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        
        if (mainContent) {
            mainContent.style.filter = 'blur(2px)';
            mainContent.style.transition = 'filter 0.3s ease';
        }
        
        setTimeout(() => {
            overlay.style.opacity = '1';
        }, 10);
        
    } else {
        sidebar.classList.add('-translate-x-full');
        overlay.style.opacity = '0';
        
        if (mainContent) {
            mainContent.style.filter = 'none';
        }
        
        setTimeout(() => {
            overlay.classList.add('hidden');
        }, 300);
    }
}

// Enhanced Profile Menu Toggle
function toggleProfileMenu() {
    const menu = document.getElementById('profile-menu');
    const chevron = document.getElementById('profile-chevron');
    
    if (!menu || !chevron) return;
    
    const isHidden = menu.classList.contains('hidden');
    
    if (isHidden) {
        menu.classList.remove('hidden');
        menu.style.transformOrigin = 'top right';
        chevron.style.transform = 'rotate(180deg)';
        
        requestAnimationFrame(() => {
            menu.classList.remove('scale-95', 'opacity-0');
            menu.classList.add('scale-100', 'opacity-100');
        });
        
    } else {
        menu.classList.remove('scale-100', 'opacity-100');
        menu.classList.add('scale-95', 'opacity-0');
        chevron.style.transform = 'rotate(0deg)';
        
        setTimeout(() => {
            menu.classList.add('hidden');
        }, 300);
    }
}

// Enhanced Click Outside Handler
document.addEventListener('click', function(e) {
    const profileMenu = document.getElementById('profile-menu');
    const profileButton = profileMenu?.previousElementSibling;
    
    if (profileMenu && profileButton && 
        !profileButton.contains(e.target) && 
        !profileMenu.contains(e.target)) {
        
        if (!profileMenu.classList.contains('hidden')) {
            toggleProfileMenu();
        }
    }
});

// Enhanced Toast System
function showToast(message, type = 'success', duration = 5000) {
    const toast = document.createElement('div');
    const bgColor = type === 'success' ? 'bg-gradient-to-r from-green-500 to-emerald-600' : 
                   type === 'error' ? 'bg-gradient-to-r from-red-500 to-pink-600' : 
                   type === 'warning' ? 'bg-gradient-to-r from-yellow-500 to-orange-600' :
                   'bg-gradient-to-r from-blue-500 to-indigo-600';
    
    const iconClass = type === 'success' ? 'fa-check-circle' : 
                     type === 'error' ? 'fa-exclamation-circle' : 
                     type === 'warning' ? 'fa-exclamation-triangle' :
                     'fa-info-circle';
    
    toast.className = `toast fixed top-4 right-4 z-50 ${bgColor} text-white px-6 py-4 rounded-2xl shadow-2xl max-w-sm transform translate-x-full opacity-0 transition-all duration-500 backdrop-blur-sm border border-white border-opacity-20`;
    
    toast.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas ${iconClass} text-sm"></i>
                </div>
                <span class="font-medium">${message}</span>
            </div>
            <button onclick="hideToast(this)" class="ml-4 text-white hover:text-gray-200 transition-colors p-1">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    document.body.appendChild(toast);
    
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

// Initialize dark mode on page load
document.addEventListener('DOMContentLoaded', function() {
    const savedDarkMode = localStorage.getItem('darkMode');
    if (savedDarkMode === 'true') {
        document.documentElement.classList.add('dark');
        const moonIcon = document.querySelector('.dark-toggle i');
        if (moonIcon) {
            moonIcon.className = 'fas fa-sun transition-transform duration-500';
        }
    }
    
    // Add loading states to forms
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
                submitBtn.disabled = true;
                
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 5000);
            }
        });
    });
    
    // Add hover effects to cards
    document.querySelectorAll('.hover\\:scale-105').forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05) translateY(-4px)';
            this.style.boxShadow = '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)';
        });
        
        element.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1) translateY(0)';
            this.style.boxShadow = '';
        });
    });
});

// Keyboard Shortcuts
document.addEventListener('keydown', function(e) {
    // Alt + D for dark mode toggle
    if (e.altKey && e.key === 'd') {
        e.preventDefault();
        toggleDarkMode();
    }
    
    // Alt + S for sidebar toggle (mobile)
    if (e.altKey && e.key === 's') {
        e.preventDefault();
        toggleSidebar();
    }
    
    // Escape to close modals/dropdowns
    if (e.key === 'Escape') {
        const profileMenu = document.getElementById('profile-menu');
        
        if (profileMenu && !profileMenu.classList.contains('hidden')) {
            toggleProfileMenu();
        }
    }
});
</script>