import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import 'lenis/dist/lenis.css';

let smoothScroll;

export function scrollToPosition(target, options = {}) {
    const top = typeof target === 'number' ? target : target.getBoundingClientRect().top + window.scrollY;
    if (smoothScroll) {
        smoothScroll.scrollTo(top, { duration: 1.05, ...options });
        return;
    }
    window.scrollTo({ top: top + (options.offset ?? 0), behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
}

/** One scroll clock for Lenis and ScrollTrigger; touch keeps native inertia. */
export function initScrollExperience() {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const events = new AbortController();
    const tick = time => smoothScroll?.raf(time * 1000);
    const refresh = () => smoothScroll?.resize();
    const menu = document.querySelector('.menu-toggle');
    const dialogs = [...document.querySelectorAll('dialog')];
    const syncLock = () => {
        const locked = menu?.getAttribute('aria-expanded') === 'true' || dialogs.some(dialog => dialog.open);
        if (locked) smoothScroll?.stop();
        else smoothScroll?.start();
    };
    const syncPreference = () => {
        smoothScroll?.destroy();
        smoothScroll = undefined;
        if (reduced.matches) return;
        smoothScroll = new Lenis({
            autoRaf: false,
            lerp: .085,
            smoothWheel: true,
            syncTouch: false,
            anchors: false,
            prevent: node => node.classList.contains('pillar-scene-copy') && node.scrollHeight > node.clientHeight + 1,
        });
        smoothScroll.on('scroll', ScrollTrigger.update);
        syncLock();
    };
    syncPreference();
    reduced.addEventListener('change', syncPreference, { signal: events.signal });
    gsap.ticker.add(tick);
    gsap.ticker.lagSmoothing(0);
    ScrollTrigger.addEventListener('refresh', refresh);

    const locks = new MutationObserver(syncLock);
    if (menu) locks.observe(menu, { attributes: true, attributeFilter: ['aria-expanded'] });
    dialogs.forEach(dialog => locks.observe(dialog, { attributes: true, attributeFilter: ['open'] }));

    document.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        const link = event.target.closest('a[href]');
        if (!link || link.target === '_blank' || link.hasAttribute('download')) return;
        const url = new URL(link.href, location.href);
        if (url.origin !== location.origin || url.pathname !== location.pathname || url.search !== location.search || !url.hash) return;
        let target;
        try { target = document.getElementById(decodeURIComponent(url.hash.slice(1))); } catch { return; }
        if (!target) return;
        event.preventDefault();
        if (location.hash !== url.hash) history.pushState(null, '', url.hash);
        scrollToPosition(target, { offset: -112 });
        if (link.classList.contains('skip-link')) {
            target.setAttribute('tabindex', '-1');
            target.focus({ preventScroll: true });
            target.addEventListener('blur', () => target.removeAttribute('tabindex'), { once: true });
        }
    }, { signal: events.signal });

    window.addEventListener('pagehide', event => {
        if (event.persisted) return;
        events.abort();
        locks.disconnect();
        gsap.ticker.remove(tick);
        ScrollTrigger.removeEventListener('refresh', refresh);
        smoothScroll?.destroy();
        smoothScroll = undefined;
    }, { once: true });
}
