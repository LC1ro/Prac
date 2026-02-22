@extends('layouts.app')

@section('title', 'Оплата прошла успешно — ЛёдПарк')

@section('content')

<div style="min-height: 100vh; padding: 56px 24px 80px; background: var(--clr-bg);">
    <div class="container" style="max-width: 520px; text-align: center;">

        {{-- Иконка успеха --}}
        <div style="
            width: 88px; height: 88px;
            background: #dcfce7;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 32px;
            font-size: 40px;
        ">✓</div>

        <h1 style="font-size: 32px; font-weight: 800; letter-spacing: -1px; margin: 0 0 12px;">
            Оплата прошла!
        </h1>
        <p style="color: var(--clr-muted); font-size: 17px; margin: 0 0 48px; line-height: 1.6;">
            Ваш билет на каток оплачен.<br>Покажите код на входе.
        </p>

        {{-- Тикет --}}
        <div class="card" style="padding: 40px 36px; margin-bottom: 24px; text-align: left;">

            <div style="
                display: flex;
                align-items: center;
                gap: 12px;
                padding-bottom: 24px;
                border-bottom: 2px dashed var(--clr-border);
                margin-bottom: 24px;
            ">
                <div style="font-size: 40px;">🎫</div>
                <div>
                    <p style="font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--clr-muted); margin: 0 0 4px;">ЛёдПарк · Электронный билет</p>
                    <p style="font-size: 14px; color: var(--clr-text); margin: 0;">{{ $booking->created_at->format('d.m.Y') }}</p>
                </div>
                <div style="
                    margin-left: auto;
                    background: #dcfce7;
                    color: #166534;
                    font-size: 12px;
                    font-weight: 700;
                    padding: 4px 12px;
                    border-radius: 20px;
                ">ОПЛАЧЕНО</div>
            </div>

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; color: var(--clr-muted); font-size: 14px;">ФИО</td>
                    <td style="padding: 8px 0; font-weight: 600; text-align: right;">{{ $booking->full_name }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: var(--clr-muted); font-size: 14px;">Телефон</td>
                    <td style="padding: 8px 0; font-weight: 600; text-align: right;">{{ $booking->phone }}</td>
                </tr>
                @if($booking->skate)
                <tr>
                    <td style="padding: 8px 0; color: var(--clr-muted); font-size: 14px;">Коньки</td>
                    <td style="padding: 8px 0; font-weight: 600; text-align: right;">
                        {{ $booking->skate->model }}, р.{{ $booking->skate->size }}<br>
                        <span style="font-weight: 400; font-size: 13px; color: var(--clr-muted);">{{ $booking->hours }} ч.</span>
                    </td>
                </tr>
                @else
                <tr>
                    <td style="padding: 8px 0; color: var(--clr-muted); font-size: 14px;">Коньки</td>
                    <td style="padding: 8px 0; font-weight: 600; text-align: right; color: var(--clr-muted);">Свои</td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 8px 0; color: var(--clr-muted); font-size: 14px;">Сумма</td>
                    <td style="padding: 8px 0; font-weight: 700; text-align: right; color: var(--clr-accent);">{{ $booking->total_price }} ₽</td>
                </tr>
            </table>

            {{-- Код билета --}}
            <div style="
                margin-top: 28px;
                padding-top: 28px;
                border-top: 2px dashed var(--clr-border);
                text-align: center;
            ">
                <p style="font-size: 12px; color: var(--clr-muted); text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 12px;">Код билета</p>
                <p style="
                    font-size: 40px;
                    font-weight: 800;
                    letter-spacing: 6px;
                    margin: 0;
                    font-family: monospace;
                    color: var(--clr-primary);
                ">{{ $booking->ticket_code }}</p>
                <p style="font-size: 13px; color: var(--clr-muted); margin: 8px 0 0;">Покажите этот код на входе</p>
            </div>
        </div>

        {{-- Действия --}}
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <button onclick="window.print()" class="btn btn-outline">
                🖨 Распечатать
            </button>
            <a href="{{ route('home') }}" class="btn btn-primary">
                На главную
            </a>
        </div>

    </div>
</div>

@endsection
