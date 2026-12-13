document.addEventListener('alpine:init', () => {
    Alpine.directive('reveal', (el) => {
        el.style.setProperty('--reveal-delay', `${Math.min(Number(el.dataset.delay || 0), 360)}ms`);
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            el.classList.add('is-revealed');
            return;
        }
        const observer = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                el.classList.add('is-revealed');
                observer.unobserve(el);
            }
        }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });
        observer.observe(el);
    });

    Alpine.directive('counter', (el) => {
        const target = Number(el.dataset.counter || 0);
        if (!target || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            el.textContent = target.toString();
            return;
        }
        let started = false;
        const observer = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting || started) return;
            started = true;
            const duration = 700;
            const start = performance.now();
            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.round(target * eased).toLocaleString();
                if (progress < 1) requestAnimationFrame(tick);
                else observer.unobserve(el);
            };
            requestAnimationFrame(tick);
        }, { threshold: 0.5 });
        observer.observe(el);
    });
});

window.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.ripple-button').forEach((button) => {
        button.addEventListener('click', (event) => {
            const rect = button.getBoundingClientRect();
            const ripple = document.createElement('span');
            ripple.className = 'ripple';
            ripple.style.left = `${event.clientX - rect.left - 6}px`;
            ripple.style.top = `${event.clientY - rect.top - 6}px`;
            button.appendChild(ripple);
            setTimeout(() => ripple.remove(), 550);
        });
    });

    const header = document.querySelector('[data-store-header]');
    if (header) {
        let previousY = window.scrollY;
        window.addEventListener('scroll', () => {
            const currentY = window.scrollY;
            header.classList.toggle('header-hidden', currentY > previousY && currentY > 100);
            header.classList.toggle('header-scrolled', currentY > 12);
            previousY = currentY;
        }, { passive: true });
    }
});
