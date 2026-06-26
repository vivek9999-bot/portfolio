import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {

    // ── Cursor glow ──
    const glow = document.getElementById('c-glow');
    if (glow) {
        let visible = false;
        document.addEventListener('mousemove', e => {
            glow.style.left = e.clientX + 'px';
            glow.style.top  = e.clientY + 'px';
            if (!visible) { glow.style.opacity = '1'; visible = true; }
        });
        document.addEventListener('mouseleave', () => { glow.style.opacity = '0'; visible = false; });
    }

    // ── Navbar scroll ──
    const navbar = document.getElementById('navbar');
    const updateNav = () => navbar?.classList.toggle('scrolled', window.scrollY > 50);
    window.addEventListener('scroll', updateNav, { passive: true });
    updateNav();

    // ── Mobile hamburger ──
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');

    hamburger?.addEventListener('click', () => {
        const open = !mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden', open);
        hamburger.classList.toggle('open', !open);
    });

    // Close on link tap
    mobileMenu?.querySelectorAll('a').forEach(a =>
        a.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            hamburger?.classList.remove('open');
        })
    );

    // ── Reveal on scroll ──
    const revealEls = document.querySelectorAll('.reveal-up,.reveal-left,.reveal-right,.reveal-fade');

    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const siblings = [...(entry.target.parentElement?.querySelectorAll(
                '.reveal-up,.reveal-left,.reveal-right,.reveal-fade'
            ) ?? [])];
            const delay = Math.min(siblings.indexOf(entry.target) * 90, 360);
            setTimeout(() => entry.target.classList.add('visible'), delay);
            revealObs.unobserve(entry.target);
        });
    }, { threshold: 0.07, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach(el => revealObs.observe(el));

    // ── Skill bars ──
    const barObs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const bar = entry.target;
            setTimeout(() => { bar.style.width = bar.dataset.width; }, 200);
            barObs.unobserve(bar);
        });
    }, { threshold: 0.3 });

    document.querySelectorAll('.skill-bar').forEach(b => barObs.observe(b));

    // ── Flash message auto-dismiss ──
    const flash = document.querySelector('[data-flash]');
    if (flash) {
        setTimeout(() => {
            flash.style.transition = 'opacity 0.5s';
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 500);
        }, 5000);
    }

});
