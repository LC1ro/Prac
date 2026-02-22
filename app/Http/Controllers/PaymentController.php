<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function show(Booking $booking)
    {
        abort_if($booking->status === 'paid', 302, route('booking.success', $booking));
        return view('pages.payment', compact('booking'));
    }

    public function process(Request $request, Booking $booking)
    {
        abort_if($booking->status === 'paid', 404);

        // Mock ЮKassa: имитация успешной оплаты
        $booking->update([
            'status'      => 'paid',
            'ticket_code' => strtoupper(Str::random(3)) . '-' . random_int(1000, 9999),
        ]);

        return redirect()->route('booking.success', $booking);
    }
}
