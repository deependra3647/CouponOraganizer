/**
 * Digital Coupon Organizer — UI interactions & USP features
 */
(function () {
    const html = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');
    const profileDropdown = document.getElementById('profileDropdown');
    const profileBtn = document.getElementById('profileDropdownBtn');
    const toastContainer = document.getElementById('toastContainer');

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        if (themeIcon) {
            themeIcon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }
        localStorage.setItem('dco-theme', theme);
    }

    const savedTheme = localStorage.getItem('dco-theme');
    const serverTheme = html.getAttribute('data-theme');
    if (savedTheme) {
        applyTheme(savedTheme);
    } else if (serverTheme) {
        applyTheme(serverTheme);
    }

    themeToggle?.addEventListener('click', () => {
        const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        applyTheme(next);
    });

    sidebarToggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('open');
        overlay?.classList.toggle('show');
    });

    overlay?.addEventListener('click', () => {
        sidebar?.classList.remove('open');
        overlay.classList.remove('show');
    });

    profileBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        profileDropdown?.classList.toggle('open');
    });

    document.addEventListener('click', () => {
        profileDropdown?.classList.remove('open');
    });

    /** Toast notifications */
    function showToast(message, icon = 'bi-check-circle-fill') {
        if (!toastContainer) return;
        const el = document.createElement('div');
        el.className = 'dco-toast';
        el.innerHTML = `<i class="bi ${icon}"></i> ${message}`;
        toastContainer.appendChild(el);
        setTimeout(() => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(8px)';
            setTimeout(() => el.remove(), 300);
        }, 2800);
    }

    /** Copy coupon code */
    document.querySelectorAll('[data-copy-code]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const code = btn.getAttribute('data-copy-code');
            navigator.clipboard.writeText(code).then(() => {
                showToast('Code copied: ' + code, 'bi-clipboard-check');
            }).catch(() => {
                showToast('Copy failed — select code manually', 'bi-exclamation-circle');
            });
        });
    });

    /** Flip wallet cards */
    document.querySelectorAll('.dco-flip-card').forEach((card) => {
        card.addEventListener('click', (e) => {
            if (e.target.closest('[data-copy-code]') || e.target.closest('a')) return;
            card.classList.toggle('flipped');
        });
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                card.classList.toggle('flipped');
            }
        });
    });

    /** Animated savings vault counter */
    document.querySelectorAll('[data-count-up]').forEach((el) => {
        const target = parseFloat(el.getAttribute('data-count-up')) || 0;
        const duration = 1200;
        const start = performance.now();
        function tick(now) {
            const p = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = (target * eased).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    });

    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('click', (e) => {
            if (!confirm(el.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    document.querySelectorAll('form[data-loading]').forEach((form) => {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="dco-loader"></span> Processing...';
            }
        });
    });
})();
