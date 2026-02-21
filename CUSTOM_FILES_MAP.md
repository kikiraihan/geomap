# Geomap — Peta File Custom untuk Migrasi

> **Laravel 8** + **Breeze** (auth scaffolding) + **Livewire 2.7**
>
> Dokumen ini merinci file-file yang **bukan bawaan Laravel** serta file config bawaan yang **telah di-edit**, untuk memudahkan migrasi ke project Laravel baru.

---

## 1. File Custom Murni (Bukan Bawaan Laravel)

### 1.1 Models

| File | Keterangan |
|------|-----------|
| `app/Models/Blog.php` | Model custom untuk fitur Blog |

> `app/Models/User.php` adalah bawaan Laravel, tapi **cek apakah ada modifikasi** (relasi, fillable, dsb).

---

### 1.2 Controllers

| File | Keterangan |
|------|-----------|
| `app/Http/Controllers/formBlogController.php` | Controller form blog (input & updateIsi) |

> File di `app/Http/Controllers/Auth/` adalah **bawaan Breeze**, tidak perlu dipindahkan jika install Breeze ulang. 
(sekarang saya langsung pake laravel filament jadi breeze ini abaikan saja)
---

### 1.3 Livewire Components

| File | Keterangan |
|------|-----------|
| `app/Http/Livewire/Blog.php` | Livewire admin blog (CRUD) |
| `app/Http/Livewire/GuestBlog.php` | Livewire guest blog list |
| `app/Http/Livewire/GuestBlogShow.php` | Livewire guest blog detail |

---

### 1.4 View Components (PHP Class)

| File | Keterangan |
|------|-----------|
| `app/View/Components/Head/tinymceConfig.php` | Custom component untuk konfigurasi TinyMCE | (tidak terpakai lagi sepertinay)

> `app/View/Components/AppLayout.php` dan `GuestLayout.php` adalah **bawaan Breeze**.

---

### 1.5 Database — Migrations

| File | Status |
|------|--------|
| `database/migrations/2014_10_12_000000_create_users_table.php` | ⬜ Bawaan Laravel |
| `database/migrations/2014_10_12_100000_create_password_resets_table.php` | ⬜ Bawaan Laravel |
| `database/migrations/2019_08_19_000000_create_failed_jobs_table.php` | ⬜ Bawaan Laravel |
| `database/migrations/2021_11_20_140714_create_blogs_table.php` | ✅ **Custom** |

---

### 1.6 Database — Seeders

| File | Status |
|------|--------|
| `database/seeders/DatabaseSeeder.php` | ⬜ Bawaan (mungkin di-edit untuk memanggil BlogSeeder) |
| `database/seeders/BlogSeeder.php` | ✅ **Custom** |

---

### 1.7 Blade Views — Custom

| File | Keterangan |
|------|-----------|
| `resources/views/welcome.blade.php` | Landing page — **heavily customized** |
| `resources/views/welcome_lama.blade.php` | Backup landing page lama |
| `resources/views/dashboard.blade.php` | Dashboard admin — **customized** |
| `resources/views/blog-form.blade.php` | Form blog editor |

---

### 1.8 Blade Views — Livewire

| File | Keterangan |
|------|-----------|
| `resources/views/livewire/blog.blade.php` | Admin blog management |
| `resources/views/livewire/guest-blog.blade.php` | Guest blog list |
| `resources/views/livewire/guest-blog-show.blade.php` | Guest blog detail |

---

### 1.9 Blade Components — Custom

| File | Keterangan |
|------|-----------|
| `resources/views/components/error-input.blade.php` | Custom error display |
| `resources/views/components/input-standar.blade.php` | Custom input standard |
| `resources/views/components/loading-spin.blade.php` | Loading spinner |
| `resources/views/components/select-standar.blade.php` | Custom select |
| `resources/views/components/molecul/Select-Search.blade.php` | Select dengan search |
| `resources/views/components/molecul/data-dash.blade.php` | Dashboard data component |
| `resources/views/components/molecul/dropdown-tabel-item.blade.php` | Dropdown item tabel |
| `resources/views/components/molecul/dropdown-tabel.blade.php` | Dropdown tabel |
| `resources/views/components/molecul/select-search-lite.blade.php` | Select search versi lite |
| `resources/views/components/organism/upload-gambar.blade.php` | Upload gambar component |

> File di `resources/views/components/` seperti `application-logo.blade.php`, `auth-card.blade.php`, `button.blade.php`, `dropdown.blade.php`, `input.blade.php`, `label.blade.php`, `nav-link.blade.php`, `responsive-nav-link.blade.php`, `auth-session-status.blade.php`, `auth-validation-errors.blade.php`, `dropdown-link.blade.php` adalah **bawaan Breeze** — tapi mungkin telah di-edit.

---

### 1.10 Blade Layouts — Custom / Modified

| File | Status |
|------|--------|
| `resources/views/layouts/app.blade.php` | ⚠️ Bawaan Breeze — kemungkinan **di-edit** |
| `resources/views/layouts/guest.blade.php` | ⚠️ Bawaan Breeze — kemungkinan **di-edit** |
| `resources/views/layouts/navigation.blade.php` | ⚠️ Bawaan Breeze — kemungkinan **di-edit** |
| `resources/views/layouts/guest-nav.blade.php` | ✅ **Custom** |
| `resources/views/layouts/guest-footer.blade.php` | ✅ **Custom** |
| `resources/views/layouts/guest-landing-footer.blade.php` | ✅ **Custom** |
| `resources/views/layouts/scriptsweetalert.blade.php` | ✅ **Custom** |

---

### 1.11 Routes

| File | Status |
|------|--------|
| `routes/web.php` | ✅ **Custom** — berisi route blog (guest & admin) |
| `routes/auth.php` | ⬜ Bawaan Breeze |
| `routes/api.php` | ⬜ Bawaan Laravel (default, tidak di-edit) |
| `routes/channels.php` | ⬜ Bawaan Laravel |
| `routes/console.php` | ⬜ Bawaan Laravel |

---

### 1.12 Public Assets — Custom

| Path | Keterangan |
|------|-----------|
| `public/astem/` | ✅ **Custom** — folder asset template (1618 file) |
| `public/images/` | ✅ **Custom** — gambar-gambar |
| `public/logo-geomap.jpeg` | ✅ Logo project |
| `public/logo-geomap.png` | ✅ Logo project (PNG) |
| `public/grid-3x3.svg` | ✅ Custom SVG |

> `public/index.php`, `public/.htaccess`, `public/robots.txt`, `public/web.config`, `public/favicon.ico` adalah bawaan Laravel.

---



### `.env`
- `APP_NAME=Geomap`
- `APP_URL=https://geomap.dev`
- `DB_DATABASE=geomap`
- `DB_USERNAME=root` / `DB_PASSWORD=root`

### `webpack.mix.js`
- Konfigurasi standar Breeze (PostCSS + Tailwind). **Kemungkinan tidak di-edit.**

### `tailwind.config.js`
- Standar Breeze generation. **Kemungkinan tidak di-edit.**

---

## 3. File Bawaan Laravel/Breeze (Tidak Perlu Dipindahkan)

Berikut file yang **akan ter-generate ulang** saat install Laravel 8 baru + Breeze + Livewire:

- `app/Console/Kernel.php`
- `app/Exceptions/Handler.php`
- `app/Http/Kernel.php`
- `app/Http/Middleware/*` (semua 8 file)
- `app/Http/Requests/Auth/LoginRequest.php`
- `app/Http/Controllers/Controller.php`
- `app/Http/Controllers/Auth/*` (semua 8 file — bawaan Breeze)
- `app/Providers/*` (semua 5 file)
- `app/View/Components/AppLayout.php`, `GuestLayout.php`
- `resources/views/auth/*` (semua 6 file — bawaan Breeze)
- `database/migrations/` (3 file bawaan Laravel)
- `database/factories/UserFactory.php`
- `database/seeders/DatabaseSeeder.php` (template)
- `bootstrap/`
- `storage/`
- `tests/`
- `resources/lang/en/`
- `artisan`, `server.php`, `phpunit.xml`
- `.editorconfig`, `.gitattributes`, `.gitignore`, `.env.example`
- `README.md`

---

## 4. Langkah Migrasi yang Disarankan

1. **Buat project Laravel 8 baru**: `composer create-project laravel/laravel geomap-baru "8.*"`
2. **Install Breeze**: `composer require laravel/breeze --dev` → `php artisan breeze:install`
3. **Install Livewire**: `composer require livewire/livewire "^2.7"`
4. **Copy semua file dari Bagian 1** (file custom) ke project baru
5. **Edit `config/app.php`**: ubah timezone ke `Asia/Makassar`
6. **Edit `composer.json`**: tambahkan `livewire/livewire`
7. **Copy folder `public/astem/`** dan **`public/images/`** beserta logo
8. **Import `geomap.sql`** ke database baru
9. **Sesuaikan `.env`** dengan konfigurasi baru
10. Jalankan `composer install`, `npm install`, `npm run dev`, `php artisan migrate`
