# PANDUAN LENGKAP — ChizCuit Order (Laravel 12 + MySQL)

> **Pembaruan 7 Des 2026 — 5 perbaikan dari keluhan pengguna (sudah dites):** (1) **Harus login dulu** — semua halaman pelanggan (`/`, `/menu`, `/keranjang`, checkout, pesanan) kini di dalam grup `middleware('auth')`; tamu di-redirect ke `/login`, pelanggan setelah login selalu ke landing `/` (pilih Pickup/Delivery), admin ke `/admin`. (2) **Status buka/tutup mengikuti waktu** — `config/app.php` memakai `env('APP_TIMEZONE','Asia/Jakarta')` (sebelumnya hardcode UTC, 7 jam meleset) dan helper memakai `Carbon::now('Asia/Jakarta')`; labelnya persis prototipe ("Buka · Tutup 18.00" / "Tutup Segera - 18:00" / "Tutup · Buka pukul 10.00" / "Tutup · Buka besok pukul 10.00"), ditambah JS di layout yang memperbarui status dari jam browser tiap 30 detik. (3) **Tipe pemesanan di halaman menu** kini membuka popup pilihan Pickup/Delivery (bukan balik ke landing); pilihan disimpan lewat `POST /mode` dan kembali ke `/menu`. (4) **Pemilihan jam di halaman menu** kini popup berisi pilihan Hari ini/Besok dan slot "Sekarang" + 10.00-11.00 s.d. 17.00-18.00 (slot yang sudah lewat di-disable), disimpan lewat `POST /waktu` dan dipakai sebagai nilai awal di checkout; labelnya "Diambil/Diantar Sekarang" atau "Besok · Diantar pukul ...". (5) **Garis pink tab menu** kini pindah mengikuti klik dan scroll (JS `aria-pressed` + IntersectionObserver), dan navigasi `.tb2`/`.sc2`/`.nav` serta header `.oh` dibuat rata tengah.

> **Status proyek ini (7 Des 2026): SUDAH JADI dan SUDAH DITES.** Proyek ini dibuat dari Laravel 12 asli (Framework 12.75.0, PHP 8.3.6) dan dites di komputer pembuat: `php artisan migrate --seed` berhasil (2 user, 26 menu, 4 pesanan contoh), `route:list` 37 route, halaman `/`, `/menu`, `/login`, `/keranjang`, `/admin`, `/admin/pesanan`, `/admin/menu`, `/admin/laporan` semuanya 200, login admin & pelanggan berhasil, dan checkout berhasil membuat pesanan baru **CZ-1003** Rp46.200 (1x ChizCuit Matcha Rp42.000 + pajak 10%). Tes memakai SQLite sementara; di laptop kamu tetap pakai MySQL sesuai Bab 3-4. Satu bug ditemukan saat tes dan sudah diperbaiki: `@endif@endforeach` dalam satu baris di `orders/index.blade.php` dan `admin/orders/index.blade.php` membuat Blade error — sekarang diganti `->map(...)->join(', ')`.
>
> **Catatan versi:** Laravel 11 tidak dipakai karena Composer di Desember 2026 memblokir semua versi Laravel 11.31-11.57 akibat security advisory, jadi proyek ini memakai Laravel 12 yang kodenya sama dan kompatibel.
>
> **Pembaruan tampilan (7 Des 2026):** seluruh tampilan sudah dibuat ulang agar sama persis dengan prototipe `ChizCuit_Order_Revisi__1.html` — CSS prototipe disalin verbatim (pink #e98fb4, kuning #f3c96b, font Cookie + Quicksand), logo dan 26 foto menu asli prototipe dipakai sebagai file di `public/images/`, dan semua layar (landing, menu, keranjang/checkout bottom-sheet, order history + tracking, login/register, admin, laporan) mengikuti struktur HTML prototipe dengan class yang sama (`.land`, `.li`, `.rc`, `.cartbar`, `.sheet`, `.trk`, `.oc`, `.stats`, dll). Kotak akun demo sudah **dihapus dari semua tampilan web** (tidak ada lagi email/password demo di halaman login atau halaman lain); akun demo tetap ada di seeder dan panduan ini hanya untuk keperluan tugas. Tes ulang setelah pembuatan tampilan ini lolos semua: 29 pemeriksaan (migrate+seed, semua halaman 200, login admin/pelanggan, tambah keranjang, checkout CZ-1003 Rp46.200) dan tidak ada error di log.

Panduan ini untuk mahasiswa yang membangun sistem dari prototipe HTML
`ChizCuit_Order_Revisi__1.html` menjadi aplikasi web beneran. Ikuti bab demi bab.
Semua perintah di bawah dijalankan di **laptop kamu** (XAMPP / Laragon) dengan MySQL.
Proyek ini sendiri sudah dites di komputer pembuat memakai SQLite sementara (lihat catatan status di atas) — di laptop kamu, ganti ke MySQL sesuai Bab 3-4.

---

## Bab 0 — Gambaran Arsitektur & Alur Sistem

### 0.1 Sistem ini apa?
Aplikasi pemesanan online untuk toko **ChizCuit Pamulang** (Jl. Melati Raya No. 18,
Pamulang Barat, Tangerang Selatan, Banten 15417). Buka 10.00–18.00 setiap hari.
Pelanggan pesan lewat web, admin mengelola pesanan/menu/laporan.

### 0.2 Arsitektur (MVC)
```
Browser (Blade + CSS) ──> Route (routes/web.php)
      ──> Controller (app/Http/Controllers/*)
      ──> Model / Eloquent (app/Models/*) ──> MySQL (chizcuit_order)
      <── View Blade (resources/views/*) ── Browser
```
- **Model** = representasi tabel database. Contoh: `Order` = tabel `orders`.
  Eloquent adalah ORM Laravel: kamu menulis kode PHP, Laravel yang menerjemahkannya
  menjadi SQL. Contoh: `Order::where('status','Baru')->get()` = `SELECT * FROM orders WHERE status='Baru'`.
- **View (Blade)** = tampilan HTML. File `.blade.php` boleh memakai `{{ $nama }}`,
  `@foreach`, `@if`, `{{ route('menus.index') }}`, `@csrf`. Blade dikompilasi jadi PHP biasa.
- **Controller** = pengatur alur. Menerima request, memvalidasi, memanggil model,
  lalu mengembalikan view atau redirect. Logika bisnis (hitung pajak, cek stok)
  tinggal di sini / di model, **bukan** di view.
- **Route** = peta URL. `GET /menu` -> `MenuController@index`. Route admin dilindungi
  middleware `auth` (harus login) + `admin` (harus role admin).
- **Middleware** = penjaga di tengah jalan. `IsAdmin` memeriksa `auth()->user()->isAdmin()`,
  kalau bukan admin, ditolak 403.
- **Migration** = versi terkontrol dari skema database. `php artisan migrate`
  membuat tabel; `migrate:fresh --seed` menghapus dan membuat ulang + isi data awal.
- **Seeder** = data awal: 2 user demo, 26 menu, 4 pesanan contoh.

### 0.3 Alur pelanggan
Landing (`/`) pilih **Pickup / Delivery** -> simpan `mode` di session ->
Lihat menu (`/menu`, cari/filter) -> tambah ke keranjang (session `cart`) ->
Keranjang (`/keranjang`) -> Checkout (`/checkout`, wajib login) isi nama/HP/slot/
kurir/alamat/pembayaran -> `CheckoutController@store`: validasi, cek toko buka &
stok, hitung subtotal + pajak 10% + ongkir di server, simpan order + item dalam
`DB::transaction`, kosongkan keranjang -> halaman sukses kode `CZ-xxxx` ->
Order History (`/pesanan`) lacak status / batalkan (alasan wajib).

### 0.4 Alur admin
Login `admin@chizcuit.com` -> Dashboard (`/admin`): total pesanan, baru, berjalan,
pendapatan -> Pesanan (`/admin/pesanan`): ubah status / batalkan ->
Menu (`/admin/menu`): tambah, edit harga, toggle stok, hapus ->
Laporan (`/admin/laporan`): pilih bulan, lihat total, cetak PDF (print browser),
export CSV.

### 0.5 Alur status pesanan
`Baru -> Diproses -> Siap diambil (Pickup) / Dikirim (Delivery) -> Selesai`,
atau `Dibatalkan` (dari Baru/Diproses saja).

### 0.6 Peta file (baca ini dulu sebelum ngoding)
| Bagian | File | Isi |
|---|---|---|
| Route | `routes/web.php` | Semua URL + middleware |
| Config toko | `config/chizcuit.php` | Jam buka, ongkir, pajak, slot |
| Helper | `app/Helpers/helpers.php` | `rupiah()`, `is_shop_open()` |
| Migrasi | `database/migrations/2026_12_07_00000*.php` | users, menus, orders, order_items |
| Seeder | `database/seeders/*Seeder.php` | User, Menu (26), Order (4 contoh) |
| Model | `app/Models/{User,Menu,Order,OrderItem}.php` | Relasi + konstanta + helper |
| Middleware | `app/Http/Middleware/IsAdmin.php` | Penjaga area admin |
| Controller pelanggan | `Auth, Menu, Cart, Checkout, Order` | Login, menu, keranjang, checkout, riwayat |
| Controller admin | `Admin/{Dashboard,Order,Menu,Report}Controller` | Statistik, pesanan, menu, laporan |
| View | `resources/views/**` | Layout pink/krem + semua halaman |

---

## Bab 1 — Install PHP 8.2 / Composer / MySQL / XAMPP

1. **Paling mudah: install XAMPP** (Windows/Mac) atau **Laragon** (Windows).
   Keduanya sudah berisi Apache + PHP + MySQL + phpMyAdmin dalam satu paket.
   Download dari situs resminya (apachefriends.org / laragon.org).
2. Pastikan **PHP 8.2 atau lebih baru**. Cek di terminal / Command Prompt:
   ```bash
   php -v        # harus muncul PHP 8.2.x / 8.3.x / 8.4.x
   composer -V   # harus muncul Composer 2.x
   ```
   Kalau `php` tidak dikenal: di XAMPP, tambahkan folder `C:\xampp\php` ke PATH
   Windows, atau jalankan perintah dari dalam folder itu. Di Laragon, buka
   terminal dari menu Laragon (PATH sudah diatur).
3. **Composer** adalah pengelola paket PHP (seperti npm untuk JavaScript).
   Kalau belum ada, download dari getcomposer.org. `composer install` nanti
   mengunduh Laravel dan semua dependensinya ke folder `vendor/`.
4. Nyalakan **Apache dan MySQL** dari XAMPP Control Panel / Laragon.
   Jangan lanjut sebelum keduanya berstatus Running.

## Bab 2 — Membuat Proyek Laravel

Ada dua cara; hasilnya sama. Pilih **salah satu**:

**Cara A — dari nol (yang diajarkan di kelas):**
```bash
composer create-project laravel/laravel chizcuit-laravel
cd chizcuit-laravel
```
Lalu salin semua file dari folder panduan ini ke dalam folder proyek tersebut
(timpa file yang namanya sama: `routes/web.php`, `composer.json`, dll).

**Cara B — memakai folder ini langsung:**
```bash
cd chizcuit-laravel
composer install
```
Perintah ini membaca `composer.json` dan mengunduh `laravel/framework ^11.0`
dan paket lain ke `vendor/`. Butuh internet. Kalau gagal, hapus folder `vendor/`
dan `composer.lock`, lalu ulangi `composer install`.

## Bab 3 — Buat Database `chizcuit_order` di phpMyAdmin

1. Buka `http://localhost/phpmyadmin` di browser.
2. Klik tab **Databases**, isi nama `chizcuit_order`, collation biarkan
   `utf8mb4_unicode_ci`, klik **Create**.
3. Selesai — tabelnya nanti dibuat otomatis oleh migration (Bab 6), bukan manual.
   Jangan membuat tabel manual di phpMyAdmin; nanti bentrok dengan migration.

## Bab 4 — Setting `.env`

1. Salin file contoh dan buat key aplikasi:
   ```bash
   cp .env.example .env        # Windows: copy .env.example .env
   php artisan key:generate
   ```
   `APP_KEY` dipakai Laravel untuk enkripsi session/cookie. Jangan dibagikan.
2. Buka `.env` dan pastikan isinya seperti ini (sesuaikan password MySQL kamu;
   di XAMPP default `root` tanpa password):
   ```
   APP_NAME="ChizCuit Order"
   APP_URL=http://127.0.0.1:8000
   APP_TIMEZONE=Asia/Jakarta
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=chizcuit_order
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. **Jangan pernah commit `.env` ke Git** — file ini sudah ada di `.gitignore`.
   Yang dibagikan ke teman adalah `.env.example`.

## Bab 5 — Penjelasan Tiap File

### 5.1 Migrasi (`database/migrations/`)
- `000001_create_users_table.php`: tabel `users` standar Laravel + kolom
  `phone` dan `role` enum `pelanggan/admin`.
- `000002_create_menus_table.php`: `category, name, description, price`
  (integer rupiah), `is_available` (stok), `is_recommended`, `image` nullable.
- `000003_create_orders_table.php`: `code` unik (`CZ-1001`), `user_id` FK,
  `customer_name, phone, type` (Pickup/Delivery), `time_slot`,
  `delivery_day` (0 hari ini / 1 besok), `courier` nullable, `address` nullable,
  `payment_method` (QRIS/Transfer/Bayar di kasir), `status` enum 6 nilai,
  `cancel_reason` nullable, `subtotal, tax, delivery_fee, total` integer.
- `000004_create_order_items_table.php`: `order_id` FK cascade (hapus order ->
  item ikut terhapus), `menu_id` FK, plus **snapshot** `menu_name` dan `price`
  supaya struk lama tidak berubah kalau admin mengubah menu.
- Urutan file penting: tabel `users` dan `menus` harus dibuat sebelum `orders`
  dan `order_items` karena ada foreign key.

### 5.2 Model (`app/Models/`)
- `User`: `isAdmin()`, relasi `orders()`. Password di-cast `hashed`.
- `Menu`: `scopeAvailable()` dan `scopeRecommended()` supaya controller bisa
  menulis `Menu::available()->recommended()->get()`.
- `Order`: konstanta `STATUSES`, `TAX_RATE = 0.10`, `DELIVERY_FEES`
  (Grab 12000, Gojek 11000), `typeLabel()`, `canBeCancelled()`,
  `nextStatus()`, `deliveryFeeFor()`, `progressStep()` (0–3 untuk progress bar).
- `OrderItem`: `lineTotal()` = harga x jumlah.

### 5.3 Controller
- `AuthController`: login (cek `Auth::attempt`, regenerate session, admin ->
  dashboard / pelanggan -> menu), register (validasi + `Hash::make`), logout.
- `MenuController`: `home()` (landing + rekomendasi) dan `index()` (cari `q`,
  filter `category`).
- `CartController`: keranjang di **session** (`[menu_id => qty]`). Harga selalu
  dibaca dari database, bukan dari form.
- `CheckoutController`: bagian paling penting. Validasi lengkap, cek toko buka
  untuk slot "Sekarang", tolak slot jam yang sudah lewat, cek stok, hitung
  total di server, simpan dalam `DB::transaction`, buat kode `CZ-` berikutnya.
- `OrderController`: halaman sukses, riwayat (tab aktif/riwayat), detail +
  lacak, batalkan (alasan wajib, hanya Baru/Diproses).
- `Admin/DashboardController`: 4 angka statistik + 5 pesanan terbaru.
- `Admin/OrderController`: daftar + filter status, ubah status, batalkan.
- `Admin/MenuController`: CRUD menu + `toggleStock()`.
- `Admin/ReportController`: laporan bulanan (hanya status Selesai), tampilan
  print, dan export CSV.

### 5.4 Route (`routes/web.php`)
Dikelompokkan: publik, keranjang, pelanggan (`auth`), admin (`auth` + `admin`,
prefix `/admin`, nama `admin.*`). Nama route dipakai di Blade lewat `route()`,
jadi kalau URL berubah, view tidak perlu diubah.

### 5.5 View (`resources/views/`)
- `layouts/app.blade.php`: kerangka + CSS prototipe (font Quicksand & Cookie,
  pink `#e98fb4`, kuning `#f3c96b`, krem `#f7f6f1`, coklat `#4a2f27`).
  Semua halaman memakai `@extends('layouts.app')` + `@section('content')`.
- `admin/layout.blade.php`: layout admin (menu Dashboard/Pesanan/Menu/Laporan).
- `home/index.blade.php`: info outlet, jam buka, pilih Pickup/Delivery, rekomendasi.
- `menus/index.blade.php`: pencarian, filter kategori, kartu menu + tombol tambah.
- `cart/index.blade.php`: isi keranjang + form checkout (dipakai juga oleh
  `CheckoutController@show` dengan variabel `$checkout = true`).
- `orders/success.blade.php`, `orders/index.blade.php`, `orders/show.blade.php`:
  kode order, riwayat 2 tab, progress 4 langkah, form batal.
- `admin/*`: dashboard, daftar pesanan, kelola menu + form, laporan + print.
- Aturan Blade: tampilkan data dengan `{{ }}` (otomatis di-escape, aman dari XSS),
  form selalu pakai `@csrf`, tampilkan error dengan `@error`, isi lama dengan `old()`.

### 5.6 Konfigurasi & helper
- `config/chizcuit.php`: semua angka toko di satu tempat. Ubah ongkir/pajak/jam
  buka di sini, jangan mengobrak-abrik controller.
- `app/Helpers/helpers.php`: `rupiah(42000)` -> `Rp42.000`, `is_shop_open()`,
  `shop_status_label()`. Didaftarkan di `composer.json` bagian `autoload.files`
  (jalankan `composer dump-autoload` kalau helper tidak ditemukan).

## Bab 6 — Migrate + Seed

```bash
php artisan migrate --seed
```
Perintah ini menjalankan migration (membuat 4+ tabel) lalu seeder:
- 2 user: `pelanggan@chizcuit.com` / `pelanggan123` (Aulia) dan
  `admin@chizcuit.com` / `admin123` (Admin ChizCuit).
- 26 menu: 13 rasa x 2 kategori (ChizCuit Rp42.000, Bogel Rp18.000).
  Mochi Filling stok habis. Rekomendasi: Choco Chrunchy (keduanya) + Double Cheese.
- 4 pesanan contoh: CZ-0997 (Aulia, Pickup, QRIS, Selesai, Rp92.400),
  CZ-0998 (Aulia, Delivery Gojek, Transfer, Selesai, Rp90.200),
  CZ-1001 (Budi, Delivery Gojek, QRIS, Diproses, Rp103.400),
  CZ-1002 (Sinta, Pickup, Bayar di kasir, Baru, Rp59.400).

Mengulang dari nol:
```bash
php artisan migrate:fresh --seed   # HATI-HATI: menghapus semua data
```
Cek isi tabel lewat phpMyAdmin kalau ragu.

## Bab 7 — Menjalankan Aplikasi

```bash
php artisan serve
# Buka http://127.0.0.1:8000
```
Biarkan terminal ini tetap berjalan selama memakai aplikasi. Kalau port 8000
dipakai aplikasi lain: `php artisan serve --port=8001`.
Pastikan MySQL di XAMPP/Laragon tetap menyala — kalau dimatikan, aplikasi error
koneksi database.

## Bab 8 — Cara Menguji Alur Pelanggan dan Admin

### 8.1 Alur pelanggan (15 menit)
1. Buka `/`, pilih **Pesan Antar**, lalu cari "Matcha" di menu.
2. Tambah 2x ChizCuit Matcha ke keranjang, buka keranjang, cek subtotal
   Rp84.000 + pajak Rp8.400.
3. Klik Checkout — kamu akan diminta login. Daftar akun baru atau login
   `pelanggan@chizcuit.com` / `pelanggan123`.
4. Isi nama/HP, pilih slot "Sekarang" (pastikan jam 10.00–18.00, kalau di luar
   jam itu pilih slot besok), kurir Gojek, alamat, bayar QRIS, klik Buat pesanan.
5. Harus muncul halaman sukses dengan kode `CZ-1003` dan total Rp103.400.
6. Buka Pesanan Saya -> detail -> progress masih langkah 1 (Baru).
   Coba batalkan dengan alasan — status jadi Dibatalkan dan masuk tab Riwayat.
7. Uji validasi: checkout tanpa alamat (Delivery) harus ditolak; tambah menu
   Mochi Filling harus gagal karena stok habis.

### 8.2 Alur admin
1. Login `admin@chizcuit.com` / `admin123` -> langsung ke Dashboard.
   Cek angkanya cocok dengan data seed (total 4 pesanan, 1 baru, dst).
2. Buka Pesanan -> buka CZ-1002 (Sinta, Baru) -> ubah status menjadi Diproses,
   lalu tombol cepat "→ Siap diambil", lalu "→ Selesai".
3. Buka Menu -> ubah harga ChizCuit Matcha, toggle Mochi Filling menjadi
   Tersedia, tambah menu baru, hapus satu menu.
4. Buka Laporan -> pilih bulan berjalan -> cek total pendapatan
   (pesanan Selesai saja yang dihitung). Klik Cetak (PDF) dan Export CSV,
   buka file CSV di Excel.

## Bab 9 — Menambah Midtrans QRIS Nanti (Opsional, v1 Manual)

Di v1 ini pembayaran QRIS/Transfer **dicatat manual**: pelanggan memilih metode,
admin mengonfirmasi pembayaran di luar sistem (cek mutasi / bukti transfer).
Itu disengaja supaya v1 bisa selesai tanpa akun payment gateway.

Kalau mau pembayaran online beneran di v2:
1. Daftar di midtrans.com (mode Sandbox dulu), dapatkan Server Key & Client Key.
2. `composer require midtrans/midtrans-php`, simpan key di `.env`
   (`MIDTRANS_SERVER_KEY=...`, `MIDTRANS_IS_PRODUCTION=false`).
3. Di `CheckoutController@store`, setelah order dibuat, panggil
   `Snap::getSnapToken(...)` dengan `order_id = $order->code` dan
   `gross_amount = $order->total`, lalu tampilkan Snap.js di halaman sukses.
4. Buat route webhook `POST /midtrans/callback` untuk mengubah status
   pembayaran saat Midtrans memberi tahu pembayaran berhasil. Jangan percaya
   status dari browser — hanya dari webhook + verifikasi signature Midtrans.
5. Simpan status pembayaran di kolom baru (`payment_status`) lewat migration
   baru, jangan mengubah migration lama yang sudah jalan.

## Bab 10 — Troubleshooting Umum + Checklist Tugas

| Gejala | Penyebab paling mungkin | Perbaikan |
|---|---|---|
| `php` tidak dikenal | PHP belum masuk PATH | Tambahkan `C:\xampp\php` ke PATH / pakai terminal Laragon |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL belum nyala / DB belum dibuat | Nyalakan MySQL di XAMPP, buat DB `chizcuit_order` |
| `Access denied for user 'root'` | Password di `.env` salah | Samakan `DB_PASSWORD` dengan password MySQL kamu |
| `No application encryption key` | Belum `key:generate` | `php artisan key:generate` |
| `Target class [X] does not exist` | Autoload belum diperbarui | `composer dump-autoload` |
| `419 Page Expired` | Token CSRF kedaluwarsa | Refresh halaman, pastikan form memakai `@csrf` |
| `403 Halaman ini hanya untuk admin` | Login sebagai pelanggan | Login akun admin (lihat Bab 6) |
| Harga di keranjang aneh | Harga diubah admin setelah pesan | Wajar: struk lama memakai snapshot harga saat pesan |
| Order baru kodenya CZ-1003 | Benar | Kode dihitung dari `id` terakhir; seed berhenti di CZ-1002 |
| View tidak berubah setelah edit | Cache Blade | `php artisan view:clear` dan `php artisan config:clear` |

### Checklist sebelum dikumpulkan
- [ ] `php artisan migrate:fresh --seed` berhasil tanpa error.
- [ ] Login pelanggan dan admin (akun demo) berhasil.
- [ ] Pesan 1 order Pickup dan 1 order Delivery sampai halaman sukses.
- [ ] Status pesanan bisa diubah admin sampai Selesai.
- [ ] Menu bisa ditambah, harga diubah, stok di-toggle, menu dihapus.
- [ ] Laporan bulan berjalan menampilkan total yang benar; PDF dan CSV terbuka.
- [ ] `.env` tidak ikut ter-commit (cek `.gitignore`).
- [ ] Screenshot alur pelanggan + admin dilampirkan di laporan tugas.
