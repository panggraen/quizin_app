
@extends('admin.layouts.app')

@section('title', 'Manajemen Kategori')
@section('page_title', 'Manajemen Kategori')

@section('content')

    {{-- JUDUL HALAMAN --}}
    <div class="page-heading">
        <h1>Manajemen Kategori</h1>

        <p class="description">
            Kelola kategori pembelajaran yang tersedia
            pada aplikasi QUIZIN.
        </p>
    </div>

    {{-- PESAN BERHASIL --}}
    @if (session('success'))
        <div class="category-alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN GAGAL --}}
    @if (session('error'))
        <div class="category-alert-error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- RINGKASAN KATEGORI --}}
    <div class="summary">
        <div>
            <span>Total Kategori</span>

            <div>
                <strong>{{ $categories->count() }}</strong>
            </div>
        </div>

        <span>Data kategori QUIZIN</span>
    </div>

    {{-- TABEL KATEGORI --}}
    <div class="card category-card">

        <div class="card-header">
            <div>
                <h2>Daftar Kategori</h2>

                <p>
                    Informasi kategori pembelajaran
                    yang tersimpan di database.
                </p>
            </div>

            <div class="category-header-actions">
                <span class="tag">
                    {{ $categories->count() }} Kategori
                </span>

                <a
                    href="{{ route('admin.categories.create') }}"
                    class="btn-primary"
                >
                    + Tambah Kategori
                </a>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Bidang</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="category-name">
                                    {{ $category->name }}
                                </span>
                            </td>

                            <td>
                                <span class="slug">
                                    {{ $category->slug }}
                                </span>
                            </td>

                            <td>
                                {{ $category->subjects_count ?? 0 }}
                            </td>

                            <td>{{ $category->sort_order }}</td>

                            <td>
                                <span class="status {{ $category->is_active ? 'active' : 'inactive' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>

                            <td>
                                <div class="category-row-actions">

                                    {{-- TOMBOL EDIT --}}
                                    <a
                                        href="{{ route('admin.categories.edit', $category->id) }}"
                                        class="btn-secondary"
                                    >
                                        Edit
                                    </a>

                                    {{-- TOMBOL HAPUS --}}
                                    <form
                                        method="POST"
                                        action="{{ route('admin.categories.destroy', $category->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini? Tindakan ini tidak dapat dibatalkan.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-danger"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada kategori pembelajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection
