<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // CZ-1001, CZ-1002, ...
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('phone');
            $table->enum('type', ['Pickup', 'Delivery']); // Pickup = Ambil di Outlet
            $table->string('time_slot'); // "Sekarang" atau "13.00-14.00"
            // 0 = hari ini, 1 = besok (pre-order saat toko tutup).
            $table->tinyInteger('delivery_day')->default(0);
            $table->enum('courier', ['Grab', 'Gojek'])->nullable();
            $table->text('address')->nullable(); // wajib kalau Delivery
            $table->enum('payment_method', ['QRIS', 'Transfer', 'Bayar di kasir']);
            $table->enum('status', ['Baru', 'Diproses', 'Siap diambil', 'Dikirim', 'Selesai', 'Dibatalkan'])->default('Baru');
            $table->text('cancel_reason')->nullable(); // wajib diisi saat membatalkan
            // Semua uang disimpan sebagai integer rupiah.
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('tax'); // pajak 10%
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->unsignedInteger('total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
