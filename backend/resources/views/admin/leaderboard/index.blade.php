<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leaderboard | QUIZIN Admin</title>

    <style>
        :root {
            --navy: #0C2054;
            --background: #F3F6FB;
            --text: #15254B;
            --muted: #748198;
            --border: #E6EBF3;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .main { flex: 1; min-width: 0; }

        .topbar {
            height: 72px;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .topbar strong { color: var(--navy); }

        .content {
            max-width: 1650px;
            margin: 0 auto;
            padding: 24px;
        }

        .page-heading { margin-bottom: 22px; }

        h1 {
            margin: 0 0 9px;
            color: var(--navy);
            font-size: 26px;
        }

        .description {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .alert {
            margin-bottom: 16px;
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 14px;
        }

        .alert.success { background: #E9F8EF; color: #207548; }
        .alert.error { background: #FFF0F0; color: #A52A2A; }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .metric-card, .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 5px 18px #12275509;
        }

        .metric-card { padding: 18px; }
        .metric-label { color: var(--muted); font-size: 12px; }
        .metric-value {
            margin-top: 8px;
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
        }

        .panel { overflow: hidden; }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
        }

        .panel-heading h2 {
            margin: 0;
            color: var(--navy);
            font-size: 16px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 10px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
        }

        .field { display: grid; gap: 6px; }
        .field label { color: #536587; font-size: 12px; font-weight: 700; }

        .field input, .field select {
            min-height: 40px;
            padding: 8px 11px;
            border: 1px solid #D7DFEC;
            border-radius: 8px;
            background: white;
            color: var(--text);
            font: inherit;
        }

        .search-field { flex: 1 1 260px; }
        .filter-field { flex: 0 1 180px; }

        .button {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border: 0;
            border-radius: 8px;
            background: #3473D4;
            color: white;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
        }

        .button.secondary { background: #EDF2FA; color: #29426D; }
        .button.warning { background: #FFF2E5; color: #9B5411; }
        .button.success { background: #E8F7EE; color: #207548; }
        .button-group { display: flex; flex-wrap: wrap; gap: 7px; }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            padding: 13px 15px;
            background: #F0F3F9;
            color: #364767;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: 0; }
        .user-name { font-weight: 700; }
        .user-meta { margin-top: 4px; color: var(--muted); font-size: 12px; }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status.visible { background: #E8F7EE; color: #207548; }
        .status.hidden { background: #F0F1F4; color: #5D6675; }
        .status.missing { background: #FFF2E5; color: #9B5411; }
        .empty { padding: 30px; color: var(--muted); text-align: center; }
        .pagination { padding: 16px 22px; border-top: 1px solid var(--border); }

        @media (max-width: 1000px) {
            .metric-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        @media (max-width: 700px) {
            .content { padding: 16px; }
            .panel-heading { align-items: flex-start; }
            .filter-form { align-items: stretch; }
            .filter-field { flex: 1 1 150px; }
            .button-group { min-width: 150px; }
            .metric-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 480px) {
            .metric-grid { grid-template-columns: 1fr 1fr; gap: 9px; }
            .metric-card { padding: 13px; }
            .metric-value { font-size: 21px; }
            .topbar { padding: 0 16px; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}">
</head>

<body>
<div class="layout">
    <x-admin.sidebar active="leaderboard" />

    <div class="main">
        <header class="topbar">
            <strong>Leaderboard</strong>
            <span>👤 {{ auth('web')->user()->name }}</span>
        </header>

        <main class="content">
            <div class="page-heading">
                <h1>Pengelolaan Leaderboard</h1>
                <p class="description">
                    Pantau peringkat pengguna berdasarkan total XP dan atur siapa
                    yang tampil di leaderboard aplikasi.
                </p>
            </div>

            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif

            <section class="metric-grid">
                <div class="metric-card">
                    <div class="metric-label">Peserta yang tampil</div>
                    <div class="metric-value">{{ number_format($visibleParticipants, 0, ',', '.') }}</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Pengguna disembunyikan</div>
                    <div class="metric-value">{{ number_format($hiddenUsers, 0, ',', '.') }}</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">XP tertinggi</div>
                    <div class="metric-value">{{ number_format((int) $highestXp, 0, ',', '.') }}</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Aktif minggu ini</div>
                    <div class="metric-value">{{ number_format($activeThisWeek, 0, ',', '.') }}</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Akun belum punya statistik</div>
                    <div class="metric-value">{{ number_format($usersWithoutStats, 0, ',', '.') }}</div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-heading">
                    <h2>Peringkat sepanjang waktu</h2>
                    <span class="description">Skor seri mendapat peringkat yang sama.</span>
                </div>

                <form class="filter-form" method="GET" action="{{ route('admin.leaderboard.index') }}">
                    <div class="field search-field">
                        <label for="search">Cari pengguna</label>
                        <input id="search"
                               name="search"
                               type="search"
                               value="{{ $search }}"
                               placeholder="Nama, email, atau ID">
                    </div>
                    <div class="field filter-field">
                        <label for="visibility">Tampilan publik</label>
                        <select id="visibility" name="visibility">
                            <option value="all" @selected($visibility === 'all')>Semua pengguna</option>
                            <option value="visible" @selected($visibility === 'visible')>Tampil</option>
                            <option value="hidden" @selected($visibility === 'hidden')>Disembunyikan</option>
                        </select>
                    </div>
                    <button class="button" type="submit">Terapkan</button>
                    <a class="button secondary" href="{{ route('admin.leaderboard.index') }}">Reset</a>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Peringkat</th>
                                <th>Pengguna</th>
                                <th>Level</th>
                                <th>Total XP</th>
                                <th>Status publik</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($entries as $entry)
                                <tr>
                                    <td>
                                        @if ($entry->total_xp !== null && $entry->leaderboard_visible)
                                            #{{ number_format((int) $entry->rank, 0, ',', '.') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <div class="user-name">{{ $entry->name }}</div>
                                        <div class="user-meta">{{ $entry->email }} · ID {{ $entry->id }}</div>
                                    </td>
                                    <td>{{ $entry->level !== null ? number_format((int) $entry->level, 0, ',', '.') : '—' }}</td>
                                    <td>{{ $entry->total_xp !== null ? number_format((int) $entry->total_xp, 0, ',', '.') : '—' }}</td>
                                    <td>
                                        @if ($entry->total_xp === null)
                                            <span class="status missing">Belum ada statistik</span>
                                        @elseif ($entry->leaderboard_visible)
                                            <span class="status visible">Tampil</span>
                                        @else
                                            <span class="status hidden">Disembunyikan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="button-group">
                                            <a class="button secondary"
                                               href="{{ route('admin.leaderboard.show', $entry->id) }}">
                                                Detail
                                            </a>
                                            <form method="POST"
                                                  action="{{ route('admin.leaderboard.visibility', array_merge(['user' => $entry->id], request()->only(['search', 'visibility', 'page']))) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="button {{ $entry->leaderboard_visible ? 'warning' : 'success' }}"
                                                        type="submit">
                                                    {{ $entry->leaderboard_visible ? 'Sembunyikan' : 'Tampilkan' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="empty" colspan="6">Tidak ada pengguna yang cocok dengan filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($entries->hasPages())
                    <div class="pagination">{{ $entries->links() }}</div>
                @endif
            </section>
        </main>
    </div>
</div>
</body>
</html>
