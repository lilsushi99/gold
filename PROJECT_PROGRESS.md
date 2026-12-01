# PROJECT_PROGRESS.md (handover - read README.md and PROJECT_ARCHITECTURE.md first)

Branch: `laravel-cms` (never push unfinished work to `main`).

## Environment notes for the next session
- Sandbox has **no packagist access** -> Laravel deps were installed from GitHub via `tools/offline-composer/` (see its README).
  If `vendor/` is missing: rebuild it with that workflow (takes ~3 min) or copy a previous `vendor/`.
- PHP 8.3 + MariaDB 10.11 installed via apt (`apt-get install php-cli php-mbstring php-xml php-curl php-zip php-mysql php-gd php-intl composer mariadb-server unrar unar`).
- Background processes die between tool calls: start MariaDB (`mysqld_safe`) and `php artisan serve` with `setsid nohup ... &` in the SAME call that uses them.
  Never `pkill -f <text>` (it matches the calling shell). Kill by port/PID instead.
- Local dev DB: `orisa_cms` / user `orisa` (credentials only in the untracked `.env`).
- Do **not** create a physical `public/admin/` folder: it collides with the `/admin` routes (admin assets live in `public/cms-assets/`).

## Completed
- [x] Phase 1: audit + architecture.
- [x] Phase 2 Laravel foundation: Laravel 12.74 (PHP >= 8.2, platform pinned to 8.2), 9 migrations (30 tables incl. cache/sessions),
      22 Eloquent models, idempotent seeders (3 roles/16 permissions, initial admin, 49 default settings).
- [x] SQL export `database/sql/complete_database.sql` - verified: imports into a fresh DB with identical structure (30 tables, 26 FKs, 98 index cols)
      and data; `php artisan migrate` then reports "Nothing to migrate"; re-seeding creates no duplicates. Regenerate with `tools/export-sql.sh`.
- [x] Phase 3 (partial): admin auth - login (rate limited, 429 lockout), logout, forced first-login password change, forgot/reset password,
      `permission:` and `password.changed` middleware, activity logger (no secrets), admin layout (sidebar filtered by permission, topbar, breadcrumbs, flash), dashboard.
      Verified by `tests/manual/auth_flow.py` (16/16 checks pass).

## Initial dev credentials (DEV ONLY - change before production)
Email `admin@orisa.test`; password is reported in the session hand-off message (generated, not stored in git).
Seeder reads `ADMIN_EMAIL` / `ADMIN_PASSWORD` from `.env`; the SQL export contains the dev account hash.
- [x] Phase 4 (homepage): frontend served through Laravel from the database.
      * `tools/cms/slotify.py` + `tools/cms/build_pages.py` convert original HTML into Blade section templates (`resources/views/sections/*.blade.php`)
        and JSON definitions (`resources/cms/sections/*.json`: slot labels/types + original defaults + auto-detected repeating groups).
        Every visible text, image, link, alt text and background image is a named *slot*; repeated cards/list items are *groups* (add/remove/reorder-able).
        Static parts that differ between items (SVG icons, ids, aria-labels) become hidden per-item values. Original markup is otherwise untouched.
      * 17 section types: 4 global blocks (search, header, offcanvas, footer) + 13 homepage sections. `ContentSeeder` imports them into
        `pages` / `page_sections` (`content` JSON = {slots:{}, groups:{}}), never overwriting existing pages.
      * `PageController` (home, `/{slug}`), `layouts/app.blade.php`, `SeoService` (title/description/canonical/robots/OG/Twitter with global fallbacks),
        analytics/GTM/verification head+body partials, DB-driven `<x-cms-menu>` component (dropdown/mega-menu markup from the template),
        `cms_url()` + `setting()` helpers, drafts/scheduled pages are 404 for the public, `?preview=1` for admins with `pages.manage`.
      * Dark/light: the template already has a working switch (`color-modes.js`); dark `-dark.html` twins differ only by `data-bs-theme="dark"` and one class on `<main>`.
        The layout applies the visitor's saved choice (or admin setting `default_theme`) before paint; dark `<main>` background is transparent like the original.
      * Verified: `tests/manual/parity.py` -> **homepage body identical to original `index.html` (1419/1419 elements, attrs and text)**;
        `tests/manual/public_site.py` 16/16 (assets load, DB edit visible, hidden section, draft/scheduled 404, preview, redirects); `auth_flow.py` 16/16.
      * Assets: `tools/sync_assets.py <pages...>` copies css/js/fonts fully + only images used by the listed pages into `public/assets` (19 MB for the homepage).

- [x] Admin (all tested, see tests/manual/*.py): media library (27 checks), pages + sections + draft/preview/publish + revisions (41), navigation manager (16),
      users & roles with last-super-admin/escalation guards (36, shared script with settings), website settings bound to header/footer/side-panel slots (see config/cms.php `bindings`),
      portfolio manager with SEO panel (31). Login/auth 16, public site 16, homepage parity 100% (1419/1419 elements).
- [x] Portfolio: layout **portfolio-1** (filterable grid) + **portfolio-details-1**. `projects` table (client, category, completed_on, role, duration, tags, intro, content, quote, cover, gallery, project_url, status, position, SEO via seo_metadata).
      Grid + filter buttons are `<x-cms-portfolio-grid/>` / `<x-cms-portfolio-filters/>` components (original markup, DB data). Demo projects are imported by ContentSeeder as records (template images registered as Media with path `assets/...`, never deleted from disk).
- Draft/publish: editors change only `pages.draft` (JSON); `PageDraft::publish()` updates live rows in place (stable section ids `s<id>`), keeps 25 revisions; admin preview (`?preview=1`) renders the draft; visitors keep seeing live content.

- [x] **Deployment**: `CPANEL_DEPLOYMENT.md` (two layouts, no SSH needed), `tools/build-release.sh` (zip, 35 MB), `tools/verify-deploy.sh` + `tests/manual/deploy_check.py`
      (simulates cPanel layouts A and B from the zip with a fresh SQL import in production mode: 19/19 checks each). Uploads live in `public/uploads` (no storage:link).
      Lessons fixed: zip drops empty dirs (placeholder files), config:cache bakes public path (auto-detect sibling `public_html`).
- [x] Inner pages converted (about, services, team, pricing, faqs, contact, 404) with `inner` header/footer variants; parity 99.8-100% vs originals (remaining diff = a demo email in the shared side panel). Custom branded 404.

## Known gaps / honest notes
- `/portfolio` and `/portfolio/{slug}` parity vs original `portfolio-1.html` / `portfolio-details-1.html` not yet measured with `tests/manual/parity.py`.
- Contact forms still `action="#"`; blog, sitemap/robots/redirects, activity-log viewer not built.
- Real-browser visual testing (desktop/tablet/mobile) has NOT been done (no browser in the sandbox). Must be done by a human or on a machine with a browser before launch.
- Rich text editing is a plain textarea (blank line = paragraph, basic HTML allowed and sanitised by `App\Support\Html`). A WYSIWYG editor can be vendored later.
- Footer/social/offcanvas link lists remain plain editable groups (not bound to settings).

## NOT done yet (do not assume any of this exists)
- Blog (posts/categories/tags admin + public list/detail), remaining public pages (about, services, team, pricing, faqs, contact, 404), SEO manager (global SEO screens, sitemap.xml, robots.txt editor, redirects + legacy .html 301s, structured data),
  contact forms + enquiries admin, activity log viewer, backup/DB page, services/team/testimonials/faq/pricing modules, docs (CPANEL_DEPLOYMENT.md, DATABASE_GUIDE.md, ADMIN_GUIDE.md), phpunit tests.

## Decisions (from client)
One homepage = light `index.html` + a real dark/light switch (inspect dark twins first: keep structural differences as components);
one representative layout per inner page type; portfolio = one chosen layout, database-driven; NO e-commerce (shop pages archived, not routed);
admin must manage all meaningful content of every selected page; admins can create new pages from reusable layouts/section components.

## Exact next task
1. Fix inner-page header variant (see gaps), measure `/portfolio` body parity vs `portfolio-1.html`.
2. Blog: models exist (posts, categories, tags). Admin CRUD (reuse `admin/partials/seo-fields` + `SeoForm`, `Html::clean`), public list from `archive-1.html` + detail from `blog-details.html` (same technique as portfolio: components for the loop, Blade detail template).
3. Convert about / services / team / pricing / faqs / contact / 404 via `tools/cms/build_pages.py` (slot sections), run `tools/sync_assets.py` with the new pages, reseed, parity-test each.
4. SEO manager + sitemap/robots/redirects, forms + enquiries, activity log viewer, docs, regenerate SQL (`tools/export-sql.sh`), final regression.
