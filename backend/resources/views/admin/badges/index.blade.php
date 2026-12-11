<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Manajemen Badge | QUIZIN</title>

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

        .brand small {
            display: block;
            margin-top: 7px;
            color: #BDD0EA;
        }

        .nav-item {
            display: block;
            padding: 13px 16px;
            margin: 3px 0;
            color: #E1E8F5;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
        }

        .nav-item.active {
            background: var(--blue);
            color: white;
            font-weight: bold;
        }

        .nav-item.disabled { opacity: .65; }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid #ffffff30;
            padding-top: 15px;
        }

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

        .topbar strong { color: var(--navy); }

        .content {
            padding: 24px;
            max-width: 1650px;
            margin: 0 auto;
        }

        .page-heading { margin-bottom: 25px; }

        h1 {
            color: var(--navy);
            font-size: 26px;
            margin: 0 0 10px;
        }

        .description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }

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
        }

        .card-header {
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .card-header h2 {
            margin: 0 0 6px;
            font-size: 17px;
            color: var(--navy);
        }

        .card-header p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            background: #F0F3F9;
            text-align: left;
            padding: 17px;
            color: #364767;
        }

        td {
            padding: 16px 17px;
            border-bottom: 1px solid var(--border);
        }

        tr:last-child td { border-bottom: none; }
        .badge-name { font-weight: bold; color: var(--navy); }
        .slug { color: var(--muted); font-family: monospace; }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: bold;
        }

        .status.active { background: #E0F8EB; color: #228455; }
        .status.inactive { background: #FDE8E8; color: #C63B3B; }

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

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions form { margin: 0; }

        .alert {
            margin-bottom: 18px;
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 14px;
        }

        .alert.success { background: #E0F8EB; color: #176B42; }
        .alert.error { background: #FDE8E8; color: #9F2525; }

        .form-card { margin-bottom: 22px; padding: 24px; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .field { margin-bottom: 16px; }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: #364767;
            font-size: 13px;
            font-weight: bold;
        }

        .field input,
        .field textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 12px;
            font: inherit;
        }

        .field textarea { min-height: 90px; resize: vertical; }

        .field-hint {
            display: block;
            margin-top: 6px;
            color: var(--muted);
            font-size: 12px;
        }

        .icon-preview {
            display: block;
            width: 72px;
            height: 72px;
            margin-top: 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            object-fit: cover;
        }

        .icon-thumbnail {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            object-fit: cover;
        }

        .field-error {
            margin-top: 5px;
            color: #C63B3B;
            font-size: 12px;
        }

        .checkbox-field {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 18px;
            color: #364767;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: var(--muted);
        }

        @media(max-width: 700px) {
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
    <x-admin.sidebar active="badges" />

    <div class="main">
        <header class="topbar">
            <strong>Manajemen Badge</strong>
            <span>👤 {{ auth('web')->user()->name }}</span>
        </header>

        <main class="content">
            <div class="page-heading">
                <h1>Manajemen Badge</h1>
                <p class="description">
                    Atur badge dan jumlah modul yang harus diselesaikan untuk mendapatkannya.
                </p>
            </div>

            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif

            @if ($showForm)
                <section class="card form-card">
                    <div class="card-header" style="padding: 0 0 20px;">
                        <div>
                            <h2>{{ $editingBadge ? 'Edit Badge' : 'Tambah Badge' }}</h2>
                            <p>Lengkapi informasi badge di bawah ini.</p>
                        </div>
                    </div>

                    <form method="POST"
                          enctype="multipart/form-data"
                          action="{{ $editingBadge
                              ? route('admin.badges.update', $editingBadge->id)
                              : route('admin.badges.store') }}">
                        @csrf
                        @if ($editingBadge)
                            @method('PUT')
                        @endif

                        <div class="form-grid">
                            <div class="field">
                                <label for="name">Nama badge</label>
                                <input id="name"
                                       name="name"
                                       type="text"
                                       maxlength="100"
                                       value="{{ old('name', $editingBadge->name ?? '') }}"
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
                                       value="{{ old('slug', $editingBadge->slug ?? '') }}"
                                       required>
                                @error('slug')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="required_modules">Syarat modul selesai</label>
                                <input id="required_modules"
                                       name="required_modules"
                                       type="number"
                                       min="0"
                                       value="{{ old('required_modules', $editingBadge->required_modules ?? 0) }}"
                                       required>
                                @error('required_modules')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="icon_file">Gambar badge</label>
                                <input id="icon_file"
                                       name="icon_file"
                                       type="file"
                                       accept="image/jpeg,image/png,image/gif,image/webp">
                                <span class="field-hint">
                                    Format JPG, PNG, GIF, atau WebP. Maksimal 2 MB.
                                </span>
                                @if ($editingBadge?->icon_path)
                                    <img class="icon-preview"
                                         src="{{ asset('storage/' . $editingBadge->icon_path) }}"
                                         alt="Ikon {{ $editingBadge->name }}">
                                    <span class="field-hint">
                                        Pilih gambar baru untuk mengganti ikon saat ini.
                                    </span>
                                @endif
                                @error('icon_file')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="field">
                            <label for="description">Deskripsi</label>
                            <textarea id="description"
                                      name="description">{{ old('description', $editingBadge->description ?? '') }}</textarea>
                            @error('description')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <input type="hidden" name="is_active" value="0">
                        <label class="checkbox-field">
                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   @checked((bool) old(
                                       'is_active',
                                       $editingBadge->is_active ?? true
                                   ))>
                            Badge aktif dan dapat diperoleh
                        </label>
                        @error('is_active')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        <button class="button" type="submit">
                            {{ $editingBadge ? 'Simpan Perubahan' : 'Tambah Badge' }}
                        </button>
                        <a class="button secondary" href="{{ route('admin.badges.index') }}">
                            Batal
                        </a>
                    </form>
                </section>
            @endif

            <div class="summary">
                <span>Total badge terdaftar</span>
                <strong>{{ $badges->count() }}</strong>
            </div>

            <section class="card">
                <div class="card-header">
                    <div>
                        <h2>Daftar Badge</h2>
                        <p>Badge dan progres kepemilikannya oleh pengguna.</p>
                    </div>
                    <a class="button" href="{{ route('admin.badges.create') }}">
                        Tambah Badge
                    </a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Ikon</th>
                                <th>Nama Badge</th>
                                <th>Slug</th>
                                <th>Syarat Modul</th>
                                <th>Dimiliki Pengguna</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($badges as $badge)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($badge->icon_path)
                                            <img class="icon-thumbnail"
                                                 src="{{ asset('storage/' . $badge->icon_path) }}"
                                                 alt="Ikon {{ $badge->name }}">
                                        @else
                                            <span class="muted">—</span>
                                        @endif
                                    </td>
                                    <td class="badge-name">{{ $badge->name }}</td>
                                    <td class="slug">{{ $badge->slug }}</td>
                                    <td>{{ $badge->required_modules }} modul</td>
                                    <td>{{ $badge->owners_count }}</td>
                                    <td>
                                        @if ($badge->is_active)
                                            <span class="status active">Aktif</span>
                                        @else
                                            <span class="status inactive">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a class="button secondary"
                                               href="{{ route('admin.badges.edit', $badge->id) }}">
                                                Edit
                                            </a>
                                            <form method="POST"
                                                  action="{{ route('admin.badges.destroy', $badge->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus badge ini?')">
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
                                    <td colspan="8" class="empty">
                                        Belum ada badge.
                                    </td>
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
