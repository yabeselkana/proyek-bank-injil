# Narrated hero implementation plan and evidence

**Spec:** ../specs/2026-11-26-narrated-hero.md
**Execution:** Inline under user authorization, without subagents.

- [x] Observe the reference and existing content; define the click-to-listen hero and factual Indonesian narration.
- [x] Write failing audio controller and CMS rendering tests before implementation.
- [x] Generate and bundle a real MP3 plus timed captions from the source narration. Result: 370,224 bytes and browser duration 61.704 seconds.
- [x] Add a nullable section audio field, Filament upload, non-destructive defaults and sanitized transcript.
- [x] Build a responsive particle hero, audio-reactive visuals, seek/volume/pause/stop controls and a keyboard-accessible transcript dialog.
- [x] Verify media stays paused at time zero before click, starts after the button click, advances to 15.24 seconds with no media error, and pauses on request. Browser transcript verified with all seven paragraphs.
- [x] Run controller tests: 5 passed, covering no autoplay, pause/resume/stop, loading cancellation, playback failure/retry, clamping and ended state.
- [x] Run application tests: 14 passed, 94 assertions, zero risky tests. Build passes with the existing non-blocking Three.js size advisory.

Self-review: script playback uses the user's click synchronously, no dependency on a per-visitor TTS service; uploads are confined to the public audio directory; no role/enrollment behavior changed. Pausing on document hiding and offscreen rendering cleanup included. Captions moved beside the hero description to avoid the dock on narrower screens. Admin help explains that edited transcripts require matching replacement audio.
