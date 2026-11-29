<?php

// Mendefinisikan namespace controller untuk aplikasi Laravel
namespace App\Http\Controllers;

// Mengimpor form request untuk validasi saat membuat data ebook baru
use App\Http\Requests\StoreEbookRequest;
// Mengimpor form request untuk validasi saat memperbarui data ebook
use App\Http\Requests\UpdateEbookRequest;
// Mengimpor model Ebook
use App\Models\Ebook;
// Mengimpor tipe kembalian RedirectResponse untuk pengalihan halaman
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk menangani permintaan HTTP
use Illuminate\Http\Request;
// Mengimpor kelas Inertia untuk merender komponen halaman frontend
use Inertia\Inertia;
// Mengimpor tipe kembalian Response dari Inertia
use Inertia\Response;

// Mendefinisikan kelas EbookController untuk operasi CRUD data ebook
class EbookController extends Controller
{
    // Method untuk menampilkan halaman daftar ebook
    public function index(Request $request): Response
    {
        // Memanggil helper privat untuk merender halaman indeks tanpa item terpilih
        return $this->renderIndex($request);
    }

    // Helper privat untuk memproses filter, paginasi, dan merender halaman indeks perpustakaan
    private function renderIndex(Request $request, ?Ebook $selectedItem = null): Response
    {
        // Memvalidasi parameter query pencarian, kolom pengurutan, dan arah pengurutan
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100'], 'sort' => ['nullable', 'in:title,created_at,updated_at'], 'direction' => ['nullable', 'in:asc,desc']]);
        // Mengambil data ebook milik user dengan filter pencarian, pengurutan, dan paginasi 10 item per halaman
        $items = $request->user()->ebooks()
            // Menerapkan filter pencarian pada kolom title, description, atau category jika parameter search ada
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%")))
            // Mengurutkan hasil dan mempertahankan query string pada tautan paginasi
            ->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')->paginate(10)->withQueryString();

        // Merender halaman Inertia 'Library/Index' beserta data modul, daftar item, filter, dan item terpilih
        return Inertia::render('Library/Index', [
            // Menandai modul aktif sebagai 'ebooks'
            'module' => 'ebooks',
            // Judul tampilan modul
            'title' => 'Ebook',
            // Data ebook hasil filter dan paginasi
            'items' => $items,
            // Nilai filter aktif dengan nilai default jika kosong
            'filters' => ['search' => $filters['search'] ?? '', 'sort' => $filters['sort'] ?? 'created_at', 'direction' => $filters['direction'] ?? 'desc'],
            // Data ebook yang sedang dipilih (opsional, digunakan pada tampilan detail/show)
            'selectedItem' => $selectedItem,
        ]);
    }

    // Method untuk menampilkan halaman indeks dengan satu ebook tertentu sebagai item terpilih
    public function show(Request $request, int $ebook): Response
    {
        // Mencari ebook milik user berdasarkan ID atau melempar 404 jika tidak ditemukan
        $selectedItem = $request->user()->ebooks()->findOrFail($ebook);

        // Merender tampilan indeks sambil menyertakan ebook yang dipilih
        return $this->renderIndex($request, $selectedItem);
    }

    // Method untuk menyimpan data ebook baru ke database
    public function store(StoreEbookRequest $request): RedirectResponse
    {
        // Membuat record ebook baru yang terhubung dengan user yang sedang login menggunakan data tervalidasi
        $request->user()->ebooks()->create($request->validated());

        // Mengalihkan kembali ke route ebooks.index dengan pesan sukses
        return redirect()->route('ebooks.index')->with('success', 'Ebook berhasil ditambahkan.');
    }

    // Method untuk memperbarui data ebook yang sudah ada
    public function update(UpdateEbookRequest $request, int $ebook): RedirectResponse
    {
        // Mencari ebook milik user berdasarkan ID lalu memperbarui datanya dengan input yang tervalidasi
        $request->user()->ebooks()->findOrFail($ebook)->update($request->validated());

        // Mengalihkan kembali ke route ebooks.index dengan pesan sukses
        return redirect()->route('ebooks.index')->with('success', 'Ebook berhasil diperbarui.');
    }

    // Method untuk menghapus data ebook tertentu
    public function destroy(Request $request, int $ebook): RedirectResponse
    {
        // Mencari ebook milik user berdasarkan ID lalu menghapusnya dari database
        $request->user()->ebooks()->findOrFail($ebook)->delete();

        // Mengalihkan kembali ke route ebooks.index dengan pesan sukses
        return redirect()->route('ebooks.index')->with('success', 'Ebook berhasil dihapus.');
    }
}
