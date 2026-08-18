<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/*
|--------------------------------------------------------------------------
| AUTH CONTROLLER
|--------------------------------------------------------------------------
| Controller ini menangani SEMUA logika autentikasi pengguna:
|   - Registrasi akun baru
|   - Login / logout
|   - Menampilkan dashboard & profil
|   - Memperbarui profil & password
|   - Mencatat aktivitas pengguna (activity log)
|
| Alur umum request:
|   Route (routes/web.php) -> Controller (file ini) -> View (resources/views)
|--------------------------------------------------------------------------
*/

class AuthController extends Controller
{
    /**
     * MENCATAT AKTIVITAS PENGGUNA (PRIVATE METHOD)
     * =============================================
     * Method ini bersifat private, artinya hanya bisa dipanggil dari
     * dalam class ini sendiri (tidak bisa dipanggil dari luar).
     *
     * Fungsinya: menyimpan riwayat aktivitas pengguna ke tabel `activities`
     * melalui model Activity. Contoh aktivitas yang dicatat:
     *   - "register"          -> pengguna membuat akun baru
     *   - "login"             -> pengguna login
     *   - "logout"            -> pengguna logout
     *   - "profile_update"    -> pengguna mengubah profil
     *   - "password_change"   -> pengguna mengubah password
     *
     * Parameter:
     *   @param User   $user        - Pengguna yang melakukan aktivitas
     *   @param string $type        - Jenis aktivitas (login, logout, dll)
     *   @param string $description - Deskripsi singkat aktivitas
     *   @param array  $metadata    - Data tambahan opsional (default kosong)
     */
    private function logActivity(User $user, string $type, string $description, array $metadata = []): void
    {
        // Membuat record baru di tabel `activities` dengan data berikut:
        Activity::create([
            'user_id'    => $user->id,          // ID pengguna yang beraktivitas
            'type'       => $type,              // Jenis aktivitas (login, logout, dll)
            'description'=> $description,       // Deskripsi teks aktivitas
            'metadata'   => $metadata,          // Data tambahan (opsional, disimpan sebagai JSON)
            'ip_address' => request()->ip(),    // Alamat IP pengguna saat itu
            'user_agent' => request()->userAgent(), // Info browser/perangkat pengguna
        ]);
    }

    /**
     * MENAMPILKAN HALAMAN REGISTRASI
     * ==============================
     * Method ini dipanggil oleh route GET /register.
     * Fungsinya hanya mengembalikan (return) view 'auth.register',
     * yaitu file resources/views/auth/register.blade.php yang berisi
     * form pendaftaran akun baru.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * MEMPROSES REGISTRASI AKUN BARU
     * ===============================
     * Method ini dipanggil oleh route POST /register.
     * Alur kerjanya:
     *   1. Validasi data dari form (nama, email, password)
     *   2. Buat user baru di tabel `users`
     *   3. Catat aktivitas "register" ke tabel `activities`
     *   4. Login otomatis pengguna yang baru mendaftar
     *   5. Redirect ke halaman dashboard dengan pesan sukses
     */
    public function register(Request $request)
    {
        // VALIDASI DATA
        // $request->validate() akan mengembalikan data yang sudah lolos
        // validasi, atau otomatis mengarahkan kembali ke form dengan
        // daftar error jika ada data yang tidak valid.
        $credentials = $request->validate([
            // Nama wajib diisi, harus string, maksimal 255 karakter
            'name' => ['required', 'string', 'max:255'],

            // Email wajib, format email valid, maksimal 255 karakter,
            // dan HARUS UNIK di tabel users (tidak boleh ada yang sama)
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],

            // Password wajib, harus dikonfirmasi (ada field password_confirmation),
            // minimal 8 karakter, harus mengandung huruf, huruf besar/kecil,
            // angka, dan simbol — aturan keamanan password yang ketat
            'password' => ['required', 'confirmed', Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()],
        ]);

        // MEMBUAT USER BARU
        // User::create() memasukkan data ke tabel `users`.
        // Catatan: kolom password otomatis di-hash oleh model User
        // karena di model ada cast 'password' => 'hashed'.
        $user = User::create([
            'name'     => $credentials['name'],
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
        ]);

        // MENCATAT AKTIVITAS
        // Simpan riwayat bahwa user baru saja mendaftar.
        $this->logActivity($user, 'register', 'Akun baru dibuat.');

        // LOGIN OTOMATIS
        // Setelah registrasi berhasil, pengguna langsung di-login
        // tanpa perlu login manual lagi.
        Auth::login($user);

        // REDIRECT KE DASHBOARD
        // Arahkan pengguna ke halaman dashboard sambil membawa
        // pesan sukses yang akan ditampilkan di halaman tersebut.
        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->name . '!');
    }

    /**
     * MENAMPILKAN HALAMAN LOGIN
     * =========================
     * Method ini dipanggil oleh route GET /login.
     * Fungsinya mengembalikan view 'auth.login' yang berisi
     * form login (email + password).
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * MEMPROSES LOGIN
     * ===============
     * Method ini dipanggil oleh route POST /login.
     * Alur kerjanya:
     *   1. Validasi input (email & password wajib diisi)
     *   2. Coba autentikasi dengan Auth::attempt()
     *   3. Jika berhasil: regenerate sesi, catat aktivitas, redirect ke dashboard
     *   4. Jika gagal: kembali ke form login dengan pesan error
     */
    public function login(Request $request)
    {
        // VALIDASI INPUT
        // Email dan password wajib diisi. Email harus format valid.
        $credentials = $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // PROSES AUTENTIKASI
        // Auth::attempt() mencocokkan email & password dengan data di tabel users.
        //   - Jika cocok  -> mengembalikan true  dan pengguna dianggap login
        //   - Jika tidak  -> mengembalikan false
        // Parameter kedua ($request->boolean('remember')) adalah opsi "ingat saya"
        // yang membuat sesi login bertahan lebih lama via cookie.
        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            // REGENERATE SESI
            // Penting untuk keamanan: membuat ID sesi baru setelah login
            // untuk mencegah serangan "session fixation".
            $request->session()->regenerate();

            // MENCATAT AKTIVITAS LOGIN
            $user = Auth::user();
            $this->logActivity($user, 'login', 'Login berhasil.');

            // REDIRECT KE DASHBOARD
            return redirect()->route('dashboard')
                ->with('success', 'Login berhasil! Selamat datang kembali, ' . $user->name . '!');
        }

        // LOGIN GAGAL
        // Kembali ke halaman sebelumnya (form login) dengan:
        //   - withErrors()  -> menampilkan pesan error di form
        //   - onlyInput()   -> mengembalikan nilai email yang sudah diketik
        //                      agar pengguna tidak perlu mengetik ulang
        return back()
            ->withErrors([
                'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
            ])
            ->onlyInput('email');
    }

    /**
     * MEMPROSES LOGOUT
     * ================
     * Method ini dipanggil oleh route POST /logout.
     * Alur kerjanya:
     *   1. Catat aktivitas logout (jika ada user yang login)
     *   2. Logout dari sesi autentikasi
     *   3. Hapus seluruh data sesi & regenerasi token CSRF
     *   4. Redirect ke halaman login dengan pesan sukses
     */
    public function logout(Request $request)
    {
        // Ambil user yang sedang login SEBELUM logout
        // (karena setelah logout, data user tidak bisa diakses lagi)
        $user = Auth::user();

        // Catat aktivitas logout ke tabel activities
        if ($user) {
            $this->logActivity($user, 'logout', 'Logout dari aplikasi.');
        }

        // LOGOUT
        // Hapus status autentikasi pengguna dari sesi
        Auth::logout();

        // INVALIDATE SESI
        // Hapus semua data sesi (flash messages, dll) dan
        // buat token CSRF baru untuk keamanan.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // REDIRECT KE HALAMAN LOGIN
        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * MENAMPILKAN HALAMAN DASHBOARD
     * =============================
     * Method ini dipanggil oleh route GET /dashboard.
     * Fungsinya:
     *   1. Mengambil data user yang sedang login
     *   2. Memuat relasi activities milik user
     *   3. Menghitung statistik: total login & login terakhir
     *   4. Mengambil 6 aktivitas terbaru
     *   5. Mengirim semua data tersebut ke view 'dashboard'
     */
    public function dashboard()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Eager load relasi 'activities' agar query lebih efisien
        // (menghindari N+1 query saat mengakses aktivitas user)
        $user->load('activities');

        // STATISTIK LOGIN
        // Hitung berapa kali user pernah login (berdasarkan tipe 'login')
        $totalLogins = $user->activities()->where('type', 'login')->count();

        // Ambil waktu login terakhir user
        $lastLogin = $user->activities()->where('type', 'login')->latest()->value('created_at');

        // Ambil 6 aktivitas terbaru user untuk ditampilkan di dashboard
        $recentActivities = $user->activities()->latest()->take(6)->get();

        // KIRIM DATA KE VIEW
        // compact() membuat array ['user' => $user, 'totalLogins' => ..., dst]
        // yang akan tersedia sebagai variabel di file dashboard.blade.php
        return view('dashboard', compact('user', 'totalLogins', 'lastLogin', 'recentActivities'));
    }

    /**
     * MENAMPILKAN HALAMAN PROFIL
     * ==========================
     * Method ini dipanggil oleh route GET /profile.
     * Mengirim data user yang sedang login ke view 'profile'
     * agar form profil bisa diisi dengan data yang sudah ada.
     */
    public function showProfile()
    {
        return view('profile', ['user' => Auth::user()]);
    }

    /**
     * MEMPERBARUI DATA PROFIL
     * =======================
     * Method ini dipanggil oleh route PUT /profile.
     * Alur kerjanya:
     *   1. Validasi nama & email
     *   2. Pastikan email unik, TAPI boleh sama dengan email milik user sendiri
     *   3. Update data user di database
     *   4. Catat aktivitas "profile_update"
     *   5. Redirect kembali ke halaman profil dengan pesan sukses
     */
    public function updateProfile(Request $request)
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // VALIDASI DATA
        $validated = $request->validate([
            // Nama wajib diisi, string, maksimal 255 karakter
            'name' => ['required', 'string', 'max:255'],

            // Email wajib, format valid, unik di tabel users,
            // TAPI diabaikan untuk user dengan ID yang sama (dirinya sendiri).
            // Artinya: user boleh mempertahankan emailnya sendiri tanpa error "email sudah dipakai".
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        // UPDATE DATA USER
        // $user->update() hanya mengubah kolom yang ada di $validated
        // (name dan email) — kolom lain tidak tersentuh.
        $user->update($validated);

        // Catat aktivitas pembaruan profil
        $this->logActivity($user, 'profile_update', 'Profil diperbarui.');

        // Redirect kembali ke halaman profil dengan pesan sukses
        return redirect()->route('profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * MEMPERBARUI PASSWORD
     * ====================
     * Method ini dipanggil oleh route PUT /profile/password.
     * Alur kerjanya:
     *   1. Validasi: password saat ini, password baru + konfirmasi
     *   2. Verifikasi password saat ini benar (Auth::validate)
     *   3. Jika salah -> kembali dengan error
     *   4. Jika benar -> update password, catat aktivitas, redirect sukses
     */
    public function updatePassword(Request $request)
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // VALIDASI DATA
        $validated = $request->validate([
            // Password saat ini wajib diisi (untuk verifikasi identitas)
            'current_password' => ['required', 'string'],

            // Password baru wajib, harus dikonfirmasi, minimal 8 karakter,
            // mengandung huruf, huruf besar/kecil, angka, dan simbol
            'password' => ['required', 'confirmed', Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()],
        ]);

        // VERIFIKASI PASSWORD SAAT INI
        // Auth::validate() memeriksa kredensial TANPA login.
        // Ini memastikan bahwa orang yang mengganti password
        // benar-benar tahu password lama yang benar.
        if (!Auth::validate(['email' => $user->email, 'password' => $validated['current_password']])) {
            // Jika password saat ini salah, kembalikan ke form
            // dengan pesan error pada field current_password
            return back()
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])
                ->withInput();
        }

        // UPDATE PASSWORD
        // Password baru otomatis di-hash oleh model User
        // (cast 'password' => 'hashed').
        $user->update(['password' => $validated['password']]);

        // Catat aktivitas perubahan password
        $this->logActivity($user, 'password_change', 'Password akun diubah.');

        // Redirect kembali ke halaman profil dengan pesan sukses
        return redirect()->route('profile')
            ->with('success', 'Password berhasil diubah.');
    }
}