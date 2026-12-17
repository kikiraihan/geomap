# CLAUDE.md — GeoMap Project Guide

## Project Overview

**GeoMap** is a blog-centric website migrated from Laravel 8 (Breeze + Livewire) to **Laravel 12** with **Filament v5** for admin panel management. The database is **PostgreSQL 17**. The app is containerized via Docker (PHP-FPM 8.3, Nginx, PostgreSQL).

> **Migration status**: In progress. Guest-facing pages are migrated to standard controllers/Blade views. Admin CRUD is managed via Filament. Legacy Livewire component files still exist in the codebase as reference.

---

## Tech Stack

| Layer        | Technology                          |
|--------------|-------------------------------------|
| Framework    | Laravel 12                          |
| Admin Panel  | Filament v5                         |
| Database     | PostgreSQL 17                       |
| PHP          | 8.3 (PHP-FPM)                      |
| Frontend     | Blade + Vanilla JS + Tailwind CSS 4 |
| Build        | Vite 7                              |
| Container    | Docker Compose (nginx, php-fpm, pgsql) |

---

## Architecture

### Guest-Facing (Public)

- **Controller**: `app/Http/Controllers/GuestController.php`
- **Views**: `resources/views/` (Blade templates)
- **Routes**: `routes/web.php` — standard GET routes
- **Interactive behavior**: Use **vanilla JavaScript only** (no Livewire, no Alpine.js)
- **Landing page & `/produk`** use the "map sheet" theme: `<x-geomap-layout>`
  (`resources/views/components/geomap-layout.blade.php`), static assets
  `public/css/geomap/landing.css` + `public/js/geomap/landing.js` (no Vite build — the PHP
  image has no Node). `/blog` (index, "Peta Indeks Lembar") uses it too; the blog detail page
  still uses `layouts/guest` (`<x-guest-layout>`, Tailwind 2 CDN). Old index kept as
  `guest/blog-list-legacy.blade.php`, the pre-revamp home view as `guest/home-legacy.blade.php`.
- **Blog thumbnails**: `App\Support\BlogThumbnail` writes a ≤720px JPEG to
  `thumbs/<original>.jpg` on the `blog` disk when a post's `gambar` is saved; `$blog->thumb_url`
  falls back to the original while none exists. Backfill: `php artisan blog:thumbnails`
  (run by `make deploy`). List queries select only the columns they need and use
  `LENGTH(text) as text_length` for `read_minutes` instead of loading the article body.
- Every landing section except the hero can be hidden from admin → Landing Page →
  "Tampilan Section" (`landing_sections.show_<key>`, missing key = shown). A field the admin
  saved empty means "hide"; a key never saved falls back to the view's default.
- **Products** (`App\Models\Product`, table `products`, admin → Produk): dynamic list for the
  landing "Produk" section and `GET /produk` (`guest.products`). `is_active` hides one product;
  the section/menu hide when none are active. `Product::forSite()` tolerates the table not
  existing yet (deploy pulls code before `migrate`).
- **About section** = numbered story (paragraph_1, paragraph_2, expert card as chapters 01–03)
  + field-photo gallery (`landing_about.gallery[]`: image/caption/place, admin → Tentang Kami).
  Carousel = CSS scroll-snap + `initGallery()` in `landing.js`; click opens a native
  `<dialog>` lightbox. Empty gallery falls back to `about.image` + bundled photos.
- **Services** (`GET /layanan`, `guest.services`): `App\Models\ServiceType` (general type, e.g.
  Pembuatan Peta) → `App\Models\Service` (price_type `fixed` / `range` / `quote`, unit, duration,
  features, deliverables, featured/badge, `show_price`). Admin group **Layanan** (Layanan, Tipe
  Layanan); page texts in Landing Page → "Halaman Layanan". `Service::catalog()` groups active
  services by active type (untyped → "Layanan lainnya"); `Service::hasPublic()` drives the nav
  "Layanan" link, which replaces the Jenis Peta / Pengolahan Data anchors when services exist
  (toggle `landing_sections.show_services_menu`). Starter data: `php artisan db:seed --class=ServiceSeeder`
  (idempotent, no prices).
- **Clients** ("Dipercaya oleh", `#klien`, right after the tools strip): admin → Landing Page →
  tab **Klien** (`landing_clients`: label, heading, description, `grayscale`, `items[]` name/url/logo
  on the `public` disk under `landing/clients`). Hidden while there are no items or when
  `landing_sections.show_clients` is off; a client without a logo shows its initials.
- **Service detail** (`GET /layanan/{slug}`, `guest.services.show`): each service has an article
  (`services.content` rich text, `image` cover on the `public` disk under `services`,
  `meta_description`). Listing `/layanan` shows cards only (image, excerpt, price, "Lihat
  detail"); the old list view is kept as `guest/services-legacy.blade.php`. `catalog()` never
  selects `content`.
- **Drone page** (`GET /pemetaan-drone`, `guest.drone`): texts/repeaters in admin → Landing Page →
  tab "Halaman Drone" (`landing_drone_page`, defaults in `App\Support\DronePage`), packages =
  active services of the chosen type (fallback: type slug containing "drone"). Nav link toggle
  `landing_sections.show_drone_menu`. Hero animation = three.js scene
  `resources/js/geomap/drone-scene.js`, bundled to the committed `public/js/geomap/drone-scene.js`
  with `npm run build:drone` (esbuild; rebuild and commit after editing the source).
- **Blog index** = card grid (katili.dev-style); the previous "Peta Indeks Lembar" view is kept as
  `guest/blog-list-sheet.blade.php`.
- **Rich editor** (blog `text`, service `content`): `App\Filament\RichEditor\RichEditorPreset`
  (toolbar, resizable images, grid columns, custom blocks `PositionedImageBlock` = image with
  width/float, `ImageRowBlock` = 2–4 images in one row). Render with `RichEditorPreset::render()`
  inside a `.gm-rich` wrapper + `public/css/geomap/article.css`; HTML without custom blocks is
  returned unchanged (legacy articles). Block `toHtml()` must escape every config value.
- WhatsApp number/message: `App\Support\SiteContact` (admin → Landing Page → Kontak, fallback
  `config/site.php`).

### Admin Panel

- **Filament Resources**: `app/Filament/Resources/Blogs/`
- **Admin URL**: `/admin` (Filament default)
- **Model**: `app/Models/Blog.php`

### Legacy Files (Reference Only)

- `app/Http/Livewire/` — Old Livewire components, kept for migration reference
- `resources/views/livewire/` — Old Livewire views
- Do **not** create new Livewire components

---

## Key Constraints

### SEO Preservation (CRITICAL)

The site has existing search engine rankings. When modifying routes or views:

- **Never change existing URL paths** (`/`, `/blog`, `/blog/{id}`; `/produk` added 2026-11, `/layanan`, `/layanan/{slug}`, `/pemetaan-drone` 2026-12)
- **Preserve all SEO meta tags** (title, description, robots, Open Graph, canonical)
- **Keep the same route names** (`home`, `guest.blog`, `guest.blog.show`)
- **Maintain heading hierarchy** and semantic HTML structure

### Database

- **Connection**: PostgreSQL (`DB_CONNECTION=pgsql`)
- **Local Docker**: `geomap-pgsql` container on port 5432
- **Credentials in `.env`** — never hardcode database credentials

### Security (revisi 2026-12 — after the katili.dev RCE)

- Container nginx executes **only** `/index.php`; any other `*.php` → 404, scripts under
  `/storage` and `/blog-images` are denied, SVG uploads get a CSP sandbox. Keep it that way.
- Livewire temporary uploads: disk `local` (not public), images only (`mimes`), throttled —
  set in `AppServiceProvider`. Covered by `tests/Feature/UploadSecurityTest.php`.
- PHP hardening in `.docker/php/php.ini`. `make update-images` pulls/rebuilds images,
  `make versions` / `make audit` for CVE checks. Server-side checklist + AI prompt:
  `_how_to/server-security-prompt.md`.

### Blog Images

- Stored via a dedicated filesystem disk (see `config/filesystems.php`)
- Blog image directory is `.gitignore`d — do not commit uploaded images

---

## Development

### Running Locally (Docker)

```bash
docker compose up -d          # Start all containers
docker compose exec app bash  # Shell into the PHP container
```

### Running Locally (Native)

```bash
composer dev    # Starts: php artisan serve, queue, pail, vite (concurrently)
```

### Deployment (CI/CD)

Push to `main` → `.github/workflows/deploy.yml`: runs `php artisan test`, then SSHes to the
server and runs `make deploy` (`git pull --ff-only` → `make deploy-run`: compose up, composer
install `--no-dev`, clear caches, migrate, cache, restart app + wait for healthcheck, restart
nginx). Secrets: `SSH_HOST`, `SSH_USERNAME`, `SSH_PRIVATE_KEY` (+ optional `SSH_PORT`,
`DEPLOY_PATH`). Keep new deploy steps in `deploy-run`, not after `git pull` in `deploy` (make
has already parsed the old recipe). See `_how_to/deploy-server.md` §9.

### Common Commands

```bash
php artisan migrate           # Run migrations
php artisan make:filament-resource  # Create Filament resource
php artisan test              # Run tests
npm run dev                   # Vite dev server
npm run build                 # Production build
```

---

## Project Structure (Key Directories)

```
app/
├── Filament/Resources/Blogs/   # Filament admin for blog CRUD
├── Http/Controllers/           # GuestController for public pages
├── Http/Livewire/              # LEGACY — do not use for new features
├── Models/                     # Blog.php, User.php
config/                         # Laravel + Filament config
database/
├── migrations/                 # Includes blog table migration
├── seeders/                    # BlogSeeder
resources/views/                # Blade views (guest pages, layouts, components)
routes/web.php                  # All public routes
public/
├── astem/                      # Static assets / template files
├── images/                     # Uploaded images
.docker/
├── php/Dockerfile              # PHP 8.3-FPM image
docker-compose.yml              # nginx + php-fpm + pgsql
_how_to/deploy-server.md        # Server deployment guide
_prompt/init.txt                # Original migration prompt/spec
CUSTOM_FILES_MAP.md             # Map of custom vs framework files
```

---

## Conventions

- **Language**: Code in English, UI text and comments may be in Indonesian (Bahasa)
- **Naming**: Laravel conventions — PascalCase for classes, snake_case for DB columns, kebab-case for Blade views
- **Views**: Guest views use `resources/views/` directly (not under `livewire/`)
- **No Livewire**: All new interactive features must use vanilla JavaScript
- **Admin**: All admin functionality goes through Filament — no custom admin controllers
- **Config**: Use `.env` for environment-specific values; `.env.example` as the template; `.env.server` for production reference
