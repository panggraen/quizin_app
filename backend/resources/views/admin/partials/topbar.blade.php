
<header class="topbar">

    <div class="search">
        ⌕ &nbsp;
        @yield('page_title', 'QUIZIN — Pusat Pengelolaan Konten')
    </div>

    <div class="admin-name">
        👤 {{ auth('web')->user()->name }}
    </div>

</header>
