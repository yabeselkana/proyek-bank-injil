import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { scrollToPosition } from './scroll-experience';

gsap.registerPlugin(ScrollTrigger);

/** Keep the default document flow on smaller screens and for reduced motion. */
export function initPillarStory() {
    const stage = document.querySelector('[data-pillar-stage]');
    if (!stage) return;

    const scenes = [...stage.querySelectorAll('[data-pillar-scene]')];
    const chapters = [...stage.querySelectorAll('[data-pillar-jump]')];
    const media = gsap.matchMedia();

    media.add('(min-width: 1000px) and (min-height: 700px) and (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)', () => {
        const events = new AbortController();
        const light = stage.querySelector('.pillar-light-sweep');
        const chapterDuration = 1.8;
        let active = -1;

        stage.classList.add('is-pinned');
        gsap.set(scenes.slice(1), { clipPath: 'inset(0 0 0 100%)' });

        const setActive = index => {
            if (active === index) return;
            active = index;
            scenes.forEach((scene, order) => {
                scene.classList.toggle('is-active', order === index);
                scene.inert = order !== index;
                scene.setAttribute('aria-hidden', String(order !== index));
            });
            chapters.forEach((chapter, order) => {
                if (order === index) chapter.setAttribute('aria-current', 'step');
                else chapter.removeAttribute('aria-current');
            });
            stage.dataset.activePillar = String(index);
        };

        const timeline = gsap.timeline({
            paused: true,
            defaults: { ease: 'none' },
            onUpdate: () => {
                const time = timeline.time();
                setActive(Math.min(scenes.length - 1, Math.floor((time + .5) / chapterDuration)));
                chapters.forEach((chapter, index) => {
                    const duration = index === scenes.length - 1 ? timeline.duration() - index * chapterDuration : chapterDuration;
                    const progress = gsap.utils.clamp(0, 1, (time - index * chapterDuration) / duration);
                    gsap.set(chapter.querySelector('i'), { scaleX: progress });
                });
            },
        });

        scenes.forEach((scene, index) => {
            timeline.addLabel(`pillar-${index}`, index * chapterDuration);
            if (index === 0) return;
            const start = index * chapterDuration - 1;
            timeline.to(scene, { clipPath: 'inset(0 0 0 0%)', duration: 1 }, start)
                .fromTo(scene.querySelector('.pillar-scene-copy'), { x: 38, opacity: 0 }, { x: 0, opacity: 1, duration: .75, ease: 'power2.out' }, start + .15)
                .fromTo(light, { x: () => stage.clientWidth, opacity: 0 }, { x: () => -stage.clientWidth * .15, opacity: .8, duration: .75 }, start)
                .to(light, { opacity: 0, duration: .25 }, start + .75);
            const image = scene.querySelector('.pillar-image>img');
            if (image) timeline.fromTo(image, { scale: 1.08 }, { scale: 1, duration: 1.3 }, start);
        });
        timeline.to({}, { duration: .65 });
        setActive(0);

        const pin = ScrollTrigger.create({
            trigger: stage,
            animation: timeline,
            start: 'top 104px',
            end: () => `+=${Math.round(innerHeight * 2.6)}`,
            pin: true,
            pinSpacing: true,
            refreshPriority: 1,
            scrub: .55,
            anticipatePin: 1,
            invalidateOnRefresh: true,
        });

        const goToChapter = index => {
            const time = index === scenes.length - 1 ? timeline.duration() : index * chapterDuration;
            scrollToPosition(pin.start + (pin.end - pin.start) * time / timeline.duration());
        };
        chapters.forEach((chapter, index) => {
            chapter.addEventListener('click', event => {
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                event.preventDefault();
                goToChapter(index);
            }, { signal: events.signal });
            chapter.addEventListener('keydown', event => {
                const directions = { ArrowRight: (index + 1) % chapters.length, ArrowLeft: (index + chapters.length - 1) % chapters.length, Home: 0, End: chapters.length - 1 };
                if (!(event.key in directions)) return;
                event.preventDefault();
                chapters[directions[event.key]].focus({ preventScroll: true });
                goToChapter(directions[event.key]);
            }, { signal: events.signal });
        });
        document.fonts.ready.then(() => ScrollTrigger.refresh());

        return () => {
            events.abort();
            stage.classList.remove('is-pinned');
            delete stage.dataset.activePillar;
            scenes.forEach(scene => {
                scene.inert = false;
                scene.removeAttribute('aria-hidden');
                scene.classList.remove('is-active');
            });
            chapters.forEach(chapter => chapter.removeAttribute('aria-current'));
        };
    });

    window.addEventListener('pagehide', event => { if (!event.persisted) media.revert(); }, { once: true });
}
