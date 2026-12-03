import test from 'node:test';
import assert from 'node:assert/strict';
import { createNarrator } from '../../resources/js/narration-controller.js';

class Media extends EventTarget {
    paused = true; currentTime = 0; duration = 52; volume = .8; plays = 0;
    play() { this.plays++; this.paused = false; this.dispatchEvent(new Event('playing')); return Promise.resolve(); }
    pause() { this.paused = true; this.dispatchEvent(new Event('pause')); }
}

test('initializing narration does not autoplay', () => {
    const audio = new Media(); const narrator = createNarrator(audio);
    assert.equal(audio.plays, 0); assert.equal(narrator.snapshot().state, 'idle'); narrator.destroy();
});
test('explicit play, pause, resume and stop follow actual media state', async () => {
    const audio = new Media(); const narrator = createNarrator(audio);
    await narrator.play(); assert.equal(narrator.snapshot().state, 'playing');
    audio.currentTime = 12; narrator.pause(); assert.equal(narrator.snapshot().state, 'paused');
    await narrator.play(); assert.equal(audio.currentTime, 12); assert.equal(audio.plays, 2);
    narrator.stop(); assert.equal(audio.currentTime, 0); assert.equal(narrator.snapshot().state, 'idle'); narrator.destroy();
});
test('stopping during loading cannot restart playback after a delayed play promise', async () => {
    const audio = new Media(); let resolve;
    audio.play = () => new Promise(r => { resolve = r; });
    const narrator = createNarrator(audio); const pending = narrator.play();
    assert.equal(narrator.snapshot().state, 'loading'); narrator.stop(); resolve(); await pending;
    assert.equal(narrator.snapshot().state, 'idle'); assert.equal(audio.paused, true); narrator.destroy();
});
test('failed playback is reported and can be retried', async () => {
    const audio = new Media(); audio.play = () => Promise.reject(new Error('media unavailable'));
    const narrator = createNarrator(audio); await narrator.play(); assert.equal(narrator.snapshot().state, 'error');
    audio.play = Media.prototype.play; await narrator.play(); assert.equal(narrator.snapshot().state, 'playing'); narrator.destroy();
});
test('seek and volume are clamped and completion is exposed', () => {
    const audio = new Media(); const narrator = createNarrator(audio);
    narrator.seek(900); assert.equal(audio.currentTime, 52); narrator.seek(-2); assert.equal(audio.currentTime, 0);
    narrator.setVolume(9); assert.equal(audio.volume, 1); narrator.setVolume(-1); assert.equal(audio.volume, 0);
    audio.dispatchEvent(new Event('ended')); assert.equal(narrator.snapshot().state, 'ended'); narrator.destroy();
});
