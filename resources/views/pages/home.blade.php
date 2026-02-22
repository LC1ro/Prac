@extends('layouts.app')

@section('title', 'ЛёдПарк — Каток и прокат коньков')

@section('content')

{{-- ===========================
     HERO
     =========================== --}}
<section style="
    background: var(--clr-primary);
    color: #f8fafc;
    padding: 104px 24px 88px;
    position: relative;
    overflow: hidden;
">
    {{-- Декоративные круги --}}
    <div style="
        position: absolute; inset: 0; pointer-events: none; overflow: hidden;
    ">
        <div style="
            position: absolute; top: -80px; right: -80px;
            width: 480px; height: 480px;
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 50%;
        "></div>
        <div style="
            position: absolute; top: 40px; right: 40px;
            width: 280px; height: 280px;
            border: 1px solid rgba(255,255,255,.05);
            border-radius: 50%;
        "></div>
        <div style="
            position: absolute; bottom: -120px; left: -60px;
            width: 360px; height: 360px;
            border: 1px solid rgba(255,255,255,.04);
            border-radius: 50%;
        "></div>
    </div>

    <div class="container" style="position: relative;">
        <p class="fade-up" style="
            font-size: 13px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; color: var(--clr-accent);
            margin: 0 0 20px;
        ">Открыт ежедневно с 10:00 до 22:00</p>

        <h1 class="fade-up fade-up-delay-1" style="
            font-size: clamp(36px, 6vw, 72px);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -2px;
            margin: 0 0 24px;
            max-width: 680px;
        ">Каток под<br>открытым небом</h1>

        <p class="fade-up fade-up-delay-2" style="
            font-size: 18px;
            color: rgba(248,250,252,.65);
            max-width: 480px;
            line-height: 1.6;
            margin: 0 0 40px;
        ">
            Забронируйте коньки онлайн и приходите кататься без очередей.
            Входной билет — 300₽. Прокат коньков — от 150₽/час.
        </p>

        <div class="fade-up fade-up-delay-3" style="display: flex; gap: 16px; flex-wrap: wrap;">
            <a href="{{ route('booking.create') }}" class="btn btn-primary" style="font-size: 16px; padding: 14px 32px;">
                Купить билет
            </a>
            <a href="#prices" class="btn btn-white" style="font-size: 16px; padding: 14px 32px;">
                Смотреть цены
            </a>
        </div>
    </div>
</section>

{{-- ===========================
     ПРЕИМУЩЕСТВА
     =========================== --}}
<section class="section" id="about">
    <div class="container">
        <h2 style="font-size: 32px; font-weight: 700; letter-spacing: -0.5px; margin: 0 0 8px;">
            Почему выбирают нас
        </h2>
        <p style="color: var(--clr-muted); margin: 0 0 48px; font-size: 17px;">
            Удобно, быстро, без лишних хлопот
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px;">

            <div class="card" style="padding: 32px 28px;">
                <div style="font-size: 36px; margin-bottom: 16px;">🎫</div>
                <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px;">Онлайн-билеты</h3>
                <p style="color: var(--clr-muted); font-size: 15px; line-height: 1.6; margin: 0;">
                    Покупайте билет заранее и входите без очереди. Билет на почту не нужен — достаточно кода.
                </p>
            </div>

            <div class="card" style="padding: 32px 28px;">
                <div style="font-size: 36px; margin-bottom: 16px;">⛸️</div>
                <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px;">Прокат коньков</h3>
                <p style="color: var(--clr-muted); font-size: 15px; line-height: 1.6; margin: 0;">
                    Широкий выбор размеров и моделей. Бронируйте нужный размер заранее — мы подготовим.
                </p>
            </div>

            <div class="card" style="padding: 32px 28px;">
                <div style="font-size: 36px; margin-bottom: 16px;">📅</div>
                <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px;">Гибкое время</h3>
                <p style="color: var(--clr-muted); font-size: 15px; line-height: 1.6; margin: 0;">
                    Выберите от 1 до 4 часов аренды. Приходите и уходите в удобное время.
                </p>
            </div>

            <div class="card" style="padding: 32px 28px;">
                <div style="font-size: 36px; margin-bottom: 16px;">🔒</div>
                <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px;">Безопасная оплата</h3>
                <p style="color: var(--clr-muted); font-size: 15px; line-height: 1.6; margin: 0;">
                    Оплата через ЮKassa. Данные защищены, возврат гарантирован.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- ===========================
     ЦЕНЫ
     =========================== --}}
<section class="section" id="prices" style="background: var(--clr-primary); color: #f8fafc;">
    <div class="container">
        <h2 style="font-size: 32px; font-weight: 700; letter-spacing: -0.5px; margin: 0 0 8px;">
            Цены
        </h2>
        <p style="color: rgba(248,250,252,.55); margin: 0 0 48px; font-size: 17px;">
            Прозрачно и честно
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">

            <div style="
                background: rgba(255,255,255,.06);
                border: 1px solid rgba(255,255,255,.1);
                border-radius: var(--radius);
                padding: 40px 32px;
            ">
                <p style="font-size: 13px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--clr-accent); margin: 0 0 16px;">Входной билет</p>
                <p style="font-size: 56px; font-weight: 800; letter-spacing: -2px; margin: 0 0 8px; line-height: 1;">300<span style="font-size: 28px; font-weight: 500;">₽</span></p>
                <p style="color: rgba(248,250,252,.5); font-size: 14px; margin: 0 0 28px;">Оплачивается один раз</p>
                <ul style="list-style: none; padding: 0; margin: 0; color: rgba(248,250,252,.75); font-size: 15px; line-height: 2;">
                    <li>✓ Доступ на каток</li>
                    <li>✓ Неограниченное время</li>
                    <li>✓ Раздевалка включена</li>
                </ul>
            </div>

            <div style="
                background: var(--clr-accent);
                border-radius: var(--radius);
                padding: 40px 32px;
                position: relative;
            ">
                <span style="
                    position: absolute; top: -12px; left: 32px;
                    background: #fff; color: var(--clr-accent);
                    font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
                    padding: 4px 10px; border-radius: 20px;
                ">Популярно</span>
                <p style="font-size: 13px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: rgba(255,255,255,.75); margin: 0 0 16px;">Прокат коньков</p>
                <p style="font-size: 56px; font-weight: 800; letter-spacing: -2px; margin: 0 0 8px; line-height: 1;">150<span style="font-size: 28px; font-weight: 500;">₽</span></p>
                <p style="color: rgba(255,255,255,.65); font-size: 14px; margin: 0 0 28px;">за 1 час аренды</p>
                <ul style="list-style: none; padding: 0; margin: 0; color: rgba(255,255,255,.9); font-size: 15px; line-height: 2;">
                    <li>✓ Выбор размера и модели</li>
                    <li>✓ Аренда 1–4 часа</li>
                    <li>✓ Заточка включена</li>
                </ul>
            </div>

        </div>

        <div style="margin-top: 40px; text-align: center;">
            <a href="{{ route('booking.create') }}" class="btn btn-white" style="font-size: 16px; padding: 14px 40px;">
                Забронировать сейчас
            </a>
        </div>
    </div>
</section>

{{-- ===========================
     КОНТАКТЫ
     =========================== --}}
<section class="section" id="contacts">
    <div class="container">
        <h2 style="font-size: 32px; font-weight: 700; letter-spacing: -0.5px; margin: 0 0 8px;">Контакты</h2>
        <p style="color: var(--clr-muted); margin: 0 0 48px; font-size: 17px;">Мы всегда рады ответить на ваши вопросы</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px;">

            <div class="card" style="padding: 28px 24px; display: flex; gap: 16px; align-items: flex-start;">
                <div style="font-size: 28px;">📍</div>
                <div>
                    <p style="font-weight: 700; margin: 0 0 4px;">Адрес</p>
                    <p style="color: var(--clr-muted); font-size: 15px; margin: 0;">ул. Ледовая, 1<br>Центральный парк</p>
                </div>
            </div>

            <div class="card" style="padding: 28px 24px; display: flex; gap: 16px; align-items: flex-start;">
                <div style="font-size: 28px;">🕐</div>
                <div>
                    <p style="font-weight: 700; margin: 0 0 4px;">Режим работы</p>
                    <p style="color: var(--clr-muted); font-size: 15px; margin: 0;">Ежедневно<br>10:00 — 22:00</p>
                </div>
            </div>

            <div class="card" style="padding: 28px 24px; display: flex; gap: 16px; align-items: flex-start;">
                <div style="font-size: 28px;">📞</div>
                <div>
                    <p style="font-weight: 700; margin: 0 0 4px;">Телефон</p>
                    <p style="color: var(--clr-muted); font-size: 15px; margin: 0;">+7 (999) 123-45-67</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- CTA секция --}}
<section style="background: var(--clr-bg); padding: 64px 24px; border-top: 1px solid var(--clr-border);">
    <div class="container" style="text-align: center;">
        <h2 style="font-size: 28px; font-weight: 700; margin: 0 0 12px;">Готовы кататься?</h2>
        <p style="color: var(--clr-muted); margin: 0 0 32px;">Бронируйте онлайн за 2 минуты</p>
        <a href="{{ route('booking.create') }}" class="btn btn-primary" style="font-size: 16px; padding: 14px 40px;">
            Купить билет и забронировать коньки
        </a>
    </div>
</section>

@endsection
