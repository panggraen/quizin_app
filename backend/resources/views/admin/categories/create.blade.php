
@extends('admin.layouts.app')

@section('title', 'Tambah Kategori')

@section('page_title', 'Tambah Kategori')

@section('content')

<div class="page-heading">
    <h1>Tambah Kategori</h1>
    <p class="description">
        Tambahkan kategori pembelajaran baru pada aplikasi QUIZIN.
    </p>
</div>

<div class="card category-form-card">

    <div class="panel-heading">
        <div>
            <h2>Informasi Kategori</h2>
            <p>Lengkapi data kategori yang ingin ditambahkan.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        {{-- Nama Kategori --}}
        <div class="form-group">
            <label for="name">Nama Kategori <span class="required">*</span></label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-input"
                value="{{ old('name') }}"
                placeholder="Contoh: Bahasa Indonesia"
                maxlength="100"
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
                placeholder="Contoh: bahasa-indonesia"
                maxlength="120"
            >

            <small class="form-help">
                Opsional. Kosongkan agar dibuat otomatis dari nama kategori.
                Gunakan huruf kecil, angka, dan tanda hubung (-).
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
                placeholder="Tuliskan deskripsi singkat kategori..."
            >{{ old('description') }}</textarea>

            @error('description')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Urutan --}}
        <div class="form-group">
            <label for="sort_order">Urutan Tampilan <span class="required">*</span></label>

            <input
                type="number"
                id="sort_order"
                name="sort_order"
                class="form-input"
                value="{{ old('sort_order', 4) }}"
                min="0"
                required
            >

            <small class="form-help">
                Semakin kecil angkanya, semakin awal kategori ditampilkan.
            </small>

            @error('sort_order')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label for="is_active">Status Kategori <span class="required">*</span></label>

            <select
                id="is_active"
                name="is_active"
                class="form-input"
                required
            >
                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>

            @error('is_active')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Tombol Aksi --}}
        <div class="form-actions">
            <a
                href="{{ route('admin.categories.index') }}"
                class="btn-secondary"
            >
                Batal
            </a>

            <button type="submit" class="btn-primary">
                + Simpan Kategori
            </button>
        </div>

    </form>
</div>

@endsection
