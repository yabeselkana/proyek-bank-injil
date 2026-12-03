# TTM motion study and implementation

Inspected https://ttm.supply/ from hero through footer in the browser, including menu, canvas ratio controls, focused categories and pricing switches. This is an original GSAP implementation of the observed motion patterns; reference templates, videos, code and proprietary artwork are not imported.

Observed → BANK Injil adaptation:
- Staggered entrance, rolling audience labels → narrated title and program introduction.
- Floating preview cards, dotted concentric circles, independent parallax → original KPBI/PIPA/ABIM orbital gallery after the audio hero.
- Resizing previews on canvas selection → portrait/square/landscape gallery controls using GSAP Flip.
- Inflated rotating objects → gold/blue light sculptures with scroll rotation and idle motion.
- Expanded modular navigation, staggered links, dim backdrop → animated accessible site menu.
- Word emphasis while scrolling → manifesto word illumination.
- Centered category names with side previews → scroll/focus-driven program showcase.
- Three-step stagger → existing three program cards and event rows.
- Large studio preview with floating ornament → community image scale/parallax reveal.
- Role list brightens around viewport center → CMS-managed calling list.
- Selection transitions → existing program selector with sliding active indicator.
- Oversized layered footer mark, floating ornament → BANK INJIL wordmark reveal and gold/blue echo layers.
- Hover accents/cursor trail → pointer tilt, link underlines and three subtle trailing lights on fine pointers only.

Keep existing CMS, audio, admin and participant routes. Native scrolling is retained so keyboard, fixed audio controls and anchor navigation work naturally. Use scrubbed ScrollTrigger timelines; stop ambient tweens outside viewport and in hidden tabs; disable motion with prefers-reduced-motion. Mobile uses shorter distances and no pinned sections.

Implementation: add components and scoped CSS; replace old motion code with one lifecycle-managed GSAP module; seed new text with firstOrCreate; build and run existing regression checks; verify desktop/mobile, menu, program switch, format switch, audio and footer in browser.

Verification completed:
- Vite production build passes. Three.js is still lazy-loaded; its existing ~532 KB chunk warning remains.
- Laravel regression suite: 14 tests, 94 assertions passed; audio controller: 5 tests passed.
- Browser: no JavaScript errors on home; menu opens with staggered links and closes with Escape; selecting PIPA updates heading, description, CTA and sliding indicator; landscape format updates all 5 cards and labels; keyboard focus on PIPA updates both gallery previews; footer inspected visually.
- Desktop viewport 1280 px and narrow preview 624 px have no horizontal document overflow (client widths 1265 and 609 respectively).
- Phone viewport 390 × 844 verified: document client/scroll width both 375 px. Added spacing below the smaller orbital cards so the format controls remain clear.
- Real narration playback confirmed after GSAP changes (paused=false, currentTime=17.077333), then stopped and dock closed before delivery.
