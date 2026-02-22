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

- **Never change existing URL paths** (`/`, `/blog`, `/blog/{id}`)
- **Preserve all SEO meta tags** (title, description, robots, Open Graph, canonical)
- **Keep the same route names** (`home`, `guest.blog`, `guest.blog.show`)
- **Maintain heading hierarchy** and semantic HTML structure

### Database

- **Connection**: PostgreSQL (`DB_CONNECTION=pgsql`)
- **Local Docker**: `geomap-pgsql` container on port 5432
- **Credentials in `.env`** — never hardcode database credentials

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
