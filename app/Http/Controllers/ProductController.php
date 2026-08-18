<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| PRODUCT CONTROLLER
|--------------------------------------------------------------------------
| Controller ini menangani SEMUA logika terkait produk toko online:
|   - Menampilkan daftar produk di beranda toko
|   - Menambahkan produk baru (nama, harga, stok, gambar 1:1)
|   - Membeli produk (mengurangi stok)
|
| Alur umum request:
|   Route (routes/web.php) -> Controller (file ini) -> View (resources/views)
|--------------------------------------------------------------------------
*/

class ProductController extends Controller
{
    /**
     * MENAMPILKAN BERANDA TOKO ONLINE
     * ================================
     * Method ini dipanggil oleh route GET /dashboard.
     * Fungsinya:
     *   1. Mengambil data user yang sedang login
     *   2. Mengambil semua produk yang tersedia di toko
     *   3. Mengirim data tersebut ke view 'dashboard'
     */
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Ambil semua produk, urutkan dari yang terbaru
        $products = Product::latest()->get();

        // Ambil riwayat aktivitas terkait produk (10 terbaru)
        $activities = Activity::where('user_id', $user->id)
            ->whereIn('type', ['product_added', 'product_sold', 'product_out_of_stock', 'product_deleted', 'product_updated'])
            ->latest()
            ->take(15)
            ->get();

        // Statistik aktivitas
        $stats = [
            'products_added' => Activity::where('user_id', $user->id)->where('type', 'product_added')->count(),
            'products_sold'  => Activity::where('user_id', $user->id)->where('type', 'product_sold')->count(),
            'out_of_stock'   => Activity::where('user_id', $user->id)->where('type', 'product_out_of_stock')->count(),
            'products_deleted' => Activity::where('user_id', $user->id)->where('type', 'product_deleted')->count(),
            'products_updated' => Activity::where('user_id', $user->id)->where('type', 'product_updated')->count(),
        ];

        // KIRIM DATA KE VIEW
        return view('dashboard', compact('user', 'products', 'activities', 'stats'));
    }

    /**
     * MENCATAT AKTIVITAS TERKAIT PRODUK (PRIVATE METHOD)
     * ===================================================
     * Method ini mencatat setiap perubahan produk ke tabel `activities`.
     *
     * Jenis aktivitas:
     *   - product_added       -> produk baru ditambahkan
     *   - product_sold        -> produk berhasil dibeli
     *   - product_out_of_stock-> stok produk menjadi habis
     *   - product_deleted     -> produk dihapus dari toko
     */
    private function logProductActivity(string $type, string $description, array $metadata = []): void
    {
        Activity::create([
            'user_id'    => Auth::id(),
            'type'       => $type,
            'description'=> $description,
            'metadata'   => $metadata,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * MENAMBAHKAN PRODUK BARU
     * ========================
     * Method ini dipanggil oleh route POST /products.
     * Alur kerjanya:
     *   1. Validasi data dari form (nama, harga, stok, gambar opsional)
     *   2. Simpan gambar ke storage/products (jika ada)
     *   3. Simpan produk baru ke tabel `products`
     *   4. Catat aktivitas "product_added"
     *   5. Redirect kembali ke beranda dengan pesan sukses
     */
    public function store(Request $request)
    {
        // VALIDASI DATA
        $validated = $request->validate([
            // Nama produk wajib diisi, string, maksimal 255 karakter
            'name' => ['required', 'string', 'max:255'],

            // Harga wajib diisi, harus angka, minimal 0
            'price' => ['required', 'numeric', 'min:0'],

            // Stok wajib diisi, harus angka bulat, minimal 0
            'stock' => ['required', 'integer', 'min:0'],

            // Gambar opsional: hanya jpg/jpeg/png/webp, maks 2MB
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // PROSES UPLOAD GAMBAR (JIKA ADA)
        $imagePath = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // SIMPAN PRODUK BARU
        $product = Product::create([
            'user_id' => Auth::id(),
            'name'    => $validated['name'],
            'price'   => $validated['price'],
            'stock'   => $validated['stock'],
            'image'   => $imagePath,
        ]);

        // CATAT AKTIVITAS: PRODUK DITAMBAHKAN
        $this->logProductActivity('product_added', 'Produk "' . $product->name . '" ditambahkan ke toko.', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
        ]);

        // REDIRECT KE BERANDA DENGAN PESAN SUKSES
        return redirect()->route('dashboard')
            ->with('success', 'Produk "' . $validated['name'] . '" berhasil ditambahkan ke toko!');
    }

    /**
     * MEMBELI PRODUK
     * ===============
     * Method ini dipanggil oleh route POST /products/{product}/buy.
     * Alur kerjanya:
     *   1. Cari produk berdasarkan ID
     *   2. Periksa apakah stok masih tersedia
     *   3. Jika stok habis -> kembali dengan pesan error
     *   4. Jika stok ada -> kurangi stok sebanyak 1
     *   5. Catat aktivitas "product_sold" dan "product_out_of_stock" jika stok habis
     *   6. Redirect kembali dengan pesan sukses
     */
    public function buy(Product $product)
    {
        // PERIKSA KETERSEDIAAN STOK
        if ($product->stock <= 0) {
            return redirect()->route('dashboard')
                ->with('error', 'Maaf, stok "' . $product->name . '" sedang habis.');
        }

        // AMBIL NAMA & HARGA SEBELUM DECREMENT
        $productName = $product->name;
        $productPrice = $product->formatted_price;

        // KURANGI STOK SEBANYAK 1
        $product->decrement('stock');
        $product->refresh(); // Muat ulang data terbaru (termasuk stok baru)

        // CATAT AKTIVITAS: PRODUK TERJUAL
        $this->logProductActivity('product_sold', 'Produk "' . $productName . '" terjual seharga ' . $productPrice . '.', [
            'product_id' => $product->id,
            'product_name' => $productName,
            'price' => $product->price,
        ]);

        // JIKA STOK MENJADI HABIS SETELAH PEMBELIAN
        if ($product->stock <= 0) {
            $this->logProductActivity('product_out_of_stock', 'Stok produk "' . $productName . '" habis!', [
                'product_id' => $product->id,
                'product_name' => $productName,
            ]);
        }

        // REDIRECT DENGAN PESAN SUKSES
        return redirect()->route('dashboard')
            ->with('success', 'Anda berhasil membeli "' . $productName . '" seharga ' . $productPrice . '!');
    }

    /**
     * MENAMPILKAN HALAMAN RIWAYAT AKTIVITAS PRODUK
     * =============================================
     * Method ini dipanggil oleh route GET /activities.
     * Fungsinya:
     *   1. Mengambil semua aktivitas terkait produk milik user
     *   2. Mendukung filter berdasarkan jenis aktivitas (type)
     *   3. Mendukung pengurutan (terbaru / terlama)
     *   4. Mengirim data ke view 'activities'
     *
     * Query parameters:
     *   ?type=product_added|product_sold|product_out_of_stock|product_deleted|semua
     *   ?sort=terbaru|terlama
     */
    public function activities(Request $request)
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Ambil parameter filter & sort dari URL (default: semua + terbaru)
        $type = $request->query('type', 'semua');
        $sort = $request->query('sort', 'terbaru');

        // Daftar jenis aktivitas yang valid
        $validTypes = ['product_added', 'product_sold', 'product_out_of_stock', 'product_deleted', 'product_updated'];

        // Mulai query aktivitas milik user (hanya terkait produk)
        $query = Activity::where('user_id', $user->id)
            ->whereIn('type', $validTypes);

        // FILTER BERDASARKAN JENIS AKTIVITAS
        if ($type !== 'semua' && in_array($type, $validTypes)) {
            $query->where('type', $type);
        }

        // PENGURUTAN BERDASARKAN PILIHAN
        if ($sort === 'terlama') {
            $query->oldest();  // Urutkan dari yang terlama
        } else {
            $query->latest();  // Urutkan dari yang terbaru (default)
        }

        // Ambil data aktivitas
        $activities = $query->get();

        // Hitung jumlah per jenis untuk badge filter
        $counts = [
            'semua' => Activity::where('user_id', $user->id)->whereIn('type', $validTypes)->count(),
            'product_added' => Activity::where('user_id', $user->id)->where('type', 'product_added')->count(),
            'product_sold' => Activity::where('user_id', $user->id)->where('type', 'product_sold')->count(),
            'product_out_of_stock' => Activity::where('user_id', $user->id)->where('type', 'product_out_of_stock')->count(),
            'product_deleted' => Activity::where('user_id', $user->id)->where('type', 'product_deleted')->count(),
            'product_updated' => Activity::where('user_id', $user->id)->where('type', 'product_updated')->count(),
        ];

        // KIRIM DATA KE VIEW
        return view('activities', compact('user', 'activities', 'type', 'sort', 'counts'));
    }
    /**
     * MENGEDIT / MEMPERBARUI PRODUK
     * =============================
     * Method ini dipanggil oleh route PUT /products/{product}.
     * Alur kerjanya:
     *   1. Validasi data dari form (nama, harga, stok, gambar opsional)
     *   2. Jika ada gambar baru -> hapus gambar lama, simpan gambar baru
     *   3. Perbarui data produk
     *   4. Catat aktivitas "product_updated"
     *   5. Redirect kembali ke beranda dengan pesan sukses
     */
    public function update(Request $request, Product $product)
    {
        // Validasi data dari form edit
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // SIMPAN NAMA LAMA SEBELUM DIUPDATE (untuk aktivitas)
        $oldName = $product->name;

        // PROSES UPLOAD GAMBAR BARU (JIKA ADA)
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Hapus gambar lama jika ada
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }
            // Simpan gambar baru
            $validated['image'] = $request->file('image')->store('products', 'public');
        } else {
            // Pertahankan gambar lama jika tidak upload gambar baru
            $validated['image'] = $product->image;
        }

        // PERBARUI DATA PRODUK
        $product->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $validated['image'],
        ]);

        // CATAT AKTIVITAS: PRODUK DIUPDATE
        $this->logProductActivity('product_updated', 'Produk "' . $oldName . '" diperbarui menjadi "' . $product->name . '".', [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'old_name' => $oldName,
            'price' => $product->price,
            'stock' => $product->stock,
        ]);

        // REDIRECT DENGAN PESAN SUKSES
        return redirect()->route('dashboard')
            ->with('success', 'Produk "' . $product->name . '" berhasil diperbarui!');
    }

    /**
     * MENGHAPUS PRODUK
     * =================
     * Method ini dipanggil oleh route DELETE /products/{product}.
     * Alur kerjanya:
     *   1. Simpan nama produk sebelum dihapus
     *   2. Hapus produk dari database
     *   3. Catat aktivitas "product_deleted"
     *   4. Redirect kembali dengan pesan sukses
     */
    public function destroy(Product $product)
    {
        // SIMPAN NAMA SEBELUM DIHAPUS
        $productName = $product->name;

        // HAPUS GAMBAR DARI STORAGE (JIKA ADA)
        if ($product->image && \Storage::disk('public')->exists($product->image)) {
            \Storage::disk('public')->delete($product->image);
        }

        // HAPUS PRODUK
        $product->delete();

        // CATAT AKTIVITAS: PRODUK DIHAPUS
        $this->logProductActivity('product_deleted', 'Produk "' . $productName . '" dihapus dari toko.', [
            'product_name' => $productName,
        ]);

        // REDIRECT DENGAN PESAN SUKSES
        return redirect()->route('dashboard')
            ->with('success', 'Produk "' . $productName . '" berhasil dihapus dari toko.');
    }
}
