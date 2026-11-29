<?php

// Mendefinisikan namespace controller untuk aplikasi Laravel
namespace App\Http\Controllers;

// Mengimpor form request untuk validasi saat membuat data tutorial set baru
use App\Http\Requests\StoreTutorialSetRequest;
// Mengimpor form request untuk validasi saat memperbarui data tutorial set
use App\Http\Requests\UpdateTutorialSetRequest;
// Mengimpor model TutorialSet
use App\Models\TutorialSet;
// Mengimpor tipe kembalian RedirectResponse untuk pengalihan halaman
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk menangani permintaan HTTP
use Illuminate\Http\Request;
// Mengimpor kelas Inertia untuk merender komponen halaman frontend
use Inertia\Inertia;
// Mengimpor tipe kembalian Response dari Inertia
use Inertia\Response;

// Mendefinisikan kelas TutorialSetController untuk operasi CRUD data tutorial set
class TutorialSetController extends Controller
{
    // Method untuk menampilkan halaman daftar tutorial set
    public function index(Request $request): Response
    {
        // Memanggil helper privat untuk merender halaman indeks tanpa item terpilih
        return $this->renderIndex($request);
    }

    // Helper privat untuk memproses filter, paginasi, dan merender halaman indeks perpustakaan
    private function renderIndex(Request $request, ?TutorialSet $selectedItem = null): Response
    {
        // Memvalidasi parameter query pencarian, kolom pengurutan, dan arah pengurutan
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:100'], 'sort' => ['nullable', 'in:title,created_at,updated_at'], 'direction' => ['nullable', 'in:asc,desc']]);
        // Mengambil data tutorial set milik user dengan filter pencarian, pengurutan, dan paginasi 10 item per halaman
        $items = $request->user()->tutorialSets()
            // Menerapkan filter pencarian pada kolom title, description, atau category jika parameter search ada
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%")))
            // Mengurutkan hasil dan mempertahankan query string pada tautan paginasi
            ->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')->paginate(10)->withQueryString();

        // Merender halaman Inertia 'Library/Index' beserta data modul, daftar item, filter, dan item terpilih
        return Inertia::render('Library/Index', [
            // Menandai modul aktif sebagai 'tutorial-sets'
            'module' => 'tutorial-sets',
            // Judul tampilan modul
            'title' => 'Tutorial Set',
            // Data tutorial set hasil filter dan paginasi
            'items' => $items,
            // Nilai filter aktif dengan nilai default jika kosong
            'filters' => ['search' => $filters['search'] ?? '', 'sort' => $filters['sort'] ?? 'created_at', 'direction' => $filters['direction'] ?? 'desc'],
            // Data tutorial set yang sedang dipilih (opsional, digunakan pada tampilan detail/show)
            'selectedItem' => $selectedItem,
        ]);
    }

    // Method untuk menampilkan halaman indeks dengan satu tutorial set tertentu sebagai item terpilih
    public function show(Request $request, int $tutorial_set): Response
    {
        // Mencari tutorial set milik user berdasarkan ID atau melempar 404 jika tidak ditemukan
        $selectedItem = $request->user()->tutorialSets()->findOrFail($tutorial_set);

        // Merender tampilan indeks sambil menyertakan tutorial set yang dipilih
        return $this->renderIndex($request, $selectedItem);
    }

    // Method untuk menyimpan data tutorial set baru ke database
    public function store(StoreTutorialSetRequest $request): RedirectResponse
    {
        // Membuat record tutorial set baru yang terhubung dengan user yang sedang login menggunakan data tervalidasi
        $request->user()->tutorialSets()->create($request->validated());

        // Mengalihkan kembali ke route tutorial-sets.index dengan pesan sukses
        return redirect()->route('tutorial-sets.index')->with('success', 'Tutorial berhasil ditambahkan.');
    }

    // Method untuk memperbarui data tutorial set yang sudah ada
    public function update(UpdateTutorialSetRequest $request, int $tutorial_set): RedirectResponse
    {
        // Mencari tutorial set milik user berdasarkan ID lalu memperbarui datanya dengan input yang tervalidasi
        $request->user()->tutorialSets()->findOrFail($tutorial_set)->update($request->validated());

        // Mengalihkan kembali ke route tutorial-sets.index dengan pesan sukses
        return redirect()->route('tutorial-sets.index')->with('success', 'Tutorial berhasil diperbarui.');
    }

    // Method untuk menghapus data tutorial set tertentu
    public function destroy(Request $request, int $tutorial_set): RedirectResponse
    {
        // Mencari tutorial set milik user berdasarkan ID lalu menghapusnya dari database
        $request->user()->tutorialSets()->findOrFail($tutorial_set)->delete();

        // Mengalihkan kembali ke route tutorial-sets.index dengan pesan sukses
        return redirect()->route('tutorial-sets.index')->with('success', 'Tutorial berhasil dihapus.');
    }
}
