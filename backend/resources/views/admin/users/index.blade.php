<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Manajemen Pengguna | QUIZIN</title>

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

        .user-name { font-weight: bold; color: var(--navy); }
        .muted { color: var(--muted); }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: bold;
        }

        .status.admin { background: #E6EEFC; color: #2459A6; }
        .status.user { background: #F0F3F9; color: #536587; }
        .status.verified { background: #E0F8EB; color: #228455; }
        .status.unverified { background: #FDE8E8; color: #C63B3B; }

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
        .button:disabled { opacity: .5; cursor: not-allowed; }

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
        .field select {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 12px;
            font: inherit;
        }

        .field-hint {
            display: block;
            margin-top: 6px;
            color: var(--muted);
            font-size: 12px;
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

        .pagination { padding: 18px 24px; }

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
    <x-admin.sidebar active="users" />

    <div class="main">
        <header class="topbar">
            <strong>Manajemen Pengguna</strong>
            <span>👤 {{ auth('web')->user()->name }}</span>
        </header>

        <main class="content">
            <div class="page-heading">
                <h1>Manajemen Pengguna</h1>
                <p class="description">
                    Kelola akun, role, dan status verifikasi pengguna QUIZIN.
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
                            <h2>{{ $editingUser ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h2>
                            <p>Isi data akun pengguna di bawah ini.</p>
                        </div>
                    </div>

                    <form method="POST"
                          action="{{ $editingUser
                              ? route('admin.users.update', $editingUser->id)
                              : route('admin.users.store') }}">
                        @csrf
                        @if ($editingUser)
                            @method('PUT')
                        @endif

                        <div class="form-grid">
                            <div class="field">
                                <label for="name">Nama</label>
                                <input id="name"
                                       name="name"
                                       type="text"
                                       maxlength="255"
                                       value="{{ old('name', $editingUser->name ?? '') }}"
                                       required>
                                @error('name')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="email">Email</label>
                                <input id="email"
                                       name="email"
                                       type="email"
                                       maxlength="255"
                                       value="{{ old('email', $editingUser->email ?? '') }}"
                                       required>
                                @error('email')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="password">
                                    {{ $editingUser ? 'Password baru' : 'Password' }}
                                </label>
                                <input id="password"
                                       name="password"
                                       type="password"
                                       minlength="8"
                                       autocomplete="new-password"
                                       {{ $editingUser ? '' : 'required' }}>
                                @if ($editingUser)
                                    <span class="field-hint">
                                        Kosongkan jika tidak ingin mengganti password.
                                    </span>
                                @endif
                                @error('password')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="password_confirmation">Konfirmasi password</label>
                                <input id="password_confirmation"
                                       name="password_confirmation"
                                       type="password"
                                       minlength="8"
                                       autocomplete="new-password"
                                       {{ $editingUser ? '' : 'required' }}>
                            </div>

                            <div class="field">
                                <label for="role">Role</label>
                                <select id="role" name="role" required>
                                    <option value="user"
                                        @selected(old('role', $editingUser->role ?? 'user') === 'user')>
                                        Pengguna
                                    </option>
                                    <option value="admin"
                                        @selected(old('role', $editingUser->role ?? 'user') === 'admin')>
                                        Admin
                                    </option>
                                </select>
                                @error('role')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <input type="hidden" name="email_verified" value="0">
                        <label class="checkbox-field">
                            <input type="checkbox"
                                   name="email_verified"
                                   value="1"
                                   @checked((bool) old(
                                       'email_verified',
                                       isset($editingUser) && $editingUser->email_verified_at
                                   ))>
                            Email sudah terverifikasi
                        </label>
                        @error('email_verified')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        <button class="button" type="submit">
                            {{ $editingUser ? 'Simpan Perubahan' : 'Tambah Pengguna' }}
                        </button>
                        <a class="button secondary" href="{{ route('admin.users.index') }}">
                            Batal
                        </a>
                    </form>
                </section>
            @endif

            <div class="summary">
                <span>Total pengguna terdaftar</span>
                <strong>{{ $users->total() }}</strong>
            </div>

            <section class="card">
                <div class="card-header">
                    <div>
                        <h2>Daftar Pengguna</h2>
                        <p>Akun yang tersimpan pada database QUIZIN.</p>
                    </div>
                    <a class="button" href="{{ route('admin.users.create') }}">
                        Tambah Pengguna
                    </a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Verifikasi</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td class="user-name">{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="status {{ $user->role === 'admin' ? 'admin' : 'user' }}">
                                            {{ $user->role === 'admin' ? 'Admin' : 'Pengguna' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status {{ $user->email_verified_at ? 'verified' : 'unverified' }}">
                                            {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum' }}
                                        </span>
                                    </td>
                                    <td class="muted">
                                        {{ \Illuminate\Support\Carbon::parse($user->created_at)->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a class="button secondary"
                                               href="{{ route('admin.users.edit', $user->id) }}">
                                                Edit
                                            </a>
                                            @if ((int) auth('web')->id() === (int) $user->id)
                                                <button class="button danger" type="button" disabled>
                                                    Akun aktif
                                                </button>
                                            @else
                                                <form method="POST"
                                                      action="{{ route('admin.users.destroy', $user->id) }}"
                                                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="button danger" type="submit">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty">
                                        Belum ada pengguna.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="pagination">{{ $users->links() }}</div>
                @endif
            </section>
        </main>
    </div>
</div>
</body>
</html>