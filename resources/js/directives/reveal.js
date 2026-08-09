const observer = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                reveal(entry.target);
            }
        });
    },
    { threshold: 0.15, rootMargin: '0px 0px -48px 0px' },
);

const REVEAL_DURATION = 700;
const CLEANUP_BUFFER = 150;

function reveal(el) {
    if (!el.classList.contains('is-revealed')) {
        el.classList.add('is-revealed');
    }
    observer.unobserve(el);
    const delay = parseFloat(el.dataset.revealDelay || '0');
    window.setTimeout(() => {
        el.classList.remove('reveal', 'is-revealed');
        el.removeAttribute('data-reveal-delay');
        el.style.transitionDelay = '';
    }, REVEAL_DURATION + delay + CLEANUP_BUFFER);
}

const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

export default {
    mounted(el, binding) {
        el.classList.add('reveal');
        const delay = typeof binding.value === 'number' ? binding.value : 0;
        if (delay > 0) {
            el.dataset.revealDelay = String(delay);
            el.style.transitionDelay = `${delay}ms`;
        }
        if (prefersReducedMotion()) {
            el.classList.remove('reveal');
            el.style.transitionDelay = '';
            return;
        }
        observer.observe(el);
    },
    unmounted(el) {
        observer.unobserve(el);
        el.classList.remove('reveal', 'is-revealed');
        el.style.transitionDelay = '';
    },
};
