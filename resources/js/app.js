// ============================================
// FormLogin - Interaksi & Animasi Frontend
// ============================================

// --------------------------------------------
// 0. Dark Mode Toggle (Optimasi)
// --------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('dark-mode-toggle');
    if (!toggleBtn) return;

    const applyTheme = (theme) => {
        document.documentElement.classList.toggle('dark', theme === 'dark');
        localStorage.setItem('theme', theme);
    };

    toggleBtn.addEventListener('click', () => {
        const isDark = document.documentElement.classList.contains('dark');
        applyTheme(isDark ? 'light' : 'dark');
    });

    // Sinkronkan jika sistem mengubah preferensi
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        if (!localStorage.getItem('theme')) {
            applyTheme(e.matches ? 'dark' : 'light');
        }
    });

    // ============================================
    // Optimasi: Tombol SELALU terlihat saat scroll
    // ============================================
    // 1. Tambahkan class 'is-scrolled' saat halaman di-scroll
    //    agar tombol mendapat shadow lebih tegas & kontras.
    // 2. Gunakan requestAnimationFrame + passive listener
    //    untuk performa scroll yang optimal.
    // 3. Tombol sudah position:fixed + z-index:9999,
    //    jadi tidak akan pernah menghilang saat scroll.
    const updateScrollState = () => {
        const scrolled = window.scrollY > 8;
        toggleBtn.classList.toggle('is-scrolled', scrolled);
    };

    let ticking = false;
    const onScroll = () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                updateScrollState();
                ticking = false;
            });
            ticking = true;
        }
    };

    // Jalankan sekali di awal
    updateScrollState();

    // Pasang scroll listener (passive = true untuk performa)
    window.addEventListener('scroll', onScroll, { passive: true });
});

// --------------------------------------------
// 1. Fade-in Animation (Scroll & Load)
// --------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    const fadeElements = document.querySelectorAll('.fade-in-up, .fade-in, .stagger-fade');

    // Konversi class stagger ke delay bertahap
    document.querySelectorAll('.stagger-fade').forEach((el, i) => {
        el.style.animationDelay = `${i * 100}ms`;
    });

    // Animasi langsung untuk elemen di viewport awal
    const appearOnScroll = () => {
        fadeElements.forEach(el => {
            const rect = el.getBoundingClientRect();
            const inView = rect.top < window.innerHeight - 50;
            const alreadyShown = el.classList.contains('fade-in-visible');

            if (inView && !alreadyShown) {
                el.classList.add('fade-in-visible');
            }
        });
    };

    // IntersectionObserver untuk performa
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        fadeElements.forEach(el => observer.observe(el));
    } else {
        appearOnScroll();
        window.addEventListener('scroll', appearOnScroll);
        appearOnScroll();
    }

    // Hero greeting typing effect
    const typingElement = document.querySelector('[data-typing]');
    if (typingElement) {
        const text = typingElement.textContent.trim();
        typingElement.textContent = '';
        let charIndex = 0;

        const typeChar = () => {
            if (charIndex < text.length) {
                typingElement.textContent += text.charAt(charIndex) + (text.charAt(charIndex) === '!' ? '' : '');
                charIndex++;
                setTimeout(typeChar, 35);
            } else {
                typingElement.classList.remove('typing-cursor');
            }
        };

        setTimeout(typeChar, 600);
        typingElement.classList.add('typing-cursor');
    }

    // Hover tilt effect untuk kartu statistik — scale 1.02 + shadow tebal
    document.querySelectorAll('.tilt-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            card.style.transform = `perspective(800px) rotateY(${x * 6}deg) rotateX(${y * -6}deg) translateY(-4px) scale(1.02)`;
            card.style.boxShadow = '0 20px 40px -12px rgba(79, 70, 229, 0.25)';
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
            card.style.boxShadow = '';
        });
    });
});

// --------------------------------------------
// 2. Counter Animation
// --------------------------------------------
function animateCounter(el) {
    const target = parseInt(el.dataset.counter || el.textContent.replace(/[^\d]/g, ''), 10) || 0;
    const suffix = el.dataset.counterSuffix || '';
    const prefix = el.dataset.counterPrefix || '';
    const pad = parseInt(el.dataset.counterPad || '0', 10);
    const duration = parseInt(el.dataset.counterDuration || '900', 10);
    const startTime = performance.now();

    const format = (num) => {
        const withPad = pad > 0 ? String(num).padStart(pad, '0') : num.toLocaleString('id-ID');
        return prefix + withPad + suffix;
    };

    const step = (currentTime) => {
        const progress = Math.min((currentTime - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
        el.textContent = format(Math.floor(eased * target));

        if (progress < 1) {
            requestAnimationFrame(step);
        }
    };

    requestAnimationFrame(step);
}

document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('[data-counter]');

    if ('IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(el => counterObserver.observe(el));
    } else {
        counters.forEach(animateCounter);
    }
});

// --------------------------------------------
// 3. Toast Notification System
// --------------------------------------------
function showToast(message, type = 'success', duration = 4000) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const icons = {
        success: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
        warning: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        info: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };

    const colors = {
        success: 'bg-emerald-50 border-emerald-200 text-emerald-700',
        error: 'bg-red-50 border-red-200 text-red-700',
        warning: 'bg-amber-50 border-amber-200 text-amber-700',
        info: 'bg-sky-50 border-sky-200 text-sky-700'
    };

    const toast = document.createElement('div');
    toast.className = `toast-slide-in pointer-events-auto flex items-center gap-3 border px-4 py-3 rounded-lg shadow-lg ${colors[type] || colors.info}`;
    toast.innerHTML = `
        <span class="shrink-0">${icons[type] || icons.info}</span>
        <span class="text-sm font-medium flex-1">${message}</span>
        <button class="toast-close shrink-0 p-1 hover:opacity-70 transition" aria-label="Tutup">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    `;

    container.appendChild(toast);

    const removeToast = () => {
        toast.classList.add('toast-slide-out');
        setTimeout(() => toast.remove(), 300);
    };

    toast.querySelector('.toast-close').addEventListener('click', removeToast);
    setTimeout(removeToast, duration);
}

// Konversi flash message Laravel ke toast
document.addEventListener('DOMContentLoaded', () => {
    const flashSuccess = document.querySelector('[data-flash-success]');
    const flashError = document.querySelector('[data-flash-error]');

    if (flashSuccess) {
        showToast(flashSuccess.dataset.flashSuccess, 'success');
    }
    if (flashError) {
        showToast(flashError.dataset.flashError, 'error');
    }

    // Auto-dismiss elemen flash inline
    document.querySelectorAll('[data-auto-dismiss]').forEach(el => {
        setTimeout(() => {
            el.classList.add('fade-out');
            setTimeout(() => el.remove(), 400);
        }, 4000);
    });
});

// --------------------------------------------
// 4. Password Toggle Show/Hide
// --------------------------------------------
function setupPasswordToggle(container) {
    const toggleBtn = container.querySelector('[data-toggle-password]');
    const input = container.querySelector('input[type="password"], input[type="text"]');

    if (!toggleBtn || !input) return;

    toggleBtn.addEventListener('click', () => {
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';

        toggleBtn.innerHTML = isPassword
            ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>'
            : '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>';
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-password-field]').forEach(setupPasswordToggle);
});

// --------------------------------------------
// 4b. Password Strength Indicator
// --------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    const passwordField = document.getElementById('password');
    if (!passwordField) return;

    const bars = ['strength-bar-1', 'strength-bar-2', 'strength-bar-3', 'strength-bar-4']
        .map(id => document.getElementById(id))
        .filter(Boolean);
    const text = document.getElementById('strength-text');
    if (!bars.length || !text) return;

    const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-emerald-500'];
    const labels = ['Sangat Lemah', 'Lemah', 'Sedang', 'Kuat'];

    passwordField.addEventListener('input', () => {
        const value = passwordField.value;
        let strength = 0;

        if (value.length >= 8) strength++;
        if (value.length >= 12) strength++;
        if (/[A-Z]/.test(value) && /[a-z]/.test(value)) strength++;
        if (/\d/.test(value) && /[^A-Za-z0-9]/.test(value)) strength++;

        bars.forEach((bar, index) => {
            bar.className = 'h-1.5 flex-1 rounded-full transition-all duration-300 ' +
                (index < strength ? colors[strength - 1] : 'bg-gray-200');
        });

        text.className = 'text-xs ' + (strength > 0 ? 'font-medium' : 'text-gray-400') +
            (strength === 1 ? ' text-red-600' :
                strength === 2 ? ' text-orange-600' :
                    strength === 3 ? ' text-yellow-600' :
                        strength === 4 ? ' text-emerald-600' : '');
        text.textContent = strength > 0 ? labels[strength - 1] : 'Kekuatan password';
    });
});

// --------------------------------------------
// 5. Sidebar Mobile Toggle (untuk dashboard)
// --------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const openBtn = document.getElementById('open-sidebar');
    const closeBtn = document.getElementById('close-sidebar');

    const openSidebar = () => {
        sidebar?.classList.remove('-translate-x-full');
        overlay?.classList.remove('hidden');
    };

    const closeSidebar = () => {
        sidebar?.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
    };

    openBtn?.addEventListener('click', openSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);
});

// --------------------------------------------
// 6. Profile Dropdown
// --------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    const profileButton = document.getElementById('profile-button');
    const profileDropdown = document.getElementById('profile-dropdown');
    const profileMenu = document.getElementById('profile-menu');

    profileButton?.addEventListener('click', (e) => {
        e.stopPropagation();
        profileDropdown?.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
        if (profileMenu && !profileMenu.contains(e.target)) {
            profileDropdown?.classList.add('hidden');
        }
    });
});

// --------------------------------------------
// 7. Smooth Scroll untuk anchor link
// --------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            const targetId = anchor.getAttribute('href');
            if (targetId.length > 1) {
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    });
});