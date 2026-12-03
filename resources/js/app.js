import { initMotionExperience } from './motion-experience';
import { initNarratedHero } from './narrated-hero';
import { initInnerPages } from './inner-pages';
import { initPillarStory } from './pillar-story';
import { initScrollExperience } from './scroll-experience';
import { initCinematicExperience } from './cinematic-experience';
import '../css/pillars.css';
import '../css/cinematic.css';
import '../css/responsive.css';
import '../css/shop.css';
import { initShop } from './shop';

initScrollExperience();
initMotionExperience();
initNarratedHero({ reducedMotion: matchMedia('(prefers-reduced-motion: reduce)').matches });
initInnerPages();
initCinematicExperience();
initPillarStory();
initShop();
