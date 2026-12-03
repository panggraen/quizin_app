<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Manajemen Modul Kuis | QUIZIN</title>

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
        .module-title { font-weight: bold; color: var(--navy); }
        .muted { color: var(--muted); }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: bold;
        }

        .status.published { background: #E0F8EB; color: #228455; }
        .status.draft { background: #F0F3F9; color: #536587; }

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
        .field select,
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
    <x-admin.sidebar active="quiz-modules" />

    <div class="main">
        <header class="topbar">
            <strong>Manajemen Modul Kuis</strong>
            <span>👤 {{ auth('web')->user()->name }}</span>
        </header>

        <main class="content">
            <div class="page-heading">
                <h1>Manajemen Modul Kuis</h1>
                <p class="description">
                    Kelola modul kuis pada setiap materi dan pengaturan publikasinya.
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
                            <h2>{{ $editingQuizModule ? 'Edit Modul Kuis' : 'Tambah Modul Kuis' }}</h2>
                            <p>Lengkapi modul dan pilih materi terkait.</p>
                        </div>
                    </div>

                    <form method="POST"
                          action="{{ $editingQuizModule
                              ? route('admin.quiz-modules.update', $editingQuizModule->id)
                              : route('admin.quiz-modules.store') }}">
                        @csrf
                        @if ($editingQuizModule)
                            @method('PUT')
                        @endif

                        @php
                            $selectedMaterialId = old(
                                'material_id',
                                $editingQuizModule->material_id ?? ''
                            );
                            $selectedMaterial = $materials->firstWhere(
                                'id',
                                (int) $selectedMaterialId
                            );
                        @endphp
                        <input type="hidden"
                               id="subject_id"
                               name="subject_id"
                               value="{{ $selectedMaterial->subject_id ?? '' }}">

                        <div class="form-grid">
                            <div class="field">
                                <label for="material_id">Materi</label>
                                <select id="material_id" name="material_id" required>
                                    <option value="">Pilih materi</option>
                                    @foreach ($materials as $material)
                                        <option value="{{ $material->id }}"
                                            data-subject-id="{{ $material->subject_id }}"
                                            @selected((string) old(
                                                'material_id',
                                                $editingQuizModule->material_id ?? ''
                                            ) === (string) $material->id)>
                                            {{ $material->title }} ({{ $material->subject_name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('material_id')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                                @error('subject_id')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="title">Judul modul</label>
                                <input id="title"
                                       name="title"
                                       type="text"
                                       maxlength="150"
                                       value="{{ old('title', $editingQuizModule->title ?? '') }}"
                                       required>
                                @error('title')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="module_number">Nomor modul</label>
                                <input id="module_number"
                                       name="module_number"
                                       type="number"
                                       min="1"
                                       value="{{ old('module_number', $editingQuizModule->module_number ?? 1) }}"
                                       required>
                                @error('module_number')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="field">
                            <label for="description">Deskripsi (opsional)</label>
                            <textarea id="description"
                                      name="description">{{ old('description', $editingQuizModule->description ?? '') }}</textarea>
                            @error('description')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <input type="hidden" name="is_published" value="0">
                        <label class="checkbox-field">
                            <input type="checkbox"
                                   name="is_published"
                                   value="1"
                                   @checked((bool) old(
                                       'is_published',
                                       $editingQuizModule->is_published ?? false
                                   ))>
                            Publikasikan modul kuis
                        </label>
                        @error('is_published')
                            <div class="field-error">{{ $message }}</div>
                        @enderror

                        <button class="button" type="submit">
                            {{ $editingQuizModule ? 'Simpan Perubahan' : 'Tambah Modul' }}
                        </button>
                        <a class="button secondary"
                           href="{{ route('admin.quiz-modules.index') }}">
                            Batal
                        </a>
                    </form>
                </section>
            @endif

            <div class="summary">
                <span>Total modul kuis</span>
                <strong>{{ $quizModules->count() }}</strong>
            </div>

            <section class="card">
                <div class="card-header">
                    <div>
                        <h2>Daftar Modul Kuis</h2>
                        <p>Modul, materi, jumlah soal, dan status publikasi.</p>
                    </div>
                    <a class="button" href="{{ route('admin.quiz-modules.create') }}">
                        Tambah Modul
                    </a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Judul Modul</th>
                                <th>Materi</th>
                                <th>Nomor</th>
                                <th>Jumlah Soal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($quizModules as $quizModule)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="module-title">{{ $quizModule->title }}</td>
                                    <td>
                                        {{ $quizModule->material_title }}<br>
                                        <!-- <span class="muted">
                                            {{ $quizModule->subject_name }} · {{ $quizModule->material_title }}
                                        </span> -->
                                    </td>
                                    <td>{{ $quizModule->module_number }}</td>
                                    <td>{{ $quizModule->questions_count }}</td>
                                    <td>
                                        @if ($quizModule->is_published)
                                            <span class="status published">Terpublikasi</span>
                                            @if ($quizModule->published_at)
                                                <br>
                                                <small class="muted">
                                                    {{ \Illuminate\Support\Carbon::parse($quizModule->published_at)->format('d/m/Y H:i') }}
                                                </small>
                                            @endif
                                        @else
                                            <span class="status draft">Draft</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a class="button secondary"
                                               href="{{ route('admin.quiz-modules.edit', $quizModule->id) }}">
                                                Edit
                                            </a>
                                            <form method="POST"
                                                  action="{{ route('admin.quiz-modules.destroy', $quizModule->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus modul kuis ini?')">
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
                                    <td colspan="7" class="empty">
                                        Belum ada modul kuis.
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
<script>
    const materialSelect = document.getElementById('material_id');
    const subjectIdInput = document.getElementById('subject_id');

    function syncSubjectId() {
        const selectedOption = materialSelect.options[materialSelect.selectedIndex];
        subjectIdInput.value = selectedOption.dataset.subjectId || '';
    }

    materialSelect.addEventListener('change', syncSubjectId);
    syncSubjectId();
</script>
</body>
</html>
