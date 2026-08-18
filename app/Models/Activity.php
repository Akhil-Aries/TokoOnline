<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
|--------------------------------------------------------------------------
| MODEL ACTIVITY
|--------------------------------------------------------------------------
| Model ini mewakili tabel `activities` di database.
| Tabel ini berfungsi sebagai LOG AKTIVITAS (activity log) —
| menyimpan riwayat setiap tindakan penting yang dilakukan pengguna,
| seperti login, logout, registrasi, update profil, dan ganti password.
|
| Struktur tabel (kolom):
|   - id           : primary key
|   - user_id      : foreign key ke tabel users (siapa yang beraktivitas)
|   - type         : jenis aktivitas (login, logout, register, dll)
|   - description  : deskripsi teks aktivitas
|   - metadata     : data tambahan dalam format JSON (opsional)
|   - ip_address   : alamat IP pengguna
|   - user_agent   : info browser/perangkat pengguna
|   - created_at   : waktu aktivitas terjadi
|   - updated_at   : waktu record terakhir diubah
|--------------------------------------------------------------------------
*/

class Activity extends Model
{
    // $fillable = daftar kolom yang BOLEH diisi massal (mass assignment)
    // melalui Activity::create([...]). Kolom di luar daftar ini
    // akan ditolak otomatis demi keamanan.
    protected $fillable = [
        'user_id', 'type', 'description', 'metadata', 'ip_address', 'user_agent',
    ];

    // $casts = konversi tipe data otomatis saat kolom diakses.
    // Kolom 'metadata' disimpan sebagai JSON di database,
    // tetapi otomatis menjadi array PHP saat diakses:
    //   $activity->metadata['browser']  -> bisa diakses seperti array
    protected $casts = [
        'metadata' => 'array',
    ];

    /**
     * RELASI: AKTIVITAS MILIK SATU USER (MANY-TO-ONE / BELONGS TO)
     * ============================================================
     * Setiap record aktivitas pasti dimiliki oleh SATU user.
     *
     * Cara pakai:
     *   $activity->user   -> objek User pemilik aktivitas ini
     *   $activity->user->name -> nama user yang melakukan aktivitas
     *
     * Ini kebalikan dari relasi User::activities() (one-to-many).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}