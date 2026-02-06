<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FlightController extends Controller
{
    public function search()
    {
        return view('flight-search');
    }

    public function results(Request $request)
    {
        $departure = $request->get('departure');
        $destination = $request->get('destination');
        $departure_date = $request->get('departure_date');
        $return_date = $request->get('return_date');
        $passengers = $request->get('passengers', 1);

        return view('flight-results', compact(
            'departure',
            'destination',
            'departure_date',
            'return_date',
            'passengers'
        ));
    }

    public function book(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');
        $date = $request->query('date');
        $return_date = $request->query('return_date');
        $price = $request->query('price');
        $airline = $request->query('airline');

        $bookingId = 'BK' . strtoupper(Str::random(8));
        $bookings = session()->get('bookings', []);
        $bookings[] = [
            'id' => $bookingId,
            'from' => $from,
            'to' => $to,
            'date' => $date,
            'return_date' => $return_date,
            'price' => $price,
            'airline' => $airline,
            'booking_date' => now()->format('Y-m-d H:i:s')
        ];

        session()->put('bookings', $bookings);

        return redirect()->route('my.bookings')->with('success', 'Flight booked successfully!');
    }

    public function myBookings()
    {
        $bookings = session()->get('bookings', []);
        return view('my-bookings', compact('bookings'));
    }

    public function removeBooking($index)
    {
        $bookings = session()->get('bookings', []);

        if (isset($bookings[$index])) {
            unset($bookings[$index]);
            $bookings = array_values($bookings);
            session()->put('bookings', $bookings);

            return redirect()->route('my.bookings')->with('success', 'Booking cancelled successfully.');
        }

        return redirect()->route('my.bookings')->with('error', 'Booking not found.');
    }
}