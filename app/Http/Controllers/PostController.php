<?php

// Mendefinisikan namespace controller untuk aplikasi Laravel
namespace App\Http\Controllers;

// Mengimpor form request untuk validasi saat membuat data post baru
use App\Http\Requests\StorePostRequest;
// Mengimpor form request untuk validasi saat memperbarui data post
use App\Http\Requests\UpdatePostRequest;
// Mengimpor model Post
use App\Models\Post;
// Mengimpor tipe kembalian RedirectResponse untuk pengalihan halaman
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk menangani permintaan HTTP
use Illuminate\Http\Request;
// Mengimpor kelas Inertia untuk merender komponen halaman frontend
use Inertia\Inertia;
// Mengimpor tipe kembalian Response dari Inertia
use Inertia\Response;

// Mendefinisikan kelas PostController untuk operasi CRUD data post
class PostController extends Controller
{
    // Method untuk menampilkan halaman daftar post
    public function index(Request \$request): Response
    {
        // Memanggil helper privat untuk merender halaman indeks tanpa post terpilih
        return $this->renderIndex($request);
    }

    // Helper privat untuk memproses filter, paginasi, dan merender halaman indeks post
    private function renderIndex(Request $request, ?Post $selectedPost = null): Response
    {
        // Memvalidasi parameter query pencarian, kolom pengurutan, dan arah pengurutan
        $filters =$request->validate([
            // Parameter pencarian opsional berupa string maksimal 100 karakter
            'search' => ['nullable', 'string', 'max:100'],
            // Kolom pengurutan opsional yang hanya boleh bernilai title, created_at, atau updated_at
            'sort' => ['nullable', 'in:title,created_at,updated_at'],
            // Arah pengurutan opsional yang hanya boleh bernilai asc atau desc
            'direction' => ['nullable', 'in:asc,desc'],
        ]);

        // Mengambil data post milik user dengan filter pencarian, pengurutan, dan paginasi 10 item per halaman
        $posts =$request->user()->posts()
            // Menerapkan filter pencarian pada kolom title atau content jika parameter search diisi
            ->when($filters['search'] ?? null, fn ($query, $search) =>$query->where(
                fn ($query) =>$query->where('title', 'like', "%{$search}\%")->orWhere('content', 'like', "\%{$search}%")
            ))
            // Mengurutkan hasil berdasarkan kolom dan arah yang dipilih (atau default-nya)
            ->orderBy($filters['sort'] ?? 'created_at',$filters['direction'] ?? 'desc')
            // Membagi hasil menjadi 10 data per halaman
            ->paginate(10)
            // Mempertahankan query string pada link paginasi
            ->withQueryString();

        // Merender halaman Inertia 'Posts/Index' beserta daftar post, filter aktif, dan post terpilih
        return Inertia::render('Posts/Index', [
            // Data post hasil filter dan paginasi
            'posts' => \$posts,
            // Nilai filter aktif dengan nilai default jika kosong
            'filters' => ['search' => \$filters['search'] ?? '', 'sort' => $filters['sort'] ?? 'created_at', 'direction' =>$filters['direction'] ?? 'desc'],
            // Data post yang sedang dipilih (opsional, digunakan pada tampilan detail/show)
            'selectedPost' => \$selectedPost,
        ]);
    }

    // Method untuk menampilkan halaman indeks dengan satu post tertentu sebagai post terpilih
    public function show(Request $request, int$post): Response
    {
        // Mencari post milik user berdasarkan ID atau melempar 404 jika tidak ditemukan
        \$selectedPost = $request->user()->posts()->findOrFail($post);

        // Merender tampilan indeks sambil menyertakan post yang dipilih
        return \$this->renderIndex($request,$selectedPost);
    }

    // Method untuk menyimpan data post baru ke database
    public function store(StorePostRequest $request): RedirectResponse { // Membuat record post baru yang terhubung dengan user yang sedang login menggunakan data tervalidasi $
