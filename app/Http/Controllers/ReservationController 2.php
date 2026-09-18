<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'guests_count'     => 'required|integer|min:1|max:4',
            'guest_name'       => 'required|string|max:255',
            'guest_phone'      => 'required|string|max:50',
            'guest_email'      => 'required|email|max:255',
        ]);

        // Prüfen, ob bereits alle 12 Tische zu diesem Datum & Zeitfenster belegt sind
        $existingCount = Reservation::where('reservation_date', $validated['reservation_date'])
            ->where('reservation_time', $validated['reservation_time'])
            ->where('status', '!=', 'cancelled')
            ->count();

        if ($existingCount >= 12) {
            return back()->with('error', 'Zu dieser Uhrzeit sind leider bereits alle 12 Tische belegt!');
        }

        Reservation::create($validated);

        return back()->with('success', 'Vielen Dank! Deine Reservierung für Freedo Düsseldorf ist eingegangen.');
    }
}