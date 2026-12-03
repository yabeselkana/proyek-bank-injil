import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { Flip } from 'gsap/Flip';

gsap.registerPlugin(ScrollTrigger, Flip);

/** Original GSAP motion; all content and links remain accessible without it. */
export function initMotionExperience() {
    const events = new AbortController();
    const on = (target, type, listener) => target?.addEventListener(type, listener, { signal: events.signal });
    const menu = document.querySelector('.menu-toggle'), nav = document.querySelector('#main-nav'), backdrop = document.querySelector('.menu-backdrop');
    const media = gsap.matchMedia();
    let animate = !matchMedia('(prefers-reduced-motion: reduce)').matches;
    let menuAnimation, formatAnimation;
    function closeMenu(returnFocus = false) {
        menuAnimation?.kill();
        if (nav) gsap.set([nav, ...nav.children], { clearProps: 'clipPath,transform,opacity' });
        menu?.setAttribute('aria-expanded', 'false'); nav?.classList.remove('open');
        if (backdrop) backdrop.hidden = true;
        if (returnFocus) menu?.focus({ preventScroll: true });
    }
    on(menu, 'click', () => {
        if (menu.getAttribute('aria-expanded') === 'true') return closeMenu(true);
        menu.setAttribute('aria-expanded', 'true'); nav.classList.add('open'); backdrop.hidden = false;
        menuAnimation?.kill();
        if (animate) menuAnimation = gsap.timeline()
            .fromTo(backdrop, { opacity: 0 }, { opacity: 1, duration: .3, clearProps: 'opacity' })
            .fromTo(nav, { clipPath: 'inset(0 0 100% 0)', y: -8 }, { clipPath: 'inset(0 0 0% 0)', y: 0, duration: .55, ease: 'power3.out', clearProps: 'clipPath,transform' }, 0)
            .fromTo(nav.children, { y: 20, opacity: 0 }, { y: 0, opacity: 1, duration: .4, stagger: .045, clearProps: 'all' }, .15);
        nav.querySelector('a')?.focus({ preventScroll: true });
    });
    nav?.querySelectorAll('a').forEach(link => on(link, 'click', () => closeMenu()));
    on(backdrop, 'click', () => closeMenu(true));
    on(document, 'keydown', e => { if (e.key === 'Escape' && menu?.getAttribute('aria-expanded') === 'true') closeMenu(true); });
    on(document, 'pointerdown', e => { if (!e.target.closest('.site-header') && e.target !== backdrop) closeMenu(); });

    const stage = document.querySelector('.program-exploration'), switcher = document.querySelector('.program-switch');
    const choices = [...document.querySelectorAll('[data-program-choice]')], pill = document.querySelector('.program-active-pill');
    function positionPill() {
        const selected = choices.find(choice => choice.getAttribute('aria-pressed') === 'true');
        if (!selected || !pill) return;
        switcher.classList.add('has-indicator');
        gsap.to(pill, { x: selected.offsetLeft - 5, width: selected.offsetWidth, duration: animate ? .45 : 0, ease: 'power3.inOut', overwrite: true });
    }
    positionPill(); on(window, 'resize', positionPill); document.fonts.ready.then(positionPill);
    choices.forEach(button => on(button, 'click', () => {
        choices.forEach(choice => choice.setAttribute('aria-pressed', String(choice === button)));
        stage.dataset.program = button.dataset.programChoice;
        document.querySelector('[data-journey-heading]').textContent = button.dataset.heading;
        document.querySelector('[data-journey-description]').textContent = button.dataset.description;
        document.querySelector('[data-journey-link]').href = button.dataset.url;
        document.querySelector('[data-journey-label]').textContent = button.dataset.label;
        positionPill();
        if (animate) {
            gsap.fromTo('.program-result', { y: 18, opacity: .15, filter: 'blur(3px)' }, { y: 0, opacity: 1, filter: 'blur(0px)', duration: .5, overwrite: true, clearProps: 'all' });
            gsap.fromTo(`.orbit-${button.dataset.programChoice} .orbit-art`, { scale: .92 }, { scale: 1, duration: .65, ease: 'back.out(1.8)', overwrite: 'auto' });
        }
    }));
    const formats = [...document.querySelectorAll('[data-card-format]')];
    const ratios = { portrait: .8, square: 1, landscape: 16 / 9 };
    function resizeCards(format) {
        document.querySelectorAll('[data-format-card]').forEach(card => { card.style.height = `${card.parentElement.clientWidth / ratios[format]}px`; });
    }
    formats.forEach(button => on(button, 'click', () => {
        if (button.getAttribute('aria-pressed') === 'true') return;
        formatAnimation?.kill();
        const state = animate ? Flip.getState('[data-format-card]') : null;
        formats.forEach(format => format.setAttribute('aria-pressed', String(format === button)));
        resizeCards(button.dataset.cardFormat);
        document.querySelectorAll('[data-format-label]').forEach(label => { label.textContent = { portrait: '4:5', square: '1:1', landscape: '16:9' }[button.dataset.cardFormat]; });
        stage.dataset.format = button.dataset.cardFormat;
        if (animate) formatAnimation = Flip.from(state, { duration: .75, ease: 'power3.inOut', stagger: .025, scale: true });
    }));
    on(window, 'resize', () => { const selected = formats.find(button => button.getAttribute('aria-pressed') === 'true'); if (selected) resizeCards(selected.dataset.cardFormat); });

    const gallery = document.querySelector('.program-gallery'), categories = [...document.querySelectorAll('[data-gallery-program]')];
    let activeCategory;
    function selectCategory(link) {
        if (activeCategory === link) return;
        activeCategory = link;
        categories.forEach(category => category.classList.toggle('is-active', category === link));
        gallery.dataset.active = link.dataset.galleryProgram;
        gallery.querySelectorAll('[data-gallery-title]').forEach(title => { title.textContent = link.querySelector('span').textContent; });
        gallery.querySelectorAll('[data-gallery-caption]').forEach(caption => { caption.textContent = link.dataset.caption; });
        if (animate) gsap.fromTo('.gallery-preview', { opacity: .2, scale: .85 }, { opacity: 1, scale: 1, duration: .55, stagger: .06, ease: 'power3.out', overwrite: 'auto', clearProps: 'opacity,scale' });
    }
    categories.forEach(link => { on(link, 'pointerenter', () => selectCategory(link)); on(link, 'focus', () => selectCategory(link)); });
    if (categories.length) selectCategory(categories[0]);

    media.add({ reduced: '(prefers-reduced-motion: reduce)', desktop: '(min-width: 761px)', fine: '(hover: hover) and (pointer: fine)' }, context => {
        const { reduced, desktop, fine } = context.conditions;
        animate = !reduced;
        if (reduced) return;
        const localEvents = new AbortController();
        const listen = (target, type, callback) => target.addEventListener(type, callback, { signal: localEvents.signal });
        document.querySelectorAll('.header-hover').forEach(control => {
            const rows = control.querySelectorAll('.header-roll-line');
            const ink = control.querySelectorAll('.header-ink i');
            gsap.set(ink, { xPercent:-50, yPercent:-50, x:0, y:0, scale:0 });
            gsap.set(rows[0], { yPercent:0, y:0 });
            gsap.set(rows[1], { yPercent:-110, y:0 });
            const hover = gsap.timeline({ paused:true, defaults:{ ease:'power3.out' } })
                .to([...ink].slice(0,4), { scale:1, duration:.55, stagger:.035 }, 0)
                .to([...ink].slice(4), { scale:1, duration:.6, stagger:.035 }, .12)
                .to(rows[0], { yPercent:110, duration:.55, ease:'power3.inOut' }, 0)
                .to(rows[1], { yPercent:0, duration:.55, ease:'power3.inOut' }, 0);
            let pointed = false, focused = false;
            const update = () => { if (pointed || focused) hover.timeScale(1).play(); else hover.timeScale(1.35).reverse(); };
            listen(control, 'pointerenter', event => { if (event.pointerType !== 'touch') { pointed = true; update(); } });
            listen(control, 'pointerleave', () => { pointed = false; update(); });
            listen(control, 'focusin', () => { focused = true; update(); });
            listen(control, 'focusout', () => { focused = false; update(); });
        });
        const ambient = new Map();
        const observer = new IntersectionObserver(entries => entries.forEach(entry => {
            const record = ambient.get(entry.target);
            if (record) { record.visible = entry.isIntersecting; record.tweens.forEach(tween => record.visible && !document.hidden ? tween.resume() : tween.pause()); }
        }), { rootMargin: '40px' });
        const idle = (element, tween) => {
            if (!ambient.has(element)) { ambient.set(element, { visible: false, tweens: [] }); observer.observe(element); }
            ambient.get(element).tweens.push(tween.pause());
        };
        listen(document, 'visibilitychange', () => ambient.forEach(record => record.tweens.forEach(tween => record.visible && !document.hidden ? tween.resume() : tween.pause())));
        const progress = document.createElement('div');
        progress.className = 'page-light-progress';progress.setAttribute('aria-hidden','true');document.body.append(progress);
        gsap.fromTo(progress,{scaleX:0},{scaleX:1,ease:'none',scrollTrigger:{trigger:document.documentElement,start:'top top',end:'max',scrub:.25}});
        document.querySelectorAll('.motion-orbit').forEach((graphic,index)=>{
            idle(graphic,gsap.to(graphic.querySelector('.motion-orbit-spin'),{rotation:index%2?-360:360,svgOrigin:'120 86',duration:48+index*8,repeat:-1,ease:'none'}));
            idle(graphic,gsap.to(graphic.querySelector('.motion-orbit-pulse'),{attr:{r:85},opacity:.08,duration:3.2,repeat:-1,yoyo:true,ease:'sine.inOut'}));
            idle(graphic,gsap.fromTo(graphic.querySelector('.gospel-emblem-rays'),{opacity:.3},{opacity:.9,duration:2.8,repeat:-1,yoyo:true,ease:'sine.inOut'}));
            gsap.fromTo(graphic.querySelectorAll('.motion-orbit-draw'),{strokeDashoffset:1},{strokeDashoffset:0,duration:2,stagger:.15,ease:'power2.inOut',scrollTrigger:{trigger:graphic.parentElement,start:'top 85%',once:true}});
            if(!graphic.closest('.inner-artwork'))gsap.fromTo(graphic,{y:30},{y:-45,ease:'none',scrollTrigger:{trigger:graphic.parentElement,start:'top bottom',end:'bottom top',scrub:1}});
        });
        gsap.from('.motion-header .nav-bar>*', { y: -35, opacity: 0, duration: .75, stagger: .07, ease: 'power3.out', clearProps: 'all' });
        gsap.from('.inner-intro-copy,.inner-artwork,.modern-login .login-story,.modern-login-card', { y:24,opacity:0,duration:.85,stagger:.12,ease:'power3.out',clearProps:'opacity,transform' });
        if (document.querySelector('.narrated-hero')) {
            gsap.from('.narrated-center h1>span', { yPercent: 80, opacity: 0, rotateX: -30, duration: 1.2, stagger: .14, ease: 'power4.out', clearProps: 'all' });
            gsap.from('.narrated-eyebrow,.hero-coordinate,.hero-listen,.listen-note,.narrated-bottom', { opacity: 0, y: 18, duration: .9, stagger: .07, delay: .4, clearProps: 'all' });
        }
        if (stage) {
            const orbitalField = stage.querySelector('.orbital-cards');
            const orbitalItems = [...orbitalField.querySelectorAll('.orbit-item')].filter(item => getComputedStyle(item).display !== 'none');
            const spiral = { turn:-30, radius:1.08 };
            let orbitalWidth = orbitalField.clientWidth, orbitalHeight = orbitalField.clientHeight;
            let widestOrbit = Math.max(...orbitalItems.map(item => item.offsetWidth));
            const orbitSetters = orbitalItems.map((item, index) => {
                gsap.set(item, { left:'50%', top:'50%', right:'auto', xPercent:-50, yPercent:-50, x:0, y:0, rotation:0, opacity:1 });
                idle(item, gsap.to(item.querySelector('.orbit-art'), { y:index % 2 ? 7 : -7, duration:3 + index * .4, repeat:-1, yoyo:true, ease:'sine.inOut' }));
                return { item, x:gsap.quickSetter(item,'x','px'), y:gsap.quickSetter(item,'y','px'), rotation:gsap.quickSetter(item,'rotation','deg'), scale:gsap.quickSetter(item,'scale'), opacity:gsap.quickSetter(item,'opacity') };
            });
            const renderSpiral = () => {
                const radiusX = desktop ? orbitalWidth * .4 : Math.max(45, orbitalWidth / 2 - widestOrbit / 2 - 20);
                const radiusY = stage.classList.contains('gospel-world-hero') ? orbitalHeight * .35 : desktop ? Math.min(430, orbitalHeight * .38) : Math.min(92, orbitalHeight * .3);
                orbitSetters.forEach((set, index) => {
                    // Keep program cards readable while their centers follow a tightening orbit.
                    const order = desktop && orbitSetters.length === 5 ? [0,2,3,4,1][index] : index;
                    const angle = (-145 + order * 360 / orbitSetters.length + spiral.turn) * Math.PI / 180;
                    const depth = (Math.sin(angle) + 1) / 2;
                    set.x(Math.cos(angle) * radiusX * spiral.radius);
                    set.y(Math.sin(angle) * radiusY * spiral.radius);
                    set.rotation(Math.sin(angle + .6) * (desktop ? 15 : 10));
                    set.scale(.89 + depth * .12);
                    const sideDistance = Math.max(0, Math.min(1, (Math.abs(Math.cos(angle)) - .25) / .55));
                    const copyClearance = Math.max(0, Math.min(1, (Math.cos(angle) + .9) / .55));
                    set.opacity(stage.classList.contains('gospel-world-hero') ? innerWidth > 900 ? .06 + .94 * copyClearance : .65 + depth * .35 : desktop ? .15 + .85 * sideDistance * sideDistance * (3 - 2 * sideDistance) : 1);
                });
            };
            renderSpiral();
            gsap.to(spiral, {
                turn:210, radius:.88, ease:'none', onUpdate:renderSpiral,
                scrollTrigger:{ trigger:stage, start:'top bottom', end:'bottom top', scrub:.7,
                    onRefresh:() => { orbitalWidth = orbitalField.clientWidth; orbitalHeight = orbitalField.clientHeight; widestOrbit = Math.max(...orbitalItems.map(item => item.offsetWidth)); renderSpiral(); } },
            });
            gsap.fromTo('.program-orbits', { rotation:-25, scale:1.08 }, { rotation:155, scale:.94, transformOrigin:'50% 50%', ease:'none', scrollTrigger:{ trigger:stage, start:'top bottom', end:'bottom top', scrub:.7 } });
            document.querySelectorAll('.kinetic-book i').forEach((leaf, index) => idle(stage, gsap.to(leaf, { rotationY: -40 - index * 20, duration: 2, repeat: -1, yoyo: true, ease: 'sine.inOut', delay: index * .15 })));
            document.querySelectorAll('.kinetic-community,.kinetic-rays,.kinetic-word').forEach(el => idle(stage, gsap.to(el, { rotation: '+=360', duration: 24, repeat: -1, ease: 'none' })));
        }
        document.querySelectorAll('.light-sculpture').forEach((sculpture, index) => {
            idle(sculpture, gsap.to(sculpture.querySelector('.sculpture-spin'), { rotation: '+=360', duration: 26 + index * 3, repeat: -1, ease: 'none' }));
            gsap.fromTo(sculpture, { y: 35, rotation: -18 }, { y: -45, rotation: 35, ease: 'none', scrollTrigger: { trigger: sculpture.parentElement, start: 'top bottom', end: 'bottom top', scrub: 1 } });
        });
        if (document.querySelector('[data-story-page]')) {
            gsap.from('.story-intro-copy,.story-photograph', { y:18, opacity:0, duration:.8, stagger:.1, ease:'power3.out', clearProps:'opacity,transform' });
            document.querySelectorAll('.story-card-grid,.story-curriculum tbody,.story-gathering-grid').forEach(grid => {
                gsap.from(grid.children, { y:30, opacity:0, duration:.75, stagger:.08, ease:'power3.out', clearProps:'opacity,transform', scrollTrigger:{ trigger:grid, start:'top 94%', once:true } });
            });
        }
        ScrollTrigger.batch('[data-reveal]', { start: 'top 92%', once: true, onEnter: batch => gsap.fromTo(batch, { y: 45, opacity: 0 }, { y: 0, opacity: 1, duration: .85, stagger: .12, ease: 'power3.out', clearProps: 'all' }) });
        document.querySelectorAll('[data-parallax]').forEach(image => gsap.fromTo(image, { yPercent: -6 }, { yPercent: 6, ease: 'none', scrollTrigger: { trigger: image.parentElement, start: 'top bottom', end: 'bottom top', scrub: .8 } }));
        const splitWords = [];
        document.querySelectorAll('[data-word-reveal]').forEach(heading => {
            const original = heading.textContent;
            const words = original.trim().split(/\s+/).map(word => { const span = document.createElement('span'); span.textContent = `${word} `; return span; });
            heading.replaceChildren(...words); splitWords.push(() => { heading.textContent = original; });
            gsap.fromTo(words, { opacity: .17 }, { opacity: 1, stagger: .15, ease: 'none', scrollTrigger: { trigger: heading, start: 'top 78%', end: 'bottom 38%', scrub: .5 } });
        });
        if (gallery) {
            gsap.fromTo('.preview-left', { x: -70, rotation: -18 }, { x: 30, rotation: -4, ease: 'none', scrollTrigger: { trigger: gallery, start: 'top bottom', end: 'bottom top', scrub: .7 } });
            gsap.fromTo('.preview-right', { x: 70, rotation: 18 }, { x: -30, rotation: 4, ease: 'none', scrollTrigger: { trigger: gallery, start: 'top bottom', end: 'bottom top', scrub: .7 } });
            categories.forEach(link => ScrollTrigger.create({ trigger: link, start: 'top 58%', end: 'bottom 42%', onEnter: () => selectCategory(link), onEnterBack: () => selectCategory(link) }));
        }
        const marquee = document.querySelector('.marquee-track');
        if (marquee) {
            const loop = gsap.to(marquee, { x: () => -marquee.firstElementChild.offsetWidth, duration: 22, ease: 'none', repeat: -1 }); idle(marquee.parentElement, loop);
            ScrollTrigger.create({ trigger: marquee.parentElement, start: 'top bottom', end: 'bottom top', onUpdate: self => gsap.to(loop, { timeScale: 1 + Math.min(Math.abs(self.getVelocity()) / 800, 3), duration: .4, overwrite: true }) });
        }
        if (desktop) {
            document.querySelectorAll('.testimony-grid figure,.journal-section .post-card').forEach((card, index) => gsap.fromTo(card, { y: index % 2 ? 45 : 0 }, { y: index % 2 ? -35 : 0, ease: 'none', scrollTrigger: { trigger: card.parentElement, start: 'top bottom', end: 'bottom top', scrub: 1 } }));
        }
        document.querySelectorAll('[data-calling]').forEach(word => gsap.timeline({ scrollTrigger: { trigger: word, start: 'top 80%', end: 'bottom 22%', scrub: .4 } }).fromTo(word, { opacity: .22, x: 0, color: '#aebbc2' }, { opacity: 1, x: desktop ? 22 : 9, color: '#efc66e', duration: 1 }).to(word, { opacity: .22, x: 0, color: '#aebbc2', duration: 1 }));
        if (document.querySelector('.footer-wordmark')) gsap.from('.footer-wordmark', { yPercent: 45, rotateX: 48, scaleX: .9, opacity: .25, ease: 'none', scrollTrigger: { trigger: '.site-footer', start: 'top 95%', end: 'top 30%', scrub: .8 } });
        let trail;
        if (fine) {
            document.querySelectorAll('[data-tilt]').forEach(card => {
                listen(card, 'pointermove', event => { const box = card.getBoundingClientRect(); gsap.to(card, { rotationX: -(event.clientY - box.top - box.height / 2) / 20, rotationY: (event.clientX - box.left - box.width / 2) / 15, transformPerspective: 700, duration: .6, overwrite: 'auto' }); });
                listen(card, 'pointerleave', () => gsap.to(card, { rotationX: 0, rotationY: 0, duration: .9, ease: 'elastic.out(1,.5)', overwrite: 'auto' }));
            });
            trail = document.createElement('div'); trail.className = 'pointer-lights'; trail.setAttribute('aria-hidden', 'true'); trail.innerHTML = '<i></i><i></i><i></i>'; document.body.append(trail);
            const dots = [...trail.children];
            const moveX = dots.map((dot, index) => gsap.quickTo(dot, 'x', { duration: .22 + index * .11, ease: 'power3' }));
            const moveY = dots.map((dot, index) => gsap.quickTo(dot, 'y', { duration: .22 + index * .11, ease: 'power3' }));
            listen(document, 'pointermove', event => { dots.forEach((dot, index) => { moveX[index](event.clientX + 15); moveY[index](event.clientY + 15); }); gsap.to(dots, { opacity: .7, duration: .2, overwrite: 'auto' }); });
            listen(document.documentElement, 'pointerleave', () => gsap.to(dots, { opacity: 0, duration: .2 }));
        }
        document.fonts.ready.then(() => ScrollTrigger.refresh());
        return () => { observer.disconnect(); ambient.forEach(record => record.tweens.forEach(tween => tween.kill())); localEvents.abort(); splitWords.forEach(restore => restore()); trail?.remove(); progress.remove(); };
    });
    on(window, 'pagehide', event => { if (!event.persisted) { menuAnimation?.kill(); formatAnimation?.kill(); media.revert(); events.abort(); } });
}
