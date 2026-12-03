@props(['active' => ''])

<aside class="sidebar">
    <div class="brand">
        <strong>🎓 QUIZIN</strong>
        <small>Admin Panel</small>
    </div>

    <a class="nav-item {{ $active === 'dashboard' ? 'active' : '' }}"
       href="{{ route('admin.dashboard') }}">
        <span class="nav-icon">⌂</span> Dashboard
    </a>
    <a class="nav-item {{ $active === 'categories' ? 'active' : '' }}"
       href="{{ route('admin.categories.index') }}">
        <span class="nav-icon">▣</span> Kategori
    </a>
    <a class="nav-item {{ $active === 'subjects' ? 'active' : '' }}"
       href="{{ route('admin.subjects.index') }}">
        <span class="nav-icon">▤</span> Bidang
    </a>
    <a class="nav-item {{ $active === 'materials' ? 'active' : '' }}"
       href="{{ route('admin.materials.index') }}">
        <span class="nav-icon">▦</span> Materi
    </a>
    <a class="nav-item {{ $active === 'quiz-modules' ? 'active' : '' }}"
       href="{{ route('admin.quiz-modules.index') }}">
        <span class="nav-icon">▧</span> Modul Kuis
    </a>
    <a class="nav-item {{ $active === 'questions' ? 'active' : '' }}"
       href="{{ route('admin.questions.index') }}">
        <span class="nav-icon">☷</span> Soal
    </a>
    <a class="nav-item {{ $active === 'users' ? 'active' : '' }}"
       href="{{ route('admin.users.index') }}">
        <span class="nav-icon">♙</span> Pengguna
    </a>
    <a class="nav-item {{ $active === 'characters' ? 'active' : '' }}"
       href="{{ route('admin.characters.index') }}">
        <span class="nav-icon">✦</span> Karakter
    </a>
    <a class="nav-item {{ $active === 'badges' ? 'active' : '' }}"
       href="{{ route('admin.badges.index') }}">
        <span class="nav-icon">★</span> Badge
    </a>
    <a class="nav-item {{ $active === 'leaderboard' ? 'active' : '' }}"
       href="{{ route('admin.leaderboard.index') }}">
        <span class="nav-icon">♛</span> Leaderboard
    </a>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="logout logout-side">
                ↪ Logout
            </button>
        </form>
    </div>
</aside>
