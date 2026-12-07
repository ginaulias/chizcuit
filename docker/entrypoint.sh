#!/bin/bash
# Entrypoint ChizCuit di Railway — dijalankan setiap container start,
# sebelum Apache (apache2-foreground, dari CMD) dieksekusi di akhir.
set -e

PORT="${PORT:-80}"

# 1. Apache harus listen di $PORT dari Railway (bukan 80 yang hardcode).
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# 2. Petakan variabel MySQL Railway ke variabel standar Laravel.
#    Railway MySQL menyediakan MYSQLHOST/MYSQLPORT/MYSQLDATABASE/
#    MYSQLUSER/MYSQLPASSWORD (BUKAN DB_HOST dst). Tanpa pemetaan ini
#    Laravel tetap mencoba 127.0.0.1 dan koneksi database akan gagal.
#    Variabel DB_* yang diisi manual di Railway TIDAK ditimpa di sini.
if [ -n "$MYSQLHOST" ]; then export DB_HOST="$MYSQLHOST"; fi
if [ -n "$MYSQLPORT" ]; then export DB_PORT="$MYSQLPORT"; fi
if [ -n "$MYSQLDATABASE" ]; then export DB_DATABASE="$MYSQLDATABASE"; fi
if [ -n "$MYSQLUSER" ]; then export DB_USERNAME="$MYSQLUSER"; fi
if [ -n "$MYSQLPASSWORD" ]; then export DB_PASSWORD="$MYSQLPASSWORD"; fi

# 3. APP_URL dari domain publik Railway (di-generate setelah deploy).
#    Tanpa ini, link/asset bisa menunjuk ke http://127.0.0.1:8000.
if [ -n "$RAILWAY_PUBLIC_DOMAIN" ]; then export APP_URL="https://${RAILWAY_PUBLIC_DOMAIN}"; fi

# 4. APP_KEY: wajib diisi di Railway Variables. Bila lupa, generate
#    sekali untuk sesi ini (jangan andalkan ini di production, karena
#    key akan berubah tiap redeploy dan sesi login lama jadi invalid).
if [ -z "$APP_KEY" ]; then
    echo "PERINGATAN: APP_KEY kosong — generate sementara untuk sesi ini. Isi APP_KEY di Railway Variables!"
    export APP_KEY="$(php artisan key:generate --show)"
fi

# 5. Jangan pakai config cache dari build: env Railway hanya dibaca
#    bila config TIDAK di-cache. Bersihkan setiap start.
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# 6. Symlink public/storage -> storage/app/public (foto menu upload).
mkdir -p storage/app/public/menu storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
php artisan storage:link || true

# 7. Migrasi (tahan bila MySQL belum siap: coba sampai 10x).
#    migrate --force SAJA — tanpa --seed. Lihat poin 8 kenapa.
for i in $(seq 1 10); do
    if php artisan migrate --force; then
        break
    fi
    echo "Migrasi gagal (percobaan $i/10) — menunggu MySQL 3 detik..."
    sleep 3
done

# 8. Seed HANYA bila tabel users masih kosong.
#    RISIKO bila seed dijalankan di setiap start: seeder memakai email
#    tetap (pelanggan@chizcuit.com, admin@chizcuit.com) dengan unique
#    constraint, jadi seed kedua akan error duplicate entry dan bisa
#    menggagalkan start. Karena itu seed di sini dijaga oleh pengecekan
#    jumlah user, atau dipaksa manual dengan RUN_SEED=true.
#    Cara seed pertama kali yang disarankan: jalankan sekali lewat
#    Railway > service > "Run Command":  php artisan db:seed --force
#    lalu JANGAN jalankan lagi.
USER_COUNT="$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tr -dc '0-9' || true)"
if [ "$RUN_SEED" = "true" ] || [ "$USER_COUNT" = "0" ]; then
    echo "Seeding database (users saat ini: ${USER_COUNT:-?})..."
    php artisan db:seed --force || echo "PERINGATAN: seed gagal — jalankan manual: php artisan db:seed --force"
fi

# 9. Serahkan ke Apache.
exec "$@"
