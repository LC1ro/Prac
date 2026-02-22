<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Skate;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        $skates = Skate::where('quantity', '>', 0)->get();
        return view('pages.booking', compact('skates'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'min:3', 'max:100'],
            'phone'     => ['required', 'regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/'],
            'hours'     => ['required', 'integer', 'in:1,2,3,4'],
            'skate_id'  => ['nullable', 'exists:skates,id'],
        ], [
            'full_name.required' => 'Введите ФИО',
            'full_name.min'      => 'ФИО должно быть не менее 3 символов',
            'phone.required'     => 'Введите номер телефона',
            'phone.regex'        => 'Введите телефон в формате +7 (___) ___-__-__',
            'hours.required'     => 'Выберите количество часов',
            'hours.in'           => 'Допустимые значения: 1, 2, 3 или 4 часа',
            'skate_id.exists'    => 'Выбранные коньки недоступны',
        ]);

        // Расчёт стоимости: 300₽ вход + 150₽/час (если выбраны коньки)
        $total = 300;
        if (!empty($data['skate_id'])) {
            $total += 150 * $data['hours'];
        }

        $booking = Booking::create([
            'full_name'   => $data['full_name'],
            'phone'       => $data['phone'],
            'hours'       => $data['hours'],
            'skate_id'    => $data['skate_id'] ?? null,
            'total_price' => $total,
            'status'      => 'pending',
        ]);

        return redirect()->route('payment.show', $booking);
    }

    public function success(Booking $booking)
    {
        abort_if($booking->status !== 'paid', 404);
        return view('pages.success', compact('booking'));
    }
}
