const header = document.getElementById('siteHeader');
const menuToggle = document.getElementById('menuToggle');
const mainNav = document.getElementById('mainNav');

function updateHeader(){
    if(!header) return;
    header.classList.toggle('scrolled', window.scrollY > 24);
}
updateHeader();
window.addEventListener('scroll', updateHeader, {passive:true});

menuToggle?.addEventListener('click', () => {
    const isOpen = mainNav.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
});
mainNav?.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
        mainNav.classList.remove('open');
        menuToggle?.setAttribute('aria-expanded', 'false');
    });
});

/* Reveal on scroll */
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if(entry.isIntersecting){
            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, {threshold:0.10, rootMargin:'0px 0px -40px 0px'});

document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

/* Lightweight parallax engine */
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const parallaxItems = [...document.querySelectorAll('[data-parallax-speed]')];

function renderParallax(){
    if(reduceMotion || window.innerWidth < 700) return;

    const viewportH = window.innerHeight;
    parallaxItems.forEach((el) => {
        const rect = el.parentElement.getBoundingClientRect();
        if(rect.bottom < -200 || rect.top > viewportH + 200) return;

        const speed = parseFloat(el.dataset.parallaxSpeed || '0');
        const centerOffset = (rect.top + rect.height / 2) - viewportH / 2;
        const movement = centerOffset * speed * -1;
        el.style.transform = `translate3d(0, ${movement}px, 0)`;
    });
}

let ticking = false;
function requestParallax(){
    if(!ticking){
        requestAnimationFrame(() => {
            renderParallax();
            ticking = false;
        });
        ticking = true;
    }
}
renderParallax();
window.addEventListener('scroll', requestParallax, {passive:true});
window.addEventListener('resize', requestParallax);


/* Count-up statistik dusun */
(() => {
    const counters = document.querySelectorAll('.count-up[data-count]');
    if (!counters.length) return;

    const formatNumber = (value) =>
        new Intl.NumberFormat('id-ID').format(Math.round(value));

    const animateCounter = (el) => {
        if (el.dataset.counted === 'true') return;
        el.dataset.counted = 'true';

        const target = Number(el.dataset.count || 0);

        if (reduceMotion) {
            el.textContent = formatNumber(target);
            return;
        }

        const duration = target >= 1000 ? 1700 : 1250;
        const startTime = performance.now();

        const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

        const frame = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            el.textContent = formatNumber(target * easeOutCubic(progress));

            if (progress < 1) {
                requestAnimationFrame(frame);
            } else {
                el.textContent = formatNumber(target);
            }
        };

        requestAnimationFrame(frame);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.35 });

    counters.forEach((counter) => observer.observe(counter));
})();
