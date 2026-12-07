<?php

// Helper global (dimuat lewat composer.json -> autoload -> files).

if (! function_exists('rupiah')) {
    /** Format angka menjadi "Rp42.000". */
    function rupiah(int|float $amount): string
    {
        return 'Rp'.number_format((int) $amount, 0, ',', '.');
    }
}

if (! function_exists('is_shop_open')) {
    /** True kalau sekarang masih dalam jam buka 10.00-18.00. */
    function is_shop_open(?\DateTimeInterface $now = null): bool
    {
        // Jam toko selalu dihitung dalam WIB (Asia/Jakarta), bukan UTC server.
        $now ??= \Carbon\Carbon::now('Asia/Jakarta');
        $hour = (int) $now->format('H');

        return $hour >= config('chizcuit.open_hour') && $hour < config('chizcuit.close_hour');
    }
}

if (! function_exists('shop_status_label')) {
    /** Label status toko persis seperti prototipe: "Buka · Tutup 18.00" / "Tutup Segera - 18:00" / "Tutup · Buka pukul 10.00" / "Tutup · Buka besok pukul 10.00". */
    function shop_status_label(?\DateTimeInterface $now = null): string
    {
        $now ??= \Carbon\Carbon::now('Asia/Jakarta');
        $hour = (int) $now->format('H');
        $minute = (int) $now->format('i');
        $clock = $hour + $minute / 60;
        $open = config('chizcuit.open_hour');
        $close = config('chizcuit.close_hour');

        if ($clock >= $open && $clock < $close) {
            return $clock >= $close - 0.5 ? 'Tutup Segera - 18:00' : 'Buka · Tutup 18.00';
        }

        return $clock < $open ? 'Tutup · Buka pukul 10.00' : 'Tutup · Buka besok pukul 10.00';
    }
}

if (! function_exists('is_shop_closing_soon')) {
    /** True kalau toko buka tapi kurang dari 30 menit lagi tutup (prototipe: soon()). */
    function is_shop_closing_soon(?\DateTimeInterface $now = null): bool
    {
        $now ??= \Carbon\Carbon::now('Asia/Jakarta');
        $hour = (int) $now->format('H');
        $minute = (int) $now->format('i');

        return is_shop_open($now) && ($hour + $minute / 60) >= config('chizcuit.close_hour') - 0.5;
    }
}

if (! function_exists('shop_status_class')) {
    /** Class CSS status toko persis prototipe: open / soon / shut. */
    function shop_status_class(?\DateTimeInterface $now = null): string
    {
        $now ??= \Carbon\Carbon::now('Asia/Jakarta');
        if (! is_shop_open($now)) return 'shut';
        return is_shop_closing_soon($now) ? 'soon' : 'open';
    }
}

if (! function_exists('slot_delivery_day')) {
    /**
     * Hitung delivery_day otomatis dari jam yang dipilih (WIB).
     * 0 = hari ini (slot "Sekarang" atau slot yang masih di masa depan hari ini),
     * 1 = besok (sekarang sudah >= 18.00, toko tutup, jadi slot itu untuk besok).
     * Tidak ada lagi pilihan hari dari pengguna — nilai ini dihitung server.
     */
    function slot_delivery_day(string $slot, ?\DateTimeInterface $now = null): int
    {
        $now ??= \Carbon\Carbon::now('Asia/Jakarta');
        if ($slot === 'Sekarang') return 0;

        return (int) $now->format('H') >= config('chizcuit.close_hour') ? 1 : 0;
    }
}

if (! function_exists('is_slot_passed')) {
    /**
     * True kalau slot jam sudah lewat dan tidak bisa lagi dipilih.
     * "Sekarang" lewat kalau toko tutup. Slot 10.00-11.00 lewat kalau
     * jam akhirnya (11) sudah <= jam sekarang. Kalau sekarang sudah
     * >= 18.00, slot-slot itu untuk besok, jadi tidak ada yang lewat.
     */
    function is_slot_passed(string $slot, ?\DateTimeInterface $now = null): bool
    {
        $now ??= \Carbon\Carbon::now('Asia/Jakarta');
        $hour = (int) $now->format('H');

        if ($slot === 'Sekarang') return ! is_shop_open($now);
        if ($hour >= config('chizcuit.close_hour')) return false;

        $end = (int) explode('.', explode('-', $slot)[1])[0];

        return $end <= $hour;
    }
}

if (! function_exists('default_time_slot')) {
    /** Jam default bila pengguna belum memilih: "Sekarang" saat toko buka, slot pertama saat toko tutup. */
    function default_time_slot(?\DateTimeInterface $now = null): string
    {
        $now ??= \Carbon\Carbon::now('Asia/Jakarta');

        return is_shop_open($now) ? 'Sekarang' : (config('chizcuit.time_slots')[1] ?? '10.00-11.00');
    }
}

if (! function_exists('time_label')) {
    /** Label jam: "Diambil Sekarang" / "Diantar pukul 10.00-11.00". Tanpa awalan hari — jam saja. */
    function time_label(?string $mode, ?string $slot, int $day = 0): string
    {
        $slot = $slot ?: 'Sekarang';

        return $slot === 'Sekarang'
            ? ($mode === 'Delivery' ? 'Diantar Sekarang' : 'Diambil Sekarang')
            : (($mode === 'Delivery' ? 'Diantar pukul ' : 'Diambil pukul ').$slot);
    }
}

if (! function_exists('menu_image_url')) {
    /**
     * URL foto menu dari kolom image, atau null kalau tidak ada foto.
     *
     * Mendukung 3 bentuk nilai image:
     *  (a) URL penuh http(s)://... (mis. dari S3) -> kembalikan apa adanya.
     *  (b) Path upload 'menu/xxxx.jpg' (atau 'storage/menu/xxxx.jpg')
     *      -> URL dari disk yang dipakai (disk public: /storage/menu/xxxx.jpg,
     *         disk s3: URL S3). Disk diambil dari config('filesystems.default').
     *  (c) Nama file lama tanpa slash seperti 'c_matcha.jpg' (foto prototipe)
     *      -> tetap asset('images/menu/'.$image).
     */
    function menu_image_url(?string $image): ?string
    {
        if (! $image) return null;

        // (a) URL penuh — mis. dari S3.
        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        // (b) Path upload dari disk (store('menu', $disk) menghasilkan 'menu/xxxx.jpg').
        $path = ltrim($image, '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }
        if (str_contains($path, '/')) {
            return \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($path);
        }

        // (c) Nama file lama tanpa slash — foto prototipe di public/images/menu/.
        return asset('images/menu/'.$image);
    }
}

if (! function_exists('is_uploaded_menu_image')) {
    /**
     * True kalau nilai image adalah file hasil upload (path 'menu/...' di disk),
     * bukan foto prototipe (nama file tanpa slash di public/images/menu/).
     * Dipakai sebelum menghapus file lama, supaya foto prototipe tidak pernah terhapus.
     */
    function is_uploaded_menu_image(?string $image): bool
    {
        if (! $image) return false;
        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) return false;

        $path = ltrim($image, '/');
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        return str_starts_with($path, 'menu/');
    }
}

if (! function_exists('delete_uploaded_menu_image')) {
    /**
     * Hapus file upload lama dari disk yang dipakai, kalau ada.
     * Foto prototipe tidak pernah dihapus (lihat is_uploaded_menu_image()).
     * Untuk URL S3 penuh, hapus path setelah bucket bila bisa dikenali.
     */
    function delete_uploaded_menu_image(?string $image): void
    {
        if (! $image) return;

        $disk = \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'));

        if (is_uploaded_menu_image($image)) {
            $path = ltrim($image, '/');
            if (str_starts_with($path, 'storage/')) {
                $path = substr($path, strlen('storage/'));
            }
            $disk->delete($path);

            return;
        }

        // URL penuh (S3): coba hapus object dari path URL-nya.
        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            $url = (string) config('filesystems.disks.'.config('filesystems.default').'.url');
            if ($url !== '' && str_starts_with($image, rtrim($url, '/').'/')) {
                $disk->delete(substr($image, strlen(rtrim($url, '/').'/')));
            }
        }
    }
}
