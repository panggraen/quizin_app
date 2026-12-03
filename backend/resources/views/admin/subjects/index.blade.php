@extends('admin.layouts.app')

@section('title', 'Manajemen Bidang')
@section('page_title', 'Manajemen Bidang')

@section('content')

    {{-- JUDUL HALAMAN --}}
    <div class="page-heading">
        <h1>Manajemen Bidang</h1>

        <p class="description">
            Kelola bidang pembelajaran berdasarkan kategori
            yang tersedia pada aplikasi QUIZIN.
        </p>
    </div>

    {{-- RINGKASAN BIDANG --}}
    <div class="summary">
        <div>
            <span>Total Bidang Ditampilkan</span>

            <div>
                <strong>{{ $subjects->count() }}</strong>
            </div>
        </div>

        <span>Data bidang pembelajaran QUIZIN</span>
    </div>

    {{-- DAFTAR BIDANG --}}
    <div class="card category-card">

        <div class="card-header">
            <div>
                <h2>Daftar Bidang</h2>

                <p>
                    Informasi bidang beserta kategori induknya.
                </p>
            </div>

           <div class="category-header-actions">
    <span class="tag">
        {{ $subjects->count() }} Bidang
    </span>

    <a href="{{ route('admin.subjects.create') }}"
       class="btn-primary">
        + Tambah Bidang
    </a>
</div>
        </div>

        {{-- FILTER KATEGORI --}}
        <div class="subject-filter-section">

            <form method="GET"
                  action="{{ route('admin.subjects.index') }}"
                  class="subject-filter-form">

                <div class="form-group">
                    <label for="category_id">Filter Kategori</label>

                    <select
                        id="category_id"
                        name="category_id"
                        class="form-input"
                    >
                        <option value="">Semua Kategori</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.subjects.index') }}"
                   class="btn-secondary">
                    Reset
                </a>

            </form>

        </div>

        {{-- TABEL BIDANG --}}
        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Bidang</th>
                        <th>Kategori</th>
                        <th>Slug</th>
                        <th>Urutan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($subjects as $subject)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="category-name">
                                    {{ $subject->name }}
                                </span>
                            </td>

                            <td>{{ $subject->category_name }}</td>

                            <td>
                                <span class="slug">
                                    {{ $subject->slug }}
                                </span>
                            </td>

                            <td>{{ $subject->sort_order }}</td>

                            <td>
                                <span class="status {{ $subject->is_active ? 'active' : 'inactive' }}">
                                    {{ $subject->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada bidang untuk kategori yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>

@endsection
