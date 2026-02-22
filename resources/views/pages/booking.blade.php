@extends('layouts.app')

@section('title', 'Бронирование — ЛёдПарк')

@section('content')

<div style="min-height: 100vh; padding: 56px 24px 80px; background: var(--clr-bg);">
    <div class="container" style="max-width: 640px;">

        {{-- Заголовок --}}
        <a href="{{ route('home') }}" style="
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--clr-muted); text-decoration: none; font-size: 14px;
            margin-bottom: 32px; transition: color 0.2s;
        " onmouseover="this.style.color='var(--clr-text)'" onmouseout="this.style.color='var(--clr-muted)'">
            ← Назад на главную
        </a>

        <h1 style="font-size: 32px; font-weight: 800; letter-spacing: -1px; margin: 0 0 8px;">
            Бронирование
        </h1>
        <p style="color: var(--clr-muted); margin: 0 0 40px; font-size: 16px;">
            Заполните форму — оплата на следующем шаге
        </p>

        {{-- Инфо-плашка --}}
        <div style="
            background: var(--clr-surface);
            border: 1px solid var(--clr-border);
            border-radius: var(--radius);
            padding: 20px 24px;
            margin-bottom: 32px;
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
        ">
            <div>
                <p style="font-size: 12px; color: var(--clr-muted); margin: 0 0 4px; text-transform: uppercase; letter-spacing: 1px;">Входной билет</p>
                <p style="font-size: 22px; font-weight: 700; margin: 0;">300 ₽</p>
            </div>
            <div>
                <p style="font-size: 12px; color: var(--clr-muted); margin: 0 0 4px; text-transform: uppercase; letter-spacing: 1px;">Прокат коньков</p>
                <p style="font-size: 22px; font-weight: 700; margin: 0;">150 ₽/час</p>
            </div>
        </div>

        {{-- Форма --}}
        <form
            action="{{ route('booking.store') }}"
            method="POST"
            id="bookingForm"
        >
            @csrf

            <div class="card" style="padding: 40px 36px;">

                {{-- ФИО --}}
                <div class="form-group">
                    <label class="form-label" for="full_name">ФИО <span style="color:#ef4444">*</span></label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        class="form-control @error('full_name') is-invalid @enderror"
                        value="{{ old('full_name') }}"
                        placeholder="Иванов Иван Иванович"
                        autocomplete="name"
                    >
                    @error('full_name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Телефон --}}
                <div class="form-group">
                    <label class="form-label" for="phone">Телефон <span style="color:#ef4444">*</span></label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}"
                        placeholder="+7 (___) ___-__-__"
                        autocomplete="tel"
                    >
                    @error('phone')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Количество часов --}}
                <div class="form-group">
                    <label class="form-label">Количество часов <span style="color:#ef4444">*</span></label>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;">
                        @foreach([1, 2, 3, 4] as $h)
                        <label style="cursor: pointer;">
                            <input
                                type="radio"
                                name="hours"
                                value="{{ $h }}"
                                style="display:none"
                                {{ old('hours') == $h ? 'checked' : '' }}
                                class="hours-radio"
                            >
                            <div class="hours-btn" style="
                                text-align: center;
                                padding: 12px 8px;
                                border: 1.5px solid var(--clr-border);
                                border-radius: var(--radius);
                                font-size: 16px;
                                font-weight: 600;
                                transition: border-color 0.2s, background 0.2s, color 0.2s;
                                user-select: none;
                            ">
                                {{ $h }}ч
                                <div style="font-size: 12px; font-weight: 400; color: var(--clr-muted); margin-top: 2px;">{{ $h === 1 ? '150₽' : ($h * 150 . '₽') }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('hours')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Коньки --}}
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="display: flex; align-items: center; justify-content: space-between;">
                        <span>Прокат коньков</span>
                        <span style="font-size: 13px; color: var(--clr-muted); font-weight: 400;">необязательно</span>
                    </label>

                    @if($skates->isEmpty())
                        <p style="color: var(--clr-muted); font-size: 14px; padding: 16px; background: var(--clr-bg); border-radius: var(--radius); margin: 0;">
                            Коньки в прокате временно недоступны. Приходите со своими!
                        </p>
                    @else
                        <div style="margin-bottom: 16px;">
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 14px 16px; border: 1.5px solid var(--clr-border); border-radius: var(--radius); margin-bottom: 8px; transition: border-color 0.2s;" id="skate-none-label">
                                <input type="radio" name="skate_id" value="" checked id="skate-none" style="accent-color: var(--clr-accent);">
                                <div>
                                    <p style="margin: 0; font-weight: 600; font-size: 15px;">Приду со своими коньками</p>
                                    <p style="margin: 0; font-size: 13px; color: var(--clr-muted);">Прокат не нужен (+0₽)</p>
                                </div>
                            </label>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 8px;" id="skate-list">
                            @foreach($skates as $skate)
                            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; padding: 14px 16px; border: 1.5px solid var(--clr-border); border-radius: var(--radius); transition: border-color 0.2s;" class="skate-label">
                                <input
                                    type="radio"
                                    name="skate_id"
                                    value="{{ $skate->id }}"
                                    {{ old('skate_id') == $skate->id ? 'checked' : '' }}
                                    style="accent-color: var(--clr-accent);"
                                >
                                <div style="flex: 1;">
                                    <p style="margin: 0; font-weight: 600; font-size: 15px;">{{ $skate->model }}</p>
                                    <p style="margin: 0; font-size: 13px; color: var(--clr-muted);">Размер {{ $skate->size }} · {{ $skate->quantity }} шт. в наличии</p>
                                </div>
                                <span style="font-weight: 700; color: var(--clr-accent);">+150₽/ч</span>
                            </label>
                            @endforeach
                        </div>

                        @error('skate_id')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

            </div>

            {{-- Итого и кнопка --}}
            <div style="
                background: var(--clr-surface);
                border: 1px solid var(--clr-border);
                border-radius: var(--radius);
                padding: 24px 36px;
                margin-top: 16px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 16px;
            ">
                <div>
                    <p style="font-size: 13px; color: var(--clr-muted); margin: 0 0 4px;">Итого к оплате</p>
                    <p style="font-size: 28px; font-weight: 800; margin: 0;" id="totalPrice">300 ₽</p>
                    <p style="font-size: 12px; color: var(--clr-muted); margin: 4px 0 0;" id="totalBreakdown">300₽ вход</p>
                </div>
                <button type="submit" class="btn btn-primary" style="font-size: 16px; padding: 14px 36px;">
                    Перейти к оплате →
                </button>
            </div>

        </form>
    </div>
</div>

<script>
(function () {
    // Маска телефона
    const phoneInput = document.getElementById('phone');
    if (phoneInput && window.IMask) {
        IMask(phoneInput, {
            mask: '+7 (000) 000-00-00'
        });
    }

    // Подсветка выбранного часа
    function updateHours() {
        document.querySelectorAll('.hours-radio').forEach(radio => {
            const btn = radio.nextElementSibling;
            if (radio.checked) {
                btn.style.borderColor = 'var(--clr-accent)';
                btn.style.background = 'var(--clr-accent)';
                btn.style.color = '#fff';
                btn.querySelector('div').style.color = 'rgba(255,255,255,0.75)';
            } else {
                btn.style.borderColor = 'var(--clr-border)';
                btn.style.background = '';
                btn.style.color = '';
                btn.querySelector('div').style.color = 'var(--clr-muted)';
            }
        });
        updateTotal();
    }

    // Подсветка выбранного конька
    function updateSkateLabels() {
        document.querySelectorAll('input[name="skate_id"]').forEach(radio => {
            const label = radio.closest('label');
            if (radio.checked) {
                label.style.borderColor = 'var(--clr-accent)';
                label.style.background = 'rgba(37,99,235,0.04)';
            } else {
                label.style.borderColor = 'var(--clr-border)';
                label.style.background = '';
            }
        });
        updateTotal();
    }

    // Пересчёт итога
    function updateTotal() {
        const hoursRadio = document.querySelector('.hours-radio:checked');
        const skateRadio = document.querySelector('input[name="skate_id"]:checked');
        const hours = hoursRadio ? parseInt(hoursRadio.value) : 1;
        const hasSkate = skateRadio && skateRadio.value !== '';

        const skatePrice = hasSkate ? 150 * hours : 0;
        const total = 300 + skatePrice;

        document.getElementById('totalPrice').textContent = total + ' ₽';
        let breakdown = '300₽ вход';
        if (hasSkate) breakdown += ' + ' + skatePrice + '₽ прокат (' + hours + 'ч × 150₽)';
        document.getElementById('totalBreakdown').textContent = breakdown;
    }

    document.querySelectorAll('.hours-radio').forEach(r => r.addEventListener('change', updateHours));
    document.querySelectorAll('input[name="skate_id"]').forEach(r => r.addEventListener('change', updateSkateLabels));

    // Инициализация
    updateHours();
    updateSkateLabels();

    // Клик по часу активирует radio
    document.querySelectorAll('label:has(.hours-radio)').forEach(label => {
        label.addEventListener('click', () => setTimeout(updateHours, 0));
    });
})();
</script>

@endsection
