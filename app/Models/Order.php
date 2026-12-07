<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Alur status sesuai prototipe.
    public const STATUSES = ['Baru', 'Diproses', 'Siap diambil', 'Dikirim', 'Selesai', 'Dibatalkan'];

    public const TAX_RATE = 0.10; // pajak 10%

    // Ongkir delivery; Pickup = 0 (lihat deliveryFeeFor()).
    public const DELIVERY_FEES = ['Grab' => 12000, 'Gojek' => 11000];

    protected $fillable = [
        'code', 'user_id', 'customer_name', 'phone', 'type', 'time_slot',
        'delivery_day', 'courier', 'address', 'payment_method', 'status',
        'cancel_reason', 'subtotal', 'tax', 'delivery_fee', 'total',
    ];

    protected function casts(): array
    {
        return [
            'delivery_day' => 'integer',
            'subtotal' => 'integer',
            'tax' => 'integer',
            'delivery_fee' => 'integer',
            'total' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Label tipe untuk tampilan: Pickup -> "Ambil di Outlet". */
    public function typeLabel(): string
    {
        return $this->type === 'Pickup' ? 'Ambil di Outlet' : 'Pesan Antar';
    }

    /** Status sudah selesai / dibatalkan (tidak bisa diubah lagi). */
    public function isFinished(): bool
    {
        return in_array($this->status, ['Selesai', 'Dibatalkan'], true);
    }

    /** Pelanggan hanya boleh membatalkan pesanan yang masih Baru/Diproses. */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['Baru', 'Diproses'], true);
    }

    /**
     * Status berikutnya yang wajar. Admin tetap boleh memilih manual di form,
     * tapi tombol "Lanjut" di dashboard memakai ini.
     */
    public function nextStatus(): ?string
    {
        return match ($this->status) {
            'Baru' => 'Diproses',
            'Diproses' => $this->type === 'Pickup' ? 'Siap diambil' : 'Dikirim',
            'Siap diambil', 'Dikirim' => 'Selesai',
            default => null,
        };
    }

    /** Ongkir berdasarkan kurir; 0 untuk Pickup. */
    public static function deliveryFeeFor(string $type, ?string $courier): int
    {
        if ($type !== 'Delivery' || ! $courier) {
            return 0;
        }

        return self::DELIVERY_FEES[$courier] ?? 0;
    }

    /** Posisi pesanan di progress bar 4 langkah (0-3). */
    public function progressStep(): int
    {
        return match ($this->status) {
            'Baru' => 0,
            'Diproses' => 1,
            'Siap diambil', 'Dikirim' => 2,
            'Selesai' => 3,
            default => 0,
        };
    }
}
