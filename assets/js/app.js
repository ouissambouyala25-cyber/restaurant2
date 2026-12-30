/**
 * D01 / D20 (Bouyala) : Script global (menu mobile, animations scroll, alertes, confirmation).
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Menu burger responsive mobile
    const toggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-main-nav]');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const expanded = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    }

    // 2. Fermeture des messages flash / alertes
    document.querySelectorAll('[data-alert-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alert = btn.closest('.alert');
            if (alert) {
                alert.remove();
            }
        });
    });

    // 3. Animations légères d'apparition au scroll
    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && reveals.length > 0) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        reveals.forEach((el) => observer.observe(el));
    } else {
        reveals.forEach((el) => el.classList.add('visible'));
    }

    // 4. Demande de confirmation sur les actions sensibles (suppression, annulation)
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const msg = form.getAttribute('data-confirm') || 'Confirmer cette action ?';
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });
});
