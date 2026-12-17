# GeoMap — Prompt & Checklist Keamanan Server (revisi 2026-12)

Dokumen ini untuk dijalankan **di server produksi** (VM tempat `/var/www/geomap` berada).
Ada dua bagian:

1. **Prompt** siap tempel untuk asisten AI (mis. Claude Code) yang berjalan di server.
2. **Langkah manual** yang sama, kalau mau dikerjakan sendiri baris demi baris.

Latar belakang: pada 2026-12-09 proyek sejenis (katili.dev) kena RCE lewat kombinasi
(a) upload sementara Livewire/Filament yang bisa menaruh file `.php` di folder publik dan
(b) nginx yang mengeksekusi **file `.php` apa saja**. Kode GeoMap sudah ditambal di repo
(validasi upload Livewire, nginx container hanya mengeksekusi `/index.php`, Laravel 12.77,
Filament 5.12.6, Livewire 4.4.13). Yang di luar repo — nginx host, OS, Docker engine,
image yang sudah ter-pull — harus diperbarui langsung di server.

---

## 1. Prompt untuk asisten AI di server

Tempel teks berikut apa adanya:

```text
Kamu berjalan di server produksi GeoMap (Ubuntu/Debian). Proyek ada di /var/www/geomap
(Laravel 12 + Filament 5 di Docker Compose: nginx container di 127.0.0.1:8080, php-fpm
"app", postgres "pgsql"). Di depannya ada nginx HOST (di luar Docker) sebagai reverse proxy
+ SSL Let's Encrypt untuk geomap.web.id. Baca _how_to/deploy-server.md dan
_how_to/server-security-prompt.md dulu.

Tugas: audit & perbarui infrastruktur supaya bebas CVE RCE yang diketahui, TANPA downtime
lama dan TANPA mengubah isi .env selain yang disebut di bawah. Sebelum mengubah apa pun,
backup dulu (config nginx host ke /root/backup-YYYYMMDD/, dump database lewat `make backup`).
Tanya saya dulu sebelum: reboot, mengubah aturan firewall yang bisa memutus SSH, atau
menghapus file yang mencurigakan (karantina saja ke /root/quarantine/, jangan dihapus).

1. Inventaris versi: `lsb_release -a`, `uname -r`, `nginx -v` (host), `docker version`,
   `docker compose version`, `openssl version`, `certbot --version`, dan `make versions`
   di /var/www/geomap. Laporkan dalam tabel beserta versi terbaru stabil & CVE kritis yang
   diketahui untuk masing-masing.
2. Update OS: `apt update && apt full-upgrade -y`, pastikan unattended-upgrades aktif
   untuk security updates. Kalau kernel/libc/openssl ikut terupdate, beri tahu saya bahwa
   perlu reboot (jangan reboot sendiri).
3. Nginx host: kalau versi dari repo distro sudah tidak dapat patch keamanan, pasang dari
   repo resmi nginx.org (branch "stable"). Lalu di /etc/nginx/nginx.conf pastikan
   `server_tokens off;`. Di server block geomap (443): pertahankan proxy_pass ke
   127.0.0.1:8080 dan header X-Forwarded-*, `client_max_body_size 20M;`, tambahkan HSTS
   (`add_header Strict-Transport-Security "max-age=31536000" always;`), dan pastikan TLS
   hanya 1.2/1.3. Jangan sampai ada `location ~ \.php` atau fastcgi_pass di nginx host
   (PHP hanya diurus nginx container). Pastikan tidak ada site lain/default yang ikut
   expose folder /var/www/geomap/public secara langsung. Jalankan `nginx -t` sebelum
   `systemctl reload nginx`.
4. Certbot: `certbot renew --dry-run`, pastikan timer/cron renew aktif.
5. Docker engine & compose plugin: update dari repo resmi Docker (paket docker-ce,
   containerd.io, docker-compose-plugin) — runc/containerd lama punya CVE container escape.
6. Image & app: di /var/www/geomap jalankan `git pull --ff-only`, lalu `make update-images`
   (pull nginx:stable-alpine & postgres:17 terbaru, rebuild image PHP dari
   php:8.3-fpm-trixie + php.ini hardening), lalu `make deploy-run`, lalu `make versions`
   dan `make audit`. Laporkan hasil audit (diketahui tersisa 1 advisory LOW di laravel/ai
   yang butuh upgrade mayor — catat saja).
7. Cek tanda-tanda kompromi (tanpa menghapus):
   - `find /var/www/geomap/public /var/www/geomap/storage -type f \( -name '*.php' -o -name '*.phtml' -o -name '*.phar' \) ! -path '*/vendor/*' ! -path '/var/www/geomap/storage/framework/views/*' ! -path '/var/www/geomap/public/index.php'`
   - isi `storage/app/public/livewire-tmp` dan `storage/app/livewire-tmp` (harus hanya
     gambar, dan livewire-tmp di disk public seharusnya tidak dipakai lagi)
   - file yang berubah 30 hari terakhir di public/ dan storage/ selain gambar
   - `crontab -l` semua user, /etc/cron.*, systemd unit baru, user/SSH key baru di
     ~/.ssh/authorized_keys, proses aneh (`ps aux --sort=-%cpu | head -20`), koneksi keluar
     aneh (`ss -tupn`)
   - log nginx container (`docker compose logs nginx --since 720h | grep -Ei '\.php|livewire/upload'`)
     dan log nginx host untuk request ke *.php selain /index.php
   Pindahkan file mencurigakan ke /root/quarantine/ dan laporkan ke saya. Kalau ada
   indikasi kompromi, sarankan rotasi APP_KEY, password DB, password admin Filament,
   token GROQ_API_KEY, dan SSH key deploy.
8. Pastikan di .env produksi: APP_ENV=production, APP_DEBUG=false, FILESYSTEM_DISK bukan
   "public" (pakai "local"), dan .env tidak bisa diakses dari web
   (`curl -sI https://geomap.web.id/.env` harus 404/403).
9. Hardening jaringan: ufw hanya buka 22 (atau port SSH custom), 80, 443. Verifikasi
   port 8080 dan 5432 hanya listen di 127.0.0.1 (`ss -ltnp`). Catatan: Docker bisa
   melewati ufw untuk port yang dipublish ke 0.0.0.0 — pastikan compose memakai
   127.0.0.1:. SSH: PasswordAuthentication no, PermitRootLogin prohibit-password/no.
   Pasang fail2ban untuk sshd bila belum ada.
10. Uji akhir (semua harus 404, kecuali yang disebut):
    curl -s -o /dev/null -w '%{http_code}\n' https://geomap.web.id/            (200)
    curl -s -o /dev/null -w '%{http_code}\n' https://geomap.web.id/layanan     (200)
    curl -s -o /dev/null -w '%{http_code}\n' https://geomap.web.id/pemetaan-drone (200)
    curl -s -o /dev/null -w '%{http_code}\n' https://geomap.web.id/admin/login (200)
    curl -s -o /dev/null -w '%{http_code}\n' https://geomap.web.id/storage/x.php
    curl -s -o /dev/null -w '%{http_code}\n' https://geomap.web.id/blog-images/x.php
    curl -s -o /dev/null -w '%{http_code}\n' https://geomap.web.id/.env
    curl -s -o /dev/null -w '%{http_code}\n' https://geomap.web.id/.git/config
    curl -sI https://geomap.web.id/ | grep -i '^server'   (tanpa nomor versi)
Akhiri dengan ringkasan: apa yang diubah, versi sebelum/sesudah, temuan, dan apa yang
masih perlu keputusan saya (mis. reboot).
```

---

## 2. Langkah manual (ringkas)

### 2.1 Backup dulu

```bash
sudo mkdir -p /root/backup-$(date +%Y%m%d) && sudo cp -a /etc/nginx /root/backup-$(date +%Y%m%d)/
```

```bash
cd /var/www/geomap && make backup
```

### 2.2 OS & paket

```bash
sudo apt update && sudo apt full-upgrade -y
```

```bash
sudo apt install -y unattended-upgrades && sudo dpkg-reconfigure -plow unattended-upgrades
```

Cek apakah perlu reboot: `ls /var/run/reboot-required`.

### 2.3 Nginx host (di luar Docker)

Cek versi: `nginx -v`. Versi stabil terbaru per Desember 2026 adalah cabang **1.30.x**
(image container kita juga `nginx:stable-alpine` = 1.30.9 saat dicek). Kalau versi host jauh
di bawahnya dan distro sudah tidak memberi backport keamanan, pakai repo resmi nginx.org:

```bash
sudo apt install -y curl gnupg2 ca-certificates lsb-release ubuntu-keyring
```

```bash
curl -fsSL https://nginx.org/keys/nginx_signing.key | gpg --dearmor | sudo tee /usr/share/keyrings/nginx-archive-keyring.gpg >/dev/null
```

```bash
echo "deb [signed-by=/usr/share/keyrings/nginx-archive-keyring.gpg] http://nginx.org/packages/ubuntu $(lsb_release -cs) nginx" | sudo tee /etc/apt/sources.list.d/nginx.list
```

```bash
sudo apt update && sudo apt install -y nginx
```

> Paket nginx.org memakai `/etc/nginx/conf.d/*.conf`, bukan `sites-enabled`. Kalau setelah
> install site geomap hilang, tambahkan `include /etc/nginx/sites-enabled/*;` di blok
> `http {}` pada `/etc/nginx/nginx.conf` (backup di langkah 2.1). Untuk Debian ganti
> `ubuntu` → `debian` dan `ubuntu-keyring` → `debian-archive-keyring`.

Tambahan di `/etc/nginx/nginx.conf` (blok `http {}`):

```nginx
server_tokens off;
```

Server block 443 geomap (`/etc/nginx/sites-available/geomap`) — bagian yang ditambahkan:

```nginx
    # Revisi 2026-12 — hardening
    ssl_protocols TLSv1.2 TLSv1.3;
    add_header Strict-Transport-Security "max-age=31536000" always;
    client_max_body_size 20M;

    # PHP TIDAK pernah dieksekusi di nginx host — semua diteruskan ke container.
    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto https;
    }
```

```bash
sudo nginx -t && sudo systemctl reload nginx
```

```bash
sudo certbot renew --dry-run
```

### 2.4 Docker engine

```bash
sudo apt install --only-upgrade -y docker-ce docker-ce-cli containerd.io docker-compose-plugin docker-buildx-plugin
```

### 2.5 Image container & aplikasi

`make deploy` (CI) **tidak** me-rebuild image PHP dan tidak menarik image baru. Setelah
merge revisi ini, jalankan sekali (lalu berkala, mis. sebulan sekali):

```bash
cd /var/www/geomap && git pull --ff-only && make update-images && make deploy-run
```

```bash
make versions && make audit
```

Revisi ini menambah kolom `image`, `content`, `meta_description` di tabel `services`
(ikut `migrate` di `deploy-run`). Data contoh layanan (opsional, aman diulang):
`make artisan cmd="db:seed --class=ServiceSeeder"` — atau
`docker compose exec app php artisan db:seed --class=ServiceSeeder`.

### 2.6 Cek tanda kompromi

```bash
find /var/www/geomap/public /var/www/geomap/storage -type f \( -name '*.php' -o -name '*.phtml' -o -name '*.phar' \) ! -path '*/vendor/*' ! -path '/var/www/geomap/storage/framework/views/*' ! -path '/var/www/geomap/public/index.php'
```

Hasilnya harus **kosong** (view Blade terkompilasi di `storage/framework/views` sudah dikecualikan — itu normal). File yang muncul → pindahkan ke `/root/quarantine/` (jangan
langsung dihapus, untuk bukti), lalu rotasi `APP_KEY`, password DB, password admin, token API.

```bash
ls -la /var/www/geomap/storage/app/public/livewire-tmp /var/www/geomap/storage/app/livewire-tmp 2>/dev/null
```

```bash
cd /var/www/geomap && docker compose logs nginx --since 720h | grep -Ei '\.php|livewire/upload' | grep -v 'GET /index.php' | tail -50
```

### 2.7 Jaringan & SSH

```bash
sudo ss -ltnp
```

Port 8080 dan 5432 harus `127.0.0.1:...`, bukan `0.0.0.0`.

```bash
sudo ufw allow OpenSSH && sudo ufw allow 80/tcp && sudo ufw allow 443/tcp && sudo ufw enable
```

```bash
sudo apt install -y fail2ban && sudo systemctl enable --now fail2ban
```

### 2.8 Uji akhir

```bash
for p in / /layanan /pemetaan-drone /blog /admin/login /storage/x.php /blog-images/x.php /.env /.git/config /evil.php; do printf '%-22s %s\n' "$p" "$(curl -s -o /dev/null -w '%{http_code}' https://geomap.web.id$p)"; done
```

Lima pertama 200, sisanya 404/403. `curl -sI https://geomap.web.id/ | grep -i server` harus
tanpa nomor versi.
