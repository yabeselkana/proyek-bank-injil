export function initInnerPages() {
    const observers = [];
    const events = new AbortController();
    const compact = matchMedia('(max-width: 800px)');
    document.querySelectorAll('.outline-disclosure').forEach(disclosure => {
        const resize = () => { disclosure.open = !compact.matches; };
        resize();
        compact.addEventListener('change', resize, { signal: events.signal });
        disclosure.addEventListener('click', event => {
            if (compact.matches && event.target.closest('a')) disclosure.open = false;
        }, { signal: events.signal });
    });
    document.querySelectorAll('[data-content-outline]').forEach(article => {
        const nav = article.closest('.document-layout')?.querySelector('[data-content-nav]');
        if (!nav) return;
        const headings = [...article.querySelectorAll('h2,h3')].filter(heading => heading.textContent.trim()).slice(0, 12);
        if (!headings.length) return;
        const links = new Map();
        const fragment = document.createDocumentFragment();
        headings.forEach((heading, index) => {
            if (!heading.id) {
                let id = `bagian-${index + 1}`;
                while (document.getElementById(id)) id += '-isi';
                heading.id = id;
            }
            const link = document.createElement('a');
            link.href = `#${encodeURIComponent(heading.id)}`;
            link.textContent = heading.textContent.trim().replace(/\s+/g, ' ');
            links.set(heading, link);
            fragment.append(link);
        });
        nav.replaceChildren(fragment);
        const observer = new IntersectionObserver(entries => {
            const active = entries.find(entry => entry.isIntersecting);
            if (!active) return;
            links.forEach((link, heading) => {
                if (heading === active.target) link.setAttribute('aria-current', 'location');
                else link.removeAttribute('aria-current');
            });
        }, { rootMargin: '-120px 0px -55% 0px' });
        headings.forEach(heading => observer.observe(heading));
        observers.push(observer);
    });
    window.addEventListener('pagehide', event => {
        if (!event.persisted) { observers.forEach(observer => observer.disconnect()); events.abort(); }
    });
}
