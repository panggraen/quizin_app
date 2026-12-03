
<aside class="sidebar">

    <div class="brand">
        <strong>🎓 QUIZIN</strong>
        <small>Admin Panel</small>
    </div>

    <a class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
       href="{{ route('admin.dashboard') }}">
        <span class="nav-icon">⌂</span>
        Dashboard
    </a>

    <a class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
       href="{{ route('admin.categories.index') }}">
        <span class="nav-icon">▣</span>
        Kategori
    </a>

    <a class="nav-item {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}"
   href="{{ route('admin.subjects.index') }}">
    <span class="nav-icon">▤</span>
    Bidang
</a>

    <span class="nav-item disabled">
        <span class="nav-icon">▦</span>
        Materi
    </span>

    <span class="nav-item disabled">
        <span class="nav-icon">▧</span>
        Modul Kuis
    </span>

    <span class="nav-item disabled">
        <span class="nav-icon">☷</span>
        Soal
    </span>

    <span class="nav-item disabled">
        <span class="nav-icon">♙</span>
        Pengguna
    </span>

    <span class="nav-item disabled">
        <span class="nav-icon">✦</span>
        Karakter
    </span>

    <span class="nav-item disabled">
        <span class="nav-icon">★</span>
        Badge
    </span>

    <span class="nav-item disabled">
        <span class="nav-icon">♛</span>
        Leaderboard
    </span>

    <div class="sidebar-footer">
        <form method="POST"
              action="{{ route('admin.logout') }}">
            @csrf

            <button type="submit" class="logout-side">
                ↪ Logout
            </button>
        </form>
    </div>

</aside>
