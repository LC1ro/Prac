<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ЛёдПарк — Каток и прокат коньков')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Стили -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- IMask (телефонная маска) -->
    <script src="https://unpkg.com/imask@7"></script>
</head>
<body>

<!-- ===========================
     ШАПКА
     =========================== -->
<header class="site-header">
    <div class="header-inner">
        <!-- Логотип -->
        <a href="{{ route('home') }}" class="logo">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="14" cy="14" r="13" stroke="currentColor" stroke-width="2"/>
                <line x1="14" y1="4" x2="14" y2="24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <line x1="4" y1="14" x2="24" y2="14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <line x1="6.93" y1="6.93" x2="21.07" y2="21.07" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <line x1="21.07" y1="6.93" x2="6.93" y2="21.07" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <circle cx="14" cy="14" r="2.5" fill="currentColor"/>
            </svg>
            ЛёдПарк
        </a>

        <!-- Навигация (desktop) -->
        <nav class="nav">
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('home') }}#about">О нас</a>
            <a href="{{ route('home') }}#prices">Цены</a>
            <a href="{{ route('home') }}#contacts">Контакты</a>
            <a href="{{ route('booking.create') }}" class="btn btn-primary" style="margin-left:8px;">
                Купить билет
            </a>
        </nav>

        <!-- Гамбургер (mobile) -->
        <button class="hamburger" id="hamburger" aria-label="Меню">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <!-- Мобильное меню -->
    <nav class="mobile-nav" id="mobileNav">
        <a href="{{ route('home') }}">Главная</a>
        <a href="{{ route('home') }}#about">О нас</a>
        <a href="{{ route('home') }}#prices">Цены</a>
        <a href="{{ route('home') }}#contacts">Контакты</a>
        <a href="{{ route('booking.create') }}" style="margin-top:12px;" class="btn btn-primary">Купить билет</a>
    </nav>
</header>

<!-- ===========================
     КОНТЕНТ
     =========================== -->
<main>
    @yield('content')
</main>

<!-- ===========================
     ПОДВАЛ
     =========================== -->
<footer style="background: var(--clr-primary); color: rgba(248,250,252,.6); padding: 32px 24px; text-align: center; font-size: 14px;">
    <div class="container">
        <p>&copy; {{ date('Y') }} ЛёдПарк. Все права защищены.</p>
    </div>
</footer>

<script>
    // Гамбургер-меню
    const hamburger = document.getElementById('hamburger');
    const mobileNav = document.getElementById('mobileNav');
    hamburger?.addEventListener('click', () => {
        hamburger.classList.toggle('open');
        mobileNav.classList.toggle('open');
    });
</script>
</body>
</html>
