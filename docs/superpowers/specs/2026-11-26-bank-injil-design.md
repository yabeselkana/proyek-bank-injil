# Proyek BANK Injil — approved design

User approved implementation on 2026-11-26. Build inline without subagents.

## Intent
Replace the public WordPress site with Laravel, preserving public content and branding. Convey a dark world illuminated by the Gospel using navy, gold, Three.js and GSAP parallax. Use the supplied original logo.

## Architecture and approaches
Selected: Laravel with Filament administration and custom Blade public and participant interfaces. A fully custom admin was considered but adds unnecessary implementation and maintenance work. A static site cannot provide the requested content management and restricted participant access. Work locally in the user's Laragon project; PHP requires the installed 8.3 executable. Production replacement requires the actual hosting configuration and is outside this local build.

## Scope
Public home, about, KPBI, PIPA, ABIM, support, blog list and article detail. Admin manages page sections, blog publishing, media, testimonials, schedules, courses, lessons, enrollments, participants and incoming forms. Participant login provides enrolled course materials, videos and Zoom schedules only. No tasks, quizzes, learning progress or certificates.

## Data and access
Import the archived seven published pages, four posts and 35 media files, preserving slugs, publication dates and authors. Keep raw WordPress exports as source evidence. Rich text is sanitized before display, and imported active scripts are discarded. Drafts never appear publicly. Admin-only Filament access; participants can access only published lessons in enrolled published courses. No public self-assignment of enrollments or admin privileges. Contact forms persist validated submissions in the admin dashboard. Uploaded lesson documents remain private and require enrollment to download.

## Visual design
Editorial serif headings, restrained uppercase labels, generous spacing, near-black navy background, blue atmosphere and warm gold highlights. Interactive three-dimensional globe and light particles on home, with scroll reveals and parallax. Respect reduced-motion settings, cap WebGL pixel ratio, pause rendering offscreen, and provide CSS fallback. Responsive mobile navigation and keyboard accessible forms.

## Defaults made by implementer
SQLite for immediate local startup, configurable MySQL for deployment. Admin provisions participant accounts and enrollment. Local preview accounts use generated passwords and are documented locally. Store no production secrets. Content is editable through structured section records and rich text rather than exposing HTML/JS execution. Original HTML remains only in the migration archive.

## Verification
HTTP feature tests for public and draft content, role separation, enrolled-only materials and file downloads, forms, and repeatable migration. Build frontend assets and manually inspect public, admin and participant screens if browser tooling is available.
