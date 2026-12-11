<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Karakter | QUIZIN</title>
    <style>
        :root {
            --navy: #0C2054;
            --blue: #3473D4;
            --background: #F3F6FB;
            --text: #15254B;
            --muted: #748198;
            --border: #E6EBF3;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
        }
        .layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #0C2054, #102B5B);
            color: white;
            padding: 28px 14px;
            display: flex;
            flex-direction: column;
        }
        .brand {
            padding: 0 14px 25px;
            border-bottom: 1px solid #ffffff28;
            margin-bottom: 22px;
        }
        .brand strong { font-size: 26px; letter-spacing: 1px; }
        .brand small { display: block; margin-top: 7px; color: #BDD0EA; }
        .nav-item {
            display: block;
            padding: 13px 16px;
            margin: 3px 0;
            color: #E1E8F5;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
        }
        .nav-item.active { background: var(--blue); color: white; font-weight: bold; }
        .sidebar-footer { margin-top: auto; border-top: 1px solid #ffffff30; padding-top: 15px; }
        .logout {
            background: transparent;
            border: none;
            padding: 12px 16px;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }
        .main { flex: 1; min-width: 0; }
        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar strong, h1, .card-header h2 { color: var(--navy); }
        .content { padding: 24px; max-width: 1650px; margin: 0 auto; }
        .page-heading { margin-bottom: 25px; }
        h1 { font-size: 26px; margin: 0 0 10px; }
        .description { color: var(--muted); font-size: 14px; line-height: 1.6; margin: 0; }
        .summary {
            background: #E6EEFC;
            border-radius: 13px;
            padding: 20px 24px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .summary strong { color: var(--navy); font-size: 29px; }
        .summary span { color: #536587; font-size: 13px; }
        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 5px 18px #12275509;
            overflow: hidden;
            margin-bottom: 22px;
        }
        .card-header {
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .card-header h2 { margin: 0 0 6px; font-size: 17px; }
        .card-header p { margin: 0; color: var(--muted); font-size: 12px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background: #F0F3F9; text-align: left; padding: 17px; color: #364767; }
        td { padding: 16px 17px; border-bottom: 1px solid var(--border); }
        tr:last-child td { border-bottom: none; }
        .character-name { font-weight: bold; color: var(--navy); }
        .slug { color: var(--muted); font-family: monospace; }
        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }
        .status.active { background: #E0F8EB; color: #228455; }
        .status.inactive { background: #FDE8E8; color: #C63B3B; }
        .status.default { background: #E6EEFC; color: #244F9A; }
        .button {
            display: inline-block;
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            background: var(--blue);
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }
        .button.secondary { background: #E8EDF5; color: var(--text); }
        .button.danger { background: #C63B3B; }
        .actions { display: flex; align-items: center; gap: 8px; }
        .actions form { margin: 0; }
        .alert { margin-bottom: 18px; padding: 13px 16px; border-radius: 9px; font-size: 14px; }
        .alert.success { background: #E0F8EB; color: #176B42; }
        .alert.error { background: #FDE8E8; color: #9F2525; }
        .alert ul { margin: 8px 0 0; padding-left: 20px; }
        .form-card { padding: 24px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .field { margin-bottom: 16px; }
        .field label {
            display: block;
            margin-bottom: 7px;
            color: #364767;
            font-size: 13px;
            font-weight: bold;
        }
        .field input, .field textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 12px;
            font: inherit;
        }
        .field textarea { min-height: 90px; resize: vertical; }
        .field-hint { display: block; margin-top: 6px; color: var(--muted); font-size: 12px; }
        .image-preview {
            display: block;
            width: 76px;
            height: 76px;
            margin-top: 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            object-fit: cover;
        }
        .image-thumbnail { width: 48px; height: 48px; border-radius: 10px; object-fit: cover; }
        .field-error { margin-top: 5px; color: #C63B3B; font-size: 12px; }
        .checkbox-field {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 18px;
            color: #364767;
            font-size: 13px;
        }
        .checkbox-field input { width: auto; }
        .empty { text-align: center; padding: 30px; color: var(--muted); }
        @media(max-width: 800px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; }
            .content { padding: 16px; }
            .topbar { padding: 0 16px; }
            .form-grid { grid-template-columns: 1fr; gap: 0; }
            .card-header { align-items: flex-start; }
            .actions { flex-direction: column; align-items: stretch; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}">
</head>
<body>
<div class="layout">
    <x-admin.sidebar active="characters" />

    <div class="main">
        <header class="topbar">
            <strong>Manajemen Karakter</strong>
            <span>👤 {{ auth('web')->user()->name }}</span>
        </header>

        <main class="content">
            <div class="page-heading">
                <h1>Manajemen Karakter</h1>
                <p class="description">
                    Atur gambar, harga koin, publikasi, dan karakter awal pengguna.
                </p>
            </div>

            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert error">
                    Periksa kembali data karakter:
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($showForm)
                <section class="card form-card">
                    <div class="card-header" style="padding: 0 0 20px;">
                        <div>
                            <h2>{{ $editingCharacter ? 'Edit Karakter' : 'Tambah Karakter' }}</h2>
                            <p>Lengkapi informasi karakter di bawah ini.</p>
                        </div>
                    </div>

                    <form method="POST"
                          enctype="multipart/form-data"
                          action="{{ $editingCharacter
                              ? route('admin.characters.update', $editingCharacter->id)
                              : route('admin.characters.store') }}">
                        @csrf
                        @if ($editingCharacter)
                            @method('PUT')
                        @endif

                        <div class="form-grid">
                            <div class="field">
                                <label for="name">Nama karakter</label>
                                <input id="name"
                                       name="name"
                                       type="text"
                                       maxlength="100"
                                       value="{{ old('name', $editingCharacter->name ?? '') }}"
                                       required>
                                @error('name')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="slug">Slug</label>
                                <input id="slug"
                                       name="slug"
                                       type="text"
                                       maxlength="120"
                                       value="{{ old('slug', $editingCharacter->slug ?? '') }}"
                                       required>
                                @error('slug')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="price_coins">Harga (koin)</label>
                                <input id="price_coins"
                                       name="price_coins"
                                       type="number"
                                       min="0"
                                       value="{{ old('price_coins', $editingCharacter->price_coins ?? 0) }}"
                                       required>
                                @error('price_coins')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="sort_order">Urutan tampil</label>
                                <input id="sort_order"
                                       name="sort_order"
                                       type="number"
                                       min="0"
                                       value="{{ old('sort_order', $editingCharacter->sort_order ?? 0) }}"
                                       required>
                                @error('sort_order')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="image_file">Gambar karakter</label>
                                <input id="image_file"
                                       name="image_file"
                                       type="file"
                                       accept="image/jpeg,image/png,image/gif,image/webp"
                                       @required(!$editingCharacter)>
                                <span class="field-hint">
                                    Format JPG, PNG, GIF, atau WebP. Maksimal 2 MB.
                                </span>
                                @if ($editingCharacter?->image_path)
                                    <img class="image-preview"
                                         src="{{ asset('storage/' . $editingCharacter->image_path) }}"
                                         alt="Gambar {{ $editingCharacter->name }}">
                                    <span class="field-hint">
                                        Pilih gambar baru untuk mengganti gambar saat ini.
                                    </span>
                                @endif
                                @error('image_file')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="description">Deskripsi</label>
                                <textarea id="description"
                                          name="description">{{ old('description', $editingCharacter->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <input type="hidden" name="is_default" value="0">
                        <label class="checkbox-field">
                            <input type="checkbox"
                                   name="is_default"
                                   value="1"
                                   @checked((bool) old(
                                       'is_default',
                                       $editingCharacter->is_default ?? false
                                   ))>
                            Jadikan karakter default untuk pengguna baru
                        </label>
                        @error('is_default')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        <input type="hidden" name="is_published" value="0">
                        <label class="checkbox-field">
                            <input type="checkbox"
                                   name="is_published"
                                   value="1"
                                   @checked((bool) old(
                                       'is_published',
                                       $editingCharacter->is_published ?? false
                                   ))>
                            Karakter dipublikasikan di aplikasi
                        </label>
                        @error('is_published')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        <button class="button" type="submit">
                            {{ $editingCharacter ? 'Simpan Perubahan' : 'Tambah Karakter' }}
                        </button>
                        <a class="button secondary" href="{{ route('admin.characters.index') }}">
                            Batal
                        </a>
                    </form>
                </section>
            @endif

            <div class="summary">
                <span>Total karakter terdaftar</span>
                <strong>{{ $characters->count() }}</strong>
            </div>

            <section class="card">
                <div class="card-header">
                    <div>
                        <h2>Daftar Karakter</h2>
                        <p>Karakter pengguna, harga, dan status publikasi.</p>
                    </div>
                    <a class="button" href="{{ route('admin.characters.create') }}">
                        Tambah Karakter
                    </a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Gambar</th>
                                <th>Nama Karakter</th>
                                <th>Slug</th>
                                <th>Harga</th>
                                <th>Dimiliki / Aktif</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($characters as $character)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <img class="image-thumbnail"
                                             src="{{ asset('storage/' . $character->image_path) }}"
                                             alt="Gambar {{ $character->name }}">
                                    </td>
                                    <td class="character-name">{{ $character->name }}</td>
                                    <td class="slug">{{ $character->slug }}</td>
                                    <td>{{ number_format($character->price_coins) }} koin</td>
                                    <td>
                                        {{ $character->owners_count }} /
                                        {{ $character->active_users_count }}
                                    </td>
                                    <td>
                                        @if ($character->is_default)
                                            <span class="status default">Default</span>
                                        @endif
                                        @if ($character->is_published)
                                            <span class="status active">Dipublikasikan</span>
                                        @else
                                            <span class="status inactive">Tidak dipublikasikan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a class="button secondary"
                                               href="{{ route('admin.characters.edit', $character->id) }}">
                                                Edit
                                            </a>
                                            <form method="POST"
                                                  action="{{ route('admin.characters.destroy', $character->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus karakter ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="button danger" type="submit">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty">Belum ada karakter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</div>
</body>
</html>
