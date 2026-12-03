<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Soal Kuis | QUIZIN</title>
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
        .nav-item.disabled { opacity: .65; }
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
        .topbar strong { color: var(--navy); }
        .content { padding: 24px; max-width: 1650px; margin: 0 auto; }
        .page-heading { margin-bottom: 25px; }
        h1 { color: var(--navy); font-size: 26px; margin: 0 0 10px; }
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
        }
        .card-header {
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .card-header h2 { margin: 0 0 6px; font-size: 17px; color: var(--navy); }
        .card-header p { margin: 0; color: var(--muted); font-size: 12px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background: #F0F3F9; text-align: left; padding: 17px; color: #364767; }
        td { padding: 16px 17px; border-bottom: 1px solid var(--border); vertical-align: top; }
        tr:last-child td { border-bottom: none; }
        .question-text { font-weight: bold; color: var(--navy); min-width: 220px; }
        .muted { color: var(--muted); }
        .option-list { margin: 0; padding-left: 20px; min-width: 210px; }
        .option-list li { margin: 4px 0; }
        .correct-option { color: #228455; font-weight: bold; }
        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: bold;
        }
        .status.answered { background: #FFF4D8; color: #856100; }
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
        .actions { display: flex; align-items: center; gap: 8px; }
        .actions form { margin: 0; }
        .alert { margin-bottom: 18px; padding: 13px 16px; border-radius: 9px; font-size: 14px; }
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
        .field input, .field select, .field textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 12px;
            font: inherit;
        }
        .field textarea { min-height: 100px; resize: vertical; }
        .field textarea.question-input { min-height: 135px; }
        .field-error { margin-top: 5px; color: #C63B3B; font-size: 12px; }
        .options-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .option-field {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 16px;
        }
        .option-field label { margin-bottom: 9px; }
        .correct-choice {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            color: #536587;
            font-size: 12px;
        }
        .empty { text-align: center; padding: 30px; color: var(--muted); }
        @media(max-width: 700px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; }
            .content { padding: 16px; }
            .topbar { padding: 0 16px; }
            .form-grid, .options-grid { grid-template-columns: 1fr; gap: 0; }
            .card-header { align-items: flex-start; }
            .actions { flex-direction: column; align-items: stretch; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}">
</head>

<body>
<div class="layout">
    <x-admin.sidebar active="questions" />

    <div class="main">
        <header class="topbar">
            <strong>Manajemen Soal Kuis</strong>
            <span>👤 {{ auth('web')->user()->name }}</span>
        </header>

        <main class="content">
            <div class="page-heading">
                <h1>Manajemen Soal Kuis</h1>
                <p class="description">
                    Kelola soal dan pilihan jawaban pada setiap modul kuis.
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
                            <h2>{{ $editingQuestion ? 'Edit Soal' : 'Tambah Soal' }}</h2>
                            <p>Isi soal beserta empat pilihan dan tentukan kunci jawabannya.</p>
                        </div>
                    </div>

                    @if ($editingQuestionHasAnswers)
                        <div class="alert error">
                            Soal ini sudah pernah dijawab. Riwayat dan kunci jawaban dikunci.
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ $editingQuestion
                              ? route('admin.questions.update', $editingQuestion->id)
                              : route('admin.questions.store') }}">
                        @csrf
                        @if ($editingQuestion)
                            @method('PUT')
                        @endif

                        <div class="form-grid">
                            <div class="field">
                                <label for="quiz_module_id">Modul kuis</label>
                                <select id="quiz_module_id" name="quiz_module_id" required>
                                    <option value="">Pilih modul kuis</option>
                                    @foreach ($quizModules as $quizModule)
                                        <option value="{{ $quizModule->id }}"
                                            @selected((string) old(
                                                'quiz_module_id',
                                                $editingQuestion->quiz_module_id ?? ''
                                            ) === (string) $quizModule->id)>
                                            {{$quizModule->title}}
                                        </option>
                                    @endforeach
                                </select>
                                @error('quiz_module_id')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="sort_order">Urutan soal</label>
                                <input id="sort_order"
                                       name="sort_order"
                                       type="number"
                                       min="1"
                                       value="{{ old('sort_order', $editingQuestion->sort_order ?? 1) }}"
                                       required>
                                @error('sort_order')
                                    <div class="field-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="field">
                            <label for="question_text">Pertanyaan</label>
                            <textarea id="question_text"
                                      class="question-input"
                                      name="question_text"
                                      required>{{ old('question_text', $editingQuestion->question_text ?? '') }}</textarea>
                            @error('question_text')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="explanation">Pembahasan (opsional)</label>
                            <textarea id="explanation"
                                      name="explanation">{{ old('explanation', $editingQuestion->explanation ?? '') }}</textarea>
                            @error('explanation')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="field">
                            <label>Pilihan jawaban</label>
                            <div class="options-grid">
                                @foreach (['A', 'B', 'C', 'D'] as $label)
                                    <div class="option-field">
                                        <label for="option_{{ $label }}">Pilihan {{ $label }}</label>
                                        <input id="option_{{ $label }}"
                                               name="options[{{ $label }}]"
                                               type="text"
                                               value="{{ old(
                                                   'options.' . $label,
                                                   $editingOptions->get($label)->option_text ?? ''
                                               ) }}"
                                               required>
                                        @error('options.' . $label)
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                        <label class="correct-choice">
                                            <input type="radio"
                                                   name="correct_option"
                                                   value="{{ $label }}"
                                                   @checked(old('correct_option', $correctOption) === $label)
                                                   required>
                                            Jadikan jawaban benar
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('options')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                            @error('correct_option')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <button class="button"
                                type="submit"
                                @disabled($editingQuestionHasAnswers)>
                            {{ $editingQuestion ? 'Simpan Perubahan' : 'Tambah Soal' }}
                        </button>
                        <a class="button secondary" href="{{ route('admin.questions.index') }}">
                            Batal
                        </a>
                    </form>
                </section>
            @endif

            <div class="summary">
                <span>Total soal terdaftar</span>
                <strong>{{ $questions->count() }}</strong>
            </div>

            <section class="card">
                <div class="card-header">
                    <div>
                        <h2>Daftar Soal</h2>
                        <p>Soal kuis, kunci jawaban, dan riwayat pengerjaan.</p>
                    </div>
                    <a class="button" href="{{ route('admin.questions.create') }}">
                        Tambah Soal
                    </a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Modul Kuis</th>
                                <th>Pertanyaan dan Pilihan</th>
                                <th>Urutan</th>
                                <th>Sudah Dijawab</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($questions as $question)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $question->module_title }}</strong>
                                        <!-- <br>
                                        <span class="muted">
                                            {{ $question->category_name }} ·
                                            {{ $question->subject_name }} ·
                                            {{ $question->material_title }}
                                        </span>
                                        <br> -->
                                        <!-- <span class="muted">
                                            Modul {{ $question->module_number }}
                                        </span> -->
                                    </td>
                                    <td>
                                        <div class="question-text">
                                            {{ $question->question_text }}
                                        </div>
                                        <ol class="option-list" type="A">
                                            @foreach ($question->options_list as $option)
                                                <li value="{{ ord($option->option_label) - ord('A') + 1 }}"
                                                    class="{{ $option->is_correct ? 'correct-option' : '' }}">
                                                    {{ $option->option_text }}
                                                    @if ($option->is_correct)
                                                        (Benar)
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ol>
                                    </td>
                                    <td>{{ $question->sort_order }}</td>
                                    <td>
                                        @if ($question->answers_count > 0)
                                            <span class="status answered">
                                                {{ $question->answers_count }} jawaban
                                            </span>
                                        @else
                                            0
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a class="button secondary"
                                               href="{{ route('admin.questions.edit', $question->id) }}">
                                                {{ $question->answers_count > 0 ? 'Lihat' : 'Edit' }}
                                            </a>
                                            <form method="POST"
                                                  action="{{ route('admin.questions.destroy', $question->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="button danger"
                                                        type="submit"
                                                        @disabled($question->answers_count > 0)>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">
                                        Belum ada soal kuis.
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