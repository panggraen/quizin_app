<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. Menampilkan Daftar Kategori
    |--------------------------------------------------------------------------
    */
    public function index(): View
    {
        $categories = DB::table('categories')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $subjectCounts = DB::table('subjects')
            ->select('category_id')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        foreach ($categories as $category) {
            $category->subjects_count =
                (int) ($subjectCounts[$category->id] ?? 0);
        }

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Menampilkan Form Tambah Kategori
    |--------------------------------------------------------------------------
    */
    public function create(): View
    {
        return view('admin.categories.create');
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Menyimpan Kategori Baru
    |--------------------------------------------------------------------------
    */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'slug' => [
                'nullable',
                'string',
                'max:120',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('categories', 'slug'),
            ],

            'description' => ['nullable', 'string'],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        // Buat slug otomatis apabila dikosongkan
        $slug = !empty($data['slug'])
            ? $data['slug']
            : Str::slug($data['name']);

        // Pastikan slug yang dihasilkan valid
        if (
            $slug === '' ||
            strlen($slug) > 120 ||
            !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)
        ) {
            return back()
                ->withErrors([
                    'slug' => 'Slug tidak valid. Gunakan huruf kecil, angka, dan tanda hubung.',
                ])
                ->withInput();
        }

        // Cegah duplikasi slug, termasuk slug otomatis
        if (
            DB::table('categories')
                ->where('slug', $slug)
                ->exists()
        ) {
            return back()
                ->withErrors([
                    'slug' => 'Slug sudah digunakan oleh kategori lain.',
                ])
                ->withInput();
        }

        DB::table('categories')->insert([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | 4. Menampilkan Form Edit Kategori
    |--------------------------------------------------------------------------
    */
    public function edit(int $id): View
    {
        $category = DB::table('categories')
            ->where('id', $id)
            ->first();

        abort_if(
            !$category,
            404,
            'Kategori tidak ditemukan.'
        );

        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 5. Menyimpan Perubahan Kategori
    |--------------------------------------------------------------------------
    */
    public function update(
        Request $request,
        int $id
    ): RedirectResponse {
        $category = DB::table('categories')
            ->where('id', $id)
            ->first();

        abort_if(
            !$category,
            404,
            'Kategori tidak ditemukan.'
        );

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'slug' => [
                'required',
                'string',
                'max:120',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('categories', 'slug')
                    ->ignore($id),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        DB::table('categories')
            ->where('id', $id)
            ->update([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'] ?? null,
                'sort_order' => $data['sort_order'],
                'is_active' => $data['is_active'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

/*
|--------------------------------------------------------------------------
| 6. Menghapus Kategori
|--------------------------------------------------------------------------
*/
public function destroy(int $id): RedirectResponse
{
    $category = DB::table('categories')
        ->where('id', $id)
        ->first();

    // Kategori tidak ditemukan
    if (!$category) {
        abort(404, 'Kategori tidak ditemukan.');
    }

    // Periksa apakah kategori masih memiliki bidang
    $hasSubjects = DB::table('subjects')
        ->where('category_id', $id)
        ->exists();

    if ($hasSubjects) {
        return redirect()
            ->route('admin.categories.index')
            ->with(
                'error',
                'Kategori tidak dapat dihapus karena masih memiliki bidang pembelajaran.'
            );
    }

    // Hapus kategori yang tidak memiliki bidang
    try {
        DB::table('categories')
            ->where('id', $id)
            ->delete();
    } catch (\Illuminate\Database\QueryException $e) {
        // Jika masih digunakan oleh tabel lain,
        // database akan menolak penghapusan.
        return redirect()
            ->route('admin.categories.index')
            ->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan oleh data lain.'
            );
    }

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Kategori berhasil dihapus.');
}

}
