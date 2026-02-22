@extends('layouts.app')

@section('title', 'Оплата — ЛёдПарк')

@section('content')

<div style="min-height: 100vh; padding: 56px 24px 80px; background: var(--clr-bg);">
    <div class="container" style="max-width: 520px;">

        <h1 style="font-size: 28px; font-weight: 800; letter-spacing: -0.5px; margin: 0 0 8px;">Оплата</h1>
        <p style="color: var(--clr-muted); margin: 0 0 40px;">Проверьте данные и подтвердите оплату</p>

        {{-- Карточка с деталями --}}
        <div class="card" style="padding: 32px 36px; margin-bottom: 16px;">

            <h2 style="font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--clr-muted); margin: 0 0 24px;">Детали бронирования</h2>

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 10px 0; color: var(--clr-muted); font-size: 15px; border-bottom: 1px solid var(--clr-border);">ФИО</td>
                    <td style="padding: 10px 0; font-weight: 600; text-align: right; border-bottom: 1px solid var(--clr-border);">{{ $booking->full_name }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; color: var(--clr-muted); font-size: 15px; border-bottom: 1px solid var(--clr-border);">Телефон</td>
                    <td style="padding: 10px 0; font-weight: 600; text-align: right; border-bottom: 1px solid var(--clr-border);">{{ $booking->phone }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 0; color: var(--clr-muted); font-size: 15px; border-bottom: 1px solid var(--clr-border);">Входной билет</td>
                    <td style="padding: 10px 0; font-weight: 600; text-align: right; border-bottom: 1px solid var(--clr-border);">300 ₽</td>
                </tr>
                @if($booking->skate)
                <tr>
                    <td style="padding: 10px 0; color: var(--clr-muted); font-size: 15px; border-bottom: 1px solid var(--clr-border);">
                        Коньки: {{ $booking->skate->model }}, р. {{ $booking->skate->size }}
                    </td>
                    <td style="padding: 10px 0; font-weight: 600; text-align: right; border-bottom: 1px solid var(--clr-border);">
                        {{ 150 * $booking->hours }} ₽
                        <div style="font-size: 12px; color: var(--clr-muted); font-weight: 400;">{{ $booking->hours }}ч × 150₽</div>
                    </td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 16px 0 0; font-size: 18px; font-weight: 700;">Итого</td>
                    <td style="padding: 16px 0 0; font-size: 24px; font-weight: 800; text-align: right; color: var(--clr-accent);">
                        {{ $booking->total_price }} ₽
                    </td>
                </tr>
            </table>
        </div>

        {{-- Mock ЮKassa блок --}}
        <div style="
            background: var(--clr-surface);
            border: 1px solid var(--clr-border);
            border-radius: var(--radius);
            padding: 28px 36px;
            margin-bottom: 16px;
        ">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: var(--clr-muted);">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v9a2 2 0 002 2z"/>
                </svg>
                <span style="font-weight: 600; font-size: 15px;">Оплата через ЮKassa</span>
                <span style="
                    font-size: 11px; font-weight: 600; letter-spacing: 1px;
                    background: #fef9c3; color: #854d0e;
                    padding: 2px 8px; border-radius: 20px;
                ">ТЕСТ</span>
            </div>

            <div style="display: grid; gap: 12px; margin-bottom: 20px;">
                <div class="form-group" style="margin: 0;">
                    <label class="form-label">Номер карты</label>
                    <input type="text" class="form-control" value="4242 4242 4242 4242" readonly style="cursor: default; background: var(--clr-bg);">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Срок</label>
                        <input type="text" class="form-control" value="12/27" readonly style="cursor: default; background: var(--clr-bg);">
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">CVV</label>
                        <input type="text" class="form-control" value="123" readonly style="cursor: default; background: var(--clr-bg);">
                    </div>
                </div>
            </div>

            <p style="font-size: 12px; color: var(--clr-muted); margin: 0; line-height: 1.5;">
                🔒 Это тестовая среда ЮKassa. Настоящих денег не списывается.
                Данные карты заполнены автоматически для демонстрации.
            </p>
        </div>

        {{-- Кнопка оплаты --}}
        <form action="{{ route('payment.process', $booking) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 17px; padding: 16px; justify-content: center;">
                Оплатить {{ $booking->total_price }} ₽
            </button>
        </form>

        <p style="text-align: center; font-size: 13px; color: var(--clr-muted); margin-top: 16px;">
            Нажимая «Оплатить», вы соглашаетесь с условиями использования сервиса
        </p>

    </div>
</div>

@endsection
