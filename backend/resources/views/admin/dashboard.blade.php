
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('page_title', 'QUIZIN — Pusat Pengelolaan Konten')

@section('content')

{{-- =====================================
     WELCOME BANNER
===================================== --}}

<section class="hero">
    <div>
        <h1>
            Selamat datang di Admin QUIZIN! 👋
        </h1>

        <p>
            Kelola materi, kuis, pengguna,
            dan gamifikasi platform QUIZIN.
        </p>
    </div>

    <div class="hero-art">📚 🎓</div>
</section>


{{-- =====================================
     STATISTIK UTAMA
===================================== --}}

<section class="stats-grid">

    @foreach ([
        ['👥', 'Total Pengguna', $stats['users']],
        ['📖', 'Total Materi', $stats['materials']],
        ['📚', 'Modul Kuis', $stats['modules']],
        ['🎮', 'Karakter', $stats['characters']],
        ['🏅', 'Badge', $stats['badges']]
    ] as [$icon, $label, $value])

        <div class="card">
            <div class="stat-icon">
                {{ $icon }}
            </div>

            <div class="stat-title">
                {{ $label }}
            </div>

            <div class="stat-number">
                {{ number_format($value, 0, ',', '.') }}
            </div>

            <div class="stat-info">
                Data dari database QUIZIN
            </div>
        </div>

    @endforeach

</section>


{{-- =====================================
     ANALISIS DASHBOARD
===================================== --}}

<section class="analysis-grid">

    {{-- GRAFIK PENDAFTARAN PENGGUNA --}}
    <div class="card">

        <div class="panel-heading">
            <div>
                <h2>📊 Tren Pendaftaran Pengguna</h2>
                <p>
                    Akun pengguna baru dalam
                    30 hari terakhir.
                </p>
            </div>

            <span class="tag">30 Hari</span>
        </div>

        <svg
            class="chart-svg"
            viewBox="0 0 800 210"
            xmlns="http://www.w3.org/2000/svg"
        >

            <defs>
                <linearGradient
                    id="chartFill"
                    x1="0"
                    y1="0"
                    x2="0"
                    y2="1"
                >
                    <stop
                        offset="0%"
                        stop-color="#7198D0"
                        stop-opacity=".4"
                    />

                    <stop
                        offset="100%"
                        stop-color="#7198D0"
                        stop-opacity=".03"
                    />
                </linearGradient>
            </defs>

            <g stroke="#E5EBF4" stroke-width="1">
                <line x1="22" y1="40" x2="778" y2="40"/>
                <line x1="22" y1="90" x2="778" y2="90"/>
                <line x1="22" y1="140" x2="778" y2="140"/>
                <line x1="22" y1="190" x2="778" y2="190"/>
            </g>

            <polygon
                points="{{ $chart['area'] }}"
                fill="url(#chartFill)"
            />

            <polyline
                points="{{ $chart['line'] }}"
                fill="none"
                stroke="#3473D4"
                stroke-width="3"
                stroke-linecap="round"
                stroke-linejoin="round"
            />

        </svg>

        <div class="chart-axis">
            @foreach ($chart['labels'] as $label)
                <span>{{ $label }}</span>
            @endforeach
        </div>

    </div>


    {{-- KOMPOSISI KONTEN --}}
    <div class="card">

        <div class="panel-heading">
            <div>
                <h2>🎯 Komposisi Konten</h2>
                <p>
                    Ringkasan data pembelajaran.
                </p>
            </div>
        </div>

        <div
            class="donut"
            style="background: {{ $donutBackground }};"
        >
            <div class="donut-inner">
                <strong>
                    {{ $contentTotal }}
                </strong>
                <small>Total item</small>
            </div>
        </div>

        <div class="legend-row">
            <span class="legend-label">
                <i class="dot"
                   style="background:#7198D0"></i>
                Kategori
            </span>

            <strong>{{ $stats['categories'] }}</strong>
        </div>

        <div class="legend-row">
            <span class="legend-label">
                <i class="dot"
                   style="background:#66CA94"></i>
                Materi
            </span>

            <strong>{{ $stats['materials'] }}</strong>
        </div>

        <div class="legend-row">
            <span class="legend-label">
                <i class="dot"
                   style="background:#FFD45C"></i>
                Modul Kuis
            </span>

            <strong>{{ $stats['modules'] }}</strong>
        </div>

    </div>


    {{-- PENGGUNA TERBARU --}}
    <div class="card">

        <div class="panel-heading">
            <div>
                <h2>⚡ Pengguna Terbaru</h2>
                <p>Pendaftaran akun terbaru.</p>
            </div>
        </div>

        @forelse ($recentUsers as $user)

            <div class="activity-item">

                <strong>
                    👤 {{ $user->name }}
                </strong>

                <small>
                    User ID {{ $user->id }}
                    ·
                    {{ $user->created_at
                        ? \Carbon\Carbon::parse(
                            $user->created_at
                          )->format('d M Y')
                        : 'Tanggal belum tersedia' }}
                </small>

            </div>

        @empty

            <div class="empty">
                Belum ada pengguna.
            </div>

        @endforelse

    </div>

</section>


{{-- =====================================
     TABEL MATERI TERBARU
===================================== --}}

<section class="card">

    <div class="panel-heading">
        <div>
            <h2>📖 Materi Terbaru</h2>
            <p>
                Materi yang baru ditambahkan
                ke dalam QUIZIN.
            </p>
        </div>

        <span class="tag">Data Aktual</span>
    </div>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul Materi</th>
                    <th>ID Materi</th>
                    <th>Terakhir Diperbarui</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($recentMaterials as $material)

                    <tr>
                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <strong>
                                📖
                                {{ $material->title
                                    ?? $material->name
                                    ?? ('Materi #' . $material->id) }}
                            </strong>
                        </td>

                        <td>
                            #{{ $material->id }}
                        </td>

                        <td class="muted">
                            {{ !empty($material->updated_at)
                                ? \Carbon\Carbon::parse(
                                    $material->updated_at
                                  )->format('d M Y, H:i')
                                : '—' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="empty">
                            Belum ada materi.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</section>

@endsection
