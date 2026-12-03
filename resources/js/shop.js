export function initShop() {
    initProductGalleries();
    document.querySelectorAll('[data-shop-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('button[type="submit"]');
            if (!button || button.disabled) return;
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.dataset.originalHtml = button.innerHTML;
            button.textContent = 'Sedang diproses…';
        });
    });
    window.addEventListener('pageshow', () => {
        document.querySelectorAll('[data-shop-submit] button[aria-busy="true"]').forEach((button) => {
            button.disabled = false;
            button.removeAttribute('aria-busy');
            button.innerHTML = button.dataset.originalHtml;
        });
    });
}

function initProductGalleries() {
    document.querySelectorAll('[data-product-gallery]').forEach((gallery) => {
        const main = gallery.querySelector('[data-gallery-main]');
        const stage = gallery.querySelector('[data-gallery-stage]');
        const choices = Array.from(gallery.querySelectorAll('[data-gallery-index]'));
        const counter = gallery.querySelector('[data-gallery-count]');
        const rail = gallery.querySelector('.product-gallery-thumbs');
        if (!main || !stage || choices.length < 2) return;
        let current = 0;
        let pointerStart = null;

        const show = (index) => {
            current = (index + choices.length) % choices.length;
            const active = choices[current];
            main.src = active.dataset.gallerySrc;
            main.alt = `${gallery.dataset.galleryTitle} — foto ${current + 1} dari ${choices.length}`;
            choices.forEach((choice, position) => choice.setAttribute('aria-pressed', String(position === current)));
            counter.textContent = `Foto ${current + 1} dari ${choices.length}`;
            const left = active.offsetLeft;
            if (left < rail.scrollLeft) rail.scrollLeft = left;
            else if (left + active.offsetWidth > rail.scrollLeft + rail.clientWidth) {
                rail.scrollLeft = left + active.offsetWidth - rail.clientWidth;
            }
        };

        choices.forEach((choice, index) => choice.addEventListener('click', () => show(index)));
        gallery.querySelector('[data-gallery-prev]').addEventListener('click', () => show(current - 1));
        gallery.querySelector('[data-gallery-next]').addEventListener('click', () => show(current + 1));
        gallery.addEventListener('keydown', (event) => {
            if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            if (event.key === 'Home') show(0);
            else if (event.key === 'End') show(choices.length - 1);
            else show(current + (event.key === 'ArrowRight' ? 1 : -1));
            if (event.target.closest('[data-gallery-index]')) choices[current].focus({ preventScroll: true });
        });
        stage.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'mouse') return;
            pointerStart = { x: event.clientX, y: event.clientY, id: event.pointerId };
        });
        stage.addEventListener('pointercancel', () => { pointerStart = null; });
        stage.addEventListener('pointerup', (event) => {
            if (!pointerStart || pointerStart.id !== event.pointerId) return;
            const dx = event.clientX - pointerStart.x;
            const dy = event.clientY - pointerStart.y;
            pointerStart = null;
            if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.5) show(current + (dx < 0 ? 1 : -1));
        });
    });
}
