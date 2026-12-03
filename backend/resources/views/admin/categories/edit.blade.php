@extends('admin.layouts.app')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')


<div class="page-heading">
    <h1>Edit Kategori</h1>
    <p class="description">
        Perbarui informasi kategori pembelajaran QUIZIN.
    </p>
</div>

<div class="card category-form-card">

    <div class="panel-heading">
        <div>
            <h2>Informasi Kategori</h2>
            <p>Ubah data kategori sesuai kebutuhan.</p>
        </div>
    </div>

    <form method="POST"
          action="{{ route('admin.categories.update', $category->id) }}">
        @csrf
        @method('PUT')

        {{-- Nama kategori --}}
        <div class="form-group">
            <label for="name">
                Nama Kategori <span class="required">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-input"
                value="{{ old('name', $category->name) }}"
                maxlength="100"
                required
            >

            @error('name')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Slug --}}
        <div class="form-group">
            <label for="slug">
                Slug <span class="required">*</span>
            </label>

            <input
                type="text"
                id="slug"
                name="slug"
                class="form-input"
                value="{{ old('slug', $category->slug) }}"
                maxlength="120"
                required
            >

            <small class="form-help">
                Slug harus unik. Hindari mengganti slug kategori
                yang sudah digunakan aplikasi atau API.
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
            >{{ old('description', $category->description) }}</textarea>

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
                value="{{ old('sort_order', $category->sort_order) }}"
                min="0"
                required
            >

            @error('sort_order')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label for="is_active">
                Status Kategori <span class="required">*</span>
            </label>

            <select
                id="is_active"
                name="is_active"
                class="form-input"
                required
            >
                <option value="1"
                    {{ (string) old('is_active', $category->is_active) === '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0"
                    {{ (string) old('is_active', $category->is_active) === '0' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>

            @error('is_active')
                <small class="form-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="form-actions">
            <a href="{{ route('admin.categories.index') }}"
               class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

@endsection
