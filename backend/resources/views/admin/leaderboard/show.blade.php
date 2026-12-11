<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pengguna | Leaderboard Admin</title>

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
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        h1 { margin: 0 0 8px; color: var(--navy); font-size: 26px; }
        .description { margin: 0; color: var(--muted); font-size: 14px; }

        .button {
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border: 0;
            border-radius: 8px;
            background: #EDF2FA;
            color: #29426D;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
        }

        .button.warning { background: #FFF2E5; color: #9B5411; }
        .button.success { background: #E8F7EE; color: #207548; }

        .card {
            margin-bottom: 16px;
            padding: 21px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 5px 18px #12275509;
        }

        .profile-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .profile-heading h2 { margin: 0 0 6px; color: var(--navy); font-size: 20px; }
        .profile-heading p { margin: 0; color: var(--muted); font-size: 13px; }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
        }

        .metric {
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 11px;
        }

        .metric span { color: var(--muted); font-size: 12px; }
        .metric strong { display: block; margin-top: 7px; color: var(--navy); font-size: 22px; }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #E8F7EE;
            color: #207548;
            font-size: 11px;
            font-weight: 700;
        }

        .status.hidden { background: #F0F1F4; color: #5D6675; }

        .button-row { display: flex; flex-wrap: wrap; gap: 8px; }

        @media (max-width: 900px) {
            .metric-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        @media (max-width: 600px) {
            .content { padding: 16px; }
            .page-heading, .profile-heading { align-items: flex-start; flex-direction: column; }
            .metric-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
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
                <div>
                    <h1>Detail Pengguna</h1>
                    <p class="description">Statistik dan aktivitas akun leaderboard.</p>
                </div>
                <a class="button" href="{{ route('admin.leaderboard.index') }}">Kembali ke leaderboard</a>
            </div>

            <section class="card">
                <div class="profile-heading">
                    <div>
                        <h2>{{ $entry->name }}</h2>
                        <p>{{ $entry->email }} · ID {{ $entry->id }} · Role {{ ucfirst($entry->role) }}</p>
                    </div>
                    @if ($entry->leaderboard_visible)
                        <span class="status">Tampil di leaderboard publik</span>
                    @else
                        <span class="status hidden">Disembunyikan dari publik</span>
                    @endif
                </div>
            </section>

            <section class="card">
                <div class="metric-grid">
                    <div class="metric">
                        <span>Total XP</span>
                        <strong>{{ number_format((int) ($entry->total_xp ?? 0), 0, ',', '.') }}</strong>
                    </div>
                    <div class="metric">
                        <span>Level</span>
                        <strong>{{ number_format((int) ($entry->level ?? 1), 0, ',', '.') }}</strong>
                    </div>
                    <div class="metric">
                        <span>Koin</span>
                        <strong>{{ number_format((int) ($entry->coin_balance ?? 0), 0, ',', '.') }}</strong>
                    </div>
                    <div class="metric">
                        <span>Karakter aktif</span>
                        <strong>{{ $entry->active_character_id ?? '—' }}</strong>
                    </div>
                    <div class="metric">
                        <span>Bergabung</span>
                        <strong style="font-size: 15px">{{ $entry->created_at ? \Carbon\Carbon::parse($entry->created_at)->format('d M Y') : '—' }}</strong>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="metric-grid">
                    <div class="metric">
                        <span>Materi selesai</span>
                        <strong>{{ number_format($activity['completed_materials'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="metric">
                        <span>Modul selesai</span>
                        <strong>{{ number_format($activity['completed_modules'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="metric">
                        <span>Kuis selesai</span>
                        <strong>{{ number_format($activity['completed_attempts'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="metric">
                        <span>Check-in</span>
                        <strong>{{ number_format($activity['checkins'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="metric">
                        <span>Badge</span>
                        <strong>{{ number_format($activity['badges'], 0, ',', '.') }}</strong>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="button-row">
                    <form method="POST" action="{{ route('admin.leaderboard.visibility', $entry->id) }}">
                        @csrf
                        @method('PATCH')
                        <button class="button {{ $entry->leaderboard_visible ? 'warning' : 'success' }}"
                                type="submit">
                            {{ $entry->leaderboard_visible ? 'Sembunyikan dari publik' : 'Tampilkan di publik' }}
                        </button>
                    </form>
                </div>
            </section>
        </main>
    </div>
</div>
</body>
</html>
