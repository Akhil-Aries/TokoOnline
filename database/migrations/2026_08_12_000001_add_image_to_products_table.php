<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom `image` ke tabel `products`.
     * Kolom ini menyimpan path relatif gambar produk
     * (contoh: products/abc123.jpg).
     * Nullable artinya gambar bersifat opsional.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('image')->nullable()->after('stock');
        });
    }

    /**
     * Menghapus kolom `image` saat rollback.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};