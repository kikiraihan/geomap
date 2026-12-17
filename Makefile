# =============================================================
# GeoMap — Docker shortcuts (diadaptasi dari katili.dev)
# =============================================================
# Dipakai juga oleh CI/CD: .github/workflows/deploy.yml menjalankan
# `make deploy` di server lewat SSH setiap push ke `main`.

APP_CONTAINER = geomap-app

# `make` membaca SELURUH Makefile sebelum menjalankan baris pertama resep. Jadi
# `git pull` di bawah ini tidak bisa mengubah resep yang sedang berjalan — versi
# lama tetap dipakai sampai akhir. Karena itu setelah pull kita memanggil make
# baru: proses itu membaca Makefile yang sudah diperbarui, sehingga perbaikan
# deploy berlaku di run yang sama.
deploy:
	git pull --ff-only
	@$(MAKE) --no-print-directory deploy-run

deploy-run:
	# `up -d` menerapkan perubahan docker-compose.yml (port, healthcheck, mount).
	# `restart` saja tidak pernah menambahkan perubahan itu ke container lama.
	docker compose up -d
	# --no-scripts: script composer `filament:upgrade` menulis ulang public/js|css/filament
	# (sudah di-commit) lewat file sementara di folder tujuan; kalau folder itu tidak bisa
	# ditulis user container, gagal dengan "tempnam(): file created in the system's temporary
	# directory" (deploy 2026-12-17). Cukup jalankan package:discover-nya saja.
	docker compose exec -T app composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev --no-scripts
	docker compose exec -T app php artisan package:discover --ansi
	docker compose exec -T app php artisan config:clear
	docker compose exec -T app php artisan route:clear
	docker compose exec -T app php artisan view:clear
	docker compose exec -T app php artisan cache:clear
	docker compose exec -T app php artisan migrate --force
	# Thumbnail gambar blog yang belum ada (yang sudah ada dilewati, cepat).
	-docker compose exec -T app php artisan blog:thumbnails
	# storage:link gagal kalau link sudah ada — itu bukan error deploy.
	-docker compose exec -T app php artisan storage:link
	docker compose exec -T app php artisan config:cache
	docker compose exec -T app php artisan route:cache
	docker compose exec -T app php artisan view:cache
	docker compose exec -T app php artisan filament:optimize
	docker compose restart app
	@$(MAKE) --no-print-directory wait-app
	docker compose restart nginx
	@echo "Deploy selesai."

# Tunggu PHP-FPM siap (healthcheck di docker-compose.yml), maksimal 2 menit.
wait-app:
	@echo "Menunggu PHP-FPM siap..."
	@i=0; until [ "$$(docker inspect --format='{{.State.Health.Status}}' $(APP_CONTAINER) 2>/dev/null)" = "healthy" ]; do \
		i=$$((i+1)); if [ $$i -gt 60 ]; then echo " timeout!"; docker compose logs --tail=50 app; exit 1; fi; \
		printf '.'; sleep 2; done
	@echo " siap!"

rebuild:
	docker compose up -d --build
	@$(MAKE) --no-print-directory wait-app
	docker compose restart nginx

# Revisi 2026-12: perbarui image (nginx, postgres, PHP base) ke patch keamanan terbaru.
# `deploy` biasa TIDAK menarik image baru, jadi jalankan ini berkala (mis. sebulan sekali)
# atau setelah ada pengumuman CVE nginx/PHP/PostgreSQL.
update-images:
	docker compose pull nginx pgsql
	docker compose build --pull app
	docker compose up -d
	@$(MAKE) --no-print-directory wait-app
	docker compose restart nginx
	@$(MAKE) --no-print-directory versions

# Tampilkan versi komponen yang sedang jalan (untuk dicek terhadap CVE).
versions:
	@docker compose exec -T nginx nginx -v 2>&1
	@docker compose exec -T app php -v | head -1
	@docker compose exec -T pgsql postgres --version
	@docker compose exec -T app php artisan --version
	@docker compose exec -T app composer show filament/filament livewire/livewire 2>/dev/null | grep -E '^(name|versions)'

# Audit dependensi PHP terhadap database advisory (CVE).
audit:
	docker compose exec -T app composer audit --locked

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build --no-cache

restart:
	docker compose restart

logs:
	docker compose logs -f

# ---- Laravel ------------------------------------------------
# Setup pertama di server baru (setelah `cp .env.server .env` dan `make up`).
install:
	docker compose exec -T app composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev
	docker compose exec -T app php artisan key:generate
	docker compose exec -T app php artisan migrate --force --seed
	docker compose exec -T app php artisan storage:link
	@$(MAKE) --no-print-directory cache

migrate:
	docker compose exec -T app php artisan migrate --force

seed:
	docker compose exec -T app php artisan db:seed --force

cache:
	docker compose exec -T app php artisan config:cache
	docker compose exec -T app php artisan route:cache
	docker compose exec -T app php artisan view:cache

cache-clear:
	docker compose exec -T app php artisan config:clear
	docker compose exec -T app php artisan route:clear
	docker compose exec -T app php artisan view:clear
	docker compose exec -T app php artisan cache:clear

artisan:
	docker compose exec app php artisan $(cmd)

test:
	docker compose exec -T app php artisan test

# Backup database ke ./backups/geomap_YYYYmmdd_HHMMSS.sql
backup:
	@mkdir -p backups
	docker compose exec -T pgsql pg_dump -U postgres geomap > backups/geomap_$$(date +%Y%m%d_%H%M%S).sql
	@echo "Backup tersimpan di backups/"

# ---- Shell --------------------------------------------------
bash:
	docker compose exec app bash

psql:
	docker compose exec pgsql psql -U postgres geomap

.PHONY: deploy deploy-run wait-app rebuild update-images versions audit up down build restart logs install migrate seed cache cache-clear artisan test backup bash psql
