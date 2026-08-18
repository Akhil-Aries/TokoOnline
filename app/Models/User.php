<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/*
|--------------------------------------------------------------------------
| MODEL USER
|--------------------------------------------------------------------------
| Model ini mewakili tabel `users` di database.
| Setiap baris di tabel users = satu instance dari model User.
|
| Model adalah "jembatan" antara database dan kode PHP:
|   - Membaca data  : User::find(1), User::where(...)->get()
|   - Menulis data  : User::create([...]), $user->update([...])
|   - Relasi        : $user->activities (semua aktivitas milik user)
|--------------------------------------------------------------------------
*/

// #[Fillable] = daftar kolom yang BOLEH diisi massal (mass assignment)
// melalui User::create() / $user->update(). Kolom di luar daftar ini
// akan ditolak secara otomatis demi keamanan.
#[Fillable(['name', 'email', 'password'])]

// #[Hidden] = daftar kolom yang DISEMBUNYIKAN saat model diubah
// menjadi array/JSON (misalnya saat API response). Password dan
// remember_token tidak boleh bocor ke response.
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    // HasFactory  -> memungkinkan pembuatan data dummy untuk testing
    //               (User::factory()->create())
    // Notifiable  -> menyediakan fitur notifikasi Laravel
    //               (misalnya email reset password)
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * CASTS / KONVERSI TIPE DATA
     * ==========================
     * Mendefinisikan bagaimana kolom database dikonversi
     * saat diakses dari model:
     *
     *   - 'email_verified_at' => 'datetime'
     *     Kolom ini otomatis menjadi objek Carbon (tanggal/waktu)
     *     sehingga bisa dipakai seperti $user->email_verified_at->format('d M Y')
     *
     *   - 'password' => 'hashed'
     *     Setiap kali password di-set (create/update), Laravel
     *     OTOMATIS meng-hash-nya dengan bcrypt. Kita tidak perlu
     *     memanggil Hash::make() secara manual.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * RELASI: USER MEMILIKI BANYAK AKTIVITAS (ONE-TO-MANY)
     * ====================================================
     * Satu user bisa memiliki banyak record di tabel `activities`.
     *
     * Cara pakai:
     *   $user->activities        -> koleksi semua aktivitas user
     *   $user->activities()->where('type', 'login')->get() -> query lanjutan
     *
     * Relasi ini memungkinkan kita mengakses aktivitas user
     * tanpa menulis query JOIN secara manual.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    /**
     * RELASI: USER MEMILIKI BANYAK PRODUK (ONE-TO-MANY)
     * =================================================
     * Satu user bisa menambahkan banyak produk ke toko.
     *
     * Cara pakai:
     *   $user->products -> koleksi semua produk milik user
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}