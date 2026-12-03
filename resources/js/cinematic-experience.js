import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { animate, hover, press } from 'motion';

gsap.registerPlugin(ScrollTrigger);

export function initCinematicExperience() {
    const media = gsap.matchMedia();
    const hero = document.querySelector('.gospel-world-hero');

    media.add('(min-width: 1000px) and (min-height: 700px) and (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)', () => {
        if (!hero) return;
        const passage = hero.querySelector('.hero-scroll-passage');
        const copy = hero.querySelector('.narrated-center');
        const programs = hero.querySelector('.orbital-cards');
        const world = hero.querySelector('.hero-world-stage');
        const light = { progress: 0 };
        hero.classList.add('hero-is-cinematic');
        gsap.set(passage, { autoAlpha: 0, y: 45 });
        gsap.timeline({
            defaults: { ease: 'none' },
            scrollTrigger: {
                trigger: hero,
                start: 'top top',
                end: () => `+=${Math.round(innerHeight * .95)}`,
                pin: true,
                pinSpacing: true,
                refreshPriority: 2,
                scrub: .65,
                anticipatePin: 1,
                invalidateOnRefresh: true,
            },
            onUpdate() {
                hero.dataset.lightProgress = light.progress.toFixed(3);
                copy.inert = light.progress > .48;
                programs.inert = light.progress > .48;
                passage.setAttribute('aria-hidden', String(light.progress <= .48));
            },
        })
            .to(hero.querySelector('.narrated-center'), { y: -55, opacity: 0, duration: .45 }, .12)
            .to(world, { x: -30, y: '+=8', scale: 1.06, duration: 1, transformOrigin: '58% 50%' }, .12)
            .to(hero.querySelector('.orbital-cards'), { opacity: .18, duration: .5 }, .15)
            .to(passage, { autoAlpha: 1, y: 0, duration: .55, ease: 'power2.out' }, .46)
            .to(hero.querySelector('.hero-reel-progress i'), { scaleX: 1, duration: 1.15 }, 0)
            .to(light, { progress: 1, duration: 1.15 }, 0);

        return () => {
            gsap.set(world, { clearProps: 'transform,transformOrigin' });
            gsap.set(copy, { clearProps: 'transform,opacity' });
            hero.classList.remove('hero-is-cinematic');
            delete hero.dataset.lightProgress;
            copy.inert = false;
            programs.inert = false;
            passage.setAttribute('aria-hidden', 'true');
        };
    });

    media.add('(prefers-reduced-motion: no-preference)', () => {
        const events = new AbortController();
        const animations = new Map();
        const cleanups = [];
        const run = (element, values, options = {}) => {
            animations.get(element)?.stop();
            const control = animate(element, values, { duration: .3, ease: [.16, 1, .3, 1], ...options });
            animations.set(element, control);
        };

        const controls = [...document.querySelectorAll('.hero-listen,.pillar-visit,.outline-button,.gold-button,.pillar-chapters>a')];
        controls.forEach(control => {
            const target = control.querySelector('.listen-symbol,.icon,.pillar-chapter-index');
            if (!target) return;
            control.classList.add('has-motion-feedback');
            const enter = () => run(target, { scale: 1.13, rotate: control.matches('.hero-listen') ? -8 : 0 }, { type: 'spring', stiffness: 280, damping: 23 });
            const leave = () => run(target, { scale: 1, rotate: 0 }, { type: 'spring', stiffness: 280, damping: 24 });
            cleanups.push(hover(control, () => { enter(); return leave; }));
            cleanups.push(press(control, () => {
                run(target, { scale: .88 }, { duration: .12 });
                return leave;
            }));
            control.addEventListener('focusin', enter, { signal: events.signal });
            control.addEventListener('focusout', leave, { signal: events.signal });
        });

        document.querySelectorAll('.post-card').forEach(card => {
            const image = card.querySelector('.post-image img,.post-placeholder');
            if (!image) return;
            cleanups.push(hover(card, () => {
                run(image, { scale: 1.045 }, { duration: .65 });
                return () => run(image, { scale: 1 }, { duration: .4 });
            }));
        });

        document.querySelectorAll('.story-photograph').forEach(photo => {
            gsap.fromTo(photo, { clipPath: 'inset(8% 6% 8% 6%)' }, {
                clipPath: 'inset(0% 0% 0% 0%)', duration: 1.1, ease: 'power3.out',
                clearProps: 'clipPath', scrollTrigger: { trigger: photo, start: 'top 90%', once: true },
            });
        });

        return () => {
            events.abort();
            cleanups.forEach(cleanup => cleanup());
            animations.forEach((animation, element) => {
                animation.cancel();
                element.style.removeProperty('transform');
            });
            controls.forEach(control => control.classList.remove('has-motion-feedback'));
        };
    });

    document.fonts.ready.then(() => ScrollTrigger.refresh());
    window.addEventListener('pagehide', event => { if (!event.persisted) media.revert(); }, { once: true });
}
