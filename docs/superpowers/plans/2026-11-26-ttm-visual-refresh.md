# TTM inspired visual refresh Implementation Plan

**Goal:** Adapt the user's reference into an original, more expressive BANK Injil interface.
**Architecture:** Existing Laravel/Filament backend, Blade markup, a separate visual CSS layer, GSAP animation and the existing Three.js globe.
**Spec:** ../specs/2026-11-26-ttm-visual-refresh.md
**Execution:** Inline; no subagents. User explicitly requested this design revision.

1. Record reference findings and add non-destructive CMS defaults for the short hero headline and supporting statements.
2. Replace public navigation and home composition; add the new CSS layer and program selector, with keyboard and reduced-motion behavior.
3. Build, run existing meaningful feature tests, inspect header/program controls plus desktop/mobile screenshots, correct observed defects, and refresh the open local preview.

Review focus: no lost CMS text or participant links, no content shifts during image loading, no horizontal overflow at 390px, focusable expanded navigation, no continuously running offscreen animation.

## Completion evidence
- Public header and home rebuilt; new defaults added without replacing existing content. Hero title editor supports newlines.
- Original CSS book sculpture and flower, archived real community photograph, existing Three.js globe and GSAP floating/scroll motion. No reference assets copied.
- Browser verified KPBI/PIPA/ABIM selection, live heading/CTA updates, globe ready state, expanded menu and keyboard focus.
- Desktop 1280px and phone 390px reviewed. DOM scrollWidth equals clientWidth (1265/1265 desktop and 375/375 phone); transformed marquee is clipped to the content boundary.
- PHPUnit passed: 13 tests, 88 assertions, zero risky tests. Vite build passed, with the existing non-blocking Three.js chunk-size advisory.
- Inline self-review under user policy; no delegation. Live website remains unchanged.
