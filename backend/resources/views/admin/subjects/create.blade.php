@extends('admin.layouts.app')

@section('title', 'Tambah Bidang')
@section('page_title', 'Tambah Bidang')

@section('content')

<div class="page-heading">
    <h1>Tambah Bidang</h1>
    <p class="description">
        Tambahkan bidang pembelajaran baru ke dalam kategori QUIZIN.
    </p>
</div>

<div class="card category-form-card">

    <div class="panel-heading">
        <div>
            <h2>Informasi Bidang</h2>
            <p>Lengkapi data bidang yang ingin ditambahkan.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.subjects.store') }}">
        @csrf

        {{-- Kategori Induk --}}
        <div class="form-group">
            <label for="category_id">
                Kategori Induk <span class="required">*</span>
            </label>

            <select
                id="category_id"
                name="category_id"
                class="form-input"
                required
            >
                <option value="">Pilih Kategori</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Nama Bidang --}}
        <div class="form-group">
            <label for="name">
                Nama Bidang <span class="required">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-input"
                value="{{ old('name') }}"
                maxlength="100"
                placeholder="Contoh: Geografi"
                required
            >

            @error('name')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Slug --}}
        <div class="form-group">
            <label for="slug">Slug</label>

            <input
                type="text"
                id="slug"
                name="slug"
                class="form-input"
                value="{{ old('slug') }}"
                maxlength="120"
                placeholder="Contoh: geografi"
            >

            <small class="form-help">
                Opsional. Jika dikosongkan, slug dibuat otomatis
                dari nama bidang. Slug harus unik dalam kategori yang sama.
            </small>

            @error('slug')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Deskripsi --}}
        <div class="form-group">
            <label for="description">Deskripsi</label>

            <textarea
                id="description"
                name="description"
                class="form-input"
                rows="4"
                placeholder="Tuliskan deskripsi singkat bidang..."
            >{{ old('description') }}</textarea>

            @error('description')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Urutan --}}
        <div class="form-group">
            <label for="sort_order">
                Urutan Tampilan <span class="required">*</span>
            </label>

            <input
                type="number"
                id="sort_order"
                name="sort_order"
                class="form-input"
                value="{{ old('sort_order', 0) }}"
                min="0"
                required
            >

            <small class="form-help">
                Semakin kecil angka urutan, semakin awal bidang ditampilkan.
            </small>

            @error('sort_order')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label for="is_active">
                Status Bidang <span class="required">*</span>
            </label>

            <select
                id="is_active"
                name="is_active"
                class="form-input"
                required
            >
                <option value="1" {{ (string) old('is_active', '1') === '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0" {{ (string) old('is_active', '1') === '0' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>

            @error('is_active')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="form-actions">

            <a href="{{ route('admin.subjects.index') }}"
               class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-primary">
                + Simpan Bidang
            </button>

        </div>

    </form>

</div>

@endsection
