import { createNarrator } from './narration-controller';

export function initNarratedHero({ reducedMotion }) {
    const hero = document.querySelector('[data-narrated-hero]');
    const audio = document.getElementById('intro-narration');
    if (!hero || !audio) return;
    const dock = document.querySelector('[data-narration-dock]');
    const start = document.querySelector('[data-narration-start]');
    const toggle = document.querySelector('[data-narration-toggle]');
    const seek = document.querySelector('[data-narration-seek]');
    const volume = document.querySelector('[data-narration-volume]');
    const status = document.querySelector('[data-narration-status]');
    const time = document.querySelector('[data-narration-time]');
    const label = document.querySelector('[data-listen-label]');
    const caption = document.querySelector('[data-live-caption]');
    const dialog = document.querySelector('[data-transcript-dialog]');
    const initialLabel = label.textContent;
    const formatTime = value => `${Math.floor(value / 60)}:${String(Math.floor(value % 60)).padStart(2, '0')}`;
    let cues = [], cuesRequested = false, context, analyser, samples, visualCleanup;
    audio.volume = Number(volume.value);

    const narrator = createNarrator(audio, snapshot => {
        hero.dataset.state = snapshot.state;
        dock.dataset.state = snapshot.state;
        dock.hidden = snapshot.state === 'idle';
        document.body.classList.toggle('narration-active', snapshot.state === 'playing');
        const playing = snapshot.state === 'playing';
        const loading = snapshot.state === 'loading';
        label.textContent = playing ? 'Jeda cerita' : loading ? 'Menyiapkan suara…' : snapshot.state === 'paused' ? 'Lanjutkan cerita' : snapshot.state === 'ended' ? 'Dengarkan kembali' : initialLabel;
        start.disabled = loading;
        toggle.disabled = loading;
        toggle.textContent = playing ? 'Jeda' : 'Putar';
        toggle.setAttribute('aria-label', playing ? 'Jeda narasi' : 'Putar narasi');
        const statusText = ({ idle: 'Siap didengarkan', loading: 'Menyiapkan suara…', playing: 'Sedang bercerita · Bahasa Indonesia', paused: 'Narasi dijeda', ended: 'Cerita selesai. Mari jelajahi bersama.', error: 'Suara belum dapat diputar. Coba lagi atau baca transkrip.' })[snapshot.state];
        if (status.textContent !== statusText) status.textContent = statusText;
        time.textContent = `${formatTime(snapshot.currentTime)} / ${formatTime(snapshot.duration)}`;
        seek.value = snapshot.duration ? Math.round(snapshot.currentTime / snapshot.duration * 1000) : 0;
        seek.disabled = snapshot.duration <= 0;
        seek.setAttribute('aria-valuetext', `${formatTime(snapshot.currentTime)} dari ${formatTime(snapshot.duration)}`);
        const cue = cues.find(item => snapshot.currentTime >= item.start && snapshot.currentTime < item.start + item.duration + .15);
        caption.textContent = playing && cue ? cue.text : '';
    });

    function setupAnalysis() {
        try {
            if (!context && (window.AudioContext || window.webkitAudioContext)) {
                context = new (window.AudioContext || window.webkitAudioContext)();
                const source = context.createMediaElementSource(audio);
                analyser = context.createAnalyser(); analyser.fftSize = 256; analyser.smoothingTimeConstant = .85;
                source.connect(analyser); analyser.connect(context.destination);
                samples = new Uint8Array(analyser.frequencyBinCount);
            }
            if (context?.state === 'suspended') context.resume().catch(() => {});
        } catch { /* Playback continues without reactive visual analysis. */ }
    }
    function playOrPause() {
        if (narrator.snapshot().state === 'playing') { narrator.pause(); return; }
        setupAnalysis();
        narrator.play();
        if (!cuesRequested && audio.dataset.cues) {
            cuesRequested = true;
            fetch(audio.dataset.cues).then(response => { if (!response.ok) throw new Error(); return response.json(); }).then(data => { cues = Array.isArray(data) ? data : []; }).catch(() => {});
        }
    }
    start.addEventListener('click', playOrPause);
    toggle.addEventListener('click', playOrPause);
    document.querySelector('[data-narration-stop]').addEventListener('click', () => { narrator.stop(); start.focus({ preventScroll: true }); });
    seek.addEventListener('input', () => narrator.seek(Number(seek.value) / 1000 * narrator.snapshot().duration));
    volume.addEventListener('input', () => narrator.setVolume(volume.value));
    document.querySelectorAll('[data-transcript-open]').forEach(button => button.addEventListener('click', () => dialog.showModal()));
    document.querySelector('[data-transcript-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
    const visibility = () => { if (document.hidden) narrator.pause(); };
    document.addEventListener('visibilitychange', visibility);
    const energy = () => {
        if (narrator.snapshot().state !== 'playing') return 0;
        if (!analyser || !samples) return .3;
        analyser.getByteFrequencyData(samples);
        return samples.reduce((sum, value) => sum + value, 0) / samples.length / 150;
    };
    import('./globe').then(({ initGlobe }) => { visualCleanup = initGlobe(hero, { reducedMotion, energy }); }).catch(() => {});
    window.addEventListener('pagehide', () => { narrator.destroy(); visualCleanup?.(); document.removeEventListener('visibilitychange', visibility); context?.close().catch(() => {}); }, { once: true });
}
