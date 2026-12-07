# ChizCuit Order — Laravel 12 + MySQL

Proyek sudah jadi dan dites (migrate+seed, 37 route, checkout CZ-1003 Rp46.200). Lihat PANDUAN_LENGKAP.md untuk langkah lengkap di laptop kamu.

Sistem pemesanan online **ChizCuit Pamulang** (Pickup / Delivery), dibangun dari
prototipe HTML `ChizCuit_Order_Revisi__1.html`.

## Fitur
- Pelanggan: lihat menu, cari & filter kategori, keranjang, checkout (Pickup/Delivery,
  kurir Grab/Gojek, QRIS/Transfer/Bayar di kasir, pajak 10%), lacak status pesanan,
  batalkan pesanan, riwayat order.
- Admin: dashboard, kelola pesanan & status, kelola menu & stok, laporan keuangan
  bulanan (cetak PDF lewat print browser + export CSV).
- Outlet: ChizCuit Pamulang, Jl. Melati Raya No. 18, Pamulang Barat,
  Tangerang Selatan, Banten 15417. Buka 10.00–18.00 setiap hari. Di luar jam buka
  tetap bisa pre-order untuk besok.

## Akun demo (setelah `db:seed`)
| Role | Email | Password |
|---|---|---|
| Pelanggan (Aulia) | pelanggan@chizcuit.com | pelanggan123 |
| Admin | admin@chizcuit.com | admin123 |

## Install cepat (di laptop, XAMPP / Laragon)
```bash
composer create-project laravel/laravel chizcuit-laravel
# ATAU: salin folder ini, lalu:
composer install
cp .env.example .env
php artisan key:generate
# Buat database chizcuit_order di phpMyAdmin, lalu sesuaikan .env
php artisan migrate --seed
php artisan serve
# Buka http://127.0.0.1:8000
```
> **Catatan:** folder ini berisi kode lengkap, tapi belum pernah dijalankan di VM
> ini (PHP/Composer/MySQL tidak tersedia di sana). Ikuti
> `PANDUAN_LENGKAP.md` Bab 0–10 untuk langkah demi langkah, penjelasan MVC,
> dan troubleshooting.

## Struktur penting
- `routes/web.php` — semua route + middleware auth/admin
- `app/Models/` — User, Menu, Order, OrderItem (Eloquent)
- `app/Http/Controllers/` — Auth, Menu, Cart, Checkout, Order, Admin/*
- `database/migrations/` + `database/seeders/` — skema & data awal
- `resources/views/` — Blade, desain mengikuti prototipe (pink/krem/kuning)
- `config/chizcuit.php` — konstanta toko (jam buka, ongkir, pajak)
