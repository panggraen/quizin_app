<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. Menampilkan Daftar Bidang
    |--------------------------------------------------------------------------
    */
    public function index(Request $request): View
    {
        // Daftar kategori untuk filter
        $categories = DB::table('categories')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Ambil bidang dan nama kategori induknya
        $query = DB::table('subjects as s')
            ->join('categories as c', 's.category_id', '=', 'c.id')
            ->select(
                's.id',
                's.category_id',
                's.name',
                's.slug',
                's.description',
                's.is_active',
                's.sort_order',
                'c.name as category_name'
            );

        // Filter berdasarkan kategori
        $selectedCategory = $request->query('category_id');

        if (
            $selectedCategory !== null &&
            $selectedCategory !== ''
        ) {
            $query->where('s.category_id', $selectedCategory);
        }

        $subjects = $query
            ->orderBy('c.sort_order')
            ->orderBy('s.sort_order')
            ->orderBy('s.id')
            ->get();

        return view('admin.subjects.index', [
            'subjects' => $subjects,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Menampilkan Form Tambah Bidang
    |--------------------------------------------------------------------------
    */
    public function create(): View
    {
        $categories = DB::table('categories')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.subjects.create', [
            'categories' => $categories,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Menyimpan Bidang Baru
    |--------------------------------------------------------------------------
    */
    public function store(Request $request): RedirectResponse
    {
        // Validasi data yang dikirimkan dari form
        $data = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id'),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:120',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('subjects', 'slug')
                    ->where('category_id', $request->input('category_id')),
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

        // Jika slug kosong, buat otomatis dari nama bidang
        $slug = !empty($data['slug'])
            ? $data['slug']
            : Str::slug($data['name']);

        // Pastikan format slug valid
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

        // Slug harus unik dalam kategori yang sama
        $slugExists = DB::table('subjects')
            ->where('category_id', $data['category_id'])
            ->where('slug', $slug)
            ->exists();

        if ($slugExists) {
            return back()
                ->withErrors([
                    'slug' => 'Slug sudah digunakan oleh bidang lain dalam kategori ini.',
                ])
                ->withInput();
        }

        // Simpan bidang baru ke database
        DB::table('subjects')->insert([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Bidang berhasil ditambahkan.');
    }
}
