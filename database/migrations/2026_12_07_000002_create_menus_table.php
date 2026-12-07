<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            // Kategori: "ChizCuit" (Rp42.000) atau "Bogel ChizCuit" (Rp18.000).
            $table->string('category');
            $table->string('name'); // contoh: "ChizCuit Matcha"
            $table->text('description')->nullable();
            $table->unsignedInteger('price'); // rupiah, tanpa koma/desimal
            // is_available = false berarti "Stok habis" (mis. Mochi Filling).
            $table->boolean('is_available')->default(true);
            $table->boolean('is_recommended')->default(false);
            $table->string('image')->nullable(); // path di storage/public, boleh kosong
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
