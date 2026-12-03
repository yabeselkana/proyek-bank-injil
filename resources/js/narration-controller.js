export function createNarrator(audio, onChange = () => {}) {
    let state = 'idle';
    let generation = 0;
    const snapshot = () => ({ state, currentTime: Number.isFinite(audio.currentTime) ? audio.currentTime : 0, duration: Number.isFinite(audio.duration) ? audio.duration : 0, volume: audio.volume });
    const notify = () => onChange(snapshot());
    const setState = next => { state = next; notify(); };
    const listeners = {
        playing: () => { if (state !== 'idle') setState('playing'); },
        pause: () => { if (state === 'playing') setState('paused'); },
        ended: () => setState('ended'),
        error: () => setState('error'),
        timeupdate: notify,
        loadedmetadata: notify,
        volumechange: notify,
    };
    for (const [type, handler] of Object.entries(listeners)) audio.addEventListener(type, handler);
    const stop = () => { generation++; state = 'idle'; audio.pause(); if (audio.readyState !== 0) audio.currentTime = 0; notify(); };
    notify();
    return {
        snapshot,
        async play() {
            if (state === 'loading' || state === 'playing') return;
            const request = ++generation;
            if (state === 'ended') audio.currentTime = 0;
            setState('loading');
            try {
                await audio.play();
                if (request !== generation) { if (state === 'idle' || state === 'paused') audio.pause(); return; }
                if (!audio.paused) setState('playing');
            } catch {
                if (request === generation) setState('error');
            }
        },
        pause() { generation++; audio.pause(); if (state !== 'idle' && state !== 'ended') setState('paused'); },
        stop,
        seek(value) { if (Number.isFinite(audio.duration) && audio.duration > 0) audio.currentTime = Math.max(0, Math.min(audio.duration, Number(value) || 0)); notify(); },
        setVolume(value) { audio.volume = Math.max(0, Math.min(1, Number(value) || 0)); notify(); },
        destroy() { stop(); for (const [type, handler] of Object.entries(listeners)) audio.removeEventListener(type, handler); },
    };
}
