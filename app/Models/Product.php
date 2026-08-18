<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
|--------------------------------------------------------------------------
| MODEL PRODUCT
|--------------------------------------------------------------------------
| Model ini mewakili tabel `products` di database.
| Setiap baris di tabel products = satu produk yang dijual di toko.
|
| Struktur tabel (kolom):
|   - id         : primary key
|   - user_id    : foreign key ke tabel users (siapa yang menambahkan produk)
|   - name       : nama produk
|   - price      : harga produk (desimal 12,2)
|   - stock      : jumlah stok tersedia
|   - image      : path gambar produk (nullable / opsional)
|   - created_at : waktu produk ditambahkan
|   - updated_at : waktu produk terakhir diubah
|--------------------------------------------------------------------------
*/

class Product extends Model
{
    // $fillable = daftar kolom yang BOLEH diisi massal (mass assignment)
    protected $fillable = [
        'user_id', 'name', 'price', 'stock', 'image',
    ];

    // $casts = konversi tipe data otomatis saat kolom diakses.
    // 'price' menjadi float/desimal, 'stock' menjadi integer.
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * RELASI: PRODUK MILIK SATU USER (MANY-TO-ONE / BELONGS TO)
     * =========================================================
     * Setiap produk pasti dimiliki oleh SATU user
     * (user yang menambahkan produk tersebut ke toko).
     *
     * Cara pakai:
     *   $product->user   -> objek User pemilik produk
     *   $product->user->name -> nama user yang menambahkan produk
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * ACCESSOR: URL GAMBAR PRODUK
     * ============================
     * Mengembalikan URL lengkap gambar produk jika tersedia.
     * Jika tidak ada gambar, mengembalikan null.
     *
     * Cara pakai:
     *   $product->image_url  -> string URL gambar atau null
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /**
     * ACCESSOR: HARGA TERFORMAT
     * ==========================
     * Mengembalikan harga dalam format Rupiah yang rapi
     * tanpa desimal, tanpa spasi, contoh: "Rp25.000"
     *
     * Cara pakai:
     *   $product->formatted_price  -> "Rp25.000"
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp' . number_format((float) $this->price, 0, ',', '.');
    }
}