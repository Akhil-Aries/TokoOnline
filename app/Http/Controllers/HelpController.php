<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| HELP CONTROLLER
|--------------------------------------------------------------------------
| Controller ini menangani halaman Bantuan/Panduan aplikasi.
|   - Menampilkan panduan penggunaan toko online
|   - Berisi langkah-langkah: tambah produk, beli, hapus, riwayat
|--------------------------------------------------------------------------
*/

class HelpController extends Controller
{
    /**
     * MENAMPILKAN HALAMAN BANTUAN
     * ============================
     * Method ini dipanggil oleh route GET /help.
     * Fungsinya:
     *   1. Mengambil data user yang sedang login
     *   2. Mengirim data tersebut ke view 'help'
     */
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // KIRIM DATA KE VIEW
        return view('help', compact('user'));
    }
}