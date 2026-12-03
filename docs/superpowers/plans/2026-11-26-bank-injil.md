# Bank Injil Implementation Plan

> **For agentic workers:** Execute inline using superpowers:executing-plans. No delegation is authorized.

**Goal:** Deliver a working Laravel website, CMS admin and restricted participant portal from the archived WordPress content.

**Architecture:** Laravel, Blade/Vite public pages and participant portal, Filament admin, Eloquent models and SQLite locally. WordPress archive is imported by an idempotent Artisan command.

**Tech Stack:** PHP 8.3, Laravel, Filament, Three.js, GSAP, Vite, PHPUnit.

**Spec:** docs/superpowers/specs/2026-11-26-bank-injil-design.md

## Global Constraints
- Execute inline; no subagents or model switching.
- No tasks, quizzes, learning progress or certificates.
- All public content editable in admin; preserve original content and logo.
- Participant material and downloads require enrollment; no admin access for participants.
- Local implementation in the provided workspace; do not replace the live website.

## Review Focus
- Draft or future article leakage: public queries must constrain publication.
- Cross-course access: detail and download routes must check enrollment.
- Imported executable HTML: sanitize rich text and validate outbound URLs.
- Repeat import: avoid duplicate records and preserve subsequent admin edits by default.
- Failed login and form spam: throttle requests and rotate authenticated sessions.

### Task 1: Foundation, migration and public content
**Files:** composer.json, package.json, database/migrations/*, app/Models/*, app/Console/Commands/ImportWordPress.php, tests/Feature/ContentTest.php.
- [x] Scaffold Laravel and install Filament and animation dependencies with PHP 8.3.
- [x] Write failing tests for migration counts, idempotence and public draft visibility; run them.
- [x] Implement models, schema and import command; test passes.

### Task 2: Administration and protected participant portal
**Files:** app/Filament/Resources/*, app/Http/Controllers/*, routes/web.php, resources/views/portal/*, tests/Feature/PortalTest.php.
- [x] Write failing role, enrollment, protected-download, login and submission tests; run them.
- [x] Implement Filament resources, authentication, enrollment checks, materials and form persistence.
- [x] Run feature suite and confirm access boundaries.

### Task 3: Visual website and operational handoff
**Files:** resources/views/*, resources/css/app.css, resources/js/app.js, README.md.
- [x] Build responsive public pages, original logo, blog and content-driven sections.
- [x] Add Three.js globe, gold illumination, GSAP scroll and reduced-motion behavior.
- [x] Build assets, run full tests, inspect public/admin/portal using browser when available.
- [x] Document PHP path, startup, local accounts, content editing and deployment constraints; record self-review.
