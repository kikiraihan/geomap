# GeoMap — Panduan Deploy ke Server (VM/VPS)

Panduan lengkap deploy Laravel + Docker + Nginx Reverse Proxy + SSL Let's Encrypt.

---

## Arsitektur

```
Internet
   │
   ▼
┌──────────────────────────────┐
│  Nginx (Host VM)             │
│  Port 80 → redirect HTTPS   │
│  Port 443 → proxy ke :8080  │
│  SSL: Let's Encrypt          │
└──────────┬───────────────────┘
           │
           ▼
┌──────────────────────────────┐
│  Docker Compose              │
│  ┌────────────────────────┐  │
│  │ nginx (container)      │  │
│  │ Port 8080:80           │  │
│  └───────┬────────────────┘  │
│          │                   │
│  ┌───────▼────────────────┐  │
│  │ app (PHP-FPM)          │  │
│  └───────┬────────────────┘  │
│          │                   │
│  ┌───────▼────────────────┐  │
│  │ pgsql (PostgreSQL 17)  │  │
│  │ Port 5432              │  │
│  └────────────────────────┘  │
└──────────────────────────────┘
```

---

## 1. Persiapan Server

### Minimum Requirements
- Ubuntu 22.04+ / Debian 12+
- RAM: 1 GB+
- Disk: 10 GB+
- Domain sudah pointing ke IP server (A Record)

### Install Dependencies

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Docker
curl -fsSL https://get.docker.com | sh
sudo usermod -aG docker $USER

# Install Docker Compose plugin
sudo apt install docker-compose-plugin -y

# Install Nginx (host-level reverse proxy)
sudo apt install nginx -y

# Install Certbot (Let's Encrypt)
sudo apt install certbot python3-certbot-nginx -y

# Install Git
sudo apt install git -y
```

> **Penting**: Logout dan login ulang setelah menambahkan user ke group docker.

---

## 2. Clone & Setup Project

```bash
# Clone project
cd /var/www
sudo git clone https://github.com/kikiraihan/geomap.git geomap
sudo chown -R $USER:$USER geomap
cd geomap

# Setup environment
cp .env.server .env
# Isi rahasia di .env (jangan di-commit): DB_PASSWORD (acak, mis. `openssl rand -base64 24`), GROQ_API_KEY

# Generate app key
# (akan dilakukan di dalam container nanti)
```

---

## 3. Jalankan Docker Compose

```bash
cd /var/www/geomap

# Build dan jalankan containers
docker compose up -d --build

# Tunggu sampai semua container ready
docker compose ps
```

Pastikan ketiga container berjalan:
```
NAME             STATUS
geomap-app       running
geomap-nginx     running
geomap-pgsql     running
```

---

## 4. Setup Laravel di Dalam Container

```bash
cd /var/www/geomap

# Install composer dependencies
docker compose exec app composer install --optimize-autoloader --no-dev

# Generate app key
docker compose exec app php artisan key:generate

# Jalankan migrations + seeder
docker compose exec app php artisan migrate --force --seed

# Buat storage symlink
docker compose exec app php artisan storage:link

# Cache config, route, dan view untuk production
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache

# Set permission
docker compose exec app chmod -R 775 storage bootstrap/cache
```

---

## 5. Konfigurasi Nginx (Host VM) — Reverse Proxy

### Buat config file

```bash
sudo nano /etc/nginx/sites-available/geomap
```

Isi dengan:

```nginx
server {
    listen 80;
    server_name geomap.web.id www.geomap.web.id;

    # Redirect semua HTTP ke HTTPS (akan aktif setelah SSL di-setup)
    # return 301 https://$server_name$request_uri;

    # Sementara proxy langsung (sebelum SSL)
    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;

        # Untuk upload file besar (gambar blog)
        client_max_body_size 20M;
    }
}
```

### Aktifkan site

```bash
# Aktifkan config
sudo ln -s /etc/nginx/sites-available/geomap /etc/nginx/sites-enabled/

# Hapus default site (opsional)
sudo rm /etc/nginx/sites-enabled/default

# Test config
sudo nginx -t

# Reload nginx
sudo systemctl reload nginx
```

### Verifikasi

Buka `http://geomap.web.id` di browser — harus tampil landing page.

---

## 6. Setup SSL dengan Let's Encrypt

### Dapatkan sertifikat SSL

```bash
sudo certbot --nginx -d geomap.web.id -d www.geomap.web.id
```

Certbot akan:
1. Memvalidasi domain
2. Mendapatkan sertifikat SSL
3. **Otomatis mengubah config Nginx** untuk HTTPS

### Setelah Certbot selesai

Config Nginx akan otomatis diupdate menjadi seperti ini:

```nginx
server {
    listen 80;
    server_name geomap.web.id www.geomap.web.id;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl;
    server_name geomap.web.id www.geomap.web.id;

    ssl_certificate /etc/letsencrypt/live/geomap.web.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/geomap.web.id/privkey.pem;
    include /etc/letsencrypt/options-ssl-nginx.conf;
    ssl_dhparam /etc/letsencrypt/ssl-dhparams.pem;

    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto https;
        client_max_body_size 20M;
    }
}
```

### Auto-renew SSL

Certbot otomatis memasang cron job untuk renew. Verifikasi:

```bash
# Test dry-run renewal
sudo certbot renew --dry-run
```

---

## 7. Update .env untuk Production

Setelah SSL aktif, pastikan `.env` sudah benar:

```bash
cd /var/www/geomap
nano .env
```

Pastikan:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://geomap.web.id
```

Lalu clear dan rebuild cache:

```bash
docker compose exec app php artisan config:cache
```

---

## 8. Trusted Proxies (Penting!)

Karena ada Nginx reverse proxy di depan Docker, Laravel perlu tahu bahwa request datang dari proxy. Buka `bootstrap/app.php` atau buat middleware:

```bash
# Di dalam container
docker compose exec app php artisan make:middleware TrustProxies
```

Atau lebih simpel, pastikan di `.env`:

```env
TRUSTED_PROXIES=*
```

> Laravel 12 biasanya sudah handle ini secara otomatis via `TrustProxies` middleware bawaan.

---

## 9. CI/CD Otomatis (GitHub Actions)

Setiap **push ke `main`**, workflow `.github/workflows/deploy.yml` berjalan:

1. **tests** — `composer install` lalu `php artisan test` (sqlite in-memory, tanpa PostgreSQL).
2. **deploy** — hanya kalau test hijau: SSH ke server lalu `cd /var/www/geomap && make deploy`.

`make deploy` (lihat `Makefile`) = `git pull --ff-only` lalu `make deploy-run`:
`docker compose up -d` → `composer install --no-dev` → clear cache → `migrate --force`
→ `storage:link` → cache config/route/view → `filament:optimize` → restart `app`,
tunggu healthcheck PHP-FPM → restart `nginx`.

Bisa juga dijalankan manual dari tab **Actions → Test & Deploy to Production → Run workflow**.

### Secrets yang wajib diisi (GitHub → Settings → Secrets and variables → Actions)

| Secret | Isi |
|---|---|
| `SSH_HOST` | IP / domain server |
| `SSH_USERNAME` | user SSH di server (yang punya akses docker & folder project) |
| `SSH_PRIVATE_KEY` | private key (isi lengkap, termasuk baris `-----BEGIN ...`) |
| `SSH_PORT` | *(opsional)* default `22` |
| `DEPLOY_PATH` | *(opsional)* default `/var/www/geomap` |

### Menyiapkan SSH key untuk GitHub Actions

```bash
# Di laptop / server: buat key khusus deploy (tanpa passphrase)
ssh-keygen -t ed25519 -C "github-actions-geomap" -f ~/.ssh/geomap_deploy -N ""

# Pasang public key-nya di server
ssh-copy-id -i ~/.ssh/geomap_deploy.pub user@server

# Isi secret SSH_PRIVATE_KEY dengan isi file ini
cat ~/.ssh/geomap_deploy
```

### Syarat di server

- Folder project di `/var/www/geomap` dan branch yang ter-checkout = `main`.
- `make` terpasang (`sudo apt install make -y`).
- Working tree bersih — `git pull --ff-only` menolak kalau ada perubahan lokal
  di server. Jangan edit file langsung di server; ubah lewat repo.
- Healthcheck `app` baru aktif setelah `docker compose up -d` pertama dengan
  `docker-compose.yml` versi baru (deploy pertama otomatis melakukannya).

> Port `8080` (nginx container) dan `5432` (PostgreSQL) sekarang hanya terbuka di
> `127.0.0.1`. Nginx host tetap bisa proxy ke `127.0.0.1:8080`. Untuk akses DB dari
> laptop pakai SSH tunnel: `ssh -L 5432:127.0.0.1:5432 user@server`.

---

## 10. Keamanan & update infrastruktur (revisi 2026-12)

`make deploy` tidak menarik image baru dan tidak me-rebuild image PHP. Setelah revisi
2026-12 (Dockerfile + `.docker/php/php.ini` + `nginx:stable-alpine`), jalankan sekali
`make update-images && make deploy-run`, lalu berkala. Cek versi dengan `make versions`,
CVE dependensi PHP dengan `make audit`. Checklist lengkap nginx host, OS, Docker engine,
cek webshell, firewall — plus prompt siap tempel untuk asisten AI di server — ada di
[`server-security-prompt.md`](server-security-prompt.md).

---

## Perintah Maintenance

### Restart semua services

```bash
cd /var/www/geomap
docker compose restart
```

### Update code dari Git

Normalnya otomatis lewat CI/CD (lihat bagian 9). Manual: `make deploy`.
Langkah lengkapnya kalau tanpa Makefile:

```bash
cd /var/www/geomap
git pull origin main

# Rebuild jika Dockerfile berubah
docker compose up -d --build

# Jalankan migrasi baru
docker compose exec app php artisan migrate --force

# Clear & rebuild cache
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

### Lihat logs

```bash
# Laravel logs
docker compose exec app tail -f storage/logs/laravel.log

# Nginx container logs
docker compose logs -f nginx

# PostgreSQL logs
docker compose logs -f pgsql
```

### Backup database

```bash
# Backup
docker compose exec pgsql pg_dump -U postgres geomap > backup_$(date +%Y%m%d_%H%M%S).sql

# Restore
cat backup_file.sql | docker compose exec -T pgsql psql -U postgres geomap
```

### Masuk ke container

```bash
# PHP container (jalankan artisan, tinker, dll)
docker compose exec app bash

# PostgreSQL
docker compose exec pgsql psql -U postgres geomap
```

---

## Troubleshooting

| Masalah | Solusi |
|---------|--------|
| 502 Bad Gateway | `docker compose ps` — pastikan semua container running |
| Permission denied (storage) | `docker compose exec app chmod -R 775 storage bootstrap/cache` |
| Gambar tidak tampil | `docker compose exec app php artisan storage:link` |
| CSS/JS Filament broken | `docker compose exec app php artisan filament:upgrade` |
| Mixed content (HTTP/HTTPS) | Pastikan `APP_URL=https://...` di `.env` dan `X-Forwarded-Proto https` di Nginx |
| SSL certificate expired | `sudo certbot renew` |
| Database connection refused | Pastikan `DB_HOST=pgsql` (nama container) di `.env` |

---

## Checklist Deploy

- [ ] Domain A Record → IP server
- [ ] Docker & Docker Compose terinstall
- [ ] `docker compose up -d --build`
- [ ] `composer install`, `key:generate`, `migrate --seed`, `storage:link`
- [ ] Nginx host config → proxy ke `:8080`
- [ ] `certbot --nginx` untuk SSL
- [ ] `APP_URL=https://geomap.web.id` di `.env`
- [ ] `config:cache`, `route:cache`, `view:cache`
- [ ] Test: Homepage, Blog, Admin login
- [ ] Secrets GitHub Actions diisi (bagian 9) → push ke `main` menjalankan deploy
