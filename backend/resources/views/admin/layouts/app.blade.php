<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Panel Admin') | QUIZIN</title>

    <!-- CSS utama seluruh halaman Admin -->
    <link rel="stylesheet"
          href="{{ asset('css/admin.css') }}">

    <!-- CSS tambahan khusus halaman -->
    @stack('styles')
</head>

<body>

<div class="layout">

    <!-- Sidebar bersama -->
    @include('admin.partials.sidebar')

    <div class="main">

        <!-- Topbar bersama -->
        @include('admin.partials.topbar')

        <!-- Isi halaman yang berubah -->
        <main class="content">
            @yield('content')
        </main>

    </div>

</div>

@stack('scripts')

</body>
</html>
